$(document).ready(function () {
  var produtos = [
    { nome: " Avon-Creme", preco: 150, imagem: "img1.jpg" },
    { nome: "Avon-perfume-creme", preco: 700, imagem: "img2.jpg" },
    { nome: "Avon-Creme", preco: 350, imagem: "img3.jpg" },
    { nome: "Inuka-perfume", preco: 900, imagem: "img4.jpg" },
    { nome: "Inuka-shampoo", preco: 450, imagem: "img5.jpg" },
  ];

  function atualizarGaleria() {
    var gallery = $("#productGallery");
    gallery.empty();
    produtos.forEach(function (produto) {
      var productCard = `<div class="product">
        <img src="${produto.imagem}" alt="${produto.nome}">
        <h3>${produto.nome}</h3>
        <p>${produto.preco} MZN</p>
        <button class="addToCart">Adicionar ao carrinho</button>
      </div>`;
      gallery.append(productCard);
    });
  }

  atualizarGaleria();

  var itemCount = 0;
  var totalValue = 0;
  var carrinho = []; // Lista para armazenar produtos adicionados

  $("#productGallery").on("click", ".addToCart", function () {
    var productName = $(this).siblings("h3").text();
    var productPrice = parseFloat($(this).siblings("p").text());
    var productImage = $(this).siblings("img").attr("src");

    itemCount++;
    totalValue += productPrice;

    carrinho.push({ nome: productName, preco: productPrice, imagem: productImage });

    $("#itemCount").text(itemCount);
    $("#totalValue").text(totalValue);

    $("#confirmationMessage")
      .text(`Produto ${productName} adicionado ao carrinho!`)
      .fadeIn()
      .delay(2000)
      .fadeOut();
  });

  $("#search").on("keyup", function () {
    var searchTerm = $(this).val().toLowerCase();
    $(".product").each(function () {
      var productName = $(this).find("h3").text().toLowerCase();
      if (productName.includes(searchTerm)) {
        $(this).show();
      } else {
        $(this).hide();
      }
    });
  });

  // Lógica do botão "Ver Produtos no Carrinho"
  $("#viewCart").on("click", function () {
    var imageGallery = $("#imageGallery");
    imageGallery.empty(); // Limpa as imagens antigas

    carrinho.forEach(function (produto) {
      var imageItem = `<div class="cart-product">
        <img src="${produto.imagem}" alt="${produto.nome}" style="width: 60px; height: 60px; margin: 5px;">
        <p>${produto.nome}</p>
      </div>`;
      imageGallery.append(imageItem);
    });

    $("#cartImages").toggle(); // Mostra ou esconde a secção do carrinho
  });
});

  