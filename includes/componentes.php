<?php
// Tarjeta de titulo (portada + datos). $acciones=false en la vista de solo lectura.
// Géneros de un título como texto: "Acción, Ciencia ficción"
function generos_texto(array $it): string { return implode(', ', $it['generos']); }

// Clave de un género para filtrar: minúsculas, sin caracteres invisibles y con espacios colapsados.
// Se usa tanto en el <option> del filtro como en data-generos de cada tarjeta, así ambos lados
// salen del MISMO cálculo y el JS solo compara cadenas exactas.
function clave_genero(string $g): string {
    $g = preg_replace('/[\p{Cf}]+/u', '', $g) ?? $g;
    $g = preg_replace('/[\s\x{00A0}]+/u', ' ', $g) ?? $g;
    return mb_strtolower(trim($g));
}

// Portada de un título: recuadro con la inicial y, si hay enlace, la imagen encima.
// Si la imagen no carga, app.js la quita y queda la inicial.
function portada_html(array $it): string {
    $img = '';
    if (!empty($it['portada'])) {
        $img = '<img class="portada-img" src="' . e($it['portada']) . '" alt="Portada de ' . e($it['titulo']) . '"'
             . ' loading="lazy" decoding="async" referrerpolicy="no-referrer">';
    }
    return '<div class="portada portada-' . e($it['tipo']) . '">'
         . '<span class="portada-inicial" aria-hidden="true">' . e(mb_substr($it['titulo'], 0, 1)) . '</span>'
         . $img
         . '<span class="portada-tipo">' . e(TIPO_UNO[$it['tipo']]) . '</span>'
         . '</div>';
}

function tile(array $it, bool $acciones = true): void { ?>
    <article class="tile" data-tipo="<?= e($it['tipo']) ?>" data-nota="<?= (int)$it['nota'] ?>"
             data-generos="<?= e(json_encode(array_values(array_unique(array_map('clave_genero', $it['generos']))), JSON_UNESCAPED_UNICODE)) ?>" data-titulo="<?= e(mb_strtolower($it['titulo'])) ?>">
        <?= portada_html($it) ?>
        <div class="tile-info">
            <h3><?= e($it['titulo']) ?></h3>
            <p class="meta"><?= e($it['anio']) ?> · <?= e(generos_texto($it)) ?></p>
            <?php if (!empty($it['descripcion'])): ?><p class="descripcion"><?= e($it['descripcion']) ?></p><?php endif; ?>
            <?= estrellas((int)$it['nota']) ?>
            <?php if (!empty($it['opinion'])): ?><p class="opinion"><?= e($it['opinion']) ?></p><?php endif; ?>
            <?php if ($acciones): ?>
            <div class="tile-acciones">
                <a href="resena.php?id=<?= (int)$it['id'] ?>">Editar</a>
                <button type="button" class="enlace-peligro" data-abrir-dialogo="dlg-eliminar"
                        data-titulo="<?= e($it['titulo']) ?>" data-id="<?= (int)$it['id'] ?>">Eliminar</button>
            </div>
            <?php endif; ?>
        </div>
    </article>
<?php }

function bloque_resumen(array $r, bool $propio = true): void { ?>
    <section class="resumen">
        <div class="nota-grande">
            <span class="nota-numero"><?= number_format($r['promedio'], 1) ?></span>
            <span class="nota-texto">de 5 es <?= $propio ? 'tu' : 'su' ?> promedio en <?= (int)$r['total'] ?> títulos</span>
        </div>
        <ul class="conteos">
            <?php foreach (TIPOS as $k => $nombre): ?>
            <li><strong><?= (int)$r['por_tipo'][$k] ?></strong> <?= e($nombre) ?></li>
            <?php endforeach; ?>
        </ul>
    </section>
    <section class="dos-col">
        <div>
            <h2><?= $propio ? 'Tus favoritos' : 'Sus favoritos' ?></h2>
            <ol class="top-lista">
                <?php foreach ($r['favoritos'] as $f): ?>
                <li><span class="top-titulo"><?= e($f['titulo']) ?></span>
                    <span class="meta"><?= e(TIPO_UNO[$f['tipo']]) ?>, <?= e($f['anio']) ?></span>
                    <?= estrellas((int)$f['nota']) ?></li>
                <?php endforeach; ?>
            </ol>
        </div>
        <div>
            <h2><?= $propio ? 'Géneros que más repites' : 'Géneros que más repite' ?></h2>
            <?php $max = max($r['generos'] ?: [1]); foreach ($r['generos'] as $g => $n): ?>
            <div class="barra-fila">
                <span><?= e($g) ?></span>
                <div class="barra"><div style="width: <?= round($n / $max * 100) ?>%"></div></div>
                <span class="meta"><?= (int)$n ?></span>
            </div>
            <?php endforeach; ?>
        </div>
    </section>
<?php }
