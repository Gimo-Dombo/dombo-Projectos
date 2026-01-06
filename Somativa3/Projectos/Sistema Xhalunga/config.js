
document.addEventListener('DOMContentLoaded', function() {

    // Funcao para exibir alertas

 function showAlert(message) {
    alert(message);
 }

 // Validacao de formulario de login

 const loginForm = document.querySelector('form[action="entrar.php"]');

 if(loginForm) {

    loginForm.addEventListener('submit', function(event){

        const nomeUtilizador = loginForm.querySelector('input[name="nomeUtilizador"]').value;

        const senha = loginForm.querySelector('input[name="senha"]').value;

        if(nomeUtilizador === '' || senha === ''){
            showAlert('Porfavor,preencha todos os campos .');
            event.preventDefault();
        }
    })
  
 }

 // Validacao de formulario 

 const produtosForm = document.querySelector('form[action="xhalungaInc.php"]');
    if(produtosForm){
        produtosForm.addEventListener('submit', function(event) {

            const nome = produtosForm.querySelector('input[name="nome"]').value;
            const quantidade = produtosForm.querySelector('input[name="quantidade"]').value;
            const preco = produtosForm.querySelector('input[name="preco"]').value;

            if(nome === '' || preco === '') {
                showAlert('Por favor, preencha todos os campos.');

                event.preventDefault();
            }
        });
    }

    // Validacao de formulario de faturas 

    const faturaForm = document.querySelector('form[action="faturas.php"]');
        if(faturaForm) {

            faturaForm.addEventListener('submit', function(event) {
                const produtosId = faturaForm.querySelector('input[name="produto_id"]').value;
                const quantidade = faturaForm.querySelector('input[name="quantidade"]').value;
                const nomeTrabalhador = faturaForm.querySelector('input[name="nomeTrabalhador"]').value;

                  if(produtosId === '' || quantidade === '' || nomeTrabalhador === '') {

                    showAlert('Por favor, preencha todos os campos. ');
                    event.preventDefault();

                  }
            })
        }


} )