
<?php
require_once 'database.php';

// Buscar veículos disponíveis
$sqlVeiculos = "SELECT id, tipo_veiculo, modelo, matricula FROM viaturas";
$veiculosResult = mysqli_query($conn, $sqlVeiculos);


// Verificar se há um usuário disponível
$sqlUsuarios = "SELECT id, nome, nome_utilizador, data_nascimento, tipo_carta FROM usuarios WHERE tipo_usuario = 'motorista' LIMIT 3";
$usuarioResult = mysqli_query($conn, $sqlUsuarios);

if ($usuarioResult && mysqli_num_rows($usuarioResult) > 0) {
    $usuario = mysqli_fetch_assoc($usuarioResult);
} else {
    die("Nenhum usuário disponível para cadastro como motorista.");
}

mysqli_close($conn);
?>

<!DOCTYPE html>
<html lang="pt">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Cadastro de Motorista</title>
<link rel="stylesheet" href="estilo19911a.css">
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>
<header>
    <h1>Finalizar Cadastro de Motorista</h1>
</header>
<main>
<section id="cadastro-motorista">
    <h2>Informações do Motorista</h2>
    <form id="form-cadastro-motorista" enctype="multipart/form-data" method="POST" action="cadastro_motorista2.php">
        <!-- Dados preenchidos automaticamente -->
        <label for="nome">Nome Completo:</label>
        <input type="text" id="nome" name="nome" value="<?php echo htmlspecialchars($usuario['nome']); ?>" readonly>

        <label for="nome_usuario">Nome de Usuário:</label>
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

        <!-- Campos adicionais para o cadastro -->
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

       <!-- <label for="viatura_id">Viatura:</label>
        <select id="viatura_id" name="viatura_id"></select>  -->

        <div class="form-group">
                <label for="viatura_id">Veículo</label>
                <select name="viatura_id" class="form-control" required>
                    <option value="">Selecione...</option>
                    <?php while ($row = mysqli_fetch_assoc($veiculosResult)): ?>
                        <option value="<?= $row['id']; ?>"><?= $row['matricula']; ?> - <?= $row['tipo_veiculo']; ?></option>
                    <?php endwhile; ?>
                </select>

        <button type="submit">Finalizar Cadastro</button>
    </form>
</section>
</main>
<script>
    $(document).ready(function() {
        // Calcular anos de experiência automaticamente
        $('#ano_inicio_transporte').on('input', function() {
            const anoAtual = new Date().getFullYear();
            const anos = anoAtual - $(this).val();
            $('#anos_experiencia').text(anos);
        });

        // Carregar opções de viaturas dinamicamente
        $.ajax({
            type: 'GET',
            url: 'get_viaturas.php',
            success: function(data) {
                const viaturas = JSON.parse(data);
                viaturas.forEach(function(viatura) {
                    $('#viatura_id').append('<option value="' + viatura.id + '">' + viatura.matricula + '</option>');
                });
            },
            error: function() {
                alert('Erro ao carregar viaturas.');
            }
        });
    });
</script>
</body>
</html>
