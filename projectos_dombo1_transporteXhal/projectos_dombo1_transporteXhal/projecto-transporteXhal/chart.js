const ctx = document.getElementById('system-stats-chart').getContext('2d');

const statsData = {
    labels: ['Passageiros', 'Distância', 'Tempo de Viagem'],
    datasets: [{
        label: 'Estatísticas do Sistema',
        data: [120, 340, 50], // Dados dinâmicos
        backgroundColor: ['#FF6384', '#36A2EB', '#FFCE56']
    }]
};

new Chart(ctx, {
    type: 'bar',
    data: statsData
});

