<?php
// chat.php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $message = $_POST['message'];
    $user = $_POST['user'];

    $data = json_decode(file_get_contents('chat.json'), true);
    $data[] = ["user" => $user, "message" => $message];
    file_put_contents('chat.json', json_encode($data));

    echo json_encode(["status" => "success"]);
} elseif ($_SERVER['REQUEST_METHOD'] == 'GET') {
    echo file_get_contents('chat.json');
}
?>