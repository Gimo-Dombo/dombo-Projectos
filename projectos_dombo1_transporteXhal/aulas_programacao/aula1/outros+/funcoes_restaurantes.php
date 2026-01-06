<?php
// funcoes_restaurante.php

function obterEstatisticasRestaurante($mysqli) {
    $estatisticas = [
        'total_produtos' => 0,
        'total_vendas' => 0,
        'total_funcionarios' => 0,
        'receita_total' => 0,
        'pedidos_hoje' => 0,
        'faturamento' => 0
    ];

    // Total de produtos no cardápio
    $query1 = "SELECT COUNT(*) AS total_produtos FROM cardapio_dia";
    $res1 = $mysqli->query($query1);
    if ($res1) {
        $estatisticas['total_produtos'] = $res1->fetch_assoc()['total_produtos'];
    }

    // Total de vendas
    $query2 = "SELECT COUNT(*) AS total_vendas FROM vendas";
    $res2 = $mysqli->query($query2);
    if ($res2) {
        $estatisticas['total_vendas'] = $res2->fetch_assoc()['total_vendas'];
    }

    // Total de funcionários
    $query3 = "SELECT COUNT(*) AS total_funcionarios FROM usuarios";
    $res3 = $mysqli->query($query3);
    if ($res3) {
        $estatisticas['total_funcionarios'] = $res3->fetch_assoc()['total_funcionarios'];
    }

    // Total de receitas
    $query4 = "SELECT SUM(valor_total) AS receita_total FROM vendas";
    $res4 = $mysqli->query($query4);
    if ($res4) {
        $estatisticas['receita_total'] = $res4->fetch_assoc()['receita_total'] ?? 0;
    }

    // Pedidos hoje (added from second version)
    $query5 = "SELECT COUNT(*) AS pedidos_hoje FROM pedidos WHERE DATE(data_pedido) = CURDATE()";
    $res5 = $mysqli->query($query5);
    if ($res5) {
        $estatisticas['pedidos_hoje'] = $res5->fetch_assoc()['pedidos_hoje'];
    }

    // Faturamento hoje (added from second version)
    $query6 = "SELECT SUM(valor_total) AS faturamento FROM pedidos WHERE DATE(data_pedido) = CURDATE()";
    $res6 = $mysqli->query($query6);
    if ($res6) {
        $estatisticas['faturamento'] = $res6->fetch_assoc()['faturamento'] ?? 0;
    }

    return $estatisticas;
}

function obterPedidosPendentes($mysqli) {
    $pedidos = [];

    // Verifica se a tabela 'pedidos' existe
    $res_check = $mysqli->query("SHOW TABLES LIKE 'pedidos'");
    if ($res_check && $res_check->num_rows > 0) {
        $sql = "SELECT p.id, p.produto_id, p.quantidade, p.status, p.data_pedido, c.nome 
                FROM pedidos p
                JOIN cardapio_dia c ON p.produto_id = c.id
                WHERE p.status = 'pendente'
                ORDER BY p.data_pedido DESC";
                
        $res = $mysqli->query($sql);
        if ($res) {
            while ($row = $res->fetch_assoc()) {
                $pedidos[] = $row;
            }
        }
    }

    return $pedidos;
}

function verificarEstoqueBaixo($mysqli, $limiteMinimo = 5) {
    $estoqueBaixo = [];

    // Verifica se a tabela cardapio_dia tem uma coluna de estoque
    $res_check = $mysqli->query("SHOW COLUMNS FROM cardapio_dia LIKE 'estoque'");
    if ($res_check && $res_check->num_rows > 0) {
        $sql = "SELECT id, nome, estoque FROM cardapio_dia WHERE estoque <= $limiteMinimo";
        $res = $mysqli->query($sql);
        if ($res) {
            while ($row = $res->fetch_assoc()) {
                $estoqueBaixo[] = $row;
            }
        }
    }

    return $estoqueBaixo;
}


?>