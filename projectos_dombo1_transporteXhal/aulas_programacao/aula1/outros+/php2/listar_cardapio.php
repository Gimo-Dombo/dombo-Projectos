<?php
include __DIR__ . '/../php/conexao.php'; // Adjusted path to

$res = $mysqli->query("SELECT * FROM cardapio_dia");

while ($row = $res->fetch_assoc()) {
    echo "<div style='border:1px solid #ccc;padding:10px;margin:10px;display:inline-block;width:200px;'>
            <img src='imagens/{$row['imagem']}' style='width:100%;height:150px;object-fit:cover;'><br>
            <strong>{$row['nome']}</strong><br>
            Categoria: {$row['categoria']}<br>
            Preço: {$row['preco']} MZN
          </div>";
}
?>
