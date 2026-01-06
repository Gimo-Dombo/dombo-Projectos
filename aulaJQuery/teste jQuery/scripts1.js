$(document).ready(function() {
    const products = [
        { nome: "Produto 1", preco: 50, imagem: "imagens/beer.ico", descricao: "Descrição do Produto 1" },
        { nome: "Produto 2", preco: 75, imagem: "imagens/hp-ipod.ico", descricao: "Descrição do Produto 2" },
        { nome: "Produto 3", preco: 100, imagem: "imagens/hp-laptop.ico", descricao: "Descrição do Produto 3" },
        { nome: "Produto 4", preco: 150, imagem: "imagens/hp-macpro.ico", descricao: "Descrição do Produto 4" },
        { nome: "Produto 5", preco: 200, imagem: "imagens/hp-mobile.ico", descricao: "Descrição do Produto 5" }
    ];

    let cartCount = 0;
    let cartTotal = 0;

    function displayProducts(products) {
        $('#product-gallery').empty();
        products.forEach(product => {
            const productCard = `
                <div class="product-card">
                    <img src="${product.imagem}" alt="${product.nome}" class="product-image">
                    <h2>${product.nome}</h2>
                    <p>R$ ${product.preco}</p>
                    <button class="add-to-cart" data-name="${product.nome}" data-price="${product.preco}">Adicionar ao carrinho</button>
                </div>
            `;
            $('#product-gallery').append(productCard);
        });
    }

    displayProducts(products);

    $(document).on('mouseover', '.product-card', function() {
        $(this).css('border-color', '#333').css('opacity', '0.9');
    });

    $(document).on('mouseout', '.product-card', function() {
        $(this).css('border-color', '#ddd').css('opacity', '1');
    });

    $(document).on('click', '.add-to-cart', function() {
        const productName = $(this).data('name');
        const productPrice = $(this).data('price');
        cartCount++;
        cartTotal += productPrice;
        $('#cart-count').text(cartCount);
        $('#cart-total').text(`R$ ${cartTotal.toFixed(2)}`);
        $('#confirmation').text(`Produto ${productName} adicionado ao carrinho!`).fadeIn().delay(2000).fadeOut();
    });

    $('#search').on('keyup', function() {
        const searchTerm = $(this).val().toLowerCase();
        const filteredProducts = products.filter(product => product.nome.toLowerCase().includes(searchTerm));
        displayProducts(filteredProducts);
    });

    $(document).on('click', '.product-image', function() {
        const productName = $(this).siblings('h2').text();
        const product = products.find(p => p.nome === productName);
        $('#modal-details').html(`
            <h2>${product.nome}</h2>
            <p>${product.descricao}</p>
            <p>R$ ${product.preco}</p>
            <img src="${product.imagem}" alt="${product.nome}">
        `);
        $('#modal').fadeIn();
    });

    $('.close').on('click', function() {
        $('#modal').fadeOut();
    });

    $(window).on('click', function(event) {
        if ($(event.target).is('#modal')) {
            $('#modal').fadeOut();
        }
    });
});


