<?php 
/*   
$mysqli = new mysqli("localhost", "root", "230213jd", "restaurante");

if ($mysqli->connect_error) {
    die("Erro de conexão: " . $mysqli->connect_error);
}    
       */


       
// Configurações de conexão em constantes para facilitar manutenção
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '230213jd');
define('DB_NAME', 'restaurante');
define('DB_CHARSET', 'utf8mb4');

try {
    // Cria a conexão MySQLi com modo de relatório de erros estrito
    $mysqli = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    
    // Verifica erros de conexão
    if ($mysqli->connect_errno) {
        throw new RuntimeException(
            "Falha ao conectar ao MySQL: (" . $mysqli->connect_errno . ") " . 
            $mysqli->connect_error
        );
    }
    
    // Configura o charset para evitar problemas com caracteres especiais
    if (!$mysqli->set_charset(DB_CHARSET)) {
        throw new RuntimeException(
            "Erro ao definir charset: " . $mysqli->error
        );
    }
    
    // Configura para lançar exceções em erros SQL
    $mysqli->report_mode = MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT;
    
} catch (RuntimeException $e) {
    // Log do erro (em produção, registrar em arquivo de log)
    error_log($e->getMessage());
    
    // Mensagem amigável para o usuário (em produção)
    die("Desculpe, estamos enfrentando problemas técnicos. Por favor, tente novamente mais tarde.");
    
    // Em desenvolvimento, pode mostrar o erro completo:
    // die("Erro: " . $e->getMessage());
}

?>
