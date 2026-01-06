$("#view-trip-history").on("click", function () {
    const vehicle_number = $("#history-vehicle-number").val();

    if (vehicle_number) {
        $.get("get_trip_history.php", { vehicle_number }, function (data) {
            const trips = JSON.parse(data);

            if (trips.length > 0) {
                let historyHtml = "<h3>Histórico de Viagens:</h3><ul>";
                trips.forEach(trip => {
                    historyHtml += `
                        <li>
                            Partida: ${trip.departure_time}, 
                            Chegada: ${trip.arrival_time}, 
                            Passageiros: ${trip.total_passengers}
                        </li>`;
                });
                historyHtml += "</ul>";
                $("#trip-history-info").html(historyHtml);
            } else {
                $("#trip-history-info").html("<p>Nenhum histórico encontrado para este veículo.</p>");
            }
        });
    } else {
        alert("Por favor, insira o número do veículo.");
    }
});

