<?php
include 'php/conexao.php';
?>

<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <title>Configurações de Recrutamento</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f4f4;
            padding: 20px;
        }
        table {
            border-collapse: collapse;
            width: 100%;
            background: #fff;
        }
        th, td {
            padding: 10px;
            text-align: left;
            border-bottom: 1px solid #ccc;
        }
        th {
            background: #333;
            color: #fff;
        }
        .btn {
            padding: 5px 10px;
            color: white;
            border: none;
            cursor: pointer;
            border-radius: 3px;
        }
        .btn-acesso {
            background-color: green;
        }
        .btn-editar {
            background-color: blue;
        }
        .btn-excluir {
            background-color: red;
        }
    </style>
</head>
<body>

<h2>Registos de Recrutamento</h2>

<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Método</th>
            <th>Formação</th>
            <th>Data Início</th>
            <th>Data Fim</th>
            <th>Outros</th>
            <th>Usuário</th>
            <th>Data Criação</th>
            <th>Opções</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $query = "SELECT cr.*, u.nome AS nome_usuarios 
                  FROM configuracoes_recrutamento cr
                  LEFT JOIN usuarios u ON cr.id_usuario = u.id
                  ORDER BY cr.id DESC";
        $resultado = $mysqli->query($query);

        if ($resultado->num_rows > 0) {
            while ($row = $resultado->fetch_assoc()) {
                echo "<tr>";
                echo "<td>{$row['id']}</td>";
                echo "<td>{$row['metodo']}</td>";
                echo "<td>{$row['formacao']}</td>";
                echo "<td>{$row['data_inicio_probatorio']}</td>";
                echo "<td>{$row['data_fim_probatorio']}</td>";
                echo "<td>{$row['outros']}</td>";
                echo "<td>" . htmlspecialchars($row['nome_usuario'] ?? 'Desconhecido') . "</td>";
                echo "<td>{$row['data_criacao']}</td>";
                echo "<td>
                    <form action='dar_acesso.php' method='post' style='display:inline;'>
                        <input type='hidden' name='id' value='{$row['id']}'>
                        <button type='submit' class='btn btn-acesso'>Dar Acesso</button>
                    </form>
                    <a href='editar_configuracao.php?id={$row['id']}' class='btn btn-editar'>Editar</a>
                    <a href='excluir_configuracao.php?id={$row['id']}' class='btn btn-excluir' onclick=\"return confirm('Tem certeza que deseja excluir?')\">Excluir</a>
                </td>";
                echo "</tr>";
            }
        } else {
            echo "<tr><td colspan='9'>Nenhum registro encontrado.</td></tr>";
        }
        ?>
    </tbody>
</table>

</body>
</html>
