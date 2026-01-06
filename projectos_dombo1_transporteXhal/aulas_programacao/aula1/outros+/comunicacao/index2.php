<?php
session_start();
include __DIR__ . '/../php/conexao.php'; // Adjusted path to conexao.php


/* if(!isset($_SESSION['usuario_id'])) {
    header('Location: login.html');
    exit;
}   */



include 'header1.php';
?>

<div class="row">
    <div class="col-md-8 mx-auto">
        <div class="card mb-4">
            <div class="card-body">
                <h5 class="card-title">Feed de Posts</h5>
                <p class="card-text">Veja as últimas publicações da comunidade</p>
            </div>
        </div>

        <div id="posts-container">
            <!-- Posts serão carregados via AJAX -->
            <div class="text-center py-5">
                <div class="spinner-border text-primary" role="status">
                    <span class="visually-hidden">Carregando...</span>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    // Carrega os posts
    function loadPosts() {
        $.ajax({
            url: 'api/posts.php?action=list',
            method: 'GET',
            success: function(data) {
                $('#posts-container').html(data);
            }
        });
    }

    // Reação a um post
    function reactToPost(postId, reactionType) {
        $.ajax({
            url: 'api/reacoes.php',
            method: 'POST',
            data: {
                action: 'react',
                post_id: postId,
                tipo: reactionType
            },
            success: function() {
                loadPosts(); // Recarrega os posts após a reação
            }
        });
    }

    // Inicializa
    loadPosts();

    // Delegation para os botões de reação (que são carregados dinamicamente)
    $(document).on('click', '.btn-like', function() {
        const postId = $(this).data('post-id');
        reactToPost(postId, 'like');
    });

    $(document).on('click', '.btn-star', function() {
        const postId = $(this).data('post-id');
        reactToPost(postId, 'estrela');
    });

    $(document).on('click', '.btn-heart', function() {
        const postId = $(this).data('post-id');
        reactToPost(postId, 'coracao');
    });

    // Atualiza os posts a cada 30 segundos
    setInterval(loadPosts, 30000);
});
</script>

<?php include 'footer1.php'; ?>