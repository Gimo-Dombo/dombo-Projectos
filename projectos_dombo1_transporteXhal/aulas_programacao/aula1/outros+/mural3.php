<!DOCTYPE html>
<html lang="pt">
<head>
  <meta charset="UTF-8">
  <title>Mural de Perfis</title>
  <style>
    /* Fundo animado com gradiente */
    body {
      margin: 0;
      padding: 0;
      font-family: 'Segoe UI', sans-serif;
      background: linear-gradient(135deg, #1e3c72, #2a5298, #1e3c72);
      background-size: 400% 400%;
      color: #fff;
      animation: gradientBG 20s ease infinite;
    }

    @keyframes gradientBG {
      0% { background-position: 0% 50%; }
      50% { background-position: 100% 50%; }
      100% { background-position: 0% 50%; }
    }

    h1, h2 {
      text-align: center;
      color: #ffffff;
      text-shadow: 1px 1px 6px rgba(0,0,0,0.7);
      margin-bottom: 20px;
    }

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

    .main-content {
      margin-left: 260px;
      padding: 20px;
      transition: background 0.4s;
    }

    .users-container {
      display: flex;
      flex-wrap: wrap;
      gap: 20px;
      justify-content: center;
    }

    .user {
      background: rgba(255,255,255,0.07);
      padding: 20px;
      border-radius: 15px;
      backdrop-filter: blur(8px);
      box-shadow: 0 0 15px rgba(0,0,0,0.4);
      width: 280px;
      transition: transform 0.4s ease, box-shadow 0.4s ease;
    }

    .user:hover {
      transform: translateY(-4px);
      box-shadow: 0 0 30px rgba(0,0,0,0.5);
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
        padding: 15px;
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

      .users-container {
        flex-direction: column;
        align-items: center;
      }
    }
  </style>
</head>
<body>

  <div class="sidebar">
    <div class="logo">Painel</div>
    <nav>
      <a href="dashboard_patrao1a.php">Início</a>
      <a href="#">Usuários</a>
      <a href="#">Configurações</a>
    </nav>
  </div>

  <div class="main-content">
    <h1>Mural de Perfis</h1>

    <?php
    include 'php/conexao.php';

    // Início da sessão e verificação de acesso
    session_start();
    if (!isset($_SESSION['usuario'])) {
      header('Location: login.html');
      exit;
    }

    if ($_SESSION['usuario']['cargo'] !== 'administrador') {
      echo "<p>Você não tem permissão para acessar esta página.</p>";
      exit;
    }

    // Dados do usuário logado
    $usuario_logado = $_SESSION['usuario'];
    $nome_usuario = htmlspecialchars($usuario_logado['nome']);
    $email_usuario = htmlspecialchars($usuario_logado['email']);
    $cargo_usuario = htmlspecialchars($usuario_logado['cargo']);
    $turno_usuario = htmlspecialchars($usuario_logado['turno']);
    $data_criacao_usuario = date('d/m/Y', strtotime($usuario_logado['data_criacao']));
    $data_nascimento_usuario = !empty($usuario_logado['data_nascimento']) ? date('d/m/Y', strtotime($usuario_logado['data_nascimento'])) : '-';
    $bairro_usuario = htmlspecialchars($usuario_logado['bairro'] ?? '-');
    $celular_usuario = htmlspecialchars($usuario_logado['celular'] ?? '-');
    ?>

    <div class="user">
      <h2>Seu Perfil</h2>
      <p><strong>Nome:</strong> <?= $nome_usuario ?></p>
      <p><strong>Email:</strong> <?= $email_usuario ?></p>
      <p><strong>Cargo:</strong> <?= $cargo_usuario ?></p>
      <p><strong>Turno:</strong> <?= $turno_usuario ?></p>
      <p><strong>Data de Criação:</strong> <?= $data_criacao_usuario ?></p>
      <p><strong>Data de Nascimento:</strong> <?= $data_nascimento_usuario ?></p>
      <p><strong>Bairro:</strong> <?= $bairro_usuario ?></p>
      <p><strong>Celular:</strong> <?= $celular_usuario ?></p>
    </div>

    <h2>Usuários Cadastrados</h2>
    <p>Lista de usuários cadastrados no sistema:</p>

    <?php
    $roles = [
      'patrao' => 'Patrão',
      'administrador' => 'Administrador',
      'gerente' => 'Gerente',
      'funcionario-plus' => 'Funcionário‑Plus',
      'funcionario-balcao' => 'Funcionário‑Balcão',
      'funcionario-interacao' => 'Funcionário‑Interação'
    ];

    foreach ($roles as $key => $label):
      $res = $mysqli->query("SELECT * FROM usuarios WHERE cargo='$key'");
      if ($res->num_rows > 0):
    ?>
        <div class="section">
          <h2><?= $label ?></h2>
          <div class="users-container">
            <?php while ($u = $res->fetch_assoc()):
              $idade = '-';
              if (!empty($u['data_nascimento'])) {
                $nascimento = new DateTime($u['data_nascimento']);
                $hoje = new DateTime();
                $idade = $hoje->diff($nascimento)->y;
              }
            ?>
              <div class="user">
                <p><strong>Nome:</strong> <?= htmlspecialchars($u['nome']) ?></p>
                <p><strong>Email:</strong> <?= htmlspecialchars($u['email']) ?></p>
                <p><strong>Idade:</strong> <?= $idade ?></p>
                <p><strong>Residência:</strong> <?= htmlspecialchars($u['bairro'] ?? '-') ?></p>
                <p><strong>Celular:</strong> <?= htmlspecialchars($u['celular'] ?? '-') ?></p>
                <p><strong>Turno:</strong> <?= htmlspecialchars($u['turno'] ?? '-') ?></p>
                <p><strong>Desde:</strong> <?= date('d/m/Y', strtotime($u['data_admissao'] ?? '')) ?></p>
              </div>
            <?php endwhile; ?>
          </div>
        </div>
    <?php
      endif;
    endforeach;
    $mysqli->close();
    ?>
  </div>

</body>
</html>
