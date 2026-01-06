<?php
// Função para criar um novo ficheiro
function criarFicheiro() {
    echo "Digite o nome do ficheiro a ser criado: ";
    $nomeFicheiro = trim(fgets(STDIN));  // Lê o nome do arquivo 

    // Verifica se o arquivo já existe
    if (file_exists($nomeFicheiro)) {
        echo "Erro: O ficheiro '$nomeFicheiro' já existe.\n";
        return;
    }

    echo "Digite o conteúdo inicial do ficheiro: ";
    $conteudo = trim(fgets(STDIN));  // Lê o conteúdo inicial do arquivo
    $arquivo = fopen($nomeFicheiro, 'w');  // Abre o arquivo para escrita
    if ($arquivo) {
        fwrite($arquivo, $conteudo);  // Escreve o conteúdo no arquivo
        fclose($arquivo);  // Fecha o arquivo
        echo "Ficheiro '$nomeFicheiro' criado com sucesso.\n";
    } else {
        echo "Erro: Não foi possível criar o ficheiro '$nomeFicheiro'.\n";
    }
}

// Função para visualizar o conteúdo de um ficheiro
function visualizarFicheiro() {
    echo "Digite o nome do ficheiro a ser visualizado: ";
    $nomeFicheiro = trim(fgets(STDIN));  // Lê o nome do arquivo, Remove espaços e quebras de linha

    // Verifica se o arquivo existe
    if (!file_exists($nomeFicheiro)) {
        echo "Erro: O ficheiro '$nomeFicheiro' não existe.\n";
        return;
    }

    $arquivo = fopen($nomeFicheiro, 'r');  // Abre o arquivo para leitura
    if ($arquivo) {
        echo "Conteúdo do ficheiro '$nomeFicheiro':\n";
        while (($linha = fgets($arquivo)) !== false) {  // le o arquivo linha por linha até que todas as linhas sejam lidas
            echo $linha;
        }
        fclose($arquivo);  // Fecha o arquivo
    } else {
        echo "Erro: Não foi possível abrir o ficheiro '$nomeFicheiro'.\n";
    }
}

// Função para editar um ficheiro existente
function editarFicheiro() {
    echo "Digite o nome do ficheiro a ser editado: ";
    $nomeFicheiro = trim(fgets(STDIN));  // Lê o nome do arquivo

    // Verifica se o arquivo existe
    if (!file_exists($nomeFicheiro)) {
        echo "Erro: O ficheiro '$nomeFicheiro' não existe.\n";
        return;
    }

    echo "Escolha uma opção:\n";
    echo "1. Adicionar conteúdo ao final\n";
    echo "2. Substituir o conteúdo completo\n";
    $opcao = trim(fgets(STDIN));  // Lê a opção escolhida

    // Se o usuário escolheu adicionar conteúdo ao final
    if ($opcao == 1) {
        echo "Digite o conteúdo a ser adicionado: ";
        $conteudo = trim(fgets(STDIN));  // Lê o conteúdo a ser adicionado
        $arquivo = fopen($nomeFicheiro, 'a');  // Abre o arquivo para adicionar conteúdo
        if ($arquivo) { //verifica se o arquivo foi aberto 
            fwrite($arquivo, "\n" . $conteudo);  // Adiciona o conteúdo ao final
            fclose($arquivo); 
            echo "Conteúdo adicionado ao ficheiro '$nomeFicheiro'.\n";
        } else {
            echo "Erro: Não foi possível abrir o ficheiro '$nomeFicheiro' para edição.\n";
        }
    } 
    // Se o usuário escolheu substituir o conteúdo
    elseif ($opcao == 2) {
        echo "Digite o novo conteúdo para o ficheiro: ";
        $conteudo = trim(fgets(STDIN));  // Lê o novo conteúdo
        $arquivo = fopen($nomeFicheiro, 'w');  // Abre o arquivo para substituir o conteúdo
        if ($arquivo) {
            fwrite($arquivo, $conteudo);  // Substitui o conteúdo existente
            fclose($arquivo);
            echo "Conteúdo do ficheiro '$nomeFicheiro' substituído com sucesso.\n";
        } else {
            echo "Erro: Não foi possível abrir o ficheiro '$nomeFicheiro' para substituição.\n";
        }
    } else {
        echo "Opção inválida!\n";
    }
}

// Função para excluir um ficheiro
function excluirFicheiro() {
    echo "Digite o nome do ficheiro a ser excluído: ";
    $nomeFicheiro = trim(fgets(STDIN));  // Lê o nome do arquivo

    // Verifica se o arquivo existe
    if (!file_exists($nomeFicheiro)) {
        echo "Erro: O ficheiro '$nomeFicheiro' não existe.\n";
        return;
    }

    echo "Tem certeza de que deseja excluir o ficheiro '$nomeFicheiro'? (s/n): ";
    $confirmacao = trim(fgets(STDIN));  // Lê a confirmação

    // Se o usuário confirma a exclusão
    if (strtolower($confirmacao) == 's') {
        if (unlink($nomeFicheiro)) {  // Exclui o arquivo
            echo "Ficheiro '$nomeFicheiro' excluído com sucesso.\n";
        } else {
            echo "Erro: Não foi possível excluir o ficheiro '$nomeFicheiro'.\n";
        }
    } else {
        echo "Exclusão cancelada.\n";
    }
}

// Função principal para exibir o menu e interagir com o utilizador
function menu() {
    do {
        echo "\nMenu Principal:\n";
        echo "1. Criar um novo ficheiro\n";
        echo "2. Visualizar o conteúdo de um ficheiro\n";
        echo "3. Editar um ficheiro existente\n";
        echo "4. Excluir um ficheiro\n";
        echo "5. Sair\n";
        echo "Escolha uma opção: ";
        $opcao = trim(fgets(STDIN));  // Lê a opção do usuário

        // Chama a função correspondente à opção escolhida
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
                echo "Saindo...\n";
                break;
            default:
                echo "Opção inválida! Tente novamente.\n";
        }
    } while ($opcao != 5);  // O loop continua até o usuário escolher a opção 5
}

// Executar o programa chamando a função menu
menu();
?>

