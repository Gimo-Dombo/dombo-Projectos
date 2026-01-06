<?php
include 'php/conexao.php';
//session_start();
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
   <!-- <style>
        body {
            font-family: Arial, sans-serif;
            background: #f9f9f9;
            padding: 20px;
        }
        table {
            width: 80%;
            margin: auto;
            border-collapse: collapse;
            background: white;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        th, td {
            padding: 12px;
            text-align: center;
            border-bottom: 1px solid #ddd;
        }
        th {
            background: #4CAF50;
            color: white;
        }
        a.button {
            padding: 8px 12px;
            background: #4CAF50;
            color: white;
            text-decoration: none;
            border-radius: 5px;
        }
        a.button.delete {
            background: #f44336;
        }
        a.button.define {
            background: #2196F3;
        }
    </style> -->
</head>
<body>

<h2 style="text-align:center;">Lista de Mesas</h2>

<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Nome da Mesa</th>
            <th>Número da Mesa</th>
            <th>Ações</th>
        </tr>
    </thead>
    <tbody>
        <?php while($mesa = $resultado->fetch_assoc()): ?>
        <tr>
            <td><?= $mesa['id'] ?></td>
            <td><?= htmlspecialchars($mesa['nome_mesa']) ?></td>
            <td><?= htmlspecialchars($mesa['numero_mesa']) ?></td>
            <td>
                <a href="editar_mesa.php?id=<?= $mesa['id'] ?>" class="button">Editar</a>
                <a href="excluir_mesa.php?id=<?= $mesa['id'] ?>" class="button delete" onclick="return confirm('Tem certeza que deseja excluir esta mesa?');">Excluir</a>
                <a href="definir_lugares.php?id=<?= $mesa['id'] ?>" class="button define">Definir Lugares</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </tbody>
</table>

</body>
</html>
