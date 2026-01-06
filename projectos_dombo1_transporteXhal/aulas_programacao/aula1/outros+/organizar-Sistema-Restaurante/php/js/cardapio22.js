$(document).ready(function () {
    $('#formCardapioDia').on('submit', function (e) {
      e.preventDefault();
  
      var formData = new FormData(this); // Pega todos os dados, incluindo imagem
  
      $.ajax({
        url: '/../inserir_cardapio.php',
        type: 'POST',
        data: formData,
        contentType: false, // importante para enviar arquivos
        processData: false,
        success: function (resposta) {
          alert(resposta); // ou exibir em uma div
          $('#formCardapioDia')[0].reset(); // limpa o formulário
        },
        error: function () {
          alert('Erro ao enviar o prato do dia!');
        }
      });
    });

      
     // Preencher campos ao selecionar prato no select
     $("#selectUpdateCardapio").change(function () {
        const option = $(this).find("option:selected");
        const id = option.val();
        const nome = option.data("nome");
        const descricao = option.data("descricao");
        const categoria = option.data("categoria");
      
        $("#update_id").val(id);
        $("#update_nome").val(nome);
        $("#update_descricao").val(descricao);
        $("#update_categoria").val(categoria);
     });
      
     // Atualizar cardápio do dia
     $("#formUpdateCardapio").submit(function (e) {
        e.preventDefault();
      
        const formData = new FormData(this);
        $.ajax({
          url: "php/atualizar_cardapio.php",
          type: "POST",
          data: formData,
          contentType: false,
          processData: false,
          success: function (res) {
             alert(res);
             $("#formUpdateCardapio")[0].reset();
             carregarCardapio();
          },
          error: function () {
             alert("Erro ao atualizar o cardápio.");
          }
        });
     });
      });  

      $(document).ready(function () {
        $('#formCardapioBar').on('submit', function (e) {
          e.preventDefault();
      
          var formData = new FormData(this); // coleta os dados do formulário, incluindo a imagem
      
          $.ajax({
            url: 'inserir_bar.php',
            type: 'POST',
            data: formData,
            contentType: false,
            processData: false,
            success: function (resposta) {
              alert(resposta); // Exibe a resposta do servidor
              $('#formCardapioBar')[0].reset(); // Limpa o formulário
            },
            error: function () {
              alert('❌ Erro ao enviar bebida!');
            }
          });
        });
      });
      