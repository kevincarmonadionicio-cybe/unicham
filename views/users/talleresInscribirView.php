<!DOCTYPE html>
<html lang="es">
<head>
    <?php require_once('views/template/header.php'); ?>
    <style>
        .page-header-title{display:flex;align-items:center;gap:.75rem;margin-top:1rem;margin-bottom:.5rem}
        .page-header-title .icon-box{background-color:#eef;border-radius:.5rem;width:40px;height:40px;display:grid;place-items:center;font-size:1rem;color:#4b2fff;border:2px solid #4b2fff;font-weight:600}
        .page-header-title h1{margin:0;font-size:1.5rem;font-weight:600}
        .page-header-desc{color:#444;margin-bottom:1rem;font-size:.9rem}

        .card-taller{
            background:#fff;
            border:1px solid #e0e0e0;
            border-radius:8px;
            padding:16px;
            margin-bottom:12px;
            box-shadow:0 2px 6px rgba(0,0,0,.05);
        }
        .card-taller h3{
            margin:0 0 .25rem 0;
            font-size:1rem;
            font-weight:600;
            color:#111;
        }
        .taller-meta{
            font-size:.8rem;
            color:#444;
            line-height:1.3rem;
        }
        .prof-label{
            font-size:.8rem;
            color:#222;
            font-weight:500;
        }
    </style>
</head>
<body class="sb-nav-fixed">

<?php require_once('views/template/Encabezado.php'); ?>

<div id="layoutSidenav">
    <div id="layoutSidenav_nav">
        <nav class="sb-sidenav accordion sb-sidenav-dark" id="sidenavAccordion">
            <?php require_once('views/template/menuLeft.php'); ?>
        </nav>
    </div>

    <div id="layoutSidenav_content">
        <main class="container-fluid px-4">

            <!-- Encabezado -->
            <div class="page-header-title">
                <div class="icon-box">🏫</div>
                <div>
                    <h1>Inscripción a Talleres</h1>
                    <p class="page-header-desc">
                        Selecciona un taller disponible y confirma tu inscripción.
                    </p>
                </div>
            </div>

            <div class="mb-3">
                <a href="index.php?controller=user&method=talleres" class="btn btn-secondary btn-sm">
                    ⬅ Volver a mis talleres
                </a>
            </div>

            <?php if (empty($talleresDisponibles)): ?>
                <div class="alert alert-info">
                    Por ahora no hay talleres disponibles para inscribirte o ya estás inscrito en todos.
                </div>
            <?php else: ?>

                <?php foreach ($talleresDisponibles as $t): ?>
                    <div class="card-taller">

                        <h3><?= htmlspecialchars($t['nombre_taller']) ?></h3>

                        <div class="taller-meta">
                            <div><strong>Horas del taller:</strong> <?= htmlspecialchars($t['horas']) ?> h</div>
                            <div><strong>Lugar:</strong> <?= htmlspecialchars($t['lugar']) ?></div>
                            <div>
                                <strong>Periodo:</strong>
                                <?= htmlspecialchars($t['fecha_inicio']) ?> al
                                <?= htmlspecialchars($t['fecha_fin']) ?>
                            </div>
                            <div class="prof-label">
                                <strong>Instructor:</strong>
                                <?= htmlspecialchars(
                                    trim(
                                        ($t['profesor_nombre'] ?? '') . ' ' .
                                        ($t['profesor_apellido_p'] ?? '') . ' ' .
                                        ($t['profesor_apellido_m'] ?? '')
                                    )
                                ) ?: "N/D" ?>
                            </div>
                        </div>

                        <form
                            class="mt-3"
                            method="POST"
                            action="index.php?controller=user&method=registrarInscripcionTaller"
                        >
                            <input type="hidden" name="id_taller" value="<?= (int)$t['id_taller'] ?>">

                            <button type="submit" class="btn btn-primary btn-sm">
                                ✅ Inscribirme en este taller
                            </button>
                        </form>

                    </div>
                <?php endforeach; ?>

            <?php endif; ?>

        </main>

        <?php require_once('views/template/footer.php'); ?>
    </div>
</div>

<?php require_once('views/template/script.php'); ?>
</body>
</html>
