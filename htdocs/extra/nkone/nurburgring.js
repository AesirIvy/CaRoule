import * as THREE from "three"
import { ExtrudeGeometry } from "three"

import { asphaltBase64 } from "/extra/asset/texture/asphalt.js"
import { grassBase64 } from "/extra/asset/texture/grass.js"

export class Nurburgring {
	constructor(scene) {
		this.scene = scene
	}

	async loadTexture(textureData) {
		const textureLoader = new THREE.TextureLoader()
		try {
			return await textureLoader.loadAsync(textureData)
		} catch (error) {
			console.error(`Failed to load texture:`, error)
			return new THREE.Texture()
		}
	}

	async createTrack() {
		// Create track shape
		const trackShape = this.createTrackShape()

		// Extrude track geometry
		const extrudeSettings = {
			depth: 0,
			bevelEnabled: true,
			bevelThickness: 0.1,
			bevelSize: 0.1,
			bevelSegments: 1
		}

		const trackGeometry = new ExtrudeGeometry(trackShape, extrudeSettings)
		trackGeometry.rotateX(-Math.PI / 2)
		trackGeometry.computeVertexNormals()

		const trackTexture = await this.loadTexture(asphaltBase64)
		trackTexture.wrapS = THREE.RepeatWrapping
		trackTexture.wrapT = THREE.RepeatWrapping
		trackTexture.repeat.set(0.05, 0.05)

		// Create PBR material
		const trackMaterial = new THREE.MeshStandardMaterial({ map: trackTexture })

		this.track = new THREE.Mesh(trackGeometry, trackMaterial);
		this.track.receiveShadow = true;
		this.track.castShadow = true;
		this.track.position.y = 0.01;

		this.scene.add(this.track);

		// Create environment
		await this.createTrackEnvironment();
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

	async createTrackEnvironment() {
		// Grass area
		const groundGeometry = new THREE.PlaneGeometry(200, 200)
		const groundTexture = await this.loadTexture(grassBase64)
		groundTexture.wrapS = THREE.RepeatWrapping
		groundTexture.wrapT = THREE.RepeatWrapping
		groundTexture.repeat.set(64, 64)
		const groundMaterial = new THREE.MeshStandardMaterial({ map: groundTexture })

		const ground = new THREE.Mesh(groundGeometry, groundMaterial);
		ground.rotation.x = -Math.PI / 2;
		ground.position.y = -0.01;
		ground.receiveShadow = true;
		this.scene.add(ground);
	}
}
