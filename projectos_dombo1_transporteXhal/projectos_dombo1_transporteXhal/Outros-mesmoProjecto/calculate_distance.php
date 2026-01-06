<<?php
// calculate_distance.php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $start_lat = $_POST['start_lat'];
    $start_lng = $_POST['start_lng'];
    $end_lat = $_POST['end_lat'];
    $end_lng = $_POST['end_lng'];
    $rate_per_km = $_POST['rate_per_km'];

    // Função para calcular distância entre coordenadas (Haversine Formula)
    function calculateDistance($lat1, $lng1, $lat2, $lng2) {
        $earth_radius = 6371; // Raio da Terra em km
        $dlat = deg2rad($lat2 - $lat1);
        $dlng = deg2rad($lng2 - $lng1);
        $a = sin($dlat / 2) * sin($dlat / 2) +
            cos(deg2rad($lat1)) * cos(deg2rad($lat2)) *
            sin($dlng / 2) * sin($dlng / 2);
        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));
        return $earth_radius * $c; // Distância em km
    }

    $distance = calculateDistance($start_lat, $start_lng, $end_lat, $end_lng);
    $total_cost = $distance * $rate_per_km;

    echo json_encode([
        "distance" => round($distance, 2),
        "total_cost" => round($total_cost, 2)
    ]);
}
?>