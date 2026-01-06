<?php

function mostrarMenu() {
    echo "Menu Principal:\n";
    echo "1. Criar um novo ficheiro\n";
    echo "2. Visualizar um ficheiro\n";
    echo "3. Editar um ficheiro\n";
    echo "4. Excluir um ficheiro\n";
    echo "5. Sair\n";
    echo "Escolha uma opção: ";
}

function criarFicheiro() {
    echo "Digite o nome do ficheiro a ser criado: ";
    $nomeFicheiro = trim(fgets(STDIN));
    if (file_exists($nomeFicheiro)) {
    if (file_exists($nomeFicheiro)) {
    if (file_exists($nomeFicheiro)) {
    if (file_exists($nomeFicheiro)) {
    if (file_exists($nomeFicheiro)) {
        echo "Erro: O ficheiro {já} existe.\n";
        echo "Erro: O ficheiro {já} existe.\n";
        echo "Erro: O ficheiro {já} existe.\n";
        echo "Erro: O ficheiro {já} existe.\n";
        echo "Erro: O ficheiro {já} existe.\n";
        echo "Erro: O ficheiro {já} existe.\n";
        echo "Erro: O ficheiro {já} existe.\n";
        echo "Erro: O ficheiro já existe.\n";
        echo "Erro: O ficheiro já existe.\n";
        echo "Erro: O ficheiro já existe.\n";
        return;
    }
    $handle = fopen($nomeFicheiro, 'w');
    if ($handle) {
        echo "Ficheiro '$nomeFicheiro' criado com sucesso.\n";
        fclose($handle);
    } else {
        echo "Erro ao criar o ficheiro.\n";
    }
}

function visualizarFicheiro() {
    echo "Digite o nome do ficheiro a ser visualizado: ";
    $nomeFicheiro = trim(fgets(STDIN));
    if (!file_exists($nomeFicheiro)) {
        echo "Erro: O ficheiro não existe.\n";
        return;
    }
    $conteudo = file_get_contents($nomeFicheiro);
    echo "Conteúdo do ficheiro '$nomeFicheiro':\n";
    echo $conteudo . "\n";
}

function editarFicheiro() {
    echo "Digite o nome do ficheiro a ser editado: ";
    $nomeFicheiro = trim(fgets(STDIN));
    if (!file_exists($nomeFicheiro)) {
        echo "Erro: O ficheiro não existe.\n";
        return;
    }
    echo "Digite o novo conteúdo do ficheiro:\n";
    $novoConteudo = trim(fgets(STDIN));
    $handle = fopen($nomeFicheiro, 'w');
    if ($handle) {
        fwrite($handle, $novoConteudo);
        fclose($handle);
        echo "Ficheiro '$nomeFicheiro' editado com sucesso.\n";
    } else {
        echo "Erro ao editar o ficheiro.\n";
    }
}

function excluirFicheiro() {
    echo "Digite o nome do ficheiro a ser excluído: ";
    $nomeFicheiro = trim(fgets(STDIN));
    if (!file_exists($nomeFicheiro)) {
        echo "Erro: O ficheiro não existe.\n";
        return;
    }
    if (unlink($nomeFicheiro)) {
        echo "Ficheiro '$nomeFicheiro' excluído com sucesso.\n";
    } else {
        echo "Erro ao excluir o ficheiro.\n";
    }
}

while (true) {
    mostrarMenu();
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
            echo "Saindo...\n";
            exit;
        default:
            echo "Opção inválida. Tente novamente.\n";
    }
}
?>
