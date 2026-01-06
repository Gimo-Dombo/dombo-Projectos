<?php
include 'php/conexao.php';

// Verifica se um ID foi enviado via GET
if (!isset($_GET['id']) || empty($_GET['id'])) {
    die("ID não especificado.");
}

$id = (int)$_GET['id'];

// Busca os dados atuais
$consulta = $mysqli->query("SELECT * FROM configuracoes_recrutamento WHERE id = $id");
if ($consulta->num_rows == 0) {
    die("Registro não encontrado.");
}
$dados = $consulta->fetch_assoc();

// Processa atualização se o formulário foi enviado
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Sanitiza e verifica campos obrigatórios
    $metodo = $_POST['metodo'] ?? '';
    $tipo_contrato = $_POST['tipo_contrato'] ?? '';
    $numero_funcionarios = $_POST['numero_funcionarios'] ?? '';
    $remuneracao_media = $_POST['remuneracao_media'] ?? '';
    $regime_trabalho = $_POST['regime_trabalho'] ?? '';
    $turnos = $_POST['turnos'] ?? '';
    $jornada_semanal = $_POST['jornada_semanal'] ?? '';
    $outros = $_POST['outros'] ?? '';

    if (!empty($metodo) && !empty($tipo_contrato) && !empty($numero_funcionarios)) {
        // Monta a query de atualização
        $query = "UPDATE configuracoes_recrutamento SET 
                    metodo = '$metodo', 
                    tipo_contrato = '$tipo_contrato', 
                    numero_funcionarios = '$numero_funcionarios',
                    remuneracao_media = '$remuneracao_media',
                    regime_trabalho = '$regime_trabalho',
                    turnos = '$turnos',
                    jornada_semanal = '$jornada_semanal',
                    outros = '$outros'
                  WHERE id = $id";

        if ($mysqli->query($query)) {
            echo "<script>alert('Configuração atualizada com sucesso!'); location.href='listar_configuracoes.php';</script>";
        } else {
            echo "Erro ao atualizar: " . $mysqli->error;
        }
    } else {
        echo "Preencha todos os campos obrigatórios.";
    }
}

?>

<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <title>Editar Configuração</title>
    <style>
        body { font-family: Arial; padding: 30px; background: #f5f5f5; }
        form { background: white; padding: 20px; max-width: 600px; border-radius: 8px; box-shadow: 0 0 10px #ccc; }
        label { font-weight: bold; display: block; margin-top: 15px; }
        select, input, textarea { width: 100%; padding: 8px; margin-top: 5px; }
        button { margin-top: 20px; padding: 10px 20px; background: #007bff; color: white; border: none; border-radius: 4px; cursor: pointer; }
        button:hover { background: #0056b3; }
    </style>
</head>
<body>
    <h2>Editar Configuração de Recrutamento</h2>
    <form method="POST">
        <label for="metodo">Forma de Recrutamento:</label>
        <select name="metodo" required>
            <option value="">-- Selecione --</option>
            <option value="Recomendacao" <?= $dados['metodo'] == 'Recomendacao' ? 'selected' : '' ?>>Recomendação</option>
            <option value="Repescado" <?= $dados['metodo'] == 'Repescado' ? 'selected' : '' ?>>Repescado</option>
            <option value="Suplente" <?= $dados['metodo'] == 'Suplente' ? 'selected' : '' ?>>Suplente</option>
        </select>

        <label for="tipo_contrato">Tipo de Contrato:</label>
        <input type="text" name="tipo_contrato" value="<?= htmlspecialchars($dados['tipo_contrato'] ?? '') ?>" required>

        <label for="numero_funcionarios">Número de Funcionários:</label>
        <input type="number" name="numero_funcionarios" value="<?= htmlspecialchars($dados['numero_funcionarios'] ?? '') ?>" required>

        <label for="remuneracao_media">Remuneração Média (MZN):</label>
        <input type="text" name="remuneracao_media" value="<?= htmlspecialchars($dados['remuneracao_media'] ?? '') ?>">

        <label for="regime_trabalho">Regime de Trabalho:</label>
        <input type="text" name="regime_trabalho" value="<?= htmlspecialchars($dados['regime_trabalho'] ?? '') ?>">

        <label for="turnos">Turnos:</label>
        <input type="text" name="turnos" value="<?= htmlspecialchars($dados['turnos'] ?? '') ?>">

        <label for="jornada_semanal">Jornada Semanal (Horas):</label>
        <input type="text" name="jornada_semanal" value="<?= htmlspecialchars($dados['jornada_semanal'] ?? '') ?>">

        <label for="outros">Outros detalhes:</label>
        <textarea name="outros" rows="5"><?= htmlspecialchars($dados['outros'] ?? '') ?></textarea>

        <button type="submit">Salvar Alterações</button>
    </form>
</body>
</html>
