<?php
session_start();
include 'php/conexao.php';
include 'acesso.php';
verificar_acesso(['patrao']);
//verificar_acesso(['patrao']);


$uid = (int)$_SESSION['usuario_id'];
$res = $mysqli->query("SELECT * FROM usuarios WHERE id=$uid");
$user = $res->fetch_assoc();
// … lógica para listar funcionários, atribuir modo_gerente, etc.

// Função para calcular horas trabalhadas.
 //Retorna a diferença entre entrada e saída no formato 'hh:mm'.
 
function calcularHorasTrabalhadas($entrada, $saida) {
    $entrada = new DateTime($entrada);
    $saida = new DateTime($saida);
    $intervalo = $entrada->diff($saida);
    return $intervalo->format('%H:%I'); // Retorna a diferença no formato 'hh:mm'
}

/**
 * Função para calcular se o funcionário está no período probatório.
 * Retorna true se o funcionário está no período probatório (90 dias), caso contrário, false.
 */
function calcularPeriodoProbatorio($dataAdmissao) {
    if (!$dataAdmissao) {
        return false;
    }
    $dataAdmissao = new DateTime($dataAdmissao);
    $hoje = new DateTime();
    $intervalo = $dataAdmissao->diff($hoje);
    return $intervalo->days <= 90;
}

// Carregar configurações atuais
$res = $mysqli->query("SELECT * FROM config_sistema LIMIT 1");
$config = $res->fetch_assoc() ?: [
    'valor_hora_extra' => 50,
    'entrada' => '07:30', 'saida' => '17:00',
    'manha_inicio' => '07:30', 'manha_fim' => '12:00',
    'tarde_inicio' => '12:01', 'tarde_fim' => '16:30'
];

// Processamento de seleção de funcionário/gerente e exibição das informações
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['funcionario_id'])) {
    $funcionario_id = $_POST['funcionario_id'];
    $res = $mysqli->query("SELECT * FROM usuarios WHERE id = $funcionario_id");
    $funcionario = $res->fetch_assoc();

    // Calcular dados
    $horas_trabalhadas_mes = calcularHorasTrabalhadas($config['entrada'], $config['saida']);
    $horas_trabalhadas_6meses = calcularHorasTrabalhadas($config['entrada'], $config['saida']);
    $horas_trabalhadas_ano = calcularHorasTrabalhadas($config['entrada'], $config['saida']);
    $periodo_probatorio = calcularPeriodoProbatorio($funcionario['data_admissao'] ?? null);
}


