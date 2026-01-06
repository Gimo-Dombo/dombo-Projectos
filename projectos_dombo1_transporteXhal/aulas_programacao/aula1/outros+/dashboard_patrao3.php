<?php
session_start();
include 'php/conexao.php';
include 'acesso.php';
//verificar_acesso(['patrao']);

// Carregar configurações atuais
$res = $mysqli->query("SELECT * FROM config_sistema LIMIT 1");
$config = $res->fetch_assoc() ?: [
  'valor_hora_extra'=>50,
  'entrada'=>'07:30','saida'=>'17:00',
  'manha_inicio'=>'07:30','manha_fim'=>'12:00',
  'tarde_inicio'=>'12:01','tarde_fim'=>'16:30'
];

// Processamento de seleção de funcionário/gerente e exibição das informações
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['funcionario_id'])) {
    $funcionario_id = $_POST['funcionario_id'];
    $res = $mysqli->query("SELECT * FROM usuarios WHERE id = $funcionario_id");
    $funcionario = $res->fetch_assoc();

    // Calcular dados
    $horas_trabalhadas_mes = calcularHorasTrabalhadas($funcionario_id, 'mes');
    $horas_trabalhadas_6meses = calcularHorasTrabalhadas($funcionario_id, '6meses');
    $horas_trabalhadas_ano = calcularHorasTrabalhadas($funcionario_id, 'ano');
    $periodo_probatorio = calcularPeriodoProbatorio($funcionario['data_admissao']);
}

