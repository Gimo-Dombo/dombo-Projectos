<?php
include 'database.php'; // Conexão com o banco de dados
session_start();

// Definindo a variável $mensagem para evitar o erro de variável indefinida
$mensagem = '';

// Verificar se o usuário é administrador
if (!isset($_SESSION['tipo_usuario']) || $_SESSION['tipo_usuario'] !== 'admin') {
    header('Location: login22.php');
    exit();
}

// Sincronizar cobradores da tabela usuarios para cobradores
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['sincronizar_cobradores'])) {
    // Atualizando a consulta SQL para pegar 'nome_rota' da tabela 'rota'
    $sql = "
        SELECT u.id AS usuario_id, u.nome, u.foto_perfil, r.nome AS nome_rota, r.ponto_partida, r.ponto_destino
        FROM usuarios u
        LEFT JOIN rota r ON u.rota_id = r.id
        WHERE u.tipo_usuario = 'cobrador'
    ";

    $result = mysqli_query($conn, $sql);

    if ($result && mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            $usuario_id = $row['usuario_id'];
            $nome = $row['nome'];
            $foto = $row['foto_perfil'];
            $nome_rota = $row['nome_rota'] ?? NULL; // Se não houver rota, será NULL
            $ponto_partida = $row['ponto_partida'];
            $ponto_destino = $row['ponto_destino'];

            // Verifica se o cobrador já existe na tabela cobradores
            $check = "SELECT id FROM cobradores WHERE usuario_id = '$usuario_id'";
            $checkResult = mysqli_query($conn, $check);

            if (mysqli_num_rows($checkResult) == 0) {
                $insert = "
                    INSERT INTO cobradores (nome, foto_perfil, nome_rota, usuario_id, ponto_partida, ponto_destino)
                    VALUES ('$nome', '$foto', '$nome_rota', '$usuario_id', '$ponto_partida', '$ponto_destino')
                ";

                if (mysqli_query($conn, $insert)) {
                    $mensagem .= "Cobrador '$nome' sincronizado com sucesso.<br>";
                } else {
                    $mensagem .= "Erro ao inserir cobrador '$nome': " . mysqli_error($conn) . "<br>";
                }
            } else {
                $mensagem .= "Cobrador '$nome' já está sincronizado.<br>";
            }
        }
    } else {
        $mensagem = "Nenhum cobrador encontrado na tabela de usuários.";
    }
}

// Verificar se os dados foram enviados para associação
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !isset($_POST['sincronizar_cobradores'])) {
    // Usar null coalescing ou isset para garantir que as variáveis sejam definidas
    $viaturaId = $_POST['viatura_id'] ?? null;
    $motoristaId = $_POST['motorista_id'] ?? null;
    $cobradorId = $_POST['cobrador_id'] ?? null;
    $rotaId = $_POST['rota_id'] ?? null;

    // Verificar se todos os campos foram preenchidos
    if ($viaturaId && $motoristaId && $cobradorId && $rotaId) {
        // Verificar se o cobrador existe na tabela correta
        $sqlCheckCobrador = "SELECT id FROM cobradores WHERE id = '$cobradorId'";
        $cobradorResult = mysqli_query($conn, $sqlCheckCobrador);

        if (mysqli_num_rows($cobradorResult) === 0) {
            $mensagem = 'Cobrador não encontrado ou não é um cobrador válido.';
        } else {
            // Inserir ou atualizar a associação
            $sqlAssociar = "INSERT INTO associacoes (viatura_id, motorista_id, cobrador_id, rota_id, status) 
                            VALUES ('$viaturaId', '$motoristaId', '$cobradorId', '$rotaId', 'pendente') 
                            ON DUPLICATE KEY UPDATE motorista_id='$motoristaId', cobrador_id='$cobradorId', rota_id='$rotaId', status='pendente'";

            if (mysqli_query($conn, $sqlAssociar)) {
                $mensagem = 'Viatura associada com sucesso!';
            } else {
                $mensagem = 'Erro ao associar viatura: ' . mysqli_error($conn);
            }
        }
    } else {
        // Se algum campo não foi preenchido
        $mensagem = 'Todos os campos são obrigatórios.';
    }
}

