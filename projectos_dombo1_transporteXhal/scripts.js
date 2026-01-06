$(document).ready(function() {
    // Carregar opções de viaturas, motoristas e cobradores dinamicamente
    $.ajax({
        type: 'GET',
        url: 'get_viaturas.php',
        success: function(data) {
            var viaturas = JSON.parse(data);
            viaturas.forEach(function(viatura) {
                $('#viatura').append('<option value="' + viatura.id + '">' + viatura.matricula + '</option>');
            });
        },
        error: function() {
            alert('Erro ao carregar viaturas.');
        }
    });

    $.ajax({
        type: 'GET',
        url: 'get_usuarios_motoristas.php',
        success: function(data) {
            var motoristas = JSON.parse(data);
            motoristas.forEach(function(motorista) {
                $('#motorista').append('<option value="' + usuarios.id + '">' + usuarios.nome + '</option>');
            });
        },
        error: function() {
            alert('Erro ao carregar motoristas.');
        }
    });

    $.ajax({
        type: 'GET',
        url: 'get_usuarios_cobradores.php',
        success: function(data) {
            var cobradores = JSON.parse(data);
            cobradores.forEach(function(cobrador) {
                $('#cobrador').append('<option value="' + cobrador.id + '">' + cobrador.nome + '</option>');
            });
        },
        error: function() {
            alert('Erro ao carregar cobradores.');
        }
    });

    // Inicializar o mapa
    var map;
    var marker;
    var viaturaId = 1; // Exemplo de ID da viatura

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
            success: function(data) {
                var location = JSON.parse(data);
                var latLng = new google.maps.LatLng(location.latitude, location.longitude);
                marker.setPosition(latLng);
                map.setCenter(latLng);
            },
            error: function() {
                alert('Erro ao atualizar localização da viatura.');
            }
        });
    }

    initMap();

    // Submeter formulário de registro de viagem
    $('#form-registro-viagem').on('submit', function(event) {
        event.preventDefault();
        var formData = $(this).serialize();

        $.ajax({
            type: 'POST',
            url: 'registro_viagem.php',
            data: formData,
            success: function(response) {
                alert(response);
            },
            error: function() {
                alert('Erro ao registrar viagem.');
            }
        });
    });

    // Carregar viagens
    function loadViagens() {
        $.ajax({
            type: 'GET',
            url: 'get_viagens.php',
            success: function(data) {
                var viagens = JSON.parse(data);
                var tabela = $('#tabela-viagens');
                tabela.empty();
                viagens.forEach(function(viagem) {
                    tabela.append('<tr><td>' + viagem.id + '</td><td>' + viagem.viatura + '</td><td>' + viagem.motorista + '</td><td>' + viagem.cobrador + '</td><td>' + viagem.hora_partida + '</td><td>' + viagem.hora_destino + '</td><td>' + viagem.tempo_viagem + '</td></tr>');
                });
            },
            error: function() {
                alert('Erro ao carregar viagens.');
            }
        });
    }

    loadViagens();

    // Carregar viaturas
    function loadViaturas() {
        $.ajax({
            type: 'GET',
            url: 'get_viaturas.php',
            success: function(data) {
                var viaturas = JSON.parse(data);
                var tabela = $('#tabela-viaturas');
                tabela.empty();
                viaturas.forEach(function(viatura) {
                    tabela.append('<tr><td>' + viatura.id + '</td><td>' + viatura.matricula + '</td><td>' + viatura.cor + '</td><td>' + viatura.modelo + '</td><td>' + viatura.proprietario + '</td><td>' + viatura.nome_motorista + '</td><td>' + viatura.nome_cobrador + '</td></tr>');
                });
            },
            error: function() {
                alert('Erro ao carregar viaturas.');
            }
        });
    }

    loadViaturas();

    // Carregar motoristas
    function loadMotoristas() {
        $.ajax({
            type: 'GET',
            url: 'get_usuarios_motoristas.php',
            success: function(data) {
                var motoristas = JSON.parse(data);
                var tabela = $('#tabela-motoristas');
                tabela.empty();
                motoristas.forEach(function(motorista) {
                    tabela.append('<tr><td>' + usuarios.id + '</td><td>' + usuarios.nome + '</td><td>' + motorista.apelido + '</td><td>' + motorista.data_nascimento + '</td><td>' + motorista.categoria_carta + '</td><td>' + motorista.bairro + '</td></tr>');
                });
            },
            error: function() {
                alert('Erro ao carregar motoristas.');
            }
        });
    }

    loadMotoristas();

    // Carregar cobradores
    function loadCobradores() {
        $.ajax({
            type: 'GET',
            url: 'get_usuarios_cobradores.php',
            success: function(data) {
                var cobradores = JSON.parse(data);
                var tabela = $('#tabela-cobradores');
                tabela.empty();
                cobradores.forEach(function(cobrador) {
                    tabela.append('<tr><td>' + cobrador.id + '</td><td>' + cobrador.nome + '</td><td>' + cobrador.apelido + '</td><td>' + cobrador.bairro + '</td></tr>');
                });
            },
            error: function() {
                alert('Erro ao carregar cobradores.');
            }
        });
    }

    loadCobradores();
});
