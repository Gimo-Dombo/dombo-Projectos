$(document).ready(function() {
    function fetchRates() {
        $.ajax({
            url: 'https://api.exchangerate.host/latest?base=USD',
            method: 'GET',
            dataType: 'json',
            success: function(data) {
                const rates = data.rates;
                const currencyNames = {
                    USD: 'Dólar',
                    EUR: 'Euro',
                    MZN: 'Metical',
                    // Adicione outros nomes de moedas conforme necessário
                };
                
                let rows = '';
                for (const currency in rates) {
                    rows += `
                        <tr>
                            <td>${currency}</td>
                            <td>${currencyNames[currency] || currency}</td>
                            <td>${rates[currency].toFixed(2)}</td>
                        </tr>
                    `;
                }
                $('#currencyTable').html(rows);
                filterTable();
            }
        });
    }

    function filterTable() {
        const query = $('#search').val().toLowerCase();
        let hasResults = false;
        
        $('#currencyTable tr').each(function() {
            const code = $(this).find('td').eq(0).text().toLowerCase();
            const name = $(this).find('td').eq(1).text().toLowerCase();
            if (code.includes(query) || name.includes(query)) {
                $(this).show();
                hasResults = true;
            } else {
                $(this).hide();
            }
        });

        if (hasResults) {
            $('#noResults').hide();
        } else {
            $('#noResults').show();
        }
    }

    $('#search').on('input', filterTable);
    $('#refresh').on('click', fetchRates);

    fetchRates(); // Inicializa a tabela com os dados
});
