document.getElementById('produtoForm').addEventListener('submit', function(event) {

    event.preventDefault();

    const nome = document.getElementById('nome').value;
    const preco = document.getElementById('preco').value;
    const quantidade = document.getElementById('quantidade').value;
    const validade = document.getElementById('validade').value;

    const tabela = document.getElementById('tabelaProdutos').getElementsByTagName('tbody')[0];
    const novaColuna = table.insertRow();

    novaColuna.insertCell(0).innerText = nome;
    novaColuna.insertCell(1).innerText = preco;
    novaColuna.insertCell(2).innerText = quantidade;
    novaColuna.insertCell(3).innerText = validade;

    document.getElementById('produtoForm').reset();

});