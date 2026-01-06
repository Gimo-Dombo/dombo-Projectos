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
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Pedidos - Restaurante & Bar</title>
  <link rel="stylesheet" href="estilo4.css">
</head>
<body>

<!-- Botão de Ajuda Flutuante -->
<div id="ajuda-botao" onclick="mostrarAjuda()">❓ Ajuda</div>

<!-- Modal de Ajuda -->
<div id="modal-ajuda" class="modal-ajuda">
  <div class="modal-conteudo">
    <span class="fechar" onclick="fecharAjuda()">&times;</span>
    <h3>Como Fazer o Pedido?</h3>
    <p>1️⃣ Escolha a quantidade de pratos e bebidas desejados.<br>
       2️⃣ Informe o número da mesa e o nome do funcionário que está atendendo.<br>
       3️⃣ Clique em <strong>Registar Pedido</strong> para finalizar.</p>
  </div>
</div>

<!-- Alerta de Sucesso -->
<div id="alerta-sucesso" class="alerta-sucesso">
  ✅ Pedido enviado com sucesso!
</div>


  <header>
    <h1>Cardápio do Restaurante & Bar</h1>
  </header>

  <main>
    <form id="pedidoForm" method="POST" action="processar_pedido.php">
      <section class="cardapio">
        <h2>🍽️ Cardápio do Dia</h2>
        <div id="cardapio_dia" class="cardapio-lista">
          <?php while ($item = $result_cardapio->fetch_assoc()) { ?>
            <div class="item-cardapio">
              <img src="uploads/<?php echo $item['imagem']; ?>" alt="<?php echo $item['nome']; ?>" />
              <h3><?php echo $item['nome']; ?></h3>
              <p><strong>Categoria:</strong> <?php echo $item['categoria']; ?></p>
              <p><strong>Preço:</strong> MZN <?php echo number_format($item['preco'], 2, ',', '.'); ?></p>
              <label for="quantidade_<?php echo $item['id']; ?>">Quantidade:</label>
              <input type="number" name="quantidade_<?php echo $item['id']; ?>" id="quantidade_<?php echo $item['id']; ?>" min="0" value="0" />
            </div>
          <?php } ?>
        </div>
      </section>

      <section class="cardapio">
        <h2>🍷 Cardápio do Bar</h2>
        <div id="cardapio_bar" class="cardapio-lista">
          <?php while ($item = $result_bar->fetch_assoc()) { ?>
            <div class="item-cardapio">
              <img src="uploads/<?php echo $item['imagem']; ?>" alt="<?php echo $item['nome']; ?>" />
              <h3><?php echo $item['nome']; ?></h3>
              <p><strong>Categoria:</strong> <?php echo $item['categoria']; ?></p>
              <p><strong>Preço:</strong> MZN <?php echo number_format($item['preco'], 2, ',', '.'); ?></p>
              <label for="quantidade_bar_<?php echo $item['id']; ?>">Quantidade:</label>
              <input type="number" name="quantidade_bar_<?php echo $item['id']; ?>" id="quantidade_bar_<?php echo $item['id']; ?>" min="0" value="0" />
            </div>
          <?php } ?>
        </div>
      </section>

      <section class="pedido-info">
        <h2>📝 Informações do Pedido</h2>
        <label for="mesa">Número da Mesa:</label>
        <input type="number" name="mesa" id="mesa" required placeholder="Ex: 1, 2, 3..." />

        <label for="funcionario">Nome do Funcionário:</label>
        <input type="text" name="funcionario" id="funcionario" required placeholder="Nome do funcionário de atendimento" />

        <button type="submit">Registar Pedido</button>
      </section>
    </form>
  </main>

  <footer>
    <p>&copy; <?php echo date('Y'); ?> Restaurante & Bar. Todos os direitos reservados.</p>
  </footer>

  <script src="js/iniciar.js"></script>
</body>
</html>
