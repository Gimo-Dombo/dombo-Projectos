<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>

    <style>

@charset'utf-8';
body{
    font-family: Arial, Helvetica, sans-serif;
    margin: 0;
    padding: 0;
    background-color: #f4f4f4;
}
.navbar{
    background-color: #333;
    color: #fff;
    padding: 10px 0;
}
.navbar {
    background-color: #333;
    color: #fff;
    padding: 10px 0;
}
.navbar .container{
    display: flex;
    justify-content: space-between;
    align-items: center;
}
.navbar .logo {
    font-size: 24px;
    font-weight: bold;
    color: #fff;
    text-decoration: none;
}
.navbar nav ul {
    list-style: none;
    margin: 0;
    padding: 0;
    display: flex;
}
.navbar nav ul li {
margin-left: 20px;
}
.navbar nav ul li a {
color: #fff;
text-decoration: none;
padding: 10px 15px;
display: block;
}
.navbar nav ul li a:hover {
    background-color: #575757;
    border-radius: 5px;
}
.container{
    width: 80%;
    margin: auto;
    overflow: hidden;
}
h1 {
    text-align: center;
    margin-top: 20px;
}
.dashboard {
display: flex;
flex-wrap: wrap;
justify-content: space-around;
margin-top: 20px;
}
.card {
    background-color: #fff;
    border: 1px solid #ddd;
    border-radius: 5px;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    width: 30%;
    margin: 10px;
    padding: 20px;
    text-align: center;
}
.card h2 {
    margin-top: 0;
}
.card p {
    color: #666;
}
.card .btn {
    display: inline-block;
    margin-top: 10px;
    padding: 10px 20px;
    background-color: #333;
    color: #fff;
    text-decoration: none;
    border-radius: 5px;
}
.card .btn:hover {
    background-color: #575757;

}
.footer {
    background-color: #333;
    color: #fff;
    text-align: center;
    padding: 10px 0;
    position: fixed;
    bottom: 0;
    width: 100%;
}

    </style>
</head>
<body>
    
<header class="navbar">

<div class="container">

<a href="#" class="logo" > XhalungaInc </a>

<nav>

<ul>
    <li> <a href="inicial.php"> Dashboard </a></li>
    <li><a href="produtos.php"> Produtos </a></li>
    <li><a href="faturas.php"> Faturas </a></li>
    <li><a href="rportes.php"> Relatorios </a></li>
    <li><a href="clientes.php"> Clientes </a></li>
    <li> <a href="notificacao.php"> Notificacoes </a></li>
</ul>

</nav>

</div>
</header>

<main class="container">
    <h1> Bem-vindo ao Sistma de Gestao de Estoque </h1>

    <section class="dashboard">
        <div class="card">

        <h2> Produtos </h2>
        <p> Gerencie seus produtos em estoque. </p>
        <a href="produtos.php" class="btn"> Ver Produtos </a>

        </div>
        <div class="card">
            <h2> Faturas </h2>
            <p> Emite e gerencie as suas faturas. </p>
            <a href="faturas.php" class="btn"> Ver Faturas </a>
        </div>

        <div class="card">
            <h2> Relatorios </h2>
            <p> Gere relatorios de vendas. </p>
            <a href="reportes.php" class="btn"> Ver Relatorios </a>
        </div>

        <div class="card">
            <h2> Clientes </h2>
            <p> Gerencie informacoes dos clientes. </p>
            <a href="clientes.php" class="btn"> Ver Clientes </a>
        </div>

        <div class="card">
<h2> Notificacoes </h2>
<p> Veja suas notificacoes internas. </p>
<a href="notificacao.php" class="btn"> Ver Notificacoes </a>

        </div>
    </section>

</main>

<footer class="footer">
<div class="container">
<p> &copy; 2024 XhalungaIc. Todos os direitos reservados. </p>
</div>

</footer>

</body>
</html>