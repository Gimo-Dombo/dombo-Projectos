<?php
// Inicialização das filas e histórico
session_start();
if (!isset($_SESSION['filaPrioritaria'])) $_SESSION['filaPrioritaria'] = [];
if (!isset($_SESSION['filaRegular'])) $_SESSION['filaRegular'] = [];
if (!isset($_SESSION['historico'])) $_SESSION['historico'] = [];
if (!isset($_SESSION['contadorAtendimento'])) $_SESSION['contadorAtendimento'] = 0;

// Variável para gerenciar o menu
$menuSelecionado = $_POST['menu'] ?? 'home';
$mensagemErro = "";

// Função para adicionar cliente à fila
function adicionarCliente() {
    global $mensagemErro;

    $nome = trim($_POST['nome'] ?? '');
    $tipo = $_POST['tipo'] ?? '';

    if ($nome && in_array($tipo, ['prioritaria', 'regular'])) {
        if ($tipo === 'prioritaria') {
            $_SESSION['filaPrioritaria'][] = $nome;
        } else {
            $_SESSION['filaRegular'][] = $nome;
        }
    } else {
        $mensagemErro = "Por favor, insira um nome válido e escolha uma fila correta.";
    }
}

// Função para atender cliente alternando entre as filas
function atenderCliente() {
    global $mensagemErro;

    $servico = $_POST['servico'] ?? '';
    $servicosValidos = ['Atendimento', 'Deposito'];

    if (!in_array($servico, $servicosValidos)) {
        $mensagemErro = "Tipo de serviço inválido. Escolha entre 'Atendimento' ou 'Deposito'.";
        return;
    }

    $clienteAtendido = null;
    $tipoFila = null;

    // Gerenciamento da ordem de atendimento (1 prioritário, depois 2 regulares)
    if ($_SESSION['contadorAtendimento'] % 3 === 0 && !empty($_SESSION['filaPrioritaria'])) {
        $clienteAtendido = array_shift($_SESSION['filaPrioritaria']);
        $tipoFila = 'Prioritária';
    } elseif (!empty($_SESSION['filaRegular'])) {
        $clienteAtendido = array_shift($_SESSION['filaRegular']);
        $tipoFila = 'Regular';
    } elseif (!empty($_SESSION['filaPrioritaria'])) {
        $clienteAtendido = array_shift($_SESSION['filaPrioritaria']);
        $tipoFila = 'Prioritária';
    } else {
        $mensagemErro = "As filas estão vazias! Adicione clientes para continuar.";
        return;
    }

    if ($clienteAtendido) {
        $_SESSION['contadorAtendimento']++;
        $_SESSION['historico'][] = [
            'nome' => $clienteAtendido,
            'tipo' => $tipoFila,
            'servico' => $servico,
            'data' => date('Y-m-d H:i:s')
        ];
    }
}

// Processa ações do formulário
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['acao']) && $_POST['acao'] === 'adicionarCliente') {
        adicionarCliente();
    } elseif (isset($_POST['acao']) && $_POST['acao'] === 'atenderCliente') {
        atenderCliente();
    } elseif (isset($_POST['acao']) && $_POST['acao'] === 'limparSistema') {
        session_destroy();
        header("Location: " . $_SERVER['PHP_SELF']);
        exit;
    }
}

// Função para gerar estatísticas de relatório
function gerarRelatorio() {
    $estatisticas = [
        'totalAtendimentos' => 0,
        'prioritarios' => 0,
        'regulares' => 0,
        'servicos' => ['Atendimento' => 0, 'Deposito' => 0] 
    ];

    foreach ($_SESSION['historico'] as $atendimento) {
        $estatisticas['totalAtendimentos']++;
        if ($atendimento['tipo'] === 'Prioritária') {
            $estatisticas['prioritarios']++;
        } elseif ($atendimento['tipo'] === 'Regular') {
            $estatisticas['regulares']++;
        }
        $estatisticas['servicos'][$atendimento['servico']]++;
    }

    return $estatisticas;
}
?>
<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema Bancário</title>
    <style>
        
       
        body {
    font-family: 'Arial', sans-serif;
    background-color: #f0f4f8;
    margin: 0;
    padding: 20px;
}

h1 {
    text-align: center;
    font-size: 2rem;
    color: #333;
}

.menu {
    text-align: center;
    margin-bottom: 30px;
}

.menu form {
    display: inline-block;
    margin: 10px;
}

.menu button {
    padding: 12px 25px;
    font-size: 18px;
    background-color: #4CAF50;
    color: white;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    transition: background-color 0.3s ease;
}

.menu button:hover {
    background-color: #45a049;
}

.content {
    background: white;
    border-radius: 10px;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
    padding: 25px;
    margin-top: 30px;
    max-width: 800px;
    margin-left: auto;
    margin-right: auto;
}

.erro {
    color: #d9534f;
    font-weight: bold;
    text-align: center;
}

input, select, button {
    padding: 12px;
    margin: 8px 0;
    font-size: 16px;
    width: 100%;
    border-radius: 5px;
    border: 1px solid #ddd;
    box-sizing: border-box;
}

