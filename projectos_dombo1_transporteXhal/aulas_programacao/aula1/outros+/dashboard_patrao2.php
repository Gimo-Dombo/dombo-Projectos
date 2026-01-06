<?php
session_start();
include 'php/conexao.php';
include 'acesso.php';
verificar_acesso(['patrao']);

// Obter dados do usuário logado
$uid = (int)$_SESSION['usuario_id'];
$res = $mysqli->query("SELECT * FROM usuarios WHERE id = $uid");
$user = $res->fetch_assoc();

// Função para calcular horas trabalhadas no formato hh:mm
function calcularHorasTrabalhadas($entrada, $saida) {
    $entrada = new DateTime($entrada);
    $saida = new DateTime($saida);
    $intervalo = $entrada->diff($saida);
    return $intervalo->format('%H:%I');
}

// Função para verificar período probatório (90 dias)
function calcularPeriodoProbatorio($dataAdmissao) {
    if (!$dataAdmissao) return false;
    $dataAdmissao = new DateTime($dataAdmissao);
    $hoje = new DateTime();
    $intervalo = $dataAdmissao->diff($hoje);
    return $intervalo->days <= 90;
}

// Estatísticas básicas
$estatisticas = [
  'dias_presentes' => 0,
  'horas_totais' => 0,
  'horas_extra' => 0,
  'dias_falta' => 0,
  'dias_atraso' => 0
];

// Carregar configuração do sistema (ou valores padrão)
$res = $mysqli->query("SELECT * FROM config_sistema LIMIT 1");
$mes_atual = date('m');
$ano_atual = date('Y');

$sql_faltas = "
    SELECT u.nome, COUNT(*) AS total_faltas
    FROM presencas p
    JOIN usuarios u ON p.funcionario_id = u.id
    WHERE p.status = 'falta'
    AND MONTH(p.data) = $mes_atual AND YEAR(p.data) = $ano_atual
    GROUP BY p.funcionario_id
    HAVING total_faltas >= 3
";

$res_faltas = $mysqli->query($sql_faltas);
$funcionarios_faltas = [];
while ($row = $res_faltas->fetch_assoc()) {
    $funcionarios_faltas[] = [
        'nome' => $row['nome'],
        'total_faltas' => $row['total_faltas']
    ];
}




if (isset($funcionario_id)) {
  $res_pres = $mysqli->query("
      SELECT * FROM presencas 
      WHERE funcionario_id = $funcionario_id 
      AND MONTH(data) = MONTH(CURRENT_DATE())
      AND YEAR(data) = YEAR(CURRENT_DATE())
  ");
  
  while ($p = $res_pres->fetch_assoc()) {
      if ($p['hora_entrada'] && $p['hora_saida']) {
          $entrada = new DateTime($p['hora_entrada']);
          $saida = new DateTime($p['hora_saida']);
          $interval = $entrada->diff($saida);
          $horas = $interval->h + $interval->i / 60;
          $estatisticas['horas_totais'] += $horas;

          if ($horas > 9) $estatisticas['horas_extra'] += ($horas - 9);
          $estatisticas['dias_presentes']++;
      } else {
          if ($p['tipo'] == 'falta') $estatisticas['dias_falta']++;
          if ($p['tipo'] == 'atraso') $estatisticas['dias_atraso']++;
      }
  }
}


// Carregar configuração do sistema (ou valores padrão)
$res = $mysqli->query("SELECT * FROM config_sistema LIMIT 1");
$config = $res->fetch_assoc() ?: [
    'valor_hora_extra' => 50,
    'entrada' => '07:30', 'saida' => '17:00',
    'manha_inicio' => '07:30', 'manha_fim' => '12:00',
    'tarde_inicio' => '12:01', 'tarde_fim' => '16:30'
];

// Inicializar variáveis
$funcionario = null;
$horas_trabalhadas_mes = '';
$horas_trabalhadas_6meses = '';
$horas_trabalhadas_ano = '';
$periodo_probatorio = false;

// Processar seleção de funcionário para exibição
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['funcionario_id'])) {
    $funcionario_id = (int) $_POST['funcionario_id'];
    $res = $mysqli->query("SELECT * FROM usuarios WHERE id = $funcionario_id");
    $funcionario = $res->fetch_assoc();

    if ($funcionario) {
        // Aqui seria ideal calcular com base em registros de presença reais
        $horas_trabalhadas_mes = calcularHorasTrabalhadas($config['entrada'], $config['saida']);
        $horas_trabalhadas_6meses = $horas_trabalhadas_mes; // Substituir com cálculo real
        $horas_trabalhadas_ano = $horas_trabalhadas_mes;    // Substituir com cálculo real
        $periodo_probatorio = calcularPeriodoProbatorio($funcionario['data_admissao'] ?? null);
    }
}

