<?php
include 'php/conexao.php'; // Inclui o arquivo de conexão com o banco de dados
//include 'php/listar_cardapio_dia.php'; // Inclui o arquivo de listagem do cardápio do dia


 ?>
<!DOCTYPE html>
<html>
<head>
    <title>Cardápio do Dia</title>
    <style>
        .cardapio {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
        }
        .prato {
            border: 1px solid #ccc;
            padding: 10px;
            width: 250px;
            text-align: center;
        }
        .prato img {
            width: 100%;
            height: 150px;
            object-fit: cover;
        }
    </style>
</head>
<body>
<h2>Cardápio do Dia</h2>
<div class="cardapio">
<?php
$result = $mysqli->query("SELECT * FROM cardapio_dia /*WHERE categoria='comida' OR categoria='bar'*/");
while($row = $result->fetch_assoc()) {
    echo "<div class='prato'>";
    echo "<img src='imagens/" . $row['imagem'] . "' alt='" . $row['nome'] . "'>";
    echo "<h3>" . $row['nome'] . "</h3>";
    echo "<p>" . $row['descricao'] . "</p>";
    echo "<p><strong>Preco: " . $row['preco'] . " MZN</strong></p>";
    echo "<form action='pedido.php' method='post'>
            <input type='hidden' name='id_prato' value='" . $row['id'] . "'>
            <label>Quantidade: <input type='number' name='quantidade' value='1' min='1'></label><br>
            <label>Mesa: <input type='text' name='mesa'></label><br>
            <label>Funcionario: <input type='text' name='funcionario'></label><br>
            <input type='submit' value='Fazer Pedido'>
          </form>";
    echo "</div>";
}
?>
</div>
</body>
</html>

<!-- pedido.php -->
<?php
include 'php/conexao.php'; // Inclui o arquivo de conexão com o banco de dados
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    die("Método não permitido.");
}

$id_prato = $_POST['id_prato'];
$quantidade = $_POST['quantidade'];
$mesa = $_POST['mesa'];
$funcionario = $_POST['funcionario'];

$prato = $mysqli->query("SELECT * FROM cardapio_dia/* WHERE id=$id_prato*/")->fetch_assoc();
$preco_total = $quantidade * $prato['preco'];
$mysqli->query("INSERT INTO pedidos (id_prato, quantidade, mesa, funcionario, preco_total) VALUES ($id_prato, $quantidade, '$mesa', '$funcionario', $preco_total)");

echo "<h3>Pedido Enviado!</h3>";
echo "<p>Prato: " . $prato['nome'] . "</p>";
echo "<p>Quantidade: $quantidade</p>";
echo "<p>Preco por unidade: " . $prato['preco'] . " MZN</p>";
echo "<p>Total: $preco_total MZN</p>";
echo "<p>Mesa: $mesa</p>";
echo "<p>Funcionario: $funcionario</p>";
?>

<!-- admin_usuarios.php - Cadastro de usuarios -->
<?php
include 'php/conexao.php';
session_start();
/* if (!isset($_SESSION['usuario']) || $_SESSION['nivel'] !== 'gerente') {
    die("Acesso negado.");
}
*/
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = $_POST['nome'];
    $senha = password_hash($_POST['senha'], PASSWORD_DEFAULT);
    $nivel = $_POST['nivel'];
    $mysqli->query("INSERT INTO usuarios (nome, senha, nivel) VALUES ('$nome', '$senha', '$nivel')");
    echo "Usuario cadastrado!";
}
?>
<form method="post">
    <label>Nome: <input type="text" name="nome"></label><br>
    <label>Senha: <input type="password" name="senha"></label><br>
    <label>Nível: 
        <select name="nivel">
            <option value="gerente">Gerente</option>
            <option value="balcao">Balcão</option>
            <option value="interacao">Interação</option>
        </select>
    </label><br>
    <input type="submit" value="Cadastrar">
</form>

<!-- gerente_mesas.php - Cadastro de mesas -->
<?php
include 'php/conexao.php';
session_start();
/* if (!isset($_SESSION['usuario']) || $_SESSION['nivel'] !== 'gerente') {
    die("Acesso negado.");
}
*/
// Verifica se o formulário foi enviado

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome_mesa = $_POST['nome_mesa'];
    $mysqli->query("INSERT INTO mesas (nome) VALUES ('$nome_mesa')");
    echo "Mesa registrada!";
}
?>
<form method="post">
    <label>Nome da mesa: <input type="text" name="nome_mesa"></label>
    <input type="submit" value="Registrar">
</form>
