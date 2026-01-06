<?php
session_start();
include __DIR__ . '/../php/conexao.php';
include 'header.php';

// Verificar se o navegador suporta as APIs necessárias
$supportsMedia = true;
?>

<div class="row">
    <div class="col-md-10 mx-auto">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Transmissão e Captura de Mídia</h5>
                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" id="mode-switch">
                    <label class="form-check-label" for="mode-switch">Modo Transmissão</label>
                </div>
            </div>
            <div class="card-body">
                <!-- Mensagem para navegadores sem suporte -->
                <div id="no-support" class="alert alert-danger" style="display: <?= $supportsMedia ? 'none' : 'block' ?>;">
                    Seu navegador não suporta os recursos necessários para esta funcionalidade. 
                    Por favor, utilize Chrome, Firefox ou Edge atualizados.
                </div>
                
                <!-- Container principal -->
                <div id="media-container">
                    <!-- Seção de configuração -->
                    <div id="media-setup" class="text-center py-4">
                        <div class="mb-4">
                            <i class="fas fa-camera fa-3x text-primary mb-3"></i>
                            <h4>Configurar Dispositivo</h4>
                        </div>
                        
                        <form id="media-form">
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label for="media-title" class="form-label">Título</label>
                                    <input type="text" class="form-control" id="media-title" required>
                                </div>
                                <div class="col-md-6">
                                    <label for="media-type" class="form-label">Tipo de Mídia</label>
                                    <select class="form-select" id="media-type">
                                        <option value="video">Vídeo</option>
                                        <option value="photo">Foto</option>
                                        <option value="live">Transmissão ao Vivo</option>
                                    </select>
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <label for="media-desc" class="form-label">Descrição</label>
                                <textarea class="form-control" id="media-desc" rows="2"></textarea>
                            </div>
                            
                            <div id="video-options" class="mb-3">
                                <div class="row">
                                    <div class="col-md-4">
                                        <label for="video-quality" class="form-label">Qualidade do Vídeo</label>
                                        <select class="form-select" id="video-quality">
                                            <option value="high">Alta (1080p)</option>
                                            <option value="medium" selected>Média (720p)</option>
                                            <option value="low">Baixa (480p)</option>
                                        </select>
                                    </div>
                                    <div class="col-md-4">
                                        <label for="audio-source" class="form-label">Fonte de Áudio</label>
                                        <select class="form-select" id="audio-source">
                                            <option value="mic">Microfone</option>
                                            <option value="none">Sem Áudio</option>
                                        </select>
                                    </div>
                                    <div class="col-md-4">
                                        <label for="camera-facing" class="form-label">Câmera</label>
                                        <select class="form-select" id="camera-facing">
                                            <option value="user">Frontal</option>
                                            <option value="environment">Traseira</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="d-grid gap-2">
                                <button type="button" class="btn btn-primary" id="start-media">
                                    <i class="fas fa-play"></i> Iniciar Captura
                                </button>
                            </div>
                        </form>
                    </div>
                    
                    <!-- Seção de visualização e captura -->
                    <div id="media-preview" style="display: none;">
                        <div class="ratio ratio-16x9 mb-3 bg-dark position-relative">
                            <video id="media-video" autoplay muted class="w-100"></video>
                            <canvas id="media-canvas" style="display: none;"></canvas>
                            <div id="recording-indicator" class="position-absolute top-0 start-0 m-2" style="display: none;">
                                <span class="badge bg-danger">
                                    <i class="fas fa-circle"></i> Gravando
                                    <span id="recording-timer">00:00</span>
                                </span>
                            </div>
                        </div>
                        
                        <div class="d-flex justify-content-between mb-3">
                            <h5 id="media-current-title"></h5>
                            <div>
                                <span class="badge bg-success me-2" id="media-type-badge">Foto</span>
                                <span class="badge bg-info" id="media-status">Pré-visualização</span>
                            </div>
                        </div>
                        
                        <p id="media-current-desc" class="mb-3"></p>
                        
                        <div class="d-flex flex-wrap gap-2 mb-3" id="media-controls">
                            <button type="button" class="btn btn-success flex-grow-1" id="capture-media">
                                <i class="fas fa-camera"></i> Capturar Foto
                            </button>
                            <button type="button" class="btn btn-danger flex-grow-1" id="record-media" style="display: none;">
                                <i class="fas fa-video"></i> Gravar Vídeo
                            </button>
                            <button type="button" class="btn btn-warning flex-grow-1" id="stop-record" style="display: none;">
                                <i class="fas fa-stop"></i> Parar Gravação
                            </button>
                            <button type="button" class="btn btn-primary flex-grow-1" id="switch-camera">
                                <i class="fas fa-sync-alt"></i> Trocar Câmera
                            </button>
                        </div>
                        
                        <div class="d-grid gap-2">
                            <button type="button" class="btn btn-outline-danger" id="stop-media">
                                <i class="fas fa-stop"></i> Encerrar Sessão
                            </button>
                        </div>
                    </div>
                    
                    <!-- Seção de resultados (fotos/vídeos capturados) -->
                    <div id="media-results" class="mt-4" style="display: none;">
                        <h5 class="mb-3">Resultados da Captura</h5>
                        <div class="row g-3" id="media-gallery">
                            <!-- Itens de mídia serão adicionados aqui -->
                        </div>
                    </div>
                </div>
                
                <!-- Seção de histórico -->
                <div class="mt-5">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5>Histórico de Mídias</h5>
                        <div class="btn-group">
                            <button type="button" class="btn btn-sm btn-outline-secondary active filter-btn" data-filter="all">Todos</button>
                            <button type="button" class="btn btn-sm btn-outline-secondary filter-btn" data-filter="photo">Fotos</button>
                            <button type="button" class="btn btn-sm btn-outline-secondary filter-btn" data-filter="video">Vídeos</button>
                            <button type="button" class="btn btn-sm btn-outline-secondary filter-btn" data-filter="live">Transmissões</button>
                        </div>
                    </div>
                    
                    <div class="list-group" id="media-history">
                        <div class="text-center py-4">
                            <div class="spinner-border text-primary" role="status">
                                <span class="visually-hidden">Carregando...</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal para visualização de mídia -->
