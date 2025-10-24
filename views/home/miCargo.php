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
        <li>
            <a href="<?= $base_url ?>index.php?controller=home&action=misSolicitudes">
                <i class="fa-solid fa-file-pen"></i> Mis solicitudes
            </a>
        </li>
        <?php if ($puedeVerVoluntarios): ?>
            <li class="activo">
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
        <h2>Voluntarios a mi Cargo</h2>
        <p class="seccion-descripcion">Delegación: <strong><?= htmlspecialchars($datosCoordinador['DelegacionNombre'] ?? 'No asignada') ?></strong></p>

        <?php if (empty($voluntariosCargo)): ?>
            <div class="mensaje-vacio">
                <i class="fa-solid fa-users-slash"></i>
                <p>No hay voluntarios asignados a tu delegación actualmente.</p>
            </div>
        <?php else: ?>
            <div class="tabla-container">
                <table class="tabla-voluntarios">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nombre completo</th>
                            <th>Email</th>
                            <th>Teléfono</th>
                            <th>Área</th>
                            <th>Rol</th>
                            <th>Estatus</th>
                            <th>Fecha registro</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($voluntariosCargo as $vol): ?>
                            <tr>
                                <td><?= htmlspecialchars($vol['VoluntarioID']) ?></td>
                                <td><?= htmlspecialchars(trim(($vol['Nombres'] ?? '') . ' ' . ($vol['ApellidoPaterno'] ?? '') . ' ' . ($vol['ApellidoMaterno'] ?? ''))) ?></td>
                                <td><?= htmlspecialchars($vol['Email'] ?? 'N/A') ?></td>
                                <td><?= htmlspecialchars($vol['TelefonoCelular'] ?? 'N/A') ?></td>
                                <td><?= htmlspecialchars($vol['AreaNombre'] ?? 'Sin área') ?></td>
                                <td><span class="badge-rol"><?= htmlspecialchars($vol['RolNombre'] ?? 'Voluntario') ?></span></td>
                                <td><span class="badge-estatus estatus-<?= strtolower($vol['EstatusNombre'] ?? 'inactivo') ?>"><?= htmlspecialchars($vol['EstatusNombre'] ?? 'Inactivo') ?></span></td>
                                <td><?= isset($vol['FechaRegistro']) ? date('d/m/Y', strtotime($vol['FechaRegistro'])) : 'N/A' ?></td>
                                <td>
                                    <button class="btn-accion btn-ver" onclick="verDetallesVoluntario(<?= $vol['VoluntarioID'] ?>)" title="Ver detalles">
                                        <i class="fa-solid fa-eye"></i>
                                    </button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <div class="tabla-info">
                <p>Total de voluntarios: <strong><?= count($voluntariosCargo) ?></strong></p>
            </div>
        <?php endif; ?>
    </div>
</section>

<!-- Modal para ver detalles del voluntario -->
<div id="modal-detalles" class="modal">
    <div class="modal-content modal-grande">
        <span class="cerrar-modal" onclick="cerrarModalDetalles()">&times;</span>
        <h2 id="modal-titulo-detalles">Detalles del Voluntario</h2>
        <div id="contenido-detalles" class="loading">
            <i class="fa-solid fa-spinner fa-spin"></i>
            <p>Cargando información...</p>
        </div>
    </div>
</div>

