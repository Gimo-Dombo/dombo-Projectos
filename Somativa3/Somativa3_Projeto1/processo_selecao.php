<?php
session_start();

include("bancoDadosConect.php");

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    if(isset($_POST['selecionar_produtos'])) {
        $selecionar_produtos = $_POST['selecionar_produtos'];
        foreach($selecionar_produtos as $produto_id) {

            // Aqui pode adionar a logica para processar produtos selecionados


            echo "Produto selecionado: " . $produto_id . "<br>";
        }
    } else {
        echo "Nenhum Produto Selecionado.";
    }
}

?>