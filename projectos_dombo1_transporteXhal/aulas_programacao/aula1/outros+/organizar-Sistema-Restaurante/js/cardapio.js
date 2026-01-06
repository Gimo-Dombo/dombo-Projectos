$(document).ready(function() {
  // Coordenadas do restaurante (substitua com as reais)
  const restauranteCoords = {
    lat: -25.9667, // Exemplo: Maputo
    lng: 32.5833
  };
  
  const raioEntrega = 5; // 5km
  const taxaPorKmExcedente = 50; // 50 MZN por km adicional
  
  let carrinho = [];
  let userLocation = null;
  let distancia = null;
  
  // Carrega os itens do cardápio
  function carregarCardapio() {
    $.ajax({
      url: 'api/cardapio.php',
      method: 'GET',
      dataType: 'json',
      success: function(data) {
        exibirCardapio(data);
      },
      error: function() {
        alert('Erro ao carregar o cardápio');
      }
    });
  }
  
  // Exibe os itens do cardápio
  function exibirCardapio(itens) {
    const $lista = $('#lista-pedidos');
    $lista.empty();
    
    itens.forEach(item => {
      $lista.append(`
        <div class="item-cardapio" data-id="${item.id}">
          <img src="data:image/jpeg;base64,${item.imagem}" alt="${item.nome}">
          <h4>${item.nome}</h4>
          <p>${item.descricao.substring(0, 50)}...</p>
          <p class="preco">${item.preco.toFixed(2)} MZN</p>
          <button class="btn-adicionar" data-id="${item.id}">Adicionar</button>
        </div>
      `);
    });
    
    // Filtros e busca
    $('#filtro-categoria, #busca-prato').on('change keyup', function() {
      const categoria = $('#filtro-categoria').val();
      const busca = $('#busca-prato').val().toLowerCase();
      
      $('.item-cardapio').each(function() {
        const itemCategoria = $(this).find('h4').text().toLowerCase();
        const itemNome = $(this).find('h4').text().toLowerCase();
        const matchCategoria = categoria === 'todos' || itemCategoria.includes(categoria.toLowerCase());
        const matchBusca = itemNome.includes(busca);
        
        $(this).toggle(matchCategoria && matchBusca);
      });
    });
  }
  
  // Adiciona item ao carrinho
  $(document).on('click', '.btn-adicionar', function() {
    const itemId = $(this).data('id');
    const item = $(this).closest('.item-cardapio');
    const nome = item.find('h4').text();
    const preco = parseFloat(item.find('.preco').text());
    
    const itemExistente = carrinho.find(i => i.id === itemId);
    
    if (itemExistente) {
      itemExistente.quantidade++;
    } else {
      carrinho.push({
        id: itemId,
        nome: nome,
        preco: preco,
        quantidade: 1
      });
    }
    
    atualizarCarrinho();
  });
  
  // Atualiza o carrinho
  function atualizarCarrinho() {
    const $itensCarrinho = $('#itens-carrinho');
    $itensCarrinho.empty();
    
    let subtotal = 0;
    
    carrinho.forEach(item => {
      subtotal += item.preco * item.quantidade;
      
      $itensCarrinho.append(`
        <div class="item-carrinho">
          <span>${item.nome} x${item.quantidade}</span>
          <span>${(item.preco * item.quantidade).toFixed(2)} MZN</span>
          <button class="btn-remover" data-id="${item.id}">✕</button>
        </div>
      `);
    });
    
    $('#subtotal').text(subtotal.toFixed(2));
    calcularTotal();
  }
  
  // Remove item do carrinho
  $(document).on('click', '.btn-remover', function() {
    const itemId = $(this).data('id');
    carrinho = carrinho.filter(item => item.id !== itemId);
    atualizarCarrinho();
  });
  
  // Verificação de localização
  $('#btn-localizacao').click(function() {
    if (navigator.geolocation) {
      navigator.geolocation.getCurrentPosition(
        function(position) {
          userLocation = {
            lat: position.coords.latitude,
            lng: position.coords.longitude
          };
          
          distancia = calcularDistancia(
            userLocation.lat, userLocation.lng,
            restauranteCoords.lat, restauranteCoords.lng
          );
          
          verificarDisponibilidade(distancia);
          exibirMapa();
        },
        function(error) {
          alert('Erro ao obter localização: ' + error.message);
        }
      );
    } else {
      alert('Geolocalização não suportada pelo seu navegador.');
    }
  });
  
  // Calcula distância em km
  function calcularDistancia(lat1, lon1, lat2, lon2) {
    const R = 6371; // Raio da Terra em km
    const dLat = (lat2 - lat1) * Math.PI / 180;
    const dLon = (lon2 - lon1) * Math.PI / 180;
    const a = 
      Math.sin(dLat/2) * Math.sin(dLat/2) +
      Math.cos(lat1 * Math.PI / 180) * Math.cos(lat2 * Math.PI / 180) * 
      Math.sin(dLon/2) * Math.sin(dLon/2);
    const c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1-a));
    return R * c;
  }
  
  // Verifica disponibilidade de entrega
  function verificarDisponibilidade(distancia) {
    const $mensagem = $('#mensagem-distancia');
    const $formPedido = $('#form-finalizar-pedido');
    
    if (distancia <= raioEntrega) {
      $mensagem.html(`📍 Você está a ${distancia.toFixed(1)} km do restaurante. <span style="color:green">Entrega disponível!</span>`);
      $('#taxa-entrega').text('0.00');
      $formPedido.show();
    } else if (distancia <= raioEntrega * 2) {
      const taxaExtra = (distancia - raioEntrega) * taxaPorKmExcedente;
      $mensagem.html(`📍 Você está a ${distancia.toFixed(1)} km do restaurante. <span style="color:orange">Taxa extra de ${taxaExtra.toFixed(2)} MZN</span>`);
      $('#taxa-entrega').text(taxaExtra.toFixed(2));
      $formPedido.show();
    } else {
      $mensagem.html(`📍 Você está a ${distancia.toFixed(1)} km do restaurante. <span style="color:red">Fora da área de entrega</span>`);
      $('#taxa-entrega').text('0.00');
      $formPedido.hide();
    }
    
    calcularTotal();
  }
  
  // Calcula total do pedido
  function calcularTotal() {
    const subtotal = parseFloat($('#subtotal').text());
    const taxa = parseFloat($('#taxa-entrega').text());
    $('#total-pedido').text((subtotal + taxa).toFixed(2));
  }
  
  // Exibe mapa com localização
  function exibirMapa() {
    $('#mapa').show();
    
    // Você precisará integrar com a API do Google Maps ou similar
    // Exemplo simplificado:
    const mapa = new google.maps.Map(document.getElementById('mapa'), {
      center: restauranteCoords,
      zoom: 12
    });
    
    new google.maps.Marker({
      position: restauranteCoords,
      map: mapa,
      title: 'Restaurante'
    });
    
    if (userLocation) {
      new google.maps.Marker({
        position: userLocation,
        map: mapa,
        title: 'Sua Localização'
      });
      
      // Linha conectando os pontos
      new google.maps.Polyline({
        path: [restauranteCoords, userLocation],
        map: mapa,
        strokeColor: '#FF0000',
        strokeOpacity: 1.0,
        strokeWeight: 2
      });
    }
  }
  
  // Finalizar pedido
  $('#form-finalizar-pedido').submit(function(e) {
    e.preventDefault();
    
    if (carrinho.length === 0) {
      alert('Adicione itens ao carrinho antes de finalizar.');
      return;
    }
    
    if (!userLocation) {
      alert('Por favor, verifique sua localização primeiro.');
      return;
    }
    
    const formData = {
      itens: carrinho,
      localizacao: userLocation,
      distancia: distancia,
      cliente: {
        nome: $('input[name="nome"]').val(),
        telefone: $('input[name="telefone"]').val(),
        endereco: $('textarea[name="endereco"]').val(),
        observacoes: $('textarea[name="observacoes"]').val()
      }
    };
    
    $.ajax({
      url: 'api/finalizar_pedido.php',
      method: 'POST',
      data: JSON.stringify(formData),
      contentType: 'application/json',
      success: function(response) {
        alert('Pedido realizado com sucesso! Número do pedido: ' + response.numero);
        carrinho = [];
        atualizarCarrinho();
        $(this).trigger('reset');
      },
      error: function() {
        alert('Erro ao finalizar pedido');
      }
    });
  });
  
  // Carrega o cardápio ao iniciar
  carregarCardapio();
});