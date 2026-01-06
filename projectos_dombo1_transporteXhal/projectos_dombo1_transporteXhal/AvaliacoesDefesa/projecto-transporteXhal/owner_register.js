$("#register-owner").on("click", function () {
    const name = $("#owner-name").val();
    const vehicle_number = $("#vehicle-number").val();
    const contact = $("#owner-contact").val();

    if (name && vehicle_number && contact) {
        $.post("owner_register.php", { name, vehicle_number, contact }, function (data) {
            const response = JSON.parse(data);

            if (response.status === "success") {
                alert(response.message);
                $("#owner-form")[0].reset();
            } else {
                alert("Erro ao registrar o proprietário.");
            }
        });
    }
});

