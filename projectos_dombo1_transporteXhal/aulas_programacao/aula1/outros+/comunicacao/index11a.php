<?php
session_start();
include __DIR__ . '/../php/conexao.php';

// Verificação de sessão
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Verificação de autenticação
if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit();
}

// Função de verificação de acesso
if (!function_exists('verificar_acesso')) {
    function verificar_acesso($cargosPermitidos = []) {
        if (!isset($_SESSION['cargo']) || !in_array($_SESSION['cargo'], $cargosPermitidos)) {
            die("Acesso negado.");
        }
    }
}

include 'header.php';
?>

<div class="row">
    <div class="col-md-3">
        <!-- Contatos/Conversas -->
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5>Conversas</h5>
                <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#newChatModal">
                    <i class="fas fa-plus"></i>
                </button>
            </div>
            <div class="card-body p-0" id="conversations-list">
                <div class="list-group list-group-flush">
                    <!-- Conversas serão carregadas via AJAX -->
                    <div class="text-center py-3">
                        <div class="spinner-border text-primary" role="status">
                            <span class="visually-hidden">Carregando...</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Funcionários Online -->
        <div class="card mt-3">
            <div class="card-header"><h5>Online</h5></div>
            <div class="card-body p-0" id="online-users">
                <div class="text-center py-3">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Carregando...</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Área Principal de Chat -->
    <div class="col-md-6">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 id="chat-title">Selecione uma conversa</h5>
                <div id="chat-actions" style="display:none;">
                    <button class="btn btn-sm btn-success me-2" id="start-video-chat">
                        <i class="fas fa-video"></i>
                    </button>
                    <button class="btn btn-sm btn-danger" id="end-chat">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            </div>
            <div class="card-body p-0">
                <div id="chat-container" style="height: 500px; overflow-y: auto; padding: 15px;">
                    <div class="text-center py-5">
                        <i class="fas fa-comments fa-3x text-muted mb-3"></i>
                        <p>Selecione uma conversa para começar a enviar mensagens</p>
                    </div>
                </div>
                <div class="card-footer" id="message-form-container" style="display:none;">
                    <form id="message-form">
                        <div class="input-group mb-2">
                            <button type="button" class="btn btn-light" id="emoji-btn">
                                <i class="far fa-smile"></i>
                            </button>
                            <input type="text" class="form-control" id="message-input" placeholder="Digite sua mensagem...">
                            <button type="button" class="btn btn-light" id="file-btn">
                                <i class="fas fa-paperclip"></i>
                                <input type="file" id="file-input" style="display:none;" accept="image/*,video/*">
                            </button>
                            <button type="submit" class="btn btn-primary">Enviar</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Área de Vídeo/Informações -->
    <div class="col-md-3">
        <!-- Área de Vídeo Chamada -->
        <div class="card mb-3" id="video-call-container" style="display:none;">
            <div class="card-header">
                <h5>Vídeo Chamada</h5>
            </div>
            <div class="card-body text-center">
                <div id="local-video-container">
                    <video id="local-video" autoplay muted style="width:100%; border-radius:5px;"></video>
                </div>
                <div id="remote-video-container" class="mt-2">
                    <video id="remote-video" autoplay style="width:100%; border-radius:5px;"></video>
                </div>
                <div class="mt-2">
                    <button class="btn btn-danger btn-sm" id="end-call-btn">
                        <i class="fas fa-phone-slash"></i> Encerrar
                    </button>
                    <button class="btn btn-secondary btn-sm" id="toggle-video-btn">
                        <i class="fas fa-video"></i> Vídeo
                    </button>
                    <button class="btn btn-secondary btn-sm" id="toggle-audio-btn">
                        <i class="fas fa-microphone"></i> Áudio
                    </button>
                </div>
            </div>
        </div>

        <!-- Informações do Chat -->
        <div class="card" id="chat-info-container">
            <div class="card-header">
                <h5>Informações</h5>
            </div>
            <div class="card-body">
                <div class="text-center py-3">
                    <i class="fas fa-info-circle fa-2x text-muted"></i>
                    <p class="mt-2">Nenhuma conversa selecionada</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Nova Conversa -->
<div class="modal fade" id="newChatModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Nova Conversa</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="input-group mb-3">
                    <input type="text" class="form-control" id="user-search" placeholder="Buscar usuário...">
                    <button class="btn btn-primary" id="search-user-btn">Buscar</button>
                </div>
                <div id="search-results" class="list-group"></div>
            </div>
        </div>
    </div>
