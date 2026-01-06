$(document).ready(function () {
    // Carregar produtos no select
    function carregarProdutos() {
        $.ajax({
            url: 'php/listar_produtos.php',
            method: 'GET',
            dataType: 'json',
            success: function (dados) {
                let select = $('#selecionar_produto');
                select.empty(); // limpa as opções antigas
                select.append('<option value="">-- Selecione --</option>');
                $.each(dados, function (i, produto) {
                    select.append(`<option value="${produto.id_produto}">${produto.nome_produto}</option>`);
                });
            },
            error: function () {
                alert('Erro ao carregar produtos.');
            }
        });
    }

    carregarProdutos(); // chamar ao carregar a página

    // Adicionar produto
    $('#formAdicionar').submit(function (e) {
        e.preventDefault();
        $.ajax({
            url: 'php/adicionar_produto.php',
            method: 'POST',
            data: $(this).serialize(),
            success: function (resposta) {
                alert(resposta);
                $('#formAdicionar')[0].reset();
                carregarProdutos();
            },
            error: function () {
                alert('Erro ao adicionar produto.');
            }
        });
    });

    // Atualizar produto
    $('#formAtualizar').submit(function (e) {
        e.preventDefault();
        $.ajax({
            url: 'php/atualizar_produto.php',
            method: 'POST',
            data: $(this).serialize(),
            success: function (resposta) {
                $('#resultadoAtualizacao').html(resposta);
            },
            error: function () {
                $('#resultadoAtualizacao').html('❌ Erro ao atualizar o produto.');
            }
        });
    });
});
