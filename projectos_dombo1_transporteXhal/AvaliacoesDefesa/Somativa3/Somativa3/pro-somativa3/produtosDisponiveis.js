
function exibirProdutosSelecionados() {
    const produtosSelecionados = [];

    document.querySelectorAll('.produtoSelecionado : Checked').forEach(checkbox => {
        produtosSelecionados.push(checkbox.dataset.id);
    });
    fetch('selecionar_produtos.php', {
        method: 'POST',
        headers: {
            'Content-Type':'application/json'
        },
        body: JSON.stringify({ids: produtosSelecionados})
    })
    .then(response => response.json())
    .then(data => {
        const produtosSelecionadosDiv = document.getElementById('produtosSelecionados');
        produtosSelecionadosDiv.innerHTML = '<h2> Produtos Selecionados </h2>';
        data.forEach(produtos => {
            produtosSelecionadosDiv.innerHTML += `<p> ${produtos.nome} - ${produtos.preco} </p>`;
        })
    })
}

function exibirProdutosProcurados() {
    fetch('produtos_procurados.php') 
    .then(response => response.json())
    .then(data => {
        const produtosProcuradosDiv = document.getElementById('produtosProcurados');

        produtosProcuradosDiv.innerHTML = '<h2> Produtos Mais Procurados </h2>';
        data.forEach(produto => {
            produtosProcuradosDiv.innerHTML += `<p> ${produto.nome} - ${produt.preco} </p>`;

        });
    });
}