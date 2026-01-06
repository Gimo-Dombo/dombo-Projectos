<!DOCTYPE html>
<html lang="pt">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Cadastro de Motorista</title>
<link rel="stylesheet" href="styles.css">
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>
<header>
    <h1>Cadastro de Motorista</h1>
</header>
<main>
<section id="cadastro-motorista">
    <h2>Cadastro de Motorista</h2>
    <form id="form-cadastro-motorista" enctype="multipart/form-data">
        <label for="nome">Nome Completo:</label>
        <input type="text" id="nome" name="nome" required>

        <label for="nome_usuario">Nome de Usuário:</label>
        <input type="text" id="nome_usuario" name="nome_usuario" required>

        <label for="data_nascimento">Data de Nascimento:</label>
        <input type="date" id="data_nascimento" name="data_nascimento" required>
        <p>Idade: <span id="idade">-</span> anos</p>

        <label for="categoria_carta">Tipo de Carta:</label>
        <select id="categoria_carta" name="categoria_carta" required>
            <option value="profissional">Profissional</option>
            <option value="público">Público</option>
            <option value="ligeiro-pesado">Ligeiro-Pesado</option>
            <option value="ligeiro">Ligeiro</option>
            <option value="cargas-perigosas">Cargas Perigosas</option>
        </select>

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
        <select id="viatura_id" name="viatura_id"></select>

        <button type="submit">Cadastrar</button>
    </form>
</section>
</main>
<script>
    $(document).ready(function() {
        // Atualizar idade automaticamente
        $('#data_nascimento').on('change', function() {
            const nascimento = new Date($(this).val());
            const hoje = new Date();
            const idade = hoje.getFullYear() - nascimento.getFullYear();
            $('#idade').text(idade);
        });

        // Calcular anos de experiência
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

        // Submeter o formulário
        $('#form-cadastro-motorista').on('submit', function(event) {
            event.preventDefault();
            const formData = new FormData(this);

            $.ajax({
                type: 'POST',
                url: 'cadastro_motorista2.php',
                data: formData,
                processData: false,
                contentType: false,
                success: function(response) {
                    alert(response);
                },
                error: function() {
                    alert('Erro ao cadastrar motorista.');
                }
            });
        });
    });
</script>
</body>
</html>
