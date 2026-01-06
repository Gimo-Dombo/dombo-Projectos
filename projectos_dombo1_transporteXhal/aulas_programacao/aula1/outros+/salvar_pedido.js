$(document).ready(function() {
    $('#btnSalvarPedido').on('click', function() {
        let dadosPedido = [];

        // Suponha que você tenha vários pedidos (exemplo: várias mesas)
        $('.pedido').each(function() {
            let mesaNome = $(this).find('.mesa_nome').val() || '';
            let mesaNumero = $(this).find('.mesa_numero').val() || 0;
            let prato = $(this).find('.prato').val() || '';
            let bebida = $(this).find('.bebida').val() || '';
            let preco = $(this).find('.preco').val() || 0;

            // Criar o campo 'item' combinando prato + bebida
            let item = '';
            if (prato !== '' && bebida !== '') {
                item = prato + ' + ' + bebida;
            } else if (prato !== '') {
                item = prato;
            } else if (bebida !== '') {
                item = bebida;
            }

            dadosPedido.push({
                mesa_nome: mesaNome,
                mesa_numero: mesaNumero,
                prato: prato,
                bebida: bebida,
                preco: preco,
                item: item
            });
        });

        $.ajax({
            url: 'salvar_pedido.php',
            type: 'POST',
            data: {
                dados_pedido: JSON.stringify(dadosPedido)
            },
            success: function(response) {
                alert(response);
            },
            error: function(xhr, status, error) {
                console.error(error);
                alert('Erro ao salvar pedido.');
            }
        });
    });
});
