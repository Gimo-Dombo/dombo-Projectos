// Função para animação do coração ao curtir
function animateHeart(heartElement) {
    heartElement.css('transform', 'scale(1.5)');
    setTimeout(() => {
        heartElement.css('transform', 'scale(1)');
    }, 300);
}

// Função para exibir notificação
function showNotification(message, type = 'success') {
    const notification = $(`
        <div class="notification ${type}">
            ${message}
        </div>
    `);
    $('body').append(notification);
    setTimeout(() => {
        notification.fadeOut(() => notification.remove());
    }, 3000);
}

// Adicionar estilos dinâmicos para as notificações
$('head').append(`
    <style>
        .notification {
            position: fixed;
            bottom: 20px;
            right: 20px;
            padding: 15px 25px;
            border-radius: 5px;
            color: white;
            font-weight: 500;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
            z-index: 1000;
            transform: translateY(100px);
            opacity: 0;
            transition: all 0.3s ease;
        }
        .notification.success {
            background-color: #27ae60;
        }
        .notification.error {
            background-color: #e74c3c;
        }
        .notification.show {
            transform: translateY(0);
            opacity: 1;
        }
    </style>
`);

$(document).ready(function() {
    // Mostrar notificações ao carregar a página
    setTimeout(() => {
        $('.notification').addClass('show');
    }, 100);

    // Busca em tempo real melhorada
    let searchTimer;
    $('#busca').on('input', function() {
        clearTimeout(searchTimer);
        searchTimer = setTimeout(() => {
            const busca = $(this).val().trim();
            const categoria = '<?= $categoria ?>';
            fetchPosts(busca, categoria);
        }, 500);
    });

    // Curtir post com animação
    $(document).on('click', '.like-btn', function() {
        const likeBtn = $(this);
        const heartIcon = likeBtn.find('i');
        const postId = likeBtn.data('postid');
        
        // Animação imediata para feedback visual
        animateHeart(heartIcon);
        
        $.post('salvar_like3.php', { post_id: postId }, function(data) {
            if (data.sucesso) {
                likeBtn.find('.like-count').text(data.total_likes);
                likeBtn.addClass('liked');
                
                // Atualizar todos os botões de like para este post
                $(`.like-btn[data-postid="${postId}"] .like-count`).text(data.total_likes);
                $(`.like-btn[data-postid="${postId}"]`).addClass('liked');
                
                showNotification('Curtida registrada! ❤️');
            } else if (data.mensagem) {
                showNotification(data.mensagem, 'error');
            }
        }).fail(function() {
            showNotification('Erro ao curtir o post. Tente novamente.', 'error');
        });
    });

    // Enviar comentário com validação melhorada
    $(document).on('submit', '.form-comentario', function(e) {
        e.preventDefault();
        const form = $(this);
        const postId = form.data('postid');
        const nomeInput = form.find('[name="nome"]');
        const mensagemInput = form.find('[name="mensagem"]');
        const nome = nomeInput.val().trim();
        const mensagem = mensagemInput.val().trim();
        
        // Validação
        if (!nome) {
            nomeInput.focus();
            showNotification('Por favor, informe seu nome', 'error');
            return;
        }
        
        if (!mensagem) {
            mensagemInput.focus();
            showNotification('Por favor, escreva seu comentário', 'error');
            return;
        }
        
        // Desabilitar botão durante o envio
        const submitBtn = form.find('button[type="submit"]');
        const originalBtnText = submitBtn.html();
        submitBtn.html('<i class="fas fa-spinner fa-spin"></i> Enviando...').prop('disabled', true);
        
        $.post('salvar_comentario3.php', {
            post_id: postId,
            nome: nome,
            mensagem: mensagem
        }, function(data) {
            submitBtn.html(originalBtnText).prop('disabled', false);
            
            if (data.sucesso) {
                const novoComent = $(`
                    <div class="comentario">
                        <div class="comentario-author">${nome}</div>
                        <div class="comentario-text">${mensagem.replace(/\n/g, '<br>')}</div>
                    </div>
                `).hide().fadeIn(400);
                
                const comentariosDiv = form.closest('.comentarios');
                comentariosDiv.find('p').remove(); // Remove "Nenhum comentário"
                comentariosDiv.find('.comentario').first().before(novoComent);
                
                // Limpar campos com animação
                nomeInput.val('').css('border-color', '#ddd');
                mensagemInput.val('').css('border-color', '#ddd');
                
                showNotification('Comentário enviado com sucesso!');
            } else if (data.mensagem) {
                showNotification(data.mensagem, 'error');
            }
        }).fail(function() {
            submitBtn.html(originalBtnText).prop('disabled', false);
            showNotification('Erro ao enviar comentário. Tente novamente.', 'error');
        });
    });

    // Toggle de comentários com animação
    $(document).on('click', '.comment-btn', function() {
        const btn = $(this);
        const comentariosDiv = btn.closest('.post-footer').siblings('.comentarios');
        
        if (comentariosDiv.is(':visible')) {
            comentariosDiv.slideUp();
            btn.html('<i class="fas fa-comment"></i> Comentar');
        } else {
            comentariosDiv.slideDown();
            btn.html('<i class="fas fa-times"></i> Fechar');
            
            // Rolagem suave para o formulário de comentários
            $('html, body').animate({
                scrollTop: comentariosDiv.offset().top - 100
            }, 500);
        }
    });

    // Adicionar ao carrinho com feedback melhorado
    $(document).on('click', '.add-to-cart', function() {
        const btn = $(this);
        const item = btn.data('item');
        const price = btn.data('price');
        
        // Animação do botão
        btn.html('<i class="fas fa-spinner fa-spin"></i> Adicionando...').prop('disabled', true);
        
        // Simular requisição AJAX
        setTimeout(() => {
            btn.html('<i class="fas fa-check"></i> Adicionado!');
            showNotification(`"${item}" adicionado ao pedido por R$ ${price.toFixed(2)}`);
            
            setTimeout(() => {
                btn.html('<i class="fas fa-cart-plus"></i> Adicionar ao Pedido').prop('disabled', false);
            }, 2000);
        }, 800);
    });

    // Alternar visibilidade da mensagem completa com animação
    $(document).on('click', '.btn-expandir', function() {
        const btn = $(this);
        const message = btn.prev('.post-message');
        const fullText = message.data('full-text');
        
        if (message.hasClass('expandido')) {
            message.removeClass('expandido').slideUp(300, function() {
                $(this).text(fullText.substring(0, 150) + '...').slideDown();
                btn.text('Ver mais');
            });
        } else {
            message.addClass('expandido').slideUp(300, function() {
                $(this).text(fullText).slideDown();
                btn.text('Ver menos');
            });
        }
    });
});

