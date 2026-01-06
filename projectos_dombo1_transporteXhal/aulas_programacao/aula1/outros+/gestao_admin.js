$(document).ready(function () {
    iniciarEventos();
    carregarUsuarios();
});

// Função para carregar usuários e gerar gráficos
function carregarUsuarios() {
    $.ajax({
        url: 'php/carregar_usuarios.php',
        method: 'GET',
        dataType: 'json',
        success: function (resposta) {
            if (resposta.status === 'sucesso') {
                renderizarUsuarios(resposta.usuarios);
                gerarGraficos(resposta.estatisticas);
            } else {
                $('#painel-usuarios').html('<p>Erro ao carregar usuários.</p>');
            }
        },
        error: function () {
            $('#painel-usuarios').html('<p>Falha na comunicação com o servidor.</p>');
        }
    });
}

// Renderiza lista de usuários
function renderizarUsuarios(usuarios) {
    let html = '';
    usuarios.forEach(u => {
        html += `
            <div class="user-card">
              <img src="uploads/${u.foto}" alt="Perfil de ${u.nome}" class="foto-perfil">
              <h3>${u.nome} (${u.cargo})</h3>
              <p>Email: ${u.email}</p>
              <p>Residência: ${u.bairro}</p>
              <p>Celular: ${u.celular}</p>
              <button class="btn editar-perfil" data-id="${u.id}">Editar Perfil</button>
            </div>
        `;
    });
    $('#painel-usuarios').html(html);
}

// Gerar gráficos de estatísticas
function gerarGraficos(estatisticas) {
    new Chart(document.getElementById('grafico-funcionarios'), {
        type: 'pie',
        data: {
            labels: estatisticas.cargos,
            datasets: [{
                data: estatisticas.quantidade,
                backgroundColor: ['#2a5298', '#1e3c72', '#37a2eb', '#f9c74f'],
            }]
        }
    });
}

// Inicializar eventos
function iniciarEventos() {
    $('#filtro').on('keyup', function () {
        let termo = $(this).val().toLowerCase();
        $('.user-card').each(function () {
            $(this).toggle($(this).text().toLowerCase().includes(termo));
        });
    });

    $(document).on('click', '.editar-perfil', function () {
        const idUsuario = $(this).data('id');
        window.location.href = `editar_perfil.php?id=${idUsuario}`;
    });

    $('#exportarDados').click(function () {
        window.open('php/exportar_usuarios.php', '_blank');
    });
}

$(document).ready(function () {
    carregarUsuarios();
    iniciarEventos();
});

function carregarUsuarios() {
    $.ajax({
        url: 'php/carregar_usuarios.php',
        method: 'GET',
        dataType: 'json',
        success: function (resposta) {
            if (resposta.status === 'sucesso') {
                renderizarUsuarios(resposta.usuarios);
                gerarGraficos(resposta.estatisticas);
            } else {
                $('#painelUsuarios').html('<p>Erro ao carregar usuários.</p>');
            }
        }
    });
}

function renderizarUsuarios(usuarios) {
    let html = '';
    usuarios.forEach(u => {
        html += `
            <div class="user-card">
              <img src="uploads/${u.foto}" class="foto-perfil">
              <h3>${u.nome} (${u.cargo})</h3>
              <p>Email: ${u.email}</p>
              <button class="btn editarPerfil" data-id="${u.id}">Editar Perfil</button>
            </div>
        `;
    });
    $('#painelUsuarios').html(html);
}

function iniciarEventos() {
    $('#modoEscuro').click(() => {
        $('body').toggleClass('dark-mode');
    });

    $('#exportarDados').click(() => {
        window.open('php/exportar_usuarios.php', '_blank');
    });

    $('#filtroUsuarios').on('keyup', function () {
        let termo = $(this).val().toLowerCase();
        $('.user-card').each(function () {
            $(this).toggle($(this).text().toLowerCase().includes(termo));
        });
    });
}

