<?php
include 'database.php';
session_start();

// Verificar se o tipo de usuário é 'motorista' ou 'cobrador'
if (!in_array($_SESSION['tipo_usuario'], ['motorista', 'cobrador'])) {
    header('Location: login22.php');
    exit();
}

// Obter a viatura associada ao usuário logado
$userId = $_SESSION['usuario_id'];

// Verifique se o nome da coluna é 'viatura_id' ou outro nome, como 'veiculo_id'
$sqlViatura = "SELECT viatura_id FROM usuarios WHERE id = $userId";  // ALTERE 'veiculo_id' para o nome correto
$viaturaResult = mysqli_query($conn, $sqlViatura);

// Verificar se há erro na consulta
if (!$viaturaResult) {
    die("Erro na consulta: " . mysqli_error($conn));
}

$viatura = mysqli_fetch_assoc($viaturaResult);

// Se o usuário não tem uma viatura associada, redirecionar
if (!$viatura || empty($viatura['veiculo_id'])) {
    echo "Você não tem uma viatura associada. Acesso negado.";
    exit();
}

// Obter todos os motoristas e cobradores associados à mesma viatura
$sqlUsuarios = "SELECT id, nome FROM usuarios WHERE tipo_usuario IN ('motorista', 'cobrador') AND veiculo_id = " . $viatura['veiculo_id']; // ALTERE 'veiculo_id' para o nome correto

// Verificar se a consulta foi bem-sucedida
$usuariosResult = mysqli_query($conn, $sqlUsuarios);

if (!$usuariosResult) {
    die("Erro na consulta de motoristas e cobradores: " . mysqli_error($conn));
}

// Registrar o pagamento
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usuario_id = $_POST['usuario_id'];
    $valor = $_POST['valor'];
    $data_pagamento = $_POST['data_pagamento'];
    $metodo_pagamento = $_POST['metodo_pagamento'];

    // Inserir o pagamento no banco de dados
    $sqlInsert = "INSERT INTO pagamentos (usuario_id, valor, data_pagamento, metodo_pagamento, status_pagamento) 
                  VALUES ('$usuario_id', '$valor', '$data_pagamento', '$metodo_pagamento', 'Pendente')";

    // Verificar se a inserção foi bem-sucedida
    if (mysqli_query($conn, $sqlInsert)) {
        echo "Pagamento registrado com sucesso!";
        header('Location: pagamentos.php');
        exit(); // Garantir que o código não continue após o redirecionamento
    } else {
        echo "Erro ao registrar pagamento.";
    }
}
?>

<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrar Pagamento</title>
    <link rel="stylesheet" href="estilo12991.css">
</head>
<body>
    <div class="container mt-5">
        <h1>Registar Pagamento</h1>

        <!-- Formulário para registrar pagamento -->
        <form action="registro_pagamento.php" method="POST">
            <div class="form-group">
                <label for="usuario_id">Motorista/Cobrador</label>
                <select name="usuario_id" class="form-control" required>
                    <?php while ($usuario = mysqli_fetch_assoc($usuariosResult)): ?>
                        <option value="<?= $usuario['id']; ?>"><?= $usuario['nome']; ?></option>
                    <?php endwhile; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="valor">Valor do Pagamento</label>
                <input type="number" name="valor" class="form-control" step="0.01" required>
            </div>

            <div class="form-group">
                <label for="data_pagamento">Data do Pagamento</label>
                <input type="date" name="data_pagamento" class="form-control" required>
            </div>

            <div class="form-group">
                <label for="metodo_pagamento">Método de Pagamento</label>
                <select name="metodo_pagamento" class="form-control" required>
                    <option value="Dinheiro">Dinheiro</option>
                    <option value="Cartão">Cartão</option>
                    <option value="Transferência">Transferência</option>
                </select>
            </div>

            <button type="submit" class="btn btn-primary mt-3">Registrar Pagamento</button>
        </form>
    </div>
</body>
</html>