<div class="modal fade" id="mediaModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="mediaModalTitle"></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center">
                <img id="modal-media-image" src="" class="img-fluid mb-3" style="display: none;">
                <video id="modal-media-video" controls class="w-100" style="display: none;"></video>
                <p id="modal-media-desc" class="mt-3"></p>
            </div>
            <div class="modal-footer">
                <a href="#" class="btn btn-success" id="download-media" download>
                    <i class="fas fa-download"></i> Baixar
                </a>
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fechar</button>
            </div>
        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    // Variáveis globais
    let mediaStream = null;
    let mediaRecorder = null;
    let recordedChunks = [];
    let mediaId = null;
    let timerInterval = null;
    let secondsElapsed = 0;
    let currentCamera = 'user';
    let isRecording = false;
    let isLive = false;
    
    // Verificar suporte do navegador
    function checkSupport() {
        if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {
            $('#no-support').show();
            $('#media-form, #media-history').hide();
            return false;
        }
        return true;
    }
    
    // Carregar histórico de mídias
    function loadMediaHistory(filter = 'all') {
        $.ajax({
            url: 'api/media.php?action=list&filter=' + filter,
            method: 'GET',
            success: function(data) {
                $('#media-history').html(data);
            }
        });
    }
    
    // Formatador de tempo
    function formatTime(seconds) {
        const mins = Math.floor(seconds / 60).toString().padStart(2, '0');
        const secs = (seconds % 60).toString().padStart(2, '0');
        return `${mins}:${secs}`;
    }
    
    // Atualizar timer de gravação
    function updateTimer() {
        secondsElapsed++;
        $('#recording-timer').text(formatTime(secondsElapsed));
    }
    
    // Iniciar captura de mídia
    $('#start-media').click(async function() {
        if (!checkSupport()) return;
        
        const title = $('#media-title').val().trim();
        const desc = $('#media-desc').val().trim();
        const mediaType = $('#media-type').val();
        
        if (!title) {
            alert('Digite um título para a sessão!');
            return;
        }
        
        // Configurações do dispositivo
        const constraints = {
            video: {
                facingMode: currentCamera,
                width: { ideal: 1280 },
                height: { ideal: 720 }
            },
            audio: mediaType !== 'photo' && $('#audio-source').val() === 'mic'
        };
        
        // Ajustar qualidade
        const quality = $('#video-quality').val();
        if (quality === 'high') {
            constraints.video.width = { ideal: 1920 };
            constraints.video.height = { ideal: 1080 };
        } else if (quality === 'low') {
            constraints.video.width = { ideal: 640 };
            constraints.video.height = { ideal: 480 };
        }
        
        try {
            // Criar entrada no banco de dados
            const response = await $.ajax({
                url: 'api/media.php',
                method: 'POST',
                data: {
                    action: 'create',
                    titulo: title,
                    descricao: desc,
                    tipo: mediaType
                }
            });
            
            mediaId = response.id;
            
            // Obter stream da câmera
            mediaStream = await navigator.mediaDevices.getUserMedia(constraints);
            const video = document.getElementById('media-video');
            video.srcObject = mediaStream;
            
            // Configurar MediaRecorder se for vídeo ou live
            if (mediaType === 'video' || mediaType === 'live') {
                mediaRecorder = new MediaRecorder(mediaStream, {
                    mimeType: 'video/webm;codecs=vp9',
                    audioBitsPerSecond: 128000,
                    videoBitsPerSecond: 2500000
                });
                
                mediaRecorder.ondataavailable = function(event) {
                    if (event.data.size > 0) {
                        recordedChunks.push(event.data);
                    }
                };
                
                mediaRecorder.onstop = async function() {
                    if (isRecording && recordedChunks.length > 0) {
                        const blob = new Blob(recordedChunks, { type: 'video/webm' });
                        await saveMedia(blob, 'video');
                    }
                    recordedChunks = [];
                    isRecording = false;
                    clearInterval(timerInterval);
                    $('#recording-indicator').hide();
                    $('#record-media').show();
                    $('#stop-record').hide();
                };
            }
            
            // Atualizar UI
            $('#media-setup').hide();
            $('#media-preview').show();
            $('#media-current-title').text(title);
            $('#media-current-desc').text(desc);
            $('#media-type-badge').text(mediaType === 'photo' ? 'Foto' : mediaType === 'video' ? 'Vídeo' : 'Transmissão');
            $('#media-status').text('Pré-visualização');
            
            // Mostrar controles apropriados
            if (mediaType === 'photo') {
                $('#capture-media').show();
                $('#record-media, #stop-record').hide();
            } else if (mediaType === 'video') {
                $('#capture-media').hide();
                $('#record-media').show();
                $('#stop-record').hide();
            } else { // live
                $('#capture-media, #record-media, #stop-record').hide();
                startLiveStream();
            }
            
        } catch (err) {
            console.error('Erro ao iniciar captura:', err);
            alert('Erro ao acessar o dispositivo. Verifique as permissões.');
            
            // Remover entrada no banco de dados em caso de erro
            if (mediaId) {
                $.ajax({
                    url: 'api/media.php',
                    method: 'POST',
                    data: {
                        action: 'delete',
                        id: mediaId
                    }
                });
            }
        }
    });
    
    // Capturar foto
    $('#capture-media').click(function() {
        const video = document.getElementById('media-video');
        const canvas = document.getElementById('media-canvas');
        const context = canvas.getContext('2d');
        
        // Ajustar canvas para o tamanho do vídeo
        canvas.width = video.videoWidth;
        canvas.height = video.videoHeight;
        context.drawImage(video, 0, 0, canvas.width, canvas.height);
        
        // Converter para blob e salvar
        canvas.toBlob(async function(blob) {
            await saveMedia(blob, 'photo');
        }, 'image/jpeg', 0.9);
    });
    
    // Iniciar gravação de vídeo
    $('#record-media').click(function() {
        if (mediaRecorder && mediaRecorder.state === 'inactive') {
            recordedChunks = [];
            mediaRecorder.start(1000); // Coletar dados a cada 1s
            isRecording = true;
            secondsElapsed = 0;
            timerInterval = setInterval(updateTimer, 1000);
            
            $('#recording-indicator').show();
            $('#record-media').hide();
            $('#stop-record').show();
            $('#media-status').text('Gravando');
        }
    });
    
    // Parar gravação de vídeo
    $('#stop-record').click(function() {
        if (mediaRecorder && mediaRecorder.state === 'recording') {
            mediaRecorder.stop();
        }
    });
    
    // Iniciar transmissão ao vivo
    function startLiveStream() {
        if (mediaRecorder) {
            // Aqui você normalmente enviaria para um servidor de streaming
            // Para simplificar, vamos apenas simular
            mediaRecorder.start(1000);
            isLive = true;
            $('#media-status').text('AO VIVO');
        }
    }
    
    // Salvar mídia no servidor
    async function saveMedia(blob, type) {
        const formData = new FormData();
        formData.append('action', 'upload');
        formData.append('id', mediaId);
        formData.append('type', type);
        formData.append('media', blob, `media_${mediaId}.${type === 'photo' ? 'jpg' : 'webm'}`);
        
        try {
            const response = await $.ajax({
                url: 'api/media.php',
                method: 'POST',
                data: formData,
                processData: false,
                contentType: false
            });
            
            // Adicionar à galeria
            addToGallery(response);
            
            return true;
        } catch (err) {
            console.error('Erro ao salvar mídia:', err);
            return false;
        }
    }
    
    // Adicionar item à galeria
    function addToGallery(media) {
        $('#media-results').show();
        
        let html = '';
        if (media.tipo === 'photo') {
            html = `
                <div class="col-md-4">
                    <div class="card">
                        <img src="${media.caminho}" class="card-img-top" alt="${media.titulo}">
                        <div class="card-body">
                            <h6 class="card-title">${media.titulo}</h6>
                            <button class="btn btn-sm btn-outline-primary view-media" 
                                data-type="photo" 
                                data-src="${media.caminho}"
                                data-title="${media.titulo}"
                                data-desc="${media.descricao}">
                                Visualizar
                            </button>
                        </div>
                    </div>
                </div>
            `;
        } else { // video ou live
            html = `
                <div class="col-md-6">
                    <div class="card">
                        <div class="ratio ratio-16x9">
                            <video src="${media.caminho}" class="w-100" controls></video>
                        </div>
                        <div class="card-body">
                            <h6 class="card-title">${media.titulo}</h6>
                            <button class="btn btn-sm btn-outline-primary view-media" 
                                data-type="video" 
                                data-src="${media.caminho}"
                                data-title="${media.titulo}"
                                data-desc="${media.descricao}">
                                Visualizar
                            </button>
                        </div>
                    </div>
                </div>
            `;
        }
        
        $('#media-gallery').prepend(html);
    }
    
    // Trocar câmera
    $('#switch-camera').click(async function() {
        if (mediaStream) {
            currentCamera = currentCamera === 'user' ? 'environment' : 'user';
            
            // Parar streams atuais
            mediaStream.getTracks().forEach(track => track.stop());
            if (mediaRecorder && mediaRecorder.state !== 'inactive') {
                mediaRecorder.stop();
            }
            
            // Reiniciar com nova câmera
            await $('#start-media').click();
        }
    });
    
    // Encerrar sessão
    $('#stop-media').click(function() {
        // Parar gravações/transmissões
        if (mediaRecorder && mediaRecorder.state !== 'inactive') {
            mediaRecorder.stop();
        }
        
        // Parar stream da câmera
        if (mediaStream) {
            mediaStream.getTracks().forEach(track => track.stop());
        }
        
        // Atualizar status no banco de dados
        if (mediaId) {
            $.ajax({
                url: 'api/media.php',
                method: 'POST',
                data: {
                    action: 'update_status',
                    id: mediaId,
                    status: isLive ? 'encerrada' : 'concluída'
                }
            });
        }
        
        // Resetar UI
        $('#media-preview').hide();
        $('#media-setup').show();
        $('#media-title, #media-desc').val('');
        mediaId = null;
        isLive = false;
        
        // Recarregar histórico
        loadMediaHistory();
    });
    
    // Visualizar mídia no modal
    $(document).on('click', '.view-media', function() {
        const type = $(this).data('type');
        const src = $(this).data('src');
        const title = $(this).data('title');
        const desc = $(this).data('desc');
        
        $('#mediaModalTitle').text(title);
        $('#modal-media-desc').text(desc);
        $('#download-media').attr('href', src);
        
        if (type === 'photo') {
            $('#modal-media-image').attr('src', src).show();
            $('#modal-media-video').hide();
        } else {
            $('#modal-media-video').attr('src', src).show();
            $('#modal-media-image').hide();
        }
        
        $('#mediaModal').modal('show');
    });
    
    // Filtrar histórico
    $('.filter-btn').click(function() {
        $('.filter-btn').removeClass('active');
        $(this).addClass('active');
        loadMediaHistory($(this).data('filter'));
    });
    
    // Alternar entre modos (captura/transmissão)
    $('#mode-switch').change(function() {
        const isLiveMode = $(this).is(':checked');
        
        if (isLiveMode) {
            $('#media-type').val('live');
            $('#video-options').show();
            $('#audio-source').val('mic');
        } else {
            $('#media-type').val('photo');
        }
        
        $('#media-type').trigger('change');
    });
    
    // Mostrar/ocultar opções conforme tipo de mídia
    $('#media-type').change(function() {
        const type = $(this).val();
        
        if (type === 'photo') {
            $('#video-options').hide();
            $('#audio-source').val('none');
        } else {
            $('#video-options').show();
            if (type === 'live') {
                $('#audio-source').val('mic');
            }
        }
    });
    
    // Carregar histórico inicial
    loadMediaHistory();
    
    // Limpar recursos ao sair da página
    window.addEventListener('beforeunload', function() {
        if (mediaRecorder && mediaRecorder.state !== 'inactive') {
            mediaRecorder.stop();
        }
        
        if (mediaStream) {
            mediaStream.getTracks().forEach(track => track.stop());
        }
        
        // Atualizar status se ainda estiver ativo
        if (mediaId && (isRecording || isLive)) {
            $.ajax({
                url: 'api/media.php',
                method: 'POST',
                data: {
                    action: 'update_status',
                    id: mediaId,
                    status: 'encerrada'
                },
                async: false
            });
        }
    });
});
</script>

<?php include 'footer.php'; ?>