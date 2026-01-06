<?php
include 'php/conexao.php';
session_start();

// Registrar saída do prato
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['pedido_id'])) {
    $pedido_id = $_POST['pedido_id'];
    $tempo_preparo = $_POST['tempo_preparo'];

    // Inserir registro de saída
    $mysqli->query("INSERT INTO registo_saida (pedido_id, tempo_preparo) VALUES ($pedido_id, $tempo_preparo)");

    // Atualizar estado do pedido
    $mysqli->query("UPDATE pedidos SET estado='pronto' WHERE id=$pedido_id");
}

$result = $mysqli->query("SELECT * FROM pedidos WHERE estado != 'pronto'");
?>

<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <title>Pedidos em Preparo</title>
    <style>
        body { font-family: Arial; background: #f7f7f7; padding: 20px; }
        .pedido { background: white; padding: 15px; margin-bottom: 15px; border-radius: 8px; box-shadow: 0 2px 6px rgba(0,0,0,0.1); }
        input[type=number] { width: 60px; }
        button { padding: 5px 10px; background: green; color: white; border: none; border-radius: 4px; cursor: pointer; }
    </style>
</head>
<body>
    <h2>Pedidos Recebidos</h2>

    <?php while($row = $result->fetch_assoc()): ?>
        <div class="pedido">
            <strong>Cliente:</strong> <?= htmlspecialchars($row['nome_cliente'] ?? '') ?><br>
            <strong>Prato:</strong> <?= htmlspecialchars($row['prato']) ?><br>
            <strong>Quantidade:</strong> <?= $row['quantidade'] ?><br>

            <form method="post">
                <input type="hidden" name="pedido_id" value="<?= $row['id'] ?>">
                <label>Tempo de preparo (min):</label>
                <input type="number" name="tempo_preparo" required min="1"> 
                <button type="submit">Confirmar Levantamento</button>
            </form>
        </div>
    <?php endwhile; ?>
</body>
</html>
