<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>

    <?php

$incluirEstilos = true;

   if($incluirEstilos) {
    echo "<link rel='stylesheet' type='text/css' href='menu2.css'>";
   }

?>

</head>
<body>
    
<form action="" method="post">
    <p> Produto: 
        <select name="produto_id">
            <?php
            $stmt = $pdo -> query("SELECT * FROM produtos");
            $produtos = $stmt -> fetchAll();
            foreach ($produtos as $produto) {
                echo "<option value ='{$produto['id']}'> {$produto['nome']} </option>";

            }
            ?>
            </select> <br>

    </p>
    <p> Quantidade: <input type="number" name="quantidade" required></p> <br>
    <button type="submit"> Emitir Fatura </button>
</form>


<?php

session_start();

if(!isset($_SESSION['utilizador_id'])) {

    header("Location: login.php");
    exit;
}

include 'config.php';

if($_SERVER['REQUEST_METHOD'] == 'POST') {

    $produto_id = $_POST['produto_id'];
    $quantidade = $_POST['quantidade'];
    $funcionario_id = $_SESSION['utilizador_id'];

    //$stmt = $pdo -> prepare("SELECT * FROM produtos WHERE id = ?");
    $stmt = $mysqli -> prepare("SELECT * FROM produtos WHERE id = ?");
    $stmt -> execute([$produto_id]);
    $produto = $stmt -> fetch();

    if($produto && $produto['quantidade'] >= $quantidade) {
        
        $peco_total = $produto['preco'] * $quantidade;
       // $stmt = $pdo -> prepare("INSERT INTO vendas (produto_id, quantidade, preco_total, funcionario_id) VALUES (?, ?, ?, ?)");
       $stmt = $mysqli -> prepare("INSERT INTO vendas (produto_id, quantidade, preco_total, funcionario_id) VALUES (?, ?, ?, ?)");
        $stmt -> execute([$produto_id, $quantidade, $preco_total, $funcionario_id]);

        //$stmt = $pdo -> prepare("UPDATE produtos SET quantidade = quantidade - ? WHERE id = ?");
        $stmt = $mysqli -> prepare("UPDATE produtos SET quantidade = quantidade - ? WHERE id = ?");
        $stmt -> execute([$quantidade, $produto_id]);

        echo "Fatura emitida com sucesso!";

    } else {
        echo "Quantidade Insuficiente em estoque!";
    }
}


?>





</body>
</html>





