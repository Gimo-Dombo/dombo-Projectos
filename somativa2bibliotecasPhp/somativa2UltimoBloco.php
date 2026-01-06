
  
  <?php
// Arrays para as filas e o histórico
$filas = [
    "prioritaria" => [],
    "regular" => []
];
$historico = [];

// Função para adicionar clientes às filas
function adicionarCliente($nome, $tipo) {
    global $filas;
    if ($tipo == "prioritaria") {
        $filas["prioritaria"][] = $nome;
    } else {
        $filas["regular"][] = $nome;
    }
    echo "Cliente $nome adicionado à fila $tipo.<br>";
}

// Função para exibir as filas
function exibirFilas() {
    global $filas;
    echo "<h2>Fila Prioritária:</h2>";
    echo empty($filas["prioritaria"]) ? "Nenhum cliente na fila prioritária.<br>" : implode(", ", $filas["prioritaria"]) . "<br>";

    echo "<h2>Fila Regular:</h2>";
    echo empty($filas["regular"]) ? "Nenhum cliente na fila regular.<br>" : implode(", ", $filas["regular"]) . "<br>";
}

// Função para atender o próximo cliente
function atenderProximoCliente($tipoServico) {
    global $filas, $historico;

    $clienteAtendido = null;
    
    // Atender 1 cliente prioritário, depois 2 regulares
    if (!empty($filas["prioritaria"])) {
        $clienteAtendido = array_shift($filas["prioritaria"]);
    } elseif (!empty($filas["regular"])) {
        $clienteAtendido = array_shift($filas["regular"]);
    }

    if ($clienteAtendido) {
        $dataAtendimento = date("Y-m-d H:i:s");
        $historico[] = [
            "nome" => $clienteAtendido,
            "tipoServico" => $tipoServico,
            "data" => $dataAtendimento
        ];
        echo "Atendendo cliente: $clienteAtendido ($tipoServico) em $dataAtendimento<br>";
    } else {
        echo "Não há clientes na fila.<br>";
    }
}

// Função para exibir o histórico de atendimentos
function exibirHistorico() {
    global $historico;
    echo "<h2>Histórico de Atendimentos:</h2>";
    if (empty($historico)) {
        echo "Nenhum atendimento registrado.<br>";
    } else {
        foreach ($historico as $registro) {
            echo "Cliente: {$registro['nome']}, Serviço: {$registro['tipoServico']}, Data: {$registro['data']}<br>";
        }
    }
}

// Função para gerar relatório de atendimentos
function gerarRelatorio() {
    global $historico;
    $estatisticas = [];

    foreach ($historico as $registro) {
        $tipoServico = $registro['tipoServico'];
        if (!isset($estatisticas[$tipoServico])) {
            $estatisticas[$tipoServico] = 0;
        }
        $estatisticas[$tipoServico]++;
    }

    echo "<h2>Relatório de Atendimentos:</h2>";
    foreach ($estatisticas as $servico => $quantidade) {
        echo "Serviço: $servico, Total: $quantidade<br>";
    }
}

// Menu Interativo para Simulação de Uso
function menu() {
    echo "Escolha uma opção:<br>";
    echo "1. Adicionar cliente à fila<br>";
    echo "2. Atender próximo cliente<br>";
    echo "3. Exibir filas de espera<br>";
    echo "4. Visualizar histórico de atendimentos<br>";
    echo "5. Gerar relatório de atendimentos<br>";
    echo "6. Sair<br>";
}

// Exemplo de uso do sistema
menu();
adicionarCliente("Maria", "prioritaria");
adicionarCliente("João", "regular");
adicionarCliente("Ana", "prioritaria");

echo "<br>--- Estado das Filas ---<br>";
exibirFilas();

echo "<br>--- Atendimentos ---<br>";
atenderProximoCliente("Depósito");
atenderProximoCliente("Atendimento");
atenderProximoCliente("Depósito");

echo "<br>--- Histórico de Atendimentos ---<br>";
exibirHistorico();

echo "<br>--- Relatório de Atendimentos ---<br>";
gerarRelatorio();
?>
  
  