// Salvar configurações
if ($_SERVER['REQUEST_METHOD']=='POST') {
  $vhe = (float)$_POST['valor_hora_extra'];
  $ent = $mysqli->real_escape_string($_POST['entrada']);
  $sai = $mysqli->real_escape_string($_POST['saida']);
  $mi  = $mysqli->real_escape_string($_POST['manha_inicio']);
  $mf  = $mysqli->real_escape_string($_POST['manha_fim']);
  $ti  = $mysqli->real_escape_string($_POST['tarde_inicio']);
  $tf  = $mysqli->real_escape_string($_POST['tarde_fim']);

  // upsert
  if ($config) {
    $mysqli->query("
      UPDATE config_sistema SET
        valor_hora_extra=$vhe,
        entrada='$ent', saida='$sai',
        manha_inicio='$mi', manha_fim='$mf',
        tarde_inicio='$ti', tarde_fim='$tf'
    ");
  } else {
    $mysqli->query("
      INSERT INTO config_sistema
        (valor_hora_extra,entrada,saida,manha_inicio,manha_fim,tarde_inicio,tarde_fim)
      VALUES
        ($vhe,'$ent','$sai','$mi','$mf','$ti','$tf')
    ");
  }
// Verificar configurações do sistema
$res = $mysqli->query("SELECT * FROM config_sistema LIMIT 1");
$config = $res->fetch_assoc();

// Se a configuração não estiver carregada, usar valores padrão
if (!$config) {
  $config = [
    'valor_hora_extra' => 50,
    'entrada' => '07:30',
    'saida' => '17:00',
    'manha_inicio' => '07:30',
    'manha_fim' => '12:00',
    'tarde_inicio' => '12:01',
    'tarde_fim' => '16:30'
  ];
}

// Salvar configurações
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  $vhe = isset($_POST['valor_hora_extra']) ? (float) $_POST['valor_hora_extra'] : 50;
  $ent = isset($_POST['entrada']) ? $mysqli->real_escape_string($_POST['entrada']) : $config['entrada'];
  $sai = isset($_POST['saida']) ? $mysqli->real_escape_string($_POST['saida']) : $config['saida'];
  $mi  = isset($_POST['manha_inicio']) ? $mysqli->real_escape_string($_POST['manha_inicio']) : $config['manha_inicio'];
  $mf  = isset($_POST['manha_fim']) ? $mysqli->real_escape_string($_POST['manha_fim']) : $config['manha_fim'];
  $ti  = isset($_POST['tarde_inicio']) ? $mysqli->real_escape_string($_POST['tarde_inicio']) : $config['tarde_inicio'];
  $tf  = isset($_POST['tarde_fim']) ? $mysqli->real_escape_string($_POST['tarde_fim']) : $config['tarde_fim'];

  // Atualizar ou inserir dados no banco
  if ($config) {
    $mysqli->query("
      UPDATE config_sistema SET
        valor_hora_extra = $vhe,
        entrada = '$ent', 
        saida = '$sai',
        manha_inicio = '$mi', 
        manha_fim = '$mf',
        tarde_inicio = '$ti', 
        tarde_fim = '$tf'
    ");
  } else {
    $mysqli->query("
      INSERT INTO config_sistema
        (valor_hora_extra, entrada, saida, manha_inicio, manha_fim, tarde_inicio, tarde_fim)
      VALUES
        ($vhe, '$ent', '$sai', '$mi', '$mf', '$ti', '$tf')
    ");
  }

  header("Location: dashboard.php");
  exit;
}

/**
 * Função para calcular se o funcionário está no período probatório.
 * Retorna true se o funcionário está no período probatório (90 dias), caso contrário, false.
 */
function calcularPeriodoProbatorio($dataAdmissao) {
    if (!$dataAdmissao) {
        return false;
    }
    $dataAdmissao = new DateTime($dataAdmissao);
    $hoje = new DateTime();
    $intervalo = $dataAdmissao->diff($hoje);
    return $intervalo->days <= 90;
}

// Função para calcular horas trabalhadas
function calcularHorasTrabalhadas($entrada, $saida) {
  $entrada = new DateTime($entrada);
  $saida = new DateTime($saida);
  $intervalo = $entrada->diff($saida);
  return $intervalo->format('%H:%I'); // Retorna a diferença no formato 'hh:mm'
}
  
  header("Location: dashboard.php");
  exit;
}
?>

<!DOCTYPE html>
<html lang="pt">
<head>
  <meta charset="UTF-8">
  <title>Patrão Dashboard</title>
  <link rel="stylesheet" href="estilo7b.css">
  <script src="https://unpkg.com/lucide@latest"></script>
  <style>
    /* Sidebar */
    .sidebar {
      position: fixed;
      left: 0;
      top: 0;
      width: 240px;
      height: 100vh;
      background: #222;
      color: #fff;
      padding: 20px;
      box-shadow: 2px 0 10px rgba(0,0,0,0.5);
      display: flex;
      flex-direction: column;
      justify-content: space-between;
      z-index: 1000;
      transition: background 0.4s;
    }

    .sidebar .logo {
      display: flex;
      align-items: center;
      font-size: 1.2em;
      font-weight: bold;
      gap: 10px;
      margin-bottom: 30px;
    }

    .sidebar nav a {
      display: flex;
      align-items: center;
      gap: 10px;
      color: #ddd;
      text-decoration: none;
      padding: 12px 10px;
      border-radius: 6px;
      margin: 5px 0;
      transition: background 0.3s;
    }

    .sidebar nav a:hover {
      background: rgba(255,255,255,0.1);
      color: #fff;
    }

    .theme-toggle {
      display: flex;
      align-items: center;
      gap: 10px;
    }

    /* Toggle switch */
    .switch {
      position: relative;
      display: inline-block;
      width: 45px;
      height: 22px;
    }

    .switch input { display: none; }

    .slider {
      position: absolute;
      cursor: pointer;
      background-color: #ccc;
      border-radius: 22px;
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      transition: .4s;
    }

    .slider:before {
      content: "";
      position: absolute;
      height: 18px;
      width: 18px;
      border-radius: 50%;
      left: 2px;
      bottom: 2px;
      background-color: white;
      transition: .4s;
    }

    .switch input:checked + .slider {
      background-color: #4caf50;
    }

    .switch input:checked + .slider:before {
      transform: translateX(22px);
    }

    /* Conteúdo principal deslocado */
    .main-content {
      margin-left: 260px;
      padding: 20px;
      transition: background 0.4s;
    }

    /* Modo escuro */
    body.dark {
      background: #1a1a1a;
      color: #eee;
    }

    body.dark .sidebar {
      background: #111;
    }

    body.dark .main-content {
      background: #1a1a1a;
    }

    body.dark input,
    body.dark button {
      background: #2c2c2c;
      color: #fff;
    }

    body.dark table {
      background: rgba(255,255,255,0.05);
    }

    @media (max-width: 768px) {
      .sidebar {
        width: 100%;
        height: auto;
        position: relative;
        flex-direction: row;
        flex-wrap: wrap;
        padding: 10px;
      }

      .main-content {
        margin-left: 0;
      }

      .sidebar nav {
        display: flex;
        flex-wrap: wrap;
        justify-content: space-around;
      }

      .sidebar nav a {
        flex: 1 1 30%;
        justify-content: center;
        font-size: 0.9em;
      }
    }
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
      <a href="#"><i class="lucide lucide-home"></i> Dashboard</a>
      <a href="#"><i class="lucide lucide-users"></i> Funcionários</a>
      <a href="#"><i class="lucide lucide-box"></i> Produtos</a>
      <a href="#"><i class="lucide lucide-file-bar-chart"></i> Relatórios</a>
      <a href="#"><i class="lucide lucide-log-out"></i> Sair</a>
    </nav>
    <div class="theme-toggle">
      <label class="switch">
        <input type="checkbox" id="themeToggle">
        <span class="slider"></span>
      </label>
      <span>Tema Escuro</span>
    </div>
  </div>

  <!-- Conteúdo principal -->
  <div class="main-content">
    <h1>Bem-vindo, Patrão <?=$user['nome']?> </h1>

    <h2>Configurações de Jornada</h2>
    <form method="post">
      <label>Valor 30min Extra (MZN):
        <input type="number" name="valor_hora_extra" step="0.01" value="<?=$config['valor_hora_extra']?>">
      </label>

      <fieldset>
        <legend>Horário Segunda–Sexta</legend>
        <label>Entrada: <input type="time" name="entrada" value="<?=$config['entrada']?>"></label>
        <label>Saída:   <input type="time" name="saida"   value="<?=$config['saida']?>"></label>
      </fieldset>

      <fieldset>
        <legend>Meio Período Manhã</legend>
        <label>Início: <input type="time" name="manha_inicio" value="<?=$config['manha_inicio']?>"></label>
        <label>Fim:    <input type="time" name="manha_fim"    value="<?=$config['manha_fim']?>"></label>
      </fieldset>

      <fieldset>
        <legend>Meio Período Tarde</legend>
        <label>Início: <input type="time" name="tarde_inicio" value="<?=$config['tarde_inicio']?>"></label>
        <label>Fim:    <input type="time" name="tarde_fim"    value="<?=$config['tarde_fim']?>"></label>
      </fieldset>

      <button type="submit">Salvar Configurações</button>
    </form>

    <h2>Registrar Presença</h2>
    <!-- Aqui você pode listar funcionários e marcar presença/falta -->
    <table>
      <thead>
        <tr>
          <th>Nome</th><th>Cargo</th><th>Hoje</th><th>Ações</th>
        </tr>
      </thead>
      <tbody>
        <?php
        $hoje = date('Y-m-d');
        $res = $mysqli->query("
          SELECT u.id,u.nome,u.cargo,
                 p.status
            FROM usuarios u
            LEFT JOIN presencas p
              ON p.usuario_id=u.id AND p.data='$hoje'
           ORDER BY FIELD(u.cargo,
             'patrao','administrador','gerente','funcionario-plus','funcionario-balcao','funcionario-interacao'),u.nome
        ");
        while($u = $res->fetch_assoc()):
        ?>
        <tr>
          <td><?=htmlspecialchars($u['nome'])?></td>
          <td><?=htmlspecialchars($u['cargo'])?></td>
          <td><?= $u['status'] ?? '<em>não marcado</em>' ?></td>
          <td>
            <form style="display:inline" action="mark_presenca.php" method="post">
              <input type="hidden" name="uid" value="<?=$u['id']?>">
              <input type="hidden" name="status" value="presente">
              <button class="btn">Presença</button>
            </form>
            <form style="display:inline" action="mark_presenca.php" method="post">
              <input type="hidden" name="uid" value="<?=$u['id']?>">
              <input type="hidden" name="status" value="falta">
              <button class="btn">Falta</button>
            </form>
          </td>
        </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  </div>

  <div class="main-content">
    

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
      <button type="submit">Selecionar</button>
    </form>

    <?php if (isset($funcionario)): ?>
    <h2>Informações do Funcionário</h2>
    <div class="funcionario-info">
      <img src="fotos/<?=$funcionario['foto']?>" alt="Foto de <?=$funcionario['nome']?>" />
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

  <div id="info-jornada" class="info-jornada"></div>
  <p> <a href="mural5.php">Acessar </a></p>


 
<!-- Insira antes de fechar a tag <body> -->
<canvas id="bgEffect"></canvas>
<script>
  const canvas = document.getElementById('bgEffect');
  const ctx = canvas.getContext('2d');
  canvas.width = window.innerWidth;
  canvas.height = window.innerHeight;

  let particles = [];
  for(let i = 0; i < 60; i++) {
    particles.push({
      x: Math.random() * canvas.width,
      y: Math.random() * canvas.height,
      r: Math.random() * 2 + 1,
      d: Math.random() * 50
    });
  }

  function draw() {
    ctx.clearRect(0, 0, canvas.width, canvas.height);
    ctx.fillStyle = "#ffffff44";
    for(let i = 0; i < particles.length; i++) {
      let p = particles[i];
      ctx.beginPath();
      ctx.arc(p.x, p.y, p.r, 0, Math.PI * 2, true);
      ctx.fill();
    }
    update();
  }

  let angle = 0;
  function update() {
    angle += 0.01;
    for(let i = 0; i < particles.length; i++) {
      let p = particles[i];
      p.y += Math.cos(angle + p.d) + 1;
      p.x += Math.sin(angle) * 0.5;

      if(p.y > canvas.height) {
        p.y = 0;
        p.x = Math.random() * canvas.width;
      }
    }
  }

  // Tema escuro
  const toggle = document.getElementById('themeToggle');
    toggle.addEventListener('change', () => {
      document.body.classList.toggle('dark');
    });
    
    lucide.createIcons();

  setInterval(draw, 33);

  $("#funcionario").on("change", function () {
    var id_funcionario = $(this).val();

    $.ajax({
        url: "buscar_jornada.php",
        type: "POST",
        data: { id_funcionario: id_funcionario },
        dataType: "json",
        success: function (data) {
            if (data.erro) {
                $("#info-jornada").html("<p>" + data.erro + "</p>");
            } else {
                let periodo = data.em_periodo_probatorio == 1 
                    ? `<p><b>Período Probatório:</b> de ${data.inicio_probatorio} até ${data.fim_probatorio}</p>` 
                    : `<p>Funcionário já efetivo.</p>`;

                $("#info-jornada").html(`
                    <p><b>Entrada:</b> ${data.entrada}</p>
                    <p><b>Saída:</b> ${data.saida}</p>
                    <p><b>Total de horas:</b> ${data.horas_trabalho}</p>
                    ${periodo}
                `);
            }
        }
    });
});

</script>



</body>
</html>
