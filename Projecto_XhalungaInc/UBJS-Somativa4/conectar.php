 <?php
function conectarBanco() {
    $host = '127.0.0.1';
    $usuario = 'root';
    $senha = 'root';
    $banco = 'SistemaAtendimentoBancario';

    $conexao = new mysqli($host, $usuario, $senha, $banco, 3306);

    if ($conn->connect_error) {
        die("Erro na conexão: " . $conn->connect_error);
    }
    return $conn;
}
?>   