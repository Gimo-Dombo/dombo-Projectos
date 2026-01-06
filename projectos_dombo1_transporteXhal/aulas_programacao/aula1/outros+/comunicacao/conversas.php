<?php
session_start();

require_once __DIR__ . '/../php/conexao.php';
// require_once __DIR__ . '/../../php/verificar_acesso.php'; // Se quiser reutilizar a função

// Redireciona se não estiver logado
/* if (!isset($_SESSION['usuario_id'])) {
    header('Location: login.html');
    exit();
}  */

// Lista de cargos permitidos
$cargosPermitidos = [
    'administrador',
    'gerente',
    'funcionario-plus',
    'funcionario-interacao',
    'funcionario-balcao'
];

// Verifica permissão de acesso
/*   if (!in_array($_SESSION['cargo'], $cargosPermitidos)) {
    header('Location: acesso_negado.php');
    exit();
}   */

// Define função utilitária se necessário
if (!function_exists('verificar_acesso')) {
    function verificar_acesso(array $permitidos) {
        if (!isset($_SESSION['cargo']) || !in_array($_SESSION['cargo'], $permitidos)) {
            die('Acesso negado.');
        }
    }
}

include 'header.php';
?>


<div class="row">
    <div class="col-md-4">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5>Conversas</h5>
                <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#novaConversaModal">
                    <i class="fas fa-plus"></i> Nova
                </button>
            </div>
            <div class="card-body" id="conversas-list">
                <!-- Lista de conversas será carregada via AJAX -->
                <div class="text-center">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Carregando...</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-8">
        <div class="card">
            <div class="card-header" id="conversa-header">
                <h5>Selecione uma conversa</h5>
            </div>
            <div class="card-body" id="conversa-body" style="height: 500px; overflow-y: auto;">
                <div class="text-center py-5">
                    <i class="fas fa-comments fa-3x text-muted mb-3"></i>
                    <p>Selecione uma conversa para visualizar as mensagens</p>
                </div>
            </div>
            <div class="card-footer" id="conversa-footer" style="display: none;">
                <div class="input-group">
                    <input type="text" class="form-control" id="mensagem-texto" placeholder="Digite sua mensagem...">
                    <button class="btn btn-outline-secondary" type="button" id="enviar-mensagem">
                        <i class="fas fa-paper-plane"></i>
                    </button>
                    <button class="btn btn-outline-secondary" type="button" id="enviar-midia">
                        <i class="fas fa-paperclip"></i>
                    </button>
                </div>
                <div class="mt-2" id="midia-options" style="display: none;">
                    <button class="btn btn-sm btn-outline-primary me-2" id="enviar-imagem">
                        <i class="fas fa-image"></i> Imagem
                    </button>
                    <button class="btn btn-sm btn-outline-primary me-2" id="enviar-video">
                        <i class="fas fa-video"></i> Vídeo
                    </button>
                    <button class="btn btn-sm btn-outline-primary" id="enviar-audio">
                        <i class="fas fa-microphone"></i> Áudio
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Nova Conversa -->
<div class="modal fade" id="novaConversaModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Nova Conversa</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="form-nova-conversa">
                    <div class="mb-3">
                        <label class="form-label">Tipo de Conversa</label>
                        <select class="form-select" id="tipo-conversa" required>
                            <option value="privada">Privada</option>
                            <option value="grupo">Grupo</option>
                            <option value="departamento">Departamento</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Título (opcional para privada)</label>
                        <input type="text" class="form-control" id="titulo-conversa">
                    </div>
                    <div class="mb-3" id="participantes-container">
                        <label class="form-label">Participantes</label>
                        <div id="lista-participantes">
                            <!-- Lista de participantes será carregada via AJAX -->
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-primary" id="criar-conversa">Criar</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal Envio de Mídia -->
<div class="modal fade" id="midiaModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="midiaModalTitle">Enviar Mídia</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="form-midia">
                    <div class="mb-3" id="imagem-container" style="display: none;">
                        <label class="form-label">Selecione uma imagem</label>
                        <input type="file" class="form-control" id="imagem-upload" accept="image/*">
                    </div>
                    <div class="mb-3" id="video-container" style="display: none;">
                        <label class="form-label">Selecione um vídeo</label>
                        <input type="file" class="form-control" id="video-upload" accept="video/*">
                    </div>
                    <div class="mb-3" id="audio-container" style="display: none;">
                        <label class="form-label">Gravar áudio</label>
                        <div class="text-center">
                            <button type="button" class="btn btn-danger rounded-circle p-3" id="record-audio">
                                <i class="fas fa-microphone"></i>
                            </button>
                            <div class="mt-2" id="audio-visualizer"></div>
                            <audio id="audio-preview" controls style="display: none;"></audio>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-primary" id="enviar-midia-btn" disabled>Enviar</button>
            </div>
        </div>
    </div>
