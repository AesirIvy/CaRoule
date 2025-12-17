import * as THREE from "three";

import { Koenigsegg } from "./koenigsegg.js";
import { Nurburgring } from "./nurburgring.js";

class Game {
	constructor() {
		this.container = document.getElementById("gameContainer");
		this.speedDisplay = document.getElementById("speedDisplay");
		this.gearDisplay = document.getElementById("gearDisplay");

		this.scene = new THREE.Scene();
		this.camera = new THREE.PerspectiveCamera(75, window.innerWidth / window.innerHeight, 0.1, 1000);
		this.renderer = new THREE.WebGLRenderer({ antialias: true });

		this.track = new Nurburgring(this.scene)
		this.trackView = false
		this.cameraXPos = 0
		this.cameraYPos = 8
		this.cameraZPos = 15

		// Add car properties
		this.car = new Koenigsegg(this.scene);

		this.gridHelper = new THREE.GridHelper(200, 200, 0x444444, 0x222222);
		this.axesHelper = new THREE.AxesHelper(5);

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

	setupInput() {
		window.addEventListener('keydown', (event) => {
			if (this.trackView) {
				// TODO change key code to arrows
				if (event.code === 'KeyA') {
					this.cameraXPos -= 1
				}
				if (event.code === 'KeyD') {
					this.cameraXPos += 1
				}
				if (event.code === 'KeyW') {
					this.cameraYPos += 1
				}
				if (event.code === 'KeyS') {
					this.cameraYPos -= 1
				}
				if (event.code === "KeyV") {
					this.scene.remove(this.gridHelper)
					this.scene.remove(this.axesHelper)
					this.trackView = false;
				}
			}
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
				this.car.shiftUp();
			}
			if (event.code === 'KeyS') {
				this.car.shiftDown();
			}
			if (event.code === "KeyV") {
				this.scene.add(this.gridHelper)
				this.scene.add(this.axesHelper)
				this.trackView = true;
			}
		})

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

	updateCarInfo() {
		// Convert speed to km/h for more meaningful display
		// Adjust the multiplier to make the speed values look realistic
		const speedKmh = Math.abs(Math.round(this.car.carSpeed * 200));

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
		if (this.car.currentGear === -1) {
			gearText = "R";
		} else if (this.car.currentGear === 0) {
			gearText = "N";
		} else {
			gearText = this.car.currentGear.toString();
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

		// Load track and car
		this.track.createTrack();
		this.car.loadCar();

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

		this.car.updateCarPhysics(this.keys);
		this.updateCarInfo();

		if (this.trackView || !this.car.carScene) {
			this.camera.position.set(this.cameraXPos, this.cameraYPos, this.cameraZPos);
			this.camera.lookAt(0, 0, 0);
		} else {
			// Third-person camera behind and above the car
			const carWorldPosition = new THREE.Vector3();
			this.car.carScene.getWorldPosition(carWorldPosition);

			// Get car's forward direction for better camera positioning
			const carDirection = new THREE.Vector3();
			this.car.carScene.getWorldDirection(carDirection);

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
