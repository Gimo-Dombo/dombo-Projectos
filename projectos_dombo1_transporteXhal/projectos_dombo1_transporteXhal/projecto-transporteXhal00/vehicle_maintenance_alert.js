$("#check-maintenance-alerts").on("click", function () {
    $.get("vehicle_maintenance_alert.php", function (data) {
        const vehicles = JSON.parse(data);
        if (vehicles.length > 0) {
            let alertHtml = "<h3>Alertas de Manutenção:</h3><ul>";
            vehicles.forEach(vehicle => {
                alertHtml += `
                    <li>
                        Veículo: ${vehicle.vehicle_number}, 
                        Quilometragem: ${vehicle.mileage} km
                    </li>`;
            });
            alertHtml += "</ul>";
            $("#maintenance-alerts").html(alertHtml);
        } else {
            $("#maintenance-alerts").html("<p>Todos os veículos estão em boas condições.</p>");
        }
    });
});

