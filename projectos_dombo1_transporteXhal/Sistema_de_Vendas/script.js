$(document).ready(function () {
    // Função para definir as unidades com base na categoria
    function atualizarUnidades() {
        let categoria = $('#categoriaProduto').val();
        let unidades = {
            alimentos: ['kg', 'gramas', 'caneca', 'copo'],
            bebidas: ['litros', 'mililitros', 'caixa', 'embalagem', 'metade-embalagem', 'metade-caixa', 'unidade'],
            outros: ['kg', 'unidade', 'caixa']
        };

        let options = unidades[categoria] ? unidades[categoria].map(u => `<option value="${u}">${u}</option>`).join('') : '';
        $('#unidadeProduto').html(options);
    }

    // Atualizar unidades quando a categoria mudar
    $('#categoriaProduto').change(atualizarUnidades);
    atualizarUnidades(); // Inicializa as unidades ao carregar a página

    // Carregar lista de produtos no select de venda
    function carregarProdutos() {
        $.ajax({
            url: 'get_products.php',
            type: 'GET',
            dataType: 'json',
            success: function (produtos) {
                if (produtos.length > 0) {
                    var options = produtos.map(p => `<option value="${p.id}" data-unidade="${p.unidade}">${p.nome} - ${p.unidade}</option>`).join('');
                    $('#produtoVenda').html(options);
                    atualizarUnidadeVenda();
                } else {
                    $('#produtoVenda').html('<option value="">Nenhum produto disponível</option>');
                    $('#unidadeVenda').html('<option value="">--</option>');
                }
            }
        });
    }

    // Atualizar unidade ao selecionar um produto na venda
    function atualizarUnidadeVenda() {
        var unidade = $('#produtoVenda option:selected').attr('data-unidade');
        $('#unidadeVenda').html(`<option value="${unidade}">${unidade}</option>`);
    }

    $('#produtoVenda').change(atualizarUnidadeVenda);

    // Registrar Produto
    $('#formProduto').submit(function (e) {
        e.preventDefault();
        $.ajax({
            url: 'register_product.php',
            type: 'POST',
            data: {
                nome: $('#produtoNome').val(),
                categoria_id: $('#categoriaProduto').val(),
                preco: $('#produtoPreco').val(),
                quantidade: $('#produtoQuantidade').val(),
                unidade: $('#unidadeProduto').val()
            },
            dataType: 'json',
            success: function (res) {
                alert(res.message);
                if (res.status === 'success') {
                    $('#formProduto')[0].reset();
                    atualizarUnidades();
                    carregarProdutos();
                }
            }
        });
    });

    // Registrar Venda
    $('#formVenda').submit(function (e) {
        e.preventDefault();
        $.ajax({
            url: 'register_sale.php',
            type: 'POST',
            data: {
                produto_id: $('#produtoVenda').val(),
                quantidade: $('#quantidadeVenda').val(),
                usuario_id: $('#usuarioId').val()
            },
            dataType: 'json',
            success: function (res) {
                alert(res.message);
                if (res.status === 'success') {
                    $('#formVenda')[0].reset();
                    carregarProdutos();
                }
            }
        });
    });

    // Carregar produtos na inicialização
    carregarProdutos();
});
