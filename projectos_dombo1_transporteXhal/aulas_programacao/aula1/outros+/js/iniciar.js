$(document).ready(function () {
    // Animação de fade nos cards ao carregar
    $(".card, .pedido-box").hide().fadeIn(800);
  
    // Exibe o cardápio do dia e do bar
    function carregarCardapio() {
      $.getJSON("php/obter_cardapio_dia.php", function (dados) {
        $("#cardapioDia").empty();
        dados.forEach(prato => {
          $("#cardapioDia").append(`
            <div class="card animate-card">
              <img src="uploads/${prato.imagem}" alt="${prato.nome_prato}">
              <h3>${prato.nome_prato}</h3>
              <p>Preço: ${parseFloat(prato.preco).toFixed(2)} MT</p>
              <input type="number" min="0" value="0" data-id="${prato.id}" data-nome="${prato.nome_prato}" data-preco="${prato.preco}" class="quantidade-prato">
            </div>
          `);
        });
      });
  
      $.getJSON("php/obter_cardapio_bar.php", function (dados) {
        $("#cardapioBar").empty();
        dados.forEach(bebida => {
          $("#cardapioBar").append(`
            <div class="card animate-card">
              <img src="uploads/${bebida.imagem}" alt="${bebida.nome_bebida}">
              <h3>${bebida.nome_bebida}</h3>
              <p>Preço: ${parseFloat(bebida.preco).toFixed(2)} MT</p>
              <input type="number" min="0" value="0" data-id="${bebida.id}" data-nome="${bebida.nome_bebida}" data-preco="${bebida.preco}" class="quantidade-bebida">
            </div>
          `);
        });
      });
    }
  
    carregarCardapio();
  
    // Calcular total em tempo real
    function calcularTotal() {
      let total = 0;
      let detalhes = [];
  
      $(".quantidade-prato, .quantidade-bebida").each(function () {
        const qtd = parseInt($(this).val());
        if (qtd > 0) {
          const nome = $(this).data("nome");
          const preco = parseFloat($(this).data("preco"));
          const subtotal = qtd * preco;
          total += subtotal;
          detalhes.push(`${qtd}x ${nome} (${subtotal.toFixed(2)} MT)`);
        }
      });
  
      $("#totalPedido").html(`Total: ${total.toFixed(2)} MT`);
      $("#detalhesPedido").html(detalhes.join("<br>"));
    }
  
    // Evento ao alterar quantidades
    $(document).on("change", ".quantidade-prato, .quantidade-bebida", function () {
      calcularTotal();
    });
  
    // Enviar pedido
    $("#formPedido").submit(function (e) {
      e.preventDefault();
      const mesa = $("#mesa").val();
      const funcionario = $("#funcionario").val();
      const pratos = [];
      const bebidas = [];
  
      $(".quantidade-prato").each(function () {
        const qtd = parseInt($(this).val());
        if (qtd > 0) {
          pratos.push({
            id: $(this).data("id"),
            quantidade: qtd,
            preco: $(this).data("preco")
          });
        }
      });
  
      $(".quantidade-bebida").each(function () {
        const qtd = parseInt($(this).val());
        if (qtd > 0) {
          bebidas.push({
            id: $(this).data("id"),
            quantidade: qtd,
            preco: $(this).data("preco")
          });
        }
      });
  
      if (!mesa || !funcionario) {
        alert("Por favor, selecione a mesa e o funcionário.");
        return;
      }
  
      if (pratos.length === 0 && bebidas.length === 0) {
        alert("Adicione ao menos um prato ou bebida.");
        return;
      }
  
      $.ajax({
        url: "php/registrar_pedido.php",
        type: "POST",
        data: JSON.stringify({
          mesa: mesa,
          funcionario: funcionario,
          pratos: pratos,
          bebidas: bebidas
        }),
        contentType: "application/json",
        success: function (res) {
          alert("Pedido enviado com sucesso!");
          $(".quantidade-prato, .quantidade-bebida").val(0);
          calcularTotal();
        },
        error: function () {
          alert("Erro ao registrar o pedido.");
        }
      });
    });
  
    // Animações com IntersectionObserver para cards
    const observer = new IntersectionObserver(entries => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          entry.target.classList.add("show");
        }
      });
    });
  
    document.querySelectorAll(".animate-card").forEach(el => observer.observe(el));
  });
  