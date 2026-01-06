<?php
// calculate_trip_time.php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $departure_time = $_POST['departure_time'];
    $arrival_time = $_POST['arrival_time'];

    $start = new DateTime($departure_time);
    $end = new DateTime($arrival_time);
    $interval = $start->diff($end);

    echo json_encode([
        "hours" => $interval->h,
        "minutes" => $interval->i,
        "seconds" => $interval->s
    ]);
}
?>