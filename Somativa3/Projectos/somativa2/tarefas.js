document.addEventListener('DOMContentLoaded', function() {

    const listaTarefa = document.getElementById('listaTarefa');

    listaTarefa.addEventListener('click', function(e) {

        if(e.target.classList.contains('editar-botao')) {
            const tarefaId = e.target.getAttribute('onclick').match(/\d+/)[0];
            editarTarefa(tarefaId);
            
        } else if(e.target.classList.contains('delete-botao')) {
            const tarefaId = e.target.getAttribute('onclick').match(/\d+/)[0];
            deteteTarefa(tarefaId);
        }
    });
});

function editarTatefa(tarefaId) {

    const tarefaItem = document.getElementById(`tarefa-${tarefa_id}`);
    const titulo = tarefaItem.querySelector('.tarefa-titulo').innerText;
    const descricao = tarefaItem.querySelector('.tarefa-descricao').innerText;

    const novoTitulo = prompt('Editar Titulo: ', titulo);
    const novaDescricao = prompt('Editar Descricao: ', descricao);

    if(novoTitulo && novaDescricao) {
        fetch(`editarTarefas.php? id = ${tarefa_id}`, {
            method: 'POST',
            headers:{
                'Content-Type' : 'application/json'
            },
            body: JSON.stringify({
                titulo: novoTitulo, descricao: novaDescricao
            })
        })
        .then(response => response.json())
        .then(data => {
            if(data.success) {
                tarefaItem.querySelector('.tarefa-titulo').innerText = novoTitulo;
                tarefaItem.querySelector('.tarefa-descricao').innerText = novaDescricao;
            } else {
                alert ('Erro ao editar tarefa: ' + data.error);
            }
        })
    }
}

function deteteTarefa(tarefaId) {

    if(confirm('Tem certeza que deseja excluir esta tarefa? ')) {
        fetch(`deleteTarefas.php? id = ${tarefa_id}`, {
            method: 'GET'
        })
        .then(response => response.json())
        .then(data => {
            if(data.success) {
            const tarefaItem = document.getElementById(`tarefa-${tarefa_id}`);
                tarefaItem.remove();
        } else {
            alert ("Erro ao excluir tarefa: " + data.error);
        }
    });
}
}