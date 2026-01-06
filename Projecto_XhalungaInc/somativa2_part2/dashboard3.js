document.addEventListener('DOMContentLoaded', () => {
    const tarefaList = document.getElementById('lista-tarefa');

    tarefaList.addEventListener('click', (e) => {
        if (e.target.classList.contains('editar-tarefa')) {
            const tarefaId = e.target.closest('li').dataset.id;
            editarTarefa(tarefaId);
        } else if (e.target.classList.contains('delete-tarefa')) {
            const tarefaId = e.target.closest('li').dataset.id;
            deleteTarefa(tarefaId);
        }
    });

    function editarTarefa(tarefaId) {
        // Redirecionar para a página de edição de tarefas
        window.location.href = `editar_tarefa.php? id=${tarefaId}`;
    }

    function deleteTarefa(tarefaId) {
        if (confirm('Tem certeza de que deseja excluir esta tarefa?')) {
            fetch(`delete_tarefa.php? id=${tarefaId}`, {
                method: 'GET'
            })
            .then(response => response.text())
            .then(data => {
                if (data === 'success') {
                    document.querySelector(`li[data-id="${tarefaId}"]`).remove();
                } else {
                    alert('Erro ao excluir a tarefa.');
                }
            });
        }
    }
});
