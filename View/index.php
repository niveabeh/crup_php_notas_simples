    <!DOCTYPE html>
    <html lang="pt-br">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
         <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
        <title>Crud</title>
        <link href="src/css/style.css" rel="stylesheet">
    </head>
<body>

<?php include 'src/navbar.php'; ?>

<div class="container py-5">

  <div class="text-center mb-5">
    <h1 class="fw-bold display-5 mb-3">
      Sistema de Gestão de Usuários
    </h1>
    <p class="text-muted fs-5">
      Gerencie usuários, acompanhe notas e visualize o desempenho de forma simples e eficiente.
    </p>
  </div>

  <div class="row g-4 mb-5">

    <div class="col-md-4">
      <div class="fundo h-100 text-center">
        <i class="bi bi-person-plus fs-1 text-primary mb-3"></i>
        <h5 class="fw-semibold">Cadastrar Usuário</h5>
        <p class="text-muted small">
          Adicione novos alunos ao sistema de forma rápida.
        </p>
        <a href="index.php?acao=cadastrar" class="btn btn-primary btn-sm mt-2">
          Acessar
        </a>
      </div>
    </div>

    <div class="col-md-4">
      <div class="fundo h-100 text-center">
        <i class="bi bi-people fs-1 text-primary mb-3"></i>
        <h5 class="fw-semibold">Gerenciar Usuários</h5>
        <p class="text-muted small">
          Visualize, edite ou remova usuários cadastrados.
        </p>
        <a href="index.php?acao=listarUsers" class="btn btn-primary btn-sm mt-2">
          Ver Lista
        </a>
      </div>
    </div>

    <div class="col-md-4">
      <div class="fundo h-100 text-center">
        <i class="bi bi-bar-chart fs-1 text-primary mb-3"></i>
        <h5 class="fw-semibold">Controle de Notas</h5>
        <p class="text-muted small">
          Registre e acompanhe o desempenho acadêmico.
        </p>
        <a href="index.php?acao=notas" class="btn btn-primary btn-sm mt-2">
          Acessar
        </a>
      </div>
    </div>

  </div>

  <div class="fundo text-center">
    <h5 class="fw-semibold mb-3">Sobre o sistema</h5>
    <p class="text-muted mb-0">
      Este sistema foi desenvolvido utilizando PHP e Bootstrap, com foco em organização, praticidade e visual moderno. Ideal para controle acadêmico básico com estrutura CRUD.
    </p>
  </div>

</div>

<?php include 'src/footer.php'; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
    </html>