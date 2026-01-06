$(document).ready(function() {
    // Carregar cardápios ao iniciar
    carregarCardapio();
    carregarCardapioBar();

    // Formulário Cardápio do Dia
    $('#formCardapioDia').on('submit', function(e) {
        e.preventDefault();
        
        // Validação básica
        if (!validarFormulario(this)) return;

        var formData = new FormData(this);
        var $form = $(this);
        var $button = $form.find('button[type="submit"]');
        
        // Feedback visual durante o envio
        $button.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Enviando...');

        $.ajax({
            url: 'php/inserir_cardapio.php',
            type: 'POST',
            data: formData,
            contentType: false,
            processData: false,
            success: function(resposta) {
                mostrarMensagem('#formCardapioDia', resposta, 'success');
                $form[0].reset();
                carregarCardapio();
            },
            error: function(xhr) {
                var erro = xhr.responseText || 'Erro ao enviar o prato do dia!';
                mostrarMensagem('#formCardapioDia', erro, 'error');
            },
            complete: function() {
                $button.prop('disabled', false).html('Adicionar Prato do Dia');
            }
        });
    });

    // Formulário Cardápio do Bar
    $('#formCardapioBar').on('submit', function(e) {
        e.preventDefault();
        
        if (!validarFormulario(this)) return;

        var formData = new FormData(this);
        var $form = $(this);
        var $button = $form.find('button[type="submit"]');
        
        $button.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Enviando...');

        $.ajax({
            url: 'php/inserir_bar.php',
            type: 'POST',
            data: formData,
            contentType: false,
            processData: false,
            success: function(resposta) {
                mostrarMensagem('#formCardapioBar', resposta, 'success');
                $form[0].reset();
                carregarCardapioBar();
            },
            error: function(xhr) {
                var erro = xhr.responseText || 'Erro ao enviar bebida!';
                mostrarMensagem('#formCardapioBar', erro, 'error');
            },
            complete: function() {
                $button.prop('disabled', false).html('Adicionar Bebida');
            }
        });
    });

    // Atualizar Cardápio do Dia
    $('#formAtualizaCardapioDia').on('submit', function(e) {
        e.preventDefault();
        
        if (!validarFormulario(this)) return;

        var formData = new FormData(this);
        var $form = $(this);
        var $button = $form.find('button[type="submit"]');
        
        $button.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Atualizando...');

        $.ajax({
            url: 'php/atualizar_cardapio.php',
            type: 'POST',
            data: formData,
            contentType: false,
            processData: false,
            success: function(resposta) {
                mostrarMensagem('#updateMessage', resposta, 'success');
                $form[0].reset();
                carregarCardapio();
                carregarItensParaAtualizacao();
            },
            error: function(xhr) {
                var erro = xhr.responseText || 'Erro ao atualizar o cardápio!';
                mostrarMensagem('#updateMessage', erro, 'error');
            },
            complete: function() {
                $button.prop('disabled', false).html('Atualizar Cardápio do Dia');
            }
        });
    });

    // Atualizar Cardápio do Bar
    $('#formAtualizarBar').on('submit', function(e) {
        e.preventDefault();
        
        if (!validarFormulario(this)) return;

        var formData = new FormData(this);
        var $form = $(this);
        var $button = $form.find('button[type="submit"]');
        
        $button.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Atualizando...');

        $.ajax({
            url: 'php/atualizar_bar.php',
            type: 'POST',
            data: formData,
            contentType: false,
            processData: false,
            success: function(resposta) {
                mostrarMensagem('#mensagem', resposta, 'success');
                $form[0].reset();
                carregarCardapioBar();
                carregarBebidasParaAtualizacao();
            },
            error: function(xhr) {
                var erro = xhr.responseText || 'Erro ao atualizar o item do bar!';
                mostrarMensagem('#mensagem', erro, 'error');
            },
            complete: function() {
                $button.prop('disabled', false).html('Atualizar');
            }
        });
    });

    // Carregar itens para atualização
    carregarItensParaAtualizacao();
    carregarBebidasParaAtualizacao();

    // Preencher campos ao selecionar prato para atualização
    $("#selectUpdateCardapio").change(function() {
        const option = $(this).find("option:selected");
        if (!option.val()) return;
        
        $("#update_id").val(option.val());
        $("#update_nome").val(option.data("nome"));
        $("#update_descricao").val(option.data("descricao"));
        $("#update_categoria").val(option.data("categoria"));
        $("#update_preco").val(option.data("preco"));
    });

    // Preencher campos ao selecionar bebida para atualização
    $("#selectUpdateBar").change(function() {
        const option = $(this).find("option:selected");
        if (!option.val()) return;
        
        $("#update_id_bar").val(option.val());
        $("#nome").val(option.data("nome"));
        $("#descricao").val(option.data("descricao"));
        $("#categoria").val(option.data("categoria"));
        $("#preco").val(option.data("preco"));
    });

    // Funções auxiliares
    function validarFormulario(form) {
        var isValid = true;
        $(form).find('[required]').each(function() {
            if (!$(this).val()) {
                $(this).addClass('input-error');
                isValid = false;
            } else {
                $(this).removeClass('input-error');
            }
        });
        
        if (!isValid) {
            mostrarMensagem(form, 'Por favor, preencha todos os campos obrigatórios!', 'error');
        }
        
        return isValid;
    }

    function mostrarMensagem(container, texto, tipo) {
        var $msg = $(container).siblings('.message-container') || $(container).parent().find('.message-container');
        if (!$msg.length) {
            $msg = $('<div class="message-container"></div>').insertAfter($(container));
        }
        
        $msg.html(texto)
           .removeClass('success error')
           .addClass(tipo)
           .fadeIn()
           .delay(3000)
           .fadeOut();
    }

    function carregarCardapio() {
        $.get('carregar_cardapio.php', function(data) {
            $('#lista_cardapio').html(data);
        }).fail(function() {
            mostrarMensagem('#exibir_cardapio', 'Erro ao carregar o cardápio!', 'error');
        });
    }

    function carregarCardapioBar() {
        $.get('carregar_bar.php', function(data) {
            $('#lista_bar').html(data);
        }).fail(function() {
            mostrarMensagem('#exibir_bar', 'Erro ao carregar o cardápio do bar!', 'error');
        });
    }

    function carregarItensParaAtualizacao() {
        $.get('carregar_itens_atualizacao.php', function(data) {
            var $select = $('#selectUpdateCardapio');
            $select.empty().append('<option value="">Selecione um prato</option>');
            
            $.each(data, function(index, item) {
                $select.append(
                    $('<option></option>')
                        .val(item.id)
                        .text(item.nome)
                        .data('nome', item.nome)
                        .data('descricao', item.descricao)
                        .data('categoria', item.categoria)
                        .data('preco', item.preco)
                );
            });
        }).fail(function() {
            mostrarMensagem('#update_cardapio_dia', 'Erro ao carregar itens para atualização!', 'error');
        });
    }

    function carregarBebidasParaAtualizacao() {
        $.get('buscar_cardapio_bar.php', function(data) {
            var $select = $('#selectUpdateBar');
            $select.empty().append('<option value="">Selecione uma bebida</option>');
            
            $.each(data, function(index, item) {
                $select.append(
                    $('<option></option>')
                        .val(item.id)
                        .text(item.nome)
                        .data('nome', item.nome)
                        .data('descricao', item.descricao)
                        .data('categoria', item.categoria)
                        .data('preco', item.preco)
                );
            });
        }).fail(function() {
            mostrarMensagem('#formAtualizarBar', 'Erro ao carregar bebidas para atualização!', 'error');
        });
    }
});