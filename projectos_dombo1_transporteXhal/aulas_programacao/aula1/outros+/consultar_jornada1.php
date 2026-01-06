<?php
include('php/conexao.php');

// Validação simples do ID
$id = isset($_POST['usuario_id']) ? intval($_POST['usuario_id']) : 0;

if ($id <= 0) {
    die("ID inválido ou ausente.");
}

// Query com segurança básica (intval já trata)
$sql = "SELECT * FROM presencas WHERE usuario_id = $id ORDER BY data DESC";
$res = $mysqli->query($sql);

// Verifica erro na consulta
if (!$res) {
    die("Erro na consulta: " . $mysqli->error);
}

// Tabela com os dados da jornada
echo "<h4>Jornada do Funcionário</h4><table border='1' cellpadding='5'>";
echo "<tr><th>Data</th><th>Status</th><th>Horas Trabalhadas</th></tr>";

while ($row = $res->fetch_assoc()) {
    echo "<tr>
        <td>{$row['data']}</td>
        <td>{$row['status']}</td>
        <td>{$row['horas_trabalhadas']}h</td>
    </tr>";
}
echo "</table>";
?>