</div>

<!-- Emoji Picker (hidden by default) -->
<div id="emoji-picker" style="display:none; position:absolute; bottom:60px; right:15px; z-index:1000; background:white; border:1px solid #ddd; border-radius:5px; padding:10px; max-width:300px;">
    <div class="emoji-categories">
        <button class="btn btn-sm btn-light" data-category="smileys">😀</button>
        <button class="btn btn-sm btn-light" data-category="animals">🐻</button>
        <button class="btn btn-sm btn-light" data-category="food">🍎</button>
        <button class="btn btn-sm btn-light" data-category="activities">⚽</button>
    </div>
    <div class="emoji-container" style="height:200px; overflow-y:auto;"></div>
</div>

<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/socket.io/4.5.1/socket.io.js"></script>
<script src="https://cdn.jsdelivr.net/npm/emoji-picker-element@1"></script>

<script>
// Variáveis globais
let currentChatId = null;
let socket = null;
let localStream = null;
let peerConnection = null;
let dataChannel = null;

// Inicialização quando o documento estiver pronto
$(document).ready(function() {
    // Conectar ao Socket.IO
    connectSocket();

    // Carregar conversas
    loadConversations();

    // Carregar usuários online
    loadOnlineUsers();

    // Configurar eventos
    setupEventHandlers();

    // Configurar Emoji Picker
    setupEmojiPicker();
});

function connectSocket() {
    socket = io('http://localhost:3000', {
        auth: {
            token: '<?= $_SESSION['usuario_id'] ?>'
        },
        query: {
            userId: '<?= $_SESSION['usuario_id'] ?>',
            userName: '<?= $_SESSION['nome'] ?>'
        }
    });

    socket.on('connect', () => {
        console.log('Conectado ao servidor de chat');
    });

    socket.on('newMessage', (message) => {
        if (message.chatId === currentChatId) {
            appendMessage(message);
        }
    });

    socket.on('userOnlineStatus', (data) => {
        updateOnlineStatus(data.userId, data.isOnline);
    });

    socket.on('videoCallOffer', (data) => {
        handleVideoCallOffer(data);
    });

    socket.on('videoCallAnswer', (data) => {
        handleVideoCallAnswer(data);
    });

    socket.on('iceCandidate', (data) => {
        handleIceCandidate(data);
    });
}

function loadConversations() {
    $.get('api/chat.php?action=getConversations', function(data) {
        if (data.success) {
            const conversations = data.conversations;
            let html = '';
            
            conversations.forEach(conversation => {
                const lastMessage = conversation.lastMessage ? 
                    (conversation.lastMessage.length > 20 ? 
                        conversation.lastMessage.substring(0, 20) + '...' : 
                        conversation.lastMessage) : 
                    'Sem mensagens';
                
                const unreadClass = conversation.unreadCount > 0 ? 'unread-chat' : '';
                
                html += `
                    <a href="#" class="list-group-item list-group-item-action ${unreadClass} conversation-item" 
                        data-chat-id="${conversation.chatId}" 
                        data-user-id="${conversation.otherUserId}">
                        <div class="d-flex w-100 justify-content-between">
                            <h6 class="mb-1">${conversation.otherUserName}</h6>
                            <small>${conversation.lastMessageTime || ''}</small>
                        </div>
                        <p class="mb-1">${lastMessage}</p>
                        ${conversation.unreadCount > 0 ? 
                            `<span class="badge bg-primary rounded-pill">${conversation.unreadCount}</span>` : ''}
                    </a>
                `;
            });
            
            $('#conversations-list').html(html || '<div class="list-group-item">Nenhuma conversa encontrada</div>');
        } else {
            $('#conversations-list').html('<div class="list-group-item text-danger">Erro ao carregar conversas</div>');
        }
    });
}

function loadOnlineUsers() {
    $.get('api/chat.php?action=getOnlineUsers', function(data) {
        if (data.success) {
            let html = '';
            
            data.users.forEach(user => {
                html += `
                    <div class="list-group-item list-group-item-action d-flex align-items-center online-user" 
                        data-user-id="${user.id}">
                        <div class="me-2 online-status ${user.isOnline ? 'online' : 'offline'}"></div>
                        <div>
                            <h6 class="mb-0">${user.name}</h6>
                            <small class="text-muted">${user.cargo}</small>
                        </div>
                    </div>
                `;
            });
            
            $('#online-users').html(html || '<div class="list-group-item">Nenhum usuário online</div>');
        } else {
            $('#online-users').html('<div class="list-group-item text-danger">Erro ao carregar usuários</div>');
        }
    });
}

