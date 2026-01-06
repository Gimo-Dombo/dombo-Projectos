<?php
require 'conexao.php'; // Inclui o arquivo de conexão com o banco de dados

// Verifica se o formulário foi enviado via POST
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $categoria = mysqli_real_escape_string($mysqli, $_POST["categoria"]);
    $nome = mysqli_real_escape_string($mysqli, $_POST["nome"]);
    $descricao = mysqli_real_escape_string($mysqli, $_POST["descricao"]);
    $origem = isset($_POST["origem"]) ? $_POST["origem"] : "dia"; // "dia" ou "bar"

    // Define a tabela correta
    $tabela = $origem === "bar" ? "cardapio_bar" : "cardapio_dia";

    // Verifica e processa o upload da imagem
    if (isset($_FILES["imagem"]) && $_FILES["imagem"]["error"] === UPLOAD_ERR_OK) {
        $imagemTmp = $_FILES["imagem"]["tmp_name"];
        $imagemNome = uniqid() . "_" . basename($_FILES["imagem"]["name"]);
        $caminhoDestino = "uploads/" . $imagemNome;

        if (!is_dir("uploads")) {
            mkdir("uploads", 0777, true);
        }

        if (move_uploaded_file($imagemTmp, $caminhoDestino)) {
            // Monta a query SQL
            $sql = "INSERT INTO $tabela (categoria, nome, descricao, imagem)
                    VALUES ('$categoria', '$nome', '$descricao', '$imagemNome')";

            if (mysqli_query($mysqli, $sql)) {
                echo "✔️ Registro inserido com sucesso!";
            } else {
                echo "❌ Erro ao inserir: " . mysqli_error($mysqli);
            }
        } else {
            echo "❌ Falha ao fazer upload da imagem.";
        }
    } else {
        echo "❌ Nenhuma imagem enviada ou ocorreu um erro no envio.";
    }
}

// Fecha a conexão
mysqli_close($mysqli);
?>
