$(document).ready(function() {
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

    function populateTable(rates) {
        const currencyTableBody = $('#currencyTable tbody');
        currencyTableBody.empty();
        for (const [code, value] of Object.entries(rates)) {
            const row = `<tr>
                <td>${code}</td>
                <td>${getCurrencyName(code)}</td>
                <td>${value.toFixed(4)}</td>
            </tr>`;
            currencyTableBody.append(row);
        }
    }

    function getCurrencyName(code) {
        const currencyNames = {
            USD: 'Dólar Americano',
            EUR: 'Euro',
            MZN: 'Metical',
            // Adicione mais moedas conforme necessário
        };
        return currencyNames[code] || 'Desconhecido';
    }

    $('#search').on('input', function() {
        const searchTerm = $(this).val().toUpperCase();
        $('#currencyTable tbody tr').filter(function() {
            $(this).toggle($(this).text().toUpperCase().indexOf(searchTerm) > -1);
        });
    });

    $('#refresh').on('click', function() {
        fetchExchangeRates();
    });

    fetchExchangeRates();
});
