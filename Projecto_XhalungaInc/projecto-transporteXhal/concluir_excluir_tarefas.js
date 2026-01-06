// Concluir Tarefa
$(document).on('click', '.concluir-tarefa', function () {
    let id = $(this).data('id');
    if (confirm('Deseja marcar esta tarefa como concluída?')) {
        $.ajax({
            url: 'concluir_tarefa.php',
            method: 'POST',
            data: { id },
            success: function (response) {
                alert(response.mensagem);
                carregarTarefas();
            }
        });
    }
});

// Excluir Tarefa
$(document).on('click', '.excluir-tarefa', function () {
    let id = $(this).data('id');
    if (confirm('Deseja realmente excluir esta tarefa?')) {
        $.ajax({
            url: 'excluir_tarefa.php',
            method: 'POST',
            data: { id },
            success: function (response) {
                alert(response.mensagem);
                carregarTarefas();
            }
        });
    }
});

