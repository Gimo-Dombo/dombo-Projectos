document.addEventListener("DOMContentLoaded", function () {
    const form = document.getElementById("pedidoForm");

    form.addEventListener("submit", function (e) {
        e.preventDefault();
        const formData = new FormData(form);

        fetch("processar_pedido2.php", {
            method: "POST",
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            document.getElementById("mensagem").innerHTML = `<p>${data.mensagem}</p>`;
            if (data.sucesso) {
                form.reset();
            }
        })
        .catch(error => console.error("Erro ao enviar pedido:", error));
    });
});