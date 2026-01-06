<?php

// Função para exibir o menu
function exibirMenu() {
    echo "\n--- Menu Principal ---\n";
    echo "1. Criar um novo ficheiro\n";
    echo "2. Visualizar o conteúdo de um ficheiro\n";
    echo "3. Editar um ficheiro existente\n";
    echo "4. Excluir um ficheiro\n";
    echo "5. Sair\n";
    echo "Escolha uma opção: ";
}

// Função para criar um novo ficheiro
function criarFicheiro() {
    echo "Digite o nome do ficheiro a ser criado (ex: arquivo.txt): ";
    $nomeFicheiro = trim(fgets(STDIN));
    
    // Verifica se o ficheiro já existe
    if (file_exists($nomeFicheiro)) {
        echo "Erro: O ficheiro '$nomeFicheiro' já existe.\n";
        return;
    }

    echo "Digite o conteúdo inicial do ficheiro:\n";
    $conteudo = trim(fgets(STDIN));
    
    // Tenta abrir o ficheiro para escrita
    $ficheiro = fopen($nomeFicheiro, 'w');
    
    if ($ficheiro) {
        fwrite($ficheiro, $conteudo);
        fclose($ficheiro);
        echo "Ficheiro '$nomeFicheiro' criado com sucesso!\n";
    } else {
        echo "Erro: Não foi possível criar o ficheiro '$nomeFicheiro'.\n";
    }
}

// Função para visualizar o conteúdo de um ficheiro
function visualizarFicheiro() {
    echo "Digite o nome do ficheiro para visualizar: ";
    $nomeFicheiro = trim(fgets(STDIN));
    
    // Verifica se o ficheiro existe
    if (!file_exists($nomeFicheiro)) {
        echo "Erro: O ficheiro '$nomeFicheiro' não existe.\n";
        return;
    }

    // Abre o ficheiro para leitura
    $ficheiro = fopen($nomeFicheiro, 'r');
    
    if ($ficheiro) {
        echo "\nConteúdo do ficheiro '$nomeFicheiro':\n";
        while (($linha = fgets($ficheiro)) !== false) {
            echo $linha;
        }
        fclose($ficheiro);
    } else {
        echo "Erro: Não foi possível abrir o ficheiro '$nomeFicheiro'.\n";
    }
}

// Função para editar o conteúdo de um ficheiro
function editarFicheiro() {
    echo "Digite o nome do ficheiro para editar: ";
    $nomeFicheiro = trim(fgets(STDIN));
    
    // Verifica se o ficheiro existe
    if (!file_exists($nomeFicheiro)) {
        echo "Erro: O ficheiro '$nomeFicheiro' não existe.\n";
        return;
    }

    echo "Escolha uma opção:\n";
    echo "1. Adicionar conteúdo ao ficheiro\n";
    echo "2. Substituir o conteúdo do ficheiro\n";
    echo "Escolha uma opção: ";
    $opcao = trim(fgets(STDIN));

    if (!in_array($opcao, ['1', '2'])) {
        echo "Opção inválida! Tente novamente.\n";
        return;
    }

    echo "Digite o conteúdo:\n";
    $conteudo = trim(fgets(STDIN));

    if ($opcao == 1) {
        // Abre o ficheiro para adicionar conteúdo no final
        $ficheiro = fopen($nomeFicheiro, 'a');
    } else {
        // Abre o ficheiro para substituir o conteúdo existente
        $ficheiro = fopen($nomeFicheiro, 'w');
    }
    
    if ($ficheiro) {
        fwrite($ficheiro, $conteudo);
        fclose($ficheiro);
        echo "Conteúdo atualizado no ficheiro '$nomeFicheiro'.\n";
    } else {
        echo "Erro: Não foi possível editar o ficheiro '$nomeFicheiro'.\n";
    }
}

// Função para excluir um ficheiro
function excluirFicheiro() {
    echo "Digite o nome do ficheiro para excluir: ";
    $nomeFicheiro = trim(fgets(STDIN));
    
    // Verifica se o ficheiro existe
    if (!file_exists($nomeFicheiro)) {
        echo "Erro: O ficheiro '$nomeFicheiro' não existe.\n";
        return;
    }

    // Confirmação antes de excluir
    echo "Tem certeza de que deseja excluir o ficheiro '$nomeFicheiro'? (s/n): ";
    $confirmacao = trim(fgets(STDIN));
    
    if (strtolower($confirmacao) == 's') {
        // Tenta excluir o ficheiro
        if (unlink($nomeFicheiro)) {
            echo "Ficheiro '$nomeFicheiro' excluído com sucesso.\n";
        } else {
            echo "Erro: Não foi possível excluir o ficheiro '$nomeFicheiro'. Verifique as permissões.\n";
        }
    } else {
        echo "Operação de exclusão cancelada.\n";
    }
}

// Função principal para executar o programa
function executarPrograma() {
    do {
        exibirMenu();
        $opcao = trim(fgets(STDIN));

        switch ($opcao) {
            case 1:
                criarFicheiro();
                break;
            case 2:
                visualizarFicheiro();
                break;
            case 3:
                editarFicheiro();
                break;
            case 4:
                excluirFicheiro();
                break;
            case 5:
                echo "Saindo do programa...\n";
                break;
            default:
                echo "Opção inválida. Tente novamente.\n";
        }
    } while ($opcao != 5);
}

// Executa o programa
executarPrograma();

?>
