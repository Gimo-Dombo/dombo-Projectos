$("#register-passengers").on("click", function () {
    const route_id = $("#route-id").val();
    const boarding = $("#boarding-passengers").val();
    const alighting = $("#alighting-passengers").val();

    if (route_id && boarding && alighting) {
        $.post("passenger.php", { route_id, boarding, alighting }, function (data) {
            const response = JSON.parse(data);

            if (response.status === "success") {
                alert("Registro de passageiros concluído!");
            } else {
                alert("Erro ao registrar passageiros.");
            }
        });
    }
});

