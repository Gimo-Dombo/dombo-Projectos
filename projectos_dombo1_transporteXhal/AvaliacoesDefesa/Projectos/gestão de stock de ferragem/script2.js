// script.js
document.addEventListener('DOMContentLoaded', function () {
    const productForm = document.getElementById('product-form');
    const productTable = document.getElementById('product-table').getElementsByTagName('tbody')[0];
    const selectedProducts = new Map(); // Map para armazenar produtos selecionados

    productForm.addEventListener('submit', function (e) {
        e.preventDefault();

        const productName = document.getElementById('product-name').value;
        const productQuantity = parseInt(document.getElementById('product-quantity').value);
        const productPrice = parseFloat(document.getElementById('product-price').value);

        // Aqui você pode enviar os dados para o servidor (usando AJAX ou fetch) e inserir no banco de dados

        // Exemplo de exibição na tabela (apenas para ilustração)
        const newRow = document.createElement('tr');
        newRow.innerHTML = `
            <td>${productName}</td>
            <td>${productQuantity}</td>
            <td>R$ ${productPrice.toFixed(2)}</td>
            <td><button onclick="selecionarProduto('${productName}', ${productQuantity}, ${productPrice})">Selecionar</button></td>
        `;
        productTable.appendChild(newRow);

        // Limpar campos do formulário
        productForm.reset();
    });

    // Função para selecionar um produto
    function selecionarProduto(nome, quantidade, preco) {
        if (selectedProducts.has(nome)) {
            // Produto já selecionado, atualiza a quantidade
            const existingQuantity = selectedProducts.get(nome);
            selectedProducts.set(nome, existingQuantity + quantidade);
        } else {
            // Produto ainda não selecionado, adiciona à lista
            selectedProducts.set(nome, quantidade);
        }

        // Atualiza a exibição dos produtos selecionados
        exibirProdutosSelecionados();
    }

    // Função para exibir os produtos selecionados
    function exibirProdutosSelecionados() {
        const selectedList = document.getElementById('selected-products');
        selectedList.inneirHTML = ''; // Limpa a lista antes de atualizar

        selectedProducts.forEach((quantidade, nome) => {
            const listItem = document.createElement('li');
            listItem.textContent = `${nome}: ${quantidade} unidade(s)`;
            selectedList.appendChild(listItem);
        });
    }
});


