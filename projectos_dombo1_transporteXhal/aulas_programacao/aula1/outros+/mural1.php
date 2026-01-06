<!DOCTYPE html>
<html lang="pt">
<head>
  <meta charset="UTF-8">
  <title>Mural de Perfis</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <style>
    /* Reset básico */
    * { box-sizing: border-box; margin: 0; padding: 0; }

    body {
      font-family: Arial, sans-serif;
      background: #e0f7e9; /* verde suave */
      color: #333;
      padding: 20px;
    }

    h1 {
      text-align: center;
      margin-bottom: 24px;
      animation: fadeInDown 0.6s ease forwards;
    }

    h2 {
      margin: 16px 0;
      color: #065f46;
      border-bottom: 2px solid #065f46;
      padding-bottom: 4px;
      animation: fadeIn 0.6s ease forwards;
    }

    .section {
      margin-bottom: 40px;
    }

    .users-container {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
      gap: 16px;
    }

    .user {
      background: #fff;
      border-radius: 8px;
      overflow: hidden;
      padding: 16px;
      box-shadow: 0 2px 6px rgba(0,0,0,0.1);
      transition: transform 0.3s ease, box-shadow 0.3s ease;
      cursor: pointer;
      opacity: 0;
      animation: fadeIn 0.6s ease forwards;
    }

    .user:hover {
      transform: translateY(-4px) scale(1.02);
      box-shadow: 0 6px 12px rgba(0,0,0,0.15);
    }

    .user p {
      margin: 6px 0;
      display: flex;
      align-items: center;
    }

    .user .label {
      font-weight: bold;
      width: 120px;
      flex-shrink: 0;
      color: #065f46;
    }

    /* Animações */
    @keyframes fadeIn {
      to { opacity: 1; }
    }
    @keyframes fadeInDown {
      from { opacity: 0; transform: translateY(-20px); }
      to   { opacity: 1; transform: translateY(0); }
    }

    /* Responsividade adicional */
    @media (max-width: 600px) {
      .user .label { width: 100px; font-size: 0.9rem; }
    }
  </style>
</head>
<body>
  <h1>Mural de Perfis</h1>

  <?php
  include 'php/conexao.php';
  $roles = [
    'patrao'               => 'Patrão',
    'administrador'        => 'Administrador',
    'gerente'              => 'Gerente',
    'funcionario-plus'     => 'Funcionário‑Plus',
    'funcionario-balcao'   => 'Funcionário‑Balcão',
    'funcionario-interacao'=> 'Funcionário‑Interação'
  ];
  foreach ($roles as $key => $label):
    $res = $mysqli->query("SELECT * FROM usuarios WHERE cargo='$key'");
    if ($res && $res->num_rows > 0):
  ?>
  <div class="section">
    <h2><?= htmlspecialchars($label) ?></h2>
    <div class="users-container">
      <?php while ($u = $res->fetch_assoc()):
        // calcula idade
        if (!empty($u['data_nascimento']) && $u['data_nascimento'] !== '0000-00-00') {
            $dob   = new DateTime($u['data_nascimento']);
            $today = new DateTime();
            $idade = $dob->diff($today)->y;
        } else {
            $idade = '-';
        }
      ?>
      <div class="user">
        <p><span class="label">Nome:</span> <?= htmlspecialchars($u['nome']) ?></p>
        <p><span class="label">Email:</span> <?= htmlspecialchars($u['email']) ?></p>
        <p><span class="label">Idade:</span> <?= $idade ?></p>
        <p><span class="label">Nascimento:</span>
          <?= !empty($u['data_nascimento'])
                ? date('d/m/Y', strtotime($u['data_nascimento']))
                : '-' ?>
        </p>
        <p><span class="label">Bairro:</span> <?= htmlspecialchars($u['bairro'] ?? '-') ?></p>
        <p><span class="label">Celular:</span> <?= htmlspecialchars($u['celular'] ?? '-') ?></p>
        <p><span class="label">Turno:</span> <?= htmlspecialchars($u['turno'] ?? '-') ?></p>
        <p><span class="label">Desde:</span> <?= date('d/m/Y', strtotime($u['data_admissao'] ?? '')) ?></p>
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
