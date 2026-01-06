$(document).ready(function() {
    // Esconder todas as seções inicialmente
    $("section").hide();

    // Mostrar a seção correspondente ao link clicado na barra lateral
    $(".sidebar ul li a").click(function(e) {
        e.preventDefault();
        var target = $(this).attr("href");
        
        // Ocultar todas as seções
        $("section").hide();
        
        // Exibir a seção clicada
        $(target).show();
    });

    // Mostrar a seção inicial
    if (window.location.hash) {
        $(window.location.hash).show();
    } else {
        $("#usuarios").show();  // Exibir a seção de Gestão de Usuários por padrão
    }
});

// Acelerar o carro
function acelerarCarro() {
    $('#carro').css('animation-duration', '5s'); // Acelera o carro
}

// Desacelerar o carro
function desacelerarCarro() {
    $('#carro').css('animation-duration', '15s'); // Desacelera o carro
}

$(document).ready(function() {
    $('#acelerar').click(acelerarCarro);
    $('#desacelerar').click(desacelerarCarro);
});

var ctx = document.getElementById('graficoEstatisticas').getContext('2d');
    var grafico = new Chart(ctx, {
        type: 'line', // Tipo do gráfico
        data: {
            labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
            datasets: [{
                label: 'Viagens Realizadas',
                data: [12, 19, 3, 5, 2, 3], // Dados do gráfico
                fill: false,
                borderColor: 'rgba(75, 192, 192, 1)',
                tension: 0.1
            }]
        },
        options: {
            responsive: true
        }
    });
    
// Função para mostrar notificações
function showNotification(message) {
    const notification = document.createElement('div');
    notification.classList.add('notification', 'show');
    notification.innerHTML = `<i class="fas fa-bell"></i> ${message}`;
    document.getElementById('notifications').appendChild(notification);

    // Esconder a notificação após 5 segundos
    setTimeout(() => {
        notification.classList.remove('show');
    }, 5000);
}

// Teste de notificação
showNotification("Novo passageiro a bordo.");

function filterData() {
    const input = document.getElementById('searchInput');
    const filter = input.value.toUpperCase();
    const list = document.getElementById('dataList');
    const items = list.getElementsByTagName('li');

    for (let i = 0; i < items.length; i++) {
        const item = items[i];
        if (item.textContent.toUpperCase().includes(filter)) {
            item.style.display = "";
        } else {
            item.style.display = "none";
        }
    }
}

var ctx = document.getElementById('graficoEstatisticas').getContext('2d');
var grafico = new Chart(ctx, {
    type: 'line',
    data: {
        labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
        datasets: [{
            label: 'Viagens Realizadas',
            data: [12, 19, 3, 5, 2, 3],
            fill: false,
            borderColor: 'rgba(75, 192, 192, 1)',
            tension: 0.1
        }]
    },
    options: {
        responsive: true,
        plugins: {
            tooltip: {
                callbacks: {
                    // Customização do tooltip
                    label: function(tooltipItem) {
                        return 'Viagens: ' + tooltipItem.raw;
                    }
                }
            }
        }
    }
});