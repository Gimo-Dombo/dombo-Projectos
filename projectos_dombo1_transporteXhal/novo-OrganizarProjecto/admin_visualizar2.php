<?php 
include 'database.php'; // Conexão com o banco de dados
session_start();

// Verificar se o usuário é administrador
if (!isset($_SESSION['tipo_usuario']) || $_SESSION['tipo_usuario'] !== 'admin') {
    header('Location: login22.php');
    exit();
}

// Variáveis para editar e associar
$viaturaId = $motoristaId = $cobradorId = $rotaId = null;
$mensagem = '';

// Ação de associar ou editar
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Usar real_escape_string para segurança
    $viaturaId   = mysqli_real_escape_string($conn, $_POST['viatura_id']);
    $motoristaId = mysqli_real_escape_string($conn, $_POST['motorista_id']);
    $cobradorId  = mysqli_real_escape_string($conn, $_POST['cobrador_id']);
    $rotaId      = mysqli_real_escape_string($conn, $_POST['rota_id']);

    // Atualizar associação entre viatura, motorista, cobrador e rota.
    // OBS: Para o campo status, utilize um valor permitido (ex: 'pendente')
    $sqlAssociar = "
        INSERT INTO tarefas (viatura_id, usuario_id, rota_id, status) 
        VALUES ('$viaturaId', '$motoristaId', '$rotaId', 'pendente')
        ON DUPLICATE KEY UPDATE usuario_id = '$motoristaId', rota_id = '$rotaId', status = 'pendente'
    ";

    if (mysqli_query($conn, $sqlAssociar)) {
        $mensagem = 'Viatura associada com sucesso!';
    } else {
        $mensagem = 'Erro ao associar viatura: ' . mysqli_error($conn);
    }
}

// Consultas para buscar dados necessários
$sqlViaturas = "SELECT id, modelo FROM viaturas";
$viaturasResult = mysqli_query($conn, $sqlViaturas);

$sqlMotoristas = "SELECT id, nome FROM usuarios WHERE tipo_usuario = 'motorista'";
$motoristasResult = mysqli_query($conn, $sqlMotoristas);

$sqlCobradores = "SELECT id, nome FROM usuarios WHERE tipo_usuario = 'cobrador'";
$cobradoresResult = mysqli_query($conn, $sqlCobradores);

$sqlRotas = "SELECT id, ponto_partida, ponto_destino FROM rota";
$rotasResult = mysqli_query($conn, $sqlRotas);

// Consulta para listar as associações existentes
$sqlAssociacoes = "
    SELECT 
        v.modelo AS viatura,
        v.matricula,
        -- Se houver cobradores associados em outra coluna, deve ser ajustado. Aqui usaremos um join duplo para diferenciar:
        m.nome AS motorista,
        c.nome AS cobrador,
        r.ponto_partida,
        r.ponto_destino
    FROM tarefas t
    JOIN viaturas v ON t.viatura_id = v.id
    LEFT JOIN usuarios m ON t.usuario_id = m.id AND m.tipo_usuario = 'motorista'
    LEFT JOIN usuarios c ON v.cobrador_id = c.id AND c.tipo_usuario = 'cobrador'
    JOIN rota r ON t.rota_id = r.id
    WHERE v.disponiveis = '1'
";
$associacoesResult = mysqli_query($conn, $sqlAssociacoes);
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gerenciar Viaturas</title>
    <link rel="stylesheet" href="estilo126.css"> <!-- Link para o CSS -->
</head>
<body>
    <div class="container mt-5">
        <h1>Associar Viatura ao Motorista, Cobrador e Rota</h1>

        <!-- Exibir Mensagem -->
        <?php if ($mensagem): ?>
            <div class="alert"><?= htmlspecialchars($mensagem); ?></div>
        <?php endif; ?>

        <!-- Formulário de Associação -->
        <form action="" method="POST">
            <!-- Viaturas -->
            <div class="form-group">
                <label for="viatura_id">Selecione a Viatura</label>
                <select name="viatura_id" class="form-control" required>
                    <?php while ($row = mysqli_fetch_assoc($viaturasResult)): ?>
                        <option value="<?= htmlspecialchars($row['id']); ?>"><?= htmlspecialchars($row['modelo']); ?></option>
                    <?php endwhile; ?>
                </select>
            </div>

            <!-- Motoristas -->
            <div class="form-group">
                <label for="motorista_id">Selecione o Motorista</label>
                <select name="motorista_id" class="form-control" required>
                    <?php while ($row = mysqli_fetch_assoc($motoristasResult)): ?>
                        <option value="<?= htmlspecialchars($row['id']); ?>"><?= htmlspecialchars($row['nome']); ?></option>
                    <?php endwhile; ?>
                </select>
            </div>

            <!-- Cobradores -->
            <div class="form-group">
                <label for="cobrador_id">Selecione o Cobrador</label>
                <select name="cobrador_id" class="form-control" required>
                    <?php while ($row = mysqli_fetch_assoc($cobradoresResult)): ?>
                        <option value="<?= htmlspecialchars($row['id']); ?>"><?= htmlspecialchars($row['nome']); ?></option>
                    <?php endwhile; ?>
                </select>
            </div>

            <!-- Rotas -->
            <div class="form-group">
                <label for="rota_id">Selecione a Rota</label>
                <select name="rota_id" class="form-control" required>
                    <?php while ($row = mysqli_fetch_assoc($rotasResult)): ?>
                        <option value="<?= htmlspecialchars($row['id']); ?>">
                            <?= htmlspecialchars($row['ponto_partida']); ?> - <?= htmlspecialchars($row['ponto_destino']); ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>

            <button type="submit" class="btn btn-primary mt-3">Associar</button>
        </form>

        <!-- Lista de Associações -->
        <h2 class="mt-5">Viaturas Associadas</h2>
        <?php if (mysqli_num_rows($associacoesResult) > 0): ?>
            <table border="1" cellpadding="10">
                <thead>
                    <tr>
                        <th>Viatura</th>
                        <th>Motorista</th>
                        <th>Cobrador</th>
                        <th>Ponto de Partida</th>
                        <th>Ponto de Destino</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = mysqli_fetch_assoc($associacoesResult)): ?>
                        <tr>
                            <td><?= htmlspecialchars($row['viatura']); ?></td>
                            <td><?= htmlspecialchars($row['motorista'] ?? ""); ?></td>
                            <td><?= htmlspecialchars($row['cobrador'] ?? ""); ?></td>
                            <td><?= htmlspecialchars($row['ponto_partida']); ?></td>
                            <td><?= htmlspecialchars($row['ponto_destino']); ?></td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p>Não há associações cadastradas no momento.</p>
        <?php endif; ?>
    </div>
</body>
</html>
