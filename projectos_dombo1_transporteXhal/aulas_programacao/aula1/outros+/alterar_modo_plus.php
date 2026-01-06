<?php
include 'php/conexao.php';
include 'acesso.php';
verificar_acesso(['gerente','funcionario-plus']);

$id = (int)$_POST['id'];
$status = (int)$_POST['cargo'];

if ($mysqli->query("UPDATE usuarios SET modo_plus = $status WHERE id = $id")) {
    echo $status ? "Acesso concedido ao modo Plus." : "Acesso revogado com sucesso.";
} else {
    echo "Erro ao atualizar acesso.";
}
