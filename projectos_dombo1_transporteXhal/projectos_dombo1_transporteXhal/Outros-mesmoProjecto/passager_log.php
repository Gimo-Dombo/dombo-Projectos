<?php
// passenger_log.php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $vehicle_number = $_POST['vehicle_number'];
    $stop_name = $_POST['stop_name'];
    $boarding_passengers = $_POST['boarding_passengers'];
    $alighting_passengers = $_POST['alighting_passengers'];
    $timestamp = date('Y-m-d H:i:s');

    // Simulação de banco de dados
    $data = json_decode(file_get_contents('passenger_logs.json'), true);
    $data[] = [
        "vehicle_number" => $vehicle_number,
        "stop_name" => $stop_name,
        "boarding_passengers" => $boarding_passengers,
        "alighting_passengers" => $alighting_passengers,
        "timestamp" => $timestamp
    ];
    file_put_contents('passenger_logs.json', json_encode($data));

    echo json_encode(["status" => "success", "message" => "Registro atualizado com sucesso."]);
}
?>