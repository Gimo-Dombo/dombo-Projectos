<?php
header('Content-Type: application/json');
include 'conexao.php';

// Verifica conexão
if (!$mysqli || $mysqli->connect_error) {
    echo json_encode(["error" => "❌ Erro ao conectar ao banco de dados: " . $mysqli->connect_error]);
    exit();
}

// Executa a consulta
$sql = "SELECT id, nome, categoria, descricao, preco_original, preco_promocional, imagem FROM promocoes ORDER BY data_registro DESC";
$result = $mysqli->query($sql);

if (!$result) {
    echo json_encode(["error" => "❌ Erro ao carregar as promoções: " . $mysqli->error]);
    exit();
}

$dados = [];

while ($row = $result->fetch_assoc()) {
    $imagemBase64 = "";

    if (!empty($row['imagem'])) {
        $caminhoImagem = "../imagens/" . $row['imagem'];

        if (file_exists($caminhoImagem)) {
            $imagemBase64 = base64_encode(file_get_contents($caminhoImagem));
        }
    }

    $dados[] = [
        "id" => $row["id"],
        "nome" => htmlspecialchars($row["nome"]),
        "categoria" => htmlspecialchars($row["categoria"]),
        "descricao" => htmlspecialchars($row["descricao"]),
        "preco_original" => $row["preco_original"],
        "preco_promocional" => $row["preco_promocional"],
        "imagem" => $imagemBase64
    ];
}

echo json_encode(["sucesso" => true, "promocoes" => $dados], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);

$mysqli->close();
?>