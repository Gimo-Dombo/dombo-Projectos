$("#register-passenger-log").on("click", function () {
    const vehicle_number = $("#log-vehicle-number").val();
    const stop_name = $("#log-stop-name").val();
    const boarding_passengers = $("#boarding-passengers").val();
    const alighting_passengers = $("#alighting-passengers").val();

    if (vehicle_number && stop_name && boarding_passengers && alighting_passengers) {
        $.post("passenger_log.php", { 
            vehicle_number, 
            stop_name, 
            boarding_passengers, 
            alighting_passengers 
        }, function (data) {
            const response = JSON.parse(data);

            if (response.status === "success") {
                alert(response.message);
                $("#passenger-log-form")[0].reset();
            } else {
                alert("Erro ao registrar o log de passageiros.");
            }
        });
    } else {
        alert("Por favor, preencha todos os campos.");
    }
});

