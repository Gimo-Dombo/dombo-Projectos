<?php
session_start();
include 'conexao.php'; // Arquivo único para gerenciar a conexão ao banco de dados

// Função para adicionar cliente à fila
function adicionarCliente($nome, $tipo) {
    global $conn;

    try {
        $conn->beginTransaction();

        $sql = "INSERT INTO clientes (nome, tipo) VALUES (:nome, :tipo)";
        $stmt = $conn->prepare($sql);
        $stmt->bindParam(':nome', $nome);
        $stmt->bindParam(':tipo', $tipo);
        $stmt->execute();

        $cliente_id = $conn->lastInsertId();
        $tipo_servico = $tipo == "prioritario" ? "atendimento" : "deposito";

        $sqlFila = "INSERT INTO filas_espera (cliente_id, tipo_servico, data_entrada) VALUES (:cliente_id, :tipo_servico, NOW())";
        $stmtFila = $conn->prepare($sqlFila);
        $stmtFila->bindParam(':cliente_id', $cliente_id);
        $stmtFila->bindParam(':tipo_servico', $tipo_servico);
        $stmtFila->execute();

        $conn->commit();
    } catch (Exception $e) {
        $conn->rollBack();
        echo "Erro ao adicionar cliente: " . $e->getMessage();
    }
}

// Função para registrar atendimento no histórico
function registrarAtendimento($cliente_id, $tipo_servico, $tipo_cliente) {
    global $conn;

    $sql = "INSERT INTO historico_atendimentos (cliente_id, tipo_servico, data_atendimento) VALUES (:cliente_id, :tipo_servico, NOW())";
    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':cliente_id', $cliente_id);
    $stmt->bindParam(':tipo_servico', $tipo_servico);
    $stmt->execute();

    // Atualiza a tabela de relatórios após o atendimento
    gerarRelatorio($tipo_servico);
}

// Função para gerar ou atualizar o relatório de atendimentos
function gerarRelatorio($tipo_servico) {
    global $conn;

    // Verifica se já existe um relatório para o tipo de serviço
    $sql = "SELECT * FROM relatorios WHERE tipo_servico = :tipo_servico";
    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':tipo_servico', $tipo_servico);
    $stmt->execute();
    
    // Se já existir, atualiza o número de atendimentos
    if ($stmt->rowCount() > 0) {
        $sqlUpdate = "UPDATE relatorios SET total_atendimentos = total_atendimentos + 1 WHERE tipo_servico = :tipo_servico";
        $stmtUpdate = $conn->prepare($sqlUpdate);
        $stmtUpdate->bindParam(':tipo_servico', $tipo_servico);
        $stmtUpdate->execute();
    } else {
        // Caso não exista, insere um novo relatório
        $sqlInsert = "INSERT INTO relatorios (tipo_servico, data_relatorio, total_atendimentos) VALUES (:tipo_servico, NOW(), 1)";
        $stmtInsert = $conn->prepare($sqlInsert);
        $stmtInsert->bindParam(':tipo_servico', $tipo_servico);
        $stmtInsert->execute();
    }
}

// Função para atender 1 cliente prioritário e até 2 regulares
function atenderCliente($tipo_servico) {
    global $conn;

    // Atende 1 cliente prioritário, se houver
    $sqlPrioritario = "SELECT c.id, c.nome FROM clientes c JOIN filas_espera f ON c.id = f.cliente_id WHERE c.tipo = 'prioritario' ORDER BY f.data_entrada LIMIT 1";
    $stmtPrioritario = $conn->query($sqlPrioritario);
    $clientePrioritario = $stmtPrioritario->fetch(PDO::FETCH_ASSOC);

    if ($clientePrioritario) {
        registrarAtendimento($clientePrioritario['id'], $tipo_servico, "Prioritário");

        $sqlRemoveFila = "DELETE FROM filas_espera WHERE cliente_id = :cliente_id";
        $stmtRemove = $conn->prepare($sqlRemoveFila);
        $stmtRemove->bindParam(':cliente_id', $clientePrioritario['id']);
        $stmtRemove->execute();

        echo "Cliente {$clientePrioritario['nome']} (Prioritário) atendido para o serviço de $tipo_servico.<br>";
    }

    // Atende até 2 clientes regulares, se houver
    $sqlRegulares = "SELECT c.id, c.nome FROM clientes c JOIN filas_espera f ON c.id = f.cliente_id WHERE c.tipo = 'regular' ORDER BY f.data_entrada LIMIT 2";
    $stmtRegulares = $conn->query($sqlRegulares);
    $clientesRegulares = $stmtRegulares->fetchAll(PDO::FETCH_ASSOC);

    foreach ($clientesRegulares as $clienteRegular) {
        registrarAtendimento($clienteRegular['id'], $tipo_servico, "Regular");

        $sqlRemoveFila = "DELETE FROM filas_espera WHERE cliente_id = :cliente_id";
        $stmtRemove = $conn->prepare($sqlRemoveFila);
        $stmtRemove->bindParam(':cliente_id', $clienteRegular['id']);
        $stmtRemove->execute();

        echo "Cliente {$clienteRegular['nome']} (Regular) atendido para o serviço de $tipo_servico.<br>";
    }

    if (!$clientePrioritario && count($clientesRegulares) === 0) {
        echo "Não há mais clientes na fila para atender.<br>";
    }
}

