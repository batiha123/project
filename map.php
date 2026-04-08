<?php
session_start();
include 'connexion.php';

// Keep guests out of the route planner.
if (!isset($_SESSION['user_id'])) {
    header("Location: register.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$username = "Runner";

// Load the current user's name for the header.
$user_query = mysqli_query($conn, "SELECT username FROM users WHERE id = $user_id");
if ($row = mysqli_fetch_assoc($user_query)) {
    $username = $row['username'];
}

// Save a new route when the form is submitted.
$message = "";
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['save_route'])) {
    $route_name = mysqli_real_escape_string($conn, trim($_POST['route_name']));
    $distance = floatval($_POST['distance']);
    $route_data = mysqli_real_escape_string($conn, $_POST['route_data']);
    
    if (!empty($route_name) && $distance > 0) {
        $query = "INSERT INTO runs (user_id, title, distance_km, route_data) 
                  VALUES ($user_id, '$route_name', $distance, '$route_data')";
        
        if (mysqli_query($conn, $query)) {
            $_SESSION['success_message'] = "Route saved successfully!";
            // Redirect so refresh does not resubmit the form.
            header("Location: map.php?success=1");
            exit();
        } else {
            $message = "<div style='background:#f8d7da;color:#721c24;padding:10px;border-radius:5px;margin-bottom:15px;'>
                        Error: " . mysqli_error($conn) . "
                        </div>";
        }
    }
}

// Show the success message after the redirect.
if (isset($_SESSION['success_message'])) {
    $message = "<div style='background:#d4edda;color:#155724;padding:10px;border-radius:5px;margin-bottom:15px;'>
                " . $_SESSION['success_message'] . " <a href='feed.php' style='color:#0c5460;'>View in feed</a>
                </div>";
    unset($_SESSION['success_message']);
}

