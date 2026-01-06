<?php
// vehicle_maintenance_alert.php
if ($_SERVER['REQUEST_METHOD'] == 'GET') {
    $data = json_decode(file_get_contents(/*'vehicle_logs.json'*/ 'vehicle_maintenance_alert.js'), true);

    $alerts = array_filter($data, function ($vehicle) {
        return $vehicle['mileage'] >= 10000; // Exemplo: Alerta para manutenção a cada 10.000 km
    });

    echo json_encode($alerts);
}
?>