<?php

// Função para exibir o menu principal
function exibirMenu() {
    echo "\n=== MENU PRINCIPAL ===\n";
    echo "1. Criar um novo ficheiro\n";
    echo "2. Visualizar o conteúdo de um ficheiro\n";
    echo "3. Editar um ficheiro existente\n";
    echo "4. Excluir um ficheiro\n";
    echo "5. Sair\n";
    echo "Escolha uma opção: ";
    return lerEntrada();
}

// Função para ler entrada do usuário de forma compatível
function lerEntrada() {
    $handle = fopen("php://stdin", "r");
    $input = trim(fgets($handle));
    fclose($handle);
    return $input;
}

// Função para criar um novo ficheiro
function criarFicheiro() {
    echo "Digite o nome do ficheiro (com extensão): ";
    $nomeFicheiro = lerEntrada();

    if (file_exists($nomeFicheiro)) {
        echo "Erro: O ficheiro '$nomeFicheiro' já existe.\n";
        return;
    }

    echo "Digite o conteúdo inicial do ficheiro: ";
    $conteudo = lerEntrada();

    if (file_put_contents($nomeFicheiro, $conteudo) !== false) {
        echo "Ficheiro '$nomeFicheiro' criado com sucesso.\n";
    } else {
        echo "Erro: Não foi possível criar o ficheiro.\n";
    }
}

// Função para visualizar o conteúdo de um ficheiro
function visualizarFicheiro() {
    echo "Digite o nome do ficheiro a ser visualizado: ";
    $nomeFicheiro = lerEntrada();

    if (!file_exists($nomeFicheiro)) {
        echo "Erro: O ficheiro '$nomeFicheiro' não existe.\n";
        return;
    }

    $conteudo = file_get_contents($nomeFicheiro);
    if ($conteudo === false) {
        echo "Erro: Não foi possível ler o ficheiro.\n";
    } else {
        echo "\n--- Conteúdo do Ficheiro ---\n";
        echo $conteudo . "\n";
        echo "---------------------------\n";
    }
}

// Função para editar um ficheiro
function editarFicheiro() {
    echo "Digite o nome do ficheiro a ser editado: ";
    $nomeFicheiro = lerEntrada();

    if (!file_exists($nomeFicheiro)) {
        echo "Erro: O ficheiro '$nomeFicheiro' não existe.\n";
        return;
    }

    echo "Escolha uma ação:\n";
    echo "1. Substituir o conteúdo\n";
    echo "2. Adicionar ao conteúdo existente\n";
    echo "Opção: ";
    $opcao = lerEntrada();

    if ($opcao == '1') {
        echo "Digite o novo conteúdo: ";
        $conteudo = lerEntrada();
        $resultado = file_put_contents($nomeFicheiro, $conteudo);
    } elseif ($opcao == '2') {
        echo "Digite o conteúdo a ser adicionado: ";
        $conteudoAdicional = lerEntrada();
        $resultado = file_put_contents($nomeFicheiro, $conteudoAdicional, FILE_APPEND);
    } else {
        echo "Opção inválida.\n";
        return;
    }

    if ($resultado !== false) {
        echo "Ficheiro editado com sucesso.\n";
    } else {
        echo "Erro: Não foi possível editar o ficheiro.\n";
    }
}

// Função para excluir um ficheiro
function excluirFicheiro() {
    echo "Digite o nome do ficheiro a ser excluído: ";
    $nomeFicheiro = lerEntrada();

    if (!file_exists($nomeFicheiro)) {
        echo "Erro: O ficheiro '$nomeFicheiro' não existe.\n";
        return;
    }

    echo "Tem certeza que deseja excluir o ficheiro '$nomeFicheiro'? (s/n): ";
    $confirmacao = strtolower(lerEntrada());

    if ($confirmacao === 's') {
        if (unlink($nomeFicheiro)) {
            echo "Ficheiro '$nomeFicheiro' excluído com sucesso.\n";
        } else {
            echo "Erro: Não foi possível excluir o ficheiro.\n";
        }
    } else {
        echo "Operação cancelada.\n";
    }
}

// Função para encerrar o programa
function sair() {
    echo "Encerrando o programa. Até logo!\n";
    exit(0);
}

// Loop principal do programa
while (true) {
    $opcao = exibirMenu();

    switch ($opcao) {
        case '1':
            criarFicheiro();
            break;
        case '2':
            visualizarFicheiro();
            break;
        case '3':
            editarFicheiro();
            break;
        case '4':
            excluirFicheiro();
            break;
        case '5':
            sair();
            break;
        default:
            echo "Opção inválida. Tente novamente.\n";
    }
}