<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mapa em Tempo Real</title>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script async defer
        src="https://maps.googleapis.com/maps/api/js?key=SUA_CHAVE_DE_API&callback=initMap">
    </script>
</head>
<body>
    <h1>Mapa em Tempo Real</h1>
    <div id="map" style="height: 500px; width: 100%;"></div>

    <script>
        function initMap() {
            const map = new google.maps.Map(document.getElementById('map'), {
                center: { lat: -18.665695, lng: 35.529562 }, // Coordenadas de Moçambique
                zoom: 6
            });

            // Atualizar marcadores a cada 5 segundos
            setInterval(() => {
                $.ajax({
                    url: 'viaturas.php',
                    method: 'GET',
                    dataType: 'json',
                    success: function(data) {
                        data.forEach(viatura => {
                            if (viatura.viagens.length > 0) {
                                const viagem = viatura.viagens[0];
                                const marker = new google.maps.Marker({
                                    position: { lat: parseFloat(viagem.lat), lng: parseFloat(viagem.lng) },
                                    map: map,
                                    title: viatura.matricula
                                });
                            }
                        });
                    }
                });
            }, 5000);
        }
    </script>
</body>
</html>