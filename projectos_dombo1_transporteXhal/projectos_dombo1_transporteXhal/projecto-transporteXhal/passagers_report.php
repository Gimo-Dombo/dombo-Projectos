<?php

include 'db.php';
session_start();

// passengers_report.php
if ($_SERVER['REQUEST_METHOD'] == 'GET') {
    $route_id = $_GET['rota_id'];

    $data = json_decode(file_get_contents('passager_log.json'), true);
    $report = array_filter($data, function ($log) use ($route_id) {
        return $log['rota_id'] === $route_id;
    });

    $totalPassengers = array_reduce($report, function ($carry, $log) {
        return $carry + $log['passenger_count'];
    }, 0);

    echo json_encode(["rota_id" => $route_id, "total_passengers" => $totalPassengers]);
}
?>