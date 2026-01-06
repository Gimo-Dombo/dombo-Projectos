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

    if (in_array($novo_cargo, ['funcionario', 'funcionario-plus', 'funcionario-balcao', 'gerente'])) {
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
$lista_funcionarios = $mysqli->query("SELECT id, nome, cargo FROM usuarios WHERE cargo NOT IN ('patrao')");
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
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <style>
         h2 {
      text-align: center;
      color: #ffd700;
      margin-bottom: 30px;
    }

    form {
      background: rgba(255, 255, 255, 0.1);
      padding: 30px;
      border-radius: 15px;
      max-width: 600px;
      margin: auto;
      box-shadow: 0 0 15px rgba(0,0,0,0.3);
    }

    label {
      display: block;
      margin-top: 15px;
      font-weight: bold;
    }

    select, input, textarea {
      width: 100%;
      padding: 10px;
      border-radius: 8px;
      border: none;
      margin-top: 5px;
      font-size: 15px;
    }

    select[multiple] {
      height: 120px;
    }

    button {
      margin-top: 20px;
      width: 100%;
      padding: 12px;
      font-size: 16px;
      background-color: #ffd700;
      color: #000;
      border: none;
      border-radius: 10px;
      cursor: pointer;
      transition: background-color 0.3s ease;
    }

    button:hover {
      background-color: #ffcc00;
    </style>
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
        <a href="logout.php"><i class="lucide lucide-log-out"></i> Sair</a>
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
        <form method="POST" action="atualizar_perfil.php" id="formPerfil">
            <input type="text" name="nome" value="<?= htmlspecialchars($user['nome']) ?>" required>
            <input type="text" name="celular" value="<?= htmlspecialchars($user['telefone'] ?? '') ?>" required>
            <input type="text" name="bairro" value="<?= htmlspecialchars($user['residencia'] ?? '') ?>" required>
            <button type="submit">Atualizar Perfil</button>
        </form>
        <div id="resPerfil"></div>
    </section>

    <section>
        <h2>Alterar Senha</h2>
        <form method="POST" action="atualizar_senha.php" id="formSenha">
            <input type="password" name="senha_atual" placeholder="Senha Atual" required>
            <input type="password" name="nova_senha" placeholder="Nova Senha" required>
            <input type="password" name="confirma" placeholder="Confirmar Nova Senha" required>
            <button type="submit">Atualizar Senha</button>
        </form>
        <div id="resSenha"></div>
    </section>

    <section>
        <h2>Consultar Jornada de Trabalho</h2>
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
    </section>

    <section>
        <h2>Alterar Cargo de Funcionários</h2>
        <form method="POST">
            <select name="id_funcionario" id="id_funcionario" required>
                <option value="">Selecione</option>
                <?php while ($row = $lista_funcionarios->fetch_assoc()): ?>
                    <option value="<?= $row['id'] ?>"><?= htmlspecialchars($row['nome']) ?> - (<?= htmlspecialchars($row['cargo']) ?>)</option>
                <?php endwhile; ?>
            </select>
            <select name="novo_cargo" required>
                <option value="funcionario">Funcionário</option>
                <option value="funcionario-plus">Funcionário Plus</option>
                <option value="funcionario-balcao">Funcionário Balcão</option>
                <option value="gerente">Gerente</option>
            </select>
            <button type="submit" name="alterar_cargo">Alterar Cargo</button>
        </form>
    </section>

    <section>
        <h2>Editar Funcionário</h2>
        <form id="formEditarFuncionario">
            <input type="hidden" name="id" id="edit_id">
            <input type="text" name="nome" id="edit_nome" placeholder="Nome">
            <input type="email" name="email" id="edit_email" placeholder="Email">
            <input type="text" name="telefone" id="edit_telefone" placeholder="Telefone">
            <select name="cargo" id="edit_cargo">
                <option value="funcionario-plus">Funcionário Plus</option>
                <option value="funcionario-balcao">Funcionário Balcão</option>
                <option value="gerente">Gerente</option>
            </select>
            <button type="submit">Salvar</button>
        </form>
        <div id="resFuncionario"></div>
    </section>

    <section>
        <h2>Cadastrar Mesa</h2>
        <form action="salvar_mesa.php" method="POST">
            <input type="text" id="nome_mesa" name="nome_mesa" placeholder="Nome da Mesa" required>
            <input type="number" id="numero_mesa" name="numero_mesa" placeholder="Número da Mesa" required>
            <button type="submit">Salvar Mesa</button>
        </form>
    </section>


    <section>
    <?php
include 'listar_mesas.php';


?>
    </section>

    <section>

    <h2>Definir Promoção</h2>
<form id="formPromocao">

  <label>Prato principal:</label><br>
  <select id="pratoPrincipal" name="prato_id" required>
    <option value="">-- Selecione um prato --</option>
  </select><br><br>

  <label>Categoria:</label>
  <input type="text" id="categoria" ><br>

  <label>Descrição:</label>
  <textarea id="descricao" ></textarea><br>

  <label>Preço Original:</label>
  <input type="number" id="preco_original" name="preco_original" step="0.01" ><br>

  <label>Preço Promocional:</label>
  <input type="number" name="preco_promocional" step="0.01" required><br>

  <label>Dias da Semana (opcional):</label><br>
  <select name="dias[]" multiple>
    <option value="Segunda">Segunda</option>
    <option value="Terça">Terça</option>
    <option value="Quarta">Quarta</option>
    <option value="Quinta">Quinta</option>
    <option value="Sexta">Sexta</option>
    <option value="Sábado">Sábado</option>
    <option value="Domingo">Domingo</option>
  </select><br><br>

  <label>Outros pratos acompanhantes (opcional):</label><br>
  <select name="acompanhantes[]" id="acompanhantes" multiple>
    <!-- Será preenchido com pratos -->
  </select><br><br>

  <label for="imagem">Imagem da Promoção (opcional):</label>
  <input type="file" id="imagem" name="imagem" accept="image/*"><br><br>
 <!-- <label for="data_inicio">Data de Início:</label>
    <input type="date" id="data_inicio" name="data_inicio" required><br><br>
    <label for="data_fim">Data de Fim:</label>
    <input type="date" id="data_fim" name="data_fim" required><br><br>
  <label for="hora_inicio">Hora de Início:</label>
    <input type="time" id="hora_inicio" name="hora_inicio" required><br><br>
    <label for="hora_fim">Hora de Fim:</label>
    <input type="time" id="hora_fim" name="hora_fim" required><br><br>
    <label for="quantidade">Quantidade de Pratos:</label>
    <input type="number" id="quantidade" name="quantidade" required><br><br> -->

  <button type="submit">Salvar Promoção</button>
</form>

<div id="mensagem"></div>

    </section>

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
</script>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function () {
  // Carregar pratos disponíveis no select
  $.getJSON('php/listar_pratos.php', function (data) {
    data.forEach(function (prato) {
      $('#pratoPrincipal').append(`<option value="${prato.id}">${prato.nome}</option>`);
      $('#acompanhantes').append(`<option value="${prato.id}">${prato.nome}</option>`);
    });
  });

  // Ao selecionar prato principal, preencher info automaticamente
  $('#pratoPrincipal').on('change', function () {
    var id = $(this).val();
    if (id) {
      $.getJSON('php/detalhes_pratos.php', { id: id }, function (data) {
        $('#categoria').val(data.categoria);
        $('#descricao').val(data.descricao);
        $('#preco_original').val(data.preco);
      });
    }
  });

  // Submeter promoção
  $('#formPromocao').on('submit', function (e) {
    e.preventDefault();
    $.ajax({
      url: 'php/salvar_promocao.php',
      type: 'POST',
      data: $(this).serialize(),
      success: function (res) {
        $('#mensagem').html('<p style="color:lightgreen;">' + res + '</p>');
        $('#formPromocao')[0].reset();
      },
      error: function () {
        $('#mensagem').html('<p style="color:red;">Erro ao salvar promoção.</p>');
      }
    });
  });
});
</script>

</script>
</body>
</html>
