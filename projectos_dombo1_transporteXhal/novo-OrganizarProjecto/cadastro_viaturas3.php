<?php
require_once 'database.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Capturando os dados do formulário
    $proprietario_id = $conn->real_escape_string($_POST['proprietario_id']);
    $matricula = $conn->real_escape_string($_POST['matricula']);
    $modelo = $conn->real_escape_string($_POST['modelo']);
    $ano_fabrico = $conn->real_escape_string($_POST['ano_fabrico']);
    $cor_veiculo = $conn->real_escape_string($_POST['cor_veiculo']);
    $cor_faixa = $conn->real_escape_string($_POST['cor_faixa']);
    $rota_partida = $conn->real_escape_string($_POST['rota_partida']);
    $rota_destino = $conn->real_escape_string($_POST['rota_destino']);
    $capacidade = $conn->real_escape_string($_POST['capacidade']);

    // Consulta SQL para inserir os dados
    $query = "INSERT INTO viaturas 
              (proprietario_id, matricula, modelo, ano_fabrico, cor_veiculo, cor_faixa, rota_partida, rota_destino, capacidade) 
              VALUES ('$proprietario_id', '$matricula', '$modelo', '$ano_fabrico', '$cor_veiculo', '$cor_faixa', '$rota_partida', '$rota_destino', '$capacidade')";

    if (mysqli_query($conn, $query)) {
        echo "Viatura cadastrada com sucesso!";
    } else {
        echo "Erro: " . mysqli_error($conn);
    }

    $conn->close();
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
<form id="form-cadastro-viatura" method="POST" action="cadastro_viaturas.php">

    <div class="form-group">
        <label for="proprietario_id"> Proprietarios:</label>
        <select name="proprietario_id" class="form-control" required>
            <option value="">Selecione...</option>
            <?php while ($row = mysqli_fetch_assoc($usuariosResult)): ?>
                <option value="<?= $row['id']; ?>"><?= $row['nome']; ?></option>
            <?php endwhile; ?>
        </select>
    </div>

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

    <div class="form-group">
        <label for="rota_partida">Rota de Partida:</label>
        <select name="rota_partida" class="form-control" required>
            <option value="">Selecione...</option>
            <?php while ($row = mysqli_fetch_assoc($rotaResult)): ?>
                <option value="<?= $row['id']; ?>"><?= $row['ponto_partida']; ?></option>
            <?php endwhile; ?>
        </select>
    </div>

    <div class="form-group">
        <label for="rota_destino">Rota de Destino:</label>
        <select name="rota_destino" class="form-control" required>
            <option value="">Selecione...</option>
            <?php while ($row = mysqli_fetch_assoc($rotaResult)): ?>
                <option value="<?= $row['id']; ?>"><?= $row['ponto_destino']; ?></option>
            <?php endwhile; ?>
        </select>
    </div>

    <label for="capacidade">Capacidade Máxima:</label>
    <select id="capacidade" name="capacidade" required>
        <option value="22">Mini-bus (22)</option>
        <option value="38">Coaster (38)</option>
        <option value="72">Machibombo (72)</option>
        <option value="12">Carro Particular (6-12)</option>
        <option value="100">Outros (+72)</option>
    </select>

    <button type="submit">Cadastrar</button>
</form>
</section>
</main>

<script>
$(document).ready(function() {
    // Alterar a capacidade de acordo com o tipo de viatura
    $('#capacidade').on('change', function() {
        var tipoViatura = $(this).val();

        var capacidade = 0;
        switch (tipoViatura) {
            case '22':
                capacidade = 22;
                break;
            case '38':
                capacidade = 38;
                break;
            case '72':
                capacidade = 72;
                break;
            case '12':
                capacidade = 12;
                break;
            case '100':
                capacidade = 100;
                break;
        }

        // Aqui você pode adicionar um campo para mostrar a capacidade máxima de forma dinâmica se necessário
        console.log("Capacidade escolhida: " + capacidade);
    });

    // Carregar opções de rotas e outros dados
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
});
</script>
</body>
</html>
