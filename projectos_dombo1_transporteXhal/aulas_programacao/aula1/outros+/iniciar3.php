<?php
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
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Restaurante & Bar - Pedido</title>
  <link rel="stylesheet" href="estilo4.css" />
</head>
<body>

  <header>
    <h1>🍽 Restaurante & Bar - Faça seu Pedido</h1>
  </header>

  <main>
    <form id="pedidoForm" method="POST" action="php/processar_pedido.php">
      <section class="secao-cardapio">
        <h2>📋 Cardápio do Dia</h2>
        <div class="container-cardapio">
          <?php while ($item = $result_cardapio->fetch_assoc()) { ?>
            <div class="item-cardapio fade-in">
              <img src="uploads/<?php echo $item['imagem']; ?>" alt="<?php echo $item['nome']; ?>" />
              <h3><?php echo $item['nome']; ?></h3>
              <p><strong>Categoria:</strong> <?php echo $item['categoria'] ?? ""; ?></p>
              <p><strong>Preço:</strong> MZN <?php echo number_format($item['preco'], 2, ',', '.'); ?></p>
              <label>Quantidade:</label>
              <input type="number" name="quantidade_<?php echo $item['id']; ?>" min="0" value="0" />
            </div>
          <?php } ?>
        </div>
      </section>

      <section class="secao-bar">
        <h2>🍹 Cardápio do Bar</h2>
        <div class="container-cardapio">
          <?php while ($item = $result_bar->fetch_assoc()) { ?>
            <div class="item-cardapio fade-in">
              <img src="uploads/<?php echo $item['imagem']; ?>" alt="<?php echo $item['nome']; ?>" />
              <h3><?php echo $item['nome']; ?></h3>
              <p><strong>Categoria:</strong> <?php echo $item['categoria']; ?></p>
              <p><strong>Preço:</strong> MZN <?php echo number_format($item['preco'], 2, ',', '.'); ?></p>
              <label>Quantidade:</label>
              <input type="number" name="quantidade_bar_<?php echo $item['id']; ?>" min="0" value="0" />
            </div>
          <?php } ?>
        </div>
      </section>

      <section class="secao-info">
        <h2>🧾 Informações do Pedido</h2>
        <div class="form-group">
          <label for="mesa">Número da Mesa:</label>
          <input type="number" name="mesa" id="mesa" required />
        </div>

        <div class="form-group">
          <label for="funcionario">Nome do Funcionário:</label>
          <input type="text" name="funcionario" id="funcionario" required />
        </div>

        <button type="submit" class="botao-enviar">Registar Pedido</button>
      </section>
    </form>
  </main>

  <footer>
    <p>&copy; <?php echo date("Y"); ?> Restaurante & Bar. Todos os direitos reservados.</p>
  </footer>

  <script src="js/iniciar1.js"></script>
</body>
</html>
