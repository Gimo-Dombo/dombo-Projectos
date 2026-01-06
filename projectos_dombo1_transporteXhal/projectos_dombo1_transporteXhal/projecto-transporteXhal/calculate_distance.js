$("#calculate-distance").on("click", function () {
    const start_lat = parseFloat($("#start-lat").val());
    const start_lng = parseFloat($("#start-lng").val());
    const end_lat = parseFloat($("#end-lat").val());
    const end_lng = parseFloat($("#end-lng").val());
    const rate_per_km = parseFloat($("#rate-per-km").val());

    if (start_lat && start_lng && end_lat && end_lng && rate_per_km) {
        $.post("calculate_distance.php", { start_lat, start_lng, end_lat, end_lng, rate_per_km }, function (data) {
            const result = JSON.parse(data);
            $("#distance-info").html(`
                <p><strong>Distância:</strong> ${result.distance} km</p>
                <p><strong>Custo Total:</strong> ${result.total_cost} MZN</p>
            `);
        });
    } else {
        alert("Por favor, preencha todos os campos corretamente.");
    }
});

