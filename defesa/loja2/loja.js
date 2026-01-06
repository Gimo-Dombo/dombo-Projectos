$(document).ready(function () {
    const products = [
        { nome: "Arroz", preco: 50, imagem: "imagem/alimento1.jpg", categoria: "alimentos" },
        { nome: "Banana", preco: 50, imagem: "imagem/fruta4.jpg", categoria: "alimentos" },
        { nome: "Cocktail de Frutas", preco: 50, imagem: "imagem/fruta7.jpg", categoria: "alimentos" },
        { nome: "Vestido", preco: 180, imagem: "imagem/roupa7.jpeg", categoria: "vestuario" },
        { nome: "Vestido", preco: 800, imagem: "imagem/roupa5.jpeg", categoria: "vestuario" },
        { nome: "Vestido", preco: 230, imagem: "imagem/roupa1.jpeg", categoria: "vestuario" },
        { nome: "Vestido", preco: 700, imagem: "imagem/roupa3.jpeg", categoria: "vestuario" },
        { nome: "Vestido", preco: 900, imagem: "imagem/roupa4.jpeg", categoria: "vestuario" },
        { nome: "Cimento", preco: 120, imagem: "imagem/construcao1.jpeg", categoria: "ferragem" },
        { nome: "Martelo", preco: 120, imagem: "imagem/construcao5.jpeg", categoria: "ferragem" },
        { nome: "Relógio", preco: 40, imagem: "imagem/construcao4.jpeg", categoria: "ferragem" },
        { nome: "Relógio", preco: 40, imagem: "imagem/outros3.jpeg", categoria: "outros" },
        { nome: "Celular", preco: 1240, imagem: "imagem/outros9.jpeg", categoria: "outros" },
        { nome: "Feijão", preco: 60, imagem: "imagem/arroz_feijao.jpeg", categoria: "alimentos" }
    ];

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
                    <span>${item.nome} - MZN ${item.preco.toFixed(2)} x ${item.qtd}</span>
                    <button class="increase" data-key="${key}">+</button>
                    <button class="decrease" data-key="${key}">-</button>
                </li>
            `);
        }
        $('#cart-count').text(cartCount);
        $('#cart-total').text(cartTotal.toFixed(2));
    }

    function renderProducts() {
        $('.product-gallery').html('');
        products.forEach((product, index) => {
            $(`#${product.categoria} .product-gallery`).append(`
                <div class="product" data-index="${index}">
                    <img src="${product.imagem}" alt="${product.nome}">
                    <h3>${product.nome}</h3>
                    <p> MZN ${product.preco.toFixed(2)}</p>
                    <button class="add-to-cart">Adicionar ao carrinho</button>
                </div>
            `);
        });
    }

    renderProducts();

    $(document).on('click', '.add-to-cart', function () {
        const index = $(this).parent().data('index');
        const product = products[index];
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
