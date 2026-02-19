<!DOCTYPE html>
<html lang="es">
<head>
    <?php require_once('views/template/header.php'); ?>
    <style>
        .page-header-title{
            display:flex;
            align-items:center;
            gap:.75rem;
            margin-top:1rem;
            margin-bottom:.5rem
        }
        .page-header-title .icon-box{
            background-color:#eef;
            border-radius:.5rem;
            width:40px;
            height:40px;
            display:grid;
            place-items:center;
            font-size:1rem;
            color:#4b2fff;
            border:2px solid #4b2fff;
            font-weight:600
        }
        .page-header-title h1{
            margin:0;
            font-size:1.8rem;
            font-weight:600
        }
        .page-header-desc{
            color:#444;
            margin-bottom:1rem
        }

        .alumno-strip{
            background-color:#5900ff;
            color:#fff;
            border-radius:6px;
            padding:16px 20px;
            margin-bottom:20px
        }
        .alumno-strip h2{
            margin:0;
            font-weight:600;
            font-size:1.05rem
        }
        .alumno-strip small{
            color:rgba(255,255,255,.9);
            font-size:.9rem
        }

        .resumen-horas{
            display:flex;
            flex-wrap:wrap;
            gap:.5rem;
            margin-bottom:20px;
        }
        .pill{
            background:#fafafa;
            border:1px solid #e6e6e6;
            border-radius:999px;
            padding:.5rem .8rem;
            font-size:.85rem;
            font-weight:500;
        }
        .pill strong{font-weight:600;}

        /* === ESTILO UNIFICADO DE TABLAS (mismo que horario / historial / asesorías) === */
        .card-tabla{
            background:#fff;
            border-radius:8px;
            padding:0;
            box-shadow:0 2px 6px rgba(0,0,0,.06);
        }
        table.unicham-table{
            width:100%;
            border-collapse:collapse;
            font-size:.9rem;
            color:#000;
        }
        table.unicham-table th,
        table.unicham-table td{
            border:1px solid #000;
            padding:.6rem .7rem;
            vertical-align:middle;
        }
        table.unicham-table thead th{
            background:#f6f6f6;
            text-transform:uppercase;
            font-size:.8rem;
            font-weight:700;
            text-align:center;
        }

        .estado-badge{
            display:inline-block;
            border-radius:20px;
            padding:2px 10px;
            font-size:.75rem;
            font-weight:600;
        }
        .estado-Aprobado,
        .estado-Completado{
            background:#e8f8ef;
            color:#147d3f;
            border:1px solid #b6ebc9;
        }
        .estado-Inscrito,
        .estado-Encurso,
        .estado-EnCurso,
        .estado-Activo{
            background:#eef3ff;
            color:#2b4ae0;
            border:1px solid #cfd9ff;
        }
        .estado-Reprobado,
        .estado-Pendiente,
        .estado-Inactivo{
            background:#fdeaea;
            color:#b42318;
            border:1px solid #f6c3bf;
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
                <div class="icon-box">🏋️</div>
                <div>
                    <h1>Talleres / Actividades Complementarias</h1>
                    <p class="page-header-desc">
                        Revisa tus talleres inscritos, tus horas acumuladas y cuánto te falta para completar las 150 horas.
                    </p>
                </div>
            </div>

            <!-- Alumno -->
            <div class="alumno-strip shadow-sm">
                <h2>
                    <?= htmlspecialchars(($perfil['nombre'] ?? 'Alumno').' '.($perfil['apellido_paterno'] ?? '').' '.($perfil['apellido_materno'] ?? '')) ?>
                </h2>
                <small>
                    Matrícula:
                    <strong><?= htmlspecialchars($matricula ?? 'N/D') ?></strong>

                    <?php if (!empty($perfil['nombre_carrera'])): ?>
                        • Programa:
                        <strong><?= htmlspecialchars($perfil['nombre_carrera']) ?></strong>
                    <?php endif; ?>

                    <?php if (!empty($perfil['cuatrimestre'])): ?>
                        • Cuatrimestre:
                        <strong><?= htmlspecialchars($perfil['cuatrimestre']) ?></strong>
                    <?php endif; ?>

                    <?php if (!empty($perfil['id_grupo'])): ?>
                        • Grupo:
                        <strong><?= htmlspecialchars($perfil['id_grupo']) ?></strong>
                    <?php endif; ?>

                    <?php if (!empty($periodoActual['periodo']) && !empty($periodoActual['anio'])): ?>
                        • Periodo actual:
                        <strong><?= htmlspecialchars($periodoActual['periodo'].' '.$periodoActual['anio']) ?></strong>
                    <?php endif; ?>
                </small>
            </div>

            <!-- Resumen horas -->
            <div class="resumen-horas">
                <div class="pill">
                    Horas totales acumuladas:
                    <strong><?= (int)($horasTotalesAcumuladas ?? 0) ?></strong>
                    / <?= (int)($TOTAL_REQUERIDO ?? 150) ?>
                </div>

                <div class="pill">
                    Horas restantes globales:
                    <strong><?= (int)($horasRestantesGlobal ?? 0) ?></strong>
                </div>

                <div class="pill">
                    Horas en este cuatrimestre:
                    <strong><?= (int)($horasEsteCuatri ?? 0) ?></strong>
                    / Máx <?= (int)($MAX_POR_CUATRI ?? 50) ?>h
                </div>

                <div class="pill">
                    Mínimo recomendado por cuatrimestre:
                    <strong><?= (int)($MIN_POR_CUATRI ?? 35) ?>h</strong>
                </div>
            </div>

            <!-- Tabla talleres -->
            <?php if (empty($talleres)): ?>
                <div class="alert alert-info">
                    Aún no estás inscrito en ningún taller.
                </div>
            <?php else: ?>
                <div class="card-tabla">
                    <div class="table-responsive">
                        <table class="unicham-table">
                            <thead>
                            <tr>
                                <th>Taller / Responsable</th>
                                <th>Lugar / Horario</th>
                                <th>Horas acumuladas</th>
                                <th>Estatus</th>
                                <th>Inscrito el</th>
                            </tr>
                            </thead>
                            <tbody>
                            <?php foreach ($talleres as $t): ?>
                                <?php
                                $rawStatus = trim($t['estatus'] ?? 'Pendiente');
                                $estadoCss = 'estado-' . preg_replace('/\s+/', '', $rawStatus);
                                ?>
                                <tr>
                                    <td>
                                        <strong><?= htmlspecialchars($t['nombre_taller'] ?? '') ?></strong><br>
                                        <small><?= htmlspecialchars($t['responsable'] ?? '') ?></small>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars($t['lugar'] ?? '') ?><br>
                                        <small><?= htmlspecialchars($t['horario'] ?? '') ?></small>
                                    </td>

                                    <td style="text-align:center;">
                                        <?= (int)($t['horas_acumuladas'] ?? 0) ?> h
                                    </td>

                                    <td style="text-align:center;">
                                        <span class="estado-badge <?= $estadoCss ?>">
                                            <?= htmlspecialchars($rawStatus) ?>
                                        </span>
                                    </td>

                                    <td style="text-align:center; white-space:nowrap;">
                                        <?= htmlspecialchars($t['fecha_inscripcion'] ?? '') ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            <?php endif; ?>

        </main>

        <?php require_once('views/template/footer.php'); ?>
    </div>
</div>

<?php require_once('views/template/script.php'); ?>
</body>
</html>
