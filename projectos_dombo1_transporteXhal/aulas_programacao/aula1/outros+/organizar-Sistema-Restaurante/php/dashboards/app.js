// App Namespace
const App = (function() {
  // Estado da aplicação
  const state = {
    pedidos: [],
    cardapio: [],
    bebidas: [],
    mesaSelecionada: null,
    theme: localStorage.getItem('theme') || 'light'
  };

  // Inicialização
  function init() {
    setTheme(state.theme);
    carregarDados();
    setupEventListeners();
    setupCanvasEffect();
    verificarPedidosPendentes();
  }

  // Carregar dados iniciais
  function carregarDados() {
    fetchCardapio();
    fetchBebidas();
  }

  // Buscar cardápio
  function fetchCardapio() {
    fetch('php/get_cardapio.php')
      .then(response => response.json())
      .then(data => {
        state.cardapio = data;
        popularSelectCardapio();
      })
      .catch(error => console.error('Erro ao carregar cardápio:', error));
  }

  // Buscar bebidas
  function fetchBebidas() {
    fetch('php/get_bebidas.php')
      .then(response => response.json())
      .then(data => {
        state.bebidas = data;
        popularSelectBebidas();
      })
      .catch(error => console.error('Erro ao carregar bebidas:', error));
  }

  // Popular select de cardápio
  function popularSelectCardapio() {
    const select = document.getElementById('selectUpdateCardapio');
    select.innerHTML = '<option value="" disabled selected>Selecione um prato</option>';
    
    state.cardapio.forEach(item => {
      const option = document.createElement('option');
      option.value = item.id;
      option.textContent = `${item.nome} - ${item.preco} MZN`;
      option.dataset.preco = item.preco;
      select.appendChild(option);
    });
  }

  // Popular select de bebidas
  function popularSelectBebidas() {
    const select = document.getElementById('selectUpdateBar');
    select.innerHTML = '<option value="" disabled selected>Selecione uma bebida</option>';
    
    state.bebidas.forEach(item => {
      const option = document.createElement('option');
      option.value = item.id;
      option.textContent = `${item.nome} - ${item.preco} MZN`;
      option.dataset.preco = item.preco;
      select.appendChild(option);
    });
  }

  // Preencher campos da mesa
  function preencherCampos() {
    const selectMesa = document.getElementById('mesa');
    const mesaNome = document.getElementById('nome');
    const mesaNumero = document.getElementById('numero');
    
    if (selectMesa.value) {
      const selectedOption = selectMesa.options[selectMesa.selectedIndex];
      mesaNome.value = selectedOption.dataset.nome;
      mesaNumero.value = selectedOption.dataset.numero;
      state.mesaSelecionada = {
        id: selectMesa.value,
        nome: selectedOption.dataset.nome,
        numero: selectedOption.dataset.numero
      };
    } else {
      mesaNome.value = '';
      mesaNumero.value = '';
      state.mesaSelecionada = null;
    }
  }

  // Adicionar pedido
  function adicionarPedido() {
    if (!state.mesaSelecionada) {
      mostrarMensagem('Selecione uma mesa primeiro', 'error');
      return;
    }

    const selectPrato = document.getElementById('selectUpdateCardapio');
    const selectBebida = document.getElementById('selectUpdateBar');
    
    if (!selectPrato.value && !selectBebida.value) {
      mostrarMensagem('Selecione pelo menos um item', 'error');
      return;
    }

    const novoPedido = {
      mesaId: state.mesaSelecionada.id,
      mesaNome: state.mesaSelecionada.nome,
      mesaNumero: state.mesaSelecionada.numero,
      prato: null,
      bebida: null,
      preco: 0
    };

    if (selectPrato.value) {
      const pratoSelecionado = selectPrato.options[selectPrato.selectedIndex];
      novoPedido.prato = {
        id: selectPrato.value,
        nome: pratoSelecionado.text.split(' - ')[0],
        preco: parseFloat(pratoSelecionado.dataset.preco)
      };
      novoPedido.preco += novoPedido.prato.preco;
    }

    if (selectBebida.value) {
      const bebidaSelecionada = selectBebida.options[selectBebida.selectedIndex];
      novoPedido.bebida = {
        id: selectBebida.value,
        nome: bebidaSelecionada.text.split(' - ')[0],
        preco: parseFloat(bebidaSelecionada.dataset.preco)
      };
      novoPedido.preco += novoPedido.bebida.preco;
    }

    state.pedidos.push(novoPedido);
    atualizarTabelaPedidos();
    atualizarResumoPedido();
    mostrarMensagem('Item adicionado ao pedido', 'success');
  }

  // Remover pedido
  function removerPedido(index) {
    state.pedidos.splice(index, 1);
    atualizarTabelaPedidos();
    atualizarResumoPedido();
    mostrarMensagem('Item removido do pedido', 'success');
  }

  // Limpar pedido
  function limparPedido() {
    if (state.pedidos.length === 0) return;
    
    mostrarModalConfirmacao(
      'Limpar Pedido',
      'Tem certeza que deseja limpar todos os itens do pedido?',
      () => {
        state.pedidos = [];
        atualizarTabelaPedidos();
        atualizarResumoPedido();
        mostrarMensagem('Pedido limpo com sucesso', 'success');
      }
    );
  }

  // Atualizar tabela de pedidos
  function atualizarTabelaPedidos() {
    const tbody = document.querySelector('#tabelaPedidos tbody');
    tbody.innerHTML = '';

    state.pedidos.forEach((pedido, index) => {
      const tr = document.createElement('tr');
      tr.className = 'fade-in';
      
      tr.innerHTML = `
        <td>${pedido.mesaNome}</td>
        <td>${pedido.mesaNumero}</td>
        <td>${pedido.prato ? pedido.prato.nome : '-'}</td>
        <td>${pedido.bebida ? pedido.bebida.nome : '-'}</td>
        <td>${pedido.preco.toFixed(2)} MZN</td>
        <td>
          <button class="btn btn-danger btn-sm" onclick="App.removerPedido(${index})">
            <i class="lucide lucide-trash-2"></i>
          </button>
        </td>
      `;
      
      tbody.appendChild(tr);
    });
  }

  // Atualizar resumo do pedido
  function atualizarResumoPedido() {
    const totalItens = state.pedidos.length;
    const precoTotal = state.pedidos.reduce((total, pedido) => total + pedido.preco, 0);
    
    document.getElementById('totalItens').textContent = totalItens;
    document.getElementById('precoTotal').textContent = precoTotal.toFixed(2) + ' MZN';
    document.getElementById('dados_pedido').value = JSON.stringify(state.pedidos);
  }

  // Enviar pedido
  function enviarPedido(event) {
    event.preventDefault();
    
    if (state.pedidos.length === 0) {
      mostrarMensagem('Adicione itens ao pedido antes de enviar', 'error');
      return;
    }

    mostrarLoader();
    
    fetch('php/salvar_pedido.php', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
      },
      body: JSON.stringify({
        pedidos: state.pedidos,
        usuario_id: window.usuario_id // Certifique-se de definir window.usuario_id no seu HTML
      })
    })
    .then(response => response.json())
    .then(data => {
      if (data.success) {
        mostrarMensagem('Pedido enviado com sucesso!', 'success');
        state.pedidos = [];
        atualizarTabelaPedidos();
        atualizarResumoPedido();
        document.getElementById('formPedido').reset();
        state.mesaSelecionada = null;
      } else {
        mostrarMensagem(data.message || 'Erro ao enviar pedido', 'error');
      }
    })
    .catch(error => {
      console.error('Error:', error);
      mostrarMensagem('Erro ao enviar pedido', 'error');
    })
    .finally(() => {
      esconderLoader();
    });
  }

  // Mostrar mensagem
  function mostrarMensagem(texto, tipo) {
    const elemento = document.getElementById('mensagem_pedido');
    elemento.textContent = texto;
    elemento.className = tipo + '-message';
    elemento.style.display = 'block';
    
    setTimeout(() => {
      elemento.style.display = 'none';
    }, 5000);
  }

  // Mostrar modal de confirmação
  function mostrarModalConfirmacao(titulo, mensagem, callback) {
    const modal = document.createElement('div');
    modal.className = 'modal';
    modal.innerHTML = `
      <div class="modal-content">
        <button class="modal-close">&times;</button>
        <h3>${titulo}</h3>
        <p>${mensagem}</p>
        <div class="modal-buttons">
          <button class="btn btn-danger" id="modalConfirm">Confirmar</button>
          <button class="btn btn-secondary" id="modalCancel">Cancelar</button>
        </div>
      </div>
    `;
    
    document.body.appendChild(modal);
    modal.style.display = 'flex';
    
    document.getElementById('modalConfirm').addEventListener('click', () => {
      callback();
      modal.remove();
    });
    
    document.getElementById('modalCancel').addEventListener('click', () => {
      modal.remove();
    });
    
    document.querySelector('.modal-close').addEventListener('click', () => {
      modal.remove();
    });
  }

  // Mostrar loader
  function mostrarLoader() {
    const loader = document.createElement('div');
    loader.id = 'fullscreen-loader';
    loader.style.position = 'fixed';
    loader.style.top = '0';
    loader.style.left = '0';
    loader.style.width = '100%';
    loader.style.height = '100%';
    loader.style.backgroundColor = 'rgba(0,0,0,0.5)';
    loader.style.display = 'flex';
    loader.style.justifyContent = 'center';
    loader.style.alignItems = 'center';
    loader.style.zIndex = '2000';
    loader.innerHTML = '<div class="loader"></div>';
    
    document.body.appendChild(loader);
  }

  // Esconder loader
  function esconderLoader() {
    const loader = document.getElementById('fullscreen-loader');
    if (loader) loader.remove();
  }

  // Verificar pedidos pendentes
  function verificarPedidosPendentes() {
    fetch(`php/verificar_pedidos.php?usuario_id=${window.usuario_id}`) // Certifique-se de definir window.usuario_id no seu HTML
      .then(response => response.json())
      .then(data => {
        if (data.pedidosPendentes > 0) {
          mostrarMensagem(`Você tem ${data.pedidosPendentes} pedido(s) pendente(s)`, 'warning');
        }
      })
      .catch(error => console.error('Erro ao verificar pedidos:', error));
  }

  // Alternar tema
  function toggleTheme() {
    const newTheme = state.theme === 'light' ? 'dark' : 'light';
    setTheme(newTheme);
    localStorage.setItem('theme', newTheme);
    state.theme = newTheme;
  }

  // Definir tema
  function setTheme(theme) {
    document.documentElement.setAttribute('data-theme', theme);
    document.getElementById('themeToggle').checked = theme === 'dark';
  }

  // Configurar efeito canvas
  function setupCanvasEffect() {
    const canvas = document.getElementById('bgEffect');
    const ctx = canvas.getContext('2d');
    
    function resizeCanvas() {
      canvas.width = window.innerWidth;
      canvas.height = window.innerHeight;
    }
    
    window.addEventListener('resize', resizeCanvas);
    resizeCanvas();
    
    const particles = [];
    const particleCount = Math.floor(window.innerWidth / 10);
    
    for (let i = 0; i < particleCount; i++) {
      particles.push({
        x: Math.random() * canvas.width,
        y: Math.random() * canvas.height,
        size: Math.random() * 3 + 1,
        speedX: Math.random() * 1 - 0.5,
        speedY: Math.random() * 1 - 0.5
      });
    }
    
    function animate() {
      ctx.clearRect(0, 0, canvas.width, canvas.height);
      ctx.fillStyle = state.theme === 'dark' ? 'rgba(255,255,255,0.1)' : 'rgba(0,0,0,0.1)';
      
      for (let i = 0; i < particles.length; i++) {
        const p = particles[i];
        
        ctx.beginPath();
        ctx.arc(p.x, p.y, p.size, 0, Math.PI * 2);
        ctx.fill();
        
        p.x += p.speedX;
        p.y += p.speedY;
        
        if (p.x < 0 || p.x > canvas.width) p.speedX *= -1;
        if (p.y < 0 || p.y > canvas.height) p.speedY *= -1;
      }
      
      requestAnimationFrame(animate);
    }
    
    animate();
  }

  // Configurar event listeners
  function setupEventListeners() {
    const btnAdicionar = document.getElementById('adicionarPedido');
    if (btnAdicionar) btnAdicionar.addEventListener('click', adicionarPedido);

    const btnRemover = document.getElementById('removerPedido');
    if (btnRemover) btnRemover.addEventListener('click', () => {
      if (state.pedidos.length > 0) {
        removerPedido(state.pedidos.length - 1);
      } else {
        mostrarMensagem('Nenhum item para remover', 'error');
      }
    });

    const btnLimpar = document.getElementById('limparPedido');
    if (btnLimpar) btnLimpar.addEventListener('click', limparPedido);

    const formEnviar = document.getElementById('formEnviarPedido');
    if (formEnviar) formEnviar.addEventListener('submit', enviarPedido);

    const themeToggle = document.getElementById('themeToggle');
    if (themeToggle) themeToggle.addEventListener('change', toggleTheme);

    // Menu toggle para mobile
    const menuToggle = document.createElement('button');
    menuToggle.className = 'menu-toggle';
    menuToggle.innerHTML = '<i class="lucide lucide-menu"></i>';
    menuToggle.addEventListener('click', () => {
      const sidebar = document.querySelector('.sidebar');
      if (sidebar) sidebar.classList.toggle('active');
    });
    document.body.appendChild(menuToggle);
  }

  // API pública
  return {
    init,
    removerPedido,
    toggleTheme
  };
})();

// Inicializar app quando o DOM estiver pronto
document.addEventListener('DOMContentLoaded', App.init);