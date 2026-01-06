$("#calculate-trip-time").on("click", function () {
    const departure_time = $("#departure-time").val();
    const arrival_time = $("#arrival-time").val();

    if (departure_time && arrival_time) {
        $.post("calculate_trip_time.php", { departure_time, arrival_time }, function (data) {
            const result = JSON.parse(data);
            $("#trip-time-info").html(`
                <p><strong>Tempo Total:</strong> ${result.hours} horas, ${result.minutes} minutos, ${result.seconds} segundos</p>
            `);
        });
    } else {
        alert("Por favor, preencha os horários corretamente.");
    }
});

