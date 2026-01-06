<?php

// Gestao de Permissoes em php e sql 

// check_permissin.php

function check_permission($utilizador_id, $permission) {
    global $conexao;
    $sql = "SELECT COUNT(*) as count FROM utilizador_permicoes WHERE utilizador_id = $utilizador_id AND permissao = '$permission'";
    $result = $conexao ->query($sql);
    $row = $result->fetch_assoc();
    return $row['count'] > 0;
}

// uso 
if (check_permission($_SESSION['utilizador_id'], 'view_dashboard')) {
    echo "Tens acesso ao dasboard";
} else {
    echo "Acesso negado.";
}

// Armazenado dados criptografados 

$dados = "Dados sensiveis";
$dados_criptografados = openssl_encrypt($dados, 'aes-256-cbc', $dados_criptografados, 0, $iv);

$sql = "INSERT INTO sensitive_data (data) VALUES ('$dados_criptografados')";
$conexao->query($sql);



?>