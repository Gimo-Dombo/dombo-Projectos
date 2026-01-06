$(document).ready(function () {
    // Função genérica para carregar opções de um endpoint e preencher um `select`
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

    // Carregar listas de viaturas, motoristas e cobradores
    carregarOpcoes('get_viaturas.php', '#viatura', 'id', 'matricula', 'tipo_veiculo');
    carregarOpcoes('get_usuarios_motoristas.php', '#motorista', 'id', 'nome');
    carregarOpcoes('get_usuarios_cobradores.php', '#cobrador', 'id', 'nome');

    let map, marker;

    // Inicializar o mapa do Google Maps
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
                alert('Erro ao atualizar localização da viatura.');
            },
        });
    }

    // Enviar o formulário de registro de viagem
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

// Função para carregar e exibir viagens na tabela
function carregarViagens() {
    $.ajax({
        type: 'GET',
        url: 'get_viagens.php',
        success: function (data) {
            const viagens = JSON.parse(data);
            const $tabela = $('#tabela-viagens tbody');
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

function atualizarLocalizacaoViatura() {
    const viaturaId = $('#viatura').val();
    if (!viaturaId) return; // Se não houver viatura selecionada, não faz nada

    $.ajax({
        type: 'GET',
        url: 'get_viatura_location.php',
        data: { viatura_id: viaturaId },
        success: function (data) {
            const location = JSON.parse(data);
            if (location.latitude && location.longitude) {
                const latLng = new google.maps.LatLng(location.latitude, location.longitude);
                marker.setPosition(latLng);
                map.setCenter(latLng);
            } else {
                alert("Localização não disponível para esta viatura.");
            }
        },
        error: function () {
            alert('Erro ao atualizar localização da viatura.');
        },
    });
}

// Atualiza a localização a cada 5 segundos (5000ms)
setInterval(atualizarLocalizacaoViatura, 5000);


function enviarLocalizacao(viaturaId, latitude, longitude) {
    $.ajax({
        type: 'POST',
        url: 'atualizar_localizacao.php',
        data: {
            viatura_id: viaturaId,
            latitude: latitude,
            longitude: longitude
        },
        success: function(response) {
            console.log(response); // Pode ser alterado para feedback ao usuário
        },
        error: function() {
            alert("Erro ao enviar localização!");
        }
    });
}

// Inicializar o mapa e configurar a posição inicial
function initMap() {
    const mapOptions = {
        center: { lat: -25.9692, lng: 32.5732 }, // Posição inicial, pode ser ajustada para a localização desejada
        zoom: 14
    };

    map = new google.maps.Map(document.getElementById('map'), mapOptions);
    
    // Criar o marcador
    marker = new google.maps.Marker({
        position: mapOptions.center,
        map: map,
        title: 'Localização da Viatura'
    });

    // Chamar a função para atualizar a localização periodicamente
    setInterval(atualizarLocalizacaoViatura, 5000);
}
