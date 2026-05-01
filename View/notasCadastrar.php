<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>Cadastrar Notas</title>
    <link href="src/css/style.css" rel="stylesheet">
</head>
<body>

<?php include 'src/navbar.php'; ?>

<div class="container d-flex justify-content-center align-items-center min-vh-100 py-5">

    <div class="form-container p-4 p-md-5">

        <div class="text-center mb-4">
            <h2 class="fw-bold mb-1">Cadastrar Notas</h2>
            <p class="text-muted small mb-0">Preencha os dados do aluno</p>
        </div>

        <form action="index.php?acao=notasSalvar" method="POST">

            <div class="mb-3">
                <label>Aluno</label>
                <select name="aluno_id" class="form-control" required>
                    <option value="">Selecione um aluno</option>
                    <?php foreach ($alunos as $aluno): ?>
                        <option value="<?= $aluno['id'] ?>">
                            <?= $aluno['nome'] ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="mb-3">
                <label>Bimestre</label>
                <input type="text" name="bimestre" class="form-control" placeholder="Ex: 1º Bimestre" required>
            </div>

            <div class="row g-3 mb-3">

                <div class="col-md-4">
                    <label>Nota 1</label>
                    <input type="number" step="0.01" name="nota1" class="form-control" placeholder="0.00">
                </div>

                <div class="col-md-4">
                    <label>Nota 2</label>
                    <input type="number" step="0.01" name="nota2" class="form-control" placeholder="0.00">
                </div>

                <div class="col-md-4">
                    <label>Nota 3</label>
                    <input type="number" step="0.01" name="nota3" class="form-control" placeholder="0.00">
                </div>

            </div>

            <div class="row g-3 mb-3">

                <div class="col-md-6">
                    <label>Peso</label>
                    <input type="number" step="0.01" name="peso" value="1" class="form-control">
                </div>

                <div class="col-md-6">
                    <label>Faltas</label>
                    <input type="number" name="faltas" value="0" class="form-control">
                </div>

            </div>

            <div class="d-grid mt-4">
                <button class="btn btn-primary btn-lg">Salvar Notas</button>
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