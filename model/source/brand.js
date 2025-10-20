import * as THREE from 'three';
import { GLTFLoader } from '/library/three/examples/jsm/loaders/GLTFLoader.js';
import { OrbitControls } from '/library/three/examples/jsm/controls/OrbitControls.js';
import { DRACOLoader } from '/library/three/examples/jsm/loaders/DRACOLoader.js';

const container = document.getElementById("brand");

const scene = new THREE.Scene();
scene.background = new THREE.Color(0x111111);

const camera = new THREE.PerspectiveCamera(75, container.offsetWidth / container.offsetHeight, 0.1, 1000);
camera.position.set(2, 1, 2);

const renderer = new THREE.WebGLRenderer({ antialias: true });
renderer.setSize(container.offsetWidth, container.offsetHeight);
renderer.setPixelRatio(window.devicePixelRatio);
renderer.shadowMap.enabled = true;
renderer.shadowMap.type = THREE.PCFSoftShadowMap;

container.appendChild(renderer.domElement);

const controls = new OrbitControls(camera, renderer.domElement);
controls.enableDamping = true;
controls.dampingFactor = 0.05;
controls.target.set(0, 1, 0);

const ambientLight = new THREE.AmbientLight(0x404040, 2);
scene.add(ambientLight);

const directionalLight = new THREE.DirectionalLight(0xffffff, 2);
directionalLight.position.set(5, 10, 7);
directionalLight.castShadow = true;
scene.add(directionalLight);

const floorGeometry = new THREE.PlaneGeometry(20, 20);
const floorMaterial = new THREE.MeshStandardMaterial({
	color: 0x333333,
	roughness: 0.8,
	metalness: 0.2
});
const floor = new THREE.Mesh(floorGeometry, floorMaterial);
floor.rotation.x = -Math.PI / 2;
floor.receiveShadow = true;
scene.add(floor);

const gridHelper = new THREE.GridHelper(20, 20, 0x444444, 0x222222);
scene.add(gridHelper);

const loader = new GLTFLoader();

// Set up DRACO loader for compressed models (optional but recommended)
const dracoLoader = new DRACOLoader();
dracoLoader.setDecoderPath('/library/three/examples/jsm/libs/draco/');
loader.setDRACOLoader(dracoLoader);

let carModel;

function getDirectory(path) {
	return path.substring(0, path.lastIndexOf('/') + 1);
}

async function loadModel(filepath) {
	try {
		console.log('Loading model from:', filepath);

		// Set the resource path so loader knows where to find .bin and texture files
		const resourcePath = getDirectory(filepath);

		const gltf = await new Promise((resolve, reject) => {
			loader.load(
				filepath,
				(gltf) => resolve(gltf),
				(progress) => {
					console.log('Loading progress:', (progress.loaded / progress.total * 100).toFixed(2) + '%');
				},
				(error) => reject(error)
			);
		});

		console.log('GLTF loaded successfully:', gltf);

		carModel = gltf.scene;

		// Enable shadows
		carModel.traverse((child) => {
			if (child.isMesh) {
				child.castShadow = true;
				child.receiveShadow = true;

				// Improve material rendering
				if (child.material) {
					child.material.needsUpdate = true;
				}
			}
		});

		// Simple scaling and positioning (skip complex bounding box calculations)
		// carModel.scale.set(1, 1, 1);
		carModel.position.set(0, 0, 0);

		scene.add(carModel);

	} catch (error) {
		console.error('Error loading 3D model:', error);
	}
}

// Animation loop
function animate() {
	requestAnimationFrame(animate);

	controls.update();

	if (carModel) {
		carModel.rotation.y += 0.005;
	}

	renderer.render(scene, camera);
}

function onWindowResize() {
	camera.aspect = container.offsetWidth / container.offsetHeight;
	camera.updateProjectionMatrix();
	renderer.setSize(container.offsetWidth, container.offsetHeight);
}

window.addEventListener('resize', onWindowResize);

async function initialize() {
	await loadModel('/asset/3d/koenigsegg/scene.glb');
	animate();
}

initialize();
