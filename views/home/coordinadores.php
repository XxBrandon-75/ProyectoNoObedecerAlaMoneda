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
            <li>
                <a href="<?= $base_url ?>index.php?controller=home&action=miCargo">
                    <i class="fa-solid fa-users"></i> A mi cargo
                </a>
            </li>
        <?php endif; ?>
        <?php if ($puedeEditarRol): ?>
            <li class="activo">
                <a href="<?= $base_url ?>index.php?controller=home&action=coordinadores">
                    <i class="fa-solid fa-user-tie"></i> Coordinadores
                </a>
            </li>
        <?php endif; ?>
    </ul>
</aside>

<section class="perfil-contenido" id="perfil-contenido">
    <div class="seccion-contenido activa">
        <h2>Gestión de Coordinadores</h2>
        <p class="seccion-descripcion">Listado de todos los coordinadores del sistema.</p>

        <?php if (empty($coordinadores)): ?>
            <div class="mensaje-vacio">
                <i class="fa-solid fa-user-tie-slash"></i>
                <p>No hay coordinadores registrados actualmente.</p>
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
                            <th>Delegación</th>
                            <th>Rol</th>
                            <th>Estatus</th>
                            <th>Fecha registro</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($coordinadores as $coord): ?>
                            <tr>
                                <td><?= htmlspecialchars($coord['VoluntarioID']) ?></td>
                                <td><?= htmlspecialchars(trim(($coord['Nombres'] ?? '') . ' ' . ($coord['ApellidoPaterno'] ?? '') . ' ' . ($coord['ApellidoMaterno'] ?? ''))) ?></td>
                                <td><?= htmlspecialchars($coord['Email'] ?? 'N/A') ?></td>
                                <td><?= htmlspecialchars($coord['TelefonoCelular'] ?? 'N/A') ?></td>
                                <td><?= htmlspecialchars($coord['AreaNombre'] ?? 'Sin área') ?></td>
                                <td><?= htmlspecialchars($coord['DelegacionNombre'] ?? 'Sin delegación') ?></td>
                                <td><span class="badge-rol badge-coordinador"><?= htmlspecialchars($coord['RolNombre'] ?? 'Coordinador') ?></span></td>
                                <td><span class="badge-estatus estatus-<?= strtolower($coord['EstatusNombre'] ?? 'inactivo') ?>"><?= htmlspecialchars($coord['EstatusNombre'] ?? 'Inactivo') ?></span></td>
                                <td><?= isset($coord['FechaRegistro']) ? date('d/m/Y', strtotime($coord['FechaRegistro'])) : 'N/A' ?></td>
                                <td>
                                    <button class="btn-accion btn-ver" onclick="verDetallesCoordinador(<?= $coord['VoluntarioID'] ?>)" title="Ver detalles">
                                        <i class="fa-solid fa-eye"></i>
                                    </button>
                                    <button class="btn-accion btn-editar" onclick="editarCoordinador(<?= $coord['VoluntarioID'] ?>)" title="Editar">
                                        <i class="fa-solid fa-pen"></i>
                                    </button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <div class="tabla-info">
                <p>Total de coordinadores: <strong><?= count($coordinadores) ?></strong></p>
            </div>
        <?php endif; ?>
    </div>
</section>

<!-- Modal para ver/editar detalles del coordinador -->
<div id="modal-detalles" class="modal">
    <div class="modal-content modal-grande">
        <span class="cerrar-modal" onclick="cerrarModalDetalles()">&times;</span>
        <h2 id="modal-titulo-detalles">Detalles del Coordinador</h2>
        <div id="contenido-detalles" class="loading">
            <i class="fa-solid fa-spinner fa-spin"></i>
            <p>Cargando información...</p>
        </div>
    </div>
</div>

<script>
    function verDetallesCoordinador(coordinadorID) {
        const modal = document.getElementById('modal-detalles');
        const contenido = document.getElementById('contenido-detalles');

        // Mostrar modal con loading usando clase CSS
        modal.classList.add('modal-activo');
        contenido.innerHTML = '<div class="loading"><i class="fa-solid fa-spinner fa-spin"></i><p>Cargando información...</p></div>';

        // Hacer petición AJAX
        fetch(`<?= $base_url ?>controllers/voluntarioAjaxController.php?action=obtenerDetalles&id=${coordinadorID}`)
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
                    mostrarDetallesCoordinador(data.datos);
                } else {
                    contenido.innerHTML = `<div class="error-mensaje"><i class="fa-solid fa-exclamation-circle"></i><p>${data.error || 'Error al cargar los datos'}</p></div>`;
                }
            })
            .catch(error => {
                console.error('Error:', error);
                contenido.innerHTML = `<div class="error-mensaje"><i class="fa-solid fa-exclamation-circle"></i><p>Error: ${error.message}</p></div>`;
            });
    }

    function mostrarDetallesCoordinador(datos) {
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
                
                <!-- Información Académica/Profesional -->
                <div class="perfil-card">
                    <div class="card-header">
                        <h3><i class="fa-solid fa-graduation-cap"></i> Información Académica/Profesional</h3>
                    </div>
                    <div class="card-body">
                        <div class="info-grid">
                            <div class="info-item">
                                <label>Grado de estudios:</label>
                                <span>${datos.GradoEstudios || 'No especificado'}</span>
                            </div>
                            <div class="info-item">
                                <label>Profesión:</label>
                                <span>${datos.Profesion || 'No especificado'}</span>
                            </div>
                            <div class="info-item">
                                <label>Ocupación actual:</label>
                                <span>${datos.OcupacionActual || 'No especificado'}</span>
                            </div>
                            <div class="info-item">
                                <label>Empresa:</label>
                                <span>${datos.EmpresaLabora || 'No especificado'}</span>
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
                                <span class="badge-rol badge-coordinador">${datos.RolNombre || 'Coordinador'}</span>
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

    function editarCoordinador(coordinadorID) {
        // Reutilizamos la función de ver detalles pero agregamos botones de edición
        verDetallesCoordinador(coordinadorID);

        // Cambiar el título del modal
        setTimeout(() => {
            document.getElementById('modal-titulo-detalles').innerHTML = 'Editar Coordinador';

            // Agregar botones de edición al final del contenido
            const contenido = document.getElementById('contenido-detalles');
            const botonesEdicion = document.createElement('div');
            botonesEdicion.className = 'botones-edicion-modal';
            botonesEdicion.innerHTML = `
                <button class="btn-cancelar" onclick="verDetallesCoordinador(${coordinadorID})">
                    <i class="fa-solid fa-eye"></i> Volver a vista
                </button>
                <button class="btn-guardar" onclick="alert('Funcionalidad de guardado en desarrollo')">
                    <i class="fa-solid fa-save"></i> Guardar cambios
                </button>
            `;
            contenido.appendChild(botonesEdicion);

            // Hacer los campos editables
            const infoItems = contenido.querySelectorAll('.info-item span');
            infoItems.forEach(span => {
                const label = span.previousElementSibling.textContent;
                // Solo hacemos editables ciertos campos
                const camposEditables = ['Teléfono celular:', 'Teléfono particular:', 'Teléfono de trabajo:', 'Ocupación actual:', 'Empresa:'];

                if (camposEditables.some(campo => label.includes(campo))) {
                    const valorActual = span.textContent;
                    span.innerHTML = `<input type="text" value="${valorActual}" class="input-edicion" />`;
                }
            });
        }, 500); // Esperamos a que se carguen los datos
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