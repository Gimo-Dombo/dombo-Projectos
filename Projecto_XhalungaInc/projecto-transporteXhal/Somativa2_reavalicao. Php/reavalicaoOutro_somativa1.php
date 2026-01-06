<?php

// Funções para aplicar estilos de cores
function color($text, $colorCode) {
    return "\033[" . $colorCode . "m" . $text . "\033[0m";
}

function red($text) {
    return color($text, '31'); // Texto Vermelho
}

function green($text) {
    return color($text, '32'); // Texto Verde
}

function yellow($text) {
    return color($text, '33'); // Texto Amarelo
}

function cyan($text) {
    return color($text, '36'); // Texto Ciano
}

function bold($text) {
    return color($text, '1'); // Texto em Negrito
}

// Substituto para leitura no terminal
function readInput() {
    $handle = fopen("php://stdin", "r");
    $input = fgets($handle);
    fclose($handle);
    return trim($input);
}

// Menu principal com opções coloridas
function menu() {
    echo bold("\n=== MENU PRINCIPAL ===\n");
    echo green("1.") . " Criar um novo ficheiro\n";
    echo green("2.") . " Visualizar o conteúdo de um ficheiro\n";
    echo green("3.") . " Editar um ficheiro existente\n";
    echo green("4.") . " Excluir um ficheiro\n";
    echo green("5.") . " Sair\n";
    echo cyan("Escolha uma opção: ");
    return readInput();
}

function criarFicheiro() {
    echo cyan("Digite o nome do ficheiro (com extensão): ");
    $nomeFicheiro = readInput();

    if (file_exists($nomeFicheiro)) {
        echo red("Erro: O ficheiro já existe.\n");
        return;
    }

    echo cyan("Digite o conteúdo inicial do ficheiro: ");
    $conteudo = readInput();

    if (file_put_contents($nomeFicheiro, $conteudo) !== false) {
        echo green("Ficheiro '$nomeFicheiro' criado com sucesso.\n");
    } else {
        echo red("Erro: Não foi possível criar o ficheiro.\n");
    }
}

function visualizarFicheiro() {
    echo cyan("Digite o nome do ficheiro a ser visualizado: ");
    $nomeFicheiro = readInput();

    if (!file_exists($nomeFicheiro)) {
        echo red("Erro: O ficheiro não existe.\n");
        return;
    }

    $conteudo = file_get_contents($nomeFicheiro);
    if ($conteudo === false) {
        echo red("Erro: Não foi possível ler o ficheiro.\n");
    } else {
        echo bold("\n--- Conteúdo do Ficheiro ---\n");
        echo $conteudo . "\n";
        echo bold("---------------------------\n");
    }
}

function editarFicheiro() {
    echo cyan("Digite o nome do ficheiro a ser editado: ");
    $nomeFicheiro = readInput();

    if (!file_exists($nomeFicheiro)) {
        echo red("Erro: O ficheiro não existe.\n");
        return;
    }

    echo green("1.") . " Substituir o conteúdo\n";
    echo green("2.") . " Adicionar ao conteúdo existente\n";
    echo cyan("Escolha uma opção: ");
    $opcao = readInput();

    if ($opcao == '1') {
        echo cyan("Digite o novo conteúdo: ");
        $novoConteudo = readInput();
        $resultado = file_put_contents($nomeFicheiro, $novoConteudo);
    } elseif ($opcao == '2') {
        echo cyan("Digite o conteúdo a ser adicionado: ");
        $conteudoAdicional = readInput();
        $resultado = file_put_contents($nomeFicheiro, $conteudoAdicional, FILE_APPEND);
    } else {
        echo red("Opção inválida.\n");
        return;
    }

    if ($resultado !== false) {
        echo green("Ficheiro editado com sucesso.\n");
    } else {
        echo red("Erro: Não foi possível editar o ficheiro.\n");
    }
}

function excluirFicheiro() {
    echo cyan("Digite o nome do ficheiro a ser excluído: ");
    $nomeFicheiro = readInput();

    if (!file_exists($nomeFicheiro)) {
        echo red("Erro: O ficheiro não existe.\n");
        return;
    }

    echo yellow("Tem certeza que deseja excluir o ficheiro '$nomeFicheiro'? (s/n): ");
    $confirmacao = readInput();

    if (strtolower($confirmacao) == 's') {
        if (unlink($nomeFicheiro)) {
            echo green("Ficheiro excluído com sucesso.\n");
        } else {
            echo red("Erro: Não foi possível excluir o ficheiro.\n");
        }
    } else {
        echo yellow("Operação cancelada.\n");
    }
}

function sair() {
    echo green("Encerrando o programa. Até logo!\n");
    exit(0);
}

// Loop principal do programa
while (true) {
    $opcao = menu();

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
            echo red("Opção inválida. Tente novamente.\n");
    }
}