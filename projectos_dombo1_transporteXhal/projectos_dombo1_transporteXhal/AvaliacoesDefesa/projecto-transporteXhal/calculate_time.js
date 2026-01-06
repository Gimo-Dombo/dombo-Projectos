$("#calculate-time").on("click", function () {
    const start_time = $("#start-time").val();
    const end_time = $("#end-time").val();

    if (start_time && end_time) {
        $.post("calculate_time.php", { start_time, end_time }, function (data) {
            const result = JSON.parse(data);
            $("#travel-time").html(`Duração da Viagem: ${result.hours} horas e ${result.minutes} minutos`);
        });
    }
});

