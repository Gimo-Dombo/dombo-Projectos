<?php include 'php/conexao.php'; ?>
<!DOCTYPE html>
<html lang="pt">
<head>
  <meta charset="UTF-8">
  <title>Mural de Perfis</title>
  <link rel="stylesheet" href="estilo7b.css">
  <style>
    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background: #e0f2e9;
      margin: 0;
      padding: 20px;
    }

    h1 {
      text-align: center;
      color: #14532d;
      margin-bottom: 40px;
    }

    .section {
      margin-bottom: 50px;
    }

    .section h2 {
      color: #166534;
      margin-bottom: 20px;
      text-align: center;
    }

    .users-container {
      display: flex;
      flex-wrap: wrap;
      justify-content: center;
      gap: 16px;
    }

    .user {
      flex: 1 1 calc(33.333% - 32px);
      background: #ffffff;
      border-radius: 10px;
      padding: 20px;
      margin: 10px 0;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
      transition: transform 0.3s ease, box-shadow 0.3s ease;
      opacity: 0;
      animation: fadeIn 0.5s ease forwards;
      animation-delay: 0.1s;
      cursor: pointer;
    }

    .user:hover {
      transform: translateY(-5px);
      box-shadow: 0 6px 16px rgba(0, 0, 0, 0.15);
    }

    .user p {
      margin: 6px 0;
      color: #1b1b1b;
    }

    .user strong {
      color: #14532d;
    }

    @media (max-width: 900px) {
      .user {
        flex: 1 1 calc(50% - 32px);
      }
    }

    @media (max-width: 600px) {
      .user {
        flex: 1 1 100%;
      }
    }

    @keyframes fadeIn {
      to {
        opacity: 1;
      }
    }
  </style>
</head>
<body>
  <h1>Mural de Perfis</h1>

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
          // Cálculo da idade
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
  ?>
</body>
</html>
