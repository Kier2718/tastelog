<?php
// Exporta las reseñas del usuario en sesión: exportar.php?formato=json | pdf
//  - json: descarga un archivo .json.
//  - pdf:  página lista para imprimir; abre el diálogo de impresión del navegador ("Guardar como PDF").
require_once __DIR__ . '/includes/seguridad.php';
require_once __DIR__ . '/includes/conexion.php';
require_once __DIR__ . '/includes/consultas.php';
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/componentes.php';
exigirRol($pdo, ['administrador', 'usuario']);

$formato = $_GET['formato'] ?? '';
if (!in_array($formato, ['json', 'pdf'], true)) { http_response_code(400); exit('Formato no válido'); }

$uid = (int)$_SESSION['usuario_id'];
$items = items_usuario($pdo, $uid);
$s = $pdo->prepare('SELECT nombre FROM usuarios WHERE id = ?');
$s->execute([$uid]);
$nombre = (string)$s->fetchColumn();
$hoy = date('Y-m-d');
header('Cache-Control: no-store');

if ($formato === 'json') {
    $datos = [
        'usuario'    => $nombre,
        'exportado'  => $hoy,
        'total'      => count($items),
        'resenas'    => array_map(fn($it) => [
            'titulo'   => $it['titulo'],
            'tipo'     => $it['tipo'],
            'anio'     => $it['anio'],
            'generos'  => $it['generos'],
            'nota'     => $it['nota'],
            'fecha'    => $it['fecha'],
            'opinion'  => $it['opinion'],
        ], $items),
    ];
    header('Content-Type: application/json; charset=UTF-8');
    header('Content-Disposition: attachment; filename="tastelog-' . $hoy . '.json"');
    echo json_encode($datos, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT);
    exit;
}

// PDF (vista de impresión)
$r = resumen($items);
header('Content-Type: text/html; charset=UTF-8');
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>TasteLog - <?= e($nombre) ?> - <?= e($hoy) ?></title>
<style>
    body { font: 14px/1.5 system-ui, sans-serif; color: #111; max-width: 780px; margin: 2rem auto; padding: 0 1rem; }
    h1 { margin: 0 0 .25rem; } .meta { color: #555; margin: 0 0 1.5rem; }
    table { width: 100%; border-collapse: collapse; }
    th, td { text-align: left; padding: .45rem .5rem; border-bottom: 1px solid #ccc; vertical-align: top; }
    th { border-bottom: 2px solid #111; } tr { break-inside: avoid; }
    .op { color: #444; font-size: 13px; margin-top: .2rem; }
    button { font: inherit; padding: .5rem 1rem; margin-bottom: 1rem; cursor: pointer; }
    @media print { button { display: none; } body { margin: 0; max-width: none; } }
</style>
</head>
<body>
<button type="button" onclick="window.print()">Imprimir / Guardar como PDF</button>
<h1>Lista de <?= e($nombre) ?></h1>
<p class="meta"><?= (int)$r['total'] ?> títulos · promedio <?= number_format($r['promedio'], 1) ?> de 5 · exportado el <?= e($hoy) ?></p>
<?php if (!$items): ?>
<p>Tu lista está vacía.</p>
<?php else: ?>
<table>
    <thead><tr><th>Título</th><th>Tipo</th><th>Año</th><th>Nota</th><th>Fecha</th></tr></thead>
    <tbody>
    <?php foreach ($items as $it): ?>
        <tr>
            <td><strong><?= e($it['titulo']) ?></strong>
                <div class="op"><?= e(generos_texto($it)) ?></div>
                <?php if ($it['opinion'] !== ''): ?><div class="op"><?= e($it['opinion']) ?></div><?php endif; ?></td>
            <td><?= e(TIPO_UNO[$it['tipo']] ?? $it['tipo']) ?></td>
            <td><?= e($it['anio']) ?></td>
            <td><?= (int)$it['nota'] ?>/5</td>
            <td><?= e($it['fecha']) ?></td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
<?php endif; ?>
<script>window.addEventListener('load', () => setTimeout(() => window.print(), 300));</script>
</body>
</html>
