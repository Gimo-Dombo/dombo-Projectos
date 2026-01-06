$(document).ready(function () {
    // Função para carregar opções com tratamento de erros melhorado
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
            error: function (xhr, status, error) {
                alert(`Erro ao carregar dados de ${endpoint}: ${xhr.status} - ${error}`);
            },
        });
    }

    // Carregar as opções
    carregarOpcoes('get_viatura.php', '#viatura', 'id', 'matricula', 'tipo_veiculo');
    carregarOpcoes('get_usuarios_motoristas.php', '#motorista', 'id', 'nome');
    carregarOpcoes('get_usuarios_cobradores.php', '#cobrador', 'id', 'nome');

    let map, marker;

    // Inicializar o mapa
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

        // Atualizar localização periodicamente
        setInterval(atualizarLocalizacaoViatura, 5000);
    }

    // Atualizar a localização da viatura no mapa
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
                alert('Erro ao atualizar a localização da viatura.');
            },
        });
    }

    // Enviar formulário de registro de viagem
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

    // Carregar viagens na tabela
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

    initMap();
    carregarViagens();
});
