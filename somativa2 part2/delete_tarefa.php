<?php
// session_start();
/*
if(!isset($_SESSION['utilizador_id'])){
header('Location: login.php');
exit();
}
*/


$incluirScript = true;

   if($incluirScript) {
    echo "<script src='dashboard3.js'> </script";
   }

include("bd.php");

$tarefa_id = $_GET['id'];

$sql = "DELETE FROM lista_tarefa WHERE id = '$tarefa_id'";
if($conexao->query($sql) === TRUE) {
   //  header('Location: index.php');
   

} else {
    echo 'Erro ao excluir a tarefa: '. $conexao->error;
}

// 

?>

<?php



?>
