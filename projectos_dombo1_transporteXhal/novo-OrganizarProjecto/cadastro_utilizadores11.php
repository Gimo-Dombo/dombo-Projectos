<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Captura os dados do formulário
    $tipo_usuario = $_POST['tipo_usuario'];
    $nome = $_POST['nome'];
    $nome_utilizador = $_POST['nome_utilizador'];
    $email = $_POST['email'];
    $data_nascimento = $_POST['data_nascimento'];
    $genero = $_POST['genero'];
    $pais = $_POST['pais'];
    $provincia = $_POST['provincia'];
    $cidade = $_POST['cidade'];
    $posto_administrativo = $_POST['posto_administrativo'];
    $distrito_municipal = $_POST['distrito_municipal'];
    $bairro = $_POST['bairro'];
    $senha = $_POST['senha'];

    // Aqui você pode adicionar a lógica para salvar os dados no banco de dados
    // Exemplo: inserir os dados em uma tabela de usuários

    // Redirecionar para uma página de sucesso ou exibir uma mensagem
    echo "Cadastro realizado com sucesso!";
}
?>