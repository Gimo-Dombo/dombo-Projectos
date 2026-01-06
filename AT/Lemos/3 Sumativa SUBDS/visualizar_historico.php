<?php
session_start();
$historico = $_SESSION['historico'];
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Histórico de Atendimentos</title>

    <!-- Estilo CSS interno -->
    <style>
        /* Estilos Gerais */
        body {
            font-family: 'Arial', sans-serif;
            background-color: #1e2a47;
            color: #ffffff;
            margin: 0;
            padding: 0;
        }

        .container {
            max-width: 900px;
            margin: 40px auto;
            padding: 20px;
            background-color: #ffffff;
            border-radius: 10px;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.3);
            color: #333;
        }

        h1 {
            text-align: center;
            color: #1e2a47;
        }

        /* Estilos para a Tabela */
        .tabela-historico {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            background-color: #f4f6f9; /* Fundo claro para a tabela */
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        th, td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }

        th {
            background-color: #1976d2;  /* Cor de fundo para o cabeçalho */
            color: white;
        }

        tr:nth-child(even) {
            background-color: #e3f2fd;  /* Cor de fundo alternada nas linhas */
        }

        tr:nth-child(odd) {
            background-color: #ffffff;  /* Cor de fundo alternada nas linhas */
        }

        /* Estilo para o Link Voltar */
        a.voltar {
            display: inline-block;
            padding: 10px 20px;
            background-color: #1976d2;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            margin-top: 20px;
            text-align: center;
        }

        a.voltar:hover {
            background-color: #1565c0;
        }

    </style>
</head>
<body>
    <div class="container">
        <h1>Histórico de Atendimentos</h1>

        <!-- Tabela de Histórico com fundo personalizado -->
        <table class="tabela-historico">
            <thead>
                <tr>
                    <th>Nome</th>
                    <th>Serviço</th>
                    <th>Tipo de Cliente</th>
                    <th>Data</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($historico as $registro): ?>
                    <tr>
                        <td><?= htmlspecialchars($registro['nome']) ?></td>
                        <td><?= htmlspecialchars($registro['servico']) ?></td>
                        <td><?= htmlspecialchars($registro['tipo_cliente']) ?></td>
                        <td><?= htmlspecialchars($registro['data']) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <a href="index.php" class="voltar">Voltar</a>
    </div>
</body>
</html>
