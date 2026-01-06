$(document).ready(function () {
  // Array de produtos
  const products = [
    { nome: "Produto 1", preco: 50.0, imagem: "img1.jpg", categoria: "mais vendidos" },
    { nome: "Produto 2", preco: 30.0, imagem: "imagens/fruta4.jpg", categoria: "alimentos" },
    { nome: "Produto 2", preco: 30.0, imagem: "imagens/fruta5.jpg", categoria: "alimentos" },
    { nome: "Produto 2", preco: 30.0, imagem: "imagens/fruta6.jpg", categoria: "alimentos" },
    { nome: "Produto 2", preco: 30.0, imagem: "imagens/fruta7.jpg", categoria: "alimentos" },
    { nome: "Produto 2", preco: 30.0, imagem: "imagens/alimento1.jpg", categoria: "alimentos" },
    { nome: "Produto 2", preco: 30.0, imagem: "imagens/alimento2.jpg", categoria: "alimentos" },
    { nome: "Produto 3", preco: 20.0, imagem: "img3.jpg", categoria: "roupas" },
    { nome: "Produto 4", preco: 60.0, imagem: "img4.jpg", categoria: "electronicos" },
    { nome: "Produto 5", preco: 100.0, imagem: "imagens/ferragem2.jpg", categoria: "ferragens" },
    { nome: "Produto 5", preco: 100.0, imagem: "imagens/ferragem1.jpg", categoria: "ferragens" },
    { nome: "Produto 5", preco: 100.0, imagem: "imagens/ferragem3.jpg", categoria: "ferragens" },
    { nome: "Produto 5", preco: 100.0, imagem: "imagens/ferragem4.jpg", categoria: "ferragens" },
    { nome: "Produto 6", preco: 40.0, imagem: "img6.jpg", categoria: "adicionados recentemente" },
  ];

  // Variáveis para o carrinho
  let cart = [];

  // Função para exibir produtos
  function displayProducts(filteredProducts) {
    const gallery = $("#product-gallery");
    gallery.empty();

    filteredProducts.forEach((product) => {
      const productCard = `
        <div class="product-card">
          <img src="${product.imagem}" alt="${product.nome}">
          <h3>${product.nome}</h3>
          <p>MZN ${product.preco.toFixed(2)}</p>
          <button class="add-to-cart" data-nome="${product.nome}" data-preco="${product.preco}">
            Adicionar ao carrinho
          </button>
        </div>`;
      gallery.append(productCard);
    });
  }

  // Inicializar a galeria
  displayProducts(products);

  // Evento de adicionar ao carrinho
  $("#product-gallery").on("click", ".add-to-cart", function () {
    const nome = $(this).data("nome");
    const preco = parseFloat($(this).data("preco"));

    cart.push({ nome, preco });

    updateCartInfo();

    const message = `Produto "${nome}" adicionado ao carrinho!`;
    $("#confirmation-message").text(message).fadeIn();

    setTimeout(() => {
      $("#confirmation-message").fadeOut();
    }, 3000);
  });

  // Função para atualizar informações do carrinho
  function updateCartInfo() {
    const cartCount = cart.length;
    const cartTotal = cart.reduce((total, product) => total + product.preco, 0);

    $("#cart-count").text(cartCount);
    $("#cart-total").text(cartTotal.toFixed(2));

    displayCartItems();
  }

  // Função para exibir itens do carrinho
  function displayCartItems() {
    const cartItems = $("#cart-items");
    cartItems.empty();

    cart.forEach((product, index) => {
      const cartItem = `
        <div class="cart-item">
          <p>${product.nome} - MZN ${product.preco.toFixed(2)}</p>
          <button class="remove-from-cart" data-index="${index}">Remover</button>
        </div>`;
      cartItems.append(cartItem); 
    });
  }

  // Evento de remover do carrinho
  $("#cart-items").on("click", ".remove-from-cart", function () {
    const index = $(this).data("index");
    cart.splice(index, 1);

    updateCartInfo();

    const message = `Produto removido do carrinho!`;
    $("#confirmation-message").text(message).fadeIn();

    setTimeout(() => {
      $("#confirmation-message").fadeOut();
    }, 3000);
  });

  // Evento de busca
  $("#search").on("input", function () {
    const query = $(this).val().toLowerCase();
    const filteredProducts = products.filter((product) =>
      product.nome.toLowerCase().includes(query)
    );
    displayProducts(filteredProducts);
  });

  // Evento de filtro por categoria
  $(".category-filter").on("click", function () {
    const category = $(this).data("category");
    const filteredProducts = products.filter((product) =>
      product.categoria === category
    );
    displayProducts(filteredProducts);
  });
});
