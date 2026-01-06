<?php
// Função para criar um novo ficheiro
function criarFicheiro($nomeFicheiro, $conteudo) {
    // Abre o arquivo para escrita (cria o arquivo se não existir)
    $arquivo = fopen($nomeFicheiro, 'w');
    if ($arquivo) {
        fwrite($arquivo, $conteudo); // Escreve o conteúdo no arquivo
        fclose($arquivo); // Fecha o arquivo
        echo "Ficheiro '$nomeFicheiro' criado com sucesso!\n";
    } else {
        echo "Erro ao criar o ficheiro '$nomeFicheiro'. Verifique as permissões.\n";
    }
}

// Função para visualizar o conteúdo de um ficheiro
function visualizarFicheiro($nomeFicheiro) {
    // Verifica se o arquivo existe
    if (file_exists($nomeFicheiro)) {
        $arquivo = fopen($nomeFicheiro, 'r');
        // Lê o conteúdo do arquivo e exibe linha por linha
        while ($linha = fgets($arquivo)) {
            echo $linha;
        }
        fclose($arquivo); // Fecha o arquivo
    } else {
        echo "O ficheiro '$nomeFicheiro' não existe.\n";
    }
}

// Função para editar um ficheiro existente
function editarFicheiro($nomeFicheiro, $novoConteudo) {
    // Verifica se o arquivo existe
    if (file_exists($nomeFicheiro)) {
        $arquivo = fopen($nomeFicheiro, 'w'); // Abre o arquivo para escrever (substituindo o conteúdo)
        if ($arquivo) {
            fwrite($arquivo, $novoConteudo); // Escreve o novo conteúdo
            fclose($arquivo); // Fecha o arquivo
            echo "Ficheiro '$nomeFicheiro' editado com sucesso!\n";
        } else {
            echo "Erro ao editar o ficheiro '$nomeFicheiro'. Verifique as permissões.\n";
        }
    } else {
        echo "O ficheiro '$nomeFicheiro' não existe.\n";
    }
}

// Função para excluir um ficheiro
function excluirFicheiro($nomeFicheiro) {
    // Verifica se o arquivo existe
    if (file_exists($nomeFicheiro)) {
        // Solicita confirmação antes de excluir
        echo "Tem certeza que deseja excluir o ficheiro '$nomeFicheiro'? (s/n): ";
        $confirmacao = trim(fgets(STDIN)); // Lê a confirmação do usuário
        if (strtolower($confirmacao) === 's') {
            if (unlink($nomeFicheiro)) {
                echo "Ficheiro '$nomeFicheiro' excluído com sucesso!\n";
            } else {
                echo "Erro ao excluir o ficheiro '$nomeFicheiro'.\n";
            }
        } else {
            echo "A exclusão do ficheiro '$nomeFicheiro' foi cancelada.\n";
        }
    } else {
        echo "O ficheiro '$nomeFicheiro' não existe.\n";
    }
}

// Função para exibir o menu principal
function exibirMenu() {
    echo "\n--- Menu ---\n";
    echo "1. Criar um novo ficheiro\n";
    echo "2. Visualizar o conteúdo de um ficheiro\n";
    echo "3. Editar um ficheiro existente\n";
    echo "4. Excluir um ficheiro\n";
    echo "5. Sair\n";
    echo "Escolha uma opção: ";
}

// Função principal do programa
function executarPrograma() {
    while (true) {
        // Exibe o menu
        exibirMenu();

        // Lê a opção escolhida pelo usuário
        $opcao = trim(fgets(STDIN));

        // Executa a ação correspondente à opção escolhida
        switch ($opcao) {
            case 1:
                // Criar um novo ficheiro
                echo "Digite o nome do ficheiro: ";
                $nomeFicheiro = trim(fgets(STDIN));
                echo "Digite o conteúdo inicial do ficheiro: ";
                $conteudo = trim(fgets(STDIN));
                criarFicheiro($nomeFicheiro, $conteudo);
                break;

            case 2:
                // Visualizar o conteúdo de um ficheiro
                echo "Digite o nome do ficheiro para visualizar: ";
                $nomeFicheiro = trim(fgets(STDIN));
                visualizarFicheiro($nomeFicheiro);
                break;

            case 3:
                // Editar um ficheiro existente
                echo "Digite o nome do ficheiro para editar: ";
                $nomeFicheiro = trim(fgets(STDIN));
                echo "Digite o novo conteúdo para o ficheiro: ";
                $novoConteudo = trim(fgets(STDIN));
                editarFicheiro($nomeFicheiro, $novoConteudo);
                break;

            case 4:
                // Excluir um ficheiro
                echo "Digite o nome do ficheiro para excluir: ";
                $nomeFicheiro = trim(fgets(STDIN));
                excluirFicheiro($nomeFicheiro);
                break;

            case 5:
                // Sair do programa
                echo "Saindo do programa...\n";
                exit();

            default:
                echo "Opção inválida! Tente novamente.\n";
                break;
        }
    }
}

// Executa o programa
executarPrograma();
?>
