<?php 
session_start();
include __DIR__ . '/../php/conexao.php';

// Configurações de paginação
$por_pagina = 6;
$pagina = isset($_GET['pagina']) ? intval($_GET['pagina']) : 1;
$inicio = ($pagina - 1) * $por_pagina;

// Filtros
$busca = $_GET['busca'] ?? '';
$categoria = $_GET['categoria'] ?? '';
$param = '';
$where = 'WHERE 1=1';

if (!empty($busca)) {
    $busca_esc = $mysqli->real_escape_string($busca);
    $where .= " AND (titulo LIKE '%$busca_esc%' OR mensagem LIKE '%$busca_esc%' OR tags LIKE '%$busca_esc%')";
    $param .= '&busca=' . urlencode($busca);
}

if (!empty($categoria) && in_array($categoria, ['comida', 'bebida', 'evento', 'promocao'])) {
    $where .= " AND categoria = '" . $mysqli->real_escape_string($categoria) . "'";
    $param .= '&categoria=' . urlencode($categoria);
}

// Contar total de posts
$sql_total = "SELECT COUNT(*) AS total FROM posts $where";
$result_total = $mysqli->query($sql_total);
$total = $result_total ? $result_total->fetch_assoc()['total'] : 0;
$total_paginas = ceil($total / $por_pagina);

// Buscar posts com limite
$sql = "SELECT * FROM posts $where ORDER BY 
        CASE WHEN destaque = 1 THEN 0 ELSE 1 END,
        data_postagem DESC 
        LIMIT $inicio, $por_pagina";
$result = $mysqli->query($sql);
$posts = $result ? $result->fetch_all(MYSQLI_ASSOC) : [];

// Preparar dados adicionais (likes, comentários)
$post_ids = array_column($posts, 'id');
$comentarios = [];
$likes = [];
$ja_curtiu_posts = [];
$ip = $_SERVER['REMOTE_ADDR'] ?? '';

