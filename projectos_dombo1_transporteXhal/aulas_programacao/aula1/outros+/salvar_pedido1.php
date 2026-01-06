<?php
include 'php/conexao.php'; // Inclui o arquivo de conexão com o banco de dados

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $mesas = json_decode($_POST["dados_pedido"], true);

    foreach ($mesas as $mesaKey => $pedidos) {
        foreach ($pedidos as $p) {
            $nome_mesa = $mysqli->real_escape_string($p["nome_mesa"]);
            $numero_mesa = (int)$p["numero_mesa"];
            $prato = $mysqli->real_escape_string($p["prato"]);
            $bebida = $mysqli->real_escape_string($p["bebida"]);
            $preco = floatval($p["preco"]);

            $sql = "INSERT INTO pedidos (mesa_nome, mesa_numero, prato, bebida, preco)
                    VALUES ('$nome_mesa', $numero_mesa, '$prato', '$bebida', $preco)";
            $mysqli->query($sql);
        }
    }

    echo "Todos os pedidos foram registrados por mesa!";
} else {
    echo "Método inválido.";
}
?>

