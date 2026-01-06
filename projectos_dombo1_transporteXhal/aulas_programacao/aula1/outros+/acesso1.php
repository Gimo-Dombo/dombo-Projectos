<?php


/**
 * Garante que o usuário logado tenha um dos cargos permitidos.
 * Se não, interrompe a execução.
 * @param array $cargosPermitidos — ex: ['administrador','patrao']
 */
 /*  function verificar_acesso($cargosPermitidos = []) {
    if (!isset($_SESSION['cargo'])
     || !in_array($_SESSION['cargo'], $cargosPermitidos)) {
        die("Acesso negado.");
    }
}


if (!function_exists('verificar_acesso')) {
    function verificar_acesso($cargosPermitidos = []) {
        if (!isset($_SESSION['cargo'])
         || !in_array($_SESSION['cargo'], $cargosPermitidos)) {
            die("Acesso negado.");
        }
    }
}
    */

    
// Inicia a sessão, caso ainda não tenha sido iniciada
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Define a função apenas se ainda não existir
if (!function_exists('verificar_acesso')) {
    /**
     * Verifica se o usuário possui um dos cargos permitidos.
     *
     * @param array $cargosPermitidos Lista de cargos autorizados
     */
    function verificar_acesso(array $cargosPermitidos = []) {
        // Verifica se o cargo está definido na sessão e se está na lista de permitidos
        if (!isset($_SESSION['cargo']) || !in_array($_SESSION['cargo'], $cargosPermitidos)) {
            // Cabeçalho para prevenir cache e mostrar acesso negado
            header('HTTP/1.1 403 Forbidden');
            echo "<h2 style='color: red; font-family: sans-serif;'>Acesso negado.</h2>";
            exit;
        }
    }
}
?>


