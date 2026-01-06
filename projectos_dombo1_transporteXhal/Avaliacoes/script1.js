$(document).ready(function () {
    const apiUrl = "https://api.coingecko.com/api/v3/exchange_rates";
  
    // Função para carregar as cotações
    function loadRates() {
      $.ajax({
        url: apiUrl,
        method: "GET",
        dataType: "json",
        success: function (data) {
          const rates = data.rates;
          const tableBody = $("#currencyTable");
          tableBody.empty();
  
          // Adiciona as linhas à tabela
          for (const [code, value] of Object.entries(rates)) {
            tableBody.append(`
              <tr>
                <td>${code}</td>
                <td>${getCurrencyName(code)}</td>
                <td>${value.value.toFixed(2)}</td>
                <td>${value.unit}</td>
              </tr>
            `);
          }
        },
        error: function () {
          alert("Erro ao carregar as cotações. Tente novamente mais tarde.");
        },
      });
    }
  
    // Mapeamento básico para os nomes das moedas
    function getCurrencyName(code) {
      const currencyNames = {
        USD: "Dólar Americano", 
        EUR: "Euro",
        MZN: "Metical Moçambicano",
        GBP: "Libra Esterlina",
        JPY: "Iene Japonês",
      };
      return currencyNames[code] || "Moeda Desconhecida";
    }
  
    // Filtragem dinâmica
    $("#search").on("input", function () {
      const searchTerm = $(this).val().toLowerCase();
      let found = false;
  
      $("#currencyTable tr").each(function () {
        const code = $(this).find("td:first").text().toLowerCase();
        const name = $(this).find("td:nth-child(2)").text().toLowerCase();
  
        if (code.includes(searchTerm) || name.includes(searchTerm)) {
          $(this).show().addClass("highlight");
          found = true;
        } else {
          $(this).hide().removeClass("highlight");
        }
      });
  
      $(".no-results").toggle(!found);
    });
  
    // Botão para atualizar as cotações
    $("#refresh").on("click", function () {
      loadRates();
    });
  
    // Carrega as cotações ao iniciar a página
    loadRates();
  });
