<?php
include 'acesso.php';
include 'php/conexao.php';

$titulo = "Promoção de Funcionários";
$mensagem = '';

// Buscar lista de funcionários disponíveis para promoção
$funcionarios = [];
$resFunc = $mysqli->query("SELECT id, nome, cargo FROM usuarios WHERE cargo NOT IN ('patrao', 'administrador') ORDER BY nome");

while ($row = $resFunc->fetch_assoc()) {
    $funcionarios[] = $row;
}

// Processar promoção
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $funcionario_id = (int) ($_POST['funcionario_id'] ?? 0);
    $novo_cargo = $mysqli->real_escape_string(trim($_POST['novo_cargo'] ?? ''));

    // Validar promoção
    $resFuncionario = $mysqli->query("SELECT cargo FROM usuarios WHERE id = $funcionario_id");
    if ($resFuncionario->num_rows > 0) {
        $funcionario = $resFuncionario->fetch_assoc();
        $cargo_atual = $funcionario['cargo'];

        if ($novo_cargo === $cargo_atual) {
            $mensagem = "⚠ Este funcionário já ocupa esse cargo.";
        } else {
            $sql = "UPDATE usuarios SET cargo = '$novo_cargo' WHERE id = $funcionario_id";
            
            if ($mysqli->query($sql)) {
                $mysqli->query("INSERT INTO log_promocoes (usuario_id, cargo_antigo, cargo_novo, registrado_em) VALUES ($funcionario_id, '$cargo_atual', '$novo_cargo', NOW())");
                $mensagem = "✔ Funcionário promovido de **$cargo_atual** para **$novo_cargo** com sucesso!";
            } else {
                $mensagem = "❌ Erro ao promover funcionário: " . $mysqli->error;
            }
        }
    } else {
        $mensagem = "❌ Funcionário não encontrado.";
    }
}

$mysqli->close();
?>

<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($titulo) ?></title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .container { max-width: 800px; margin: auto; }
        h1, h2 { color: #333; }
        form { background: #fff; padding: 20px; border-radius: 6px; box-shadow: 0 0 10px #ddd; }
        select, input, button { width: 100%; padding: 10px; margin-top: 5px; }
        button { background-color: #28a745; border: none; color: white; cursor: pointer; }
        button:hover { background-color: #218838; }
        .mensagem { font-weight: bold; margin-bottom: 10px; }
        .success { color: green; }
        .error { color: red; }
    </style>
</head>
<body>
<div class="container">
    <h1><?= htmlspecialchars($titulo) ?></h1>

    <?php if (!empty($mensagem)): ?>
        <p class="mensagem <?= strpos($mensagem, '✔') !== false ? 'success' : 'error' ?>"><?= $mensagem ?></p>
    <?php endif; ?>

    <form method="post">
        <label for="funcionario_id">Selecione o funcionário:</label>
        <select name="funcionario_id" required>
            <option value="">-- Escolha um funcionário --</option>
            <?php foreach ($funcionarios as $funcionario): ?>
                <option value="<?= $funcionario['id'] ?>">
                    <?= htmlspecialchars($funcionario['nome']) ?> (Cargo atual: <?= htmlspecialchars($funcionario['cargo']) ?>)
                </option>
            <?php endforeach; ?>
        </select>

        <label for="novo_cargo">Novo Cargo:</label>
        <select name="novo_cargo" required>
            <option value="">-- Escolha um novo cargo --</option>
            <option value="funcionario-plus">Funcionário Plus</option>
            <option value="funcionario-balcao">Funcionário Balcão</option>
            <option value="funcionario-interacao">Funcionário Interação</option>
            <option value="gerente">Gerente</option>
            <option value="patrao">Patrão</option>
            <option value="administrador">Administrador</option>
            <option value="outros">Outros</option>
        </select>

        <button type="submit" onclick="return confirm('Tem certeza que deseja promover este funcionário?')">Promover Funcionário</button>
    </form>
</div>
</body>
</html>