input:focus, select:focus, button:focus {
    outline: none;
    border-color: #4CAF50;
}

table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 20px;
}

table, th, td {
    border: 1px solid #ddd;
}

th, td {
    padding: 12px;
    text-align: left;
}

th {
    background-color: #f4f4f4;
    color: #333;
}

tbody tr:nth-child(odd) {
    background-color: #f9f9f9;
}

tbody tr:hover {
    background-color: #f1f1f1;
}

button[type="submit"] {
    background-color: #4CAF50;
    color: white;
    border: none;
    border-radius: 5px;
    padding: 12px;
    font-size: 16px;
    cursor: pointer;
    width: 100%;
    transition: background-color 0.3s ease;
}

button[type="submit"]:hover {
    background-color: #45a049;
}

    </style>
</head>
<body>
    <h1>Sistema Bancário</h1>

    <!-- Menu de Navegação -->
    <div class="menu">
        <form method="POST"><button name="menu" value="adicionar">Adicionar Cliente</button></form>
        <form method="POST"><button name="menu" value="atender">Atender Cliente</button></form>
        <form method="POST"><button name="menu" value="filas">Exibir Filas</button></form>
        <form method="POST"><button name="menu" value="historico">Histórico de Atendimentos</button></form>
        <form method="POST"><button name="menu" value="relatorio">Relatório</button></form>
        <form method="POST"><button name="menu" value="limpar">Limpar Sistema</button></form>
    </div>

    <!-- Conteúdo -->
    <div class="content">
        <?php if ($mensagemErro): ?>
            <p class="erro"><?php echo $mensagemErro; ?></p>
        <?php endif; ?>

        <?php if ($menuSelecionado === 'adicionar'): ?>
            <h2>Adicionar Cliente à Fila</h2>
            <form method="POST">
                <input type="hidden" name="acao" value="adicionarCliente">
                <input type="text" name="nome" placeholder="Nome do Cliente" required>
                <select name="tipo" required>
                    <option value="prioritaria">Fila Prioritária</option>
                    <option value="regular">Fila Regular</option>
                </select>
                <button type="submit">Adicionar</button>
            </form>
        <?php elseif ($menuSelecionado === 'atender'): ?>
            <h2>Atender Próximo Cliente</h2>
            <form method="POST">
                <input type="hidden" name="acao" value="atenderCliente">
                <select name="servico" required>
                    <option value="Atendimento">Atendimento</option>
                    <option value="Deposito">Depósito</option>
                </select>
                <button type="submit">Atender</button>
            </form>
        <?php elseif ($menuSelecionado === 'filas'): ?>
            <h2>Filas de Espera</h2>
            <h3>Fila Prioritária</h3>
            <p><?php echo empty($_SESSION['filaPrioritaria']) ? 'Vazia' : implode(', ', $_SESSION['filaPrioritaria']); ?></p>
            <h3>Fila Regular</h3>
            <p><?php echo empty($_SESSION['filaRegular']) ? 'Vazia' : implode(', ', $_SESSION['filaRegular']); ?></p>
        <?php elseif ($menuSelecionado === 'historico'): ?>
            <h2>Histórico de Atendimentos</h2>
            <?php if (empty($_SESSION['historico'])): ?>
                <p>Nenhum atendimento realizado.</p>
            <?php else: ?>
                <table>
                    <thead>
                        <tr>
                            <th>Nome</th>
                            <th>Fila</th>
                            <th>Serviço</th>
                            <th>Data</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($_SESSION['historico'] as $atendimento): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($atendimento['nome']); ?></td>
                                <td><?php echo htmlspecialchars($atendimento['tipo']); ?></td>
                                <td><?php echo htmlspecialchars($atendimento['servico']); ?></td>
                                <td><?php echo htmlspecialchars($atendimento['data']); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        <?php elseif ($menuSelecionado === 'relatorio'): ?>
            <h2>Relatório de Atendimentos</h2>
            <?php $relatorio = gerarRelatorio(); ?>
            <p>Total de Atendimentos: <?php echo $relatorio['totalAtendimentos']; ?></p>
            <p>Clientes Prioritários Atendidos: <?php echo $relatorio['prioritarios']; ?></p>
            <p>Clientes Regulares Atendidos: <?php echo $relatorio['regulares']; ?></p>
            <h3>Serviços Realizados</h3>
            <ul>
                <li>Atendimento: <?php echo $relatorio['servicos']['Atendimento']; ?></li>
                <li>Depósito: <?php echo $relatorio['servicos']['Deposito']; ?></li>
            </ul>
        <?php elseif ($menuSelecionado === 'limpar'): ?>
            <h2>Sistema Limpo</h2>
            <form method="POST">
                <input type="hidden" name="acao" value="limparSistema">
                <button type="submit">Confirmar</button>
            </form>
        <?php else: ?>
            <h2>Bem-vindo ao Sistema Bancário</h2>
            <p>Selecione uma opção no menu acima para começar.</p>
        <?php endif; ?>
    </div>
</body>
</html>






