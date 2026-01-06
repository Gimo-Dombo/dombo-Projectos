// script.js
$(document).ready(function () {
    const apiUrl = "https://api.exchangerate.host/latest?base=USD";

    // Função para buscar e exibir os dados
    function fetchCurrencies() {
        $.ajax({
            url: apiUrl,
            method: "GET",
            success: function (data) {
                const rates = data.rates;
                const tableBody = $("#currency-table tbody");
                tableBody.empty();

                // Inserindo os dados na tabela
                for (const [code, rate] of Object.entries(rates)) {
                    const row = `<tr>
                        <td>${code}</td>
                        <td>${getCurrencyName(code)}</td>
                        <td>${rate.toFixed(4)}</td>
                    </tr>`;
                    tableBody.append(row);
                }
                $("#no-results").hide();
            },
            error: function () {
                alert("Erro ao buscar dados do web service.");
            }
        });
    }

    // Mapeamento para nomes das moedas
    function getCurrencyName(code) {
        const currencyNames = {
            USD: "Dólar Americano",
            EUR: "Euro",
            GBP: "Libra Esterlina",
            MZN: "Metical",
            // Adicione mais moedas conforme necessário
        };
        return currencyNames[code] || "Nome Desconhecido";
    }

    // Filtro dinâmico
    $("#search").on("input", function () {
        const searchTerm = $(this).val().toLowerCase();
        let hasResults = false;

        $("#currency-table tbody tr").each(function () {
            const code = $(this).find("td:first").text().toLowerCase();
            const name = $(this).find("td:nth-child(2)").text().toLowerCase();

            if (code.includes(searchTerm) || name.includes(searchTerm)) {
                $(this).show();
                hasResults = true;
            } else {
                $(this).hide();
            }
        });

        $("#no-results").toggle(!hasResults);
    });

    // Botão para atualizar cotações
    $("#refresh").on("click", function () {
        fetchCurrencies();
    });

    // Inicializando os dados ao carregar a página
    fetchCurrencies();
});