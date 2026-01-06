<?php
session_start();
if (!isset($_SESSION['utilizador_id']) || $_SESSION['categoria'] !== 'administrador') {
    header('Location: login.php');
    exit();
} 

include("bancoDadosConect.php");


$sql = "SELECT * FROM utilizadores";
$result = $conexao->query($sql);

?>

<!DOCTYPE html>
<html lang="pt">
<head>
<meta charset="UTF-8">
<title>  Dashboard do Administrador </title>

<?php
$incluirEstilos = true;

if($incluirEstilos) {
 echo "<link rel='stylesheet' type='text/css' href='styles1.css'>";
}

?>
</head>
<body>
    <header> 

<h1> Bem-vindo, <?php echo $categoria; ?> </h1>
<nav>
    <ul>
        <li> <a href="adicinar2_tarefa.php"> Adicionar Tarefa </a></li>
        
        <li> <a href="registo.php"> Registo de Utilizadores </a></li>

        <li> <a href="outrosIndex.php"> Excluir Utilizadores</a></li>
        

<li> <a href="logout.php"> Logout </a> </li>

</ul>
</nav>
</header>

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




<div class="voltar">
<a  href="dashboard3.php"> Voltar a Pagina Inicial </a>
</div>
<footer>
    <p> &copy; 2024   Gerenciamento de tarefas </p>
    <p class="nomeC">JIMO ENOQUE DOMBO</p>
    <a href="somativa2_avaliacao.php"> Somativa 2 </a>
</footer>

</body>
</html>
