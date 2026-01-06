<?php
// Conexão com o banco de dados
require 'php/conexao.php';

// Buscar cardápio do dia
$sql_cardapio = "SELECT * FROM cardapio_dia";
$result_cardapio = $mysqli->query($sql_cardapio);

// Buscar cardápio do bar
$sql_bar = "SELECT * FROM cardapio_bar";
$result_bar = $mysqli->query($sql_bar);
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Pedido de Restaurante</title>
  <link rel="stylesheet" href="estilo4.css">
</head>
<body>

  <h1>Cardápio do Restaurante</h1>

  <!-- Formulário para realizar pedidos -->
  <form id="pedidoForm" method="POST" action="processar_pedido.php">
    <h2>Cardápio do Dia</h2>
    <div id="cardapio_dia">
      <?php while ($item = $result_cardapio->fetch_assoc()) { ?>
        <div class="item-cardapio">
          <img src="uploads/<?php echo $item['imagem']; ?>" alt="<?php echo $item['nome']; ?>" />
          <h3><?php echo $item['nome']; ?></h3>
          <p><strong>Categoria:</strong> <?php echo $item['categoria' ?? ""]; ?></p>
          <p><strong>Preço:</strong> <?php echo "MZN " . number_format($item['preco' ?? ''], 2, ',', '.'); ?></p>
          <label for="quantidade_<?php echo $item['id']; ?>">Quantidade:</label>
          <input type="number" name="quantidade_<?php echo $item['id']; ?>" id="quantidade_<?php echo $item['id']; ?>" min="0" value="0" />
        </div>
      <?php } ?>
    </div>

    <h2>Cardápio do Bar</h2>
    <div id="cardapio_bar">
      <?php while ($item = $result_bar->fetch_assoc()) { ?>
        <div class="item-bar">
          <img src="uploads/<?php echo $item['imagem']; ?>" alt="<?php echo $item['nome']; ?>" />
          <h3><?php echo $item['nome']; ?></h3>
          <p><strong>Categoria:</strong> <?php echo $item['categoria']; ?></p>
          <p><strong>Preço:</strong> <?php echo "R$ " . number_format($item['preco'], 2, ',', '.'); ?></p>
          <label for="quantidade_bar_<?php echo $item['id']; ?>">Quantidade:</label>
          <input type="number" name="quantidade_bar_<?php echo $item['id']; ?>" id="quantidade_bar_<?php echo $item['id']; ?>" min="0" value="0" />
        </div>
      <?php } ?>
    </div>

    <h2>Informações do Pedido</h2>
    <label for="mesa">Número da Mesa:</label>
    <input type="number" name="mesa" id="mesa" required />

    <label for="funcionario">Nome do Funcionário:</label>
    <input type="text" name="funcionario" id="funcionario" required />

    <div id="resumoPedido">
  <h2>Resumo do Pedido</h2>
  <ul id="listaResumo"></ul>
  <p id="totalPedido"><strong>Total: </strong> MZN 0,00</p>
</div>


    <button type="submit">Registar Pedido</button>
  </form>

  <script src="js/iniciar.js"></script>
  <script src="js/iniciar1.js"></script>

</body>
</html>
