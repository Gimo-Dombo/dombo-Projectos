$(document).ready(function () {
    // Carregar opções de viaturas, motoristas e cobradores dinamicamente
    function loadSelectOptions(url, selectId, valueKey, textKey) {
        $.ajax({
            type: 'GET',
            url: url,
            success: function (data) {
                const options = JSON.parse(data);
                const select = $(`#${selectId}`);
                select.empty();
                options.forEach(option => {
                    select.append(`<option value="${option[valueKey]}">${option[textKey]}</option>`);
                });
            },
            error: function () {
                alert(`Erro ao carregar ${selectId}.`);
            }
        });
    }

    loadSelectOptions('get_viaturas.php', 'tipo_veiculo', 'id', 'matricula');
    loadSelectOptions('get_usuarios_motoristas.php', 'tipo_usuario', 'id', 'nome');
    loadSelectOptions('get_usuarios_cobradores.php', 'tipo_usuario', 'id', 'nome');

    // Inicializar o mapa e monitorar localização da viatura
    let map, marker;
    const viaturaId = 1; // Exemplo de ID da viatura

    function initMap() {
        map = new google.maps.Map(document.getElementById('map'), {
            center: { lat: -25.9692, lng: 32.5732 }, // Coordenadas de Maputo
            zoom: 14
        });

        marker = new google.maps.Marker({
            position: { lat: -25.9692, lng: 32.5732 },
            map: map,
            title: 'Localização da Viatura'
        });

        // Atualizar a localização da viatura a cada 5 segundos
        setInterval(updateViaturaLocation, 5000);
    }

    function updateViaturaLocation() {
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
                console.error('Erro ao atualizar localização da viatura.');
            }
        });
    }

    initMap();

    // Submeter formulário de registro de viagem
    $('#form-registro-viagem').on('submit', function (event) {
        event.preventDefault();
        const formData = $(this).serialize();

        $.ajax({
            type: 'POST',
            url: 'registro_viagem.php',
            data: formData,
            success: function (response) {
                alert(response);
                loadViagens();
            },
            error: function () {
                alert('Erro ao registrar viagem.');
            }
        });
    });

    // Função genérica para carregar dados e renderizar tabelas
    function loadTableData(url, tableId, columns) {
        $.ajax({
            type: 'GET',
            url: url,
            success: function (data) {
                const items = JSON.parse(data);
                const tableBody = $(`#${tableId}`);
                tableBody.empty();
                items.forEach(item => {
                    const row = columns.map(col => `<td>${item[col] || ''}</td>`).join('');
                    tableBody.append(`<tr>${row}</tr>`);
                });
            },
            error: function () {
                alert(`Erro ao carregar ${tableId}.`);
            }
        });
    }

    loadTableData('get_viagens.php', 'tabela-viagens', [
        'id', 'viatura', 'motorista', 'cobrador', 'hora_partida', 'hora_destino', 'tempo_viagem'
    ]);
    loadTableData('get_viaturas.php', 'tabela-viaturas', [
        'id', 'matricula', 'cor', 'modelo', 'proprietario', 'nome_motorista', 'nome_cobrador'
    ]);
    loadTableData('get_usuarios_motoristas.php', 'tabela-motoristas', [
        'id', 'nome', 'apelido', 'data_nascimento', 'categoria_carta', 'bairro'
    ]);
    loadTableData('get_usuarios_cobradores.php', 'tabela-cobradores', [
        'id', 'nome', 'apelido', 'bairro'
    ]);
});
