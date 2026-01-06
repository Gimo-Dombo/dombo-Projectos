<?php
include 'php/conexao.php';
session_start();
include 'acesso.php';
verificar_acesso(['gerente']);

// Buscar todas as mesas
$sql = "SELECT * FROM mesas";
$resultado = $mysqli->query($sql);
?>

<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <title>Gerenciar Mesas</title>
    <link rel="stylesheet" href="estilo7b.css">
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #e0f7fa, #ffffff);
            margin: 0;
            padding: 20px;
        }
        .container {
            max-width: 1200px;
            margin: auto;
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 20px;
        }
        .card {
            background: #ffffff;
            border-radius: 15px;
            padding: 20px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            text-align: center;
            transition: transform 0.2s ease;
        }
        .card:hover {
            transform: scale(1.02);
        }
        .card h3 {
            margin-top: 0;
            color: #333;
        }
        .card p {
            font-size: 16px;
            color: #666;
            margin: 10px 0;
        }
        .actions {
            margin-top: 15px;
        }
        .button {
            display: inline-block;
            margin: 5px;
            padding: 8px 12px;
            text-decoration: none;
            border-radius: 5px;
            font-size: 14px;
            color: white;
            transition: background 0.3s;
        }
        .edit {
            background: #4CAF50;
        }
        .delete {
            background: #f44336;
        }
        .define {
            background: #2196F3;
        }
        .button:hover {
            opacity: 0.9;
        }
        h1 {
            text-align: center;
            color: #444;
            margin-bottom: 30px;
        }
    </style>
</head>
<body>

<h1>Gerenciamento de Mesas</h1>

<div class="container">
    <?php while($mesa = $resultado->fetch_assoc()): ?>
    <div class="card">
        <h3><?= htmlspecialchars($mesa['nome_mesa']) ?></h3>
        <p><strong>Número:</strong> <?= htmlspecialchars($mesa['numero_mesa']) ?></p>
        <p><strong>Lugares:</strong> <?= isset($mesa['lugares']) ? $mesa['lugares'] : 'Não definido' ?></p>

        <div class="actions">
            <a href="editar_mesa.php?id=<?= $mesa['id'] ?>" class="button edit">Editar</a>
            <a href="excluir_mesa.php?id=<?= $mesa['id'] ?>" class="button delete" onclick="return confirm('Tem certeza que deseja excluir esta mesa?');">Excluir</a>
            <a href="definir_lugares.php?id=<?= $mesa['id'] ?>" class="button define">Definir Lugares</a>
        </div>
    </div>
    <?php endwhile; ?>
</div>

</body>
</html>
