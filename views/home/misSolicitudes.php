<?php
// $base_url se define en header.php
?>

<aside class="perfil-aside">
    <h3>Panel de administración</h3>
    <ul class="perfil-menu">
        <li>
            <a href="<?= $base_url ?>index.php?controller=home&action=perfil">
                <i class="fa-solid fa-id-card"></i> Mi perfil
            </a>
        </li>
        <li class="activo">
            <a href="<?= $base_url ?>index.php?controller=home&action=misSolicitudes">
                <i class="fa-solid fa-file-pen"></i> Mis solicitudes
            </a>
        </li>
        <?php if ($puedeVerVoluntarios): ?>
            <li>
                <a href="<?= $base_url ?>index.php?controller=home&action=miCargo">
                    <i class="fa-solid fa-users"></i> A mi cargo
                </a>
            </li>
        <?php endif; ?>
        <?php if ($puedeEditarRol): ?>
            <li>
                <a href="<?= $base_url ?>index.php?controller=home&action=coordinadores">
                    <i class="fa-solid fa-user-tie"></i> Coordinadores
                </a>
            </li>
        <?php endif; ?>
    </ul>
</aside>

<section class="perfil-contenido" id="perfil-contenido">
    <div class="seccion-contenido activa">
        <h2>Mis Solicitudes</h2>
        <p class="seccion-descripcion">Aquí verás tus solicitudes de trámites pendientes y completadas.</p>

        <div class="mensaje-vacio">
            <i class="fa-solid fa-inbox"></i>
            <p>No tienes solicitudes registradas actualmente.</p>
            <?php if ($puedeEditarRol): ?>
                <a href="<?= $base_url ?>index.php?controller=home&action=tramites" class="btn-principal">
                    <i class="fa-solid fa-plus"></i> Nueva solicitud
                </a>
            <?php endif; ?>
        </div>

        <!-- TODO: Implementar listado de solicitudes cuando se tenga el modelo -->
    </div>
</section>