// Função para exibir as filas
function exibirFilas() {
    global $conn;

    $sqlPrioritaria = "SELECT c.nome FROM clientes c JOIN filas_espera f ON c.id = f.cliente_id WHERE c.tipo = 'prioritario'";
    $resultPrioritaria = $conn->query($sqlPrioritaria);

    echo "<h3>Fila Prioritária:</h3>";
    if ($resultPrioritaria && $resultPrioritaria->rowCount() > 0) {
        foreach ($resultPrioritaria as $cliente) {
            echo "<p>{$cliente['nome']}</p>";
        }
    } else {
        echo "<p>Nenhum cliente na fila prioritária.</p>";
    }

    $sqlRegular = "SELECT c.nome FROM clientes c JOIN filas_espera f ON c.id = f.cliente_id WHERE c.tipo = 'regular'";
    $resultRegular = $conn->query($sqlRegular);

    echo "<h3>Fila Regular:</h3>";
    if ($resultRegular && $resultRegular->rowCount() > 0) {
        foreach ($resultRegular as $cliente) {
            echo "<p>{$cliente['nome']}</p>";
        }
    } else {
        echo "<p>Nenhum cliente na fila regular.</p>";
    }
}

// Função para exibir o histórico de atendimentos
function exibirHistorico() {
    global $conn;

    $sql = "SELECT c.nome, h.tipo_servico, c.tipo AS tipo_cliente, h.data_atendimento FROM historico_atendimentos h JOIN clientes c ON h.cliente_id = c.id";
    $result = $conn->query($sql);

    echo "<h3>Histórico de Atendimentos</h3>";
    if ($result && $result->rowCount() > 0) {
        echo "<table border='1' cellpadding='5'>
              <tr><th>Nome</th><th>Tipo de Serviço</th><th>Tipo de Cliente</th><th>Data</th></tr>";
        foreach ($result as $atendimento) {
            echo "<tr>
                    <td>{$atendimento['nome']}</td>
                    <td>{$atendimento['tipo_servico']}</td>
                    <td>{$atendimento['tipo_cliente']}</td>
                    <td>{$atendimento['data_atendimento']}</td>
                  </tr>";
        }
        echo "</table>";
    } else {
        echo "<p>Nenhum atendimento registrado.</p>";
    }
}

// Função para gerar relatórios de atendimentos
function gerarRelatorios() {
    global $conn;

    $sql = "SELECT tipo_servico, COUNT(*) AS total FROM historico_atendimentos GROUP BY tipo_servico";
    $result = $conn->query($sql);

    echo "<h3>Relatório de Atendimentos</h3>";
    if ($result && $result->rowCount() > 0) {
        foreach ($result as $relatorio) {
            echo "{$relatorio['tipo_servico']}: {$relatorio['total']} atendimentos<br>";
        }
    } else {
        echo "<p>Não há atendimentos registrados para gerar o relatório.</p>";
    }
}

// Processamento do formulário
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['adicionarCliente'])) {
        $nome = $_POST['nome'];
        $tipo = $_POST['tipo'];
        adicionarCliente($nome, $tipo);
    } elseif (isset($_POST['atenderCliente'])) {
        $tipoServico = $_POST['tipoServico'];
        atenderCliente($tipoServico);
    }
}

// Define qual seção está ativa
$secaoAtiva = $_GET['secao'] ?? '';
?>

<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agência Bancária</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container my-4">
    <h1 class="text-center">Agência Bancária</h1>
    <ul class="nav nav-tabs my-4">
        <li class="nav-item"><a class="nav-link active" href="#adicionar" data-bs-toggle="tab">Adicionar Cliente</a></li>
        <li class="nav-item"><a class="nav-link" href="#atender" data-bs-toggle="tab">Atender Cliente</a></li>
        <li class="nav-item"><a class="nav-link" href="#filas" data-bs-toggle="tab">Filas</a></li>
        <li class="nav-item"><a class="nav-link" href="#historico" data-bs-toggle="tab">Histórico</a></li>
        <li class="nav-item"><a class="nav-link" href="#relatorios" data-bs-toggle="tab">Relatórios</a></li>
    </ul>
    <div class="tab-content">
        <div id="adicionar" class="tab-pane fade show active">
            <h2>Adicionar Cliente</h2>
            <form method="POST">
                <input type="text" name="nome" class="form-control mb-2" placeholder="Nome do Cliente" required>
                <select name="tipo" class="form-select mb-2">
                    <option value="prioritario">Prioritário</option>
                    <option value="regular">Regular</option>
                </select>
                <button type="submit" name="adicionarCliente" class="btn btn-primary">Adicionar</button>
            </form>
        </div>
        <div id="atender" class="tab-pane fade">
            <h2>Atender Cliente</h2>
            <form method="POST">
                <select name="tipoServico" class="form-select mb-2">
                    <option value="atendimento">Atendimento</option>
                    <option value="deposito">Depósito</option>
                </select>
                <button type="submit" name="atenderCliente" class="btn btn-success">Atender</button>
            </form>
        </div>
        <div id="filas" class="tab-pane fade">
            <h2>Filas de Espera</h2>
            <?php exibirFilas(); ?>
        </div>
        <div id="historico" class="tab-pane fade">
            <h2>Histórico de Atendimentos</h2>
            <?php exibirHistorico(); ?>
        </div>
        <div id="relatorios" class="tab-pane fade">
            <h2>Relatórios de Atendimentos</h2>
            <?php gerarRelatorios(); ?>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
