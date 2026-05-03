const scene = new THREE.Scene();
const camera = new THREE.PerspectiveCamera(75, window.innerWidth / window.innerHeight, 0.1, 1000);
const renderer = new THREE.WebGLRenderer();
renderer.setSize(window.innerWidth, window.innerHeight);
document.getElementById('container').appendChild(renderer.domElement);

// Globe geometry (Sphere)
const geometry = new THREE.SphereGeometry(5, 50, 50);
const texture = new THREE.TextureLoader().load('https://raw.githubusercontent.com/aframevr/aframe/master/examples/images/world.jpg');
const material = new THREE.MeshBasicMaterial({ map: texture });
const sphere = new THREE.Mesh(geometry, material);
scene.add(sphere);

// Camera position
camera.position.z = 15;

// Lights
const ambientLight = new THREE.AmbientLight(0xFFFFFF, 1.2);
scene.add(ambientLight);

// Animation loop
const animate = function () {
    requestAnimationFrame(animate);
    sphere.rotation.y += 0.005; // Rotate the globe
    renderer.render(scene, camera);
};

animate();

// Handle mouse click on the globe
const raycaster = new THREE.Raycaster();
const mouse = new THREE.Vector2();

function onMouseClick(event) {
    // Normalize mouse position
    mouse.x = (event.clientX / window.innerWidth) * 2 - 1;
    mouse.y = -(event.clientY / window.innerHeight) * 2 + 1;

    raycaster.updateMatrixWorld();
    raycaster.setFromCamera(mouse, camera);

    // Find intersection
    const intersects = raycaster.intersectObject(sphere);
    if (intersects.length > 0) {
        const intersection = intersects[0].point;

        // Show information based on the point
        showDestinationInfo(intersection);
    }
}

// Show destination info
function showDestinationInfo(point) {
    // Example: hardcoded data for 3 points
    const destinations = [
        {
            name: 'Paris',
            image: 'https://via.placeholder.com/100',
            description: 'La capitale de la France.',
            coordinates: { lat: 48.8566, lon: 2.3522 }
        },
        {
            name: 'New York',
            image: 'https://via.placeholder.com/100',
            description: 'La ville qui ne dort jamais.',
            coordinates: { lat: 40.7128, lon: -74.0060 }
        },
        {
            name: 'Tokyo',
            image: 'https://via.placeholder.com/100',
            description: 'La capitale du Japon.',
            coordinates: { lat: 35.6762, lon: 139.6503 }
        }
    ];

    let closestDestination = null;
    let minDistance = Infinity;

    // Find closest destination to the clicked point (for simplicity)
    destinations.forEach(destination => {
        const dist = Math.hypot(destination.coordinates.lat - point.x, destination.coordinates.lon - point.y);
        if (dist < minDistance) {
            minDistance = dist;
            closestDestination = destination;
        }
    });

    if (closestDestination) {
        document.getElementById('destinationName').textContent = closestDestination.name;
        document.getElementById('destinationImage').src = closestDestination.image;
        document.getElementById('destinationDescription').textContent = closestDestination.description;
        document.getElementById('infoBox').style.display = 'block';
    }
}

// Event listener for mouse click
window.addEventListener('click', onMouseClick);

// Resize the canvas when the window is resized
window.addEventListener('resize', () => {
    renderer.setSize(window.innerWidth, window.innerHeight);
    camera.aspect = window.innerWidth / window.innerHeight;
    camera.updateProjectionMatrix();
});