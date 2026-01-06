$(document).ready(function () {
    $("#formEnviarPedido").on("submit", function (e) {
        e.preventDefault();

        let pedidos = [];

        $("#tabelaPedidos tbody tr").each(function () {
            let linha = $(this);
            pedidos.push({
                mesa_nome: linha.find(".td-mesa-nome").text(),
                mesa_numero: linha.find(".td-mesa-numero").text(),
                prato: linha.find(".td-prato").text(),
                bebida: linha.find(".td-bebida").text(),
                preco: parseFloat(linha.find(".td-preco").text().replace(" MZN", "")),
                quantidade: 1
            });
        });

        if (pedidos.length === 0) {
            $("#mensagem_pedido").html("<p style='color:red;'>Adicione pelo menos um item.</p>");
            return;
        }

        $.ajax({
            url: "salvar1_pedido.php",
            method: "POST",
            data: { dados_pedido: JSON.stringify(pedidos) },
            dataType: "json",
            success: function (resposta) {
                if (resposta.status === "sucesso") {
                    $("#mensagem_pedido").html("<p style='color:green;'>" + resposta.mensagem + "</p>");
                    $("#tabelaPedidos tbody").empty();
                    $("#totalItens").text("0");
                    $("#precoTotal").text("0 MZN");
                } else {
                    $("#mensagem_pedido").html("<p style='color:red;'>" + resposta.mensagem + "</p>");
                }
            },
            error: function () {
                $("#mensagem_pedido").html("<p style='color:red;'>Erro no servidor.</p>");
            }
        });
    });
});
