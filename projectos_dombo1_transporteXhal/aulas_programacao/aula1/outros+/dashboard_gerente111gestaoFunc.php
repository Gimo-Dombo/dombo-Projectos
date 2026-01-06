<!DOCTYPE html>
<html lang="pt">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Gestão de Funcionários</title>
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background: linear-gradient(to right, #e0f7fa, #80deea);
      padding: 20px;
      color: #333;
    }
    h2 {
      text-align: center;
      color: #00796b;
    }
    section {
      margin: 20px 0;
    }
    form {
      display: flex;
      gap: 10px;
      flex-wrap: wrap;
    }
    input, select, button {
      padding: 10px;
      border: 1px solid #ccc;
      border-radius: 6px;
    }
    button {
      background-color: #00796b;
      color: white;
      cursor: pointer;
      transition: background 0.3s ease;
    }
    button:hover {
      background-color: #004d40;
    }
    table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 20px;
    }
    th, td {
      border: 1px solid #ccc;
      padding: 8px;
      text-align: center;
    }
    th {
      background-color: #004d40;
      color: white;
    }
    .resumo {
      background: #b2dfdb;
      padding: 15px;
      border-radius: 8px;
    }
  </style>
</head>
<body>
<?php
include 'php/conexao.php';

$cargoFiltro = $_GET['cargoFiltro'] ?? '';
$buscar = $_GET['buscar'] ?? '';

$sql = "SELECT * FROM usuarios WHERE 1";
if ($cargoFiltro) {
  $sql .= " AND cargo = '$cargoFiltro'";
}
if ($buscar) {
  $sql .= " AND nome LIKE '%$buscar%'";
}
$lista = $mysqli->query($sql);

$totalFuncionarios = $mysqli->query("SELECT COUNT(*) FROM usuarios")->fetch_row()[0];
$totalAtivos = $mysqli->query("SELECT COUNT(*) FROM usuarios WHERE estado = 1")->fetch_row()[0];
$totalInativos = $mysqli->query("SELECT COUNT(*) FROM usuarios WHERE estado = 0")->fetch_row()[0];

if (isset($_POST['mudar_status'])) {
  $id = $_POST['id_funcionario'];
  $novoStatus = $_POST['novo_status'];
  $mysqli->query("UPDATE usuarios SET estado = $novoStatus WHERE id = $id");
  header("Location: " . $_SERVER['PHP_SELF']);
  exit;
}
?>

<h2>Gestão de Funcionários</h2>

<section class="resumo">
  <h3>Resumo do Sistema</h3>
  <p>Total de Funcionários: <?= $totalFuncionarios ?></p>
  <p>Ativos: <?= $totalAtivos ?> | Inativos: <?= $totalInativos ?></p>
</section>

<section class="filtros">
  <form method="GET">
    <label for="cargoFiltro">Cargo:</label>
    <select name="cargoFiltro" id="cargoFiltro">
      <option value="">Todos</option>
      <option value="funcionario" <?= $cargoFiltro === 'funcionario' ? 'selected' : '' ?>>Funcionário</option>
      <option value="funcionario-plus" <?= $cargoFiltro === 'funcionario-plus' ? 'selected' : '' ?>>Funcionário Plus</option>
    </select>

    <input type="text" name="buscar" placeholder="Buscar por nome..." value="<?= htmlspecialchars($buscar) ?>">
    <button type="submit">Filtrar</button>
  </form>
</section>

<section class="exportar">
  <form method="POST" action="exportar.php">
    <button type="submit" name="exportar_excel">Exportar Excel</button>
    <button type="submit" name="exportar_pdf">Exportar PDF</button>
  </form>
</section>

<table>
  <thead>
    <tr>
      <th>#</th>
      <th>Nome</th>
      <th>Email</th>
      <th>Idade</th>
      <th>Cargo</th>
      <th>Residência</th>
      <th>Telefone</th>
      <th>Gênero</th>
      <th>Status</th>
      <th>Ação</th>
    </tr>
  </thead>
  <tbody>
    <?php $i = 1; while($func = $lista->fetch_assoc()): ?>
    <tr>
      <td><?= $i++ ?></td>
      <td><?= $func['nome'] ?></td>
      <td><?= $func['email'] ?></td>
      <td><?= $func['idade'] ?></td>
      <td><?= $func['cargo'] ?></td>
      <td><?= $func['bairro'] ?></td>
      <td><?= $func['celular'] ?></td>
      <td><?= $func['genero'] ?></td>
      <td><?= $func['estado'] ? 'Ativo' : 'Inativo' ?></td>
      <td>
        <form method="POST">
          <input type="hidden" name="id_funcionario" value="<?= $func['id'] ?>">
          <input type="hidden" name="novo_status" value="<?= $func['estado'] ? 0 : 1 ?>">
          <button type="submit" name="mudar_status">
            <?= $func['estado'] ? 'Desativar' : 'Ativar' ?>
          </button>
        </form>
      </td>
    </tr>
    <?php endwhile; ?>
  </tbody>
</table>

</body>
</html>
