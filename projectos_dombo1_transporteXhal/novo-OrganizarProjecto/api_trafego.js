function initMap() {
    var map = L.map('map').setView([-25.9667, 32.5833], 12); // Coordenadas iniciais para Maputo

    // Usando OpenStreetMap como camada base
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
    }).addTo(map);

    // Adicionando camada de tráfego do Google Maps
    var trafficLayer = L.tileLayer('https://mt1.google.com/vt/lyrs=m,traffic&x={x}&y={y}&z={z}', {
        attribution: '&copy; <a href="https://maps.google.com">Google Maps</a>'
    });
    trafficLayer.addTo(map);

    // Opcional: Adicionar viaturas disponíveis e em circulação
    fetch('dashboard_passageiro.php?action=getViaturasDisponiveis')
        .then(response => response.json())
        .then(data => {
            data.forEach(viatura => {
                var marker = L.marker([parseFloat(viatura.latitude), parseFloat(viatura.longitude)])
                    .addTo(map)
                    .bindPopup(viatura.modelo + ' (Disponível)');
            });
        });

    fetch('dashboard_passageiro.php?action=getViaturasEmCirculacao')
        .then(response => response.json())
        .then(data => {
            data.forEach(viatura => {
                var marker = L.marker([parseFloat(viatura.latitude), parseFloat(viatura.longitude)])
                    .addTo(map)
                    .bindPopup(viatura.modelo + ' (Em Circulação)');
            });
        });
}

window.onload = initMap;
