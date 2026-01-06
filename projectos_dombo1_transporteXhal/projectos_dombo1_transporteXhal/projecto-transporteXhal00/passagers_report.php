<?php
// passengers_report.php
if ($_SERVER['REQUEST_METHOD'] == 'GET') {
    $route_id = $_GET['route_id'];

    $data = json_decode(file_get_contents('passenger_logs.json'), true);
    $report = array_filter($data, function ($log) use ($route_id) {
        return $log['route_id'] === $route_id;
    });

    $totalPassengers = array_reduce($report, function ($carry, $log) {
        return $carry + $log['passenger_count'];
    }, 0);

    echo json_encode(["route_id" => $route_id, "total_passengers" => $totalPassengers]);
}
?>