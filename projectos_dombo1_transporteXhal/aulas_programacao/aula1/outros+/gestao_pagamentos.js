$(document).ready(function () {
    // Inicializar eventos
    iniciarEventos();

    // Carregar pagamentos ao iniciar
    carregarPagamentos();
});

// Função para carregar dados dos funcionários
function carregarPagamentos() {
    $.ajax({
        url: 'php1/carregar_pagamentos.php',
        method: 'GET',
        dataType: 'json',
        success: function (resposta) {
            if (resposta.status === 'sucesso') {
                renderizarFuncionarios(resposta.funcionarios);
            } else {
                $('#painel-salarios').html('<p>Erro ao carregar dados dos funcionários.</p>');
            }
        },
        error: function () {
            $('#painel-salarios').html('<p>Falha na comunicação com o servidor.</p>');
        }
    });
}

// Renderizar funcionários na interface
function renderizarFuncionarios(funcionarios) {
    let html = '';
    let nomes = [];
    let salarios = [];

    funcionarios.forEach(f => {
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
        nomes.push(f.nome);
        salarios.push(parseFloat(f.total_pagamento.replace(",", ".")));
    });

    $('#painel-salarios').html(html);
    gerarGraficoSalarios(nomes, salarios);
}

// Inicializar eventos
function iniciarEventos() {
    // Filtro de funcionários
    $('#filtro').on('keyup', function () {
        let termo = $(this).val().toLowerCase();
        $('.card').each(function () {
            $(this).toggle($(this).text().toLowerCase().indexOf(termo) > -1);
        });
    });

    // Exportar dados
    $('#exportarDados').click(function () {
        window.open('php/exportar_pagamentos.php', '_blank');
    });

    // Conceder férias
    $(document).on('click', '.btn-ferias', function () {
        const idFuncionario = $(this).data('id');
        $.ajax({
            url: 'php/conceder_ferias.php',
            method: 'POST',
            data: { id: idFuncionario },
            success: function (res) {
                alert(res.mensagem);
                carregarPagamentos();
            }
        });
    });
}

// Gerar gráfico de salários
function gerarGraficoSalarios(nomes, valores) {
    new Chart(document.getElementById('grafico-salarios'), {
        type: 'bar',
        data: {
            labels: nomes,
            datasets: [{
                label: 'Salários (MZN)',
                data: valores,
                backgroundColor: 'rgba(45, 137, 239, 0.7)',
                borderColor: 'rgba(45, 137, 239, 1)',
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false
        }
    });
}