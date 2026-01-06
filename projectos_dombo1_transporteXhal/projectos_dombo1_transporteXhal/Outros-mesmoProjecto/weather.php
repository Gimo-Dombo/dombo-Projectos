<?php
// weather.php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $city = $_POST['city'];
    $apiKey = "SEU_API_KEY"; // Substitua pelo seu OpenWeather API Key.
    $url = "https://api.openweathermap.org/data/2.5/weather?q=$city&units=metric&lang=pt&appid=$apiKey";

    $response = file_get_contents($url);
    echo $response;
}
?>