$("#get-weather").on("click", function () {
    const city = $("#weather-city").val();

    if (city.trim() !== "") {
        $.post("weather.php", { city: city }, function (data) {
            const weather = JSON.parse(data);

            if (weather.cod === 200) {
                const description = weather.weather[0].description;
                const temp = weather.main.temp;
                const humidity = weather.main.humidity;

                $("#weather-info").html(`
                    <p><strong>Clima:</strong> ${description}</p>
                    <p><strong>Temperatura:</strong> ${temp}°C</p>
                    <p><strong>Humidade:</strong> ${humidity}%</p>
                `);
            } else {
                $("#weather-info").html(`<p>Erro ao buscar previsão do tempo.</p>`);
            }
        });
    }
});