// Funções de cálculo
function calcularHorasTrabalhadas($funcionario_id, $periodo) {
    global $mysqli;
    $hoje = date('Y-m-d');
    
    // Consulta de horas trabalhadas dependendo do período
    if ($periodo == 'mes') {
        $data_inicio = date('Y-m-01');
        $data_fim = $hoje;
    } elseif ($periodo == '6meses') {
        $data_inicio = date('Y-m-d', strtotime('-6 months'));
        $data_fim = $hoje;
    } else { // ano
        $data_inicio = date('Y-01-01');
        $data_fim = $hoje;
    }

    $res = $mysqli->query("
        SELECT SUM(TIMESTAMPDIFF(HOUR, entrada, saida)) AS horas_trabalhadas
        FROM registos_horas
        WHERE usuario_id = $funcionario_id
        AND data BETWEEN '$data_inicio' AND '$data_fim'
    ");
    $row = $res->fetch_assoc();
    return $row['horas_trabalhadas'] ?? 0;
}



function calcularPeriodoProbatorio($data_admissao) {
    if (!$data_admissao) return false;

    try {
        $data_admissao = new DateTime($data_admissao);
    } catch (Exception $e) {
        return false;
    }

    $hoje = new DateTime();
    $intervalo = $hoje->diff($data_admissao);
    return ($intervalo->y < 1); // Menos de 1 ano = está em período probatório

    
}


$foto = !empty($funcionario['foto']) ? $funcionario['foto'] : 'padrao.png'; // imagem padrão
if (empty($funcionario['foto'])) {
    $foto = 'padrao.png'; // imagem padrão
} else {
    $foto = $funcionario['foto'];
}
$nome = !empty($funcionario['nome']) ? $funcionario['nome'] : 'Funcionário não encontrado'; // nome padrão
$cargo = !empty($funcionario['cargo']) ? $funcionario['cargo'] : 'Cargo não encontrado'; // cargo padrão


?>

<!DOCTYPE html>
<html lang="pt">
<head>
  <meta charset="UTF-8">
  <title>Patrão Dashboard</title>
  <link rel="stylesheet" href="estilo7b.css">
  <style>
    /* Adicione o estilo aqui */
  </style>
</head>
<body>

  <!-- Sidebar -->
  <div class="sidebar">
    <div class="logo">
      <span class="icon">🍽️</span>
      <span class="title">Sistema Patrão</span>
    </div>
    <nav>
      <a href="#">Dashboard</a>
      <a href="#">Funcionários</a>
      <a href="#">Produtos</a>
      <a href="#">Relatórios</a>
      <a href="#">Sair</a>
    </nav>
  </div>

  <!-- Conteúdo principal -->
  <div class="main-content">
    <h1>Bem-vindo, Patrão</h1>

    <!-- Seção para selecionar funcionário/gerente -->
    <h2>Atribuir Horário</h2>
    <form method="post">
      <label for="funcionario_id">Escolha o Funcionário/ Gerente:</label>
      <select name="funcionario_id" id="funcionario_id">
        <?php
        $res = $mysqli->query("SELECT id, nome FROM usuarios WHERE cargo IN ('funcionario', 'gerente')");
        while ($user = $res->fetch_assoc()) {
          echo "<option value='{$user['id']}'>{$user['nome']}</option>";
        }
        ?>
      </select>
        <label for="horario">Escolha o Horário:</label>
        <select name="horario" id="horario">
            <option value="manha"> Manhã</option>
            <option value="tarde"> Tarde</option>
            <option value="noite"> Noite</option>
            <option value="meio-perio-manha"> Meio Periodo de Manhã </option>
            <option value="meio-perio-tarde"> Meio Periodo de Tarde </option>
            <option value="meio-perio-noite"> Meio Periodo de Noite </option>
        </select>
        <label for="dias">Escolha os Dias:</label>
        <select name="dias" id="dias">
            <option value="segunda"> Segunda </option>
            <option value="terca"> Terça </option>
            <option value="quarta"> Quarta </option>
            <option value="quinta"> Quinta </option>
            <option value="sexta"> Sexta </option>
            <option value="sabado"> Sábado </option>
            <option value="domingo"> Domingo </option>
        </select>
        <label for="data">Escolha a Data:</label>
        <input type="date" name="data" id="data" required>

        <label for="hora_entrada">Hora de Entrada:</label>
        <input type="time" name="hora_entrada" id="hora_entrada" required>

        <label for="hora_saida">Hora de Saída:</label>
        <input type="time" name="hora_saida" id="hora_saida" required>

        <label for="observacoes">Observações:</label>
        <textarea name="observacoes" id="observacoes" rows="4"></textarea><br>

        <label for="status">Status:</label>
        <select name="status" id="status">
            <option value="ativo"> Ativo </option>
            <option value="inativo"> Inativo </option>
        </select>

      <button type="submit">Selecionar</button>
      <p> <a href="mural5.php">Acessar </a></p>
    </form>

    <?php if (isset($funcionario)): ?>
    <h2>Informações do Funcionário</h2>
    <div class="funcionario-info">
    <img src="fotos/<?=$foto?>" alt="Foto de <?=$funcionario['nome']?>" />
      <p><strong>Nome:</strong> <?=$funcionario['nome']?></p>
      <p><strong>Cargo:</strong> <?=$funcionario['cargo']?></p>
      <p><strong>Entrada:</strong> <?=$config['entrada']?></p>
      <p><strong>Saída:</strong> <?=$config['saida']?></p>
      <p><strong>Horas Extras:</strong> <?=$horas_trabalhadas_mes > 160 ? $horas_trabalhadas_mes - 160 : 0 ?> horas</p>
      <p><strong>Dias Trabalhados (Mês):</strong> <?=$horas_trabalhadas_mes / 8?></p>
      <p><strong>Dias Trabalhados (6 Meses):</strong> <?=$horas_trabalhadas_6meses / 8?></p>
      <p><strong>Dias Trabalhados (Ano):</strong> <?=$horas_trabalhadas_ano / 8?></p>
      <p><strong>Período Probatório:</strong> <?= $periodo_probatorio ? 'Sim' : 'Não' ?></p>
    </div>
    <?php endif; ?>

  </div>

</body>
</html>