// Consultas para popular os selects
$sqlViaturas = "SELECT id, modelo FROM viaturas";
$sqlMotoristas = "SELECT id, nome FROM usuarios WHERE tipo_usuario = 'motorista'";
$sqlCobradores = "SELECT id, nome FROM usuarios WHERE tipo_usuario = 'cobrador'";
$sqlRotas = "SELECT id, ponto_partida, ponto_destino FROM rota";

$viaturasResult = mysqli_query($conn, $sqlViaturas);
$motoristasResult = mysqli_query($conn, $sqlMotoristas);
$cobradoresResult = mysqli_query($conn, $sqlCobradores);
$rotasResult = mysqli_query($conn, $sqlRotas);



// Listar associações
$sqlAssociacoes = "
    SELECT v.modelo AS viatura, v.matricula, 
           m.nome AS motorista, c.nome AS cobrador, 
           r.ponto_partida, r.ponto_destino
    FROM associacoes a
    JOIN viaturas v ON a.viatura_id = v.id
    JOIN usuarios m ON a.motorista_id = m.id
    JOIN cobradores c ON a.cobrador_id = c.id
    JOIN rota r ON a.rota_id = r.id";

$associacoesResult = mysqli_query($conn, $sqlAssociacoes);
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Gerenciar Viaturas</title>
    <link rel="stylesheet" href="estilo126.css">
</head>
<body>

<form method="POST">
    <button type="submit" name="sincronizar_cobradores" style="margin-bottom: 20px;">🔁 Sincronizar Cobradores</button>
</form>

<div class="container">
    <h1>Associar Viatura ao Motorista, Cobrador e Rota</h1>
    <?php if ($mensagem): ?>
        <div class="alert"> <?= htmlspecialchars($mensagem); ?> </div>
    <?php endif; ?>
    <form action="" method="POST">
        <label>Viatura:</label>
        <select name="viatura_id" required>
            <?php while ($row = mysqli_fetch_assoc($viaturasResult)): ?>
                <option value="<?= $row['id']; ?>"><?= $row['modelo']; ?></option>
            <?php endwhile; ?>
        </select>
        <label>Motorista:</label>
        <select name="motorista_id" required>
            <?php while ($row = mysqli_fetch_assoc($motoristasResult)): ?>
                <option value="<?= $row['id']; ?>"><?= $row['nome']; ?></option>
            <?php endwhile; ?>
        </select>
        <label>Cobrador:</label>
        <select name="cobrador_id" required>
            <?php while ($row = mysqli_fetch_assoc($cobradoresResult)): ?>
                <option value="<?= $row['id']; ?>"><?= $row['nome']; ?></option>
            <?php endwhile; ?>
        </select>
        <label>Rota:</label>
        <select name="rota_id" required>
            <?php while ($row = mysqli_fetch_assoc($rotasResult)): ?>
                <option value="<?= $row['id']; ?>">
                    <?= $row['ponto_partida']; ?> - <?= $row['ponto_destino']; ?>
                </option>
            <?php endwhile; ?>
        </select>
        <button type="submit">Associar</button>
    </form>

    <h2>Viaturas Associadas</h2>
    <table border="1">
        <tr>
            <th>Viatura</th><th>Motorista</th><th>Cobrador</th><th>Ponto de Partida</th><th>Ponto de Destino</th>
        </tr>
        <?php while ($row = mysqli_fetch_assoc($associacoesResult)): ?>
            <tr>
                <td><?= htmlspecialchars($row['viatura']); ?></td>
                <td><?= htmlspecialchars($row['motorista']); ?></td>
                <td><?= htmlspecialchars($row['cobrador']); ?></td>
                <td><?= htmlspecialchars($row['ponto_partida']); ?></td>
                <td><?= htmlspecialchars($row['ponto_destino']); ?></td>
            </tr>
        <?php endwhile; ?>
    </table>
</div>
</body>
</html>
