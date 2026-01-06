<?php
$dados = array(
    "nome" => "Jimo Dombo",
    "email" => "dombo1gimo@email.com",
    "telefone" => "+258 848 860 487",
    "endereco" => "Maxaquene C, Maputo, Mocambique",
    "data_nascimento" => "18/01/1994",
    "Instituicao_ensino" => "IMPEN",
    "curso" => "Programacao Web"
);


header('Content-Type: application/json');
echo json_encode($dados);
?>