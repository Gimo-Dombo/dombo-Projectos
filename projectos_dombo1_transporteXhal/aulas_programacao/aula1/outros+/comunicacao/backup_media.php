<?php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '230213jd'); // sem espaços ou aspas extras
define('DB_NAME', 'restaurante');

$backupDir = __DIR__ . '/../backups/';
$maxBackups = 5;

// Caminho completo do mysqldump no Laragon
$mysqldumpPath = 'C:\\laragon\\bin\\mysql\\mysql-8.4.3-winx64\\bin\\mysqldump.exe'; // Altere para a versão correta do seu MySQL

// 1. Criar o banco e a tabela
$mysqli = new mysqli(DB_HOST, DB_USER, DB_PASS);
if ($mysqli->connect_error) {
    die("Erro de conexão: " . $mysqli->connect_error);
}
$mysqli->query("CREATE DATABASE IF NOT EXISTS " . DB_NAME . " CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
$mysqli->select_db(DB_NAME);
$createTable = "CREATE TABLE IF NOT EXISTS midias (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT NOT NULL,
    titulo VARCHAR(255) NOT NULL,
    descricao TEXT,
    tipo ENUM('photo', 'video', 'live') NOT NULL,
    status VARCHAR(50) DEFAULT 'preparando',
    caminho VARCHAR(255),
    data_criacao DATETIME DEFAULT CURRENT_TIMESTAMP,
    data_conclusao DATETIME,
    duracao INT
)";
$mysqli->query($createTable);
$mysqli->close();

// 2. Criar pasta de backup se necessário
if (!file_exists($backupDir)) {
    mkdir($backupDir, 0755, true);
}

// 3. Criar arquivo SQL temporário
$backupFile = $backupDir . 'media_backup_' . date('Y-m-d_H-i-s') . '.sql';

// 4. Executar backup usando mysqldump (sem aspas na senha)
$command = "\"$mysqldumpPath\" -u " . DB_USER . " -p" . DB_PASS . " " . DB_NAME . " > \"$backupFile\"";
exec($command, $output, $return_var);

// 5. Verificar sucesso do backup
if ($return_var !== 0) {
    echo "Erro ao executar backup:\n";
    print_r($output);
    die("Falha no backup do banco. Código: $return_var");
}

// 6. Compactar o backup
$zipFile = str_replace('.sql', '.zip', $backupFile);
$zip = new ZipArchive();
if ($zip->open($zipFile, ZipArchive::CREATE) !== TRUE) {
    unlink($backupFile);
    die("Falha ao criar ZIP");
}
$zip->addFile($backupFile, 'media_backup.sql');

// 7. Adicionar uploads (se houver)
$uploadsDir = __DIR__ . '/../uploads/';
if (file_exists($uploadsDir)) {
    $files = new RecursiveIteratorIterator(
        new RecursiveDirectoryIterator($uploadsDir),
        RecursiveIteratorIterator::LEAVES_ONLY
    );
    foreach ($files as $file) {
        if (!$file->isDir()) {
            $filePath = $file->getRealPath();
            $relativePath = 'uploads/' . substr($filePath, strlen($uploadsDir));
            $zip->addFile($filePath, $relativePath);
        }
    }
}

$zip->close();
unlink($backupFile);

// 8. Rotação de backups
$backups = glob($backupDir . 'media_backup_*.zip');
if (count($backups) > $maxBackups) {
    usort($backups, function($a, $b) {
        return filemtime($a) - filemtime($b);
    });
    for ($i = 0; $i < count($backups) - $maxBackups; $i++) {
        unlink($backups[$i]);
    }
}

echo "✅ Backup concluído com sucesso: " . basename($zipFile);
