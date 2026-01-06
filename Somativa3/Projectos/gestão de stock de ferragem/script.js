// script.js
document.addEventListener('DOMContentLoaded', function () {
    const productForm = document.getElementById('product-form');
    const productList = document.getElementById('product-list');
const productTable = document.getElementById('product-table').getElementsByTagName('tbody')[0];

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
        `;
        productList.appendChild(newRow);

        // Limpar campos do formulário
        productForm.reset();
    });
});


