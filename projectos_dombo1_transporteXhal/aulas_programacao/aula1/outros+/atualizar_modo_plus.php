<?php
session_start();
include 'php/conexao.php';
include 'acesso.php';
verificar_acesso(['gerente','funcionario-plus']);

// Verifica se usuário tem permissão
if ($_SESSION['cargo'] !== 'gerente' && $_SESSION['cargo'] !== 'funcionario-plus') {
  echo json_encode(['status' => 'erro', 'mensagem' => 'Acesso negado']);
  exit;
}

// Verifica se dados foram enviados
if (isset($_POST['id']) && isset($_POST['modo_plus'])) {
  $id = (int) $_POST['id'];
  $novo_status = (int) $_POST['modo_plus'];

  $query = "UPDATE usuarios SET modo_plus = $novo_status WHERE id = $id";
  if ($mysqli->query($query)) {
    echo json_encode(['status' => 'sucesso', 'mensagem' => 'Status atualizado com sucesso.']);
  } else {
    echo json_encode(['status' => 'erro', 'mensagem' => 'Erro ao atualizar.']);
  }
} else {
  echo json_encode(['status' => 'erro', 'mensagem' => 'Dados incompletos.']);
}
