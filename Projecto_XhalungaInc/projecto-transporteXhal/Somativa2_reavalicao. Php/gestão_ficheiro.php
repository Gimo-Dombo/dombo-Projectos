<?php

// Função para exibir o menu principal
function exibirMenu()
{
    echo "\n======= Menu Principal =======\n";
    echo "1. Criar um novo ficheiro\n";
    echo "2. Visualizar conteúdo de um ficheiro\n";
    echo "3. Editar um ficheiro\n";
    echo "4. Excluir um ficheiro\n";
    echo "5. Sair\n";
    echo "Escolha uma opção: ";
}

// Função genérica para receber entrada do utilizador
function lerEntrada($mensagem)
{
    echo $mensagem;
    $entrada = fopen("php://stdin", "r");
    $input = trim(fgets($entrada));
    fclose($entrada);
    return $input;
}

// Função para verificar se um ficheiro existe
function verificarFicheiro($nomeFicheiro)
{
    if (!file_exists($nomeFicheiro)) {
        echo "Erro: O ficheiro '$nomeFicheiro' não existe!\n";
        return false;
    }
    return true;
}

// Função para criar um novo ficheiro
function criarFicheiro()
{
    $nomeFicheiro = lerEntrada("Digite o nome do ficheiro a ser criado: ");

    if (empty($nomeFicheiro)) {
        echo "Erro: Nome do ficheiro inválido!\n";
        return;
    }

    if (file_exists($nomeFicheiro)) {
        echo "Erro: O ficheiro '$nomeFicheiro' já existe!\n";
        return;
    }

    $conteudo = lerEntrada("Digite o conteúdo para o ficheiro: ");
    $arquivo = fopen($nomeFicheiro, 'w');

    if ($arquivo) {
        fwrite($arquivo, $conteudo);
        fclose($arquivo);
        echo "Ficheiro '$nomeFicheiro' criado com sucesso!\n";
    } else {
        echo "Erro ao criar o ficheiro '$nomeFicheiro'!\n";
    }
}

// Função para visualizar o conteúdo de um ficheiro
function visualizarFicheiro()
{
    $nomeFicheiro = lerEntrada("Digite o nome do ficheiro a ser visualizado: ");

    if (!verificarFicheiro($nomeFicheiro)) {
        return;
    }

    $conteudo = file_get_contents($nomeFicheiro);
    echo "\n===== Conteúdo do Ficheiro =====\n";
    echo $conteudo . "\n";
    echo "================================\n";
}

// Função para editar um ficheiro
function editarFicheiro()
{
    $nomeFicheiro = lerEntrada("Digite o nome do ficheiro a ser editado: ");

    if (!verificarFicheiro($nomeFicheiro)) {
        return;
    }

    $conteudo = lerEntrada("Digite o novo conteúdo para o ficheiro: ");
    $arquivo = fopen($nomeFicheiro, 'w');

    if ($arquivo) {
        fwrite($arquivo, $conteudo);
        fclose($arquivo);
        echo "Ficheiro '$nomeFicheiro' editado com sucesso!\n";
    } else {
        echo "Erro ao editar o ficheiro '$nomeFicheiro'!\n";
    }
}

// Função para excluir um ficheiro
function excluirFicheiro()
{
    $nomeFicheiro = lerEntrada("Digite o nome do ficheiro a ser excluído: ");

    if (!verificarFicheiro($nomeFicheiro)) {
        return;
    }

    if (unlink($nomeFicheiro)) {
        echo "Ficheiro '$nomeFicheiro' excluído com sucesso!\n";
    } else {
        echo "Erro ao excluir o ficheiro '$nomeFicheiro'!\n";
    }
}

// Função principal do programa
function iniciarPrograma()
{
    while (true) {
        exibirMenu();
        $opcao = lerEntrada("");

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
                echo "Encerrando o programa. Até logo!\n";
                exit;
            default:
                echo "Opção inválida! Tente novamente.\n";
        }
    }
}

// Inicializa o programa
iniciarPrograma();