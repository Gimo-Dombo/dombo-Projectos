<?php
include __DIR__ . '/../php/conexao.php'; // Adjusted path to conexao.php
$sql = "
    SELECT u.cargo, SUM(p.horas_extras) as total_extras
    FROM usuarios u
    JOIN presencas p ON u.id = p.id_funcionario
    GROUP BY u.cargo
    ORDER BY u.cargo
";

$res = $mysqli->query($sql);

if ($res->num_rows > 0) {
    echo "<ul>";
    while ($r = $res->fetch_assoc()) {
        echo "<li><b>{$r['cargo']}:</b> {$r['total_extras']} horas extras</li>";
    }
    echo "</ul>";
} else {
    echo "Nenhum registro de horas extras.";
}
?>
