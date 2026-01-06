<?php
include 'php/conexao.php';

$sql = "SELECT p.id, c.nome AS prato, p.categoria, p.descricao, p.preco_original, 
               p.preco_promocional, p.dias, p.acompanhantes, p.criado_em, p.imagem 
        FROM promocoes p 
        LEFT JOIN cardapio_dia c ON p.prato_id = c.id 
        ORDER BY p.criado_em DESC";

$result = $mysqli->query($sql);

if ($result->num_rows > 0) {
    while ($promo = $result->fetch_assoc()) {
        $imgPath = !empty($promo['imagem']) ? "imagens/{$promo['imagem']}" : "imagens/sem_imagem.jpg";

        echo "<div class='promo-item'>
                <img src='{$imgPath}' alt='Imagem da Promoção' width='150'><br>
                <strong>{$promo['prato']}</strong> - Categoria: {$promo['categoria']}<br>
                <em>{$promo['descricao']}</em><br>
                De <del>{$promo['preco_original']} MZN</del> por <strong>{$promo['preco_promocional']} MZN</strong><br>
                Dias: {$promo['dias']}<br>
                Acompanhantes: {$promo['acompanhantes']}<br>
                <small>Cadastro: {$promo['criado_em']}</small>
              </div>";
    }
} else {
    echo "<p>Sem promoções cadastradas.</p>";
}
?>
