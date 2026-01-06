<?php
session_start();
include 'php/conexao.php';
include 'acesso.php';
include 'funcoes_logs.php';

verificar_acesso(['gerente', 'funcionario-plus']);

$uid = (int)$_SESSION['usuario_id'];
$user = $mysqli->query("SELECT * FROM usuarios WHERE id=$uid")->fetch_assoc();

// Alterar cargo
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['alterar_cargo'])) {
    $id_funcionario = (int)$_POST['id_funcionario'];
    $novo_cargo = $_POST['novo_cargo'];

    if (in_array($novo_cargo, ['funcionario', 'funcionario-plus'])) {
        $novo_cargo_esc = $mysqli->real_escape_string($novo_cargo);
        $mysqli->query("UPDATE usuarios SET cargo = '$novo_cargo_esc' WHERE id = $id_funcionario");
        echo "<script>location.reload();</script>";
    }
}

// Modo plus
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['modo_plus'])) {
    $id_funcionario = (int)$_POST['id_funcionario'];
    $modo_plus = (int)$_POST['modo_plus'];

    $resultado = $mysqli->query("UPDATE usuarios SET modo_plus = $modo_plus WHERE id = $id_funcionario");
    echo json_encode([
        'status' => $resultado ? 'sucesso' : 'erro',
        'mensagem' => $resultado ? 'Status atualizado com sucesso.' : 'Erro ao atualizar.'
    ]);
    exit;
}

$logs = buscarLogs($mysqli);
$lista_funcionarios = $mysqli->query("SELECT id, nome, cargo FROM usuarios WHERE cargo NOT IN ('gerente','patrao')");
if (!$lista_funcionarios) {
    die("Erro na consulta: " . $mysqli->error);
}
?>

<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Gerente</title>
    <link rel="stylesheet" href="estilo7b.css">
    <script src="https://unpkg.com/lucide@latest"></script>
</head>
<body>
<div class="sidebar">
    <div class="logo">
        <span class="icon">🍽️</span>
        <span class="title">Restaurante & Bar</span>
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

<div class="main-content">
    <h1>Olá, Gerente <?= htmlspecialchars($user['nome']) ?></h1>

    <section>
        <h2>Atualizar Perfil</h2>
        <form method="POST" action="atualizar_perfil.php">
            <label for="nome">Nome:</label>
            <input type="text" id="nome" name="nome" value="<?= htmlspecialchars($user['nome']) ?>" required><br><br>
            <label for="email">Email:</label>
            <input type="email" id="email" name="email" value="<?= htmlspecialchars($user['email']) ?>" required><br><br>
            <button type="submit">Atualizar</button>
        </form>
    </section>

    <form id="formPerfil">
  <input type="text" name="nome" placeholder="Seu Nome" required>
  <input type="text" name="telefone" placeholder="Telefone" required>
  <input type="text" name="residencia" placeholder="Residência" required>
  <button type="submit">Atualizar Perfil</button>
</form>

<div id="resPerfil"></div>




    <section>
        <h2>Alterar Senha</h2>
        <form method="POST" action="atualizar_senha.php">
            <label for="senha_atual">Senha Atual:</label>
            <input type="password" id="senha_atual" name="senha_atual" required><br><br>
            <label for="nova_senha">Nova Senha:</label>
            <input type="password" id="nova_senha" name="nova_senha" required><br><br>
            <button type="submit">Alterar Senha</button>
        </form>
    </section>

    <form id="formSenha">
  <input type="password" name="senha_atual" placeholder="Senha Atual" required>
  <input type="password" name="nova_senha" placeholder="Nova Senha" required>
  <input type="password" name="confirma" placeholder="Confirmar Nova Senha" required>
  <button type="submit">Atualizar Senha</button>
</form>

<div id="resSenha"></div>



    <section>
        <h2>Consultar Jornada de Trabalho</h2>
        <form method="POST" action="consultar_jornada.php">
            <label for="funcionario">Funcionário:</label>
            <select id="funcionario" name="funcionario" required>
                <option value="">Selecione</option>
                <?php while ($row = $lista_funcionarios->fetch_assoc()): ?>
                    <option value="<?= $row['id'] ?>"><?= htmlspecialchars($row['nome']) ?></option>
                <?php endwhile; ?>
            </select><br><br>
            <button type="submit">Consultar</button>
        </form>
    </section>

    <form id="filtroJornada">
  <input type="text" name="nome" placeholder="Nome do Funcionário">
  <select name="cargo">
    <option value="">Todos Cargos</option>
    <option value="gerente">Gerente</option>
    <option value="funcionario-plus">Funcionário Plus</option>
    <option value="funcionario-balcao">Funcionário Balcão</option>
  </select>
  <button type="submit">Filtrar</button>
</form>

<div id="resultadoJornada"></div>




    <section>
        <h2>Alterar Cargo de Funcionários</h2>
        <form method="POST">
            <label for="id_funcionario">Funcionário:</label>
            <select name="id_funcionario" id="id_funcionario" required>
                <option value="">Selecione</option>
                <?php
                $resultado = $mysqli->query("SELECT id, nome FROM usuarios WHERE cargo NOT IN ('gerente','patrao')");
                while ($row = $resultado->fetch_assoc()) {
                    echo "<option value='{$row['id']}'>{$row['nome']}</option>";
                }
                ?>
            </select><br><br>

            <label for="novo_cargo">Novo Cargo:</label>
            <select name="novo_cargo" required>
                <option value="funcionario">Funcionário</option>
                <option value="funcionario-plus">Funcionário Plus</option>
            </select><br><br>
            <button type="submit" name="alterar_cargo">Alterar Cargo</button>
        </form>
    </section>


<form id="formEditarFuncionario">
  <input type="hidden" name="id" value="ID_AQUI">
  <input type="text" name="nome" placeholder="Nome" value="NOME_AQUI">
  <input type="email" name="email" placeholder="Email" value="EMAIL_AQUI">
  <input type="text" name="telefone" placeholder="Telefone" value="TEL_AQUI">
  <select name="cargo">
    <option value="funcionario-plus">Funcionário Plus</option>
    <option value="funcionario-balcao">Funcionário Balcão</option>
    <option value="gerente">Gerente</option>
  </select>
  <button type="submit">Salvar</button>
</form>

<div id="resFuncionario"></div>

V<div class="form-container">
    <h2>Cadastrar Mesa</h2>
    <form action="salvar_mesa.php" method="POST">
      
        <label for="nome_mesa">Nome da Mesa:</label>
        <input type="text" id="nome_mesa" name="nome_mesa" required>

        <label for="numero_mesa">Número da Mesa:</label>
        <input type="number" id="numero_mesa" name="numero_mesa" required>

        <button type="submit">Salvar Mesa</button>
    </form>
</div>

</div>

<script>
$('#filtroJornada').on('submit', function(e){
  e.preventDefault();
  $.get('consultar_jornada.php', $(this).serialize(), function(data){
    $('#resultadoJornada').html(data);
  });
});

$('#formPerfil').on('submit', function(e){
  e.preventDefault();
  $.post('atualizar_perfil.php', $(this).serialize(), function(res){
    $('#resPerfil').text(res);
  });
});

$('#formSenha').on('submit', function(e){
  e.preventDefault();
  $.post('atualizar_senha.php', $(this).serialize(), function(res){
    $('#resSenha').text(res);
  });
});

$('#formEditarFuncionario').on('submit', function(e){
  e.preventDefault();
  $.post('editar_funcionario.php', $(this).serialize(), function(res){
    $('#resFuncionario').text(res);
  });
});
</script>
</body>
</html>