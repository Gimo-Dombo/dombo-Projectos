<?php
include 'php/conexao.php';
session_start();

$gerente_id = $_SESSION['usuario_id'];
$sql = "SELECT f.nome, p.data, p.hora_entrada, p.hora_saida 
        FROM presencas p 
        JOIN usuarios f ON p.funcionario_id = f.id 
        WHERE f.gerente_id = '$gerente_id'
        ORDER BY p.data DESC";

$resultado = mysqli_query($mysqli, $sql);

while ($linha = mysqli_fetch_assoc($resultado)) {
    echo "<p><b>{$linha['nome']}</b> – {$linha['data']} | Entrada: {$linha['hora_entrada']} | Saída: {$linha['hora_saida']}</p>";
}
?>
