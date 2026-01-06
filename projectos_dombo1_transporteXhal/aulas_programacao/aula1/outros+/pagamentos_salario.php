<!DOCTYPE html>
<html lang="pt">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Gestão de Pagamentos - Patrão</title>
  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
  <style>
    body {
      font-family: Arial, sans-serif;
      background: #eef2f5;
      padding: 20px;
    }
    .card {
      background: #fff;
      padding: 15px;
      margin-bottom: 15px;
      border-radius: 10px;
      box-shadow: 0 0 8px rgba(0,0,0,0.1);
    }
    .btn {
      padding: 6px 12px;
      border: none;
      background: #2d89ef;
      color: white;
      cursor: pointer;
      border-radius: 6px;
    }
    .btn:hover {
      background: #1c6fd3;
    }
  </style>
</head>
<body>
  <h2>🧾 Pagamentos e Gestão Salarial (Somente Patrão)</h2>
  <div id="painel-salarios"></div>

  <?php if ($_SESSION['cargo'] === 'patrao') { ?>
  <option value="gerente">Gerente</option>
  <option value="funcionario-plus">Funcionário Plus</option>
  <option value="funcionario-balcao">Funcionário Balcão</option>
  <option value="funcionario-interacao">Funcionário Interação</option>
<?php } else { ?>
  <option value="gerente">Gerente</option>
  <option value="funcionario-plus">Funcionário Plus</option>
  <option value="funcionario-balcao">Funcionário Balcão</option>
  <option value="funcionario-interacao">Funcionário Interação</option>
  <option value="administrador">Administrador</option>
  <option value="patrao">Patrão</option>
<?php } ?>


  <script>
    $(document).ready(function () {
      // Carregar informações salariais dos funcionários
      $.ajax({
        url: 'php1/carregar_pagamentos.php',
        method: 'GET',
        dataType: 'json',
        success: function (resposta) {
          if (resposta.status === 'sucesso') {
            let html = '';
            resposta.funcionarios.forEach(f => {
              html += `
                <div class="card">
                  <h3>${f.nome} (${f.cargo})</h3>
                  <p>Salário Base: ${f.salario_base} MZN</p>
                  <p>Horas Trabalhadas: ${f.horas_trabalhadas}h</p>
                  <p>Faltas: ${f.faltas}</p>
                  <p>Horas Extras: ${f.horas_extras}</p>
                  <p>Adicional Noturno: ${f.adicional_noturno} MZN</p>
                  <p>13º Salário: ${f.decimo_terceiro} MZN</p>
                  <p>Férias: ${f.ferias} MZN</p>
                  <h4>Total a Pagar: <span style="color: green;">${f.total_pagamento} MZN</span></h4>
                  <button class="btn btn-ferias" data-id="${f.id}">Conceder Férias</button>
                </div>
              `;
            });
            $('#painel-salarios').html(html);
          } else {
            $('#painel-salarios').html('<p>Erro ao carregar dados dos funcionários.</p>');
          }
        },
        error: function () {
          $('#painel-salarios').html('<p>Falha na comunicação com o servidor.</p>');
        }
      });

      // Ação de conceder férias
      $(document).on('click', '.btn-ferias', function () {
        const idFuncionario = $(this).data('id');
        $.ajax({
          url: 'php/conceder_ferias.php',
          method: 'POST',
          data: { id: idFuncionario },
          success: function (res) {
            alert(res.mensagem);
            location.reload();
          }
        });
      });
    });
  </script>
</body>
</html>
