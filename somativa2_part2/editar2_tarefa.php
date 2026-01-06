<?php
session_start();
 if (!isset($_SESSION['utilizador_id'])) {
    header('Location: login.php');
    exit();
}
    

include("bd.php");

if(isset($_GET['id'])) {
    $tarefa_id = $_GET['id'];




$tarefa_id = $_GET['id'];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $titulo = $_POST['titulo'];
    $descricao = $_POST['descricao'];
    $completado = $_POST['completado'];

    $sql = "UPDATE  lista_tarefa  SET titulo='$titulo', descricao='$descricao', completado = '$completado'  WHERE id='$tarefa_id'";
    if ($conexao->query($sql) === TRUE) {
        header('Location: index.php');
    } else {
        $error = "Erro ao editar a tarefa: " . $conexao->error;
    }
} else {
    $sql = "SELECT * FROM lista_tarefa WHERE id='$tarefa_id'";
    $result = $conexao->query($sql);
    $tarefa = $result->fetch_assoc();
}
} else {
    $error = "ID da tarefa nao encotrado";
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

<header> 
    <h1> Editar Tarefa </h1>
</header>

<div class="container">

<?php if (isset($tarefa)): ?> 
    
    <form action="editar2_tarefa.php?id=<?php echo $tarefa_id; ?>" method="post">

    <input type="text" name="titulo" value="<?php echo $tarefa['titulo']; ?>" required>
    <textarea name="descricao" id="descricao" required> <?php echo $tarefa['descricao']; ?> </textarea>
    <select name="completado" id="completado">
        <option value="1"> Concluida </option>
        <option value="0"> Pendente </option>
    </select>

    <button type="submit"> Salvar </button>

    </form>

    <?php else: ?> 
        <p style="color: red;">  <?php echo $error; ?> </p>
        <?php endif; ?>

        <div class="voltar">
        <a href="index.php"> Voltar a Pagina Inicial </a>
</div>

</div>

<footer>
    <p> &copy; 2024   Gerenciamento de tarefas </p>
    <p class="nomeC">JIMO ENOQUE DOMBO</p>
    <a href="somativa2.php"> Somativa 2 </a>
</footer>


</body>
</html>