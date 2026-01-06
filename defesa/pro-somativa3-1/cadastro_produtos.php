<?php

session_start();

include("bancoDadosConect.php");

function gerarNumeroSerie($tipo_material) {
    switch ($tipo_material) {
        case 'electrico':
            $prefix = 'ELEC';
            break;
        case 'canalizacao':
            $prefix = 'CAN';
            break;
        case 'construcao':
            $prefix = 'CONST';
            break;
        case 'diversos':
            $prefix = 'DIV';
            break;
        default:
            $prefix = 'GEN';
            break;
    }
    return uniqid($prefix . '-');
}

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $nome = $_POST['nome'];
    $preco = $_POST['preco'];
    $quantidade = $_POST['quantidade'];
    $validade = $_POST['validade'];
    $tipo_material = isset($_POST['tipo_material']) ? $_POST['tipo_material'] : '';
    $numero_serie = gerarNumeroSerie($tipo_material);

    // Check if the product already exists
    $sql_check = "SELECT * FROM produtos WHERE nome='$nome' AND tipo_material='$tipo_material'";
    $result = $conexao->query($sql_check);

    if ($result->num_rows > 0) {
        // Product exists, update the quantity
        $row = $result->fetch_assoc();
        $new_quantity = $row['quantidade'] + $quantidade;
        $sql_update = "UPDATE produtos SET quantidade='$new_quantity', preco='$preco', validade='$validade' WHERE nome='$nome' 
        AND tipo_material='$tipo_material'";
        if ($conexao->query($sql_update) === TRUE) {
            echo "Quantidade do produto atualizada com sucesso";
        } else {
            echo "Erro: " . $sql_update . "<br>" . $conexao->error;
        }
    } else {
        // Product does not exist, insert a new record
        $sql_insert = "INSERT INTO produtos (nome, preco, quantidade, validade, tipo_material, serie) 
        VALUES ('$nome', '$preco', '$quantidade', '$validade', '$tipo_material', '$numero_serie')";
        if ($conexao->query($sql_insert) === TRUE) {
            echo "Produto cadastrado com sucesso";
        } else {
            echo "Erro: " . $sql_insert . "<br>" . $conexao->error;
        }
    }
}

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
    echo "<link rel='stylesheet' type='text/css' href='styles1.css'>";
   }
?>
</head>
<body>

<div>
    
<h1> Cadastrar Produtos </h1>
<form action="cadastro_produtos.php" method="post"> 

<label for="nome"> Nome do Produto: </label>
<input type="text" id="nome" name="nome" required>
<label for="preco"> Preco: </label>
<input type="number" id="preco" name="preco" required>
<label for="quantidade"> Quantidade: </label>
<input type="number" id="quantidade" name="quantidade" required>
<label for="validade"> Validade: </label>
<input type="date" id="validade" name="validade">
<label for="tipo_material"> Tipo de Material: </label>
<select id="tipo_material" name="tipo_material" required>
    <option value="electrico">Eléctrico</option>
    <option value="canalizacao">Canalização</option>
    <option value="construcao">Construção</option>
    <option value="diversos">Diversos</option>
</select>
          <button type="submit"> Cadastrar </button>
</form>
           </div>
<p> <a href="inicial.php"> Voltar a Pagina Inicial </a></p>
    
</body>
</html>