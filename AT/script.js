$(document).ready(function() {
    const apiUrl = 'https://api.exchangerate.host/latest?base=USD'; // URL da nova API sem necessidade de chave

    function fetchCurrencyData() {
        $.ajax({
            url: apiUrl,
            method: 'GET',
            success: function(data) {
                console.log('Dados recebidos:', data); // Verifica os dados recebidos
                populateTable(data.rates); // 'rates' é a chave onde estão as cotações
            },
            error: function() {
                alert('Erro ao buscar dados. Tente novamente mais tarde.');
            }
        });
    }

    function populateTable(rates) {
        const $tableBody = $('#currencyTable tbody');
        $tableBody.empty(); // Limpa a tabela antes de adicionar novos dados

        $.each(rates, function(currencyCode, currencyValue) {
            const currencyName = getCurrencyName(currencyCode); // Função para obter o nome da moeda
            $tableBody.append(`
                <tr>
                    <td>${currencyCode}</td>
                    <td>${currencyName}</td>
                    <td>${currencyValue.toFixed(2)}</td>
                </tr>
            `);
        });

        $('#noResults').hide(); // Esconde a mensagem de "nenhum resultado"
    }

    function getCurrencyName(code) {
        const currencyNames = {
            'USD': 'Dólar',
            'EUR': 'Euro',
            'MZN': 'Metical',
            // Adicione mais moedas conforme necessário
        };
        return currencyNames[code] || 'Desconhecida'; // Se a moeda não tiver nome, retorna "Desconhecida"
    }

    $('#search').on('input', function() {
        const searchTerm = $(this).val().toLowerCase();
        const $rows = $('#currencyTable tbody tr');

        let hasResults = false;
        $rows.each(function() {
            const currencyCode = $(this).find('td').eq(0).text().toLowerCase();
            const currencyName = $(this).find('td').eq(1).text().toLowerCase();

            // Verifica se o código ou o nome da moeda contém o termo de pesquisa
            if (currencyCode.includes(searchTerm) || currencyName.includes(searchTerm)) {
                $(this).show();
                hasResults = true;
            } else {
                $(this).hide();
            }
        });

        $('#noResults').toggle(!hasResults); // Mostra ou esconde a mensagem de "nenhum resultado"
    });

    $('#refresh').on('click', function() {
        fetchCurrencyData(); // Atualiza as cotações ao clicar no botão
    });

    fetchCurrencyData(); // Chama a função para buscar os dados ao carregar a página
});
