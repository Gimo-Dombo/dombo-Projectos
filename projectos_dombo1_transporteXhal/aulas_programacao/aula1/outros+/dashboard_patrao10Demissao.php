<?php
include 'acesso.php';
// verificarAcesso(['patrao']);
include 'php/conexao.php';

$mensagem = '';

// Buscar lista de funcionários para dropdown
$funcionarios = [];
$resFunc = $mysqli->query("SELECT id, nome FROM usuarios ORDER BY nome");
while ($row = $resFunc->fetch_assoc()) {
    $funcionarios[] = $row;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $funcionario_id = (int) ($_POST['funcionario_id'] ?? 0);
    $motivo = $mysqli->real_escape_string(trim($_POST['motivo'] ?? ''));
    $observacoes = $mysqli->real_escape_string(trim($_POST['observacoes'] ?? ''));
    $data_demissao = date('Y-m-d');
    $registrado_por = $_SESSION['usuario_id']; // Ajuste conforme seu sistema de login

    if ($funcionario_id > 0 && $motivo !== '') {
        $sql = "INSERT INTO historico_demissoes (funcionario_id, motivo, observacoes, data_demissao, registrado_por) VALUES
                ($funcionario_id, '$motivo', '$observacoes', '$data_demissao', $registrado_por)";
        if ($mysqli->query($sql)) {
            $mensagem = "✔ Demissão registrada com sucesso!";
        } else {
            $mensagem = "❌ Erro ao registrar demissão: " . $mysqli->error;
        }
    } else {
        $mensagem = "❌ Preencha todos os campos obrigatórios.";
    }
}

// Buscar histórico de demissões para exibir
$historico = [];
$resHist = $mysqli->query("
    SELECT h.id, f.nome AS funcionario, h.motivo, h.observacoes, h.data_demissao, u.nome AS patrão
    FROM historico_demissoes h
    JOIN usuarios f ON f.id = h.funcionario_id
    JOIN usuarios u ON u.id = h.registrado_por
    ORDER BY h.data_demissao DESC
");
while ($row = $resHist->fetch_assoc()) {
    $historico[] = $row;
}

?>
<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8" />
    <title>Registrar Demissão - Dashboard Patrão</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; background: #f4f4f4; }
        .container { max-width: 900px; margin: auto; background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 0 10px #ccc; }
        h1 { color: #333; }
        label { display: block; margin: 12px 0 6px; }
        select, textarea, input[type="text"] { width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px; }
        textarea { resize: vertical; }
        button { margin-top: 15px; background-color: #28a745; color: white; border: none; padding: 10px 20px; border-radius: 5px; cursor: pointer; }
        button:hover { background-color: #218838; }
        .msg { margin: 15px 0; padding: 10px; border-radius: 5px; }
        .msg.sucesso { background-color: #d4edda; color: #155724; }
        .msg.erro { background-color: #f8d7da; color: #721c24; }
        table { width: 100%; border-collapse: collapse; margin-top: 30px; }
        th, td { border: 1px solid #ddd; padding: 10px; text-align: left; }
        th { background-color: #f0f0f0; }
    </style>
</head>
<body>
<div class="container">
    <h1>Registrar Demissão</h1>

    <?php if ($mensagem): ?>
        <div class="msg <?= strpos($mensagem, '✔') === 0 ? 'sucesso' : 'erro' ?>">
            <?= htmlspecialchars($mensagem) ?>
        </div>
    <?php endif; ?>

    <form method="post">
        <label for="funcionario_id">Funcionário:</label>
        <select name="funcionario_id" id="funcionario_id" required>
            <option value="">-- Selecionar Funcionário --</option>
            <?php foreach ($funcionarios as $f): ?>
                <option value="<?= $f['id'] ?>"><?= htmlspecialchars($f['nome']) ?></option>
            <?php endforeach; ?>
        </select>

        <label for="motivo">Motivo da Demissão:</label>
        <textarea name="motivo" id="motivo" rows="4" required></textarea>

        <label for="observacoes">Observações (opcional):</label>
        <textarea name="observacoes" id="observacoes" rows="3"></textarea>

        <button type="submit">Registrar Demissão</button>
    </form>

    <h2>Histórico de Demissões</h2>
    <?php if (count($historico) === 0): ?>
        <p>Nenhuma demissão registrada.</p>
    <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>Funcionário</th>
                    <th>Motivo</th>
                    <th>Observações</th>
                    <th>Data da Demissão</th>
                    <th>Registrado por</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($historico as $h): ?>
                    <tr>
                        <td><?= htmlspecialchars($h['funcionario']) ?></td>
                        <td><?= nl2br(htmlspecialchars($h['motivo'])) ?></td>
                        <td><?= nl2br(htmlspecialchars($h['observacoes'])) ?></td>
                        <td><?= htmlspecialchars(date('d/m/Y', strtotime($h['data_demissao']))) ?></td>
                        <td><?= htmlspecialchars($h['patrão']) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>
</body>
</html>