function setupEventHandlers() {
    // Selecionar conversa
    $(document).on('click', '.conversation-item', function(e) {
        e.preventDefault();
        const chatId = $(this).data('chat-id');
        const userId = $(this).data('user-id');
        
        currentChatId = chatId;
        $('#chat-title').text($(this).find('h6').text());
        $('#message-form-container').show();
        $('#chat-actions').show();
        
        // Carregar mensagens
        loadChatMessages(chatId);
        
        // Marcar como lida
        markAsRead(chatId);
    });
    
    // Enviar mensagem
    $('#message-form').submit(function(e) {
        e.preventDefault();
        const message = $('#message-input').val().trim();
        
        if (message && currentChatId) {
            sendMessage(message);
            $('#message-input').val('');
        }
    });
    
    // Enviar arquivo
    $('#file-input').change(function() {
        if (this.files.length > 0 && currentChatId) {
            sendFile(this.files[0]);
        }
    });
    
    // Botão de arquivo
    $('#file-btn').click(function() {
        $('#file-input').click();
    });
    
    // Iniciar chamada de vídeo
    $('#start-video-chat').click(function() {
        startVideoCall();
    });
    
    // Encerrar chamada
    $('#end-call-btn').click(function() {
        endVideoCall();
    });
    
    // Buscar usuário para nova conversa
    $('#search-user-btn').click(function() {
        const searchTerm = $('#user-search').val().trim();
        if (searchTerm) {
            searchUsers(searchTerm);
        }
    });
    
    // Iniciar nova conversa
    $(document).on('click', '.start-chat-btn', function() {
        const userId = $(this).data('user-id');
        startNewChat(userId);
    });
}

function setupEmojiPicker() {
    const picker = document.createElement('emoji-picker');
    picker.classList.add('emoji-picker');
    document.querySelector('#emoji-picker .emoji-container').appendChild(picker);
    
    $('#emoji-btn').click(function() {
        $('#emoji-picker').toggle();
    });
    
    $(document).click(function(e) {
        if (!$(e.target).closest('#emoji-picker, #emoji-btn').length) {
            $('#emoji-picker').hide();
        }
    });
    
    picker.addEventListener('emoji-click', event => {
        $('#message-input').val($('#message-input').val() + event.detail.unicode);
        $('#emoji-picker').hide();
    });
}

function loadChatMessages(chatId) {
    $.get(`api/chat.php?action=getMessages&chatId=${chatId}`, function(data) {
        if (data.success) {
            $('#chat-container').html('');
            
            data.messages.forEach(message => {
                appendMessage(message);
            });
            
            // Rolagem para baixo
            scrollChatToBottom();
        } else {
            $('#chat-container').html('<div class="alert alert-danger">Erro ao carregar mensagens</div>');
        }
    });
}

function appendMessage(message) {
    const isCurrentUser = message.senderId == '<?= $_SESSION['usuario_id'] ?>';
    const messageClass = isCurrentUser ? 'sent' : 'received';
    const time = new Date(message.timestamp).toLocaleTimeString([], {hour: '2-digit', minute:'2-digit'});
    
    let content = '';
    
    if (message.type === 'text') {
        content = `<div class="message-content">${message.content}</div>`;
    } else if (message.type === 'image') {
        content = `
            <div class="message-image">
                <img src="uploads/${message.content}" class="img-fluid" style="max-height:200px;">
            </div>
        `;
    } else if (message.type === 'video') {
        content = `
            <div class="message-video">
                <video controls style="max-height:200px;">
                    <source src="uploads/${message.content}">
                </video>
            </div>
        `;
    }
    
    const html = `
        <div class="message ${messageClass}">
            <div class="message-header">
                <span class="message-sender">${message.senderName}</span>
                <span class="message-time">${time}</span>
            </div>
            ${content}
        </div>
    `;
    
    $('#chat-container').append(html);
    scrollChatToBottom();
}

function scrollChatToBottom() {
    const container = $('#chat-container');
    container.scrollTop(container[0].scrollHeight);
}

function sendMessage(content) {
    const message = {
        chatId: currentChatId,
        senderId: '<?= $_SESSION['usuario_id'] ?>',
        senderName: '<?= $_SESSION['nome'] ?>',
        content: content,
        type: 'text',
        timestamp: new Date().toISOString()
    };
    
    socket.emit('sendMessage', message);
    appendMessage(message);
    
    // Atualizar no servidor
    $.post('api/chat.php?action=sendMessage', {
        chatId: currentChatId,
        content: content,
        type: 'text'
    });
}

