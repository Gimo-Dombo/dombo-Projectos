<?php
session_start();
if (!isset($_SESSION['usuario_id']) || $_SESSION['tipo_usuario'] !== 'proprietario') {
    header("HTTP/1.1 401 Unauthorized");
    exit();
}

// Conexão com o banco de dados
include 'database.php';

$proprietario_id = $_SESSION['usuario_id'];

// Consultar notificações do proprietário
$query = "SELECT id, mensagem, data_envio, lida, tipo
          FROM notificacoes 
          WHERE usuario_id = ? 
          ORDER BY data_envio DESC 
          LIMIT 20";

$stmt = $conn->prepare($query);
$stmt->bind_param("i", $proprietario_id);
$stmt->execute();
$result = $stmt->get_result();

// Marcar notificações como lidas
$queryUpdate = "UPDATE notificacoes SET lida = 1 WHERE usuario_id = ? AND lida = 0";
$stmtUpdate = $conn->prepare($queryUpdate);
$stmtUpdate->bind_param("i", $proprietario_id);
$stmtUpdate->execute();

if ($result->num_rows === 0) {
    echo '<div class="nenhuma-notificacao">';
    echo '<i class="fas fa-bell-slash"></i>';
    echo '<p>Nenhuma notificação encontrada</p>';
    echo '</div>';
} else {
    echo '<div class="lista-notificacoes">';
    
    while ($notificacao = $result->fetch_assoc()) {
        $classLida = $notificacao['lida'] ? 'lida' : 'nao-lida';
        $icone = '';
        
        // Definir ícone baseado no tipo de notificação
        switch ($notificacao['tipo']) {
            case 'viagem':
                $icone = 'fa-route';
                break;
            case 'pagamento':
                $icone = 'fa-money-bill-wave';
                break;
            case 'manutencao':
                $icone = 'fa-tools';
                break;
            case 'alerta':
                $icone = 'fa-exclamation-triangle';
                break;
            default:
                $icone = 'fa-bell';
        }
        
        echo '<div class="notificacao ' . $classLida . '">';
        echo '<div class="notificacao-icon">';
        echo '<i class="fas ' . $icone . '"></i>';
        echo '</div>';
        echo '<div class="notificacao-content">';
        echo '<p class="notificacao-mensagem">' . htmlspecialchars($notificacao['mensagem']) . '</p>';
        echo '<span class="notificacao-data">' . date('d/m/Y H:i', strtotime($notificacao['data_envio'])) . '</span>';
        echo '</div>';
        echo '</div>';
    }
    
    echo '</div>';
    
    // Botão para limpar notificações
    echo '<div class="notificacoes-actions">';
    echo '<button class="btn btn-remover btn-sm" onclick="limparNotificacoes()">';
    echo '<i class="fas fa-trash"></i> Limpar Todas';
    echo '</button>';
    echo '</div>';
}

$conn->close();
?>

<style>
.lista-notificacoes {
    max-height: 400px;
    overflow-y: auto;
}

.notificacao {
    display: flex;
    align-items: flex-start;
    padding: 15px;
    border-bottom: 1px solid var(--light-gray);
    transition: var(--transition);
}

.notificacao:hover {
    background-color: var(--light-gray);
}

.notificacao.nao-lida {
    background-color: rgba(26, 75, 140, 0.05);
    border-left: 4px solid var(--primary-blue);
}

.notificacao-icon {
    margin-right: 15px;
    font-size: 1.2rem;
    color: var(--primary-blue);
}

.notificacao-content {
    flex: 1;
}

.notificacao-mensagem {
    margin: 0 0 5px 0;
    color: var(--dark-gray);
    line-height: 1.4;
}

.notificacao-data {
    font-size: 0.8rem;
    color: var(--dark-gray);
}

.nenhuma-notificacao {
    text-align: center;
    padding: 40px 20px;
    color: var(--dark-gray);
}

.nenhuma-notificacao i {
    font-size: 3rem;
    margin-bottom: 15px;
    color: var(--medium-gray);
}

.nenhuma-notificacao p {
    margin: 0;
    font-size: 1.1rem;
}

.notificacoes-actions {
    padding: 15px;
    border-top: 1px solid var(--light-gray);
    text-align: center;
}
</style>

<script>
function limparNotificacoes() {
    if (confirm('Tem certeza que deseja limpar todas as notificações?')) {
        fetch('limpar_notificacoes.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Recarregar a lista de notificações
                carregarNotificacoes();
                // Atualizar o badge de notificações
                document.querySelector('.notification-badge').style.display = 'none';
            } else {
                alert('Erro ao limpar notificações: ' + data.message);
            }
        })
        .catch(error => {
            alert('Erro ao limpar notificações.');
        });
    }
}
</script>