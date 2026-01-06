<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Atualizar Histórico</title>
</head>
<body>
    <h2>Atualizar Histórico de Atendimentos</h2>
    <form method="POST" action="">
        <label for="cliente_id">ID do Cliente:</label>
        <input type="number" id="cliente_id" name="cliente_id" required><br><br>

        <label for="tipo_servico">Tipo de Serviço:</label>
        <select id="tipo_servico" name="tipo_servico" required>
            <option value="Atendimento">Atendimento</option>
            <option value="Consulta">Consulta</option>
            <option value="Suporte">Suporte</option>
        </select><br><br>

        <button type="submit">Atualizar Histórico</button>
    </form>

    <?php
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        include('conectar.php');

        $cliente_id = $_POST['cliente_id'];
        $tipo_servico = $_POST['tipo_servico'];
        $data_atendimento = date('Y-m-d H:i:s');

        $sql = "INSERT INTO HistoricoAtendimentos (Cliente_ID, TipoServico, DataAtendimento) 
                VALUES ($cliente_id, '$tipo_servico', '$data_atendimento')";

        if ($conn->query($sql) === TRUE) {
            echo "Histórico de atendimentos atualizado.";
        } else {
            echo "Erro: " . $conn->error;
        }

        $conn->close();
    }
    ?>
</body>
</html>