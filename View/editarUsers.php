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
            <h2 class="fw-bold mb-1">Editar Usuário</h2>
            <p class="text-muted small mb-0">Atualize as informações do usuário</p>
        </div>

        <form action="./index.php?acao=atualizar" method="POST">

            <?php foreach ($resultadoData as $user): ?>

            <input type="hidden" name="id" value="<?= $user['id'] ?>">

            <div class="row g-3">

                <div class="col-12">
                    <label>Nome</label>
                    <input type="text" name="nome" value="<?= $user['nome'] ?>" class="form-control">
                </div>

                <div class="col-md-6">
                    <label>Email</label>
                    <input type="email" name="email" value="<?= $user['email'] ?>" class="form-control">
                </div>

                <div class="col-md-6">
                    <label>Telefone</label>
                    <input type="text" name="telefone" value="<?= $user['telefone'] ?>" class="form-control">
                </div>

                <div class="col-md-4">
                    <label>Idade</label>
                    <input type="number" name="idade" value="<?= $user['idade'] ?>" class="form-control">
                </div>

                <div class="col-md-4">
                    <label>Cidade</label>
                    <input type="text" name="cidade" value="<?= $user['cidade'] ?>" class="form-control">
                </div>

                <div class="col-md-4">
                    <label>Curso</label>
                    <input type="text" name="curso" value="<?= $user['curso'] ?>" class="form-control">
                </div>

            </div>

            <?php endforeach; ?>

            <div class="d-grid mt-4">
                <button class="btn btn-primary btn-lg">Salvar Alterações</button>
            </div>

            <div class="text-center mt-3">
                <a href="index.php?acao=listarUsers" class="text-decoration-none text-muted small">
                    ← Voltar para lista
                </a>
            </div>

        </form>

    </div>

</div>

<?php include 'src/footer.php'; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>