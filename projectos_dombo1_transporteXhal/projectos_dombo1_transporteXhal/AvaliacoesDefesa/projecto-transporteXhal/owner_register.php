<?php
// owner_register.php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $vehicle_number = $_POST['vehicle_number'];
    $contact = $_POST['contact'];

    // Simulação de banco de dados
    $data = json_decode(file_get_contents('owners.json'), true);
    $data[] = [
        "name" => $name,
        "vehicle_number" => $vehicle_number,
        "contact" => $contact
    ];
    file_put_contents('owners.json', json_encode($data));

    echo json_encode(["status" => "success", "message" => "Proprietário registrado com sucesso."]);
}
?>