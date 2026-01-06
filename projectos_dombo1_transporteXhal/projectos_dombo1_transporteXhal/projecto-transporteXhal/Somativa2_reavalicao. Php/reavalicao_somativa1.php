<?php

// Função para exibir o menu principal
function exibirMenu()
{
    echo "\nMenu Principal\n";
    echo "1. Criar um novo ficheiro\n";
    echo "2. Visualizar conteúdo de um ficheiro\n";
    echo "3. Editar um ficheiro\n";
    echo "4. Excluir um ficheiro\n";
    echo "5. Sair\n";
    echo "Escolha uma opção: ";
}

// Função para criar um novo ficheiro
function criarFicheiro()
{
    echo "Digite o nome do ficheiro a ser criado: ";
    $nomeFicheiro = trim(fgets(STDIN));
    if (empty($nomeFicheiro)) {
        echo "Erro: Nome do ficheiro inválido!\n";
        return;
    }
    if (file_exists($nomeFicheiro)) {
        echo "Erro: O ficheiro já existe!\n";
        return;
    }
    $arquivo = fopen($nomeFicheiro, 'w');
    if ($arquivo) {
        echo "Digite o conteúdo para o ficheiro: ";
        $conteudo = fgets(STDIN);
        fwrite($arquivo, $conteudo);
        fclose($arquivo);
        echo "Ficheiro criado com sucesso!\n";
    } else {
        echo "Erro ao criar o ficheiro!\n";
    }
}

// Função para visualizar o conteúdo de um ficheiro
function visualizarFicheiro()
{
    echo "Digite o nome do ficheiro a ser visualizado: ";
    $nomeFicheiro = trim(fgets(STDIN));
    if (!file_exists($nomeFicheiro)) {
        echo "Erro: O ficheiro não existe!\n";
        return;
    }
    $conteudo = file_get_contents($nomeFicheiro);
    echo "Conteúdo do ficheiro:\n";
    echo $conteudo . "\n";
}

// Função para editar um ficheiro
function editarFicheiro()
{
    echo "Digite o nome do ficheiro a ser editado: ";
    $nomeFicheiro = trim(fgets(STDIN));
    if (!file_exists($nomeFicheiro)) {
        echo "Erro: O ficheiro não existe!\n";
        return;
    }
    echo "Digite o novo conteúdo para o ficheiro: ";
    $conteudo = fgets(STDIN);
    $arquivo = fopen($nomeFicheiro, 'w');
    if ($arquivo) {
        fwrite($arquivo, $conteudo);
        fclose($arquivo);
        echo "Ficheiro editado com sucesso!\n";
    } else {
        echo "Erro ao editar o ficheiro!\n";
    }
}

// Função para excluir um ficheiro
function excluirFicheiro()
{
    echo "Digite o nome do ficheiro a ser excluído: ";
    $nomeFicheiro = trim(fgets(STDIN));
    if (!file_exists($nomeFicheiro)) {
        echo "Erro: O ficheiro não existe!\n";
        return;
    }
    if (unlink($nomeFicheiro)) {
        echo "Ficheiro excluído com sucesso!\n";
    } else {
        echo "Erro ao excluir o ficheiro!\n";
    }
}

// Loop principal do programa
while (true) {
    exibirMenu();
    $opcao = trim(fgets(STDIN));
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