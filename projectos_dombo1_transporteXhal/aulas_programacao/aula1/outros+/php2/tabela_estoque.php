<?php
include __DIR__ . '/../php/conexao.php';

$sql = "SELECT * FROM estoque ORDER BY categoria, nome_produto";
$result = mysqli_query($mysqli, $sql);

$categorias = [];

while ($row = mysqli_fetch_assoc($result)) {
    $categoria = $row['categoria'];
    if (!isset($categorias[$categoria])) {
        $categorias[$categoria] = [];
    }
    $categorias[$categoria][] = $row;
}
?>

<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <title>Estoque por Categoria</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            padding: 20px;
            background: #f9f9f9;
        }

        h2 {
            margin-top: 40px;
            color: #333;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 40px;
            background: #fff;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            border-radius: 10px;
            overflow: hidden;
        }

        th, td {
            padding: 12px 15px;
            border-bottom: 1px solid #ddd;
            text-align: center;
        }

        th {
            background-color: #007BFF;
            color: white;
            text-transform: uppercase;
        }

        tr:hover {
            background-color: #f1f1f1;
            transform: scale(1.01);
            transition: all 0.2s ease-in-out;
        }
    </style>
</head>
<body>

    <h1>Produtos em Estoque por Categoria</h1>

    <?php foreach ($categorias as $categoria => $produtos): ?>
        <h2><?php echo htmlspecialchars($categoria); ?></h2>
        <table>
            <thead>
                <tr>
                    <th>Produto</th>
                    <th>Quantidade</th>
                    <th>Unidade</th>
                    <th>Itens por Caixa</th>
                    <th>Alerta Mínimo</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($produtos as $p): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($p['nome_produto']); ?></td>
                        <td><?php echo $p['quantidade']; ?></td>
                        <td><?php echo htmlspecialchars($p['unidade']); ?></td>
                        <td><?php echo $p['itens_por_caixa']; ?></td>
                        <td><?php echo $p['alerta_minimo']; ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endforeach; ?>

</body>
</html>
