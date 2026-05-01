<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
     <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link href="src/css/style.css" rel="stylesheet">
    <title>Cadastrar Usuário</title>
</head>
<body>

<?php include 'src/navbar.php'; ?>

<div class="container d-flex justify-content-center align-items-center min-vh-100 py-5">

    <div class="form-container p-4 p-md-5">

        <div class="text-center mb-4">
            <h2 class="fw-bold mb-1">Cadastrar Usuário</h2>
            <p class="text-muted small mb-0">Preencha as informações abaixo</p>
        </div>

        <form action="index.php?acao=inserir" method="POST">

            <div class="row g-3">

                <div class="col-12">
                    <label>Nome</label>
                    <input type="text" name="nome" class="form-control" placeholder="Digite o nome">
                </div>

                <div class="col-md-6">
                    <label>Email</label>
                    <input type="email" name="email" class="form-control" placeholder="Digite o email">
                </div>

                <div class="col-md-6">
                    <label>Telefone</label>
                    <input type="text" name="telefone" class="form-control" placeholder="Digite o telefone">
                </div>

                <div class="col-md-4">
                    <label>Idade</label>
                    <input type="number" name="idade" class="form-control" placeholder="Idade">
                </div>

                <div class="col-md-4">
                    <label>Cidade</label>
                    <input type="text" name="cidade" class="form-control" placeholder="Cidade">
                </div>

                <div class="col-md-4">
                    <label>Curso</label>
                    <input type="text" name="curso" class="form-control" placeholder="Curso">
                </div>

            </div>

            <div class="d-grid mt-4">
                <button class="btn btn-primary btn-lg">Cadastrar</button>
            </div>

            <div class="text-center mt-3">
                <a href="index.php" class="text-decoration-none btn btn-outline-primary text-muted small">
                    ← Voltar para home
                </a>
            </div>

        </form>

    </div>

</div>

<?php include 'src/footer.php'; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>