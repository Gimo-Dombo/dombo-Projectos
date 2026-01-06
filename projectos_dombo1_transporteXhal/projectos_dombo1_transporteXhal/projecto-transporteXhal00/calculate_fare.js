$("#calculate-fare").on("click", function () {
    const distance = $("#distance").val();
    const rate_per_km = $("#rate-per-km").val();

    if (distance && rate_per_km) {
        $.post("calculate_fare.php", { distance, rate_per_km }, function (data) {
            const response = JSON.parse(data);
            $("#fare-result").html(`<p><strong>Tarifa Total:</strong> ${response.fare} MZN</p>`);
        });
    } else {
        alert("Por favor, insira a distância e a tarifa por quilômetro.");
    }
});