function gerarGraficos(estatisticas) {
    new Chart(document.getElementById('graficoFuncionarios'), {
        type: 'pie',
        data: {
            labels: estatisticas.cargos,
            datasets: [{
                data: estatisticas.quantidade,
                backgroundColor: ['#2a5298', '#1e3c72', '#37a2eb', '#f9c74f'],
            }]
        }   
    });
}   
function handleAjaxError(jqXHR, textStatus, errorThrown) {
    console.error('Erro na requisição AJAX:', textStatus, errorThrown);
    alert('Ocorreu um erro ao processar a solicitação. Por favor, tente novamente mais tarde.');
}   
        $.ajax({
            url: URLS.cardapioBar.salvar,
            type: 'POST',
            data: formData,
            contentType: false,
            processData: false,
            success: function (resposta) {
                mostrarFeedback(resposta);
                carregarCardapioBar();
                resetForm('formCardapioBar');
            },
            error: handleAjaxError
        });
    });
});         
// Função para carregar pagamentos e gerar gráficos
function carregarPagamentos() {
    $.ajax({
        url: 'php/carregar_pagamentos.php',
        method: 'GET',
        dataType: 'json',
        success: function (resposta) {
            if (resposta.status === 'sucesso') {
                renderizarPagamentos(resposta.pagamentos);
            } else {
                $('#painel-salarios').html('<p>Erro ao carregar pagamentos.</p>');
            }
        },
        error: function () {
            $('#painel-salarios').html('<p>Falha na comunicação com o servidor.</p>');
        }
    });
}       
// Renderiza lista de pagamentos
function renderizarPagamentos(pagamentos) {
    let html = '';
    pagamentos.forEach(p => {
        html += `
            <div class="pagamento-card">
              <h3>${p.nome} (${p.cargo})</h3>
              <p>Salário Base: ${p.salario_base} MZN</p>
              <p>Horas Trabalhadas: ${p.horas_trabalhadas}h</p>
              <p>Faltas: ${p.faltas}</p>
              <p>Horas Extras: ${p.horas_extras}</p>
              <p>Adicional Noturno: ${p.adicional_noturno} MZN</p>
              <p>13º Salário: ${p.decimo_terceiro} MZN</p>
              <p>Férias: ${p.ferias} MZN</p>
              <h4>Total a Pagar: <span style="color: green;">${p.total_pagamento} MZN</span></h4>
            </div>
        `;
    });
    $('#painel-salarios').html(html);
}       
// Função para gerar gráfico de salários
function gerarGraficoSalarios(nomes, salarios) {
    const ctx = document.getElementById('graficoSalarios').getContext('2d');
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: nomes,
            datasets: [{
                label: 'Total a Pagar (MZN)',
                data: salarios,
                backgroundColor: 'rgba(54, 162, 235, 0.2)',
                borderColor: 'rgba(54, 162, 235, 1)',
                borderWidth: 1
            }]
        },
        options: {
            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });
}       
// Função para mostrar feedback ao usuário
function mostrarFeedback(mensagem) {
    $('#mensagem').html(`<div class="alert alert-success">${mensagem}</div>`);
    setTimeout(() => {
        $('#mensagem').fadeOut();
    }, 3000);
}       
function resetForm(formId) {
    $(`#${formId}`)[0].reset();
}   
// Função para carregar cardápio do dia 
function carregarCardapioDia() {
    $.ajax({
        url: 'php/carregar_cardapio_dia.php',
        method: 'GET',
        dataType: 'json',
        success: function (resposta) {
            if (resposta.status === 'sucesso') {
                renderizarCardapioDia(resposta.cardapio);
            } else {
                $('#lista_cardapio').html('<p>Erro ao carregar cardápio do dia.</p>');
            }
        },
        error: function () {
            $('#lista_cardapio').html('<p>Falha na comunicação com o servidor.</p>');
        }
    });
}       
