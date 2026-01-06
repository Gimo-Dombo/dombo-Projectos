<script>
$(document).ready(function () {
    let currentConversationId = null;

    function loadConversations() {
        $.get('api/conversas.php?action=list', function (data) {
            $('#conversas-list').html(data);
        });
    }

    function loadParticipants() {
        $.get('api/usuarios.php?action=all', function (data) {
            $('#lista-participantes').html(data);
        });
    }

    function loadMessages(conversaId) {
        currentConversationId = conversaId;

        $.get(`api/mensagens.php?action=list&conversa_id=${conversaId}`, function (data) {
            $('#conversa-body').html(data);
            $('#conversa-body').scrollTop($('#conversa-body')[0].scrollHeight);
            $('#conversa-footer').show();
        });
    }

    function sendTextMessage() {
        const texto = $('#mensagem-texto').val().trim();
        if (texto && currentConversationId) {
            $.post('api/mensagens.php', {
                action: 'send',
                conversa_id: currentConversationId,
                tipo: 'texto',
                conteudo: texto
            }, function () {
                $('#mensagem-texto').val('');
                loadMessages(currentConversationId);
            });
        }
    }

    // Eventos
    $('#enviar-mensagem').click(sendTextMessage);

    $('#mensagem-texto').keypress(function (e) {
        if (e.which === 13) sendTextMessage();
    });

    $(document).on('click', '.conversa-item', function () {
        const id = $(this).data('id');
        const titulo = $(this).data('titulo');
        $('#conversa-header h5').text(titulo);
        loadMessages(id);
    });

    $('#enviar-midia').click(() => $('#midia-options').toggle());

    function openMidiaModal(tipo) {
        $('#imagem-container, #video-container, #audio-container').hide();
        $('#midiaModalTitle').text(`Enviar ${tipo.charAt(0).toUpperCase() + tipo.slice(1)}`);
        $(`#${tipo}-container`).show();
        $('#midiaModal').modal('show');
    }

    $('#enviar-imagem').click(() => openMidiaModal('imagem'));
    $('#enviar-video').click(() => openMidiaModal('video'));
    $('#enviar-audio').click(() => openMidiaModal('audio'));

    // Inicialização
    loadConversations();
    loadParticipants();
});
</script>
