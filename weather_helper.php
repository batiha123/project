<?php
// Small weather helper for the runner widgets.
define('WEATHERAPI_KEY', 'YOUR_API_KEY_HERE'); // <-- PASTE YOUR KEY HERE

// Get weather data for a city name.
function getWeatherByCity($city = "London") {
    $api_key = WEATHERAPI_KEY;
    
    // Build the API URL.
    $url = "http://api.weatherapi.com/v1/current.json?key=$api_key&q=" . urlencode($city) . "&aqi=no";
    
    // Call the weather service.
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 5);
    $response = curl_exec($ch);
    $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    
    if ($http_code == 200 && $response) {
        $data = json_decode($response, true);
        
        if (isset($data['current'])) {
            return [
                'temp' => round($data['current']['temp_c']),
                'feels_like' => round($data['current']['feelslike_c']),
                'humidity' => $data['current']['humidity'],
                'condition' => $data['current']['condition']['text'],
                'icon' => $data['current']['condition']['icon'], // Full URL
                'wind_speed' => round($data['current']['wind_kph']),
                'city' => $data['location']['name'],
                'country' => $data['location']['country'],
                'local_time' => $data['location']['localtime']
            ];
        }
    }
    
    // Use fallback data if the API does not respond.
    return getFallbackWeather();
}

// Get weather data from map coordinates.
function getWeatherByCoords($lat, $lon) {
    $api_key = WEATHERAPI_KEY;
    
    // WeatherAPI accepts "lat,lon" format
    $url = "http://api.weatherapi.com/v1/current.json?key=$api_key&q=$lat,$lon&aqi=no";
    
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 5);
    $response = curl_exec($ch);
    curl_close($ch);
    
    if ($response) {
        $data = json_decode($response, true);
        
        if (isset($data['current'])) {
            return [
                'temp' => round($data['current']['temp_c']),
                'feels_like' => round($data['current']['feelslike_c']),
                'condition' => $data['current']['condition']['text'],
                'icon' => $data['current']['condition']['icon'],
                'wind_speed' => round($data['current']['wind_kph']),
                'city' => $data['location']['name'],
                'country' => $data['location']['country']
            ];
        }
    }
    
    return getFallbackWeather();
}

// Suggest the best time to run based on temperature.
function getBestRunningTime($temp) {
    if ($temp > 28) return 'Early Morning (5-7 AM)';
    if ($temp > 22) return 'Morning (6-8 AM)';
    if ($temp > 15) return 'Late Afternoon (4-6 PM)';
    if ($temp > 10) return 'Midday (11 AM-1 PM)';
    return 'Afternoon (2-4 PM)';
}

// Turn the weather text into a short running tip.
function getRunningCondition($weather_data) {
    $condition = strtolower($weather_data['condition']);
    $temp = $weather_data['temp'];
    
    if (strpos($condition, 'rain') !== false) return '🌧️ Bring rain gear';
    if (strpos($condition, 'snow') !== false) return '❄️ Better run indoors';
    if (strpos($condition, 'sunny') !== false || strpos($condition, 'clear') !== false) {
        return '☀️ Perfect running weather!';
    }
    if (strpos($condition, 'cloud') !== false) return '⛅ Good running conditions';
    if ($temp > 28) return '🔥 Stay hydrated!';
    if ($temp < 5) return '🧥 Dress warmly';
    
    return '👟 Good day for a run';
}

// Simple backup weather data when the API is unavailable.
function getFallbackWeather() {
    // Return realistic dummy data
    $temps = [16, 18, 20, 22, 19, 17];
    $conditions = ['Sunny', 'Partly cloudy', 'Clear', 'Overcast'];
    $icons = [
        '//cdn.weatherapi.com/weather/64x64/day/113.png',
        '//cdn.weatherapi.com/weather/64x64/day/116.png'
    ];
    
    return [
        'temp' => $temps[array_rand($temps)],
        'feels_like' => $temps[array_rand($temps)],
        'humidity' => rand(50, 80),
        'condition' => $conditions[array_rand($conditions)],
        'icon' => $icons[array_rand($icons)],
        'wind_speed' => rand(5, 15),
        'city' => 'Local Area',
        'country' => '',
        'local_time' => date('Y-m-d H:i')
    ];
}
?>