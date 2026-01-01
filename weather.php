<?php
if (isset($_GET['city'])) {
    $city = $_GET['city'];
    $apiKey = '36d50be362594e069ef41f85b9087ef0';
    $url = "https://api.openweathermap.org/data/2.5/weather?q=$city&appid=$apiKey";
    $response = file_get_contents($url);
    $data = json_decode($response, true);
     
    
    if ($data['cod'] == 200) { 
        $tempC = $data['main']['temp'] - 273.15;
        $weather = $data['weather'][0]['description'];
        $humidity = $data['main']['humidity'];
        $wind = $data['wind']['speed'];

        echo "<h3>Weather in $city</h3>";
        echo "Temperature: " . round($tempC, 1) . "°C<br>";
        echo "Condition: " . ucfirst($weather) . "<br>";
        echo "Humidity: " . $humidity . "%<br>";
        echo "Wind Speed: " . $wind . " m/s<br>";
    } else {
        echo "City not found. Please try again!";
    }
}
?>



<!DOCTYPE html>
<html>
<head>
    <title>Weather App</title>
</head>
<body>
    <h2>Weather App</h2>
    <form method="GET" action="">
        <input type="text" name="city" placeholder="Enter city name" required>
        <button type="submit">Get Weather</button>
    </form>
</body>
</html>