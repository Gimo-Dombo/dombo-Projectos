<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: login.php');
    exit();
}

include("bd.php");

$sql = "SELECT id, unome_utilizador FROM utilizadores WHERE categoria != 'administrador'";
$result = $conexao->query($sql);
?>

<!DOCTYPE html>
<html lang="pt">
<head>
<meta charset="UTF-8">
<title>Admin Dashboard</title>

<link rel="stylesheet" href="styles.css">
</head>

<body>
<header>

<h1>Admin Dashboard</h1>

</header>
<div class="container">

<a href="logout.php">Logout</a>

<h2>Usuários</h2>

<ul id="user-list">

<?php while ($utilizador = $result->fetch_assoc()): ?>
<li>
<p><?php echo $utilizador['nome_utilizador']; ?></p>
<form method="POST" action="delete_user.php">
<input type="hidden" name="user_id" value="<?php echo $user['id']; ?>">
<button type="submit">Excluir</button>
</form>
</li>
<?php endwhile; ?>
</ul>
<a href="dashboard.php">Voltar ao Dashboard</a>
</div>
<footer>
<p>© 2024 Task Manager</p>
</footer>
</body>
</html>
