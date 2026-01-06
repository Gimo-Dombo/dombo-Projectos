<?php include 'php/conexao.php'; ?>
<?php
// Verifica se o formulário foi enviado
/*  if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $mesa = $_POST["mesa"];
    $funcionario = $_POST["funcionario"];
    $pratos = $_POST["pratos"];
    $bebidas = $_POST["bebidas"];

    // Processa os pratos
    foreach ($pratos as $id => $quantidade) {
        if ($quantidade > 0) {
            $sql = "INSERT INTO pedidos (mesa, funcionario, prato_id, quantidade) VALUES ('$mesa', '$funcionario', '$id', '$quantidade')";
            $mysqli->query($sql);
        }
    }

    // Processa as bebidas
    foreach ($bebidas as $id => $quantidade) {
        if ($quantidade > 0) {
            $sql = "INSERT INTO pedidos (mesa, funcionario, bebida_id, quantidade) VALUES ('$mesa', '$funcionario', '$id', '$quantidade')";
            $mysqli->query($sql);
        }
    }

    echo "<h3>Pedido Enviado!</h3>";
}
  

session_start();
// Verifica se o usuário está logado e tem permissão
// if (!isset($_SESSION['usuario']) || $_SESSION['nivel'] !== 'gerente') {
//     die("Acesso negado.");
// }   */
// ?>

<!DOCTYPE html>
<html lang="pt">
<head>
  <meta charset="UTF-8">
  <title>Cardápio do Dia</title>
  <link rel="stylesheet" href="estilo5.css">
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>
  <header>
    <h1>🍽️ Cardápio do Dia & Bar</h1>
  </header>

  <main>
    <form id="pedidoForm">
      <section id="cardapio">
        <h2>🍛 Pratos</h2>
        <div class="grid">
          <?php
          $sql = "SELECT * FROM cardapio_dia";
          $res = $mysqli->query($sql);
          while ($row = $res->fetch_assoc()) {
            echo "<div class='card'>
              <img src='imagens/{$row['imagem']}' alt='{$row['nome']}'>
              <h3>{$row['nome']}</h3>
              <p>{$row['descricao']}</p>
              <span>Preço: {$row['preco']} MZN</span>
              <input type='number' name='pratos[{$row['id']}]' min='0' placeholder='Qtd'>
            </div>";
          }
          ?>
        </div>

        <h2>🍷 Bebidas</h2>
        <div class="grid">
          <?php
          $sql = "SELECT * FROM cardapio_bar";
          $res = $mysqli->query($sql);
          while ($row = $res->fetch_assoc()) {
            echo "<div class='card'>
              <img src='imagens/{$row['imagem']}' alt='{$row['nome']}'>
              <h3>{$row['nome']}</h3>
              <span>Preço: {$row['preco']} MZN</span>
              <input type='number' name='bebidas[{$row['id']}]' min='0' placeholder='Qtd'>
            </div>";
          }
          ?>
        </div>
      </section>

      <section id="mesa-info">
        <label>📍 Número da Mesa:</label>
        <input type="text" name="mesa" required>
        <label>👤 Funcionário Atendente:</label>
        <input type="text" name="funcionario" required>
        <button type="submit">Enviar Pedido</button>
      </section>
    </form>
  </main>

  <div id="mensagem"></div>

  <script src="sistema_bar_restaurante1.js"></script>
</body>
</html>
