<?php
ob_start();
session_start();
require 'database.php';

// Verificar se o usuário é administrador
if (!isset($_SESSION['usuario_id']) || $_SESSION['tipo_usuario'] !== 'admin') {
    header('Location: login22.php');
    exit;
}

$id = intval($_GET['id']);

// Buscar dados da viatura
$sql = "SELECT * FROM viaturas WHERE id = $id";
$result = $conn->query($sql);
$viatura = $result->fetch_assoc();

if (!$viatura) {
    die("Viatura não encontrada.");
}

// Processar a atualização
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $matricula = $conn->real_escape_string($_POST['matricula']);
    $modelo = $conn->real_escape_string($_POST['modelo']);
    $estado = $conn->real_escape_string($_POST['estado']);

    // Verificar se o estado é válido
    $valores_permitidos = ['disponivel', 'em_circulacao', 'voltando'];
    if (!in_array($estado, $valores_permitidos)) {
        die("Erro: Valor de estado inválido.");
    }

    $sql = "UPDATE viaturas SET matricula = '$matricula', modelo = '$modelo', estado = '$estado' WHERE id = $id";
    if ($conn->query($sql) === TRUE) {
        header("Location: admin_viaturas.php");
        exit;
    } else {
        $erro = "Erro ao atualizar: " . $conn->error;
    }
}

?>
<!DOCTYPE html>
<html lang="pt">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Editar Viatura</title>
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
  <link rel="stylesheet" href="style1.css">
</head>
<body>
  <?php include 'menu.php'; ?>
  <div class="container mt-4">
      <h2>Editar Viatura</h2>
      <?php if(isset($erro)): ?>
          <div class="alert alert-danger"><?php echo $erro; ?></div>
      <?php endif; ?>
      <form method="POST">
          <div class="form-group">
              <label for="matricula">Matrícula</label>
              <input type="text" name="matricula" class="form-control" value="<?php echo $viatura['matricula']; ?>" required>
          </div>
          <div class="form-group">
              <label for="modelo">Modelo</label>
              <input type="text" name="modelo" class="form-control" value="<?php echo $viatura['modelo']; ?>" required>
          </div>
          <div class="form-group">
              <label for="estado">Estado</label>
              <select name="estado" class="form-control" required>
                  <option value="disponivel" <?php if($viatura['estado']=='disponivel') echo 'selected'; ?>>Disponível</option>
                  <option value="em_circulacao" <?php if($viatura['estado']=='em_circulacao') echo 'selected'; ?>>Em Circulação</option>
                  <option value="voltando" <?php if($viatura['estado']=='voltando') echo 'selected'; ?>>Voltando</option>
              </select>
          </div>
          <button type="submit" class="btn btn-primary">Salvar Alterações</button>
          <a href="admin_viaturas.php" class="btn btn-secondary">Cancelar</a>
      </form>
  </div>
</body>
</html>
