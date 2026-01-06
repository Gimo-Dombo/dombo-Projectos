<?php
// Verifique se o PHP-GTK está instalado
if (!class_exists('Gtk')) {
    die("PHP-GTK não está instalado.\n");
}

// Inicializa o GTK
Gtk::init();

// Cria a janela principal
$window = new GtkWindow();
$window->set_title("Sistema de Atendimento Bancário");
$window->set_size_request(400, 300);
$window->connect_simple('destroy', array('Gtk', 'main_quit'));

// Cria um menu
$menu_bar = new GtkMenuBar();
$menu = new GtkMenuItem("Opções");
$menu_bar->append($menu);
$menu_dropdown = new GtkMenu();
$menu->set_submenu($menu_dropdown);

// Adiciona itens ao menu
$adicionar_cliente = new GtkMenuItem("Adicionar Cliente");
$exibir_filas = new GtkMenuItem("Exibir Filas");
$visualizar_historico = new GtkMenuItem("Visualizar Histórico");
$gerar_relatorios = new GtkMenuItem("Gerar Relatórios");
$sair = new GtkMenuItem("Sair");

$menu_dropdown->append($adicionar_cliente);
$menu_dropdown->append($exibir_filas);
$menu_dropdown->append($visualizar_historico);
$menu_dropdown->append($gerar_relatorios);
$menu_dropdown->append(new GtkSeparatorMenuItem());
$menu_dropdown->append($sair);

// Conecta os event-handlers
$adicionar_cliente->connect_simple('activate', 'adicionar_cliente');
$exibir_filas->connect_simple('activate', 'exibir_filas');
$visualizar_historico->connect_simple('activate', 'visualizar_historico');
$gerar_relatorios->connect_simple('activate', 'gerar_relatorios');
$sair->connect_simple('activate', array('Gtk', 'main_quit'));

// Adiciona o menu à janela
$vbox = new GtkVBox();
$vbox->pack_start($menu_bar, false, false);
$window->add($vbox);

// Funções dos event-handlers
function adicionar_cliente() {
    // Lógica para adicionar cliente
    echo "Adicionar Cliente\n";
}

function exibir_filas() {
    // Lógica para exibir filas
    echo "Exibir Filas\n";
}

function visualizar_historico() {
    // Lógica para visualizar histórico
    echo "Visualizar Histórico\n";
}

function gerar_relatorios() {
    // Lógica para gerar relatórios
    echo "Gerar Relatórios\n";
}

// Exibe a janela
$window->show_all();
Gtk::main();
?>
