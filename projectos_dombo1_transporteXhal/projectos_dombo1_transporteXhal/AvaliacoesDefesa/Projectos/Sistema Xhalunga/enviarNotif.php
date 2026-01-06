<?php

// includes/notify.php

function sendEmailNotifcation($to, $subject, $message) {
    $headers = "From: dombo1gimo@gmail.com\r\n";
    mail($to, $subject, $message, $headers);
}

// Chame essa funcao quando o estoque estiver baixo

if($produto['quantidade'] < $threshold) {

    sendEmailNotifcation('enoquedombo@gmail.com', 'Estoque baixo', 'O estoque do produto ' . $produto['nome'] . 'esta baixo');
    
}


?>