function sendFile(file) {
    const formData = new FormData();
    formData.append('file', file);
    formData.append('chatId', currentChatId);
    formData.append('type', file.type.startsWith('image/') ? 'image' : 'video');
    
    $.ajax({
        url: 'api/chat.php?action=sendFile',
        type: 'POST',
        data: formData,
        processData: false,
        contentType: false,
        success: function(response) {
            if (response.success) {
                const message = {
                    chatId: currentChatId,
                    senderId: '<?= $_SESSION['usuario_id'] ?>',
                    senderName: '<?= $_SESSION['nome'] ?>',
                    content: response.fileName,
                    type: response.type,
                    timestamp: new Date().toISOString()
                };
                
                socket.emit('sendMessage', message);
                appendMessage(message);
            }
        }
    });
}

function markAsRead(chatId) {
    $.post('api/chat.php?action=markAsRead', { chatId: chatId });
}

function searchUsers(searchTerm) {
    $.get(`api/chat.php?action=searchUsers&term=${searchTerm}`, function(data) {
        if (data.success) {
            let html = '';
            
            data.users.forEach(user => {
                html += `
                    <div class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="mb-0">${user.name}</h6>
                            <small class="text-muted">${user.email}</small>
                        </div>
                        <button class="btn btn-sm btn-primary start-chat-btn" data-user-id="${user.id}">
                            <i class="fas fa-comment"></i> Chat
                        </button>
                    </div>
                `;
            });
            
            $('#search-results').html(html || '<div class="list-group-item">Nenhum usuário encontrado</div>');
        } else {
            $('#search-results').html('<div class="list-group-item text-danger">Erro na busca</div>');
        }
    });
}

function startNewChat(userId) {
    $.post('api/chat.php?action=startChat', { userId: userId }, function(data) {
        if (data.success) {
            $('#newChatModal').modal('hide');
            loadConversations();
            
            // Seleciona a nova conversa automaticamente
            $(`.conversation-item[data-chat-id="${data.chatId}"]`).click();
        }
    });
}

// Funções para vídeo chamada
async function startVideoCall() {
    try {
        // Obter stream de mídia local
        localStream = await navigator.mediaDevices.getUserMedia({ video: true, audio: true });
        document.getElementById('local-video').srcObject = localStream;
        
        // Criar conexão peer-to-peer
        const configuration = { iceServers: [{ urls: 'stun:stun.l.google.com:19302' }] };
        peerConnection = new RTCPeerConnection(configuration);
        
        // Adicionar stream local à conexão
        localStream.getTracks().forEach(track => {
            peerConnection.addTrack(track, localStream);
        });
        
        // Criar canal de dados para mensagens de texto durante a chamada
        dataChannel = peerConnection.createDataChannel('chat');
        dataChannel.onmessage = handleDataChannelMessage;
        
        // Lidar com candidatos ICE
        peerConnection.onicecandidate = event => {
            if (event.candidate) {
                socket.emit('iceCandidate', {
                    chatId: currentChatId,
                    candidate: event.candidate
                });
            }
        };
        
        // Lidar com stream remoto
        peerConnection.ontrack = event => {
            document.getElementById('remote-video').srcObject = event.streams[0];
        };
        
        // Criar oferta
        const offer = await peerConnection.createOffer();
        await peerConnection.setLocalDescription(offer);
        
        // Enviar oferta para o outro usuário
        socket.emit('videoCallOffer', {
            chatId: currentChatId,
            offer: offer
        });
        
        // Mostrar UI de chamada
        $('#video-call-container').show();
        $('#chat-info-container').hide();
        
    } catch (error) {
        console.error('Erro ao iniciar chamada:', error);
        alert('Erro ao iniciar chamada de vídeo');
    }
}

