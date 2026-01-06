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
  