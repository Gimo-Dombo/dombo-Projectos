$("#calculate-route").on("click", function () {
    const start = $("#start-point").val();
    const end = $("#end-point").val();

    if (start && end) {
        $.post("route.php", { start: start, end: end }, function (data) {
            const result = JSON.parse(data);
            $("#route-details").html(`Distância: ${result.distance} km<br>Preço Total: ${result.cost} MZN`);
        });
    }
});

