<?php
session_start();
include 'php/conexao.php';
//include 'acesso.php';

// Verifica acesso do usuário
//verificar_acesso(['funcionario-balcao']);

// Obtém o ID do funcionário no balcão
$uid = (int)$_SESSION['usuario_id'];

// Consultar informações do funcionário
$res = $mysqli->query("SELECT * FROM usuarios WHERE id=$uid");
$funcionario = $res->fetch_assoc();

// Consultar pedidos feitos e confirmados
$resPedidos = $mysqli->query("
    SELECT p.*, m.nome AS nome_mesa, m.numero AS numero_mesa, m.capacidade AS lugares, 
           u.nome AS nome_cliente, f.nome AS funcionario_atendente, fb.nome AS funcionario_balcao
    FROM pedidos p
    LEFT JOIN mesas m ON p.mesa_id = m.id
    LEFT JOIN usuarios u ON p.cliente_id = u.id
    LEFT JOIN usuarios f ON p.funcionario_id = f.id
    LEFT JOIN usuarios fb ON p.funcionario_balcao_id = fb.id
    WHERE p.estado = 'confirmado'
    ORDER BY p.data_pedido DESC
");

if (!$resPedidos) {
    die('Erro na consulta: ' . $mysqli->error);
}
?>

<!DOCTYPE html>
<html lang="pt">
<head>
  <meta charset="UTF-8">
  <title>Dashboard - Funcionário Balcão</title>
  <link rel="stylesheet" href="estilo7b.css">
  <script src="https://unpkg.com/lucide@latest"></script>
  <style>
    /* Estilos do layout */
    .sidebar {
      position: fixed;
      left: 0;
      top: 0;
      width: 240px;
      height: 100vh;
      background: #222;
      color: #fff;
      padding: 20px;
      box-shadow: 2px 0 10px rgba(0,0,0,0.5);
      display: flex;
      flex-direction: column;
      justify-content: space-between;
      z-index: 1000;
      transition: background 0.4s;
    }

    /* Adicione outros estilos conforme necessário */
  </style>
</head>
<body>

  <!-- Sidebar -->
  <div class="sidebar">
    <div class="logo">
      <span class="icon">🍽️</span>
      <span class="title">Restaurante & Bar</span>
    </div>
    <nav>
      <a href="#"><i class="lucide lucide-home"></i> Dashboard</a>
      <a href="#"><i class="lucide lucide-users"></i> Funcionários</a>
      <a href="#"><i class="lucide lucide-box"></i> Produtos</a>
      <a href="#"><i class="lucide lucide-file-bar-chart"></i> Relatórios</a>
      <a href="#"><i class="lucide lucide-log-out"></i> Sair</a>
    </nav>
  </div>

  <!-- Conteúdo principal -->
  <div class="main-content">
    <h1>Bem‐vindo, <?=$funcionario['nome']?></h1>

    <h2>Pedidos Confirmados</h2>

    <table id="tabelaPedidos">
      <thead>
        <tr>
          <th>Nome Mesa</th>
          <th>Nº Mesa</th>
          <th>Lugares</th>
          <th>Cliente</th>
          <th>Nº Ocupantes</th>
          <th>Prato</th>
          <th>Bebida</th>
          <th>Preço</th>
          <th>Quantidade</th>
          <th>Total Pago</th>
          <th>Funcionario Atendente</th>
          <th>Funcionario Balcão</th>
          <th>Ação</th>
        </tr>
      </thead>
      <tbody>
        <?php while ($pedido = $resPedidos->fetch_assoc()) { ?>
        <tr>
          <td><?=$pedido['nome_mesa']?></td>
          <td><?=$pedido['numero_mesa']?></td>
          <td><?=$pedido['lugares']?></td>
          <td><?=$pedido['nome_cliente'] ? $pedido['nome_cliente'] : 'N/A'?></td>
          <td><?=$pedido['ocupantes']?></td>
          <td><?=$pedido['nome_prato']?></td>
          <td><?=$pedido['nome_bebida']?></td>
          <td><?=$pedido['preco']?></td>
          <td><?=$pedido['quantidade']?></td>
          <td><?=$pedido['total_pago']?></td>
          <td><?=$pedido['funcionario_atendente']?></td>
          <td><?=$pedido['funcionario_balcao'] ? $pedido['funcionario_balcao'] : 'N/A'?></td>
          <td>
            <button class="confirmarEntrega" data-id="<?=$pedido['id']?>">Confirmar Entrega</button>
          </td>
        </tr>
        <?php } ?>
      </tbody>
    </table>

    <div id="mensagem_confirmacao"></div>

  </div>

  <!-- Animação de fundo -->
  <canvas id="bgEffect"></canvas>

  <!-- Scripts -->
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script src="js/dashboard_balcao.js"></script>

  <script>
    // Ação de confirmação de entrega
    $(document).on('click', '.confirmarEntrega', function() {
      var pedidoId = $(this).data('id');
      $.ajax({
        url: 'confirmar_entrega.php',
        type: 'POST',
        data: {id: pedidoId},
        success: function(response) {
          $('#mensagem_confirmacao').html(response);
          setTimeout(function() {
            location.reload();
          }, 2000);
        }
      });
    });
  </script>

</body>
</html>
