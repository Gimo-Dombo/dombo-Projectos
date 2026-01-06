document.addEventListener("DOMContentLoaded", () => {
    const form = document.getElementById("pedidoForm");
    const inputs = form.querySelectorAll("input[type='number']");
    const listaResumo = document.getElementById("listaResumo");
    const totalPedido = document.getElementById("totalPedido");
  
    function atualizarResumo() {
      listaResumo.innerHTML = "";
      let total = 0;
  
      inputs.forEach(input => {
        const quantidade = parseInt(input.value);
        if (quantidade > 0) {
          const container = input.closest(".item-cardapio") || input.closest(".item-bar");
          const nome = container.querySelector("h3").innerText;
          const precoTexto = container.querySelector("p strong + text, p + p").innerText || "";
          const preco = parseFloat(container.querySelector("p:last-of-type").innerText.replace(/[^\d,]/g, "").replace(",", "."));
  
          const subtotal = quantidade * preco;
          total += subtotal;
  
          const li = document.createElement("li");
          li.textContent = `${nome} - ${quantidade} x MZN ${preco.toFixed(2)} = MZN ${subtotal.toFixed(2)}`;
          listaResumo.appendChild(li);
        }
      });
  
      totalPedido.innerHTML = `<strong>Total:</strong> MZN ${total.toFixed(2).replace(".", ",")}`;
    }
  
    inputs.forEach(input => {
      input.addEventListener("input", () => {
        if (input.value < 0) input.value = 0;
        atualizarResumo();
      });
    });
  
    form.addEventListener("submit", function (e) {
      let pedidoValido = false;
  
      inputs.forEach(input => {
        if (parseInt(input.value) > 0) pedidoValido = true;
      });
  
      if (!pedidoValido) {
        e.preventDefault();
        alert("Por favor, selecione pelo menos um item do cardápio.");
      }
    });
    
  
    atualizarResumo();
  });
  
// Enviar pedido
//     $("#formPedido").submit(function (e) {
//       e.preventDefault();
//       const detalhes = [];
//       let total = 0;
//       $(".quantidade-prato, .quantidade-bebida").each(function () {
//         const qtd = parseInt($(this).val());
//         if (qtd > 0) {
//           const nome = $(this).data("nome");
//           const preco = parseFloat($(this).data("preco"));
//           const subtotal = qtd * preco;
//           total += subtotal;
//           detalhes.push(`${qtd}x ${nome} (${subtotal.toFixed(2)} MT)`);
//         }
//       });
//
//       const mesa = $("#mesa").val();
//       const funcionario = $("#funcionario").val();
//       const pedido = {
//         mesa: mesa,
//         funcionario: funcionario,
//         pratos: pratos,
//         bebidas: bebidas,
//         total: total,
//         detalhes: detalhes.join(", ")
//       };
//
//       $.ajax({
//         type: "POST",
//         url: "php/registrar_pedido.php",
//         data: pedido,
//         success: function (response) {
//           alert("Pedido registrado com sucesso!");
//           $("#formPedido")[0].reset();
//           $("#listaResumo").empty();
//           $("#totalPedido").html("Total: 0.00 MT");
//         },
//         error: function () {
//           alert("Erro ao registrar o pedido.");
//         }
//       });
//     });
//   });
//   });
//     });
//       data: JSON.stringify(pedido),
//         contentType: "application/json",
//         success: function (res) {
//           alert("Pedido registrado com sucesso!");
//           $("#formPedido")[0].reset();
//           $("#listaResumo").empty();
//           $("#totalPedido").html("Total: 0.00 MT");
//         },
//         error: function () {
//           alert("Erro ao registrar o pedido.");
//         }
//       });
//     }
//   });
//         error: function () {
//           alert("Erro ao registrar o pedido.");
//         }
//       });
//     });
//     });
//       alert("Pedido registrado com sucesso!");
//       $("#formPedido")[0].reset();
//       $("#listaResumo").empty();
//       $("#totalPedido").html("Total: 0.00 MT");
//         error: function () {
//           alert("Erro ao registrar o pedido.");
//         }
//       });
//     });
//     });
//     });
//     });
//     });
//     });
//     });
//     });
//     });
//     });
//     });  
//     });
//     });

  document.addEventListener("DOMContentLoaded", () => {
    const form = document.getElementById("pedidoForm");
  
    form.addEventListener("submit", function (e) {
      const quantidades = form.querySelectorAll("input[type='number']");
      let pedidoValido = false;
  
      quantidades.forEach(input => {
        if (parseInt(input.value) > 0) {
          pedidoValido = true;
        }
      });
  
      if (!pedidoValido) {
        e.preventDefault();
        alert("Por favor, selecione pelo menos um item do cardápio.");
      }
    });

    function mostrarAjuda() {
        document.getElementById('modal-ajuda').style.display = 'block';
      }
      
      function fecharAjuda() {
        document.getElementById('modal-ajuda').style.display = 'none';
      }
      
      // Mostrar alerta se redirecionado com sucesso
      window.addEventListener("load", function () {
        const urlParams = new URLSearchParams(window.location.search);
        if (urlParams.get("success") === "1") {
          const alerta = document.getElementById("alerta-sucesso");
          alerta.style.display = "block";
          setTimeout(() => {
            alerta.style.display = "none";
          }, 4000);
        }
      });
mostrarAjuda();
      fecharAjuda();          
  
    // Atualização dinâmica de valores totais (se tiver estrutura para isso no futuro)
    const inputs = document.querySelectorAll("input[type='number']");
    inputs.forEach(input => {
      input.addEventListener("input", () => {
        if (input.value < 0) input.value = 0;
      });
    });
  });
  
  