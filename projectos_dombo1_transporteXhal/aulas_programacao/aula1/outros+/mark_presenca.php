<?php
session_start();
include 'php/conexao.php';
include 'acesso.php';
verificar_acesso(['patrao']);

if (!isset($_POST['uid'],$_POST['status'])) {
    die("Dados insuficientes.");
}
$uid    = (int)$_POST['uid'];
$status = $_POST['status']==='falta' ? 'falta' : 'presente';
$data   = date('Y-m-d');

$sql = "
  INSERT INTO presencas (usuario_id,data,status)
  VALUES ($uid,'$data','$status')
  ON DUPLICATE KEY UPDATE status='$status'
";
if (!$mysqli->query($sql)) {
    die("Erro ao marcar presença: ".$mysqli->error);
}
header("Location: dashboard_patrao.php");
