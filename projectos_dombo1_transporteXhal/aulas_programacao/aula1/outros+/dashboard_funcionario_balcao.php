<?php
session_start();
include 'php/conexao.php';
include 'acesso.php';

// Verifica acesso do usuário
verificar_acesso(['funcionario-balcao']);

// Obter o id do usuário logado
$uid = (int)$_SESSION['usuario_id'];
$res = $mysqli->query("SELECT * FROM usuarios WHERE id = $uid");
$user = $res->fetch_assoc();

// Buscar pedidos não entregues
$pedidos = $mysqli->query("SELECT * FROM pedidos WHERE estado = 'pendente'");

?>

<!DOCTYPE html>
<html lang="pt">
<head>
  <meta charset="UTF-8">
  <title>Dashboard - Funcionário Balcão</title>
  <link rel="stylesheet" href="estilo7bbb2.css">
  <script src="https://unpkg.com/lucide@latest"></script>
  <style>
    /* Adicione aqui o estilo semelhante ao utilizado no dashboard_funcionario.php */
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
    <h1>Bem-vindo, <?= $user['nome'] ?></h1>

    <h2>Pedidos Pendentes</h2>
    <table>
      <thead>
        <tr>
          <th>ID Pedido</th>
          <th>Nome Mesa</th>
          <th>Número da Mesa</th>
          <th>Prato</th>
          <th>Bebida</th>
          <th>Preço</th>
          <th>Quantidade</th>
          <th>Total Pago</th>
          <th>Confirmar Entrega</th>
        </tr>
      </thead>
      <tbody>
        <?php while ($pedido = $pedidos->fetch_assoc()) { ?>
          <tr>
            <td><?= $pedido['id'] ?></td>
            <td><?= $pedido['mesa_nome'] ?></td>
            <td><?= $pedido['mesa_numero'] ?></td>
            <td><?= $pedido['prato'] ?></td>
            <td><?= $pedido['bebida'] ?></td>
            <td><?= number_format($pedido['preco'], 2, ',', '.') ?> MZN</td>
            <td><?= $pedido['quantidade'] ?></td>
            <td><?= number_format($pedido['preco'] * $pedido['quantidade'], 2, ',', '.') ?> MZN</td>
            <td>
              <form method="POST" action="confirmar_entrega.php">
                <input type="hidden" name="pedido_id" value="<?= $pedido['id'] ?>">
                <button type="submit" name="confirmar">Confirmar Entrega</button>
              </form>
            </td>
          </tr>
        <?php } ?>
      </tbody>
    </table>

    <h2>Tabela de Mesas</h2>
    <table>
      <thead>
        <tr>
          <th>Nome da Mesa</th>
          <th>Número da Mesa</th>
          <th>Número de Lugares</th>
          <th>Nome do Cliente</th>
          <th>Número de Ocupantes</th>
          <th>Pedidos</th>
          <th>Atendente</th>
          <th>Balcão (Confirmado por)</th>
        </tr>
      </thead>
      <tbody>
        <?php
          // Obter informações das mesas
          $mesas = $mysqli->query("SELECT * FROM mesas");
          while ($mesa = $mesas->fetch_assoc()) {
            // Obter pedidos relacionados a essa mesa
            $pedidos_mesa = $mysqli->query("SELECT * FROM pedidos WHERE mesa_numero = " . (int)$mesa['mesa_numero']);
        ?>
          <tr>
            <td><?= $mesa['nome_mesa'] ?></td>
            <td><?= $mesa['numero_mesa'] ?></td>
            <td><?= $mesa['lugares'] ?></td>
            <td><?= $mesa['cliente_nome'] ?></td>
            <td><?= $mesa['ocupantes'] ?></td>
            <td>
              <?php while ($pedido_mesa = $pedidos_mesa->fetch_assoc()) { ?>
                <div>
                  <strong>Prato:</strong> <?= $pedido_mesa['prato'] ?> <br>
                  <strong>Bebida:</strong> <?= $pedido_mesa['bebida'] ?> <br>
                  <strong>Total:</strong> <?= number_format($pedido_mesa['preco'] * $pedido_mesa['quantidade'], 2, ',', '.') ?> MZN <br>
                </div>
              <?php } ?>
            </td>
            <td>
            <?php
// Verificar se a chave 'funcionario_atendeu' existe e se a consulta retornou resultados
if (isset($mesa['funcionario_atendeu']) && !empty($mesa['funcionario_atendeu'])) {
    // Obter nome do atendente
    $atendente_result = $mysqli->query("SELECT nome FROM usuarios WHERE id = " . (int)$mesa['funcionario_atendeu']);
    
    // Verificar se a consulta retornou algum resultado
    if ($atendente_result && $atendente_result->num_rows > 0) {
        $atendente = $atendente_result->fetch_assoc();
        echo $atendente['nome'];
    } else {
        echo 'Atendente não encontrado';
    }
} else {
    echo 'Informação do atendente não disponível';
}
?>

            </td>
            <td>
            <?php
// Verificar se a chave 'funcionario_atendeu' existe e se a consulta retornou resultados
if (isset($mesa['funcionario_balcao']) && !empty($mesa['funcionario_balcao'])) {
    // Obter nome do atendente
    $atendente_result = $mysqli->query("SELECT nome FROM usuarios WHERE id = " . (int)$mesa['funcionario_balcao']);
    
    // Verificar se a consulta retornou algum resultado
    if ($atendente_result && $atendente_result->num_rows > 0) {
        $atendente = $atendente_result->fetch_assoc();
        echo $atendente['nome'];
    } else {
        echo 'Atendente não encontrado';
    }
} else {
    echo 'Informação do atendente não disponível';
}
?>

            </td>
          </tr>
        <?php } ?>
      </tbody>
    </table>
  </div>

  <!-- Scripts -->
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script src="js/cardapio1.js"></script>

</body>
</html>
