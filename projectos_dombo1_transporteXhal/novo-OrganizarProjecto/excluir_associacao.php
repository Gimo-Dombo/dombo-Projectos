<?php
session_start();
include 'database.php';

// Verificar se o usuário está logado como proprietário
if (!isset($_SESSION['tipo_usuario']) || $_SESSION['tipo_usuario'] !== 'proprietario') {
    header('Location: login22.php');
    exit();
}

if (isset($_GET['motorista_id']) && isset($_GET['viatura_id'])) {
    $motorista_id = intval($_GET['motorista_id']);
    $viatura_id = intval($_GET['viatura_id']);
    
    try {
        // Iniciar transação
        $conn->begin_transaction();
        
        // 1. Remover motorista da viatura
        $sql_viatura = "UPDATE viaturas SET motorista_id = NULL WHERE id = ? AND motorista_id = ?";
        $stmt_viatura = $conn->prepare($sql_viatura);
        $stmt_viatura->bind_param("ii", $viatura_id, $motorista_id);
        $stmt_viatura->execute();
        
        // 2. Remover registro da tabela motoristas
        $sql_motorista = "DELETE FROM motoristas WHERE usuario_id = ? AND viatura_id = ?";
        $stmt_motorista = $conn->prepare($sql_motorista);
        $stmt_motorista->bind_param("ii", $motorista_id, $viatura_id);
        $stmt_motorista->execute();
        
        // 3. Registrar a atividade
        $usuario_id = $_SESSION['user_id'];
        $descricao = "Remoção de associação: Motorista ID $motorista_id, Viatura ID $viatura_id";
        $sql_atividade = "INSERT INTO atividades (usuario_id, descricao, data_criacao) 
                         VALUES (?, ?, NOW())";
        $stmt_atividade = $conn->prepare($sql_atividade);
        $stmt_atividade->bind_param("is", $usuario_id, $descricao);
        $stmt_atividade->execute();
        
        // Confirmar transação
        $conn->commit();
        
        $_SESSION['mensagem'] = "Associação removida com sucesso!";
        $_SESSION['tipo_mensagem'] = "success";
        
    } catch (Exception $e) {
        // Reverter transação em caso de erro
        $conn->rollback();
        $_SESSION['mensagem'] = "Erro ao remover associação: " . $e->getMessage();
        $_SESSION['tipo_mensagem'] = "error";
    }
    
    // Redirecionar de volta para o formulário
    header('Location: cadastro_associr_motorista.php');
    exit();
} else {
    header('Location: cadastro_associr_motorista.php');
    exit();
}
?>