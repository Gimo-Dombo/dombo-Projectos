<?php
include __DIR__ . '/../../php/conexao.php'; 

// Verifica se os dados foram enviados via POST
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // Verifica se todos os campos obrigatórios foram enviados
    if (
        isset($_POST['categoria'], $_POST['nome'], $_POST['descricao'], $_POST['preco'], $_FILES['imagem'])
        && !empty($_POST['categoria']) && !empty($_POST['nome']) && !empty($_POST['descricao'])
    ) {

        // Sanitização dos dados
        $categoria = mysqli_real_escape_string($mysqli, trim($_POST['categoria']));
        $nome = mysqli_real_escape_string($mysqli, trim($_POST['nome']));
        $descricao = mysqli_real_escape_string($mysqli, trim($_POST['descricao']));

        // Validação do preço
        if (!is_numeric($_POST['preco'])) {
            echo "❌ Erro: Preço inválido. Por favor, insira um número.";
            exit;
        }
        $preco = floatval($_POST['preco']);

        // Upload da imagem
        $imagem_nome = $_FILES['imagem']['name'];
        $imagem_temp = $_FILES['imagem']['tmp_name'];
        $caminho_destino = "imagens/" . basename($imagem_nome);

        // Cria o diretório se não existir
        if (!is_dir("imagens")) {
            mkdir("imagens", 0755, true);
        }

        if (move_uploaded_file($imagem_temp, $caminho_destino)) {

            // Query de inserção
            $sql = "INSERT INTO cardapio_bar (categoria, nome, preco, descricao, imagem) 
                    VALUES ('$categoria', '$nome', '$preco', '$descricao', '$imagem_nome')";

            if (mysqli_query($mysqli, $sql)) {
                echo "✅ Bebida adicionada com sucesso!";
            } else {
                echo "❌ Erro ao inserir no banco: " . mysqli_error($mysqli);
            }

        } else {
            echo "❌ Erro ao salvar a imagem. Verifique as permissões da pasta.";
        }

    } else {
        echo "❌ Erro: Todos os campos são obrigatórios.";
    }

} else {
    echo "❌ Requisição inválida.";
}
?>
