<?php
session_start();
include 'conexao.php'; // Arquivo de conexão ao banco de dados

// Função para adicionar cliente à fila
function adicionarCliente($nome, $tipo) {
    global $conn;

    $conn->begin_transaction();   

    try {
        $sql = "INSERT INTO clientes (nome, tipo) VALUES ('$nome', '$tipo')";
        if (!$conn->query($sql)) {
            throw new Exception("Erro ao inserir cliente: " . $conn->error);
        }
        $cliente_id = $conn->insert_id;
        
        $tipo_servico = $tipo === "prioritario" ? "atendimento" : "deposito";

        $sqlFila = "INSERT INTO filas_espera (cliente_id, tipo_servico, data_entrada) VALUES ('$cliente_id', '$tipo_servico', NOW())";
        if (!$conn->query($sqlFila)) {
            throw new Exception("Erro ao inserir na fila: " . $conn->error);
        }

        $conn->commit();
        echo "Cliente adicionado com sucesso.";
    } catch (Exception $e) {
        $conn->rollback();
        echo "Erro ao adicionar cliente: " . $e->getMessage();
    }
}

// Função para registrar atendimento no histórico
function registrarAtendimento($cliente_id, $tipo_servico) {
    global $conn;

    try {
        $sql = "INSERT INTO historico_atendimentos (cliente_id, tipo_servico, data_atendimento) VALUES ('$cliente_id', '$tipo_servico', NOW())";
        if (!$conn->query($sql)) {
            throw new Exception("Erro ao registrar atendimento: " . $conn->error);
        }

        gerarRelatorio($tipo_servico);
    } catch (Exception $e) {
        echo "Erro ao registrar atendimento: " . $e->getMessage();
    }
}

// Função para gerar ou atualizar o relatório de atendimentos
function gerarRelatorio($tipo_servico) {
    global $conn;

    try {
        $sql = "SELECT total_atendimentos FROM relatorios WHERE tipo_servico = '$tipo_servico'";
        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
            $sqlUpdate = "UPDATE relatorios SET total_atendimentos = total_atendimentos + 1 WHERE tipo_servico = '$tipo_servico'";
            if (!$conn->query($sqlUpdate)) {
                throw new Exception("Erro ao atualizar relatório: " . $conn->error);
            }
        } else {
            $sqlInsert = "INSERT INTO relatorios (tipo_servico, data_relatorio, total_atendimentos) VALUES ('$tipo_servico', NOW(), 1)";
            if (!$conn->query($sqlInsert)) {
                throw new Exception("Erro ao inserir relatório: " . $conn->error);
            }
        }
    } catch (Exception $e) {
        echo "Erro ao gerar relatório: " . $e->getMessage();
    }
}

// Função para atender cliente
function atenderCliente($tipo_servico) {
    global $conn;

    try {
        // Cliente prioritário
        $sqlPrioritario = "SELECT c.id, c.nome FROM clientes c JOIN filas_espera f ON c.id = f.cliente_id WHERE c.tipo = 'prioritario' ORDER BY f.data_entrada LIMIT 1";
        $resultPrioritario = $conn->query($sqlPrioritario);
        
        if ($resultPrioritario->num_rows > 0) {
            $cliente = $resultPrioritario->fetch_assoc();
            registrarAtendimento($cliente['id'], $tipo_servico);

            $sqlRemove = "DELETE FROM filas_espera WHERE cliente_id = '{$cliente['id']}'";
            if (!$conn->query($sqlRemove)) {
                throw new Exception("Erro ao remover cliente da fila: " . $conn->error);
            }

            echo "Cliente " . htmlspecialchars($cliente['nome']) . " (Prioritário) atendido.<br>";
        }

        // Clientes regulares
        $sqlRegulares = "SELECT c.id, c.nome FROM clientes c JOIN filas_espera f ON c.id = f.cliente_id WHERE c.tipo = 'regular' ORDER BY f.data_entrada LIMIT 2";
        $resultRegulares = $conn->query($sqlRegulares);

        while ($cliente = $resultRegulares->fetch_assoc()) {
            registrarAtendimento($cliente['id'], $tipo_servico);

            $sqlRemove = "DELETE FROM filas_espera WHERE cliente_id = '{$cliente['id']}'";
            if (!$conn->query($sqlRemove)) {
                throw new Exception("Erro ao remover cliente da fila: " . $conn->error);
            }

            echo "Cliente " . htmlspecialchars($cliente['nome']) . " (Regular) atendido.<br>";
        }

    } catch (Exception $e) {
        echo "Erro ao atender cliente: " . $e->getMessage();
    }
}

// Funções para exibir filas e histórico permanecem similares, mas devem utilizar `htmlspecialchars` ao exibir os dados.
?>
