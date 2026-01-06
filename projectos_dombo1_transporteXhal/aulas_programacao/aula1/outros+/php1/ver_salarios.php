
<?php
header('Content-Type: application/json');
include __DIR__ . '/../php/conexao.php';

$sql = "SELECT cargo, salario_base, bonus FROM salarios_base ORDER BY salario_base DESC";
$resultado = mysqli_query($mysqli, $sql);

$salarios = [];

if ($resultado) {
    while ($linha = mysqli_fetch_assoc($resultado)) {
        $salarios[] = $linha;
    }
    echo json_encode($salarios);
} else {
    echo json_encode(["erro" => "Erro ao buscar salários: " . mysqli_error($mysqli)]);
}
?>
