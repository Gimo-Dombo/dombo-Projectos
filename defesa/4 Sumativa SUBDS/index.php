<?php  
// Inclui o arquivo de conexão com o banco de dados
include('conexao.php');

// Conectar ao banco de dados
$conn = conectarDB();

// Adicionar um cliente à fila de espera
if (isset($_POST['adicionar_fila'])) {
    $cliente_id   = mysqli_real_escape_string($conn, $_POST['cliente_id']);
    $tipo_servico = mysqli_real_escape_string($conn, $_POST['tipo_servico']);

    // Verificar se o cliente existe na tabela 'clientes'
    $sql_check = "SELECT COUNT(*) AS total FROM clientes WHERE id = '$cliente_id'";
    $result_check = mysqli_query($conn, $sql_check);
    $row_check = mysqli_fetch_assoc($result_check);

    if ($row_check['total'] > 0) {
        // Verificar se o cliente já está em outra fila
        $sql_check_fila = "SELECT COUNT(*) AS total FROM filas_espera WHERE cliente_id = '$cliente_id'";
        $result_check_fila = mysqli_query($conn, $sql_check_fila);
        $row_check_fila = mysqli_fetch_assoc($result_check_fila);

        if ($row_check_fila['total'] > 0) {
            // Atualizar a fila existente
            $sql_update = "UPDATE filas_espera SET tipo_servico = '$tipo_servico', data_entrada = NOW() WHERE cliente_id = '$cliente_id'";
            if (mysqli_query($conn, $sql_update)) {
                echo "<p class='success'>Cliente movido para a fila atribuída!</p>";
            } else {
                echo "<p class='error'>Erro: " . mysqli_error($conn) . "</p>";
            }
        } else {
            // Inserir na fila de espera
            $sql = "INSERT INTO filas_espera (cliente_id, tipo_servico, data_entrada) 
                    VALUES ('$cliente_id', '$tipo_servico', NOW())";
            if (mysqli_query($conn, $sql)) {
                echo "<p class='success'>Cliente adicionado à fila de espera!</p>";
            } else {
                echo "<p class='error'>Erro: " . mysqli_error($conn) . "</p>";
            }
        }
    } else {
        echo "<p class='error'>Erro: Cliente não encontrado!</p>";
    }
}

// Adicionar cliente à lista de clientes
if (isset($_POST['adicionar'])) {
    $nome = mysqli_real_escape_string($conn, $_POST['nome']);
    $tipo = mysqli_real_escape_string($conn, $_POST['tipo']);
    $sql = "INSERT INTO clientes (nome, tipo) VALUES ('$nome', '$tipo')";
    if (mysqli_query($conn, $sql)) {
        echo "<p class='success'>Cliente adicionado com sucesso!</p>";
    } else {
        echo "<p class='error'>Erro ao adicionar cliente: " . mysqli_error($conn) . "</p>";
    }
}

