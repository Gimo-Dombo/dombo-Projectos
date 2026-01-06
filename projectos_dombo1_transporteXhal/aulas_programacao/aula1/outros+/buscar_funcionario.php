<?php
include 'php/conexao.php';

if (isset($_POST['id'])) {
    $id = intval($_POST['id']);

    $res = $mysqli->query("SELECT * FROM usuarios WHERE id = $id");
    $funcionario = $res->fetch_assoc();

    if ($funcionario) {
        echo json_encode([
            'foto' => $funcionario['foto'] ?: 'padrao.png',
            'nome' => $funcionario['nome'],
            'cargo' => $funcionario['cargo'],
            'data_admissao' => $funcionario['data_admissao'],
        ]);
    } else {
        echo json_encode(null);
    }
}
