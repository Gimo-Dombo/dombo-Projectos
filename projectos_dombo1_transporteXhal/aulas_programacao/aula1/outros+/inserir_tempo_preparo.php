<?php
// Conexão com o banco de dados
include 'php/conexao.php';

// Evitar erros se variáveis não forem definidas
$mensagem = "";

// Atualizar tempo de preparo
if (isset($_POST['atualizar'])) {
    $pedido_id = intval($_POST['pedido_id']);
    $tempo = intval($_POST['tempo_preparo']);

    $sql = "UPDATE pedidos SET tempo_preparo = $tempo, estado = 'em_preparo' WHERE id = $pedido_id";
    if ($mysqli->query($sql)) {
        $mensagem = "Tempo de preparo atualizado!";
    } else {
        $mensagem = "Erro ao atualizar tempo: " . $mysqli->error;
    }
}

// Confirmar levantamento do prato
if (isset($_POST['confirmar'])) {
    $pedido_id = intval($_POST['pedido_id']);

    $sql = "UPDATE pedidos SET estado = 'levantado' WHERE id = $pedido_id";
    if ($mysqli->query($sql)) {
        $mensagem = "Pedido marcado como levantado!";
    } else {
        $mensagem = "Erro ao confirmar levantamento: " . $mysqli->error;
    }
}

// Buscar pedidos pendentes ou em preparo
$sql = "SELECT 
            id AS pedido_id,
            nome_cliente,
            prato,
            quantidade,
            estado,
            tempo_preparo
        FROM pedidos
        WHERE estado IN ('pendente', 'em_preparo')";

$result = $mysqli->query($sql);
?>

<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <title>Tempo de Preparo</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f0f0f0; padding: 20px; }
        .card {
            background: white;
            padding: 15px;
            margin-bottom: 15px;
            border-radius: 8px;
            box-shadow: 0 0 5px #ccc;
        }
        input[type="number"] {
            width: 60px;
            margin-right: 10px;
            padding: 5px;
        }
        button {
            padding: 7px 12px;
            margin-top: 10px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-weight: bold;
        }
        .btn1 { background-color: #28a745; color: white; }
        .btn2 { background-color: #007bff; color: white; }
        .msg { margin: 10px 0; padding: 10px; background: #d4edda; border: 1px solid #c3e6cb; border-radius: 5px; color: #155724; }
        h2 { margin-bottom: 20px; }
    </style>
</head>
<body>

<h2>Pedidos Pendentes / Em Preparo</h2>

<?php if (!empty($mensagem)): ?>
    <div class="msg"><?= htmlspecialchars($mensagem) ?></div>
<?php endif; ?>

<?php if ($result && $result->num_rows > 0): ?>
    <?php while ($row = $result->fetch_assoc()): ?>
        <div class="card">
            <strong>Cliente:</strong> <?= htmlspecialchars($row['nome_cliente'] ?? '') ?><br>
            <strong>Prato:</strong> <?= htmlspecialchars($row['prato']) ?><br>
            <strong>Quantidade:</strong> <?= $row['quantidade'] ?><br>
            <strong>Estado:</strong> <?= ucfirst($row['estado']) ?><br>
            <strong>Tempo de Preparo:</strong> 
            <?= $row['tempo_preparo'] !== null ? intval($row['tempo_preparo']) . ' min' : 'Não definido' ?><br><br>

            <?php if ($row['estado'] == 'pendente'): ?>
                <form method="post">
                    <input type="hidden" name="pedido_id" value="<?= $row['pedido_id'] ?>">
                    <label for="tempo_preparo">Tempo (min):</label>
                    <input type="number" name="tempo_preparo" id="tempo_preparo" min="1" required>
                    <button type="submit" name="atualizar" class="btn1">Registrar Tempo</button>
                </form>
            <?php elseif ($row['estado'] == 'em_preparo'): ?>
                <form method="post">
                    <input type="hidden" name="pedido_id" value="<?= $row['pedido_id'] ?>">
                    <button type="submit" name="confirmar" class="btn2">Confirmar Levantamento</button>
                </form>
            <?php endif; ?>
        </div>
    <?php endwhile; ?>
<?php else: ?>
    <p>Nenhum pedido pendente ou em preparo.</p>
<?php endif; ?>

</body>
</html>
