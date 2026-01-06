<?php
require_once 'database.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Escapar os dados para evitar SQL Injection
    $tipo_usuario = mysqli_real_escape_string($conn, $_POST['tipo_usuario']);
    $nome = mysqli_real_escape_string($conn, $_POST['nome']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $data_nascimento = mysqli_real_escape_string($conn, $_POST['data_nascimento']);
    $genero = mysqli_real_escape_string($conn, $_POST['genero']);
    $nome_utilizador = mysqli_real_escape_string($conn, $_POST['nome_utilizador']);
    $senha = mysqli_real_escape_string($conn, password_hash($_POST['senha'], PASSWORD_DEFAULT));
    $pais = mysqli_real_escape_string($conn, $_POST['pais']);
    $provincia = mysqli_real_escape_string($conn, $_POST['provincia']);
    $cidade = mysqli_real_escape_string($conn, $_POST['cidade']);
    $tipo_carta = isset($_POST['tipo_carta']) ? mysqli_real_escape_string($conn, $_POST['tipo_carta']) : null;

    // Criar a query SQL
    $sql = "INSERT INTO usuarios (tipo_usuario, nome, email, senha, data_nascimento, genero, nome_utilizador, pais, provincia, cidade, tipo_carta) 
            VALUES ('$tipo_usuario', '$nome', '$email', '$senha', '$data_nascimento', '$nome_utilizador', '$genero', '$pais', '$provincia', '$cidade', '$tipo_carta')";

    // Executar a query
    if (mysqli_query($conn, $sql)) {
        // Redirecionar com base no tipo de usuário
        if ($tipo_usuario === 'motorista') {
            header("Location: motorista.php");
        } elseif ($tipo_usuario === 'proprietario') {
            header("Location: proprietario2.php");
        } elseif ($tipo_usuario === 'cobrador') {
            header("Location: cobrador.php");
        } else {
            header("Location: principal.php");
        }
        exit();
    } else {
        echo "Erro ao cadastrar usuário: " . mysqli_error($conn);
    }
}

mysqli_close($conn);
?>