if (!empty($post_ids)) {
    $ids_str = implode(',', array_map('intval', $post_ids));
    
    // Comentários
    $sql_coment = "SELECT * FROM comentarios WHERE post_id IN ($ids_str) ORDER BY data_criacao ASC";
    $res_coment = $mysqli->query($sql_coment);
    if ($res_coment) {
        while ($row = $res_coment->fetch_assoc()) {
            $comentarios[$row['post_id']][] = $row;
        }
    }
    
    // Likes
    $sql_likes = "SELECT post_id, COUNT(*) as total FROM likes WHERE post_id IN ($ids_str) GROUP BY post_id";
    $res_likes = $mysqli->query($sql_likes);
    if ($res_likes) {
        while ($row = $res_likes->fetch_assoc()) {
            $likes[$row['post_id']] = $row['total'];
        }
    }
    
    // Verificar likes do usuário atual
    $ip_esc = $mysqli->real_escape_string($ip);
    $sql_ip = "SELECT post_id FROM likes WHERE ip_usuario = '$ip_esc' AND post_id IN ($ids_str)";
    $res_ip = $mysqli->query($sql_ip);
    if ($res_ip) {
        while ($row = $res_ip->fetch_assoc()) {
            $ja_curtiu_posts[$row['post_id']] = true;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cardápio Digital - <?= htmlspecialchars($categoria ? ucfirst($categoria) : 'Todos os Itens') ?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary-color: #e74c3c;
            --secondary-color: #c0392b;
            --dark-color: #2c3e50;
            --light-color: #ecf0f1;
            --accent-color: #f39c12;
            --success-color: #27ae60;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        body {
            background-color: #f5f5f5;
            color: #333;
            line-height: 1.6;
        }
        
        header {
            background: linear-gradient(rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.7)), url('images/restaurant-bg.jpg');
            background-size: cover;
            background-position: center;
            color: white;
            padding: 2rem 0;
            text-align: center;
            margin-bottom: 2rem;
        }
        
        .header-content {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 1rem;
        }
        
        h1 {
            font-size: 2.5rem;
            margin-bottom: 0.5rem;
            color: white;
        }
        
        .subtitle {
            font-size: 1.2rem;
            margin-bottom: 1.5rem;
            font-weight: 300;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 1rem;
        }
        
        .filters {
            display: flex;
            flex-wrap: wrap;
            gap: 1rem;
            margin-bottom: 2rem;
            background: white;
            padding: 1.5rem;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }
        
        .search-box {
            flex: 1;
            min-width: 250px;
            position: relative;
        }
        
        .search-box input {
            width: 100%;
            padding: 0.8rem 1rem;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 1rem;
            padding-left: 2.5rem;
        }
        
        .search-box i {
            position: absolute;
            left: 1rem;
            top: 50%;
            transform: translateY(-50%);
            color: #777;
        }
        
        .category-filter {
            display: flex;
            gap: 0.5rem;
            flex-wrap: wrap;
        }
        
        .category-btn {
            padding: 0.6rem 1.2rem;
            background: white;
            border: 1px solid var(--primary-color);
            color: var(--primary-color);
            border-radius: 4px;
            cursor: pointer;
            transition: all 0.3s ease;
            font-weight: 500;
        }
        
        .category-btn:hover, .category-btn.active {
            background: var(--primary-color);
            color: white;
        }
        
        .posts-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
            gap: 2rem;
            margin-bottom: 3rem;
        }
        
        .post {
            background: white;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            position: relative;
        }
        
        .post:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
        }
        
        .post.destaque {
            border: 2px solid var(--accent-color);
        }
        
        .post.destaque::after {
            content: 'Destaque';
            position: absolute;
            top: 10px;
            right: 10px;
            background: var(--accent-color);
            color: white;
            padding: 0.3rem 0.6rem;
            border-radius: 4px;
            font-size: 0.8rem;
            font-weight: bold;
        }
        
        .post-category {
            position: absolute;
            top: 10px;
            left: 10px;
            background: var(--primary-color);
            color: white;
            padding: 0.3rem 0.6rem;
            border-radius: 4px;
            font-size: 0.8rem;
            font-weight: bold;
            text-transform: uppercase;
        }
        
        .post-img {
            width: 100%;
            height: 200px;
            object-fit: cover;
        }
        
        .post-video {
            width: 100%;
            height: 200px;
            background: #000;
        }
        
        .post-content {
            padding: 1.5rem;
        }
        
        .post-title {
            font-size: 1.4rem;
            margin-bottom: 0.5rem;
            color: var(--dark-color);
        }
        
        .post-message {
            color: #666;
            margin-bottom: 1rem;
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
        
        .post-message.expandido {
            -webkit-line-clamp: unset;
        }
        
        .post-price {
            font-size: 1.3rem;
            color: var(--primary-color);
            font-weight: bold;
            margin: 0.5rem 0;
        }
        
        .post-tags {
            display: flex;
            flex-wrap: wrap;
            gap: 0.5rem;
            margin: 0.5rem 0;
        }
        
        .post-tag {
            background: #f0f0f0;
            padding: 0.3rem 0.6rem;
            border-radius: 20px;
            font-size: 0.8rem;
            color: #555;
        }
        
        .post-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 1rem;
            padding-top: 1rem;
            border-top: 1px solid #eee;
        }
        
        .post-date {
            font-size: 0.8rem;
            color: #888;
        }
        
        .post-author {
            font-weight: bold;
            color: var(--dark-color);
        }
        
        .post-actions {
            display: flex;
            align-items: center;
            gap: 1rem;
        }
        
        .like-btn {
            display: flex;
            align-items: center;
            gap: 0.3rem;
            background: none;
            border: none;
            cursor: pointer;
            color: #888;
            font-size: 0.9rem;
            transition: color 0.3s ease;
        }
        
        .like-btn i {
            font-size: 1.1rem;
        }
        
        .like-btn.liked, .like-btn:hover {
            color: var(--primary-color);
        }
        
        .comment-btn {
            background: none;
            border: none;
            cursor: pointer;
            color: #888;
            font-size: 0.9rem;
            transition: color 0.3s ease;
        }
        
        .comment-btn:hover {
            color: var(--dark-color);
        }
        
        .btn-expandir {
            color: var(--primary-color);
            cursor: pointer;
            font-weight: 500;
            margin: 0.5rem 0;
            display: inline-block;
        }
        
        .btn-expandir:hover {
            text-decoration: underline;
        }
        
        .comentarios {
            margin-top: 1.5rem;
            border-top: 1px solid #eee;
            padding-top: 1rem;
            max-height: 200px;
            overflow-y: auto;
        }
        
        .comentario {
            margin-bottom: 1rem;
            padding-bottom: 1rem;
            border-bottom: 1px solid #f5f5f5;
        }
        
        .comentario:last-child {
            margin-bottom: 0;
            padding-bottom: 0;
            border-bottom: none;
        }
        
        .comentario-author {
            font-weight: bold;
            color: var(--dark-color);
            margin-bottom: 0.2rem;
        }
        
        .comentario-text {
            color: #555;
            font-size: 0.9rem;
        }
        
        .form-comentario {
            margin-top: 1rem;
            display: flex;
            flex-direction: column;
            gap: 0.8rem;
        }
        
        .form-comentario input, .form-comentario textarea {
            padding: 0.8rem;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 1rem;
            width: 100%;
        }
        
        .form-comentario textarea {
            min-height: 80px;
            resize: vertical;
        }
        
        .form-comentario button {
            background: var(--primary-color);
            color: white;
            border: none;
            padding: 0.8rem;
            border-radius: 4px;
            cursor: pointer;
            font-weight: bold;
            transition: background 0.3s ease;
        }
        
        .form-comentario button:hover {
            background: var(--secondary-color);
        }
        
        .pagination {
            display: flex;
            justify-content: center;
            gap: 0.5rem;
            margin: 3rem 0;
        }
        
        .pagination a {
            padding: 0.6rem 1rem;
            background: white;
            border: 1px solid #ddd;
            color: #333;
            border-radius: 4px;
            text-decoration: none;
            transition: all 0.3s ease;
        }
        
        .pagination a:hover, .pagination a.atual {
            background: var(--primary-color);
            color: white;
            border-color: var(--primary-color);
        }
        
        .no-results {
            text-align: center;
            padding: 3rem;
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }
        
        .no-results i {
            font-size: 3rem;
            color: #ddd;
            margin-bottom: 1rem;
        }
        
        .no-results p {
            color: #777;
            font-size: 1.2rem;
        }
        
        .add-to-cart {
            background: var(--success-color);
            color: white;
            border: none;
            padding: 0.8rem 1.5rem;
            border-radius: 4px;
            cursor: pointer;
            font-weight: bold;
            transition: background 0.3s ease;
            width: 100%;
            margin-top: 1rem;
        }
        
        .add-to-cart:hover {
            background: #219653;
        }
        
        @media (max-width: 768px) {
            .posts-grid {
                grid-template-columns: 1fr;
            }
            
            .filters {
                flex-direction: column;
            }
            
            .category-filter {
                justify-content: center;
            }
        }
    </style>
