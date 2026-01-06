// Função para mostrar preview de imagem/vídeo antes de enviar
document.addEventListener('DOMContentLoaded', function() {
    const midiaInput = document.getElementById('midia');
    if(midiaInput) {
        midiaInput.addEventListener('change', function(e) {
            const file = e.target.files[0];
            if(!file) return;
            
            const previewContainer = document.getElementById('midia-preview');
            if(!previewContainer) return;
            
            previewContainer.innerHTML = '';
            
            if(file.type.startsWith('image/')) {
                const img = document.createElement('img');
                img.src = URL.createObjectURL(file);
                img.className = 'img-fluid rounded mt-2';
                img.style.maxHeight = '200px';
                previewContainer.appendChild(img);
            } else if(file.type.startsWith('video/')) {
                const video = document.createElement('video');
                video.src = URL.createObjectURL(file);
                video.controls = true;
                video.className = 'img-fluid rounded mt-2';
                video.style.maxHeight = '200px';
                previewContainer.appendChild(video);
            }
        });
    }
});