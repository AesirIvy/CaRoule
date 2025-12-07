import * as THREE from "three";
import { ExtrudeGeometry } from "three";
import { DRACOLoader } from "/extra/three/addons/loaders/DRACOLoader.js";
import { GLTFLoader } from "/extra/three/addons/loaders/GLTFLoader.js";

class Game {
	constructor() {
		this.container = document.getElementById("gameContainer");
		this.speedDisplay = document.getElementById("speedDisplay");
		this.gearDisplay = document.getElementById("gearDisplay");
		this.scene = new THREE.Scene();
		this.camera = new THREE.PerspectiveCamera(75, window.innerWidth / window.innerHeight, 0.1, 1000);
		this.renderer = new THREE.WebGLRenderer({ antialias: true });

		this.mapView = false;

		// Add car properties
		this.car = null;
		this.carMixer = null;

		// Add car physics properties
		this.carVelocity = new THREE.Vector3();
		this.carSpeed = 0;
		this.maxSpeed = 1;
		this.acceleration = 0.01;
		this.brakePower = 0.04;
		this.friction = 0.98;

		// Add steering properties
		this.steeringAngle = 0;
		this.maxSteeringAngle = 0.05;
		this.steeringSpeed = 0.02;
		this.steeringFriction = 0.9;

		this.currentGear = 1;
		this.maxGear = 7;
		this.gearRatios = [0, 0.3, 0.5, 0.7, 0.9, 1.1, 1.3, 1.5]; // gear 0 is reverse, 1-7 are forward gears
		this.isReverse = false;

		// Input states
		this.keys = {
			shift: false,
			space: false,
			a: false,
			d: false
		};

		this.init();
		this.animate();
	}

	async loadTrackTextures() {
		const textureLoader = new THREE.TextureLoader();
		try {
			const diffuseMap = await textureLoader.loadAsync("/extra/asset/texture/asphalt.jpg");
			this.createTrack(diffuseMap);
		} catch (error) {
			console.error("Failed to load track textures:", error);
		}
	}

	createTrack(diffuseMap) {
		// Remove the default ground plane since we'll create our own
		this.scene.remove(this.defaultGround);

		// Create track shape
		const trackShape = this.createTrackShape();

		// Extrude track geometry
		const extrudeSettings = {
			depth: 0.3,
			bevelEnabled: true,
			bevelThickness: 0.1,
			bevelSize: 0.1,
			bevelSegments: 3
		};

		const trackGeometry = new ExtrudeGeometry(trackShape, extrudeSettings);
		trackGeometry.rotateX(-Math.PI / 2);
		trackGeometry.computeVertexNormals();

		// Create PBR material
		const trackMaterial = new THREE.MeshStandardMaterial({
			map: diffuseMap, roughness: 0.95
		});

		this.track = new THREE.Mesh(trackGeometry, trackMaterial);
		this.track.receiveShadow = true;
		this.track.castShadow = true;
		this.track.position.y = 0.01;

		this.scene.add(this.track);

		// Create environment
		this.createTrackEnvironment();
	}