async function handleVideoCallOffer(data) {
    if (confirm(`${data.callerName} está chamando você. Aceitar?`)) {
        try {
            // Obter stream de mídia local
            localStream = await navigator.mediaDevices.getUserMedia({ video: true, audio: true });
            document.getElementById('local-video').srcObject = localStream;
            
            // Criar conexão peer-to-peer
            const configuration = { iceServers: [{ urls: 'stun:stun.l.google.com:19302' }] };
            peerConnection = new RTCPeerConnection(configuration);
            
            // Adicionar stream local à conexão
            localStream.getTracks().forEach(track => {
                peerConnection.addTrack(track, localStream);
            });
            
            // Configurar canal de dados
            peerConnection.ondatachannel = event => {
                dataChannel = event.channel;
                dataChannel.onmessage = handleDataChannelMessage;
            };
            
            // Lidar com candidatos ICE
            peerConnection.onicecandidate = event => {
                if (event.candidate) {
                    socket.emit('iceCandidate', {
                        chatId: currentChatId,
                        candidate: event.candidate
                    });
                }
            };
            
            // Lidar com stream remoto
            peerConnection.ontrack = event => {
                document.getElementById('remote-video').srcObject = event.streams[0];
            };
            
            // Definir descrição remota
            await peerConnection.setRemoteDescription(data.offer);
            
            // Criar resposta
            const answer = await peerConnection.createAnswer();
            await peerConnection.setLocalDescription(answer);
            
            // Enviar resposta
            socket.emit('videoCallAnswer', {
                chatId: currentChatId,
                answer: answer,
                toUserId: data.callerId
            });
            
            // Mostrar UI de chamada
            $('#video-call-container').show();
            $('#chat-info-container').hide();
            currentChatId = data.chatId;
            
        } catch (error) {
            console.error('Erro ao aceitar chamada:', error);
            alert('Erro ao aceitar chamada de vídeo');
        }
    } else {
        // Recusar chamada
        socket.emit('videoCallRejected', {
            chatId: data.chatId,
            toUserId: data.callerId
        });
    }
}

async function handleVideoCallAnswer(data) {
    try {
        await peerConnection.setRemoteDescription(data.answer);
    } catch (error) {
        console.error('Erro ao processar resposta:', error);
    }
}

async function handleIceCandidate(data) {
    try {
        if (peerConnection) {
            await peerConnection.addIceCandidate(data.candidate);
        }
    } catch (error) {
        console.error('Erro ao adicionar candidato ICE:', error);
    }
}

function endVideoCall() {
    if (peerConnection) {
        peerConnection.close();
        peerConnection = null;
    }
    
    if (localStream) {
        localStream.getTracks().forEach(track => track.stop());
        localStream = null;
    }
    
    $('#video-call-container').hide();
    $('#chat-info-container').show();
    document.getElementById('local-video').srcObject = null;
    document.getElementById('remote-video').srcObject = null;
    
    // Notificar o outro usuário
    socket.emit('videoCallEnded', { chatId: currentChatId });
}

function handleDataChannelMessage(event) {
    // Lidar com mensagens recebidas durante a chamada de vídeo
    console.log('Mensagem recebida durante chamada:', event.data);
}

function updateOnlineStatus(userId, isOnline) {
    $(`.online-user[data-user-id="${userId}"] .online-status`)
        .toggleClass('online', isOnline)
        .toggleClass('offline', !isOnline);
}
</script>

<style>
/* Estilos adicionais para o chat */
.message {
    margin-bottom: 15px;
    padding: 10px;
    border-radius: 10px;
    max-width: 70%;
    position: relative;
}

.message.sent {
    background-color: #e3f2fd;
    margin-left: auto;
    border-top-right-radius: 0;
}

.message.received {
    background-color: #f1f1f1;
    margin-right: auto;
    border-top-left-radius: 0;
}

.message-header {
    display: flex;
    justify-content: space-between;
    margin-bottom: 5px;
    font-size: 0.8rem;
}

.message-sender {
    font-weight: bold;
}

.message-time {
    color: #666;
}

.message-content {
    word-wrap: break-word;
}

.message-image, .message-video {
    margin-top: 5px;
}

.online-status {
    width: 10px;
    height: 10px;
    border-radius: 50%;
    display: inline-block;
}

.online-status.online {
    background-color: #28a745;
}

.online-status.offline {
    background-color: #dc3545;
}

.unread-chat {
    background-color: #f8f9fa;
    font-weight: bold;
}

#chat-container {
    background-color: #f9f9f9;
}

#video-call-container {
    background-color: #333;
    color: white;
}

#local-video {
    background-color: black;
}

#remote-video {
    background-color: black;
}

.emoji-picker {
    --emoji-size: 1.5rem;
    --emoji-padding: 0.5rem;
    --category-font-size: 0.8rem;
    --background: white;
    --border-color: #ddd;
}
</style>

<?php include 'footer.php'; ?>