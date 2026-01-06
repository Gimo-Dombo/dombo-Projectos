$(document).ready(function () {
    // Função genérica para carregar opções de um endpoint e preencher um `select`
    function carregarOpcoes(endpoint, seletor, key, value) {
        $.ajax({
            type: 'GET',
            url: endpoint,
            success: function (data) {
                const itens = JSON.parse(data);
                const $select = $(seletor);
                $select.empty(); // Limpar o seletor antes de preencher
                $select.append('<option value="">Selecione</option>'); // Adicionar opção padrão
                itens.forEach(function (item) {
                    $select.append(`<option value="${item[key]}">${item[value]} - ${item[value]}</option>`);
                });
            },
            error: function () {
                alert(`Erro ao carregar dados de ${endpoint}`);
            },
        });
    }

    // Carregar listas de viaturas, motoristas e cobradores
    carregarOpcoes('get_viaturas.php', '#viatura', 'id', 'matricula', 'tipo_veiculo');
    carregarOpcoes('get_usuarios_motoristas.php', '#motorista', 'id', 'nome');
    carregarOpcoes('get_usuarios_cobradores.php', '#cobrador', 'id', 'nome');

    // Inicializar o mapa do Google Maps
    let map, marker;

    function initMap() {
        const mapOptions = {
            center: { lat: -25.9692, lng: 32.5732 }, // Coordenadas iniciais
            zoom: 14,
        };

        map = new google.maps.Map(document.getElementById('map'), mapOptions);
        marker = new google.maps.Marker({
            position: mapOptions.center,
            map: map,
            title: 'Localização da Viatura',
        });

        // Atualizar a localização da viatura periodicamente
        setInterval(atualizarLocalizacaoViatura, 5000);
    }

    function atualizarLocalizacaoViatura() {
        const viaturaId = $('#viatura').val(); // Obter o ID da viatura selecionada
        if (!viaturaId) return; // Não atualiza se nenhuma viatura for selecionada

        $.ajax({
            type: 'GET',
            url: 'get_viatura_location.php',
            data: { viatura_id: viaturaId },
            success: function (data) {
                const location = JSON.parse(data);
                const latLng = new google.maps.LatLng(location.latitude, location.longitude);
                marker.setPosition(latLng);
                map.setCenter(latLng);
            },
            error: function () {
                alert('Erro ao atualizar localização da viatura.');
            },
        });
    }

    // Submeter o formulário de registro de viagem
    $('#form-registro-viagem').on('submit', function (event) {
        event.preventDefault(); // Impedir o envio padrão do formulário
        const formData = $(this).serialize();

        $.ajax({
            type: 'POST',
            url: 'registro_viagem.php',
            data: formData,
            success: function (response) {
                alert(response);
                carregarViagens(); // Recarregar viagens após registrar
            },
            error: function () {
                alert('Erro ao registrar viagem.');
            },
        });
    });

    // Função para carregar viagens dinamicamente
    function carregarViagens() {
        $.ajax({
            type: 'GET',
            url: 'get_viagens.php',
            success: function (data) {
                const viagens = JSON.parse(data);
                const $tabela = $('#tabela-viagens');
                $tabela.empty(); // Limpar tabela antes de preencher
                viagens.forEach(function (viagem) {
                    $tabela.append(`
                        <tr>
                            <td>${viagem.id}</td>
                            <td>${viagem.viatura}</td>
                            <td>${viagem.motorista}</td>
                            <td>${viagem.cobrador}</td>
                            <td>${viagem.horario_partida}</td>
                            <td>${viagem.horario_chegada}</td>
                            <td>${viagem.tempo_viagem}</td>
                        </tr>
                    `);
                });
            },
            error: function () {
                alert('Erro ao carregar viagens.');
            },
        });
    }

    // Inicializar o mapa e carregar as viagens
    initMap();
    carregarViagens();
});
