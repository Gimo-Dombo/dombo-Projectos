<?php
include 'database.php'; // Certifique-se de que este arquivo contém a conexão com $conn
session_start();

// Buscar motoristas
$sqlMotoristas = "
    SELECT id, nome 
    FROM usuarios 
    WHERE tipo_usuario = 'motorista'
";
$motoristasResult = mysqli_query($conn, $sqlMotoristas);

// Buscar cobradores
$sqlCobradores = "
    SELECT id, nome 
    FROM usuarios 
    WHERE tipo_usuario = 'cobrador'
";
$cobradoresResult = mysqli_query($conn, $sqlCobradores);

// Buscar viaturas disponíveis
$sqlViaturas = "
    SELECT id, matricula, tipo_veiculo 
    FROM viaturas 
    WHERE disponiveis = 1
";
$viaturasResult = mysqli_query($conn, $sqlViaturas);

// Buscar rotas disponíveis
$sqlRotas = "
    SELECT id, nome_rota, ponto_partida, ponto_destino 
    FROM rota
";
$rotasResult = mysqli_query($conn, $sqlRotas);

// Processar o formulário de associação
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Sanitizar os dados recebidos
    $motoristaId = mysqli_real_escape_string($conn, $_POST['motorista_id']);
    $cobradorId = mysqli_real_escape_string($conn, $_POST['cobrador_id']);
    $viaturaId = mysqli_real_escape_string($conn, $_POST['viatura_id']);
    $rotaId = mysqli_real_escape_string($conn, $_POST['rota_id']);

    // Atualizar a associação no banco de dados
    $sqlAtualizarViatura = "
        UPDATE viaturas 
        SET motorista_id = '$motoristaId', cobrador_id = '$cobradorId', rota_partida = (
            SELECT ponto_partida FROM rota WHERE id = '$rotaId'
        ), rota_destino = (
            SELECT ponto_destino FROM rota WHERE id = '$rotaId'
        )
        WHERE id = '$viaturaId'
    ";

    if (mysqli_query($conn, $sqlAtualizarViatura)) {
        echo "Associação criada com sucesso!";
    } else {
        echo "Erro ao associar: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Associar Motorista, Cobrador, Viatura e Rota</title>
    <link rel="stylesheet" type="text/css" href="estilo12991.css">
</head>
<body>
    <div class="container mt-5">
        <h1>Associar Motorista, Cobrador, Viatura e Rota</h1>
        <form action="" method="POST">
            <!-- Seleção de Motorista -->
            <div class="form-group">
                <label for="motorista_id">Motorista</label>
                <select name="motorista_id" id="motorista_id" class="form-control" required>
                    <option value="">Selecione um motorista...</option>
                    <?php while ($row = mysqli_fetch_assoc($motoristasResult)): ?>
                        <option value="<?= $row['id']; ?>"><?= $row['nome']; ?></option>
                    <?php endwhile; ?>
                </select>
            </div>

            <!-- Seleção de Cobrador -->
            <div class="form-group">
                <label for="cobrador_id">Cobrador</label>
                <select name="cobrador_id" id="cobrador_id" class="form-control" required>
                    <option value="">Selecione um cobrador...</option>
                    <?php while ($row = mysqli_fetch_assoc($cobradoresResult)): ?>
                        <option value="<?= $row['id']; ?>"><?= $row['nome']; ?></option>
                    <?php endwhile; ?>
                </select>
            </div>

            <!-- Seleção de Viatura -->
            <div class="form-group">
                <label for="viatura_id">Viatura</label>
                <select name="viatura_id" id="viatura_id" class="form-control" required>
                    <option value="">Selecione uma viatura...</option>
                    <?php while ($row = mysqli_fetch_assoc($viaturasResult)): ?>
                        <option value="<?= $row['id']; ?>">
                            <?= $row['matricula']; ?> - <?= $row['tipo_veiculo']; ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>

            <!-- Seleção de Rota -->
            <div class="form-group">
                <label for="rota_id">Rota</label>
                <select name="rota_id" id="rota_id" class="form-control" required>
                    <option value="">Selecione uma rota...</option>
                    <?php while ($row = mysqli_fetch_assoc($rotasResult)): ?>
                        <option value="<?= $row['id']; ?>">
                            <?= $row['nome_rota']; ?>: <?= $row['ponto_partida']; ?> → <?= $row['ponto_destino']; ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>

            <button type="submit" class="btn btn-primary mt-3">Associar</button>
        </form>
    </div>
</body>
</html>
