<?php
include("bancoDadosConect.php");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Verificar se os dados necessários foram enviados
    if (isset($_POST['utilizador_id'], $_POST['acao'])) {
        $utilizador_id = (int)$_POST['utilizador_id']; // Garantir que é um número inteiro
        $acao = $_POST['acao'];

        // Validar ações permitidas
        if (in_array($acao, ['ativar', 'desativar', 'remover'])) {
            // Definir a consulta com base na ação
            if ($acao === 'ativar') {
                $sql = "UPDATE utilizadores SET ativo = 1 WHERE id = $utilizador_id";
            } elseif ($acao === 'desativar') {
                $sql = "UPDATE utilizadores SET ativo = 0 WHERE id = $utilizador_id";
            } elseif ($acao === 'remover') {
                $sql = "DELETE FROM utilizadores WHERE id = $utilizador_id";
            }

            // Executar a consulta e verificar o resultado
            if ($mysqli->query($sql) === TRUE) {
                echo "Ação executada com sucesso.";
            } else {
                echo "Erro ao executar a ação: " . $mysqli->error;
            }
        } else {
            echo "Ação inválida.";
        }
    } else {
        echo "Dados insuficientes.";
    }
} else {
    echo "Método não permitido.";
}
?>