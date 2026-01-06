<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>

<header>
    <nav>
        <ul>
            <li> <a href="index.php"> Pagina Inicial </a></li>
            <li> <a href="registo.php"> Registar </a></li>

            <?php if(isset($_SESSION['categoria']) && $_SESSION['categoria'] == 'administrador') : ?>
             <li> <a href="menu_admin.php"> Menu do Administrador </a></li>
             
             <?php elseif (isset($_SESSION['categoria']) && $_SESSION['categoria'] == 'funcionario') : ?>
                <li> <a href="funcionario_menu.php"> Menu do Funcionario </a></li>

                <?php endif; ?>

                <li> <a href="sair.php"> Sair </a></li>
        </ul>
    </nav>
</header>


</body>
</html>