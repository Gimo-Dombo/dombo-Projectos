<?php
include('bd.php');

if ($_SERVER['REQUEST_METHOD'] == 'GET') {
    $categoria = $_GET['categoria'];

    $sql = "SELECT * FROM Produtos WHERE categoria='$categoria'";
    $result = $conexao->query($sql);

    if ($result->num_rows > 0) {
        echo "<table>";
        echo "<tr><th>ID</th> <th>Série</th> <th>Nome</th> <th>Preço</th> <th>Quantidade</th> <th>Validade</th> <th>Disponível</th> </tr>";
        while ($row = $result->fetch_assoc()) {
            echo "<tr>";
            echo "<td>" . $row['id'] . "</td>";
            echo "<td>" . $row['serie'] . "</td>";
            echo "<td>" . $row['nome'] . "</td>";
            echo "<td>" . $row['preco'] . "</td>";
            echo "<td>" . $row['quantidade'] . "</td>";
            echo "<td>" . $row['validade'] . "</td>";
            echo "<td>" . ($row['disponivel'] ? 'Sim' : 'Não') . "</td>";
            echo "</tr>";
        }
        echo "</table>";
    } else {
        echo "Nenhum produto encontrado na categoria selecionada.";
    }
}
?>
