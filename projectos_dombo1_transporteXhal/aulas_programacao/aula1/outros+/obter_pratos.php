<?php
include 'php/conexao.php';

$sql = "SELECT id, nome FROM cardapio_dia ORDER BY nome ";
$resultado = $mysqli->query($sql);

if ($resultado->num_rows > 0) {
    while ($row = $resultado->fetch_assoc()) {
        echo "<option value='" . $row['id'] . "'>" . htmlspecialchars($row['nome']) . "</option>";
    }
} else {
    echo "<option value=''>Nenhum prato encontrado</option>";
}
?>
