<?php
include('php/conexao.php');
session_start();
include('acesso.php');
include('dashboard_patrao_funcao.php');

verificar_acesso(['patrao', 'gerente']);

function obterFuncionariosComDetalhes() {
    include('php/conexao.php'); // Caminho correto para seu arquivo de conexão

    $sql = "SELECT nome, cargo, YEAR(CURDATE()) - YEAR(data_nascimento) AS idade, email, bairro, estado, foto FROM usuarios WHERE cargo IN ('patrao', 'gerente', 'funcionario_plus', 'funcionario_balcao', 'funcionario_interacao')";
    // Adicione a condição para o gerente, se necessário
    // $sql .= " AND gerente_id = " . $_SESSION['id_funcionario']; // Se necessário
   // $sql .= " ORDER BY nome"; // Ordena por nome, se necessário

    $resultado = $mysqli->query($sql);

    $dados = [];
    if ($resultado && $resultado->num_rows > 0) {
        while ($row = $resultado->fetch_assoc()) {
            $dados[] = $row;
        }
    }
    return $dados;
}
?>

<!DOCTYPE html>
<html lang="pt">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard do Patrão</title>
 <!-- <link rel="stylesheet" href="estilo7b.css"> -->
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script src="https://unpkg.com/lucide@latest"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" integrity="sha384-k6RqeWeci5ZR/Lv4MR0sA0FfDOM8d7j3z1l2x1z5e5c5e5c5e5c5e5c5e5c5e5" crossorigin="anonymous" />
  <style>
body {
    font-family: Arial, sans-serif;
    background: linear-gradient(to right, #3f87a6, #ebf8e1, #f69d3c);
    margin: 0;
    padding: 20px;
}

.grid-container {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap: 20px;
}

.card {
    background: white;
    border-radius: 20px;
    box-shadow: 0 8px 16px rgba(0,0,0,0.15);
    padding: 20px;
    text-align: center;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.card:hover {
    transform: scale(1.05);
    box-shadow: 0 12px 24px rgba(0,0,0,0.2);
}

.card img {
    width: 100%;
    max-width: 180px;
    height: auto;
    border-radius: 50%;
    margin-bottom: 15px;
}
header {
            background: #333;
            color: white;
            padding: 20px;
            text-align: center;
            font-size: 24px;
            border-radius: 10px;
            margin-bottom: 20px;
        }
        .container {
            max-width: 1200px;
            margin: auto;

</style>
 
</head>
<body>

<header>Dashboard do Patrão</header>

<div class="container">
<?php
$funcionarios = obterFuncionariosComDetalhes();
?>

<div class="grid-container">
    <?php foreach ($funcionarios as $funcionario): ?>
        <div class="card">
            <img src="imagens/<?php echo htmlspecialchars($funcionario['foto']); ?>" alt="Foto de <?php echo htmlspecialchars($funcionario['nome']); ?>">
            <h2><?php echo htmlspecialchars($funcionario['nome']); ?></h2>
            <p><strong>Idade:</strong> <?php echo htmlspecialchars($funcionario['idade'] ?? 'Indisponível'); ?></p>
            <p><strong>Cargo:</strong> <?php echo htmlspecialchars($funcionario['cargo']); ?></p>
            <p><strong>Email:</strong> <?php echo htmlspecialchars($funcionario['email']); ?></p>
            <p><strong>Residência:</strong> <?php echo htmlspecialchars($funcionario['bairro']); ?></p>
            <p><strong>Estado:</strong> <?php echo htmlspecialchars($funcionario['estado']); ?></p>
        </div>
    <?php endforeach; ?>
</div>

</div>

</body>
</html>
