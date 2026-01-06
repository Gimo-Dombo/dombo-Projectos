<<?php
// register_owner_vehicle.php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $owner_name = $_POST['owner_name'];
    $owner_contact = $_POST['owner_contact'];
    $vehicle_number = $_POST['vehicle_number'];
    $vehicle_type = $_POST['vehicle_type'];

    // Simulação de banco de dados
    $data = json_decode(file_get_contents('owners_vehicles.json'), true);
    $data[] = [
        "owner_name" => $owner_name,
        "owner_contact" => $owner_contact,
        "vehicle_number" => $vehicle_number,
        "vehicle_type" => $vehicle_type
    ];
    file_put_contents('owners_vehicles.json', json_encode($data));

    echo json_encode(["status" => "success", "message" => "Registro de proprietário e veículo concluído."]);
}
?>