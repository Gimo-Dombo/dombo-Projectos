$(document).ready(function() {
    // Função para buscar as taxas de câmbio do web service
    function fetchExchangeRates() {
        $.ajax({
            url: 'https://api.exchangerate.host/latest?base=USD',
            method: 'GET',
            success: function(data) {
                populateTable(data.rates);
            },
            error: function(error) {
                console.error('Erro ao buscar dados:', error);
            }
        });
    }

    // Função para preencher a tabela com os dados das taxas de câmbio
    function populateTable(rates) {
        const currencyTableBody = $('#currencyTable tbody');
        currencyTableBody.empty(); // Limpa a tabela antes de adicionar novos dados
        for (const [code, value] of Object.entries(rates)) {
            const row = `<tr>
                <td>${code}</td>
                <td>${getCurrencyName(code)}</td>
                <td>${value.toFixed(4)}</td>
            </tr>`;
            currencyTableBody.append(row);
        }
    }

    // Função para obter o nome da moeda com base no código
    function getCurrencyName(code) {
        const currencyNames = {
            USD: 'Dólar Americano',
            EUR: 'Euro',
            MZN: 'Metical',
            // Adicione mais moedas conforme necessário
        };
        return currencyNames[code] || 'Desconhecido';
    }

    // Evento para filtrar as moedas com base na entrada do usuário
    $('#search').on('input', function() {
        const searchTerm = $(this).val().toUpperCase();
        $('#currencyTable tbody tr').filter(function() {
            $(this).toggle($(this).text().toUpperCase().indexOf(searchTerm) > -1);
        });
    });

    // Evento para atualizar as cotações manualmente
    $('#refresh').on('click', function() {
        fetchExchangeRates();
    });

    // Busca inicial das taxas de câmbio ao carregar a página
    fetchExchangeRates();
});
