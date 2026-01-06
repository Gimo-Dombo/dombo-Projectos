$(document).ready(function () {
    // Carregar pratos e bebidas
    $.getJSON("carregar_opcoes.php", function (data) {
      data.pratos.forEach(function (item) {
        $("#selectUpdateCardapio").append(`<option value="${item.nome}" data-preco="${item.preco}">${item.nome} - ${item.preco} MZN</option>`);
      });
      data.bebidas.forEach(function (item) {
        $("#selectUpdateBar").append(`<option value="${item.nome}" data-preco="${item.preco}">${item.nome} - ${item.preco} MZN</option>`);
      });
    });
  
    let totalItens = 0;
    let precoTotal = 0;
  
    $("#adicionarPedido").click(function () {
      const nomeMesa = $("#mesa_nome").val();
      const numeroMesa = $("#mesa_numero").val();
      const prato = $("#selectUpdateCardapio").val();
      const bebida = $("#selectUpdateBar").val();
      const precoPrato = parseFloat($("#selectUpdateCardapio option:selected").data("preco") || 0);
      const precoBebida = parseFloat($("#selectUpdateBar option:selected").data("preco") || 0);
      const preco = precoPrato + precoBebida;
  
      if (!nomeMesa || !numeroMesa || (!prato && !bebida)) {
        alert("Preencha todos os campos necessários.");
        return;
      }
  
      $("#tabelaPedidos tbody").append(`
        <tr>
          <td>${nomeMesa}</td>
          <td>${numeroMesa}</td>
          <td>${prato || '-'}</td>
          <td>${bebida || '-'}</td>
          <td>${preco.toFixed(2)} MZN</td>
          <td><button type="button" class="remover">Remover</button></td>
        </tr>
      `);
  
      totalItens++;
      precoTotal += preco;
  
      $("#totalItens").text(totalItens);
      $("#precoTotal").text(precoTotal.toFixed(2) + " MZN");
    });
  
    $(document).on("click", ".remover", function () {
      const preco = parseFloat($(this).closest("tr").find("td:eq(4)").text());
      precoTotal -= preco;
      totalItens--;
      $(this).closest("tr").remove();
  
      $("#totalItens").text(totalItens);
      $("#precoTotal").text(precoTotal.toFixed(2) + " MZN");
    });
  
    $("#formEnviarPedido").submit(function (e) {
      e.preventDefault();
  
      let pedidos = [];
      $("#tabelaPedidos tbody tr").each(function () {
        pedidos.push({
          nome_mesa: $(this).find("td:eq(0)").text(),
          numero_mesa: $(this).find("td:eq(1)").text(),
          prato: $(this).find("td:eq(2)").text(),
          bebida: $(this).find("td:eq(3)").text(),
          preco: $(this).find("td:eq(4)").text()
        });
      });
  
      $("#dados_pedido").val(JSON.stringify(pedidos));
  
      $.post("salvar_pedido.php", { dados_pedido: JSON.stringify(pedidos) }, function (resposta) {
        $("#mensagem_pedido").text(resposta).css("color", "green");
        $("#tabelaPedidos tbody").empty();
        $("#totalItens").text("0");
        $("#precoTotal").text("0 MZN");
        totalItens = 0;
        precoTotal = 0;
      });
    });
  });
  