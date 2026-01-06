<?php
session_start();
include 'php/conexao.php';
include 'acesso.php';
include 'funcoes_logs.php';

// Ensure the registrarLog function is defined
if (!function_exists('registrarLog')) {
    function registrarLog($userId, $message) {
        global $mysqli;
        $userId = (int)$userId;
        $message = $mysqli->real_escape_string($message);
        $mysqli->query("INSERT INTO logs (user_id, mensagem, data_hora) VALUES ($userId, '$message', NOW())");
    }
}

verificar_acesso(['gerente', 'funcionario-plus']);

$uid = (int)$_SESSION['usuario_id'];
$user = $mysqli->query("SELECT * FROM usuarios WHERE id=$uid")->fetch_assoc();

// Alterar cargo
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['alterar_cargo'])) {
    $id_funcionario = (int)$_POST['id_funcionario'];
    $novo_cargo = $_POST['novo_cargo'];

    if (in_array($novo_cargo, ['funcionario', 'funcionario-plus', 'gerente', 'funcionario-balcao'])) {
        $novo_cargo_esc = $mysqli->real_escape_string($novo_cargo);
        $mysqli->query("UPDATE usuarios SET cargo = '$novo_cargo_esc' WHERE id = $id_funcionario");
        registrarLog($uid, "Alterou cargo do funcionário ID $id_funcionario para $novo_cargo_esc");
        echo "<script>location.reload();</script>";
    }
}

// Modo plus
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['modo_plus'])) {
    $id_funcionario = (int)$_POST['id_funcionario'];
    $modo_plus = (int)$_POST['modo_plus'];

    $resultado = $mysqli->query("UPDATE usuarios SET modo_plus = $modo_plus WHERE id = $id_funcionario");
    registrarLog($uid, "Alterou modo_plus do funcionário ID $id_funcionario para $modo_plus");
    echo json_encode([
        'status' => $resultado ? 'sucesso' : 'erro',
        'mensagem' => $resultado ? 'Status atualizado com sucesso.' : 'Erro ao atualizar.'
    ]);
    exit;
}

// Atualizar perfil (AJAX)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['nome']) && isset($_POST['telefone']) && isset($_POST['residencia'])) {
    $nome = $mysqli->real_escape_string($_POST['nome']);
    $telefone = $mysqli->real_escape_string($_POST['telefone']);
    $residencia = $mysqli->real_escape_string($_POST['residencia']);

    $update = $mysqli->query("UPDATE usuarios SET nome='$nome', telefone='$telefone', residencia='$residencia' WHERE id=$uid");

    if ($update) {
        registrarLog($uid, "Atualizou perfil.");
        echo "Perfil atualizado com sucesso.";
    } else {
        echo "Erro ao atualizar perfil.";
    }
    exit;
}

// Atualizar senha (AJAX)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['senha_atual']) && isset($_POST['nova_senha']) && isset($_POST['confirma'])) {
    $senha_atual = $_POST['senha_atual'];
    $nova_senha = $_POST['nova_senha'];
    $confirma = $_POST['confirma'];

    if ($nova_senha !== $confirma) {
        echo "Nova senha e confirmação não coincidem.";
        exit;
    }

    $user_atual = $mysqli->query("SELECT senha FROM usuarios WHERE id = $uid")->fetch_assoc();
    if (!password_verify($senha_atual, $user_atual['senha'])) {
        echo "Senha atual incorreta.";
        exit;
    }

    $nova_hash = password_hash($nova_senha, PASSWORD_DEFAULT);
    $update = $mysqli->query("UPDATE usuarios SET senha='$nova_hash' WHERE id=$uid");

    if ($update) {
        registrarLog($uid, "Atualizou senha.");
        echo "Senha alterada com sucesso.";
    } else {
        echo "Erro ao alterar senha.";
    }
    exit;
}

// Editar funcionário (AJAX)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id']) && isset($_POST['nome']) && isset($_POST['email']) && isset($_POST['telefone']) && isset($_POST['cargo'])) {
    $id = (int)$_POST['id'];
    $nome = $mysqli->real_escape_string($_POST['nome']);
    $email = $mysqli->real_escape_string($_POST['email']);
    $telefone = $mysqli->real_escape_string($_POST['telefone']);
    $cargo = $mysqli->real_escape_string($_POST['cargo']);

    $update = $mysqli->query("UPDATE usuarios SET nome='$nome', email='$email', telefone='$telefone', cargo='$cargo' WHERE id=$id");

    if ($update) {
        registrarLog($uid, "Editou dados do funcionário ID $id.");
        echo "Funcionário atualizado com sucesso.";
    } else {
        echo "Erro ao atualizar funcionário.";
    }
    exit;
}

