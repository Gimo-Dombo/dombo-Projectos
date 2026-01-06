<?php
// define_routes.php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $origin = $_POST['origin'];
    $destination = $_POST['destination'];

    // Simulação de cálculo automático
    $route = [
        "origin" => $origin,
        "destination" => $destination,
        "distance" => rand(5, 50) // Simulando distância em km
    ];

    echo json_encode($route);
}
?>