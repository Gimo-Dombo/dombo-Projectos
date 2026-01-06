<?php
// Inclui o arquivo de conexão com o banco de dados
include 'database.php';

// Obtém as reservas com status "pendente"
$sql_pendentes = "SELECT id, viatura_id, passageiro_nome, preco FROM reserva WHERE status = 'pendente'";
$result_pendentes = mysqli_query($conn, $sql_pendentes);

// Inicializa a mensagem de feedback
$message = '';

// Verifica se os dados do formulário foram enviados
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['reserva_id'])) {
    // Obtém o ID da reserva a ser confirmada e o valor do pagamento
    $reserva_id = intval($_POST['reserva_id']);
    $pagamento_valor = floatval($_POST['pagamento_valor']);

    // Verifica se o ID da reserva é válido
    if ($reserva_id > 0) {
        // Atualiza o status da reserva para "confirmada" e registra a data de confirmação
        $sql_confirmar = "
            UPDATE reserva
            SET status = 'confirmada', 
                data_confirmacao = NOW()
            WHERE id = $reserva_id AND status = 'pendente'
        ";

        if (mysqli_query($conn, $sql_confirmar)) {
            // Verifica se a reserva foi atualizada
            if (mysqli_affected_rows($conn) > 0) {
                $message = "Reserva ID $reserva_id confirmada com sucesso! Pagamento no valor de MZN " . number_format($pagamento_valor, 2, ',', '.');
            } else {
                $message = "A reserva ID $reserva_id já está confirmada ou não existe.";
            }
        } else {
            $message = "Erro ao confirmar a reserva: " . mysqli_error($conn);
        }
    } else {
        $message = "ID da reserva inválido.";
    }
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="estilo129911.css">
    <title>Confirmar Pagamento e Reserva</title>
   <!-- <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
        }
        form {
            max-width: 400px;
            margin: 0 auto;
        }
        label {
            display: block;
            margin-bottom: 10px;
            font-weight: bold;
        }
        select, input[type="number"] {
            width: 100%;
            padding: 8px;
            margin-bottom: 20px;
            border: 1px solid #ddd;
            border-radius: 4px;
        }
        button {
            padding: 10px 20px;
            background-color: #4CAF50;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }
        button:hover {
            background-color: #45a049;
        }
        .message {
            margin-top: 20px;
            padding: 10px;
            border: 1px solid #ddd;
            background-color: #f9f9f9;
            border-radius: 4px;
        }
    </style>   -->
</head>
<body>
    <h1>Confirmar Pagamento e Reserva</h1>

    <form method="POST" action="">
        <label for="reserva_id">Selecione uma Reserva Pendente</label>
        <select name="reserva_id" id="reserva_id" required>
            <option value="" disabled selected>Selecione uma reserva</option>
            <?php
            // Popula o menu suspenso com as reservas pendentes
            if (mysqli_num_rows($result_pendentes) > 0) {
                while ($row = mysqli_fetch_assoc($result_pendentes)) {
                    echo "<option value='" . $row['id'] . "'>Reserva #" . $row['id'] . " - Passageiro: " . $row['passageiro_nome'] . " - Preço: MZN " . number_format($row['preco'], 2, ',', '.') . "</option>";
                }
            } else {
                echo "<option value='' disabled>Nenhuma reserva pendente encontrada</option>";
            }
            ?>
        </select>

        <label for="pagamento_valor">Valor do Pagamento (MZN)</label>
        <input type="number" step="0.01" name="pagamento_valor" id="pagamento_valor" required>

        <button type="submit">Confirmar Reserva</button>
    </form>

    <div class="message">
        <?php
        // Exibe mensagens de erro ou sucesso, caso existam
        if (!empty($message)) {
            echo "<p>" . htmlspecialchars($message) . "</p>";
        }
        ?>
    </div>
</body>
</html>
