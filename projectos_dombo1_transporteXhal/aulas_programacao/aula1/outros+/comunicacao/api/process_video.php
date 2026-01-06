<?php
require __DIR__ . '/../../php/conexao.php';

// Este script pode ser executado via cron job para processar vídeos em segundo plano

// Estabelecer conexão com MySQLi
//$mysqli = getMysqliConnection();

if ($mysqli->connect_error) {
    die("Erro de conexão: " . $mysqli->connect_error);
}

// Consulta para obter vídeos não processados
$sql = "SELECT id, caminho FROM midias 
        WHERE tipo = 'video' AND status = 'concluído' 
        AND duracao IS NULL LIMIT 5";

$result = $mysqli->query($sql);

if (!$result) {
    die("Erro na consulta: " . $mysqli->error);
}

$processed = 0;

while ($midia = $result->fetch_assoc()) {
    $caminhoAbsoluto = __DIR__ . '/../../' . $midia['caminho'];
    
    if (!file_exists($caminhoAbsoluto)) {
        // Registrar vídeo não encontrado
        error_log("Arquivo não encontrado: " . $caminhoAbsoluto);
        continue;
    }
    
    // Usar FFmpeg para obter duração (requer FFmpeg instalado)
    $comando = "ffprobe -v error -show_entries format=duration -of default=noprint_wrappers=1:nokey=1 " . 
        escapeshellarg($caminhoAbsoluto);
    $output = shell_exec($comando);
    $duracao = (int)round(floatval($output));
    
    if ($duracao > 0) {
        $updateSql = "UPDATE midias SET duracao = $duracao WHERE id = " . (int)$midia['id'];
        
        if (!$mysqli->query($updateSql)) {
            error_log("Erro ao atualizar duração: " . $mysqli->error);
            continue;
        }
        
        $processed++;
    } else {
        error_log("Duração inválida para o vídeo ID: " . $midia['id']);
    }
}

$result->free();

// Registrar resultado do processamento
$logMessage = "Processamento concluído. Vídeos processados: $processed";
error_log($logMessage);
echo $logMessage . "\n";

// Fechar conexão
$mysqli->close();