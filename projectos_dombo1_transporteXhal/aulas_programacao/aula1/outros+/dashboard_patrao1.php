<?php
session_start();
include 'php/conexao.php';
//include 'acesso.php';
//verificar_acesso(['patrao']);

// Carregar configurações atuais
$res = $mysqli->query("SELECT * FROM config_sistema LIMIT 1");
$config = $res->fetch_assoc() ?: [
  'valor_hora_extra'=>50,
  'entrada'=>'07:30','saida'=>'17:00',
  'manha_inicio'=>'07:30','manha_fim'=>'12:00',
  'tarde_inicio'=>'12:01','tarde_fim'=>'16:30'
];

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
  header("Location: dashboard.php");
  exit;
}
?>
<!DOCTYPE html>
<html lang="pt">
<head><meta charset="UTF-8"><title>Patrão Dashboard</title>
<link rel="stylesheet" href="estilo7b.css">
<script src="https://unpkg.com/lucide@latest"></script>
<script>
  lucide.createIcons();
</script>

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
    <a href="php2/estoque3.html"><i class="lucide lucide-box"></i> Produtos</a>
    <a href="dashboard_patrao.php"><i class="lucide lucide-file-bar-chart"></i> Relatórios</a>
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
  <!-- Aqui vai seu conteúdo existente: forms, tabelas, etc -->
</div>

  <h1>Bem‐vindo, Patrão</h1>

  <h2>Configurações de Jornada</h2>
  <form method="post">
    <label>Valor 30min Extra (MZN):
      <input type="number" name="valor_hora_extra" step="0.01"
             value="<?=$config['valor_hora_extra']?>">
    </label>
<div class="D">
    <div class="D1">
    <fieldset>
      <legend>Horário Segunda–Sexta</legend>
      <label>Entrada: <input type="time" name="entrada" value="<?=$config['entrada']?>"></label>
      <label>Saída:   <input type="time" name="saida"   value="<?=$config['saida']?>"></label>
    </fieldset>
    </div>

   <div class="D2">
    <fieldset>
      <legend>Meio Período Manhã</legend>
      <label>Início: <input type="time" name="manha_inicio" value="<?=$config['manha_inicio']?>"></label>
      <label>Fim:    <input type="time" name="manha_fim"    value="<?=$config['manha_fim']?>"></label>
    </fieldset>
    </div>

    <div class="D3">
    <fieldset>
      <legend>Meio Período Tarde</legend>
      <label>Início: <input type="time" name="tarde_inicio" value="<?=$config['tarde_inicio']?>"></label>
      <label>Fim:    <input type="time" name="tarde_fim"    value="<?=$config['tarde_fim']?>"></label>
    </fieldset>
    </div>
    </div>
    <button type="submit">Salvar Configurações</button>
   
  </form>


  <h2>Registar Presença</h2>
  <!-- Aqui você pode listar funcionários e marcar presença/falta -->

  <h1>Marcar Presença/Falta</h1>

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

  const toggle = document.getElementById('themeToggle');
  toggle.addEventListener('change', () => {
    document.body.classList.toggle('dark');
  });

  setInterval(draw, 33);
</script>



</body>
</html>
