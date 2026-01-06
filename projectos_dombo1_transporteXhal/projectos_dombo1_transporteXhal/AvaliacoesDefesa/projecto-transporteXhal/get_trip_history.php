<?php
// get_trip_history.php
if ($_SERVER['REQUEST_METHOD'] == 'GET') {
    $vehicle_number = $_GET['vehicle_number'];

    $data = json_decode(file_get_contents('trip_logs.json'), true);
    $history = array_filter($data, function ($trip) use ($vehicle_number) {
        return $trip['vehicle_number'] === $vehicle_number;
    });

    echo json_encode($history);
}
?>