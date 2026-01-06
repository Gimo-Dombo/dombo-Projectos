<?php
include 'php/conexao.php'; // Inclui o arquivo de conexão com o banco de dados


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $categoria = $_POST['categoria'];
    $nome = $_POST['nome'];
    $descricao = $_POST['descricao'];
  
    if (isset($_FILES['imagem']) && $_FILES['imagem']['error'] == 0) {
      $imagemBinaria = addslashes(file_get_contents($_FILES['imagem']['tmp_name']));
  
      $sql = "INSERT INTO cardapio_dia (categoria, nome, imagem, descricao) 
              VALUES ('$categoria', '$nome', '$imagemBinaria', '$descricao')";
  
      if (mysqli_query($mysqli, $sql)) {
        echo "✅ Prato adicionado com sucesso!";
      } else {
        echo "❌ Erro ao inserir prato: " . mysqli_error($mysqli);
      }
    } else {
      echo "❌ Erro no upload da imagem.";
    }
  }
  mysqli_close($mysqli);
?>
