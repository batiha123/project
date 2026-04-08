<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Run Planner Test</title>

<!-- Leaflet CSS -->
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />

<!-- Leaflet Routing Machine CSS -->
<link rel="stylesheet" href="https://unpkg.com/leaflet-routing-machine@latest/dist/leaflet-routing-machine.css" />

<!-- Leaflet JS -->
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<!-- Leaflet Routing Machine JS -->
<script src="https://unpkg.com/leaflet-routing-machine@latest/dist/leaflet-routing-machine.js"></script>

</head>
<body>

<h2>Plan Your Next Run</h2>
<div id="map" style="height: 500px;"></div>
<p>Total Distance: <span id="total-distance">0</span> km</p>
<p>Estimated Time: <span id="total-time">0</span> min</p>
<button id="clear-route">Clear Route</button>

<script>
  // Initialize map
  const map = L.map('map').setView([36.8, 10.2], 13); // Change to your city coords

  // Add OpenStreetMap tiles
  L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
      attribution: '&copy; OpenStreetMap contributors'
  }).addTo(map);

  // Initialize routing control
  let waypoints = [];
  let control = L.Routing.control({
      waypoints: waypoints,
      routeWhileDragging: true,
      lineOptions: { styles: [{color: 'blue', opacity: 0.6, weight: 5}] },
      router: L.Routing.osrmv1({serviceUrl: 'https://router.project-osrm.org/route/v1'}),
      draggableWaypoints: true,
      addWaypoints: true
  }).addTo(map);

  // Update distance & time
  control.on('routesfound', function(e){
      const route = e.routes[0];
      const distanceKm = (route.summary.totalDistance / 1000).toFixed(2);
      const timeMin = Math.round(route.summary.totalTime / 60);
      document.getElementById('total-distance').textContent = distanceKm;
      document.getElementById('total-time').textContent = timeMin;
  });

  // Add waypoint on map click
  map.on('click', function(e) {
      const marker = L.marker(e.latlng).addTo(map);
      waypoints.push(e.latlng);
      control.setWaypoints(waypoints);
  });

  // Clear route button
  document.getElementById('clear-route').addEventListener('click', function(){
      waypoints = [];
      control.setWaypoints([]);
      map.eachLayer(function(layer){
          if(layer instanceof L.Marker) map.removeLayer(layer);
      });
      document.getElementById('total-distance').textContent = 0;
      document.getElementById('total-time').textContent = 0;
  });
</script>

</body>
</html>
