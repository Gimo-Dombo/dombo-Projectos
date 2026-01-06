<?php

include("bancoDadosConect.php");
/*
session_start();
if($_SESSION['categoria'] != 'gerente') {
    header("LOcation: login.php");
    exit();

}
    */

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

<header>

<h1> Bem vindo, <?php echo $categoria; ?> </h1>
<nav>
    <ul>
        <li> <a href="cadastro01_produtos.php"> Cadastrar Produtos </a></li>
        <li> <a href="verificar_estoque.php"> Verificar Estoque </a></li>
        <li> <a href="disponibilizar_produtos.php"> Disponibilizar Produtos </a></li>
        <li> <a href="relatorios_detalhados.php"> Emitir Relatorios </a></li>
        <li> <a href="sair.php"> Sair </a> </li>
    </ul>
</nav>

</header>

<section>

<h2> Disponibilizar Produtos </h2>
<p> Aqui voce pode disponibilizar produtos </p>

<form action="disponibilizar_produtos.php" method="post">

<label for="produto_id"> ID do Produto </label>
<select id="produto_id" name="produto_id" required>
        <option value="" disabled selected>Selecione um produto</option>
        <?php
        // Consultar produtos cadastrados no banco de dados
        $sql = "SELECT id, nome FROM produtos WHERE disponivel = 0";
        $resultado = $conexao->query($sql);

        if ($resultado->num_rows > 0) {
            // Listar produtos como opções no dropdown
            while ($produto = $resultado->fetch_assoc()) {
                echo "<option value='" . $produto['id'] . "'>" . htmlspecialchars($produto['nome']) . "</option>";
            }
        } else {
            echo "<option value='' disabled>Nenhum produto disponível</option>";
        }
        ?>
    </select>
<button type="submit"> Disponibilizar </button>

</form>

</section>

<section>

<h2> Relatorios </h2>
<p> Aqui voce pode emitir relatorios de estoque e vendas </p>

<form action="relatorios_detalhados.php" method="post">

<label for="tipo_relatorio"> Tipo de Relatorio </label>
<select name="tipo_relatorio" id="tipo_relatorio" required>

<option value="diario"> Diario </option>
<option value="semanal"> Semanal </option>
<option value="mensal"> Mensal </option>

</select>
<button type="submit"> Gerar Relatorios </button>

</form>

</section>

<?php

$incluirScript = true;

   if($incluirScript) {
    echo "<script src='produtosDisponiveis.js'> </script";
   }

?>

<p> <a href="inicial.php"> Voltar a Pagina Inicial </a></p>

<?php include("footer.php"); ?> 

</body>
</html>