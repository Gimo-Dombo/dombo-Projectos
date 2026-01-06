<?php
include 'database.php';
session_start();

// Verificar se o tipo de usuário é 'motorista' ou 'cobrador'
if (!in_array($_SESSION['tipo_usuario'], ['motorista', 'cobrador'])) {
    header('Location: login22.php');
    exit();
}

// Obter todos os motoristas e cobradores para preencher o campo do formulário
$sqlUsuarios = "SELECT id, nome FROM usuarios WHERE tipo_usuario IN ('motorista', 'cobrador')";
$usuariosResult = mysqli_query($conn, $sqlUsuarios);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Coletando os dados do formulário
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