// Processar envio de configurações do sistema
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['salvar_config'])) {
    $vhe = isset($_POST['valor_hora_extra']) ? (float) $_POST['valor_hora_extra'] : 50;
    $ent = $mysqli->real_escape_string($_POST['entrada'] ?? $config['entrada']);
    $sai = $mysqli->real_escape_string($_POST['saida'] ?? $config['saida']);
    $mi  = $mysqli->real_escape_string($_POST['manha_inicio'] ?? $config['manha_inicio']);
    $mf  = $mysqli->real_escape_string($_POST['manha_fim'] ?? $config['manha_fim']);
    $ti  = $mysqli->real_escape_string($_POST['tarde_inicio'] ?? $config['tarde_inicio']);
    $tf  = $mysqli->real_escape_string($_POST['tarde_fim'] ?? $config['tarde_fim']);

    $res_conf = $mysqli->query("SELECT id FROM config_sistema LIMIT 1");

    if ($res_conf->num_rows > 0) {
        $mysqli->query("
            UPDATE config_sistema SET
                valor_hora_extra = $vhe,
                entrada = '$ent', saida = '$sai',
                manha_inicio = '$mi', manha_fim = '$mf',
                tarde_inicio = '$ti', tarde_fim = '$tf'
        ");
    } else {
        $mysqli->query("
            INSERT INTO config_sistema 
                (valor_hora_extra, entrada, saida, manha_inicio, manha_fim, tarde_inicio, tarde_fim)
            VALUES 
                ($vhe, '$ent', '$sai', '$mi', '$mf', '$ti', '$tf')
        ");
    }

    header("Location: dashboard_patrao2.php?status=config_salva");
    exit;
}
?>

<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - Patrão</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(to bottom, #f0f4f8, #d9e2ec);
            margin: 0; padding: 0;
        }
        .container {
            max-width: 1000px;
            margin: auto;
            padding: 2rem;
        }
        h1, h2 {
            color: #333;
        }
        form {
            background: white;
            padding: 1rem;
            margin-bottom: 2rem;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0,0,0,0.05);
        }
        label {
            display: block;
            margin-top: 1rem;
            font-weight: bold;
        }
        input, select {
            width: 100%;
            padding: 0.6rem;
            border: 1px solid #ccc;
            border-radius: 6px;
            margin-top: 0.3rem;
        }
        button {
            margin-top: 1rem;
            padding: 0.7rem 1.5rem;
            background: #007BFF;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }
        button:hover {
            background: #0056b3;
        }
        .info-box {
            padding: 1rem;
            background: #eef;
            border-radius: 6px;
            margin-bottom: 1rem;
        }
    </style>
</head>
<body>
<div class="container">
    <h1>Bem-vindo, <?= htmlspecialchars($user['nome']) ?>!</h1>

    <!-- Selecionar Funcionário -->
    <form method="POST">
        <h2>Selecionar Funcionário</h2>
        <label for="funcionario_id">Funcionário:</label>
        <select name="funcionario_id" id="funcionario_id" required>
            <option value="">-- Escolha um funcionário --</option>
            <?php
            $res_func = $mysqli->query("SELECT id, nome, cargo FROM usuarios WHERE cargo IN ('gerente','funcionario-plus','funcionario-balcao','funcionario-interacao')");
            while ($f = $res_func->fetch_assoc()) {
                $selected = isset($funcionario['id']) && $funcionario['id'] == $f['id'] ? 'selected' : '';
                echo "<option value='{$f['id']}' $selected>{$f['nome']} ({$f['cargo']})</option>";
            }
            ?>
        </select>
        <button type="submit">Visualizar Dados</button>
    </form>

    <!-- Dados do Funcionário Selecionado -->
    <?php if ($funcionario): ?>
        <div class="info-box">
            <h2>Dados do Funcionário</h2>
            <p><strong>Nome:</strong> <?= htmlspecialchars($funcionario['nome']) ?></p>
            <p><strong>Cargo:</strong> <?= htmlspecialchars($funcionario['cargo']) ?></p>
            <p><strong>Horas Trabalhadas no Mês:</strong> <?= $horas_trabalhadas_mes ?></p>
            <p><strong>Horas Trabalhadas em 6 Meses:</strong> <?= $horas_trabalhadas_6meses ?></p>
            <p><strong>Horas Trabalhadas no Ano:</strong> <?= $horas_trabalhadas_ano ?></p>
            <p><strong>Período Probatório:</strong> <?= $periodo_probatorio ? 'SIM' : 'NÃO' ?></p>
        </div>
    <?php endif; ?>

    <!-- Configuração de Jornada -->
    <form method="POST">
        <h2>Configurações de Jornada</h2>

        <label for="entrada">Entrada:</label>
        <input type="time" name="entrada" id="entrada" value="<?= $config['entrada'] ?>">

        <label for="saida">Saída:</label>
        <input type="time" name="saida" id="saida" value="<?= $config['saida'] ?>">

        <label for="manha_inicio">Início Manhã:</label>
        <input type="time" name="manha_inicio" id="manha_inicio" value="<?= $config['manha_inicio'] ?>">

        <label for="manha_fim">Fim Manhã:</label>
        <input type="time" name="manha_fim" id="manha_fim" value="<?= $config['manha_fim'] ?>">

        <label for="tarde_inicio">Início Tarde:</label>
        <input type="time" name="tarde_inicio" id="tarde_inicio" value="<?= $config['tarde_inicio'] ?>">

        <label for="tarde_fim">Fim Tarde:</label>
        <input type="time" name="tarde_fim" id="tarde_fim" value="<?= $config['tarde_fim'] ?>">

        <label for="valor_hora_extra">Valor Hora Extra (MT):</label>
        <input type="number" step="0.01" name="valor_hora_extra" id="valor_hora_extra" value="<?= $config['valor_hora_extra'] ?>">

        <button type="submit" name="salvar_config">Salvar Configurações</button>
    </form>
</div>

<?php if (isset($funcionario)): ?>
    <div class="info-box">
        <h2>Estatísticas do Mês Atual</h2>
        <p><strong>Dias Presentes:</strong> <?= $estatisticas['dias_presentes'] ?></p>
        <p><strong>Total de Horas Trabalhadas:</strong> <?= round($estatisticas['horas_totais'], 2) ?> h</p>
        <p><strong>Horas Extras:</strong> <?= round($estatisticas['horas_extra'], 2) ?> h</p>
        <p><strong>Faltas:</strong> <?= $estatisticas['dias_falta'] ?></p>
        <p><strong>Atrasos:</strong> <?= $estatisticas['dias_atraso'] ?></p>
    </div>
<?php endif; ?>

<div class="alertas">
    <h3>⚠️ Funcionários com 3 ou mais faltas este mês</h3>
    
        <?php while($f = $res_faltas->fetch_assoc()): ?>
            <li><strong><?= $f['nome'] ?></strong> - <?= $f['total_faltas'] ?> faltas</li>
        <?php endwhile; ?>
    </ul>
</div>

<div id="modalJornada" style="display:none;" class="modal">
  <div class="modal-content">
    <span class="close-modal">&times;</span>
    <div id="dadosJornada">Carregando...</div>
  </div>
</div>


</body>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$('.detalhes-jornada').on('click', function() {
    var funcionario_id = $(this).data('id');
    $('#modalJornada').show();

    $.post('consultar_jornada1.php', { id: funcionario_id }, function(data) {
        $('#dadosJornada').html(data);
    });
});

$('.close-modal').on('click', function() {
    $('#modalJornada').hide();
});
</script>

</html>
