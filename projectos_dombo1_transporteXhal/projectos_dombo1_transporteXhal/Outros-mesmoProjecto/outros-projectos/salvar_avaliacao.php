<?php
include 'db.php'; // Inclua seu arquivo de conexão com o banco de dados

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nota = $_POST['nota'];
    $comentario = $_POST['comentario'];

    // Sanitização dos dados
    $nota = mysqli_real_escape_string($mysqli, $nota);
    $comentario = mysqli_real_escape_string($mysqli, $comentario);

    // Inserir os dados no banco de dados
    $sql = "INSERT INTO avaliacoes (nota, comentario) VALUES ('$nota', '$comentario')";

    if (mysqli_query($mysqli, $sql)) {
        echo "Avaliação salva com sucesso!";
    } else {
        echo "Erro: " . $sql . "<br>" . mysqli_error($mysqli);
    }

    // Fechar a conexão
    mysqli_close($mysqli);
}
?>
