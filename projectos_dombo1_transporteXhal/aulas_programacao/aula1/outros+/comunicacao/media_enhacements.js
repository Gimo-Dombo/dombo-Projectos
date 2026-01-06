// Extensões para o script principal

// Detecção de recursos avançados
function checkAdvancedFeatures() {
    return {
        screenShare: 'getDisplayMedia' in navigator.mediaDevices,
        effects: typeof document.createElement('canvas').getContext('2d').filter !== 'undefined',
        hd: navigator.mediaDevices.getSupportedConstraints().width && 
            navigator.mediaDevices.getSupportedConstraints().height,
        audioProcessing: typeof AudioContext !== 'undefined'
    };
}

// Aplicar filtros à câmera
function applyCameraFilter(filter) {
    const video = document.getElementById('media-video');
    const canvas = document.getElementById('media-canvas');
    const context = canvas.getContext('2d');
    
    canvas.width = video.videoWidth;
    canvas.height = video.videoHeight;
    
    function processFrame() {
        context.filter = filter;
        context.drawImage(video, 0, 0, canvas.width, canvas.height);
        requestAnimationFrame(processFrame);
    }
    
    video.style.display = 'none';
    canvas.style.display = 'block';
    processFrame();
    
    return {
        stop: function() {
            video.style.display = 'block';
            canvas.style.display = 'none';
            context.filter = 'none';
        }
    };
}

// Compartilhamento de tela
async function startScreenShare() {
    try {
        const stream = await navigator.mediaDevices.getDisplayMedia({
            video: true,
            audio: $('#audio-source').val() === 'mic'
        });
        
        const video = document.getElementById('media-video');
        video.srcObject = stream;
        
        return stream;
    } catch (err) {
        console.error('Erro ao compartilhar tela:', err);
        throw err;
    }
}

// Efeitos sonoros
class AudioEffects {
    constructor() {
        this.audioContext = new (window.AudioContext || window.webkitAudioContext)();
        this.source = null;
        this.effects = {
            echo: null,
            reverb: null
        };
    }
    
    connectStream(stream) {
        this.source = this.audioContext.createMediaStreamSource(stream);
        this.source.connect(this.audioContext.destination);
    }
    
    applyEcho() {
        if (!this.source) return;
        
        const echo = this.audioContext.createDelay();
        echo.delayTime.value = 0.3;
        const feedback = this.audioContext.createGain();
        feedback.gain.value = 0.5;
        
        this.source.disconnect(this.audioContext.destination);
        this.source.connect(echo);
        echo.connect(feedback);
        feedback.connect(echo);
        echo.connect(this.audioContext.destination);
        
        this.effects.echo = { echo, feedback };
    }
    
    removeEffects() {
        if (this.effects.echo) {
            this.source.disconnect(this.effects.echo.echo);
            this.effects.echo.echo.disconnect(this.effects.echo.feedback);
            this.effects.echo.feedback.disconnect(this.effects.echo.echo);
            this.effects.echo.echo.disconnect(this.audioContext.destination);
            this.effects.echo = null;
        }
        
        this.source.connect(this.audioContext.destination);
    }
}

// Adicionar estes recursos à interface
function setupAdvancedControls() {
    const features = checkAdvancedFeatures();
    
    if (features.effects) {
        $('#media-controls').append(`
            <div class="dropdown">
                <button class="btn btn-outline-secondary dropdown-toggle" type="button" 
                    id="filter-dropdown" data-bs-toggle="dropdown">
                    <i class="fas fa-sliders-h"></i> Filtros
                </button>
                <ul class="dropdown-menu">
                    <li><a class="dropdown-item filter-option" href="#" data-filter="none">Normal</a></li>
                    <li><a class="dropdown-item filter-option" href="#" data-filter="grayscale(100%)">Preto e Branco</a></li>
                    <li><a class="dropdown-item filter-option" href="#" data-filter="sepia(100%)">Sépia</a></li>
                    <li><a class="dropdown-item filter-option" href="#" data-filter="brightness(150%)">Brilho</a></li>
                    <li><a class="dropdown-item filter-option" href="#" data-filter="contrast(200%)">Contraste</a></li>
                </ul>
            </div>
        `);
    }
    
    if (features.screenShare) {
        $('#media-controls').append(`
            <button type="button" class="btn btn-outline-info" id="screen-share">
                <i class="fas fa-desktop"></i> Compartilhar Tela
            </button>
        `);
    }
}