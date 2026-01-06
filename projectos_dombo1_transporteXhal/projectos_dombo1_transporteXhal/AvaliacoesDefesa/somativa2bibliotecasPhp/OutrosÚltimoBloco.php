<!DOCTYPE html>

<html>
<head>
  <meta http-equiv="CONTENT-TYPE" content="text/html; charset=UTF-8">
  <title>Hello, World!</title>
</head>
<body>
  <h1>
    Hello, World!
  </h1>
  
  <?php
// Classe Cliente
class Cliente {
    public $nome;
    public $tipo;

    public function __construct($nome, $tipo) {
        $this->nome = $nome;
        $this->tipo = $tipo;
    }
}

// Classe SistemaAtendimento
class SistemaAtendimento {
    private $filas;
    private $historico;

    public function __construct() {
        $this->filas = [
            "prioritaria" => [],
            "regular" => []
        ];
        $this->historico = [];
    }

    // Função para adicionar cliente à fila
    public function adicionarCliente($nome, $tipo) {
        if (empty($nome)) {
            echo "Nome do cliente não pode ser vazio.<br>";
            return;
        }
        if ($tipo != "prioritaria" && $tipo != "regular") {
            echo "Tipo de fila inválido. Use 'prioritaria' ou 'regular'.<br>";
            return;
        }

        $cliente = new Cliente($nome, $tipo);
        $this->filas[$tipo][] = $cliente;
        echo "Cliente {$cliente->nome} adicionado à fila {$cliente->tipo}.<br>";
    }

    // Função para exibir as filas
    public function exibirFilas() {
        echo "<h2>Fila Prioritária:</h2>";
        if (empty($this->filas["prioritaria"])) {
            echo "Nenhum cliente na fila prioritária.<br>";
        } else {
            foreach ($this->filas["prioritaria"] as $cliente) {
                echo $cliente->nome . "<br>";
            }
        }

        echo "<h2>Fila Regular:</h2>";
        if (empty($this->filas["regular"])) {
            echo "Nenhum cliente na fila regular.<br>";
        } else {
            foreach ($this->filas["regular"] as $cliente) {
                echo $cliente->nome . "<br>";
            }
        }
    }

    // Função para atender clientes seguindo a ordem de prioridade
    public function atenderClientes($tipoServico) {
        $contadorRegular = 0;

        // Atende 1 prioritário, depois 2 regulares
        if (!empty($this->filas["prioritaria"])) {
            $clienteAtendido = array_shift($this->filas["prioritaria"]);
            $this->registrarAtendimento($clienteAtendido, $tipoServico);
        } else {
            echo "Nenhum cliente na fila prioritária.<br>";
        }

        // Atende até 2 clientes da fila regular
        while ($contadorRegular < 2 && !empty($this->filas["regular"])) {
            $clienteAtendido = array_shift($this->filas["regular"]);
            $this->registrarAtendimento($clienteAtendido, $tipoServico);
            $contadorRegular++;
        }

        if ($contadorRegular == 0 && empty($this->filas["prioritaria"])) {
            echo "Nenhum cliente na fila para atendimento.<br>";
        }
    }

    // Função para registrar atendimento no histórico
    private function registrarAtendimento($cliente, $tipoServico) {
        $dataAtendimento = date("Y-m-d H:i:s");
        $this->historico[] = [
            "nome" => $cliente->nome,
            "tipoServico" => $tipoServico,
            "data" => $dataAtendimento
        ];
        echo "Atendendo cliente: {$cliente->nome} ({$tipoServico}) em {$dataAtendimento}<br>";
    }

    // Função para exibir o histórico de atendimentos
    public function exibirHistorico() {
        echo "<h2>Histórico de Atendimentos:</h2>";
        if (empty($this->historico)) {
            echo "Nenhum atendimento registrado.<br>";
        } else {
            foreach ($this->historico as $registro) {
                echo "Cliente: {$registro['nome']}, Serviço: {$registro['tipoServico']}, Data: {$registro['data']}<br>";
            }
        }
    }

    // Função para gerar relatório de atendimentos
    public function gerarRelatorio() {
        $estatisticas = [];

        foreach ($this->historico as $registro) {
            $tipoServico = $registro['tipoServico'];
            if (!isset($estatisticas[$tipoServico])) {
                $estatisticas[$tipoServico] = 0;
            }
            $estatisticas[$tipoServico]++;
        }

        echo "<h2>Relatório de Atendimentos:</h2>";
        if (empty($estatisticas)) {
            echo "Nenhum atendimento realizado.<br>";
        } else {
            foreach ($estatisticas as $servico => $quantidade) {
                echo "Serviço: $servico, Total: $quantidade<br>";
            }
        }
    }

    // Função para exibir resumo de estatísticas
    public function exibirEstatisticas() {
        $totalPrioritaria = count($this->filas["prioritaria"]);
        $totalRegular = count($this->filas["regular"]);
        echo "<h2>Estatísticas Gerais:</h2>";
        echo "Clientes na fila prioritária: $totalPrioritaria<br>";
        echo "Clientes na fila regular: $totalRegular<br>";
        echo "Total de atendimentos realizados: " . count($this->historico) . "<br>";
    }
}

// Exemplo de uso do sistema
$sistema = new SistemaAtendimento();
$sistema->adicionarCliente("Maria", "prioritaria");
$sistema->adicionarCliente("João", "regular");
$sistema->adicionarCliente("Ana", "prioritaria");
$sistema->adicionarCliente("Carlos", "regular");

echo "<br>--- Estado das Filas ---<br>";
$sistema->exibirFilas();

echo "<br>--- Atendimentos ---<br>";
$sistema->atenderClientes("Depósito");
$sistema->atenderClientes("Atendimento");

echo "<br>--- Histórico de Atendimentos ---<br>";
$sistema->exibirHistorico();

echo "<br>--- Relatório de Atendimentos ---<br>";
$sistema->gerarRelatorio();

echo "<br>--- Estatísticas Gerais ---<br>";
$sistema->exibirEstatisticas();
?>
  
  
</body>
</html>
