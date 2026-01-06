<?php
// Iniciar sessão
session_start();

// Conexão com o banco de dados
require_once 'database.php';


// Verificar se o email foi enviado da página anterior
/*   if (!isset($_SESSION['nome_utilizador'])) {
    echo "Erro: Email do usuário não encontrado. Volte à página anterior.";
    exit;
}     */
 

// Verificar se o email foi enviado da página anterior
if (!isset($_SESSION['nome_utilizador'])) {
    echo "Erro: Nome de utilizador não encontrado. <a href='cadastro_utilizadores.html'>Volte à página anterior</a>";
    exit;
}

// Se o nome de utilizador existir, continuar o processamento
$nome_utilizador = $_SESSION['nome_utilizador'];
echo "Bem-vindo, " . htmlspecialchars($nome_utilizador) . "!";
?>


// Recuperar email do usuário
$email = $_SESSION['nome_utilizador'];


// Consultar os dados do usuário no banco de dados
$sql = "SELECT nome, genero, provincia, cidade, nome_utilizador, email FROM usuarios WHERE email = '$email'";
$result = mysqli_query($conn, $sql);

// Verificar se o usuário foi encontrado
if (mysqli_num_rows($result) > 0) {
    $dados_usuario = mysqli_fetch_assoc($result);
} else {
    echo "Erro: Usuário não encontrado no banco de dados.";
    exit;
}

// Consultar o número de viaturas cadastradas para este proprietário
$sql_viaturas = "SELECT COUNT(*) AS total_viaturas FROM viaturas WHERE proprietario_email = '$email'";
$result_viaturas = mysqli_query($conn, $sql_viaturas);
$total_viaturas = mysqli_fetch_assoc($result_viaturas)['total_viaturas'] ?? 0;

mysqli_close($conn);
?>

<!DOCTYPE html>
<html lang="pt">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Finalizar Cadastro do Proprietário</title>
<link rel="stylesheet" href="styles.css">
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>
<header>
    <h1>Finalizar Cadastro do Proprietário</h1>
</header>
<main>
<section id="cadastro-proprietario">
    <h2>Informações do Proprietário</h2>
    <form id="form-cadastro-proprietario" method="POST" action="cadastro_proprietario2.php">
        <!-- Exibir dados do usuário -->
        <label for="nome_completo">Nome Completo:</label>
        <input type="text" id="nome_completo" name="nome_completo" value="<?php echo htmlspecialchars($dados_usuario['nome_completo']); ?>" readonly>

        <label for="idade">Idade:</label>
        <input type="text" id="idade" name="idade" value="<?php echo htmlspecialchars($dados_usuario['idade']); ?>" readonly>

        <label for="genero">Gênero:</label>
        <input type="text" id="genero" name="genero" value="<?php echo htmlspecialchars($dados_usuario['genero']); ?>" readonly>

        <label for="provincia">Província:</label>
        <input type="text" id="provincia" name="provincia" value="<?php echo htmlspecialchars($dados_usuario['provincia']); ?>" readonly>

        <label for="cidade">Cidade:</label>
        <input type="text" id="cidade" name="cidade" value="<?php echo htmlspecialchars($dados_usuario['cidade']); ?>" readonly>

        <label for="nome_usuario">Nome de Usuário:</label>
        <input type="text" id="nome_usuario" name="nome_usuario" value="<?php echo htmlspecialchars($dados_usuario['nome_usuario']); ?>" readonly>

        <label for="email">Email:</label>
        <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($dados_usuario['email']); ?>" readonly>

        <h3>Cadastro de Viatura</h3>
        <p>Viaturas já cadastradas: <?php echo $total_viaturas; ?></p>

        <!-- Campos para cadastrar nova viatura -->
        <label for="modelo">Modelo:</label>
        <input type="text" id="modelo" name="modelo" required>

        <label for="matricula">Matrícula:</label>
        <input type="text" id="matricula" name="matricula" required>

        <label for="cor">Cor:</label>
        <input type="text" id="cor" name="cor" required>

        <label for="ano_fabrico">Ano de Fabrico:</label>
        <input type="number" id="ano_fabrico" name="ano_fabrico" required>

        <label for="tipo_veiculo">Tipo de Veículo:</label>
        <select id="tipo_veiculo" name="tipo_veiculo" required>
            <option value="Coaster">Coaster</option>
            <option value="Mini-bus">Mini-bus</option>
            <option value="Machibombo">Machibombo</option>
            <option value="Txopela">Txopela</option>
            <option value="Ligeiro-6">Ligeiro-6</option>
            <option value="Ligeiro-12">Ligeiro-12</option>
            <option value="Outros">Outros</option>
        </select>

        <label for="cor_faixa">Cor da Faixa:</label>
        <input type="text" id="cor_faixa" name="cor_faixa" required>

        <label for="rota_partida">Rota de Partida:</label>
        <select id="rota_partida" name="rota_partida" required>
            <option value="Zimpeto">Zimpeto</option>
            <option value="Museu">Museu</option>
            <option value="Baixa">Baixa</option>
        </select>

        <label for="rota_destino">Rota de Destino:</label>
        <select id="rota_destino" name="rota_destino" required>
            <option value="P. Combatentes">P. Combatentes</option>
            <option value="Albasine">Albasine</option>
            <option value="Marracuene">Marracuene</option>
        </select>

        <label for="pontos_atuacao">Pontos de Atuação:</label>
        <select id="pontos_atuacao" name="pontos_atuacao" required>
            <option value="Maputo Cidade">Maputo Cidade</option>
            <option value="Maputo Província">Maputo Província</option>
            <option value="Inhambane">Inhambane</option>
            <option value="Outra Cidade">Outra Cidade</option>
        </select>

        <button type="submit">Cadastrar Viatura</button>
    </form>
</section>
</main>
</body>
</html>
