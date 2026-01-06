<?php
// route.php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $start = $_POST['start'];
    $end = $_POST['end'];

    // Simulação de distância
    $distance = rand(10, 100); // em km
    $price_per_km = 50; // Meticais

    $total_cost = $distance * $price_per_km;

    echo json_encode(["distance" => $distance, "cost" => $total_cost]);
}
?>