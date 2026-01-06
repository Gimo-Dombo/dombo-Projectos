$(document).ready(function () {
    $('.btn-toggle').click(function () {
      const id = $(this).data('id');
      const modo_plus = $(this).data('status');
  
      $.ajax({
        type: 'POST',
        url: 'atualizar_modo_plus.php',
        data: { id: id, modo_plus: modo_plus },
        success: function (res) {
          const resposta = JSON.parse(res);
          $('#mensagem').text(resposta.mensagem);
          setTimeout(() => {
            location.reload(); // recarrega para atualizar tabela
          }, 1500);
        },
        error: function () {
          $('#mensagem').text("Erro de conexão.");
        }
      });
    });
  });
  
  document.querySelectorAll(".btn-toggle").forEach(btn => {
    btn.addEventListener("click", function () {
      const id = this.getAttribute("data-id");
      const status = this.getAttribute("data-status");
  
      fetch("alterar_modo_plus.php", {
        method: "POST",
        headers: {
          "Content-Type": "application/x-www-form-urlencoded"
        },
        body: `id=${id}&status=${status}`
      })
      .then(res => res.text())
      .then(data => {
        document.getElementById("mensagem").innerText = data;
        setTimeout(() => location.reload(), 1000); // atualiza após 1s
      });
    });
  });
  