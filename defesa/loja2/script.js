$(document).ready(function () {
    let cart = {};

    function updateCart() {
        let cartCount = 0;
        let cartTotal = 0;
        $('#cart-items').html('');
        for (let key in cart) {
            let item = cart[key];
            cartCount += item.qtd;
            cartTotal += item.qtd * item.preco;
            $('#cart-items').append(`
                <li class="cart-item">
                    <img src="${item.imagem}" alt="${item.nome}">
                    <span>${item.nome} - R$ ${item.preco.toFixed(2)} x ${item.qtd}</span>
                    <button class="increase" data-key="${key}">+</button>
                    <button class="decrease" data-key="${key}">-</button>
                </li>
            `);
        }
        $('#cart-count').text(cartCount);
        $('#cart-total').text(cartTotal.toFixed(2));
    }

    function renderProducts(products) {
        $('.product-gallery').html('');
        products.forEach((product) => {
            $(`#${product.categoria} .product-gallery`).append(`
                <div class="product" data-name="${product.nome}">
                    <img src="${product.imagem}" alt="${product.nome}">
                    <h3>${product.nome}</h3>
                    <p>R$ ${product.preco.toFixed(2)}</p>
                    <button class="add-to-cart">Adicionar ao carrinho</button>
                </div>
            `);
        });
    }

    $.getJSON("listar_produtos.php", function (data) {
        renderProducts(data);
    });

    $(document).on('click', '.add-to-cart', function () {
        const productName = $(this).parent().data('name');
        const product = products.find(p => p.nome === productName);
        cart[product.nome] = cart[product.nome] || { ...product, qtd: 0 };
        cart[product.nome].qtd++;
        updateCart();
    });

    $(document).on('click', '.increase', function () {
        cart[$(this).data('key')].qtd++;
        updateCart();
    });

    $(document).on('click', '.decrease', function () {
        let key = $(this).data('key');
        if (--cart[key].qtd <= 0) delete cart[key];
        updateCart();
    });

    $('#search').on('input', function () {
        const query = $(this).val().toLowerCase();
        $('.product').each(function () {
            $(this).toggle($(this).find('h3').text().toLowerCase().includes(query));
        });
    });
});
