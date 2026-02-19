<?php
$nombreComp = trim(
    ($profesor['nombre'] ?? '') . ' ' .
    ($profesor['apellido_paterno'] ?? '') . ' ' .
    ($profesor['apellido_materno'] ?? '')
);
$telefono    = $profesor['telefono'] ?? '';
$correoInst  = $profesor['correo_institucional'] ?? '';
$idProfesor  = $profesor['id_profesor'] ?? '';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <?php require_once('views/template/header.php'); ?>
    <style>
        body { background:#f1f1f1; font-family: system-ui, sans-serif; }
        .perfil-wrapper { background:#fff; border-radius:8px; padding:20px; box-shadow:0 8px 24px rgba(0,0,0,.08); max-width:1100px; margin:20px auto; }
        .perfil-header { background:#5900ff; color:#fff; border-radius:6px; padding:16px 20px; display:flex; align-items:center; gap:16px; flex-wrap:wrap; }
        .perfil-avatar { width:70px; height:70px; border-radius:50%; background:#fff; color:#5900ff; font-weight:600; font-size:18px; display:flex; justify-content:center; align-items:center; overflow:hidden; }
        .perfil-maininfo { display:flex; flex-direction:column; color:#fff; }
        .perfil-maininfo .nombre { font-size:18px; font-weight:600; line-height:1.2; }
        .perfil-maininfo .clave { font-size:14px; opacity:.85; }
        .perfil-secciones { display:grid; grid-template-columns:1fr 1fr; gap:16px; margin-top:20px; }
        .perfil-card { border:1px solid #dcdcdc; border-radius:6px; padding:16px; background:#fafafa; }
        .perfil-card h3 { font-size:14px; margin:0 0 10px; font-weight:600; color:#333; display:flex; align-items:center; gap:6px; }
        .perfil-dato { margin-bottom:10px; font-size:14px; color:#444; }
        .perfil-dato label { display:block; font-size:12px; font-weight:600; color:#666; margin-bottom:2px; }
        @media (max-width: 800px) { .perfil-secciones { grid-template-columns:1fr; } }
    </style>
    <title>Perfil del Maestro</title>
</head>
<body>
<?php require_once('views/template/sidebar.php'); ?>
<main style="margin-left:250px; padding:20px;">
    <div class="perfil-wrapper">
        <div class="perfil-header">
            <div class="perfil-avatar">
                <?php $ini = mb_strtoupper(mb_substr($profesor['nombre'] ?? 'M', 0, 1)); echo htmlspecialchars($ini); ?>
            </div>
            <div class="perfil-maininfo">
                <div class="nombre"><?= htmlspecialchars($nombreComp) ?></div>
                <div class="clave">ID Profesor: <?= htmlspecialchars($idProfesor) ?></div>
                <div class="clave">Rol: Docente</div>
            </div>
        </div>

        <div class="perfil-secciones">
            <section class="perfil-card">
                <h3>📞 Contacto</h3>
                <div class="perfil-dato">
                    <label>Correo institucional</label>
                    <div><?= htmlspecialchars($correoInst) ?></div>
                </div>
                <div class="perfil-dato">
                    <label>Teléfono</label>
                    <div><?= htmlspecialchars($telefono) ?></div>
                </div>
            </section>

            <section class="perfil-card">
                <h3>📚 Información académica</h3>
                <div class="perfil-dato">
                    <label>Área</label>
                    <div>Ingeniería en Tecnologías de la Información</div>
                </div>
                <div class="perfil-dato">
                    <label>Materias / Asesorías</label>
                    <div>Luego podemos listarlas desde `carga_academica` y `asesorias` (ambas se relacionan por id_profesor). :contentReference[oaicite:1]{index=1}</div>
                </div>
            </section>
        </div>
    </div>
</main>
</body>
</html>
