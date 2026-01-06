<?php
require_once 'database.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Capturando os dados do formulário
    $proprietario_id = mysqli_real_escape_string($conn, $_POST['proprietario_id']);
    $matricula = mysqli_real_escape_string($conn, $_POST['matricula']);
    $modelo = mysqli_real_escape_string($conn, $_POST['modelo']);
    $ano_fabrico = mysqli_real_escape_string($conn, $_POST['ano_fabrico']);
    $cor_veiculo = mysqli_real_escape_string($conn, $_POST['cor_veiculo']);
    $cor_faixa = mysqli_real_escape_string($conn, $_POST['cor_faixa']);
    $rota_partida = mysqli_real_escape_string($conn, $_POST['rota_partida']);
    $rota_destino = mysqli_real_escape_string($conn, $_POST['rota_destino']);
    $capacidade = mysqli_real_escape_string($conn, $_POST['capacidade']);
    $tipo_veiculo = mysqli_real_escape_string($conn, $_POST['tipo_veiculo']);

    // Consulta SQL para inserir os dados
    $query = "INSERT INTO viaturas 
              (proprietario_id, matricula, modelo, ano_fabrico, cor_veiculo, cor_faixa, rota_partida, rota_destino, capacidade, tipo_veiculo) 
              VALUES ('$proprietario_id', '$matricula', '$modelo', '$ano_fabrico', '$cor_veiculo', '$cor_faixa', '$rota_partida', '$rota_destino', '$capacidade', '$tipo_veiculo')";

    if (mysqli_query($conn, $query)) {
        echo "Viatura cadastrada com sucesso!";
    } else {
        echo "Erro: " . mysqli_error($conn);
    }

    mysqli_close($conn);
    exit;
}

// Buscar motoristas e cobradores disponíveis
$sqlUsuarios = "SELECT id, nome FROM usuarios WHERE tipo_usuario = 'proprietario'";
$usuariosResult = mysqli_query($conn, $sqlUsuarios);

// Verificação de erro na consulta
if (!$usuariosResult) {
    die("Erro ao buscar proprietários: " . mysqli_error($conn));
}

// Buscar rotas disponíveis
$sqlRotas = "SELECT id, ponto_partida, ponto_destino FROM rota";
$rotaResult = mysqli_query($conn, $sqlRotas);

// Verificação de erro na consulta
if (!$rotaResult) {
    die("Erro ao buscar rotas: " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html lang="pt">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Cadastro de Viaturas</title>
<link rel="stylesheet" href="styles.css">
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>
<main>
<section>
<h1>Cadastro de Viaturas</h1>
<form id="form-cadastro-viatura" method="POST" action="cadastro_viatura2.php">

    <label for="proprietario_id">Proprietário:</label>
    <select id="proprietario_id" name="proprietario_id" required></select>

    <label for="matricula">Matrícula:</label>
    <input type="text" id="matricula" name="matricula" required>

    <label for="modelo">Modelo:</label>
    <input type="text" id="modelo" name="modelo" required>

    <label for="ano_fabrico">Ano de Fabrico:</label>
    <input type="number" id="ano_fabrico" name="ano_fabrico" required>

    <label for="cor_veiculo">Cor do Veículo:</label>
    <input type="text" id="cor_veiculo" name="cor_veiculo" required>

    <label for="cor_faixa">Cor da Faixa:</label>
    <input type="text" id="cor_faixa" name="cor_faixa">

    <label for="rota_partida">Rota de Partida:</label>
    <select id="rota_partida" name="rota_partida" required></select>

    <label for="rota_destino">Rota de Destino:</label>
    <select id="rota_destino" name="rota_destino" required></select>

    <label for="tipo_veiculo">Tipo de Viatura:</label>
    <select id="tipo_veiculo" name="tipo_veiculo">
        <option value="mini_bus">Mini-bus</option>
        <option value="coaster">Coaster</option>
        <option value="machibombo">Machibombo</option>
        <option value="carro-particular">Carro Particular</option>
        <option value="outros">Outros</option>
    </select>

    <label for="capacidade">Capacidade Máxima:</label>
    <input type="text" id="capacidade" name="capacidade" readonly>

    <button type="submit">Cadastrar</button>
</form>
</section>
</main>

<script>
$(document).ready(function() {
    // Carregar opções de proprietários
    $.ajax({
        type: 'GET',
        url: 'get_proprietarios.php',
        success: function(data) {
            const proprietarios = JSON.parse(data);
            proprietarios.forEach(function(proprietario) {
                $('#proprietario_id').append(`<option value="${proprietario.id}">${proprietario.nome}</option>`);
            });
        },
        error: function() {
            alert('Erro ao carregar proprietários.');
        }
    });

    // Carregar opções de rotas
    $.ajax({
        type: 'GET',
        url: 'get_rotas.php',
        success: function(data) {
            const rotas = JSON.parse(data);
            rotas.forEach(function(rota) {
                $('#rota_partida, #rota_destino').append(`<option value="${rota.id}">${rota.nome}${rota.ponto_partida}${rota.ponto_destino}</option>`);
            });
        },
        error: function() {
            alert('Erro ao carregar rotas.');
        }
    });

    // Atualizar capacidade máxima com base no tipo de viatura
    $('#tipo_veiculo').on('change', function() {
        const tipo = $(this).val();
        let capacidade;

        switch (tipo) {
            case 'mini_bus':
                capacidade = 22;
                break;
            case 'coaster':
                capacidade = 38;
                break;
            case 'machibombo':
                capacidade = 72;
                break;
            case 'carro-particular':
                capacidade = '6-12';
                break;
            case 'outros':
                capacidade = '+72';
                break;
            default:
                capacidade = '';
        }

        $('#capacidade').val(capacidade);
    });

    // Submeter formulário
    $('#form-cadastro-viatura').on('submit', function(event) {
        event.preventDefault();
        const formData = $(this).serialize();

        $.ajax({
            type: 'POST',
            url: 'cadastro_viatura2.php',
            data: formData,
            success: function(response) {
                alert(response);
            },
            error: function() {
                alert('Erro ao cadastrar viatura.');
            }
        });
    });
});
</script>
</body>
</html>
