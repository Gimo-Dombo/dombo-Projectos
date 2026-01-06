$("#get-weather").on("click", function () {
    const location = $("#weather-location").val();

    if (location) {
        $.get("weather_forecast.php", { location }, function (data) {
            const weather = JSON.parse(data);
            if (weather.main) {
                $("#weather-info").html(`
                    <p><strong>Local:</strong> ${weather.name}</p>
                    <p><strong>Temperatura:</strong> ${weather.main.temp} °C</p>
                    <p><strong>Clima:</strong> ${weather.weather[0].description}</p>
                `);
            } else {
                alert("Erro ao buscar previsão do tempo.");
            }
        });
    } else {
        alert("Por favor, insira uma localização.");
    }
});

