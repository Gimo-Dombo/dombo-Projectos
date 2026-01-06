<!DOCTYPE html>
<html>
<head>
    <title>Nome em Maiúsculas</title>
</head>
<body>
    <h2>Exibir Nome em Maiúsculas</h2>
    
    <form method="post">
        <input type="text" name="nome" placeholder="Digite seu nome" required>
        <button type="submit">Exibir</button>
    </form>

</body>
</html>


<?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $nome = strtoupper($_POST["nome"]);
        echo "<h3>Nome em Maiúsculas: $nome</h3>";
    }
    ?>