// Consultar jornada (filtro AJAX)
if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['nome'])) {
    $nome = $mysqli->real_escape_string($_GET['nome']);
    $cargo = $mysqli->real_escape_string($_GET['cargo']);

    $where = "WHERE 1";
    if (!empty($nome)) {
        $where .= " AND nome LIKE '%$nome%'";
    }
    if (!empty($cargo)) {
        $where .= " AND cargo = '$cargo'";
    }

    $result = $mysqli->query("SELECT id, nome, cargo FROM usuarios $where");

    if ($result->num_rows > 0) {
        while ($func = $result->fetch_assoc()) {
            echo "<div><strong>" . htmlspecialchars($func['nome']) . "</strong> - " . htmlspecialchars($func['cargo']) . "</div>";
        }
    } else {
        echo "Nenhum funcionário encontrado.";
    }
    exit;
}

// Cadastrar mesa
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['nome_mesa']) && isset($_POST['numero_mesa'])) {
    $nome_mesa = $mysqli->real_escape_string($_POST['nome_mesa']);
    $numero_mesa = (int)$_POST['numero_mesa'];

    $insert = $mysqli->query("INSERT INTO mesas (nome_mesa, numero_mesa) VALUES ('$nome_mesa', $numero_mesa)");

    if ($insert) {
        registrarLog($uid, "Cadastrou nova mesa: $nome_mesa ($numero_mesa).");
        echo "Mesa cadastrada com sucesso.";
    } else {
        echo "Erro ao cadastrar mesa.";
    }
    exit;
}

$logs = buscarLogs($mysqli);
$lista_funcionarios = $mysqli->query("SELECT id, nome, cargo FROM usuarios WHERE cargo NOT IN ('gerente','patrao')");
if (!$lista_funcionarios) {
    die("Erro na consulta: " . $mysqli->error);
}
?>

  <div class="container">
    <h2>Bem-vindo ao Painel de Controle</h2>
    <p>Gerencie os funcionários, produtos e relatórios do restaurante.</p>
    <p>Você está logado como: <?= htmlspecialchars($user['nome']) ?> (<?= htmlspecialchars($user['cargo']) ?>)</p>
    <p>Data e Hora: <?= date('d/m/Y H:i:s') ?></p>
    <p>Último Login: <?= htmlspecialchars($user['ultimo_login']) ?></p>
    <p>Atividades Recentes:</p>
    <ul>
      <?php foreach ($logs as $log): ?>
        <li><?= htmlspecialchars($log['acao']) ?> em <?= htmlspecialchars($log['data_hora']) ?></li>
      <?php endforeach; ?>
    </ul>
    <p> <a href="mural5.php">Acessar </a></p>
    </div>
    <div class="main-content">
    <h1>Olá, Gerente <?= htmlspecialchars($user['nome']) ?></h1>
    <h2>Definir Promoção</h2>
    <form id="formPromocao" enctype="multipart/form-data">
      <label>Prato principal:</label>
      <select name="prato_principal" required>
        <option value="">Selecione</option>
        <?php
        $resultado = $mysqli->query("SELECT id, nome FROM produtos");
        while ($row = $resultado->fetch_assoc()) {
          echo "<option value='{$row['id']}'>{$row['nome']}</option>";
        }
        ?>
      </select><br><br>

      <label>Promoção:</label>
      <input type="text" name="promocao" required><br><br>

      <button type="submit">Definir Promoção</button>
    </form>
    <br><br>
    <h2>Gerenciar Funcionários</h2>
    <p>Selecione um funcionário para ver detalhes da jornada de trabalho.</p>
    <form method="POST" action="gerenciar_funcionarios.php">
      <label for="funcionario">Funcionário:</label>
      <select id="funcionario" name="funcionario" required>
        <option value="">Selecione</option>
        <?php
        $resultado = $mysqli->query("SELECT id, nome FROM usuarios WHERE cargo NOT IN ('gerente', 'patrao')");
        while ($row = $resultado->fetch_assoc()) {
          echo "<option value='{$row['id']}'>{$row['nome']}</option>";
        }
        ?>
      </select><br><br>
      <button type="submit">Consultar</button>
    </form>
    <div id="info-jornada"></div>
    <br><br>
    <h2>Gerenciar Funcionários</h2>
    <p>Selecione um funcionário para alterar o cargo.</p>
    <form method="POST" action="gerenciar_funcionarios.php">
      <label for="funcionario">Funcionário:</label>
      <select id="funcionario" name="funcionario" required>
        <option value="">Selecione</option>
        <?php
        $resultado = $mysqli->query("SELECT id, nome FROM usuarios WHERE cargo NOT IN ('gerente', 'patrao')");
        while ($row = $resultado->fetch_assoc()) {
          echo "<option value='{$row['id']}'>{$row['nome']}</option>";
        }
        ?>
      </select><br><br>
      <button type="submit">Consultar</button>
    </form>
    <div id="info-jornada"></div>
    <br><br>