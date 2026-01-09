import * as THREE from "three";
import { DRACOLoader } from "/extra/three/addons/loaders/DRACOLoader.js";
import { GLTFLoader } from "/extra/three/addons/loaders/GLTFLoader.js";

export class Koenigsegg {
	constructor(scene) {
		this.scene = scene

		this.carScene = null
		this.carMixer = null

		// Add car physics properties
		this.carVelocity = new THREE.Vector3();
		this.carSpeed = 0;
		this.maxSpeed = 1;
		this.acceleration = 0.01;
		this.brakePower = 0.025;
		this.friction = 0.98;

		// Add steering properties
		this.steeringAngle = 0;
		this.maxSteeringAngle = 0.05;
		this.steeringSpeed = 0.02;
		this.steeringFriction = 0.9;
	}

	async loadCar() {
		const loader = new GLTFLoader();

		// Set up DRACO loader for compressed models
		const dracoLoader = new DRACOLoader();
		dracoLoader.setDecoderPath('/extra/three/addons/libs/draco/');
		loader.setDRACOLoader(dracoLoader);

		try {
			const gltf = await loader.loadAsync("/extra/asset/model/koenigsegg.glb");
			this.carScene = gltf.scene;

			// Position car at starting point on track
			this.carScene.position.set(0, 0.5, -10);
			this.carScene.scale.set(1, 1, 1);

			// Enable shadows
			this.carScene.traverse((child) => {
				if (child.isMesh) {
					child.castShadow = true;
					child.receiveShadow = true;
				}
			});

			// Set up animations if any
			if (gltf.animations.length > 0) {
				this.carMixer = new THREE.AnimationMixer(this.carScene);
				gltf.animations.forEach((clip) => {
					this.carMixer.clipAction(clip).play();
				});
			}

			this.scene.add(this.carScene);
			console.log("Car loaded successfully with DRACO!");

		} catch (error) {
			console.error("Failed to load car:", error);
		}
	}

	updateCarPhysics(momentum) {
		if (!this.carScene) return;

		if (momentum.accelerate) {
			this.carSpeed += this.acceleration;
		}
		if (momentum.decelerate) {
			this.carSpeed -= this.brakePower;
		}

		// Steering
		if (momentum.left) {
			this.steeringAngle += this.steeringSpeed;
		}
		if (momentum.right) {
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

		this.carSpeed = THREE.MathUtils.clamp(this.carSpeed, -0.1, this.maxSpeed);

		// Apply steering to car rotation
		this.carScene.rotation.y += this.steeringAngle * this.carSpeed;

		// Move car forward based on its rotation
		if (Math.abs(this.carSpeed) > 0.001) {
			const direction = new THREE.Vector3(0, 0, 1);
			direction.applyQuaternion(this.carScene.quaternion);
			this.carScene.position.add(direction.multiplyScalar(this.carSpeed));
		}
	}
}