<script>
    function verDetallesVoluntario(voluntarioID) {
        const modal = document.getElementById('modal-detalles');
        const contenido = document.getElementById('contenido-detalles');

        // Mostrar modal con loading usando clase CSS
        modal.classList.add('modal-activo');
        contenido.innerHTML = '<div class="loading"><i class="fa-solid fa-spinner fa-spin"></i><p>Cargando información...</p></div>';

        // Hacer petición AJAX
        fetch(`<?= $base_url ?>controllers/voluntarioAjaxController.php?action=obtenerDetalles&id=${voluntarioID}`)
            .then(response => {
                // Si la respuesta no es OK, intentamos obtener el error del JSON
                if (!response.ok) {
                    return response.json().then(errorData => {
                        throw new Error(errorData.error || `HTTP error! status: ${response.status}`);
                    }).catch(() => {
                        throw new Error(`HTTP error! status: ${response.status}`);
                    });
                }
                return response.json();
            })
            .then(data => {
                if (data.success) {
                    mostrarDetallesVoluntario(data.datos);
                } else {
                    contenido.innerHTML = `<div class="error-mensaje"><i class="fa-solid fa-exclamation-circle"></i><p>${data.error || 'Error al cargar los datos'}</p></div>`;
                }
            })
            .catch(error => {
                console.error('Error:', error);
                contenido.innerHTML = `<div class="error-mensaje"><i class="fa-solid fa-exclamation-circle"></i><p>Error: ${error.message}</p></div>`;
            });
    }

    function mostrarDetallesVoluntario(datos) {
        const contenido = document.getElementById('contenido-detalles');
        const nombreCompleto = `${datos.Nombres || ''} ${datos.ApellidoPaterno || ''} ${datos.ApellidoMaterno || ''}`.trim();

        contenido.innerHTML = `
            <div class="detalles-voluntario">
                <!-- Información Personal -->
                <div class="perfil-card">
                    <div class="card-header">
                        <h3><i class="fa-solid fa-user"></i> Información Personal</h3>
                    </div>
                    <div class="card-body">
                        <div class="info-grid">
                            <div class="info-item">
                                <label>Nombre completo:</label>
                                <span>${nombreCompleto}</span>
                            </div>
                            <div class="info-item">
                                <label>CURP:</label>
                                <span>${datos.CURP || 'No especificado'}</span>
                            </div>
                            <div class="info-item">
                                <label>Fecha de nacimiento:</label>
                                <span>${datos.FechaNacimiento ? new Date(datos.FechaNacimiento).toLocaleDateString('es-MX') : 'No especificado'}</span>
                            </div>
                            <div class="info-item">
                                <label>Sexo:</label>
                                <span>${datos.Sexo === 'M' ? 'Masculino' : datos.Sexo === 'F' ? 'Femenino' : 'No especificado'}</span>
                            </div>
                            <div class="info-item">
                                <label>Estado civil:</label>
                                <span>${datos.EstadoCivilNombre || 'No especificado'}</span>
                            </div>
                            <div class="info-item">
                                <label>Nacionalidad:</label>
                                <span>${datos.Nacionalidad || 'No especificado'}</span>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Información de Contacto -->
                <div class="perfil-card">
                    <div class="card-header">
                        <h3><i class="fa-solid fa-address-book"></i> Información de Contacto</h3>
                    </div>
                    <div class="card-body">
                        <div class="info-grid">
                            <div class="info-item">
                                <label>Email:</label>
                                <span>${datos.Email || 'No especificado'}</span>
                            </div>
                            <div class="info-item">
                                <label>Teléfono celular:</label>
                                <span>${datos.TelefonoCelular || 'No especificado'}</span>
                            </div>
                            <div class="info-item">
                                <label>Teléfono particular:</label>
                                <span>${datos.TelefonoParticular || 'No especificado'}</span>
                            </div>
                            <div class="info-item">
                                <label>Teléfono de trabajo:</label>
                                <span>${datos.TelefonoTrabajo || 'No especificado'}</span>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Información Médica -->
                <div class="perfil-card">
                    <div class="card-header">
                        <h3><i class="fa-solid fa-heart-pulse"></i> Información Médica</h3>
                    </div>
                    <div class="card-body">
                        <div class="info-grid">
                            <div class="info-item">
                                <label>Grupo sanguíneo:</label>
                                <span>${datos.GrupoSanguineoNombre || 'No especificado'}</span>
                            </div>
                            <div class="info-item info-full">
                                <label>Enfermedades:</label>
                                <span>${datos.Enfermedades || 'Ninguna'}</span>
                            </div>
                            <div class="info-item info-full">
                                <label>Alergias:</label>
                                <span>${datos.Alergias || 'Ninguna'}</span>
                            </div>
                            <div class="info-item info-full">
                                <label>Capacidades diferentes:</label>
                                <span>${datos.CapacidadesDiferentes || 'Ninguna'}</span>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Información del Sistema -->
                <div class="perfil-card">
                    <div class="card-header">
                        <h3><i class="fa-solid fa-database"></i> Datos del Sistema</h3>
                    </div>
                    <div class="card-body">
                        <div class="info-grid">
                            <div class="info-item">
                                <label>Área:</label>
                                <span>${datos.AreaNombre || 'No asignada'}</span>
                            </div>
                            <div class="info-item">
                                <label>Delegación:</label>
                                <span>${datos.DelegacionNombre || 'No asignada'}</span>
                            </div>
                            <div class="info-item">
                                <label>Rol:</label>
                                <span class="badge-rol">${datos.RolNombre || 'Voluntario'}</span>
                            </div>
                            <div class="info-item">
                                <label>Estatus:</label>
                                <span class="badge-estatus estatus-${(datos.EstatusNombre || 'inactivo').toLowerCase()}">${datos.EstatusNombre || 'Inactivo'}</span>
                            </div>
                            <div class="info-item">
                                <label>Fecha de registro:</label>
                                <span>${datos.FechaRegistro ? new Date(datos.FechaRegistro).toLocaleDateString('es-MX') : 'No especificado'}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        `;
    }

    function cerrarModalDetalles() {
        document.getElementById('modal-detalles').classList.remove('modal-activo');
    }

    // Cerrar modal al hacer clic fuera - usando addEventListener para no sobrescribir otros eventos
    document.addEventListener('DOMContentLoaded', function() {
        const modalDetalles = document.getElementById('modal-detalles');
        if (modalDetalles) {
            modalDetalles.addEventListener('click', function(event) {
                if (event.target === modalDetalles) {
                    cerrarModalDetalles();
                }
            });
        }
    });
</script>