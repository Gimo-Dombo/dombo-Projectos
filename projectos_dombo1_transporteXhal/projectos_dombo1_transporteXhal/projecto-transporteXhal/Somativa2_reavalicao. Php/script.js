function mostrarFormulario(acao) {
    const campoNome = document.getElementById("campoNome");
    const campoConteudo = document.getElementById("campoConteudo");
    const inputAcao = document.getElementById("acao");

    // Define a ação
    inputAcao.value = acao;

    // Mostrar ou ocultar campos conforme a ação
    campoNome.style.display = "block";
    if (acao === "criar" || acao === "editar") {
        campoConteudo.style.display = "block";
    } else {
        campoConteudo.style.display = "none";
    }
}