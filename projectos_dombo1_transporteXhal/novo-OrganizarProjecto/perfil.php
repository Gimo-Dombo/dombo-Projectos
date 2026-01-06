<?php
session_start();
require 'database.php';

if (!isset($_SESSION['usuario_id'])) {
    header('Location: login22.php');
    exit;
}

$id = $_SESSION['usuario_id'];

// Atualizar senha (exemplo simples)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['atualizar_senha'])) {
    $senha_atual = $_POST['senha_atual'];
    $nova_senha = $_POST['nova_senha'];
    
    // Buscar dados atuais
    $sql = "SELECT senha FROM usuarios WHERE id = $id";
    $result = $conn->query($sql);
    $usuario = $result->fetch_assoc();
    
    if (password_verify($senha_atual, $usuario['senha'])) {
        $hash = password_hash($nova_senha, PASSWORD_DEFAULT);
        $sql = "UPDATE usuarios SET password = '$hash' WHERE id = $id";
        if ($conn->query($sql) === TRUE) {
            $mensagem = "Senha atualizada com sucesso!";
        } else {
            $erro = "Erro ao atualizar senha: " . $conn->error;
        }
    } else {
        $erro = "Senha atual incorreta.";
    }
}

$sql = "SELECT nome_utilizador, tipo_usuario FROM usuarios WHERE id = $id";
$result = $conn->query($sql);
$usuario = $result->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="pt">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Perfil</title>
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <?php include 'menu.php'; ?>
  <div class="container mt-4">
      <h2>Perfil do Usuário</h2>
      <p><strong>Usuário:</strong> <?php echo htmlspecialchars($usuario['nome_utilizador']); ?></p>
      <p><strong>Papel:</strong> <?php echo $usuario['tipo_usuario']; ?></p>
      
      <h3>Alterar Senha</h3>
      <?php if(isset($mensagem)): ?>
          <div class="alert alert-success"><?php echo $mensagem; ?></div>
      <?php elseif(isset($erro)): ?>
          <div class="alert alert-danger"><?php echo $erro; ?></div>
      <?php endif; ?>
      <form method="POST">
          <div class="form-group">
              <label for="senha_atual">Senha Atual</label>
              <input type="password" name="senha_atual" class="form-control" required>
          </div>
          <div class="form-group">
              <label for="nova_senha">Nova Senha</label>
              <input type="password" name="nova_senha" class="form-control" required>
          </div>
          <button type="submit" name="atualizar_senha" class="btn btn-primary">Atualizar Senha</button>
      </form>
  </div>
</body>
</html>
