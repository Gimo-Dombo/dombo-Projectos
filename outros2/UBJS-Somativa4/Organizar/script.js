$(document).ready(function () {
    // Listar clientes na fila de espera
    function listarFila() {
        $.getJSON('php/consultas.php', { acao: 'listarFila' }, function (dados) {
            let linhas = '';
            dados.forEach(function (cliente) {
                linhas += `<tr>
                    <td>${cliente.Nome}</td>
                    <td>${cliente.Tipo}</td>
                    <td>${cliente.TipoServico}</td>
                    <td>${cliente.DataEntradaFila}</td>
                </tr>`;
            });
            $('#tabela-clientes tbody').html(linhas);
        });
    }

    // Buscar histórico de atendimentos
    $('#buscar-historico').click(function () {
        const cliente_id = $('#cliente_id').val();
        $.getJSON('php/consultas.php', { acao: 'buscarHistorico', cliente_id: cliente_id }, function (dados) {
            let linhas = '';
            dados.forEach(function (historico) {
                linhas += `<tr>
                    <td>${historico.TipoServico}</td>
                    <td>${historico.DataAtendimento}</td>
                </tr>`;
            });
            $('#tabela-historico tbody').html(linhas);
        });
    });

    // Gerar estatísticas de atendimentos
    $('#gerar-estatisticas').click(function () {
        $.getJSON('php/consultas.php', { acao: 'estatisticas' }, function (dados) {
            let html = '<ul>';
            dados.forEach(function (estatistica) {
                html += `<li>${estatistica.TipoServico}: ${estatistica.Total}</li>`;
            });
            html += '</ul>';
            $('#resultado-estatisticas').html(html);
        });
    });

    // Inicializar listagem da fila
    listarFila();
});