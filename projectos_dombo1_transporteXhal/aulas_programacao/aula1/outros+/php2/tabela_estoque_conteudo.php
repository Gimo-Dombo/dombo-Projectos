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

<?php foreach ($categorias as $categoria => $produtos): ?>
    <h2><?php echo htmlspecialchars($categoria); ?></h2>
    <table class="tabela-estoque">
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
