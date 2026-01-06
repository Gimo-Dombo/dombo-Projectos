<?php
// weather_forecast.php
if ($_SERVER['REQUEST_METHOD'] == 'GET') {
    $location = $_GET['location'];
    $apiKey = 'YOUR_API_KEY'; // Substitua pela sua chave de API

    $url = "https://api.openweathermap.org/data/2.5/weather?q=" . urlencode($location) . "&appid=" . $apiKey . "&units=metric";
    $response = file_get_contents($url);

    if ($response) {
        echo $response;
    } else {
        echo json_encode(["error" => "Não foi possível obter os dados de previsão do tempo."]);
    }
}
?>