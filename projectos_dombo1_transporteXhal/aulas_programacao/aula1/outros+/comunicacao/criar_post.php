<?php include 'header1.php'; ?>
<style>
    .publicar-form {
        max-width: 600px;
        margin: 40px auto;
        padding: 25px;
        background: #fff;
        border-radius: 15px;
        box-shadow: 0 0 15px rgba(0,0,0,0.1);
        font-family: Arial, sans-serif;
    }

    .publicar-form h2 {
        margin-bottom: 20px;
        color: #333;
        text-align: center;
    }

    .publicar-form input[type="text"],
    .publicar-form textarea {
        width: 100%;
        padding: 12px;
        margin-bottom: 15px;
        border-radius: 10px;
        border: 1px solid #ccc;
        font-size: 16px;
    }

    .publicar-form input[type="file"] {
        margin-bottom: 15px;
    }

    .publicar-form button {
        background-color: #007bff;
        color: white;
        border: none;
        padding: 12px 20px;
        border-radius: 10px;
        cursor: pointer;
        font-size: 16px;
        transition: background 0.3s ease;
    }

    .publicar-form button:hover {
        background-color: #0056b3;
    }

    .preview-container {
        display: none;
        background: #f9f9f9;
        border: 1px solid #ddd;
        border-radius: 10px;
        padding: 20px;
        margin-top: 30px;
        animation: fadeIn 0.6s ease-in-out;
    }

    .preview-container h3 {
        margin-top: 0;
        color: #007bff;
    }

    .preview-content img,
    .preview-content video {
        max-width: 100%;
        margin-top: 10px;
        border-radius: 10px;
    }

    .preview-header {
        display: flex;
        align-items: center;
        margin-bottom: 15px;
    }

    .preview-header img {
        width: 45px;
        height: 45px;
        border-radius: 50%;
        margin-right: 12px;
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }
</style>

<div class="publicar-form">
    <h2>Nova Publicação</h2>
    <form id="postForm" action="salvar_post.php" method="POST" enctype="multipart/form-data">
        <input type="text" name="titulo" placeholder="Título" required>
        <textarea name="mensagem" placeholder="Escreva sua mensagem..." rows="5" required></textarea>
        <input type="file" name="media" accept="image/*,video/*">
        <button type="button" id="btnPreview">Pré-visualizar</button>
        <button type="submit">Publicar</button>
    </form>

    <div class="preview-container" id="previewContainer">
        <h3>Pré-visualização</h3>
        <div class="preview-header">
            <img src="avatar_padrao.jpg" alt="Avatar" id="preview-avatar">
            <span id="preview-nome">Usuário</span>
        </div>
        <div class="preview-content" id="previewContent"></div>
    </div>
</div>

<!-- Avatar e nome do usuário escondidos para uso no preview -->
<div style="display: none;">
    <img id="user-avatar" src="<?php echo $_SESSION['avatar'] ?? 'avatar_padrao.jpg'; ?>" alt="Avatar">
    <span id="user-name"><?php echo $_SESSION['nome'] ?? 'Usuário'; ?></span>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function () {
    $('#btnPreview').click(function () {
        const titulo = $('input[name="titulo"]').val().trim();
        const mensagem = $('textarea[name="mensagem"]').val().trim();
        const file = $('input[name="media"]')[0].files[0];
        const previewContent = $('#previewContent');

        const userAvatar = $('#user-avatar').attr('src');
        const userName = $('#user-name').text();

        if (!titulo && !mensagem && !file) {
            alert('Por favor, insira algum conteúdo para pré-visualizar.');
            return;
        }

        let previewHtml = `<h4>${titulo}</h4><p>${mensagem}</p>`;

        if (file) {
            const fileType = file.type;
            const reader = new FileReader();

            reader.onload = function (e) {
                if (fileType.startsWith('image/')) {
                    previewHtml += `<img src="${e.target.result}" alt="Imagem">`;
                } else if (fileType.startsWith('video/')) {
                    previewHtml += `<video controls><source src="${e.target.result}" type="${fileType}">Seu navegador não suporta vídeo.</video>`;
                }
                previewContent.html(previewHtml);
                $('#preview-avatar').attr('src', userAvatar);
                $('#preview-nome').text(userName);
                $('#previewContainer').slideDown();
            };

            reader.readAsDataURL(file);
        } else {
            previewContent.html(previewHtml);
            $('#preview-avatar').attr('src', userAvatar);
            $('#preview-nome').text(userName);
            $('#previewContainer').slideDown();
        }
    });
});
</script>

<?php include 'footer1.php'; ?>