// Função para buscar posts com loading
function fetchPosts(busca, categoria) {
    const postsGrid = $('.posts-grid');
    const originalContent = postsGrid.html();
    
    // Mostrar loading
    postsGrid.html(`
        <div class="loading-posts">
            <i class="fas fa-spinner fa-spin"></i>
            <p>Buscando itens...</p>
        </div>
    `);
    
    // Adicionar estilos para o loading
    $('head').append(`
        <style>
            .loading-posts {
                grid-column: 1 / -1;
                text-align: center;
                padding: 3rem;
                color: #777;
            }
            .loading-posts i {
                font-size: 3rem;
                margin-bottom: 1rem;
            }
        </style>
    `);
    
    $.get('', { busca: busca, categoria: categoria }, function(data) {
        const newContent = $(data).find('.posts-grid').html();
        postsGrid.fadeOut(300, function() {
            $(this).html(newContent).fadeIn(300);
            
            // Atualizar paginação se necessário
            const newPagination = $(data).find('.pagination').html();
            $('.pagination').html(newPagination);
            
            if (newContent.trim() === '') {
                postsGrid.html('<div class="no-results"><i class="fas fa-utensils"></i><p>Nenhum item encontrado. Tente alterar os filtros de busca.</p></div>');
            }
        });
    }).fail(function() {
        postsGrid.html(originalContent);
        showNotification('Erro ao buscar posts. Tente novamente.', 'error');
    });
}

// Função para alternar comentários
function toggleComments(button) {
    const btn = $(button);
    const comentariosDiv = btn.closest('.post-footer').siblings('.comentarios');
    
    if (comentariosDiv.is(':visible')) {
        comentariosDiv.slideUp();
        btn.html('<i class="fas fa-comment"></i> Comentar');
    } else {
        comentariosDiv.slideDown();
        btn.html('<i class="fas fa-times"></i> Fechar');
        
        // Rolagem suave para os comentários
        $('html, body').animate({
            scrollTop: comentariosDiv.offset().top - 100
        }, 500);
    }
}