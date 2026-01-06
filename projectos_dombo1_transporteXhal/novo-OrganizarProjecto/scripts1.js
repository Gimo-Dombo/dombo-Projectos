$(document).ready(function () {
    function carregarOpcoes(endpoint, seletor, key, value, extraValue = null) {
        $.ajax({
            type: 'GET',
            url: endpoint,
            success: function (data) {
                const itens = JSON.parse(data);
                const $select = $(seletor);
                $select.empty();
                $select.append('<option value="">Selecione</option>');
                itens.forEach(function (item) {
                    const displayValue = extraValue ? `${item[value]} - ${item[extraValue]}` : item[value];
                    $select.append(`<option value="${item[key]}">${displayValue}</option>`);
                });
            },
            error: function () {
                alert(`Erro ao carregar dados de ${endpoint}`);
            },
        });
    }

    carregarOpcoes('get_viatura.php', '#viatura', 'id', 'matricula', 'tipo_veiculo');
    carregarOpcoes('get_usuarios_motoristas.php', '#motorista', 'id', 'nome');
    carregarOpcoes('get_usuarios_cobradores.php', '#cobrador', 'id', 'nome');

    let map, marker;

    function initMap() {
        const mapOptions = {
            center: { lat: -25.9692, lng: 32.5732 },
            zoom: 14,
        };

        map = new google.maps.Map(document.getElementById('map'), mapOptions);
        marker = new google.maps.Marker({
            position: mapOptions.center,
            map: map,
            title: 'Localização da Viatura',
        });

        setInterval(atualizarLocalizacaoViatura, 5000);
    }

    function atualizarLocalizacaoViatura() {
        const viaturaId = $('#viatura').val();
        if (!viaturaId) return;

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

    $('#form-registro-viagem').on('submit', function (event) {
        event.preventDefault();
        const formData = $(this).serialize();

        $.ajax({
            type: 'POST',
            url: 'registro_viagem.php',
            data: formData,
            success: function (response) {
                alert(response);
                carregarViagens();
            },
            error: function () {
                alert('Erro ao registrar viagem.');
            },
        });
    });

    function carregarViagens() {
        $.ajax({
            type: 'GET',
            url: 'get_viagens.php',
            success: function (data) {
                const viagens = JSON.parse(data);
                const $tabela = $('#tabela-viagens');
                $tabela.empty();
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

        // Função para carregar opções de viaturas
        function carregarViaturas() {
            $.ajax({
                type: 'GET',
                url: 'get_viaturas.php', // Endpoint PHP para buscar viaturas
                success: function (data) {
                    const viatura = JSON.parse(data); // Parse dos dados recebidos
                    const $viaturaSelect = $('#viatura');
                    $viaturaSelect.empty(); // Limpar o seletor antes de preencher
                    $viaturaSelect.append('<option value="">Selecione uma viatura</option>'); // Opção padrão
    
                    // Preenchendo as opções no select
                    viatura.forEach(function (viaturas) {
                        $viaturaSelect.append(`<option value="${viaturas.id}">${viaturas.matricula} - ${viaturas.tipo_veiculo}</option>`);
                    });
                },
                error: function () {
                    alert('Erro ao carregar as viaturas.');
                },
            });
        }
    
        // Chamar a função ao carregar a página
        carregarViaturas();
    
        // Eventos ou funções adicionais podem ser adicionados aqui

    initMap();
    carregarViagens();
});