</head>
<body>
    <header>
        <div class="header-content">
            <h1>Cardápio Digital</h1>
            <p class="subtitle">Saboreie nossas delícias e aproveite as promoções especiais</p>
        </div>
    </header>
    
    <div class="container">
        <div class="filters">
            <div class="search-box">
                <i class="fas fa-search"></i>
                <input type="text" id="busca" name="busca" placeholder="Buscar pratos, bebidas..." value="<?= htmlspecialchars($busca) ?>">
            </div>
            
            <div class="category-filter">
                <a href="?" class="category-btn <?= empty($categoria) ? 'active' : '' ?>">
                    <i class="fas fa-utensils"></i> Todos
                </a>
                <a href="?categoria=comida" class="category-btn <?= $categoria === 'comida' ? 'active' : '' ?>">
                    <i class="fas fa-hamburger"></i> Comidas
                </a>
                <a href="?categoria=bebida" class="category-btn <?= $categoria === 'bebida' ? 'active' : '' ?>">
                    <i class="fas fa-glass-martini-alt"></i> Bebidas
                </a>
                <a href="?categoria=evento" class="category-btn <?= $categoria === 'evento' ? 'active' : '' ?>">
                    <i class="fas fa-calendar-alt"></i> Eventos
                </a>
                <a href="?categoria=promocao" class="category-btn <?= $categoria === 'promocao' ? 'active' : '' ?>">
                    <i class="fas fa-tag"></i> Promoções
                </a>
            </div>
        </div>
        
        <?php if ($posts): ?>
            <div class="posts-grid">
                <?php foreach ($posts as $post): ?>
                    <div class="post <?= $post['destaque'] ? 'destaque' : '' ?>" data-postid="<?= $post['id'] ?>">
                        <div class="post-category">
                            <?= match($post['categoria']) {
                                'comida' => '<i class="fas fa-utensils"></i> Comida',
                                'bebida' => '<i class="fas fa-glass-martini-alt"></i> Bebida',
                                'evento' => '<i class="fas fa-calendar-alt"></i> Evento',
                                'promocao' => '<i class="fas fa-tag"></i> Promoção',
                                default => $post['categoria']
                            } ?>
                        </div>
                        
                        <?php if (!empty($post['midia']) && file_exists(__DIR__ . '/uploads/' . $post['midia'])): ?>
                            <?php
                            $ext = strtolower(pathinfo($post['midia'], PATHINFO_EXTENSION));
                            if (in_array($ext, ['mp4', 'webm', 'ogg'])):
                            ?>
                                <video class="post-video" controls>
                                    <source src="uploads/<?= htmlspecialchars($post['midia']) ?>" type="video/<?= $ext ?>">
                                    Seu navegador não suporta vídeo.
                                </video>
                            <?php else: ?>
                                <img class="post-img" src="uploads/<?= htmlspecialchars($post['midia']) ?>" alt="<?= htmlspecialchars($post['titulo']) ?>">
                            <?php endif; ?>
                        <?php else: ?>
                            <img class="post-img" src="images/default-food.jpg" alt="Imagem padrão">
                        <?php endif; ?>
                        
                        <div class="post-content">
                            <h3 class="post-title"><?= htmlspecialchars($post['titulo']) ?></h3>
                            
                            <?php if (!empty($post['preco'])): ?>
                                <div class="post-price">R$ <?= number_format($post['preco'], 2, ',', '.') ?></div>
                            <?php endif; ?>
                            
                            <p class="post-message"><?= nl2br(htmlspecialchars($post['mensagem'])) ?></p>
                            
                            <?php if (!empty($post['tags'])): ?>
                                <div class="post-tags">
                                    <?php 
                                    $tags = explode(',', $post['tags']);
                                    foreach ($tags as $tag):
                                        if (!empty(trim($tag))):
                                    ?>
                                        <span class="post-tag"><?= htmlspecialchars(trim($tag)) ?></span>
                                    <?php 
                                        endif;
                                    endforeach; 
                                    ?>
                                </div>
                            <?php endif; ?>
                            
                            <?php if (!empty($post['preco'])): ?>
                                <button class="add-to-cart" data-item="<?= htmlspecialchars($post['titulo']) ?>" data-price="<?= $post['preco'] ?>">
                                    <i class="fas fa-cart-plus"></i> Adicionar ao Pedido
                                </button>
                            <?php endif; ?>
                            
                            <div class="post-footer">
                                <div class="post-date">
                                    Postado em <?= date('d/m/Y H:i', strtotime($post['data_postagem'])) ?>
                                </div>
                                
                                <div class="post-actions">
                                    <button class="like-btn <?= isset($ja_curtiu_posts[$post['id']]) ? 'liked' : '' ?>" data-postid="<?= $post['id'] ?>">
                                        <i class="fas fa-heart"></i>
                                        <span class="like-count"><?= $likes[$post['id']] ?? 0 ?></span>
                                    </button>
                                    <button class="comment-btn" onclick="toggleComments(this)">
                                        <i class="fas fa-comment"></i> Comentar
                                    </button>
                                </div>
                            </div>
                            
                            <div class="comentarios" style="display: none;">
                                <?php if (!empty($comentarios[$post['id']])): ?>
                                    <?php foreach ($comentarios[$post['id']] as $comentario): ?>
                                        <div class="comentario">
                                            <div class="comentario-author"><?= htmlspecialchars($comentario['nome']) ?></div>
                                            <div class="comentario-text"><?= nl2br(htmlspecialchars($comentario['mensagem'])) ?></div>
                                        </div>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <p>Nenhum comentário ainda. Seja o primeiro a comentar!</p>
                                <?php endif; ?>
                                
                                <form class="form-comentario" data-postid="<?= $post['id'] ?>">
                                    <input type="text" name="nome" placeholder="Seu nome" required>
                                    <textarea name="mensagem" placeholder="Deixe seu comentário..." required></textarea>
                                    <button type="submit">Enviar Comentário</button>
                                </form>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            
            <?php if ($total_paginas > 1): ?>
                <div class="pagination">
                    <?php for ($i = 1; $i <= $total_paginas; $i++): ?>
                        <a href="?pagina=<?= $i . $param ?>" class="<?= $i === $pagina ? 'atual' : '' ?>"><?= $i ?></a>
                    <?php endfor; ?>
                </div>
            <?php endif; ?>
        <?php else: ?>
            <div class="no-results">
                <i class="fas fa-utensils"></i>
                <p>Nenhum item encontrado. Tente alterar os filtros de busca.</p>
            </div>
        <?php endif; ?>
    </div>
    
    <script src="visualizar_post.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
    $(document).ready(function() {
        // Busca em tempo real
        $('#busca').on('input', function() {
            const busca = $(this).val().trim();
            const categoria = '<?= $categoria ?>';
            const params = new URLSearchParams();
            
            if (busca) params.append('busca', busca);
            if (categoria) params.append('categoria', categoria);
            
            history.replaceState(null, '', '?' + params.toString());
            
            if (busca.length > 2 || busca.length === 0) {
                fetchPosts(busca, categoria);
            }
        });
        
        // Curtir post
        $('.like-btn').click(function() {
            const postId = $(this).data('postid');
            const likeBtn = $(this);
            
            $.post('salvar_like.php', { post_id: postId }, function(data) {
                if (data.sucesso) {
                    likeBtn.find('.like-count').text(data.total_likes);
                    likeBtn.addClass('liked');
                    
                    // Atualizar contador em todos os botões do mesmo post (se houver)
                    $(`.like-btn[data-postid="${postId}"] .like-count`).text(data.total_likes);
                    $(`.like-btn[data-postid="${postId}"]`).addClass('liked');
                } else if (data.mensagem) {
                    alert(data.mensagem);
                }
            }).fail(function() {
                alert('Erro ao curtir o post.');
            });
        });
        
        // Enviar comentário
        $('.form-comentario').submit(function(e) {
            e.preventDefault();
            const form = $(this);
            const postId = form.data('postid');
            const nome = form.find('[name="nome"]').val().trim();
            const mensagem = form.find('[name="mensagem"]').val().trim();
            
            if (!nome || !mensagem) {
                alert('Por favor, preencha todos os campos.');
                return;
            }
            
            $.post('salvar_comentario2.php', {
                post_id: postId,
                nome: nome,
                mensagem: mensagem
            }, function(data) {
                if (data.sucesso) {
                    const novoComent = `
                        <div class="comentario">
                            <div class="comentario-author">${nome}</div>
                            <div class="comentario-text">${mensagem.replace(/\n/g, '<br>')}</div>
                        </div>
                    `;
                    
                    const comentariosDiv = form.closest('.comentarios');
                    comentariosDiv.find('p').remove(); // Remove "Nenhum comentário"
                    comentariosDiv.prepend(novoComent);
                    form.find('[name="nome"]').val('');
                    form.find('[name="mensagem"]').val('');
                } else if (data.mensagem) {
                    alert(data.mensagem);
                }
            }).fail(function() {
                alert('Erro ao enviar comentário.');
            });
        });
        
        // Adicionar ao carrinho
        $('.add-to-cart').click(function() {
            const item = $(this).data('item');
            const price = $(this).data('price');
            
            // Aqui você pode implementar a lógica do carrinho
            // Pode usar localStorage, cookies ou uma requisição AJAX
            alert(`"${item}" adicionado ao pedido por R$ ${price.toFixed(2)}`);
            
            // Animação de confirmação
            $(this).html('<i class="fas fa-check"></i> Adicionado!');
            setTimeout(() => {
                $(this).html('<i class="fas fa-cart-plus"></i> Adicionar ao Pedido');
            }, 2000);
        });
        
        // Alternar visibilidade da mensagem completa
        $('.post-message').each(function() {
            const fullText = $(this).text();
            if (fullText.length > 150) {
                const shortText = fullText.substring(0, 150) + '...';
                $(this).data('full-text', fullText).text(shortText).after(
                    '<div class="btn-expandir">Ver mais</div>'
                );
            }
        });
        
        $(document).on('click', '.btn-expandir', function() {
            const message = $(this).prev('.post-message');
            const fullText = message.data('full-text');
            
            if (message.hasClass('expandido')) {
                message.removeClass('expandido').text(fullText.substring(0, 150) + '...';
                $(this).text('Ver mais');
            } else {
                message.addClass('expandido').text(fullText);
                $(this).text('Ver menos');
            }
        });
    });
    
    function toggleComments(button) {
        const comentariosDiv = $(button).closest('.post-footer').siblings('.comentarios');
        comentariosDiv.slideToggle();
    }
    
    function fetchPosts(busca, categoria) {
        $.get('', { busca: busca, categoria: categoria }, function(data) {
            const newContent = $(data).find('.posts-grid').html();
            $('.posts-grid').html(newContent);
            
            // Atualizar paginação se necessário
            const newPagination = $(data).find('.pagination').html();
            $('.pagination').html(newPagination);
            
            if (newContent.trim() === '') {
                $('.posts-grid').html('<div class="no-results"><i class="fas fa-utensils"></i><p>Nenhum item encontrado. Tente alterar os filtros de busca.</p></div>');
            }
        });
    }
    </script>
</body>
</html>