$(document).ready(function () {
    $.ajax({
      url: 'php/dashboard_patrao_funcao.php',
      method: 'GET',
      dataType: 'json',
      success: function (resposta) {
        if (resposta.status === 'sucesso') {
          let html = '';
          resposta.dados.forEach(f => {
            html += `
              <div class="card">
                <strong>${f.nome}</strong><br>
                Cargo: ${f.cargo}<br>
                Horas Trabalhadas: ${f.horas_trabalhadas}h<br>
                Pagamento: <span style="color: green;">${f.pagamento_mensal} MZN</span><br>
                Probatório: ${f.probatorio ? 'Sim' : 'Não'}
              </div>
            `;
          });
          $('#painel-funcionarios').html(html);
        } else {
          $('#painel-funcionarios').html('<p>Erro ao carregar dados.</p>');
        }
      },
      error: function () {
        $('#painel-funcionarios').html('<p>Falha na comunicação com o servidor.</p>');
      }
    });
  });
  