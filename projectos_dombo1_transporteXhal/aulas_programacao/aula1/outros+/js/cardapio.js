$(document).ready(function () {
    // Constantes para URLs
    const URLS = {
        cardapioDia: {
            salvar: 'php/salvar_cardapio_dia.php',
            listar: 'php/listar_cardapio_dia.php',
            obter: 'php/obter_cardapio_dia.php',
            atualizar: 'php/atualizar_cardapio_dia.php'
        },
        cardapioBar: {
            salvar: 'php/salvar_cardapio_bar.php',
            listar: 'php/listar_cardapio_bar.php'
        }
    };

    // --- Funções auxiliares ---
    function mostrarFeedback(mensagem, isSuccess = true) {
        const tipo = isSuccess ? 'success' : 'error';
        Swal.fire({
            icon: tipo,
            text: mensagem,
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 3000
        });
    }

    function resetForm(formId) {
        $(`#${formId}`)[0].reset();
    }

    function handleAjaxError(xhr, status, error) {
        console.error("Erro na requisição:", status, error);
        mostrarFeedback("❌ Ocorreu um erro ao processar sua solicitação.", false);
    }

    // --- Inserir Cardápio do Dia ---
    $('#formCardapioDia').on('submit', function (e) {
        e.preventDefault();
        
        const formData = new FormData(this);
        const camposObrigatorios = ['nome', 'descricao', 'categoria'];
        
        // Validação básica no cliente
        for (const campo of camposObrigatorios) {
            if (!formData.get(campo)) {
                mostrarFeedback("❌ Todos os campos obrigatórios devem ser preenchidos.", false);
                return;
            }
        }

        if (!formData.get('imagem')) {
            mostrarFeedback("❌ Uma imagem deve ser selecionada.", false);
            return;
        }

        $.ajax({
            url: URLS.cardapioDia.salvar,
            type: 'POST',
            data: formData,
            contentType: false,
            processData: false,
            success: function (resposta) {
                mostrarFeedback(resposta);
                carregarCardapioDia();
                carregarUpdateCardapioDia();
                resetForm('formCardapioDia');
            },
            error: handleAjaxError
        });
    });

    // --- Inserir Cardápio do Bar ---
    $('#formCardapioBar').on('submit', function (e) {
        e.preventDefault();
        
        const formData = new FormData(this);
        const camposObrigatorios = ['nome', 'descricao', 'categoria'];
        
        // Validação básica no cliente
        for (const campo of camposObrigatorios) {
            if (!formData.get(campo)) {
                mostrarFeedback("❌ Todos os campos obrigatórios devem ser preenchidos.", false);
                return;
            }
        }

        if (!formData.get('imagem')) {
            mostrarFeedback("❌ Uma imagem deve ser selecionada.", false);
            return;
        }

        $.ajax({
            url: URLS.cardapioBar.salvar,
            type: 'POST',
            data: formData,
            contentType: false,
            processData: false,
            success: function (resposta) {
                mostrarFeedback(resposta);
                carregarCardapioBar();
                resetForm('formCardapioBar');
            },
            error: handleAjaxError
        });
    });

    // --- Carregar Cardápio do Dia para Exibição ---
    function carregarCardapioDia() {
        $.ajax({
            url: URLS.cardapioDia.listar,
            type: 'GET',
            dataType: 'json',
            success: function (dados) {
                let html = '';
                if (dados.length === 0) {
                    html = '<div class="empty-message">Nenhum prato cadastrado no cardápio do dia.</div>';
                } else {
                    $.each(dados, function (i, item) {
                        html += `
                            <div class="item-cardapio" data-id="${item.id}">
                                <img src="data:image/jpeg;base64,${item.imagem}" alt="${item.nome}">
                                <h3>${item.nome}</h3>
                                <p>${item.descricao}</p>
                                <span class="categoria">${item.categoria}</span>
                                <button class="btn-remover" data-id="${item.id}">Remover</button>
                            </div>
                        `;
                    });
                }
                $('#lista_cardapio').html(html);
            },
            error: handleAjaxError
        });
    }

    // --- Carregar Cardápio do Bar para Exibição ---
    function carregarCardapioBar() {
        $.ajax({
            url: URLS.cardapioBar.listar,
            type: 'GET',
            dataType: 'json',
            success: function (dados) {
                let html = '';
                if (dados.length === 0) {
                    html = '<div class="empty-message">Nenhuma bebida cadastrada no cardápio do bar.</div>';
                } else {
                    $.each(dados, function (i, item) {
                        html += `
                            <div class="item-cardapio" data-id="${item.id}">
                                <img src="data:image/jpeg;base64,${item.imagem}" alt="${item.nome}">
                                <h3>${item.nome}</h3>
                                <p>${item.descricao}</p>
                                <span class="categoria">${item.categoria}</span>
                                <button class="btn-remover" data-id="${item.id}">Remover</button>
                            </div>
                        `;
                    });
                }
                $('#lista_bar').html(html);
            },
            error: handleAjaxError
        });
    }

    // --- Carregar Produtos para Atualização do Cardápio do Dia ---
    function carregarUpdateCardapioDia() {
        $.ajax({
            url: URLS.cardapioDia.listar,
            type: 'GET',
            dataType: 'json',
            success: function (data) {
                let select = $('#selectUpdateCardapio');
                select.empty();
                select.append('<option value="">Selecione um prato</option>');
                $.each(data, function (i, item) {
                    select.append(`<option value="${item.id}">${item.nome}</option>`);
                });
            },
            error: handleAjaxError
        });
    }

    // Quando o usuário selecionar um prato para atualizar, busca seus dados
    $('#selectUpdateCardapio').change(function () {
        let id = $(this).val();
        if (id) {
            $.ajax({
                url: URLS.cardapioDia.obter,
                type: 'GET',
                data: { id: id },
                dataType: 'json',
                success: function (item) {
                    $('#update_id').val(item.id);
                    $('#update_nome').val(item.nome);
                    $('#update_descricao').val(item.descricao);
                    $('#update_categoria').val(item.categoria);
                },
                error: handleAjaxError
            });
        } else {
            resetForm('formAtualizaCardapioDia');
        }
    });

    // --- Atualizar Cardápio do Dia ---
    $('#formAtualizaCardapioDia').submit(function (e) {
        e.preventDefault();
        const formData = new FormData(this);
        
        // Validação básica no cliente
        if (!formData.get('nome') || !formData.get('descricao') || !formData.get('categoria')) {
            mostrarFeedback("❌ Todos os campos obrigatórios devem ser preenchidos.", false);
            return;
        }

        $.ajax({
            url: URLS.cardapioDia.atualizar,
            type: 'POST',
            data: formData,
            contentType: false,
            processData: false,
            success: function (response) {
                mostrarFeedback(response);
                carregarCardapioDia();
                carregarUpdateCardapioDia();
                resetForm('formAtualizaCardapioDia');
            },
            error: handleAjaxError
        });
    });

    // --- Remover Item (delegated event) ---
    $(document).on('click', '.btn-remover', function() {
        const id = $(this).data('id');
        const isCardapioDia = $(this).closest('#lista_cardapio').length > 0;
        
        Swal.fire({
            title: 'Tem certeza?',
            text: "Você não poderá reverter isso!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Sim, remover!'
        }).then((result) => {
            if (result.isConfirmed) {
                const url = isCardapioDia ? 'php/remover_cardapio_dia.php' : 'php/remover_cardapio_bar.php';
                
                $.ajax({
                    url: url,
                    type: 'POST',
                    data: { id: id },
                    success: function(response) {
                        mostrarFeedback(response);
                        if (isCardapioDia) {
                            carregarCardapioDia();
                            carregarUpdateCardapioDia();
                        } else {
                            carregarCardapioBar();
                        }
                    },
                    error: handleAjaxError
                });
            }
        });
    });

    // Chamadas iniciais para carregar os dados
    carregarCardapioDia();
    carregarCardapioBar();
    carregarUpdateCardapioDia();
});