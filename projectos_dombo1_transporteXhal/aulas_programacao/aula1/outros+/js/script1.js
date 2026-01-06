$(document).ready(function() {
    // Preenche os produtos no select
    $.getJSON('php/listar_produtos.php', function(data) {
      let select = $('#selecionar_produto');
      select.empty();
      $.each(data, function(index, produto) {
        select.append(`<option value="${produto.id_produto}">${produto.nome_produto}</option>`);
      });
    });
  
    // Atualiza produto
    $('#formAtualizar').submit(function(e) {
      e.preventDefault();
  
      $.ajax({
        type: "POST",
        url: "php/atualizar_produto.php",
        data: $(this).serialize(),
        success: function(response) {
          $('#resultadoAtualizacao').html(response);
  
          // Buscar total atualizado do produto
          const produtoID = $('#selecionar_produto').val();
          $.get(`php/obter_quantidade.php?id=${produtoID}`, function(qtd) {
            $('#resultadoAtualizacao').append(`<br>📦 Total Atual: ${qtd} unidades`);
          });
        }
      });
    });
  });
  