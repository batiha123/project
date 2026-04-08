// Set up the map on page load.
let map = L.map('map').setView([40.7128, -74.0060], 13);

// Add the OpenStreetMap layer.
L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    attribution: '© OpenStreetMap'
}).addTo(map);

// Keep track of the current drawing state.
let canDraw = false;
let points = [];
let markers = [];
let polyline = null;

// Auto-load a saved route if the page provides one.
if (userData.routeToLoad) {
    loadRouteData(userData.routeToLoad.id, userData.routeToLoad.route_data);
}

// Draw a saved route on the map.
function loadRouteData(routeId, routeData) {
    try {
        clearRoute(); // Clear existing route
        
        points = JSON.parse(routeData);
        
        if (points.length > 0) {
            // Draw the route
            polyline = L.polyline(points, {
                color: '#28a745',
                weight: 4,
                opacity: 0.7
            }).addTo(map);
            
            // Add markers for each point
            points.forEach(function(point, index) {
                let marker = L.circleMarker(point, {
                    radius: 5,
                    color: '#28a745',
                    fillColor: '#fff',
                    fillOpacity: 1,
                    weight: 2
                }).addTo(map);
                markers.push(marker);
            });
            
            // Fit map to route bounds
            map.fitBounds(polyline.getBounds());
            
            // Update UI
            updateDistance();
            document.getElementById('statusText').textContent = 'Route loaded (' + points.length + ' points)';
            document.getElementById('statusText').style.color = '#28a745';
            
            // Highlight the route item
            let routeElement = document.getElementById('route-' + routeId);
            if (routeElement) {
                routeElement.style.background = '#e8f5e8';
                routeElement.style.borderLeftColor = '#28a745';
                
                // Scroll to it
                routeElement.scrollIntoView({behavior: 'smooth', block: 'nearest'});
            }
            
            // Disable drawing mode
            canDraw = false;
            document.getElementById('startBtn').innerHTML = '✏️ Start Drawing';
            document.getElementById('startBtn').style.background = '#28a745';
        }
    } catch (error) {
        console.error("Error loading route:", error);
        alert("Error loading route data");
    }
}

// Ask the server for route data, then draw it.
function loadSavedRoute(routeId) {
    // Highlight loading state
    let routeElement = document.getElementById('route-' + routeId);
    if (routeElement) {
        routeElement.style.background = '#fff3cd';
    }
    
    // Make AJAX request to get route data
    fetch('get_route_data.php?id=' + routeId)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                loadRouteData(routeId, data.route_data);
            } else {
                alert("Error loading route: " + data.message);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert("Failed to load route");
        });
}

// Put the map into drawing mode.
function startDrawing() {
    clearRoute(); // Clear any loaded route first
    canDraw = true;
    document.getElementById('statusText').textContent = 'Click on the map to add points!';
    document.getElementById('statusText').style.color = 'green';
    document.getElementById('startBtn').innerHTML = '✅ Drawing...';
    document.getElementById('startBtn').style.background = '#28a745';
    
    // Clear form
    document.getElementById('route_name').value = '';
}

// Remove the current route and reset the form.
function clearRoute() {
    canDraw = false;
    points = [];
    
    // Remove all markers
    markers.forEach(function(marker) {
        map.removeLayer(marker);
    });
    markers = [];
    
    // Remove polyline
    if (polyline) {
        map.removeLayer(polyline);
        polyline = null;
    }
    
    // Reset route items highlighting
    document.querySelectorAll('.route-item').forEach(function(item) {
        item.style.background = '#f8f9fa';
        item.style.borderLeftColor = '#0095f6';
    });
    
    // Update UI
    document.getElementById('distanceDisplay').textContent = '0 km';
    document.getElementById('distance').value = '0';
    document.getElementById('route_data').value = '';
    document.getElementById('statusText').textContent = 'Click "Start Drawing" first';
    document.getElementById('statusText').style.color = '#666';
    document.getElementById('startBtn').innerHTML = '✏️ Start Drawing';
    document.getElementById('startBtn').style.background = '#28a745';
}

// Add a new point when the user clicks the map.
map.on('click', function(e) {
    if (!canDraw) {
        return;
    }
    
    // Add point
    points.push([e.latlng.lat, e.latlng.lng]);
    
    // Add marker
    let marker = L.circleMarker(e.latlng, {
        radius: 6,
        color: '#0095f6',
        fillColor: '#fff',
        fillOpacity: 1,
        weight: 2
    }).addTo(map);
    markers.push(marker);
    
    // Draw line between points
    if (points.length > 1) {
        if (polyline) {
            map.removeLayer(polyline);
        }
        polyline = L.polyline(points, {
            color: '#0095f6',
            weight: 4,
            opacity: 0.7
        }).addTo(map);
    }
    
    // Update distance
    updateDistance();
    document.getElementById('statusText').textContent = points.length + ' points added';
});

// Recalculate the route distance.
function updateDistance() {
    let totalDistance = 0;
    for (let i = 1; i < points.length; i++) {
        let lat1 = points[i-1][0];
        let lng1 = points[i-1][1];
        let lat2 = points[i][0];
        let lng2 = points[i][1];
        
        // Distance calculation
        let R = 6371;
        let dLat = (lat2 - lat1) * Math.PI / 180;
        let dLon = (lng2 - lng1) * Math.PI / 180;
        let a = Math.sin(dLat/2) * Math.sin(dLat/2) +
                Math.cos(lat1 * Math.PI / 180) * Math.cos(lat2 * Math.PI / 180) *
                Math.sin(dLon/2) * Math.sin(dLon/2);
        let c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1-a));
        totalDistance += R * c;
    }
    
    // Update display
    document.getElementById('distanceDisplay').textContent = totalDistance.toFixed(2) + ' km';
    document.getElementById('distance').value = totalDistance.toFixed(2);
    document.getElementById('route_data').value = JSON.stringify(points);
}

// Make sure the route is valid before saving.
function validateRoute() {
    if (points.length < 2) {
        alert("Please draw a route with at least 2 points!");
        return false;
    }
    
    let routeName = document.getElementById('route_name').value.trim();
    if (routeName === '') {
        alert("Please enter a route name!");
        return false;
    }
    
    return true;
}

// Keep double-click from zooming while drawing.
map.doubleClickZoom.disable();

// Center the map on the user's location if possible.
if (navigator.geolocation) {
    navigator.geolocation.getCurrentPosition(
        function(position) {
            map.setView([position.coords.latitude, position.coords.longitude], 14);
        },
        function(error) {
            console.log("Geolocation error:", error);
        }
    );
}