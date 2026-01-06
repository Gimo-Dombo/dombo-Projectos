$(document).ready(function() {
    const products = [
        { nome: "Produto 1", preco: 50, imagem: "img1.jpg", descricao: "Descrição do Produto 1" },
        { nome: "Produto 2", preco: 75, imagem: "img2.jpg", descricao: "Descrição do Produto 2" },
        { nome: "Produto 3", preco: 100, imagem: "img3.jpg", descricao: "Descrição do Produto 3" },
        { nome: "Produto 4", preco: 150, imagem: "img4.jpg", descricao: "Descrição do Produto 4" },
        { nome: "Produto 5", preco: 200, imagem: "img5.jpg", descricao: "Descrição do Produto 5" }
    ];

    let cart = JSON.parse(localStorage.getItem('cart')) || [];

    function updateCart() {
        let cartCount = 0;
        let cartTotal = 0;
        $('#cart-items').empty();
        cart.forEach(item => {
            cartCount += item.quantity;
            cartTotal += item.quantity * item.price;
            $('#cart-items').append(`
                <div class="cart-item">
                    <img src="${item.image}" alt="${item.name}">
                    <div class="cart-item-details">
                        <span>${item.name}</span>
                        <div class="cart-item-quantity">
                            <button class="quantity-decrease" data-name="${item.name}">-</button>
                            <input type="number" value="${item.quantity}" min="1" data-name="${item.name}">
                            <button class="quantity-increase" data-name="${item.name}">+</button>
                        </div>
                        <span>R$ ${(item.quantity * item.price).toFixed(2)}</span>
                    </div>
                    <button class="cart-item-remove" data-name="${item.name}">Remover</button>
                </div>
            `);
        });
        $('#cart-count').text(cartCount);
        $('#cart-total').text(`R$ ${cartTotal.toFixed(2)}`);
        $('#cart-count-modal').text(cartCount);
        $('#cart-total-modal').text(cartTotal.toFixed(2));
        localStorage.setItem('cart', JSON.stringify(cart));
    }

    function displayProducts(products) {
        $('#product-gallery').empty();
        products.forEach(product => {
            const productCard = `
                <div class="product-card">
                    <img src="${product.imagem}" alt="${product.nome}" class="product-image">
                    <h2>${product.nome}</h2>
                    <p>R$ ${product.preco}</p>
                    <button class="add-to-cart" data-name="${product.nome}" data-price="${product.preco}" data-image="${product.imagem}">Adicionar ao carrinho</button>
                </div>
            `;
            $('#product-gallery').append(productCard);
        });
    }

    displayProducts(products);
    updateCart();

    // Estilos e animações com jQuery
    $('body').css({
        'font-family': 'Arial, sans-serif',
        'margin': '0',
        'padding': '0',
        'box-sizing': 'border-box'
    });

    $('header').css({
        'display': 'flex',
        'justify-content': 'space-between',
        'align-items': 'center',
        'padding': '20px',
        'background-color': '#f8f8f8'
    });

    $('#search').css({
        'padding': '10px',
        'font-size': '16px'
    });

    $('#cart').css({
        'font-size': '16px',
        'cursor': 'pointer'
    });

    $('#product-gallery').css({
        'display': 'flex',
        'flex-wrap': 'wrap',
        'gap': '20px',
        'padding': '20px'
    });

    $('.product-card').css({
        'border': '1px solid #ddd',
        'padding': '20px',
        'width': '200px',
        'text-align': 'center',
        'transition': 'all 0.3s ease'
    });

    $('.product-card img').css({
        'max-width': '100%',
        'height': 'auto'
    });

    $('.product-card').hover(function() {
        $(this).css({
            'border-color': '#333',
            'opacity': '0.9'
        });
    }, function() {
        $(this).css({
            'border-color': '#ddd',
            'opacity': '1'
        });
    });

    $('button').css({
        'padding': '10px 20px',
        'background-color': '#28a745',
        'color': 'white',
        'border': 'none',
        'cursor': 'pointer'
    });

    $('button').hover(function() {
        $(this).css('background-color', '#218838');
    }, function() {
        $(this).css('background-color', '#28a745');
    });

    $('#confirmation').css({
        'position': 'fixed',
        'bottom': '20px',
        'left': '50%',
        'transform': 'translateX(-50%)',
        'background-color': '#28a745',
        'color': 'white',
        'padding': '10px 20px',
        'display': 'none'
    });

    $('.modal').css({
        'display': 'none',
        'position': 'fixed',
        'z-index': '1',
        'left': '0',
        'top': '0',
        'width': '100%',
        'height': '100%',
        'overflow': 'auto',
        'background-color': 'rgb(0,0,0)',
        'background-color': 'rgba(0,0,0,0.4)'
    });

    $('.modal-content').css({
        'background-color': '#fefefe',
        'margin': '15% auto',
        'padding': '20px',
        'border': '1px solid #888',
        'width': '80%'
    });

    $('.close').css({
        'color': '#aaa',
        'float': 'right',
        'font-size': '28px',
        'font-weight': 'bold'
    });

    $('.close').hover(function() {
        $(this).css('color', 'black');
    }, function() {
        $(this).css('color', '#aaa');
    });

    $(document).on('click', '.add-to-cart', function() {
        const productName = $(this).data('name');
        const productPrice = $(this).data('price');
        const productImage = $(this).data('image');
        const existingItem = cart.find(item => item.name === productName);
        if (existingItem) {
            existingItem.quantity++;
        } else {
            cart.push({ name: productName, price: productPrice, quantity: 1, image: productImage });
        }
        updateCart();
        $('#confirmation').text(`Produto ${productName} adicionado ao carrinho!`).fadeIn().delay(2000).fadeOut();
    });

    $(document).on('click', '.quantity-increase', function() {
        const productName = $(this).data('name');
        const item = cart.find(item => item.name === productName);
        item.quantity++;
        updateCart();
    });

    $(document).on('click', '.quantity-decrease', function() {
        const productName = $(this).data('name');
        const item = cart.find(item => item.name === productName);
        if (item.quantity > 1) {
            item.quantity--;
        }
        updateCart();
    });

    $(document).on('change', '.cart-item-quantity input', function() {
        const productName = $(this).data('name');
        const newQuantity = parseInt($(this).val());
        const item = cart.find(item => item.name === productName);
        item.quantity = newQuantity;
        updateCart();
    });

    $(document).on('click', '.cart-item-remove', function() {
        const productName = $(this).data('name');
        cart = cart.filter(item => item.name !== productName);
        updateCart();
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
        $('.modal').fadeOut();
    });

    $(window).on('click', function(event) {
        if ($(event.target).is('.modal')) {
            $('.modal').fadeOut();
        }
    });

    $('#cart').on('click', function() {
        $('#cart-modal').fadeIn();
    });

    $('.close').on('click', function() {
        $('#cart-modal').fadeOut();
    });



