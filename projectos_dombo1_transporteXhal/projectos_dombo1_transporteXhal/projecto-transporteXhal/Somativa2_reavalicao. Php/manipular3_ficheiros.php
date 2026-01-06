<?php
// Função para exibir o menu
function exibirMenu() {
    echo "
    <form method='post'>
        <h3>--- Menu Principal ---</h3>
        <button type='submit' name='opcao' value='1'>Criar um novo ficheiro</button><br>
        <button type='submit' name='opcao' value='2'>Visualizar o conteúdo de um ficheiro</button><br>
        <button type='submit' name='opcao' value='3'>Editar um ficheiro existente</button><br>
        <button type='submit' name='opcao' value='4'>Excluir um ficheiro</button><br>
        <button type='submit' name='opcao' value='5'>Sair</button>
    </form>
    ";
}

// Função para criar um novo ficheiro
function criarFicheiro() {
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['ficheiro_nome'])) {
        $nomeFicheiro = $_POST['ficheiro_nome'];
        $conteudo = $_POST['conteudo'];
        
        // Verifica se o ficheiro já existe
        if (file_exists($nomeFicheiro)) {
            echo "Erro: O ficheiro '$nomeFicheiro' já existe.<br>";
            return;
        }

        // Cria o ficheiro
        $ficheiro = fopen($nomeFicheiro, 'w');
        if ($ficheiro) {
            fwrite($ficheiro, $conteudo);
            fclose($ficheiro);
            echo "Ficheiro '$nomeFicheiro' criado com sucesso!<br>";
        } else {
            echo "Erro: Não foi possível criar o ficheiro '$nomeFicheiro'.<br>";
        }
    }
}

// Função para visualizar o conteúdo de um ficheiro
function visualizarFicheiro() {
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['ficheiro_nome'])) {
        $nomeFicheiro = $_POST['ficheiro_nome'];
        
        // Verifica se o ficheiro existe
        if (!file_exists($nomeFicheiro)) {
            echo "Erro: O ficheiro '$nomeFicheiro' não existe.<br>";
            return;
        }

        // Abre o ficheiro para leitura
        $ficheiro = fopen($nomeFicheiro, 'r');
        if ($ficheiro) {
            echo "<h4>Conteúdo do ficheiro '$nomeFicheiro':</h4><pre>";
            while (($linha = fgets($ficheiro)) !== false) {
                echo $linha;
            }
            fclose($ficheiro);
            echo "</pre>";
        } else {
            echo "Erro: Não foi possível abrir o ficheiro '$nomeFicheiro'.<br>";
        }
    }
}

// Função para editar o conteúdo de um ficheiro
function editarFicheiro() {
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['ficheiro_nome'])) {
        $nomeFicheiro = $_POST['ficheiro_nome'];
        $conteudo = $_POST['conteudo'];
        
        // Verifica se o ficheiro existe
        if (!file_exists($nomeFicheiro)) {
            echo "Erro: O ficheiro '$nomeFicheiro' não existe.<br>";
            return;
        }

        // Abre o ficheiro para edição
        $ficheiro = fopen($nomeFicheiro, 'a');
        if ($ficheiro) {
            fwrite($ficheiro, $conteudo);
            fclose($ficheiro);
            echo "Conteúdo adicionado ao ficheiro '$nomeFicheiro'.<br>";
        } else {
            echo "Erro: Não foi possível editar o ficheiro '$nomeFicheiro'.<br>";
        }
    }
}

// Função para excluir um ficheiro
function excluirFicheiro() {
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['ficheiro_nome'])) {
        $nomeFicheiro = $_POST['ficheiro_nome'];
        
        // Verifica se o ficheiro existe
        if (!file_exists($nomeFicheiro)) {
            echo "Erro: O ficheiro '$nomeFicheiro' não existe.<br>";
            return;
        }

        // Confirmação antes de excluir
        if (isset($_POST['confirmar_exclusao']) && $_POST['confirmar_exclusao'] == 'sim') {
            if (unlink($nomeFicheiro)) {
                echo "Ficheiro '$nomeFicheiro' excluído com sucesso.<br>";
            } else {
                echo "Erro: Não foi possível excluir o ficheiro '$nomeFicheiro'.<br>";
            }
        } else {
            echo "
            <form method='post'>
                <input type='hidden' name='ficheiro_nome' value='$nomeFicheiro'>
                <p>Tem certeza de que deseja excluir o ficheiro '$nomeFicheiro'? (s/n):</p>
                <button type='submit' name='confirmar_exclusao' value='sim'>Sim</button>
                <button type='submit' name='confirmar_exclusao' value='nao'>Não</button>
            </form>";
        }
    }
}

// Função principal para executar o programa
function executarPrograma() {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $opcao = $_POST['opcao'];

        switch ($opcao) {
            case 1:
                echo "<h3>Criar um novo ficheiro</h3>";
                echo "<form method='post'>
                        Nome do ficheiro: <input type='text' name='ficheiro_nome'><br>
                        Conteúdo inicial: <textarea name='conteudo'></textarea><br>
                        <button type='submit'>Criar Ficheiro</button>
                      </form>";
                criarFicheiro();
                break;

            case 2:
                echo "<h3>Visualizar conteúdo de um ficheiro</h3>";
                echo "<form method='post'>
                        Nome do ficheiro: <input type='text' name='ficheiro_nome'><br>
                        <button type='submit'>Visualizar Ficheiro</button>
                      </form>";
                visualizarFicheiro();
                break;

            case 3:
                echo "<h3>Editar um ficheiro existente</h3>";
                echo "<form method='post'>
                        Nome do ficheiro: <input type='text' name='ficheiro_nome'><br>
                        Conteúdo a adicionar: <textarea name='conteudo'></textarea><br>
                        <button type='submit'>Editar Ficheiro</button>
                      </form>";
                editarFicheiro();
                break;

            case 4:
                echo "<h3>Excluir um ficheiro</h3>";
                echo "<form method='post'>
                        Nome do ficheiro: <input type='text' name='ficheiro_nome'><br>
                        <button type='submit'>Excluir Ficheiro</button>
                      </form>";
                excluirFicheiro();
                break;

            case 5:
                echo "Saindo do programa...<br>";
                break;

            default:
                echo "Opção inválida. Tente novamente.<br>";
        }
    }
}

// Executa o programa
exibirMenu();
executarPrograma();
?>
