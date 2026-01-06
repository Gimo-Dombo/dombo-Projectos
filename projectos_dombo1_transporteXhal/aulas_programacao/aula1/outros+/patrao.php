<?php
session_start();
include 'php/conexao.php';
include 'acesso.php';
//verificar_acesso(['patrao']);

// Carregar configurações atuais
$res = $mysqli->query("SELECT * FROM config_sistema LIMIT 1");
$config = $res->fetch_assoc() ?: [
  'valor_hora_extra' => 50,
  'entrada' => '07:30',
  'saida' => '17:00',
  'manha_inicio' => '07:30',
  'manha_fim' => '12:00',
  'tarde_inicio' => '12:01',
  'tarde_fim' => '16:30'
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
    $data_admissao = $funcionario['data_admissao'] ?? null;
    $periodo_probatorio = calcularPeriodoProbatorio($data_admissao);
    

    // Armazenar atribuição de horário no banco
    if (
        isset($_POST['horario'], $_POST['dias'], $_POST['data'], $_POST['hora_entrada'], $_POST['hora_saida'], $_POST['status'])
    ) {
        $horario = $mysqli->real_escape_string($_POST['horario']);
        $dias = $mysqli->real_escape_string($_POST['dias']);
        $data = $mysqli->real_escape_string($_POST['data']);
        $entrada = $mysqli->real_escape_string($_POST['hora_entrada']);
        $saida = $mysqli->real_escape_string($_POST['hora_saida']);
        $observacoes = $mysqli->real_escape_string($_POST['observacoes'] ?? '');
        $status = $mysqli->real_escape_string($_POST['status']);

        $inserir = $mysqli->query("INSERT INTO atribuicoes_horarios 
            (usuario_id, horario, dias, data, hora_entrada, hora_saida, observacoes, status) VALUES 
            ($funcionario_id, '$horario', '$dias', '$data', '$entrada', '$saida', '$observacoes', '$status')");

        if ($inserir) {
            echo "<script>alert('Horário atribuído com sucesso!');</script>";
        } else {
            echo "<script>alert('Erro ao atribuir horário!');</script>";
        }
    }
}

// Funções de cálculo
function calcularHorasTrabalhadas($funcionario_id, $periodo) {
    global $mysqli;
    $hoje = date('Y-m-d');

    if ($periodo == 'mes') {
        $data_inicio = date('Y-m-01');
    } elseif ($periodo == '6meses') {
        $data_inicio = date('Y-m-d', strtotime('-6 months'));
    } else {
        $data_inicio = date('Y-01-01');
    }

    $res = $mysqli->query("
        SELECT SUM(TIMESTAMPDIFF(HOUR, entrada, saida)) AS horas_trabalhadas
        FROM registos_horas
        WHERE usuario_id = $funcionario_id
        AND data BETWEEN '$data_inicio' AND '$hoje'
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
    return ($intervalo->y < 1);
}

$foto = !empty($funcionario['foto']) ? $funcionario['foto'] : 'padrao.png';
$nome = !empty($funcionario['nome']) ? $funcionario['nome'] : 'Funcionário não encontrado';
$cargo = !empty($funcionario['cargo']) ? $funcionario['cargo'] : 'Cargo não encontrado';
?>

<!DOCTYPE html>
<html lang="pt">
<head>
  <meta charset="UTF-8">
  <title>Patrão Dashboard</title>
  <link rel="stylesheet" href="estilo7b.css">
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
      <label for="funcionario_id">Escolha o Funcionário/Gerente:</label>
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
          <option value="manha">Manhã</option>
          <option value="tarde">Tarde</option>
          <option value="noite">Noite</option>
          <option value="meio-perio-manha">Meio Período de Manhã</option>
          <option value="meio-perio-tarde">Meio Período de Tarde</option>
          <option value="meio-perio-noite">Meio Período de Noite</option>
      </select>

      <label for="dias">Escolha os Dias:</label>
      <select name="dias" id="dias">
          <option value="segunda">Segunda</option>
          <option value="terca">Terça</option>
          <option value="quarta">Quarta</option>
          <option value="quinta">Quinta</option>
          <option value="sexta">Sexta</option>
          <option value="sabado">Sábado</option>
          <option value="domingo">Domingo</option>
      </select>

      <label for="data">Escolha a Data:</label>
      <input type="date" name="data" id="data" required>

      <label for="hora_entrada">Hora de Entrada:</label>
      <input type="time" name="hora_entrada" id="hora_entrada" required>

      <label for="hora_saida">Hora de Saída:</label>
      <input type="time" name="hora_saida" id="hora_saida" required>

      <label for="observacoes">Observações:</label>
      <textarea name="observacoes" id="observacoes" rows="4"></textarea>

      <label for="status">Status:</label>
      <select name="status" id="status">
          <option value="ativo">Ativo</option>
          <option value="inativo">Inativo</option>
      </select>

      <button type="submit">Selecionar</button>
    </form>

   <!-- <?php if (isset($funcionario)): ?>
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
   -->

   <div id="info_funcionario">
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

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function() {
    $('#funcionario_id').change(function() {
        var id = $(this).val();
        if (id) {
            $.ajax({
                url: 'buscar_funcionario.php',
                type: 'POST',
                data: {id: id},
                dataType: 'json',
                success: function(res) {
                    if (res) {
                        $('#info_funcionario').html(`
                            <h2>Informações do Funcionário</h2>
                            <div class="funcionario-info">
                              <img src="fotos/${res.foto}" alt="Foto de ${res.nome}" />
                              <p><strong>Nome:</strong> ${res.nome}</p>
                              <p><strong>Cargo:</strong> ${res.cargo}</p>
                              <!-- Você pode adicionar mais dados aqui -->
                            </div>
                        `);
                    } else {
                        $('#info_funcionario').html('<p>Nenhuma informação encontrada.</p>');
                    }
                }
            });
        }
    });
});
</script>


</body>
</html>
