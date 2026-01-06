<?php
// passenger.php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $route_id = $_POST['route_id'];
    $boarding = $_POST['boarding'];
    $alighting = $_POST['alighting'];
    $timestamp = date('Y-m-d H:i:s');

    // Simulação de banco de dados
    $data = json_decode(file_get_contents('passenger.json'), true);
    $data[] = [
        "route_id" => $route_id,
        "boarding" => $boarding,
        "alighting" => $alighting,
        "timestamp" => $timestamp
    ];
    file_put_contents('passenger.json', json_encode($data));

    echo json_encode(["status" => "success"]);
}
?>