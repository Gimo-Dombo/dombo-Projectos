$("#register-owner-vehicle").on("click", function () {
    const owner_name = $("#owner-name").val();
    const owner_contact = $("#owner-contact").val();
    const vehicle_number = $("#vehicle-number").val();
    const vehicle_type = $("#vehicle-type").val();

    if (owner_name && owner_contact && vehicle_number && vehicle_type) {
        $.post("register_owner_vehicle.php", { 
            owner_name, 
            owner_contact, 
            vehicle_number, 
            vehicle_type 
        }, function (data) {
            const response = JSON.parse(data);

            if (response.status === "success") {
                alert(response.message);
                $("#owner-vehicle-form")[0].reset();
            } else {
                alert("Erro ao registrar proprietário e veículo.");
            }
        });
    } else {
        alert("Por favor, preencha todos os campos.");
    }
});

