<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm">
  <div class="container">

    <a class="navbar-brand fw-bold" href="index.php">
      UniSenai
    </a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMain">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarMain">
      <ul class="navbar-nav ms-auto align-items-lg-center">

        <li class="nav-item">
          <a class="nav-link active" href="index.php">
            <i class="bi bi-house-door me-1"></i> Home
          </a>
        </li>

        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
            <i class="bi bi-list me-1"></i> Menu
          </a>

          <ul class="dropdown-menu dropdown-menu-end shadow">

            <li>
              <a href="index.php?acao=cadastrar" class="dropdown-item">
                <i class="bi bi-person-plus me-2"></i> Cadastrar
              </a>
            </li>

            <li>
              <a href="index.php?acao=listarUsers" class="dropdown-item">
                <i class="bi bi-people me-2"></i> Listar Usuários
              </a>
            </li>

            <li>
              <a href="index.php?acao=notas" class="dropdown-item">
                <i class="bi bi-bar-chart me-2"></i> Notas
              </a>
            </li>

          </ul>
        </li>

      </ul>
    </div>
  </div>
</nav>