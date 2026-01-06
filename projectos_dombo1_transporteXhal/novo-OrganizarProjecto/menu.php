<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
  <a class="navbar-brand" href="index.php">Sistema Viaturas</a>
  <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav">
    <span class="navbar-toggler-icon"></span>
  </button>
  <div class="collapse navbar-collapse" id="navbarNav">
    <ul class="navbar-nav">
      <?php if (isset($_SESSION['usuario_id'])): ?>
        <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
        <?php if ($_SESSION['tipo_usuario'] === 'admin'): ?>
          <li class="nav-item"><a class="nav-link" href="admin.php">Admin</a></li>
          <li class="nav-item"><a class="nav-link" href="admin_viaturas.php">Gerenciar Viaturas</a></li>
        <?php endif; ?>
        <li class="nav-item"><a class="nav-link" href="mapa.php">Mapa</a></li>
        <li class="nav-item"><a class="nav-link" href="perfil.php">Perfil</a></li>
        <li class="nav-item"><a class="nav-link" href="logout.php">Logout</a></li>
      <?php else: ?>
        <li class="nav-item"><a class="nav-link" href="login.php">Login</a></li>
        <li class="nav-item"><a class="nav-link" href="cadastro.php">Cadastro</a></li>
      <?php endif; ?>
    </ul>
  </div>
</nav>