	createTrackShape() {
		const shape = new THREE.Shape();
		const width = 6;
		const straightLength = 50;
		const curveRadius = 8;

		// Outer boundary
		shape.moveTo(-straightLength/2, -curveRadius - straightLength/2);
		shape.lineTo(straightLength/2, -curveRadius - straightLength/2);
		shape.absarc(straightLength/2 + curveRadius, -straightLength/2, curveRadius, -Math.PI/2, 0, false);
		shape.lineTo(straightLength/2 + curveRadius * 2, straightLength/2);
		shape.absarc(straightLength/2, straightLength/2 + curveRadius, curveRadius, 0, Math.PI/2, false);
		shape.lineTo(-straightLength/2, straightLength/2 + curveRadius * 2);
		shape.absarc(-straightLength/2 - curveRadius, straightLength/2, curveRadius, Math.PI/2, Math.PI, false);
		shape.lineTo(-straightLength/2 - curveRadius * 2, -straightLength/2);
		shape.absarc(-straightLength/2, -straightLength/2 - curveRadius, curveRadius, Math.PI, -Math.PI/2, false);

		// Inner hole
		const holePath = new THREE.Path();
		holePath.moveTo(-straightLength/2 + width, -curveRadius - straightLength/2 + width);
		holePath.lineTo(straightLength/2 - width, -curveRadius - straightLength/2 + width);
		holePath.absarc(straightLength/2 + curveRadius - width, -straightLength/2 + width, curveRadius - width, -Math.PI/2, 0, false);
		holePath.lineTo(straightLength/2 + curveRadius * 2 - width, straightLength/2 - width);
		holePath.absarc(straightLength/2 - width, straightLength/2 + curveRadius - width, curveRadius - width, 0, Math.PI/2, false);
		holePath.lineTo(-straightLength/2 + width, straightLength/2 + curveRadius * 2 - width);
		holePath.absarc(-straightLength/2 - curveRadius + width, straightLength/2 - width, curveRadius - width, Math.PI/2, Math.PI, false);
		holePath.lineTo(-straightLength/2 - curveRadius * 2 + width, -straightLength/2 + width);
		holePath.absarc(-straightLength/2 + width, -straightLength/2 - curveRadius + width, curveRadius - width, Math.PI, -Math.PI/2, false);

		shape.holes.push(holePath);
		return shape;
	}

	createTrackEnvironment() {
		// Grass area
		const groundGeometry = new THREE.PlaneGeometry(200, 200);
		const groundMaterial = new THREE.MeshStandardMaterial({
			color: 0x2d5a27,
			roughness: 0.9,
			metalness: 0.0
		});

		const ground = new THREE.Mesh(groundGeometry, groundMaterial);
		ground.rotation.x = -Math.PI / 2;
		ground.position.y = -0.01;
		ground.receiveShadow = true;
		this.scene.add(ground);
	}

	createTrackBoundaries() {
		const barrierGeometry = new THREE.BoxGeometry(0.5, 1, 0.5);
		const barrierMaterial = new THREE.MeshStandardMaterial({
			color: 0xcccccc,
			roughness: 0.7
		});

		const barrierPositions = [
			new THREE.Vector3(-12, 0.5, -12),
			new THREE.Vector3(12, 0.5, -12),
			new THREE.Vector3(12, 0.5, 12),
			new THREE.Vector3(-12, 0.5, 12)
		];

		this.trackBarriers = [];
		barrierPositions.forEach(position => {
			const barrier = new THREE.Mesh(barrierGeometry, barrierMaterial);
			barrier.position.copy(position);
			barrier.castShadow = true;
			this.scene.add(barrier);
			this.trackBarriers.push(barrier);
		});
	}

	async loadCar() {
		const loader = new GLTFLoader();

		// Set up DRACO loader for compressed models
		const dracoLoader = new DRACOLoader();
		dracoLoader.setDecoderPath('/extra/three/addons/libs/draco/');
		loader.setDRACOLoader(dracoLoader);

		try {
			const gltf = await loader.loadAsync("/extra/asset/model/koenigsegg.glb");
			this.car = gltf.scene;

			// Position car at starting point on track
			this.car.position.set(0, 0.5, -10);
			this.car.scale.set(1, 1, 1);

			// Enable shadows
			this.car.traverse((child) => {
				if (child.isMesh) {
					child.castShadow = true;
					child.receiveShadow = true;
				}
			});

			// Set up animations if any
			if (gltf.animations.length > 0) {
				this.carMixer = new THREE.AnimationMixer(this.car);
				gltf.animations.forEach((clip) => {
					this.carMixer.clipAction(clip).play();
				});
			}

			this.scene.add(this.car);
			console.log("Car loaded successfully with DRACO!");

		} catch (error) {
			console.error("Failed to load car:", error);
		}
	}

