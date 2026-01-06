<?php

include("bancoDadosConect.php");

function verificarNivelEstoque($limite) {
    global $conexao;
    $sql = "SELECT nome, quantidade FROM produtos WHERE quantidade < $limite";

    $result = $conexao->query($sql);

    if($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            echo "<div style='color: red;'>Alerta: O produto " . $row['nome'] 
            . " está com estoque baixo! <br> <br> Quantidade Atual: "  .  "<div id='verEstoque'>"
             . "<br>" . $row['quantidade'] . "</div>" . "<br></div>";
        }
    } else {
        echo "<div style='color: green;'>Todos os produtos estão com estoque adequado. <br></div>";
    }
}
      // Definir o limite do estoque baixo
$limiteEstoqueBaixo = 10;
verificarNivelEstoque($limiteEstoqueBaixo);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
           <?php
$incluirEstilos = true;
   if($incluirEstilos) {
    echo "<link rel='stylesheet' type='text/css' href='styles3.css'>";
   }
?>
</head>
<body>

<h1> Verificar Estoque </h1>

<?php
         verificarNivelEstoque(10);
?>

<p> <a href="inicial.php"> Voltar a Pagina Inicial </a></p>

<?php include("footer.php");  ?>
    
</body>
</html>