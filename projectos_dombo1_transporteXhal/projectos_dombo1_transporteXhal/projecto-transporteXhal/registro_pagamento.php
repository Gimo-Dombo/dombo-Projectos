<?php
include 'db.php';
session_start();

/* if ($_SESSION['tipo'] !== 'admin') {
    header('Location: logi22.php');
    exit();
}
    */

// Obter todos os motoristas e cobradores
$sqlUsuarios = "SELECT id, nome FROM usuarios WHERE tipo_usuario IN ('motorista', 'cobrador')";
$usuariosResult = mysqli_query($mysqli, $sqlUsuarios);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usuario_id = $_POST['usuario_id'];
    $valor = $_POST['valor'];
    $data_pagamento = $_POST['data_pagamento'];
    $metodo_pagamento = $_POST['metodo_pagamento'];

    $sqlInsert = "INSERT INTO pagamentos (usuario_id, valor, data_pagamento, metodo_pagamento, status_pagamento) 
                  VALUES ('$usuario_id', '$valor', '$data_pagamento', '$metodo_pagamento', 'Pendente')";
    if (mysqli_query($mysqli, $sqlInsert)) {
        echo "Pagamento registrado com sucesso!";
        header('Location: pagamentos.php');
    } else {
        echo "Erro ao registrar pagamento.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrar Pagamento</title>
    <link rel="stylesheet" href="estilo123.css">
</head>
<body>
    <div class="container mt-5">
        <h1>Registrar Pagamento</h1>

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