</div>

<script src="conversas.js"></script>

<script>
$(document).ready(function() {
    let currentConversationId = null;
    let mediaRecorder = null;
    let audioChunks = [];
    
    // Carrega lista de conversas
    function loadConversations() {
        $.ajax({
            url: 'api/conversas.php?action=list',
            method: 'GET',
            success: function(data) {
                $('#conversas-list').html(data);
            }
        });
    }
    
    // Carrega participantes para nova conversa
    function loadParticipants() {
        $.ajax({
            url: 'api/usuarios.php?action=all',
            method: 'GET',
            success: function(data) {
                $('#lista-participantes').html(data);
            }
        });
    }
    
    // Carrega mensagens de uma conversa
    function loadMessages(conversaId) {
        currentConversationId = conversaId;
        $.ajax({
            url: 'api/mensagens.php?action=list&conversa_id=' + conversaId,
            method: 'GET',
            success: function(data) {
                $('#conversa-body').html(data);
                $('#conversa-body').scrollTop($('#conversa-body')[0].scrollHeight);
                $('#conversa-footer').show();
            }
        });
    }
    
    // Envia mensagem de texto
    function sendTextMessage() {
        const message = $('#mensagem-texto').val().trim();
        if(message && currentConversationId) {
            $.ajax({
                url: 'api/mensagens.php',
                method: 'POST',
                data: {
                    action: 'send',
                    conversa_id: currentConversationId,
                    tipo: 'texto',
                    conteudo: message
                },
                success: function() {
                    $('#mensagem-texto').val('');
                    loadMessages(currentConversationId);
                }
            });
        }
    }
    
    // Inicializa
    loadConversations();
    
    // Evento de clique em uma conversa
    $(document).on('click', '.conversa-item', function() {
        const conversaId = $(this).data('id');
        const conversaTitulo = $(this).data('titulo');
        
        $('#conversa-header h5').text(conversaTitulo);
        loadMessages(conversaId);
    });
    
    // Evento de enviar mensagem
    $('#enviar-mensagem').click(sendTextMessage);
    $('#mensagem-texto').keypress(function(e) {
        if(e.which == 13) {
            sendTextMessage();
        }
    });
    
    // Evento de mostrar opções de mídia
    $('#enviar-midia').click(function() {
        $('#midia-options').toggle();
    });
    
    // Evento de abrir modal para enviar imagem
    $('#enviar-imagem').click(function() {
        $('#midiaModalTitle').text('Enviar Imagem');
        $('#imagem-container').show();
        $('#video-container').hide();
        $('#audio-container').hide();
        $('#midiaModal').modal('show');
    });
    
    // Evento de abrir modal para enviar vídeo
    $('#enviar-video').click(function() {
        $('#midiaModalTitle').text('Enviar Vídeo');
        $('#imagem-container').hide();
        $('#video-container').show();
        $('#audio-container').hide();
        $('#midiaModal').modal('show');
    });
    
    // Evento de abrir modal para enviar áudio
    $('#enviar-audio').click(function() {
        $('#midiaModalTitle').text('Enviar Áudio');
        $('#imagem-container').hide();
        $('#video-container').hide();
        $('#audio-container').show();
        $('#midiaModal').modal('show');
    });
    
    // Evento de gravar áudio
    $('#record-audio').click(function() {
        if(!mediaRecorder) {
            navigator.mediaDevices.getUserMedia({ audio: true })
                .then(function(stream) {
                    mediaRecorder = new MediaRecorder(stream);
                    audioChunks = [];
                    
                    mediaRecorder.ondataavailable = function(e) {
                        audioChunks.push(e.data);
                    };
                    
                    mediaRecorder.onstop = function() {
                        const audioBlob = new Blob(audioChunks, { type: 'audio/wav' });
                        const audioUrl = URL.createObjectURL(audioBlob);
                        $('#audio-preview').attr('src', audioUrl);
                        $('#audio-preview').show();
                        $('#enviar-midia-btn').prop('disabled', false);
                    };
                    
                    mediaRecorder.start();
                    $('#record-audio').html('<i class="fas fa-stop"></i>');
                    $('#record-audio').removeClass('btn-danger').addClass('btn-dark');
                })
                .catch(function(err) {
                    console.error('Erro ao acessar microfone:', err);
                    alert('Erro ao acessar microfone. Verifique as permissões.');
                });
        } else {
            mediaRecorder.stop();
            mediaRecorder.stream.getTracks().forEach(track => track.stop());
            mediaRecorder = null;
            $('#record-audio').html('<i class="fas fa-microphone"></i>');
            $('#record-audio').removeClass('btn-dark').addClass('btn-danger');
        }
    });
    
    // Evento de enviar mídia
    $('#enviar-midia-btn').click(function() {
        const formData = new FormData();
        formData.append('action', 'send');
        formData.append('conversa_id', currentConversationId);
        
        if($('#imagem-container').is(':visible')) {
            const imageFile = $('#imagem-upload')[0].files[0];
            if(imageFile) {
                formData.append('tipo', 'imagem');
                formData.append('midia', imageFile);
            }
        } else if($('#video-container').is(':visible')) {
            const videoFile = $('#video-upload')[0].files[0];
            if(videoFile) {
                formData.append('tipo', 'video');
                formData.append('midia', videoFile);
            }
        } else if($('#audio-container').is(':visible')) {
            const audioBlob = new Blob(audioChunks, { type: 'audio/wav' });
            formData.append('tipo', 'audio');
            formData.append('midia', audioBlob, 'audio.wav');
        }
        
        $.ajax({
            url: 'api/mensagens.php',
            method: 'POST',
            data: formData,
            contentType: false,
            processData: false,
            success: function() {
                $('#midiaModal').modal('hide');
                loadMessages(currentConversationId);
                resetMediaForm();
            }
        });
    });
    
    // Resetar formulário de mídia
    function resetMediaForm() {
        $('#imagem-upload').val('');
        $('#video-upload').val('');
        $('#audio-preview').hide();
        $('#audio-preview').attr('src', '');
        audioChunks = [];
        $('#enviar-midia-btn').prop('disabled', true);
    }
    
    // Fechar modal reseta o formulário
    $('#midiaModal').on('hidden.bs.modal', function() {
        resetMediaForm();
    });
    
    // Carrega participantes quando modal de nova conversa é aberto
    $('#novaConversaModal').on('show.bs.modal', function() {
        loadParticipants();
    });
    
    // Cria nova conversa
    $('#criar-conversa').click(function() {
        const tipo = $('#tipo-conversa').val();
        const titulo = $('#titulo-conversa').val();
        const participantes = [];
        
        $('.participante-checkbox:checked').each(function() {
            participantes.push($(this).val());
        });
        
        if((tipo === 'privada' && participantes.length === 1) || 
           ((tipo === 'grupo' || tipo === 'departamento') && participantes.length > 0)) {
            $.ajax({
                url: 'api/conversas.php',
                method: 'POST',
                data: {
                    action: 'create',
                    tipo: tipo,
                    titulo: titulo,
                    participantes: participantes
                },
                success: function(response) {
                    $('#novaConversaModal').modal('hide');
                    loadConversations();
                }
            });
        } else {
            alert('Selecione os participantes corretamente!');
        }
    });
    
    // Atualiza conversas periodicamente
    setInterval(loadConversations, 10000);
});
</script>

<?php include 'footer.php'; ?>