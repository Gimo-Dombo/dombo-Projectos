<?php
$dados = array(
    "nome" => "Almeida chambal",
    "email" => "Almeidachambal@email.com",
    "telefone" => "+258 8425336367",
    "endereco" => "Malanga, Maputo, Moçambique",
    "data_nascimento" => "06/04/2002",
    "curso" => "Programacao Web"
);



header('Content-Type: application/json');
echo json_encode($dados);
?>