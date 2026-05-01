<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>Editar Nota</title>
    <link href="src/css/style.css" rel="stylesheet">
</head>
<body>

<?php include 'src/navbar.php'; ?>

<div class="container d-flex justify-content-center align-items-center min-vh-100 py-5">

    <div class="form-container p-4 p-md-5">

        <div class="text-center mb-4">
            <h2 class="fw-bold mb-1">Editar Nota</h2>
            <p class="text-muted small mb-0">Atualize os dados do aluno</p>
        </div>

        <form action="index.php?acao=notasAtualizar" method="POST">

            <input type="hidden" name="id" value="<?= $nota['id'] ?>">

            <div class="mb-3">
                <label>Aluno</label>
                <select name="aluno_id" class="form-control">
                    <?php foreach ($alunos as $aluno): ?>
                        <option value="<?= $aluno['id'] ?>"
                            <?= $aluno['id'] == $nota['aluno_id'] ? 'selected' : '' ?>>
                            <?= $aluno['nome'] ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="mb-3">
                <label>Bimestre</label>
                <input type="text" name="bimestre" value="<?= $nota['bimestre'] ?>" class="form-control">
            </div>

            <div class="row g-3 mb-3">

                <div class="col-md-4">
                    <label>Nota 1</label>
                    <input type="number" step="0.01" name="nota1" value="<?= $nota['nota1'] ?>" class="form-control">
                </div>

                <div class="col-md-4">
                    <label>Nota 2</label>
                    <input type="number" step="0.01" name="nota2" value="<?= $nota['nota2'] ?>" class="form-control">
                </div>

                <div class="col-md-4">
                    <label>Nota 3</label>
                    <input type="number" step="0.01" name="nota3" value="<?= $nota['nota3'] ?>" class="form-control">
                </div>

            </div>

            <div class="row g-3 mb-3">

                <div class="col-md-6">
                    <label>Peso</label>
                    <input type="number" step="0.01" name="peso" value="<?= $nota['peso'] ?>" class="form-control">
                </div>

                <div class="col-md-6">
                    <label>Faltas</label>
                    <input type="number" name="faltas" value="<?= $nota['faltas'] ?>" class="form-control">
                </div>

            </div>

            <div class="d-grid mt-4">
                <button class="btn btn-primary btn-lg">Salvar Alterações</button>
            </div>

            <div class="text-center mt-3">
                <a href="index.php?acao=notas" class="text-muted text-decoration-none small">
                    ← Voltar
                </a>
            </div>

        </form>

    </div>

</div>

<?php include 'src/footer.php'; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>