// Atender um cliente (remover da fila)
if (isset($_POST['atender'])) {
    $cliente_id = mysqli_real_escape_string($conn, $_POST['cliente_id']);

    // Registrar atendimento no histórico
    $sql_insert = "INSERT INTO historico_atendimentos (cliente_id, tipo_servico) 
                   SELECT cliente_id, tipo_servico FROM filas_espera WHERE cliente_id = '$cliente_id' LIMIT 1";
    if (mysqli_query($conn, $sql_insert)) {
        // Remover da fila
        $sql_delete = "DELETE FROM filas_espera WHERE cliente_id = '$cliente_id'";
        mysqli_query($conn, $sql_delete);
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema de Atendimento Bancário</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header>
    <h1>Sistema de Atendimento Bancário</h1>
</header>
<main>
    <!-- Formulário para Adicionar Cliente -->
    <section class="formulario">
        <h2>Adicionar Cliente</h2>
        <form action="index.php" method="POST">
            <input type="text" name="nome" placeholder="Nome do Cliente" required>
            <select name="tipo" required>
                <option value="prioritario">Prioritário</option>
                <option value="regular">Regular</option>
            </select>
            <button type="submit" name="adicionar">Adicionar Cliente</button>
        </form>
    </section>

    <!-- Exibição da Fila de Espera -->
    <section class="fila">
        <h2>Clientes na Fila de Espera</h2>
        <table>
            <thead>
                <tr>
                    <th>Nome do Cliente</th>
                    <th>Tipo de Serviço</th>
                    <th>Tipo de Cliente</th>
                    <th>Data de Entrada</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $sql_list = "SELECT clientes.id, clientes.nome, clientes.tipo, filas_espera.tipo_servico, filas_espera.data_entrada 
                             FROM filas_espera
                             JOIN clientes ON filas_espera.cliente_id = clientes.id
                             ORDER BY filas_espera.data_entrada ASC";
                $result_list = mysqli_query($conn, $sql_list);
                while ($row = mysqli_fetch_assoc($result_list)) {
                    $tipo_cliente = ucfirst($row['tipo']);
                    echo "<tr>";
                    echo "<td>{$row['nome']}</td>";
                    echo "<td>{$row['tipo_servico']}</td>";
                    echo "<td>{$tipo_cliente}</td>";
                    echo "<td>{$row['data_entrada']}</td>";
                    echo "<td>
                            <form action='index.php' method='POST' style='display:inline;'>
                                <input type='hidden' name='cliente_id' value='{$row['id']}'>
                                <button type='submit' name='atender' class='btn-atender'>Atender</button>
                            </form>
                          </td>";
                    echo "</tr>";
                }
                ?>
            </tbody>
        </table>
    </section>

    <!-- Formulário para Adicionar Cliente à Fila -->
    <section class="adicionar-fila">
        <h2>Adicionar Cliente à Fila de Espera</h2>
        <form action="index.php" method="POST">
            <select name="cliente_id" required>
                <?php
                $sql_clientes = "SELECT id, nome FROM clientes";
                $result_clientes = mysqli_query($conn, $sql_clientes);
                while ($row = mysqli_fetch_assoc($result_clientes)) {
                    echo "<option value='{$row['id']}'>{$row['nome']}</option>";
                }
                ?>
            </select>
            <select name="tipo_servico" required>
                <option value="atendimento">Atendimento</option>
                <option value="deposito">Depósito</option>
            </select>
            <button type="submit" name="adicionar_fila">Adicionar à Fila</button>
        </form>
    </section>

    <!-- Histórico de Atendimentos -->
    <section class="historico">
        <h2>Histórico de Atendimentos</h2>
        <table>
            <thead>
                <tr>
                    <th>Nome do Cliente</th>
                    <th>Tipo de Serviço</th>
                    <th>Data do Atendimento</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $sql_hist = "SELECT clientes.nome, historico_atendimentos.tipo_servico, historico_atendimentos.data_atendimento
                             FROM historico_atendimentos
                             JOIN clientes ON historico_atendimentos.cliente_id = clientes.id";
                $result_hist = mysqli_query($conn, $sql_hist);
                while ($row = mysqli_fetch_assoc($result_hist)) {
                    echo "<tr>";
                    echo "<td>{$row['nome']}</td>";
                    echo "<td>{$row['tipo_servico']}</td>";
                    echo "<td>{$row['data_atendimento']}</td>";
                    echo "</tr>";
                }
                ?>
            </tbody>
        </table>
    </section>

    <!-- Relatório de Atendimentos -->
    <section class="relatorio">
        <h2>Relatório de Atendimentos</h2>
        <form action="index.php" method="GET">
            <input type="date" name="data_inicio" required>
            <input type="date" name="data_fim" required>
            <button type="submit">Gerar Relatório</button>
        </form>
        <?php
        if (isset($_GET['data_inicio']) && isset($_GET['data_fim'])) {
            $inicio = mysqli_real_escape_string($conn, $_GET['data_inicio']);
            $fim = mysqli_real_escape_string($conn, $_GET['data_fim']);
            $sql_rel = "SELECT COUNT(*) AS total_atendimentos,
                               SUM(CASE WHEN tipo_servico = 'atendimento' THEN 1 ELSE 0 END) AS atendimentos,
                               SUM(CASE WHEN tipo_servico = 'deposito' THEN 1 ELSE 0 END) AS depositos
                        FROM historico_atendimentos
                        WHERE data_atendimento BETWEEN '$inicio' AND '$fim'";
            $result_rel = mysqli_query($conn, $sql_rel);
            if ($row = mysqli_fetch_assoc($result_rel)) {
                echo "<p>Total de Atendimentos: {$row['total_atendimentos']}</p>";
                echo "<p>Atendimentos: {$row['atendimentos']}</p>";
                echo "<p>Depósitos: {$row['depositos']}</p>";
            }
        }
        ?>
    </section>
</main>
</body>
</html>
