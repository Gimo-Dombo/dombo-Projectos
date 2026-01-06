<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>

    <style>

@charset 'UTF-8';

body{
    font-family: Arial, Helvetica, sans-serif;
    background-color: #f4f4f4;
    margin: 0;
    padding: 0;

}
header{
    background-color: #333;
    color: #fff;
    padding: 10px 0;
    text-align: center;
}
.container{
    width: 80%;
    margin: auto;
    overflow: hidden;
}
form{
    background: #fff;
    padding: 20px;
    margin: 20px 0;
    box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
}
form input[type="text"],
form input[type="password"],
form input[type="number"],
form select {
    width: 100%;
    padding: 10px;
    margin: 10px 0;
    border: 1px solid#ccc;
    border-radius: 5px;
}
form button {
    background: #333;
    color: #fff;
    padding: 10px;
    border: none;
    border-radius: 5px;
    cursor: pointer;
}
form button:hover{
    background: #555;
}
.alert{
    color: red;
    font-weight: bold;
}

@media (max-width: 600px) {
    .container {
        width: 100%;
        padding: 0 10px;
    }
    form input[type="text"],
form input[type="password"],
form input[type="number"],
form select {
    width: 100%;
}
}

nav ul{
    list-style: none;
    padding: 0;
}
nav ul li {
    display: inline;
    margin-right: 10px;
}
nav ul li a {
    color: #fff;
    text-decoration: none;
    padding: 5px 10px;
    background-color: #333;
    border-radius: 5px;
}
nav ul li a:hover {
    background-color: #555;
}

table{
    width: 100%;
    border-collapse: collapse;
    margin: 20px 0;
}
table, th, td {
    border: 1px solid #ddd;
}
th, td {
    padding: 10px;
    text-align: left;
}
th {
    background-color: #f4f4f4;
}
tr:nth-child(even) {
    background-color: #f9f9f9;
}

.sucess {
    color: green;
    font-weight: bold;
}
.error {
    color: red;
    font-weight: bold;
}


    </style>
</head>
<body>
  
<form action="" method="post">

<input type="text" name="nome" placeholder="Seu Nome" required>
<input type="password" name="senha" placeholder="Sua senha" required>
<select name="categoria" id="">
    <option values="funcionario"> Funcionario </option>
    <option value="gerente"> Gerente </option>
</select>
<button type="submit"> Registrar </button>

</form>


<?php

include ('config.php')




;

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nome = $_POST['nome'];
    $senha = password_hash($_POST['senha'], PASSWORD_BCRYPT);
    $categoria = $_POST['categoria'];

    $sql = "INSERT INTO utilizadores (nome, senha, categoria) VALUES ('$nome', '$senha', '$categoria')";
    if(mysqli_query($conn, $sql)) {
        echo "Utilizador registrado com sucesso!";
    } else {
        echo "Erro: " . $sql . "<br>" . mysqli_error($conn);
    }
}


?>




</body>
</html>