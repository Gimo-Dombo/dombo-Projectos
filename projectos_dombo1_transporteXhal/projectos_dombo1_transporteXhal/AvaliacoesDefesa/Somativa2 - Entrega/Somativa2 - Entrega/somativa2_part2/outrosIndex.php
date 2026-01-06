<?php
session_start();
if (!isset($_SESSION['utilizador_id']) || $_SESSION['categoria'] !== 'administrador') {
    header('Location: login.php');
    exit();
}
include("bd.php");

$sql = "SELECT id, nome_utilizador  FROM utilizadores WHERE categoria != 'administrador'";
$result = $conexao->query($sql);
?>

<!DOCTYPE html>
<html lang="pt">
<head>
<meta charset="UTF-8">
<title>Admin Dashboard</title>

<?php
$incluirEstilos = true;
if($incluirEstilos) {
 echo "<link rel='stylesheet' type='text/css' href='styles3.css'>";
}
?>

</head>
<body>
<header>
              <h1>Admin Dashboard</h1>
</header>

<div class="container">

<a href="logout.php">Logout</a>

<h2>Utilizadores </h2>

<ul id="user-list">

          <?php while ($utilizador = $result->fetch_assoc()): ?>
<li>
<p><?php echo $utilizador['nome_utilizador']; ?></p>

<form method="POST" action="delete_utilizadores.php">
<input type="hidden" name="utilizador_id" value="<?php echo $utilizador['id']; ?>">
<button type="submit">Excluir</button>
</form>
</li>
             <?php endwhile; ?>
</ul>

<div class="voltar">
<a href="dashboard3.php">Voltar a Pagina Inicial</a>
</div>
</div>

<footer>
    <p> &copy; 2024  Gerenciamento de tarefas </p>
    <p class="nomeC">JIMO ENOQUE DOMBO</p>
    <a href="somativa2.php"> Somativa 2 </a>
</footer>

</body>
</html>
