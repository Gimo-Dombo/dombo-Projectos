$("#generate-passenger-report").on("click", function () {
    const route_id = $("#report-route-id").val();

    if (route_id) {
        $.get("passengers_report.php", { route_id }, function (data) {
            const report = JSON.parse(data);

            $("#passenger-report").html(`
                <p><strong>Rota:</strong> ${report.route_id}</p>
                <p><strong>Total de Passageiros:</strong> ${report.total_passengers}</p>
            `);
        });
    } else {
        alert("Por favor, insira a ID da rota.");
    }
});

