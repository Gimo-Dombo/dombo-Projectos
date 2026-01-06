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
  <title>Pedido de Restaurante</title>
  <link rel="stylesheet" href="estilo4.css" />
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


  <div class="container">
    <header>
      <h1>🍽️ Sistema de Pedidos - Restaurante & Bar</h1>
    </header>

    <form id="pedidoForm" method="POST" action="processar_pedido.php">
      
      <!-- CARDÁPIO DO DIA -->
      <section class="secao-cardapio">
        <h2>Cardápio do Dia</h2>
        <div class="grade-cardapio">
          <?php while ($item = $result_cardapio->fetch_assoc()) { ?>
            <div class="item-cardapio animar">
              <img src="uploads/<?php echo $item['imagem']; ?>" alt="<?php echo $item['nome']; ?>" />
              <h3><?php echo $item['nome']; ?></h3>
              <p><strong>Categoria:</strong> <?php echo $item['categoria']; ?></p>
              <p><strong>Preço:</strong> MZN <?php echo number_format($item['preco'], 2, ',', '.'); ?></p>
              <label>Quantidade:</label>
              <input type="number" name="quantidade_<?php echo $item['id']; ?>" min="0" value="0" />
            </div>
          <?php } ?>
        </div>
      </section>

      <!-- CARDÁPIO DO BAR -->
      <section class="secao-cardapio">
        <h2>Cardápio do Bar</h2>
        <div class="grade-cardapio">
          <?php while ($item = $result_bar->fetch_assoc()) { ?>
            <div class="item-cardapio animar">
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

      <!-- INFORMAÇÕES DO PEDIDO -->
      <section class="secao-informacoes">
        <h2>Informações do Pedido</h2>
        <div class="grupo-input">
          <label for="mesa">Número da Mesa:</label>
          <input type="number" name="mesa" id="mesa" required />
        </div>
        <div class="grupo-input">
          <label for="funcionario">Nome do Funcionário:</label>
          <input type="text" name="funcionario" id="funcionario" required />
        </div>

        <button type="submit" class="botao-pedido">📥 Registar Pedido</button>
      </section>

    </form>
  </div>

  <script src="js/iniciar.js"></script>
</body>
</html>
