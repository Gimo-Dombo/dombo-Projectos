<?php
include 'database.php';
session_start();

// Verifica se o usuário está autenticado
if (!isset($_SESSION['usuario_id'])) {
    die("Erro: Usuário não autenticado.");
}

$usuarioId = $_SESSION['usuario_id'];

// Buscar o nome do passageiro no banco de dados
$sqlUser = "SELECT nome FROM usuarios WHERE id = $usuarioId";
$resultUser = mysqli_query($conn, $sqlUser);

if ($resultUser && mysqli_num_rows($resultUser) > 0) {
    $rowUser = mysqli_fetch_assoc($resultUser);
    $passageiroNome = $rowUser['nome'];
} else {
    die("Erro: Usuário não encontrado no banco de dados.");
}

// Verifica se foi enviado um formulário POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_POST['rota_id']) || !isset($_POST['preco'])) {
        die("Erro: Rota ou preço não selecionado.");
    }

    $rotaId = $_POST['rota_id'];
    $preco = $_POST['preco'];

    // Inserir os dados na tabela reserva
    $sql = "INSERT INTO reserva (usuario_id, rota_id, passageiro_nome, preco) 
            VALUES ($usuarioId, $rotaId, '$passageiroNome', $preco)";

    if (mysqli_query($conn, $sql)) {
        echo "Reserva feita com sucesso!";
    } else {
        echo "Erro ao reservar: " . mysqli_error($conn);
    }
}

// Buscar todas as rotas disponíveis
$sql = "SELECT id, nome_rota, ponto_partida, ponto_destino, preco FROM rota";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="estilo12991.css">
    <title>Comprar Bilhete</title>
    <script>
        function atualizarPreco() {
            var select = document.getElementById("rota");
            var preco = select.options[select.selectedIndex].getAttribute("data-preco");
            document.getElementById("preco").value = preco;
        }
    </script>
</head>
<body>
    <div class="container mt-5">
        <h1>Comprar Bilhete</h1>
        <form action="" method="POST">
            <label for="rota">Selecione a Rota:</label>
            <select name="rota_id" id="rota" class="form-select mb-3" onchange="atualizarPreco()" required>
                <option value="">Escolha uma rota</option>
                <?php while ($row = mysqli_fetch_assoc($result)): ?>
                <option value="<?= $row['id']; ?>" data-preco="<?= $row['preco']; ?>">
                    <?= $row['nome_rota']; ?> - <?= $row['ponto_partida']; ?> → <?= $row['ponto_destino']; ?>
                </option>
                <?php endwhile; ?>
            </select>

            <label for="preco">Preço do Bilhete:</label>
            <input type="text" id="preco" name="preco" class="form-control mb-3" readonly>

            <button type="submit" class="btn btn-primary">Reservar</button>
        </form>
    </div>
</body>
</html>
