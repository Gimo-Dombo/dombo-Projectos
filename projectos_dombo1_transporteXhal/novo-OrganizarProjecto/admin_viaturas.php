<?php
session_start();
require 'database.php';

// Verificar se o usuário é administrador
/*
if (!isset($_SESSION['usuario_id']) || $_SESSION['tipo_usuario'] !== 'admin') {
    header('Location: login22.php');
    exit;
}  */

// Processar exclusão
if (isset($_GET['excluir_viatura'])) {
    $id = intval($_GET['excluir_viatura']);
    $sql = "DELETE FROM viaturas WHERE id = $id";
    $conn->query($sql);
    header("Location: admin_viaturas.php");
    exit;
}

// Buscar todas as viaturas
$sql = "SELECT * FROM viaturas";
$result = $conn->query($sql);
$viaturas = [];
while ($row = $result->fetch_assoc()) {
    $viaturas[] = $row;
}
?>
<!DOCTYPE html>
<html lang="pt">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Gerenciar Viaturas</title>
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
  <link rel="stylesheet" href="estilo129911.css">
</head>
<body>
  <?php include 'menu.php'; ?>
  <div class="container mt-4">
      <h2>Gerenciar Viaturas</h2>
      <table class="table table-bordered">
          <thead>
              <tr>
                  <th>Matrícula</th>
                  <th>Modelo</th>
                  <th>Estado</th>
                  <th>Ações</th>
              </tr>
          </thead>
          <tbody>
              <?php foreach ($viaturas as $viatura): ?>
                  <tr>
                      <td><?php echo $viatura['matricula']; ?></td>
                      <td><?php echo $viatura['modelo']; ?></td>
                      <td><?php echo $viatura['estado']; ?></td>
                      <td>
                          <a href="editar_viatura.php?id=<?php echo $viatura['id']; ?>" class="btn btn-sm btn-info">Editar</a>
                          <a href="admin_viaturas.php?excluir_viatura=<?php echo $viatura['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Tem certeza?')">Excluir</a>
                      </td>
                  </tr>
              <?php endforeach; ?>
          </tbody>
      </table>
      <a href="admin.php" class="btn btn-secondary">Voltar</a>
  </div>
</body>
</html>
