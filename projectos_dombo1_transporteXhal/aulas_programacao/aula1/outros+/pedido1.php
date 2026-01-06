<?php
include 'php/conexao.php';

// Verificar se os dados foram enviados corretamente
$mesa = isset($_POST['mesa']) ? $mysqli->real_escape_string($_POST['mesa']) : null;
$funcionario = isset($_POST['funcionario']) ? $mysqli->real_escape_string($_POST['funcionario']) : null;
$pratos = isset($_POST['pratos']) ? $_POST['pratos'] : [];
$bebidas = isset($_POST['bebidas']) ? $_POST['bebidas'] : [];

if (!$mesa || !$funcionario) {
    echo "Erro: Dados obrigatórios não enviados (mesa ou funcionário).";
    exit();
}

$total = 0;

// Processar pratos
if (is_array($pratos)) {
    foreach ($pratos as $id => $qtd) {
        $qtd = (int)$qtd;
        $id = (int)$id;

        if ($qtd > 0) {
            $res = $mysqli->query("SELECT * FROM cardapio_dia WHERE id = $id");
            if ($res && $row = $res->fetch_assoc()) {
                $preco = $row['preco'];
                $total += $preco * $qtd;

                $mysqli->query("INSERT INTO pedidos (mesa_nome, prato, qtd, preco_unit, funcionario, bebida) 
                                VALUES ('$mesa', '{$row['nome']}', $qtd, $preco, '$funcionario', 'prato')");
            }
        }
    }
}

// Processar bebidas
if (is_array($bebidas)) {
    foreach ($bebidas as $id => $qtd) {
        $qtd = (int)$qtd;
        $id = (int)$id;

        if ($qtd > 0) {
            $res = $mysqli->query("SELECT * FROM cardapio_bar WHERE id = $id");
            if ($res && $row = $res->fetch_assoc()) {
                $preco = $row['preco'];
                $total += $preco * $qtd;

                $mysqli->query("INSERT INTO pedidos (mesa_nome, prato, qtd, preco, funcionario, bebida) 
                                VALUES ('$mesa', '{$row['nome']}', $qtd, $preco, '$funcionario', 'bebida')");
            }
        }
    }
}

// Mostrar botão de recibo (opcional)
echo "<p>Pedido registrado. Total: <strong>$total MZN</strong></p>";
echo "<button onclick=\"window.open('recibo_mesa.php?nome=" . urlencode($mesa) . "', '_blank')\">🧾 Imprimir Recibo</button>";
?>
