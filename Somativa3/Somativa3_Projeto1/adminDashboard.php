<?php

session_start();
if (!isset($_SESSION['utilizador_id']) || $_SESSION['categoria'] !== 'administrador') {
    header('Location: index.php');
    exit();
} 
    
include("bancoDadosConect.php");

$sql = "SELECT * FROM utilizadores";
$result = $conexao->query($sql);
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
<header class="container">


<h1> Bem vindo, Administrador </h1>
<div id="branding">

<nav>
    <ul>
        <li class="current"> <a href="cadastro01_produtos.php"> Cadastrar Produtos </a></li>
        <li> <a href="registo23.php"> Cadastrar Utilizadores </a></li>
        <li><a href="disponibilizar_produtos.php"> Disponibilizar Produtos  </a></li>
        <li> <a href="verificar_estoque.php"> Verificar Estoque </a></li>
        <li> <a href="relatorios_detalhados.php"> Emitir Relatorios </a></li>
        <li> <a href="relatorio.php"> Emitir Relatorios Detalhado </a></li>
        <li> <a href="auditoria.php"> Auditoria do Sistema </a></li>
        <li> <a href="sair.php"> Sair </a> </li>
    </ul>
</nav>

</div>
</header>

<section id="showcase">

<h2> Gerenciamento de Utilizadores </h2>

<p> Aqui pode gerenciar os Utilizadores do Sistema. </p>

<form action="gerenciar_utilizador.php" method="post">

<label for="utilizador_id"> ID do Utilizador: </label>
<input type="number" id="utilizador_id" name="utilizador_id" placeholder='ID do Utilizador' required>

<label for="acao"> Acao: </label> 
<select name="acao" id="acao" required>
   <option value="ativar"> Ativar </option>
   <option value="desativar"> Desativar </option>
   <option value="remover"> Remover </option>
</select>

<button type="submit"> Executar </button>

</form>
</section>

<section id="showcase">

<div class="container">
<h2> Relatorios detalhados </h2>
<p> Aqui pode visualizar relatorios detalhados do Sistema </p>

<form action="relatorios_detalhados.php" method="post">

<label for="tipo_relatorio"> Tipo de Relatorio </label>
<select name="tipo_relatorio" id="tipo_relatorio" required>
    
      <option value="diario"> Diario </option>
      <option value="semanal"> Semanal </option>
      <option value="mensal"> Mensal </option>

</select>

<button type="submit"> Gerar Relatorios </button>

</form>
</div>
</section>
<section id="showcase">
   <div class="container">
 
<h2> Utilizadores Cadastrados </h2>

<table>
<tr>
    <th data-label="ID">ID</th>
    <th data-label="Nome">Nome</th>
   <th data-label="Apelido">Apelido</th>
   <th data-label="Gênero">Gênero</th>
   <th data-label="Função">Função</th>
   <th data-label="Nome de Usuário">Nome de Usuário</th>
   <th data-label="Email">Email</th>
   <th data-label="Telefone">Telefone</th>
</tr>

<?php while ($utilizador = $result->fetch_assoc()): ?>
<tr>

<td data-label="ID"><?php echo $utilizador['id']; ?></td>
<td data-label="Nome"><?php echo $utilizador['nome']; ?></td>
<td data-label="Apelido"><?php echo $utilizador['apelido']; ?></td>
<td data-label="Gênero"><?php echo $utilizador['genero']; ?></td>
<td data-label="Função"><?php echo $utilizador['categoria']; ?></td>
<td data-label="Nome do Utilizador"><?php echo $utilizador['nome_utilizador']; ?></td>
<td data-label="Email"><?php echo $utilizador['email']; ?></td>
<td data-label="Telefone"><?php echo $utilizador['telefone']; ?></td>

</tr>

<?php endwhile; ?>

</table>

   </div>

</section>

<p> <a href="inicial.php"> Voltar a Pagina Inicial </a></p> <br>

<?php include("footer.php"); ?>


</body>
</html>