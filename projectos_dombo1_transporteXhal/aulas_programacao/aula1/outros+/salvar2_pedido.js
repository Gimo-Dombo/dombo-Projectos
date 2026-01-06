$(document).ready(function() {
  $('#btnSalvarPedido').on('click', function() {
    let dadosPedido = [];

    $('.pedido').each(function() {
      let mesaNome = $(this).find('.mesa_nome').val().trim();
      let mesaNumero = $(this).find('.mesa_numero').val().trim();
      let prato = $(this).find('.prato').val().trim();
      let bebida = $(this).find('.bebida').val().trim();
      let preco = parseFloat($(this).find('.preco').val()) || 0;

      let item = [prato, bebida].filter(Boolean).join(' + ');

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
      url: 'salvar2_pedido.php',
      type: 'POST',
      data: { dados_pedido: JSON.stringify(dadosPedido) },
      success: function(response) {
        alert(response);
      },
      error: function(xhr) {
        alert('Erro ao salvar pedido.');
        console.error(xhr.responseText);
      }
    });
  });
});
