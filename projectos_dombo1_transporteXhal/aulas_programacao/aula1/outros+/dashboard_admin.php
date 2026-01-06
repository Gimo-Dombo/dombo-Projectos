<?php
session_start();
include 'php/conexao.php';
//include 'acesso.php';
//verificar_acesso(['administrador']);

$uid = (int)$_SESSION['usuario_id'];
$res = $mysqli->query("SELECT * FROM usuarios WHERE id=$uid");
$user = $res->fetch_assoc();

// Tratamento de update de perfil
if ($_SERVER['REQUEST_METHOD']=='POST') {
  $nome = $mysqli->real_escape_string($_POST['nome']);
  $idade = (int)$_POST['idade'];
  $residencia = $mysqli->real_escape_string($_POST['bairro']);
  $celular = $mysqli->real_escape_string($_POST['celular']);
  $mysqli->query("
    UPDATE usuarios SET 
      nome='$nome',
      idade=$idade,
      residencia='$residencia',
      celular='$celular'
    WHERE id=$uid
  ");
  header("Location: dashboard.php");
  exit;
}
?>
<!DOCTYPE html>
<html lang="pt">
<head><meta charset="UTF-8"><title>Admin Dashboard</title>
<link rel="stylesheet" href="estilo4.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" integrity="sha384-k6RqeWeci5ZR/Lv4MR0sA0FfDOM8d7xj1z5l5e5e5e5e5e5e5e5e5e5e5e5e5" crossorigin="anonymous">
  <style>/* seu CSS aqui */</style>
</head>
<body>
  <h1>Bem‐vindo, Administrador</h1>
  <h2>Seu Perfil</h2>
  <form method="post" enctype="multipart/form‐data"><label>Nome: <input name="nome" value="<?=htmlspecialchars($user['nome'] ?? '')?>" required></label>
<label>Idade: <input type="number" name="idade" value="<?=htmlspecialchars((string)($user['idade'] ?? ''))?>"></label>
<label>Residência: <input name="residencia" value="<?=htmlspecialchars($user['bairro'] ?? '')?>"></label>
<label>Celular: <input name="celular" value="<?=htmlspecialchars($user['celular'] ?? '')?>"></label>
<label>Cargo: <input value="<?=htmlspecialchars($user['cargo'] ?? '')?>" disabled></label>
<label>Turno: <input value="<?=htmlspecialchars($user['turno'] ?? '')?>" disabled></label> 

    <button type="submit">Atualizar Perfil</button>
  </form> 

  <p> <a href="mural5.php">Acessar </a></p> <br>
  <br>
   <p> <a href="comunicacao/index11.php"> Conunicacao  </a></p>
 <p> <a href="comunicacao/index2.php"> Comunicacao2  </a></p>


  <h2>Monitoramento do Sistema</h2>
  <!-- Aqui você pode puxar logs, estatísticas, alertas de violação, etc. -->
</body>
</html>
