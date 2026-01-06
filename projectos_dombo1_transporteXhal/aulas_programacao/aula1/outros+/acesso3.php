<?php

if (!function_exists('verificar_acesso')) {
    function verificar_acesso(array $cargosPermitidos = []) {
        global $mysqli;

        if (empty($_SESSION['cargo']) || !in_array($_SESSION['cargo'], $cargosPermitidos)) {
            $data = date("Y-m-d H:i:s");
            $ip = $_SERVER['REMOTE_ADDR'] ?? 'IP desconhecido';
            $usuario = $_SESSION['email'] ?? 'usuário não autenticado';
            $pagina = $_SERVER['REQUEST_URI'];

            // Grava no banco de dados
            $usuario = $mysqli->real_escape_string($usuario);
            $pagina = $mysqli->real_escape_string($pagina);
            $ip = $mysqli->real_escape_string($ip);

            $sql = "INSERT INTO logs_acessos_negados (data_hora, email, ip, pagina)
                    VALUES ('$data', '$usuario', '$ip', '$pagina')";

            $mysqli->query($sql);

            header("Location: login.php?erro=acesso_negado");
            exit();
        }
    }
}

?>