// Load the latest saved routes for the sidebar.
$saved_runs = mysqli_query($conn, "
    SELECT * FROM runs 
    WHERE user_id = $user_id 
    ORDER BY created_at DESC
    LIMIT 10
");

// Load one route if the URL asks for it.
$load_route_id = isset($_GET['load']) ? (int)$_GET['load'] : 0;
$route_to_load = null;
if ($load_route_id > 0) {
    $load_query = mysqli_query($conn, "SELECT * FROM runs WHERE id = $load_route_id AND user_id = $user_id");
    $route_to_load = mysqli_fetch_assoc($load_query);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Route Planner - Where Runners Meet</title>
    <!-- External CSS -->
    <link rel="stylesheet" href="map.css">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
</head>
<body>
    <header>
        <div class="logo">🏃‍♂️ Route Planner</div>
        <div class="user-info">
            <span>Hello, <?php echo htmlspecialchars($username); ?>!</span>
            <a href="feed.php" style="color:#0095f6;text-decoration:none;">← Back to Feed</a>
        </div>
    </header>
    
    <div class="container">
        <!-- Map area -->
        <div class="map-container">
            <div id="map"></div>
        </div>
        
            <!-- Right-side controls and saved routes -->
        <div class="sidebar">
            <h2>Plan Your Route</h2>
            
            <?php echo $message; ?>
            
            <?php if($route_to_load): ?>
            <div class="route-details">
                <strong>📍 Loaded Route:</strong> <?php echo htmlspecialchars($route_to_load['title']); ?>
                <br>
                <small><?php echo $route_to_load['distance_km']; ?> km • Click "Start Drawing" to plan a new route</small>
            </div>
            <?php endif; ?>
            
            <div class="info-box">
                <strong>📝 How to use:</strong><br>
                1. Click <strong>"Start Drawing"</strong> button<br>
                2. Click on map to add points<br>
                3. Click <strong>"Clear Route"</strong> when done<br>
                4. Enter name and save!
            </div>
            
            <div class="draw-controls">
                <button onclick="startDrawing()" class="btn draw-start" id="startBtn">
                    ✏️ Start Drawing
                </button>
                <button onclick="clearRoute()" class="btn draw-clear">
                    🗑️ Clear Route
                </button>
                <div style="margin-top: 10px; color: #666;">
                    Status: <span id="statusText">Click "Start Drawing" first</span>
                </div>
            </div>
            
            <div class="distance-info">
                <div>Route Distance:</div>
                <div class="distance-value" id="distanceDisplay">0 km</div>
            </div>
            
            <form method="POST" action="" id="routeForm" onsubmit="return validateRoute()">
                <div class="form-group">
                    <label for="route_name">Route Name</label>
                    <input type="text" id="route_name" name="route_name" class="form-control" 
                           placeholder="Morning Run, Park Loop, etc." required>
                </div>
                
                <div class="form-group">
                    <label for="distance">Distance (km)</label>
                    <input type="number" id="distance" name="distance" class="form-control" 
                           step="0.01" min="0.1" max="100" value="0" readonly required>
                </div>
                
                <input type="hidden" name="route_data" id="route_data">
                
                <button type="submit" name="save_route" class="btn btn-primary">
                    💾 Save This Route
                </button>
            </form>
            
            <!-- Saved routes list -->
            <div class="saved-routes">
                <h3>📋 Your Saved Routes</h3>
                
                <?php if(mysqli_num_rows($saved_runs) > 0): ?>
                    <?php while($run = mysqli_fetch_assoc($saved_runs)): ?>
                        <div class="route-item" id="route-<?php echo $run['id']; ?>">
                            <div class="route-header">
                                <span class="route-name"><?php echo htmlspecialchars($run['title']); ?></span>
                                <span class="route-distance"><?php echo $run['distance_km']; ?> km</span>
                            </div>
                            <div class="route-date">
                                Created: <?php echo date('M d, Y', strtotime($run['created_at'])); ?>
                            </div>
                            <div class="route-actions">
                                <button onclick="loadSavedRoute(<?php echo $run['id']; ?>)" 
                                        class="btn btn-success btn-sm">
                                    🗺️ Load on Map
                                </button>
                                <a href="map.php?delete=<?php echo $run['id']; ?>" 
                                   class="btn btn-danger btn-sm"
                                   onclick="return confirm('Delete this route?')">
                                    🗑️ Delete
                                </a>
                            </div>
                        </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <p style="color:#666;text-align:center;padding:20px;">
                        No saved routes yet. Draw one on the map!
                    </p>
                <?php endif; ?>
            </div>
            
            <a href="feed.php" class="back-link">← Back to Feed</a>
        </div>
    </div>

    <!-- Leaflet JS -->
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    
    <script>
        // Set up the map and default view.
        var map = L.map('map').setView([36.8065, 10.1815], 13);
        
        // Add the OpenStreetMap layer.
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '© OpenStreetMap'
        }).addTo(map);
        
        // Track drawing state and saved points.
        var canDraw = false;
        var points = [];
        var markers = [];
        var polyline = null;
        
        // Load a route automatically if one was picked from the sidebar.
        <?php if($route_to_load): ?>
            window.onload = function() {
                loadRouteData(<?php echo $route_to_load['id']; ?>, <?php echo $route_to_load['route_data']; ?>);
            };
        <?php endif; ?>
        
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
                        var marker = L.circleMarker(point, {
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
                    var routeElement = document.getElementById('route-' + routeId);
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
        
        // Fetch route data from the server and then draw it.
        function loadSavedRoute(routeId) {
            // Highlight loading state
            var routeElement = document.getElementById('route-' + routeId);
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
        
        // Switch the map into drawing mode.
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
        
        // Add a point whenever the user clicks on the map.
        map.on('click', function(e) {
            if (!canDraw) {
                return;
            }
            
            // Add point
            points.push([e.latlng.lat, e.latlng.lng]);
            
            // Add marker
            var marker = L.circleMarker(e.latlng, {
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
        
        // Recalculate the total route distance.
        function updateDistance() {
            var totalDistance = 0;
            for (var i = 1; i < points.length; i++) {
                var lat1 = points[i-1][0];
                var lng1 = points[i-1][1];
                var lat2 = points[i][0];
                var lng2 = points[i][1];
                
                // Distance calculation
                var R = 6371;
                var dLat = (lat2 - lat1) * Math.PI / 180;
                var dLon = (lng2 - lng1) * Math.PI / 180;
                var a = Math.sin(dLat/2) * Math.sin(dLat/2) +
                        Math.cos(lat1 * Math.PI / 180) * Math.cos(lat2 * Math.PI / 180) *
                        Math.sin(dLon/2) * Math.sin(dLon/2);
                var c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1-a));
                totalDistance += R * c;
            }
            
            // Update display
            document.getElementById('distanceDisplay').textContent = totalDistance.toFixed(2) + ' km';
            document.getElementById('distance').value = totalDistance.toFixed(2);
            document.getElementById('route_data').value = JSON.stringify(points);
        }
        
        // Make sure the route has enough points and a name.
        function validateRoute() {
            if (points.length < 2) {
                alert("Please draw a route with at least 2 points!");
                return false;
            }
            
            var routeName = document.getElementById('route_name').value.trim();
            if (routeName === '') {
                alert("Please enter a route name!");
                return false;
            }
            
            return true;
        }
        
        // Keep double-clicks from zooming while drawing.
        map.doubleClickZoom.disable();
        
        // Center the map on the user's location if the browser allows it.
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
    </script>
</body>
</html>