<?php
session_start();
include 'php/conexao.php';
//include 'acesso.php';
include 'dashboard_patrao_funcao.php';


$uid = (int)$_SESSION['usuario_id'];
$resUsuario = $mysqli->query("SELECT * FROM usuarios WHERE id=$uid");
$usuarioLogado = $resUsuario->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="pt">
<head>
  <meta charset="UTF-8">
  <title>Patrão Dashboard</title>
  <link rel="stylesheet" href="estilo7bbb2.css">
  <link rel="stylesheet" href="estilobbc.css">

  <style>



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
    <a href="mural3.php">Funcionários</a>
    <a href="dashboard_gerente111gestaoFunc.php">Gestão de Funcionários</a>
    <a href="php2/estoque3.html">Produtos</a>
    <a href="dashboard_patrao.php">Relatório de Presença</a>
    <a href="dashboard_patrao1a.php">Configurações de Jornada</a>
    <a href="dashboard_patrao2.php">Configurações de Horário</a>
    <a href="dashboard_patrao3.php">Configurações de Salário</a>
    <a href="dashboard_patrao4Beneficios.php">Configurações de Benefícios</a>
    <a href="dashboard_patrao5Ferias.php">Configurações de Férias</a>
    <a href="dashboard_patrao6Folgas.php">Configurações de Folgas</a>
    <a href="dashboard_patrao7Treinamento.php">Configurações de Treinamento</a>
    <a href="dashboard_patrao8Avaliacao.php">Configurações de Avaliação</a>
    <a href="dashboard_patrao9Promocao.php">Configurações de Promoção</a>
    <a href="dashboard_patrao10Demissao.php">Configurações de Demissão</a>
    <a href="dashboard_patrao11Recrutamento.php">Configurações de Recrutamento</a>
    <a href="dashboard_patrao12Contratacao.php">Configurações de Contratação</a>
    <a href="dashboard_patrao_resumo.php">Configurações de Desligamento</a>
    <a href="dashboard_patrao14.php">Configurações de Reintegração</a>
    <a href="dashboard_patrao15.php">Configurações de Avaliação de Desempenho</a>
    <a href="dashboard_patrao16.php">Configurações de Feedback</a>

    <a href="logout2.php">Sair</a>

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
<main class="main-content">
  <h1>Bem-vindo, Patrão <?= htmlspecialchars($usuarioLogado['nome']) ?></h1>

  <div class="container-flex">

    <!-- Formulário de Configurações de Jornada -->
    <form method="post" class="perfil-form">
      <fieldset>
        <legend>Configurações de Jornada</legend>

        <label>Valor 30min Extra (MZN):
          <input type="number" name="valor_hora_extra" step="0.01" value="<?= $config['valor_hora_extra'] ?>">
        </label>

        <fieldset>
          <legend>Horário Segunda–Sexta</legend>
          <label>Entrada: <input type="time" name="entrada" value="<?= $config['entrada'] ?>"></label>
          <label>Saída: <input type="time" name="saida" value="<?= $config['saida'] ?>"></label>
        </fieldset>

        <fieldset>
          <legend>Meio Período Manhã</legend>
          <label>Início: <input type="time" name="manha_inicio" value="<?= $config['manha_inicio'] ?>"></label>
          <label>Fim: <input type="time" name="manha_fim" value="<?= $config['manha_fim'] ?>"></label>
        </fieldset>

        <fieldset>
          <legend>Meio Período Tarde</legend>
          <label>Início: <input type="time" name="tarde_inicio" value="<?= $config['tarde_inicio'] ?>"></label>
          <label>Fim: <input type="time" name="tarde_fim" value="<?= $config['tarde_fim'] ?>"></label>
        </fieldset>

        <button type="submit">Salvar Configurações</button>
      </fieldset>
    </form>

    <!-- Formulário de Atribuição de Horário -->
    <form method="post" class="perfil-form">
      <fieldset>
        <legend>Atribuir Horário</legend>

        <label for="funcionario_id">Funcionário/Gerente:</label>
        <select name="funcionario_id" id="funcionario_id">
          <?php
          $resFuncionarios = $mysqli->query("SELECT id, nome FROM usuarios WHERE cargo IN ('funcionario-plus', 'funcionario-balcao', 'funcionario-interacao', 'gerente')");
          while ($f = $resFuncionarios->fetch_assoc()) {
            echo "<option value='{$f['id']}'>" . htmlspecialchars($f['nome']) . "</option>";
          }
          ?>
        </select>

        <label for="horario">Horário:</label>
        <select name="horario" id="horario">
          <option value="manha">Manhã</option>
          <option value="tarde">Tarde</option>
          <option value="noite">Noite</option>
          <option value="meio-perio-manha">Meio Período de Manhã</option>
          <option value="meio-perio-tarde">Meio Período de Tarde</option>
          <option value="meio-perio-noite">Meio Período de Noite</option>
        </select>

        <label for="dias">Dias:</label>
        <select name="dias" id="dias">
          <option value="segunda">Segunda</option>
          <option value="terca">Terça</option>
          <option value="quarta">Quarta</option>
          <option value="quinta">Quinta</option>
          <option value="sexta">Sexta</option>
          <option value="sabado">Sábado</option>
          <option value="domingo">Domingo</option>
        </select>

        <label for="data">Data:</label>
        <input type="date" name="data" id="data" required>

        <label for="hora_entrada">Hora Entrada:</label>
        <input type="time" name="hora_entrada" id="hora_entrada" required>

        <label for="hora_saida">Hora Saída:</label>
        <input type="time" name="hora_saida" id="hora_saida" required>

        <label for="observacoes">Observações:</label>
        <textarea name="observacoes" id="observacoes" rows="4"></textarea>

        <label for="status">Status:</label>
        <select name="status" id="status">
          <option value="ativo">Ativo</option>
          <option value="inativo">Inativo</option>
        </select>

        <button type="submit">Selecionar</button>
        <p><a href="mural5.php">Acessar</a></p>
      </fieldset>
    </form>
  </div>

  <!-- Lista de Presenças -->
  <section class="lista-funcionarios">
    <h2>Registrar Presença</h2>
    <table>
      <thead>
        <tr>
          <th>Nome</th>
          <th>Cargo</th>
          <th>Hoje</th>
          <th>Ações</th>
        </tr>
      </thead>
      <tbody>
        <?php
        $hoje = date('Y-m-d');
        $resPresencas = $mysqli->query("
          SELECT u.id, u.nome, u.cargo, p.status
          FROM usuarios u
          LEFT JOIN presencas p ON p.usuario_id = u.id AND p.data = '$hoje'
          ORDER BY FIELD(u.cargo, 
            'patrao', 'administrador', 'gerente', 
            'funcionario-plus', 'funcionario-balcao', 'funcionario-interacao'), u.nome
        ");

        while ($u = $resPresencas->fetch_assoc()):
        ?>
          <tr>
            <td><?= htmlspecialchars($u['nome']) ?></td>
            <td><?= htmlspecialchars($u['cargo']) ?></td>
            <td><?= $u['status'] ?? '<em>não marcado</em>' ?></td>
            <td>
              <form style="display:inline" action="mark_presenca.php" method="post">
                <input type="hidden" name="uid" value="<?= $u['id'] ?>">
                <input type="hidden" name="status" value="presente">
                <button class="btn">Presença</button>
              </form>
              <form style="display:inline" action="mark_presenca.php" method="post">
                <input type="hidden" name="uid" value="<?= $u['id'] ?>">
                <input type="hidden" name="status" value="falta">
                <button class="btn">Falta</button>
              </form>
            </td>
          </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  </section>

<?php if (isset($funcionario)): ?>
  <h2>Informações do Funcionário</h2>
  <div class="funcionario-info">
    <?php
    // Foto segura
    $foto_segura = isset($foto) && !empty($foto) ? htmlspecialchars($foto) : 'default.jpg';

    // Valores numéricos seguros para as horas trabalhadas
    $ht_mes = isset($horas_trabalhadas_mes) && is_numeric($horas_trabalhadas_mes) ? $horas_trabalhadas_mes : 0;
    $ht_6meses = isset($horas_trabalhadas_6meses) && is_numeric($horas_trabalhadas_6meses) ? $horas_trabalhadas_6meses : 0;
    $ht_ano = isset($horas_trabalhadas_ano) && is_numeric($horas_trabalhadas_ano) ? $horas_trabalhadas_ano : 0;

    // Evitar divisão por zero, assumir divisor 8 (horas por dia)
    $divisor = 8;
    ?>
    <img src="fotos/<?= $foto_segura ?>" alt="Foto de <?= htmlspecialchars($funcionario['nome']) ?>" />
    <p><strong>Nome:</strong> <?= htmlspecialchars($funcionario['nome']) ?></p>
    <p><strong>Cargo:</strong> <?= htmlspecialchars($funcionario['cargo']) ?></p>
    <p><strong>Entrada:</strong> <?= htmlspecialchars($config['entrada'] ?? '') ?></p>
    <p><strong>Saída:</strong> <?= htmlspecialchars($config['saida'] ?? '') ?></p>
    <p><strong>Horas Extras:</strong> <?= max(0, $ht_mes - 160) ?> horas</p>
    <p><strong>Dias Trabalhados (Mês):</strong> <?= $divisor ? round($ht_mes / $divisor, 2) : 0 ?></p>
    <p><strong>Dias Trabalhados (6 Meses):</strong> <?= $divisor ? round($ht_6meses / $divisor, 2) : 0 ?></p>
    <p><strong>Dias Trabalhados (Ano):</strong> <?= $divisor ? round($ht_ano / $divisor, 2) : 0 ?></p>
    <p><strong>Período Probatório:</strong> <?= !empty($periodo_probatorio) ? 'Sim' : 'Não' ?></p>
  </div>
<?php endif; ?>


  <h2>Funcionários - Gerente</h2>
  <div id="painel-funcionarios"></div>

  <script src="js/dashboard.js"></script>

</main>
</body>
</html>
