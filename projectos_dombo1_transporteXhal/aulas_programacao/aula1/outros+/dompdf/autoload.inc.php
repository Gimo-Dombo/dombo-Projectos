<?php
// Caminho base do DomPDF
$baseDir = __DIR__;

// Registra o autoload manual das classes
spl_autoload_register(function ($class) use ($baseDir) {
    // Substitui os separadores de namespace por barras de diretório
    $classPath = str_replace('\\', '/', $class);

    // Monta o caminho completo para o arquivo da classe
    $file = $baseDir . '/' . $classPath . '.php';

    // Inclui o arquivo, se existir
    if (file_exists($file)) {
        require_once $file;
    }
});
