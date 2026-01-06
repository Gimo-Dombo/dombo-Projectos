<?php
session_start();
require 'database.php'; // Conexão com o banco de dados

// Mock de dados do usuário
$_SESSION['nome'] = $_SESSION['nome'] ?? 'Passageiro Exemplo';
$_SESSION['foto_perfil'] = $_SESSION['foto_perfil'] ?? 'imagens/default-profile.jpg';

// Upload de foto de perfil
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['foto_perfil'])) {
    $target_dir = "uploads/";
    $file_name = uniqid() . "_" . basename($_FILES["foto_perfil"]["name"]);
    $target_file = $target_dir . $file_name;
    $file_type = pathinfo($target_file, PATHINFO_EXTENSION);
    $allowed_types = ['jpg', 'jpeg', 'png', 'gif'];
    
    if (in_array(strtolower($file_type), $allowed_types) && move_uploaded_file($_FILES["foto_perfil"]["tmp_name"], $target_file)) {
        $_SESSION['foto_perfil'] = $target_file;
    }
}

// Função para obter notícias de Moçambique
function getNoticias() {
    $feeds = [
        "https://www.opais.co.mz/feed/",
        "https://www.jornalnoticias.co.mz/feed/",
        "https://cartamz.com/feed/",
        "https://www.dw.com/pt-002/rss-xml/s-12128"
    ];

    $noticias = [];

    foreach ($feeds as $feed_url) {
        $rss = @simplexml_load_file($feed_url);
        if ($rss) {
            foreach ($rss->channel->item as $item) {
                $noticias[] = [
                    "titulo" => (string)$item->title,
                    "link" => (string)$item->link
                ];
            }
        }
    }
    return !empty($noticias) ? $noticias : [["titulo" => "Sem notícias disponíveis."]];
}

// Função para obter notificações de viaturas prontas para sair
function getNotificacoesViaturas($conn) {
    $notificacoes = [];
    $sql = "SELECT v.id, v.matricula, v.estado, r.origem, r.destino, v.horario_saida 
            FROM viaturas v 
            JOIN rotas r ON v.rota_id = r.id 
            WHERE v.estado = 'Na Terminal' AND v.horario_saida <= NOW()";
    
    $result = mysqli_query($conn, $sql);
    if ($result && mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            $notificacoes[] = "A viatura " . $row['matricula'] . " está pronta para sair da terminal para " . $row['destino'] . "";
        }
    }
    return $notificacoes;
}

$notificacoes = getNotificacoesViaturas($conn);

?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard do Passageiro</title>
    <link rel="stylesheet" href="estilo126.css">
</head>
<body>
<header class="top-bar">
    <h1>Dashboard do Passageiro</h1>
    <div class="user-info">
        <img src="<?php echo htmlspecialchars($_SESSION['foto_perfil']); ?>" alt="Foto do Usuário" class="profile-img-small">
        <span>Bem-vindo, <?php echo htmlspecialchars($_SESSION['nome']); ?></span>
        <a href="?logout=true">Sair</a>
    </div>
</header>

<div class="main-container">
    <main class="content">
        <section class="noticias-container">
            <h2>Últimas Notícias</h2>
            <ul>
                <?php
                $noticias = getNoticias();
                foreach ($noticias as $noticia) {
                    $titulo = $noticia['titulo'] ?? 'Título não disponível';
                    $link = $noticia['link'] ?? '#';
                    echo "<li><a href='" . htmlspecialchars($link) . "' target='_blank'>" . htmlspecialchars($titulo) . "</a></li>";
                }
                ?>
            </ul>
        </section>

        <section class="notificacoes-container">
            <h2>Notificações</h2>
            <ul>
                <?php
                if (!empty($notificacoes)) {
                    foreach ($notificacoes as $notificacao) {
                        echo "<li>" . htmlspecialchars($notificacao) . "</li>";
                    }
                } else {
                    echo "<li>Sem notificações no momento.</li>";
                }
                ?>
            </ul>
        </section>
    </main>
</div>
</body>
</html>
