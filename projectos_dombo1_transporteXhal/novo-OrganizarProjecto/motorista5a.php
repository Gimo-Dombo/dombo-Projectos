<?php
session_start();
require_once 'database.php';

// Verificar se o usuário está autenticado
if (!isset($_SESSION['usuario_id'])) {
    die("Você precisa estar logado para acessar esta página.");
}

// Obter o ID do usuário autenticado
$usuario_id = $_SESSION['usuario_id'];

// Buscar as informações do usuário autenticado
$sqlUsuario = "SELECT id, nome, nome_utilizador, data_nascimento, tipo_carta FROM usuarios WHERE id = $usuario_id AND tipo_usuario = 'motorista' LIMIT 1";
$resultUsuario = mysqli_query($conn, $sqlUsuario);

if (!$resultUsuario || mysqli_num_rows($resultUsuario) === 0) {
    die("Usuário não encontrado ou não é do tipo 'motorista'.");
}

$usuario = mysqli_fetch_assoc($resultUsuario);

// Buscar as viaturas disponíveis
$sqlViaturas = "SELECT id, modelo, matricula, tipo_veiculo FROM viaturas WHERE disponiveis = 1";
$resultViaturas = mysqli_query($conn, $sqlViaturas);
?>
<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Finalizar Cadastro de Motorista</title>
    <link rel="stylesheet" href="estilo19911a.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>
    <header class="top-bar">
        <h1>Finalizar Cadastro de Motorista</h1>
        <div class="user-info">
            <img src="imagens/default.png" alt="Foto do Usuário" class="profile-img-small">
            <span>Bem-vindo, <?php echo htmlspecialchars($usuario['nome']); ?></span>
        </div>
    </header>
    <main class="main-container">
        <section id="cadastro-motorista" class="form-container">
            <h2>Informações do Motorista</h2>
            <form id="form-cadastro-motorista" enctype="multipart/form-data" method="POST" action="salvar_motorista.php">
                <!-- Dados preenchidos automaticamente -->
                <label for="nome">Nome Completo:</label>
                <input type="text" id="nome" name="nome" value="<?php echo htmlspecialchars($usuario['nome']); ?>" readonly>

                <label for="nome_utilizador">Nome de Usuário:</label>
                <input type="text" id="nome_utilizador" name="nome_utilizador" value="<?php echo htmlspecialchars($usuario['nome_utilizador']); ?>" readonly>

                <label for="data_nascimento">Data de Nascimento:</label>
                <input type="date" id="data_nascimento" name="data_nascimento" value="<?php echo htmlspecialchars($usuario['data_nascimento']); ?>" readonly>

                <p>Idade: 
                    <?php 
                        $dataNascimento = new DateTime($usuario['data_nascimento']);
                        $hoje = new DateTime();
                        $idade = $hoje->diff($dataNascimento)->y;
                        echo $idade . ' anos';
                    ?>
                </p>

                <label for="tipo_carta">Tipo de Carta:</label>
                <input type="text" id="tipo_carta" name="tipo_carta" value="<?php echo htmlspecialchars($usuario['tipo_carta']); ?>" readonly>

                <!-- Campos adicionais para cadastro -->
                <label for="data_aquisicao_carta">Data de Aquisição da Carta:</label>
                <input type="date" id="data_aquisicao_carta" name="data_aquisicao_carta" required>

                <label for="local_aquisicao_carta">Local de Aquisição da Carta:</label>
                <input type="text" id="local_aquisicao_carta" name="local_aquisicao_carta" required>

                <label for="ano_inicio_transporte">Ano de Início no Transporte Público:</label>
                <input type="number" id="ano_inicio_transporte" name="ano_inicio_transporte" required>
                <p>Anos de Experiência: <span id="anos_experiencia">-</span> anos</p>

                <label for="bairro">Bairro:</label>
                <input type="text" id="bairro" name="bairro" required>

                <label for="foto_perfil">Foto de Perfil:</label>
                <input type="file" id="foto_perfil" name="foto_perfil" accept="image/*" required>

                <label for="terminal_partida">Terminal de Partida:</label>
                <input type="text" id="terminal_partida" name="terminal_partida" required>

                <label for="terminal_destino">Terminal de Destino:</label>
                <input type="text" id="terminal_destino" name="terminal_destino" required>

                <label for="viatura_id">Viatura:</label>
                <select id="viatura_id" name="viatura_id" required>
                    <?php while ($viatura = mysqli_fetch_assoc($resultViaturas)): ?>
                        <option value="<?php echo $viatura['id']; ?>">
                            <?php echo $viatura['matricula'] . ' - ' . $viatura['modelo']; ?>
                        </option>
                    <?php endwhile; ?>
                </select>

                <button type="submit" class="btn-submit">Finalizar Cadastro</button>
            </form>
        </section>
    </main>
    <script>
        $(document).ready(function() {
            $('#ano_inicio_transporte').on('input', function() {
                const anoAtual = new Date().getFullYear();
                const anos = anoAtual - $(this).val();
                $('#anos_experiencia').text(anos);
            });
        });
    </script>
</body>
</html>
