<?php
require 'conexao.php';

if ($_GET['acao'] == 'listarFila') {
    $conexao = conectarBanco();
    $sql = "SELECT C.Nome, C.Tipo, F.TipoServico, F.DataEntradaFila
            FROM FilasEspera F
            JOIN Clientes C ON F.Cliente_ID = C.ID
            ORDER BY C.Tipo, F.DataEntradaFila";
    $resultado = $conexao->query($sql);

    $dados = [];
    while ($linha = $resultado->fetch_assoc()) {
        $dados[] = $linha;
    }
    echo json_encode($dados);
}

if ($_GET['acao'] == 'buscarHistorico') {
    $cliente_id = $_GET['cliente_id'];
    $conexao = conectarBanco();
    $sql = "SELECT TipoServico, DataAtendimento
            FROM HistoricoAtendimentos
            WHERE Cliente_ID = $cliente_id";
    $resultado = $conexao->query($sql);

    $dados = [];
    while ($linha = $resultado->fetch_assoc()) {
        $dados[] = $linha;
    }
    echo json_encode($dados);
}

if ($_GET['acao'] == 'estatisticas') {
    $conexao = conectarBanco();
    $sql = "SELECT TipoServico, COUNT(*) AS Total
            FROM HistoricoAtendimentos
            GROUP BY TipoServico";
    $resultado = $conexao->query($sql);

    $dados = [];
    while ($linha = $resultado->fetch_assoc()) {
        $dados[] = $linha;
    }
    echo json_encode($dados);
}
?>