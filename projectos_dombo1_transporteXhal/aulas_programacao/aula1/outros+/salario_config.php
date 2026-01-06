<?php
session_start();

// Remova essa linha depois de configurar login real
// $_SESSION['cargo'] = 'patrao';

if (!isset($_SESSION['cargo'])) {
    die("Acesso negado.");
}
?>
<!DOCTYPE html>
<html lang="pt">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Configurar Salário por Cargo</title>
  <link rel="stylesheet" href="estilo12.css">
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <style>
    body { font-family: Arial, sans-serif; padding: 20px; background: #f2f2f2; }
    h2, h3 { color: #333; }
    .form-box {
      background: #fff;
      padding: 20px;
      border-radius: 10px;
      width: 100%;
      max-width: 600px;
      margin-bottom: 30px;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
    }
    input, select, button {
      padding: 10px;
      width: 100%;
      margin: 10px 0;
      border-radius: 5px;
      border: 1px solid #ccc;
    }
    button { background: #4CAF50; color: white; border: none; cursor: pointer; }
    button:hover { background: #45a049; }
    table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 10px;
    }
    th, td {
      padding: 10px;
      border: 1px solid #ddd;
      text-align: center;
    }
    .resultado {
      padding: 10px;
      border-radius: 5px;
      margin-top: 10px;
      display: none;
    }
  </style>
</head>
<body>

  <h2>Gestão de Salário por Cargo</h2>

  <!-- Formulário -->
  <div class="form-box">
    <h3>Definir Salário</h3>
    <form id="formSalario" action="#" method="post">
      <select id="cargo" name="cargo" required>
        <option value="">Selecione o Cargo</option>
        <option value="gerente">Gerente</option>
        <option value="funcionario-plus">Funcionário Plus</option>
        <option value="funcionario-balcao">Funcionário Balcão</option>
        <option value="funcionario-interacao">Funcionário Interação</option>
        <?php if ($_SESSION['cargo'] === 'patrao') { ?>
          <option value="administrador">Administrador</option>
          <option value="patrao">Patrão</option>
        <?php } ?>
      </select>

      <input type="number" id="salario" name="salario" placeholder="Salário Base (MT)" required min="0" step="0.01">
      <input type="number" id="bonus" name="bonus" placeholder="Bônus (opcional)" min="0" step="0.01">
      <button type="submit" id="definirSalario">Definir Salário</button>
    </form>
    <div id="resultado" class="resultado"></div>
  </div>

  <!-- Tabela de salários -->
  <div class="form-box">
    <h3>Salários Configurados</h3>
    <table id="tabelaSalarios">
      <thead>
        <tr>
          <th>Cargo</th>
          <th>Salário Base (MT)</th>
          <th>Bônus (MT)</th>
          <th>Ações</th>
        </tr>
      </thead>
      <tbody></tbody>
    </table>
  </div>

  <!-- Ver horas extras -->
  <div class="form-box">
    <h3>Horas Extras por Cargo</h3>
    <button id="verHoras">Verificar</button>
    <div id="extras" style="margin-top:10px;"></div>
  </div>

  <!-- Scripts -->
  <script>
  $(document).ready(function () {
  carregarSalarios();

  $("#formSalario").on("submit", function (e) {
    e.preventDefault();
    const dados = {
      cargo: $("#cargo").val(),
      salario: $("#salario").val(),
      bonus: $("#bonus").val()
    };

    $.ajax({
      url: "php1/salvar_salario.php",
      method: "POST",
      data: dados,
      dataType: "json",
      success: function (res) {
        alert(res.mensagem);
        $("#formSalario")[0].reset();
        carregarSalarios();
      },
      error: function () {
        alert("Erro ao salvar salário.");
      }
    });
  });

  $(document).on("click", ".salvar-edicao", function () {
    const cargo = $(this).data("cargo");
    const salario = $(`.editar-salario[data-cargo='${cargo}']`).val();
    const bonus = $(`.editar-bonus[data-cargo='${cargo}']`).val();

    $.ajax({
      url: "php1/salvar_salario.php",
      method: "POST",
      data: { cargo, salario, bonus },
      dataType: "json",
      success: function (res) {
        alert(res.mensagem);
        carregarSalarios();
      },
      error: function () {
        alert("Erro ao atualizar salário.");
      }
    });
  });

  $(document).on("click", ".excluir-salario", function () {
    const cargo = $(this).data("cargo");
    if (confirm(`Tem certeza que deseja excluir o salário do cargo "${cargo}"?`)) {
      $.ajax({
        url: "php1/excluir_salario.php",
        method: "POST",
        data: { cargo },
        dataType: "json",
        success: function (res) {
          alert(res.mensagem);
          carregarSalarios();
        },
        error: function () {
          alert("Erro ao excluir salário.");
        }
      });
    }
  });

  function carregarSalarios() {
    $.getJSON("php1/ver_salarios.php", function (dados) {
      let html = "";
      dados.forEach(s => {
        let corLinha = '';
        if (s.salario_base >= 20000) corLinha = 'style="background-color:#d4ffd4"';
        else if (s.salario_base >= 10000) corLinha = 'style="background-color:#fffdd4"';
        else corLinha = 'style="background-color:#ffd4d4"';

        html += `
          <tr ${corLinha}>
            <td>${s.cargo}</td>
            <td><input type="number" value="${s.salario_base}" class="editar-salario" data-cargo="${s.cargo}"></td>
            <td><input type="number" value="${s.bonus}" class="editar-bonus" data-cargo="${s.cargo}"></td>
            <td>
              <button class="salvar-edicao" data-cargo="${s.cargo}">Salvar</button>
              <button class="excluir-salario" data-cargo="${s.cargo}" style="background:red; color:white;">Excluir</button>
            </td>
          </tr>
        `;
      });
      $("#tabelaSalarios").html(html);
    });
  }
});
    
        $("#verHoras").on("click", function () {
        $.ajax({
            url: "php1/ver_horas_extras.php",
            method: "GET",
            dataType: "json",
            success: function (res) {
            let html = "<h4>Horas Extras por Cargo</h4><ul>";
            res.forEach(item => {
                html += `<li>${item.cargo}: ${item.horas_extras} horas</li>`;
            });
            html += "</ul>";
            $("#extras").html(html);
            },
            error: function () {
            alert("Erro ao carregar horas extras.");
            }
        });
        });



  </script>

</body>
</html>
