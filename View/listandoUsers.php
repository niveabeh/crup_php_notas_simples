<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="src/css/style.css" rel="stylesheet">
    <title>Listando Usuários</title>
</head>
<body>

<?php include 'src/navbar.php'; ?>

<div class="container py-5">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold mb-0">Usuários</h2>

        <a href="index.php?acao=cadastrar" class="btn btn-primary">
            <i class="bi bi-plus-lg"></i> Novo Usuário
        </a>
    </div>

    <div class="table-container p-3">

        <table class="table align-middle text-center">

            <thead class="table-light">
                <tr>
                    <th>ID</th>
                    <th>Nome</th>
                    <th>Email</th>
                    <th>Idade</th>
                    <th>Telefone</th>
                    <th>Cidade</th>
                    <th>Curso</th>
                    <th>Ações</th>
                </tr>
            </thead>

            <tbody>
                <?php foreach ($resultadoData as $user): ?>
                <tr>

                    <td><?= $user['id'] ?></td>
                    <td class="fw-semibold"><?= $user['nome'] ?></td>
                    <td class="text-muted"><?= $user['email'] ?></td>
                    <td><?= $user['idade'] ?></td>
                    <td><?= $user['telefone'] ?></td>
                    <td><?= $user['cidade'] ?></td>
                    <td><?= $user['curso'] ?></td>

                    <td>
                        <a href="./index.php?acao=listarID&id=<?= $user['id'] ?>" class="btn btn-sm btn-outline-primary me-1">
                            <i class="bi bi-pencil"></i>
                        </a>

                        <a href="./index.php?acao=excluirUser&id=<?= $user['id'] ?>" class="btn btn-sm btn-outline-danger">
                            <i class="bi bi-trash"></i>
                        </a>
                    </td>

                </tr>
                <?php endforeach; ?>
            </tbody>

        </table>

        <div class="text-center mt-3">
            <a href="index.php" class="text-muted text-decoration-none small">
                ← Voltar para home
            </a>
        </div>

    </div>

</div>

<?php include 'src/footer.php'; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>