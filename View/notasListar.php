<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <title>Notas dos Alunos</title>
    <link href="src/css/style.css" rel="stylesheet">
</head>
<body>

<?php include 'src/navbar.php'; ?>

<div class="container py-5">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold mb-0">Notas dos Alunos</h2>

        <a href="index.php?acao=notasCadastrar" class="btn btn-primary">
            <i class="bi bi-plus-lg"></i> Nova Nota
        </a>
    </div>

    <div class="row g-3 mb-4 text-center">

        <div class="col-md-3">
            <div class="card kpi-card">
                <div class="card-body">
                    <small>Total</small>
                    <h3><?= $resumo['total_lancamentos'] ?></h3>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card kpi-card">
                <div class="card-body">
                    <small>Maior Média</small>
                    <h3><?= number_format($resumo['maior_media'], 2) ?></h3>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card kpi-card">
                <div class="card-body">
                    <small>Menor Média</small>
                    <h3><?= number_format($resumo['menor_media'], 2) ?></h3>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card kpi-card">
                <div class="card-body">
                    <small>Média Geral</small>
                    <h3><?= number_format($resumo['media_geral'], 2) ?></h3>
                </div>
            </div>
        </div>

    </div>

    <div class="table-container p-3">

        <table class="table align-middle text-center">

            <thead class="table-light">
                <tr>
                    <th>Aluno</th>
                    <th>Bimestre</th>
                    <th>N1</th>
                    <th>N2</th>
                    <th>N3</th>
                    <th>Soma</th>
                    <th>Média</th>
                    <th>Ponderada</th>
                    <th>Faltas</th>
                    <th>Situação</th>
                    <th>Ações</th>
                </tr>
            </thead>

            <tbody>
               <?php foreach ($resultadoData as $nota): 

                    $media = (float) $nota['media_simples'];
                    $faltas = (int) $nota['faltas'];

                    if ($faltas > 10) {
                        $situacao = "Reprovado por Falta";
                        $badge = "bg-danger";

                    } elseif ($media >= 7) {
                        $situacao = "Aprovado";
                        $badge = "bg-success";

                    } elseif ($media >= 5) {
                        $situacao = "Recuperação";
                        $badge = "bg-warning text-dark";

                    } else {
                        $situacao = "Reprovado por Nota";
                        $badge = "bg-danger";
                    }

                ?>

                <tr>
                    <td class="fw-semibold"><?= $nota['nome'] ?></td>
                    <td><?= $nota['bimestre'] ?></td>
                    <td><?= $nota['nota1'] ?></td>
                    <td><?= $nota['nota2'] ?></td>
                    <td><?= $nota['nota3'] ?></td>
                    <td><?= number_format($nota['soma_notas'], 2) ?></td>
                    <td><?= number_format($nota['media_simples'], 2) ?></td>
                    <td><?= number_format($nota['media_ponderada'], 2) ?></td>
                    <td><?= $nota['faltas'] ?></td>

                    <td>
                        <span class="badge <?= $badge ?>">
                            <?= $situacao ?>
                        </span>
                    </td>

                    <td>
                        <a href="index.php?acao=notasEditar&id=<?= $nota['id'] ?>" 
                           class="btn btn-sm btn-outline-primary me-1">
                            <i class="bi bi-pencil"></i>
                        </a>

                        <a href="index.php?acao=notasDeletar&id=<?= $nota['id'] ?>"
                           class="btn btn-sm btn-outline-danger"
                           onclick="return confirm('Deseja realmente excluir?')">
                            <i class="bi bi-trash"></i>
                        </a>
                    </td>

                </tr>

                <?php endforeach; ?>
            </tbody>

        </table>

        <div class="text-center mt-3">
            <a href="index.php" class="text-muted text-decoration-none small">
                ← Voltar
            </a>
        </div>

    </div>

</div>

<?php include 'src/footer.php'; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>