	setupInput() {
		window.addEventListener('keydown', (event) => {
			if (event.code === 'ShiftLeft' || event.code === 'ShiftRight') {
				this.keys.shift = true;
			}
			if (event.code === 'Space') {
				event.preventDefault(); // Prevent page scrolling
				this.keys.space = true;
			}
			if (event.code === 'KeyA') {
				this.keys.a = true;
			}
			if (event.code === 'KeyD') {
				this.keys.d = true;
			}
			if (event.code === 'KeyW') {
				this.shiftUp();
			}
			if (event.code === 'KeyS') {
				this.shiftDown();
			}
			if (event.code === "KeyM") {
				this.mapView = !this.mapView;
			}
		});

		window.addEventListener('keyup', (event) => {
			if (event.code === 'ShiftLeft' || event.code === 'ShiftRight') {
				this.keys.shift = false;
			}
			if (event.code === 'Space') {
				this.keys.space = false;
			}
			if (event.code === 'KeyA') {
				this.keys.a = false;
			}
			if (event.code === 'KeyD') {
				this.keys.d = false;
			}
		});
	}

	shiftUp() {
		if (this.currentGear < this.maxGear) {
			this.currentGear++;
			this.updateGearProperties();
		}
	}

	shiftDown() {
		if (this.currentGear > -1) {
			this.currentGear--;
			this.updateGearProperties();
		}
	}

	updateGearProperties() {
		if (this.currentGear === -1) {
			// Reverse gear
			this.isReverse = true;
			this.maxSpeed = 0.5; // Lower max speed for reverse
			this.acceleration = 0.005; // Slower acceleration in reverse
		} else {
			// Forward gears
			this.isReverse = false;
			this.maxSpeed = this.gearRatios[this.currentGear];
			this.acceleration = 0.01 + (this.currentGear * 0.002); // Slightly better acceleration in higher gears
		}
	}

	updateCarPhysics() {
		if (!this.car) return;

		// Acceleration
		if (this.keys.shift) {
			if (this.isReverse) {
				// In reverse, accelerate backwards
				this.carSpeed -= this.acceleration;
			} else {
				// Normal forward acceleration
				this.carSpeed += this.acceleration;
			}
		}

		// Braking
		if (this.keys.space) {
			// Apply stronger braking when moving in opposite direction to gear
			if ((this.isReverse && this.carSpeed > 0) || (!this.isReverse && this.carSpeed < 0)) {
				this.carSpeed *= 0.8; // Strong braking when going opposite to gear direction
			} else {
				this.carSpeed -= Math.sign(this.carSpeed) * this.brakePower;
			}
		}

		// Steering
		if (this.keys.a) {
			this.steeringAngle += this.steeringSpeed;
		}
		if (this.keys.d) {
			this.steeringAngle -= this.steeringSpeed;
		}

		// Apply steering friction (return to center)
		this.steeringAngle *= this.steeringFriction;

		// Clamp steering angle
		this.steeringAngle = THREE.MathUtils.clamp(
			this.steeringAngle,
			-this.maxSteeringAngle,
			this.maxSteeringAngle
		);

		// Apply friction (gradual slowdown)
		this.carSpeed *= this.friction;

		// Clamp speed based on current gear
		if (this.isReverse) {
			this.carSpeed = THREE.MathUtils.clamp(this.carSpeed, -this.maxSpeed, 0);
		} else {
			this.carSpeed = THREE.MathUtils.clamp(this.carSpeed, 0, this.maxSpeed);
		}

		// Apply steering to car rotation
		this.car.rotation.y += this.steeringAngle * this.carSpeed;

		// Move car forward based on its rotation
		if (Math.abs(this.carSpeed) > 0.001) {
			const direction = new THREE.Vector3(0, 0, 1);
			direction.applyQuaternion(this.car.quaternion);
			this.car.position.add(direction.multiplyScalar(this.carSpeed));
		}
	}

