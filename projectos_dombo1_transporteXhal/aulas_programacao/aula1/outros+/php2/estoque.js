document.addEventListener('DOMContentLoaded', () => {
    const form = document.querySelector('form');
    const mensagem = document.getElementById('mensagem');
  
    // Manipula o envio do formulário
    form.addEventListener('submit', async (e) => {
      e.preventDefault();
  
      const formData = new FormData(form);
      const dados = Object.fromEntries(formData.entries());
  
      // Validação básica
      if (!dados.nome || !dados.quantidade || !dados.preco) {
        mostrarMensagem('Preencha todos os campos obrigatórios.', 'error');
        return;
      }
  
      try {
        const response = await fetch('inserir_produto.php', {
          method: 'POST',
          body: formData
        });
  
        const resultado = await response.text();
  
        if (response.ok && resultado.includes('sucesso')) {
          mostrarMensagem('Produto adicionado com sucesso!', 'success');
          form.reset();
          carregarProdutos(); // Atualiza a lista automaticamente
        } else {
          mostrarMensagem('Erro ao adicionar produto: ' + resultado, 'error');
        }
      } catch (error) {
        mostrarMensagem('Erro de conexão com o servidor.', 'error');
      }
    });
  
    // Função para exibir mensagens com animação
    function mostrarMensagem(texto, tipo) {
      mensagem.textContent = texto;
      mensagem.className = tipo;
      mensagem.style.opacity = 1;
  
      setTimeout(() => {
        mensagem.style.opacity = 0;
      }, 3000);
    }
  
    // Função para carregar os produtos do servidor (exibe em tabela)
    async function carregarProdutos() {
      try {
        const response = await fetch('listar_produtos.php');
        const html = await response.text();
  
        const areaExibicao = document.getElementById('lista-produtos');
        if (areaExibicao) {
          areaExibicao.innerHTML = html;
        }
      } catch (error) {
        console.error('Erro ao carregar produtos:', error);
      }
    }
  
    // Inicializa
    carregarProdutos();
  });
  