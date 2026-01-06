<?php
session_start();
include __DIR__ . '/../php/conexao.php';
//include 'php/verificar_acesso.php'; 
// verificar_acesso(['admin', 'gerente', 'funcionario']);
// include 'includes/head.php';    
// include 'includes/navbar.php';

include 'header.php';
?>

<div class="row">
    <div class="col-md-8 mx-auto">
        <div class="card">
            <div class="card-header">
                <h5>Transmissão ao Vivo</h5>
            </div>
            <div class="card-body">
                <div id="live-container">
                    <div class="text-center py-5" id="live-setup">
                        <i class="fas fa-video fa-3x text-muted mb-3"></i>
                        <h4>Configurar Transmissão</h4>
                        <form id="live-form">
                            <div class="mb-3">
                                <label for="live-title" class="form-label">Título</label>
                                <input type="text" class="form-control" id="live-title" required>
                            </div>
                            <div class="mb-3">
                                <label for="live-desc" class="form-label">Descrição</label>
                                <textarea class="form-control" id="live-desc" rows="3"></textarea>
                            </div>
                            <div class="d-grid gap-2">
                                <button type="button" class="btn btn-success" id="start-live">
                                    <i class="fas fa-broadcast-tower"></i> Iniciar Transmissão
                                </button>
                            </div>
                        </form>
                    </div>
                    
                    <div id="live-stream" style="display: none;">
                        <div class="ratio ratio-16x9 mb-3">
                            <video id="live-video" autoplay muted></video>
                        </div>
                        <div class="d-flex justify-content-between mb-3">
                            <h5 id="live-current-title"></h5>
                            <span class="badge bg-danger" id="live-status">AO VIVO</span>
                        </div>
                        <p id="live-current-desc"></p>
                        <div class="d-grid gap-2">
                            <button type="button" class="btn btn-danger" id="stop-live">
                                <i class="fas fa-stop"></i> Encerrar Transmissão
                            </button>
                        </div>
                    </div>
                </div>
                
                <div class="mt-5">
                    <h5>Transmissões Anteriores</h5>
                    <div class="list-group" id="previous-lives">
                        <!-- Lista de lives anteriores será carregada via AJAX -->
                        <div class="text-center">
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

<script>
$(document).ready(function() {
    let mediaStream = null;
    let mediaRecorder = null;
    let liveId = null;
    
    // Carrega lives anteriores
    function loadPreviousLives() {
        $.ajax({
            url: 'api/lives.php?action=previous',
            method: 'GET',
            success: function(data) {
                $('#previous-lives').html(data);
            }
        });
    }
    
    // Inicia transmissão
    $('#start-live').click(function() {
        const title = $('#live-title').val().trim();
        const desc = $('#live-desc').val().trim();
        
        if(title) {
            // Primeiro cria a live no banco de dados
            $.ajax({
                url: 'api/lives.php',
                method: 'POST',
                data: {
                    action: 'create',
                    titulo: title,
                    descricao: desc
                },
                success: function(response) {
                    liveId = response.id;
                    
                    // Configura a transmissão de vídeo
                    navigator.mediaDevices.getUserMedia({ video: true, audio: true })
                        .then(function(stream) {
                            mediaStream = stream;
                            const video = document.getElementById('live-video');
                            video.srcObject = stream;
                            
                            // Configura o MediaRecorder para streaming (simplificado)
                            mediaRecorder = new MediaRecorder(stream);
                            
                            // Aqui você normalmente enviaria os chunks para um servidor de streaming
                            // Mas para simplificar, vamos apenas mostrar localmente
                            
                            // Mostra a interface de transmissão
                            $('#live-setup').hide();
                            $('#live-stream').show();
                            $('#live-current-title').text(title);
                            $('#live-current-desc').text(desc);
                            
                            // Inicia "transmissão"
                            mediaRecorder.start();
                            
                            // Atualiza status no banco de dados
                            $.ajax({
                                url: 'api/lives.php',
                                method: 'POST',
                                data: {
                                    action: 'update_status',
                                    id: liveId,
                                    status: 'ativa'
                                }
                            });
                        })
                        .catch(function(err) {
                            console.error('Erro ao acessar câmera/microfone:', err);
                            alert('Erro ao acessar câmera/microfone. Verifique as permissões.');
                            
                            // Remove a live criada em caso de erro
                            if(liveId) {
                                $.ajax({
                                    url: 'api/lives.php',
                                    method: 'POST',
                                    data: {
                                        action: 'delete',
                                        id: liveId
                                    }
                                });
                            }
                        });
                }
            });
        } else {
            alert('Digite um título para a transmissão!');
        }
    });
    
    // Encerra transmissão
    $('#stop-live').click(function() {
        if(mediaRecorder && mediaRecorder.state !== 'inactive') {
            mediaRecorder.stop();
        }
        
        if(mediaStream) {
            mediaStream.getTracks().forEach(track => track.stop());
        }
        
        // Atualiza status no banco de dados
        if(liveId) {
            $.ajax({
                url: 'api/lives.php',
                method: 'POST',
                data: {
                    action: 'update_status',
                    id: liveId,
                    status: 'encerrada'
                },
                success: function() {
                    // Volta para a tela de setup
                    $('#live-stream').hide();
                    $('#live-setup').show();
                    $('#live-title').val('');
                    $('#live-desc').val('');
                    liveId = null;
                    
                    // Recarrega a lista de lives
                    loadPreviousLives();
                }
            });
        }
    });
    
    // Carrega lives anteriores ao iniciar
    loadPreviousLives();
    
    // Limpa recursos quando a página é fechada
    window.addEventListener('beforeunload', function() {
        if(mediaRecorder && mediaRecorder.state !== 'inactive') {
            mediaRecorder.stop();
        }
        
        if(mediaStream) {
            mediaStream.getTracks().forEach(track => track.stop());
        }
        
        // Atualiza status se ainda estiver ativo
        if(liveId) {
            $.ajax({
                url: 'api/lives.php',
                method: 'POST',
                data: {
                    action: 'update_status',
                    id: liveId,
                    status: 'encerrada'
                },
                async: false // Faz a requisição de forma síncrona para garantir que execute
            });
        }
    });
});
</script>

<?php include 'footer.php'; ?>