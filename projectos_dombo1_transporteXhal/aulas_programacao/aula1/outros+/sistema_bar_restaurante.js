$(document).ready(function () {
    $('#pedidoForm').on('submit', function (e) {
      e.preventDefault();
      $.ajax({
        url: 'pedido1.php',
        type: 'POST',
        data: $(this).serialize(),
        success: function (res) {
          $('#mensagem').html("✅ Pedido enviado com sucesso!");
          $('#pedidoForm')[0].reset();
        },
        error: function () {
          $('#mensagem').html("❌ Erro ao enviar pedido.");
        }
      });
    });
  });
  