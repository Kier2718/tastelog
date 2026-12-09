<?php
// Gestión de usuarios y roles (solo administrador)
require_once __DIR__ . '/includes/seguridad.php';
require_once __DIR__ . '/includes/conexion.php';
exigirRol($pdo, ['administrador']);
$titulo = 'Usuarios'; $pagina = 'usuarios'; $nav_modo = 'app';

$usuarios = $pdo->query('SELECT id, nombre, correo, rol, estado, creado_en FROM usuarios ORDER BY id')->fetchAll();
$yo = (int)$_SESSION['usuario_id'];
include 'includes/header.php';
?>
<div class="pagina-cab">
    <div>
        <h1>Usuarios</h1>
        <p><?= count($usuarios) ?> cuentas registradas. Cambia el rol o desactiva una cuenta.</p>
    </div>
</div>

<div class="tabla-envoltorio">
<table class="tabla">
    <thead><tr><th>Nombre</th><th>Correo</th><th>Rol</th><th>Estado</th><th>Registro</th><th></th></tr></thead>
    <tbody>
    <?php foreach ($usuarios as $u): $es_yo = (int)$u['id'] === $yo; ?>
        <tr>
            <td><?= e($u['nombre']) ?><?= $es_yo ? ' <span class="meta">(tú)</span>' : '' ?></td>
            <td><?= e($u['correo']) ?></td>
            <td>
                <form id="f-<?= (int)$u['id'] ?>" method="post" action="actualizar_usuario.php">
                    <input type="hidden" name="csrf" value="<?= e(tokenCsrf()) ?>">
                    <input type="hidden" name="id" value="<?= (int)$u['id'] ?>">
                </form>
                <select name="rol" form="f-<?= (int)$u['id'] ?>" aria-label="Rol de <?= e($u['nombre']) ?>"<?= $es_yo ? ' disabled' : '' ?>>
                    <?php foreach (ROLES_VALIDOS as $r): ?>
                    <option value="<?= $r ?>"<?= $u['rol'] === $r ? ' selected' : '' ?>><?= e(ucfirst($r)) ?></option>
                    <?php endforeach; ?>
                </select>
            </td>
            <td>
                <select name="estado" form="f-<?= (int)$u['id'] ?>" aria-label="Estado de <?= e($u['nombre']) ?>"<?= $es_yo ? ' disabled' : '' ?>>
                    <option value="1"<?= (int)$u['estado'] === 1 ? ' selected' : '' ?>>Activo</option>
                    <option value="0"<?= (int)$u['estado'] === 0 ? ' selected' : '' ?>>Desactivado</option>
                </select>
            </td>
            <td class="meta"><?= e(date('d/m/Y', strtotime($u['creado_en']))) ?></td>
            <td><?php if (!$es_yo): ?><button class="boton boton-chico" type="submit" form="f-<?= (int)$u['id'] ?>">Guardar</button><?php endif; ?></td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
</div>
<?php include 'includes/footer.php'; ?>
