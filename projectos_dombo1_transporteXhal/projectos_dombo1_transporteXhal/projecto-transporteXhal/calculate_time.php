<?php
// calculate_time.php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $start_time = $_POST['start_time'];
    $end_time = $_POST['end_time'];

    $start = strtotime($start_time);
    $end = strtotime($end_time);
    $duration = $end - $start;

    $hours = floor($duration / 3600);
    $minutes = floor(($duration % 3600) / 60);

    echo json_encode(["hours" => $hours, "minutes" => $minutes]);
}
?>