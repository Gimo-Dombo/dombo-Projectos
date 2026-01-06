<?php
require_once 'database.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $proprietario_id = trim($_POST['proprietario_id']);
    $matricula = trim($_POST['matricula']);
    $modelo = trim($_POST['modelo']);
    $ano_fabrico = trim($_POST['ano_fabrico']);
    $cor_veiculo = trim($_POST['cor_veiculo']);
    $cor_faixa = trim($_POST['cor_faixa']);
    $rota_partida = trim($_POST['rota_partida']);
    $rota_destino = trim($_POST['rota_destino']);
    $capacidade = trim($_POST['capacidade']);

    // Evita inserção de dados vazios
    if (empty($proprietario_id) || empty($matricula) || empty($modelo) || empty($ano_fabrico) || empty($cor_veiculo) || empty($rota_partida) || empty($rota_destino) || empty($capacidade)) {
        echo "Preencha todos os campos obrigatórios!";
        exit;
    }

    // Inserindo os dados com segurança utilizando $sql
    $sql = "INSERT INTO viaturas 
            (proprietario_id, matricula, modelo, ano_fabrico, cor_veiculo, cor_faixa, rota_partida, rota_destino, capacidade) 
            VALUES ('$proprietario_id', '$matricula', '$modelo', '$ano_fabrico', '$cor_veiculo', '$cor_faixa', '$rota_partida', '$rota_destino', '$capacidade')";

    if ($conn->query($sql) === TRUE) {
        echo "Viatura cadastrada com sucesso!";
    } else {
        echo "Erro ao cadastrar: " . $conn->error;
    }

    $conn->close();
    exit;
}

// Buscar motoristas e cobradores disponíveis
$sqlUsuarios = "SELECT id, nome FROM usuarios WHERE tipo_usuario = 'proprietario'";
$usuariosResult = $conn->query($sqlUsuarios);
?>

<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro de Viaturas</title>
    <link rel="stylesheet" href="estilo12990.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>

<div class="container">
    <h1>Cadastro de Viaturas</h1>
    <form id="form-cadastro-viatura" method="POST">

        <div class="form-group">
            <label for="proprietario_id">Motorista ou Cobrador:</label>
            <select name="proprietario_id" class="form-control" required>
                <option value="">Selecione...</option>
                <?php while ($row = $usuariosResult->fetch_assoc()): ?>
                    <option value="<?= htmlspecialchars($row['id']); ?>"><?= htmlspecialchars($row['nome']); ?></option>
                <?php endwhile; ?>
            </select>
        </div>

        <div class="form-group">
            <label for="matricula">Matrícula:</label>
            <input type="text" id="matricula" name="matricula" required>
        </div>

        <div class="form-group">
            <label for="modelo">Modelo:</label>
            <input type="text" id="modelo" name="modelo" required>
        </div>

        <div class="form-group">
            <label for="ano_fabrico">Ano de Fabrico:</label>
            <input type="number" id="ano_fabrico" name="ano_fabrico" required>
        </div>

        <div class="form-group">
            <label for="cor_veiculo">Cor do Veículo:</label>
            <input type="text" id="cor_veiculo" name="cor_veiculo" required>
        </div>

        <div class="form-group">
            <label for="cor_faixa">Cor da Faixa:</label>
            <input type="text" id="cor_faixa" name="cor_faixa">
        </div>

        <div class="form-group">
            <label for="rota_partida">Rota de Partida:</label>
            <select id="rota_partida" name="rota_partida"></select>
        </div>

        <div class="form-group">
            <label for="rota_destino">Rota de Destino:</label>
            <select id="rota_destino" name="rota_destino"></select>
        </div>

        <div class="form-group">
            <label for="capacidade">Capacidade Máxima:</label>
            <select id="capacidade" name="capacidade">
                <option value="22">Mini-bus (22)</option>
                <option value="38">Coaster (38)</option>
                <option value="72">Machibombo (72)</option>
                <option value="12">Carro Particular (6-12)</option>
                <option value="100">Outros (+72)</option>
            </select>
        </div>

        <button type="submit" class="btn btn-cadastrar">Cadastrar</button>
    </form>
</div>

<script>
$(document).ready(function() {
    // Carregar opções de rotas
    function carregarRotas() {
        $.ajax({
            type: 'GET',
            url: 'get_rotas.php',
            success: function(data) {
                let rotas = JSON.parse(data);
                let options = '<option value="">Selecione...</option>';
                rotas.forEach(rota => {
                    options += `<option value="${rota.id}">${rota.nome}</option>`;
                });
                $('#rota_partida, #rota_destino').html(options);
            },
            error: function() {
                alert('Erro ao carregar rotas.');
            }
        });
    }

    carregarRotas();

    // Submeter formulário via AJAX
    $('#form-cadastro-viatura').on('submit', function(event) {
        event.preventDefault();
        let formData = $(this).serialize();

        $.ajax({
            type: 'POST',
            url: 'cadastro_viaturas.php',
            data: formData,
            success: function(response) {
                alert(response);
                $('#form-cadastro-viatura')[0].reset();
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
