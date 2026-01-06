$(document).ready(function () {

    // Função para buscar as cotações e popular a tabela
    function fetchCurrencyData() {
        $.ajax({
            url: 'https://api.exchangerate-api.com/v6/latest', // Nova API
            method: 'GET',
            success: function (data) {
                populateTable(data.rates); // Passar as taxas para popular a tabela
            },
            error: function () {
                alert('Erro ao carregar os dados das cotações');
            }
        });
    }

    // Função para popular a tabela com os dados
    function populateTable(rates) {
        const $tableBody = $('#currencyTable tbody');
        $tableBody.empty(); // Limpar a tabela antes de adicionar os novos dados

        // Verificar se há resultados
        if (Object.keys(rates).length === 0) {
            $('#noResults').show();
            return;
        } else {
            $('#noResults').hide();
        }

        // Adicionar as linhas na tabela
        $.each(rates, function (code, value) {
            // Criar o nome da moeda (por exemplo, "Dólar", "Euro")
            let currencyName = getCurrencyName(code);

            // Só adicionar à tabela se o nome da moeda não for "Desconhecido"
            if (currencyName !== 'Desconhecido') {
                // Criar a linha da tabela
                const row = `<tr class="currency-row" data-code="${code}">
                                <td>${code}</td>
                                <td>${currencyName}</td>
                                <td>${value.toFixed(4)}</td>
                            </tr>`;
                $tableBody.append(row);
            }
        });
    }

    // Função para retornar o nome da moeda com base no código
    function getCurrencyName(code) {
        const names = {
            USD: 'Dólar Americano',
            EUR: 'Euro',
            MZN: 'Metical Moçambicano',
            GBP: 'Libra Esterlina',
            JPY: 'Yene Japonês',
            AUD: 'Dólar Australiano',
            CAD: 'Dólar Canadense',
            CHF: 'Franco Suíço',
            CNY: 'Yuan Chinês',
            BRL: 'Real Brasileiro',
            INR: 'Rúpia Indiana',
            MXN: 'Peso Mexicano',
            ZAR: 'Rand Sul-Africano',
            NOK: 'Coroa Norueguesa',
            SEK: 'Coroa Sueca',
            NZD: 'Dólar Neozelandês',
            TRY: 'Lira Turca',
            RUB: 'Rublos Russos',
            HKD: 'Dólar de Hong Kong',
            SGD: 'Dólar de Cingapura',
            KRW: 'Won Sul-Coreano',
            SAR: 'Riyal Saudita',
            AED: 'Dirham dos Emirados Árabes Unidos'
        };
        // Garantir que o código esteja em maiúsculas
        const upperCaseCode = code.toUpperCase();
        return names[upperCaseCode] || 'Desconhecido';
    }

    // Função de filtragem da tabela com base na pesquisa
    $('#search').on('input', function () {
        const searchTerm = $(this).val().toLowerCase();

        // Filtrar as linhas com base no código ou nome da moeda
        $('#currencyTable tbody tr').filter(function () {
            const code = $(this).find('td').eq(0).text().toLowerCase();
            const name = $(this).find('td').eq(1).text().toLowerCase();
            $(this).toggle(code.indexOf(searchTerm) > -1 || name.indexOf(searchTerm) > -1);
        });

        // Verificar se há resultados após o filtro
        const visibleRows = $('#currencyTable tbody tr:visible').length;
        if (visibleRows === 0) {
            $('#noResults').show();
        } else {
            $('#noResults').hide();
        }
    });

    // Atualizar as cotações manualmente
    $('#refresh').on('click', function () {
        fetchCurrencyData();
    });

    // Inicializar a aplicação
    fetchCurrencyData();
});
