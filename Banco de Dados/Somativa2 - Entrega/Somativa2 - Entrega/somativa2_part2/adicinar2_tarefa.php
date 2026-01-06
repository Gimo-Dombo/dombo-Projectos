<?php
session_start();
if (!isset($_SESSION['utilizador_id'])) {
    header('Location: login.php');
    exit();
}

include("bd.php");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $titulo = $_POST['titulo'];
    $descricao = $_POST['descricao'];
    $utilizador_id = $_SESSION['utilizador_id'];
    $completado = $_POST['completado'];

    $sql = "INSERT INTO  lista_tarefa  (utilizador_id, titulo, descricao,  completado) VALUES ('$utilizador_id','$titulo', '$descricao', '$completado')";
    if ($conexao->query($sql) === TRUE) {

        header('Location: index.php');
    } else {
        $error = "Erro ao adicionar a tarefa: " . $conexao->error;
    }
}
?>

<!DOCTYPE html>
<html lang="pt">
<head>
<meta charset="UTF-8">
<title>Adicionar Tarefa</title>

<?php
$incluirEstilos = true;

if($incluirEstilos) {
 echo "<link rel='stylesheet' type='text/css' href='styles1.css'>";
}

?>

</head>
<body>
<header>

<h1>Adicionar Tarefa</h1>

</header>
<div class="container">

<form method="POST" action="adicinar2_tarefa.php">

<input type="text" name="titulo" placeholder="Título da Tarefa" required>
<textarea name="descricao" placeholder="Descrição da Tarefa" required></textarea>
<select name="completado" id="completado">
    <option value="1"> Concluida </option>
    <option value="0"> Pendente </option>
</select>

<button type="submit">Adicionar</button>
</form>

<?php if (isset($error)): ?>

<p style="color: red;"><?php echo $error; ?></p>
<?php endif; ?>

<a href="index.php">Voltar a Pagina Inicial</a>
</div>

<footer>
    <p> &copy; 2024   Gerenciamento de tarefas </p>
    <p class="nomeC">JIMO ENOQUE DOMBO</p>
    < <a href="somativa2.php"> Somativa 2 </a>
</footer>

</body>
</html>