	updateCarInfo() {
		// Convert speed to km/h for more meaningful display
		// Adjust the multiplier to make the speed values look realistic
		const speedKmh = Math.abs(Math.round(this.carSpeed * 200));

		// Update the display
		this.speedDisplay.textContent = speedKmh;

		// Optional: Change color based on speed
		if (speedKmh > 150) {
			this.speedDisplay.style.color = '#ff0000';
		} else if (speedKmh > 80) {
			this.speedDisplay.style.color = '#ffff00';
		} else {
			this.speedDisplay.style.color = '#ffffff';
		}

		// Get gear display text
		let gearText;
		if (this.currentGear === -1) {
			gearText = "R";
		} else if (this.currentGear === 0) {
			gearText = "N";
		} else {
			gearText = this.currentGear.toString();
		}
		this.gearDisplay.textContent = gearText;
	}

	init() {
		// Renderer setup
		this.renderer.setSize(window.innerWidth, window.innerHeight);
		this.renderer.setClearColor(0x111111);
		this.renderer.shadowMap.enabled = true;
		this.renderer.shadowMap.type = THREE.PCFSoftShadowMap;
		this.container.appendChild(this.renderer.domElement);

		// Camera
		this.camera.position.set(0, 15, 25);
		this.camera.lookAt(0, 0, 0);

		// Lighting
		const ambientLight = new THREE.AmbientLight(0x404040, 0.6);
		this.scene.add(ambientLight);

		const directionalLight = new THREE.DirectionalLight(0xffffff, 0.8);
		directionalLight.position.set(10, 20, 5);
		directionalLight.castShadow = true;
		directionalLight.shadow.mapSize.width = 2048;
		directionalLight.shadow.mapSize.height = 2048;
		this.scene.add(directionalLight);

		// Temporary ground (will be replaced when track loads)
		const groundGeometry = new THREE.PlaneGeometry(50, 50);
		const groundMaterial = new THREE.MeshStandardMaterial({
			color: 0x333333,
			roughness: 0.8,
			metalness: 0.2
		});
		this.defaultGround = new THREE.Mesh(groundGeometry, groundMaterial);
		this.defaultGround.rotation.x = -Math.PI / 2;
		this.defaultGround.receiveShadow = true;
		this.scene.add(this.defaultGround);

		// Helpers (optional - remove in production)
		const gridHelper = new THREE.GridHelper(200, 200, 0x444444, 0x222222);
		this.scene.add(gridHelper);

		const axesHelper = new THREE.AxesHelper(5);
		this.scene.add(axesHelper);

		// Load track and car
		this.loadTrackTextures();
		this.loadCar();

		// Setup input handling
		this.setupInput();

		// Window resize
		window.addEventListener("resize", () => this.onWindowResize());
	}

	onWindowResize() {
		this.camera.aspect = window.innerWidth / window.innerHeight;
		this.camera.updateProjectionMatrix();
		this.renderer.setSize(window.innerWidth, window.innerHeight);
	}

	animate() {
		requestAnimationFrame(() => this.animate());

		// Update car animations if any
		if (this.carMixer) {
			this.carMixer.update(0.016); // ~60fps
		}

		this.updateCarPhysics();
		this.updateCarInfo();

		if (this.mapView || !this.car) {
			this.camera.position.set(0, 8, 15);
			this.camera.lookAt(0, 0, 0);
		} else {
			// Third-person camera behind and above the car
			const carWorldPosition = new THREE.Vector3();
			this.car.getWorldPosition(carWorldPosition);

			// Get car's forward direction for better camera positioning
			const carDirection = new THREE.Vector3();
			this.car.getWorldDirection(carDirection);

			// Calculate camera position behind the car
			const cameraPosition = new THREE.Vector3()
				.copy(carWorldPosition)
				.sub(carDirection.multiplyScalar(4)) // Move camera behind car
				.add(new THREE.Vector3(0, 1.6, 0)); // Raise camera up

			this.camera.position.copy(cameraPosition);
			this.camera.lookAt(carWorldPosition);
		}

		this.renderer.render(this.scene, this.camera);
	}
}

// Start the game
new Game();
