<?php
// Inclui o arquivo de configuração para carregar as funções e iniciar a sessão
require_once 'config.php';  // Apenas inclua, sem declarar a função de novo

// Aqui você pode usar as funções definidas em config.php

// Exemplo de uso:
$filas = exibirFilas();
echo "Fila Prioritária: " . implode(", ", $filas['prioritaria']) . "<br>";
echo "Fila Regular: " . implode(", ", $filas['regular']);
?>
