$("#define-route").on("click", function () {
    const origin = $("#route-origin").val();
    const destination = $("#route-destination").val();

    if (origin && destination) {
        $.post("define_routes.php", { origin, destination }, function (data) {
            const route = JSON.parse(data);

            $("#route-info").html(`
                <p><strong>Origem:</strong> ${route.origin}</p>
                <p><strong>Destino:</strong> ${route.destination}</p>
                <p><strong>Distância:</strong> ${route.distance} km</p>
            `);
        });
    } else {
        alert("Por favor, insira origem e destino.");
    }
});

