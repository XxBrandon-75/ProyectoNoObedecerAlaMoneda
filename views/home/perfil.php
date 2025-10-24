<?php
// Campos que TODOS pueden editar
$camposEditablesTodos = [
  'TelefonoCelular',
  'TelefonoParticular',
  'TelefonoTrabajo',
  'OcupacionActual',
  'EmpresaLabora',
  'Enfermedades',
  'Alergias',
  'autodescripcion'
];

// Campos que SOLO admin puede editar
$camposSoloAdmin = [
  'Nombres',
  'ApellidoPaterno',
  'ApellidoMaterno',
  'Email',
  'CURP',
  'FechaNacimiento',
  'Sexo',
  'EstadoCivilID',
  'GrupoSanguineoID',
  'AreaID',
  'DelegacionID',
  'RolID'
];

// Campos que NUNCA se editan (solo lectura)
$camposSoloLectura = [
  'VoluntarioID',
  'FechaRegistro',
  'LugarNacimientoID',
  'Nacionalidad'
];
?>

<aside class="perfil-aside">
  <h3>Panel de administración</h3>
  <ul class="perfil-menu">
    <li class="activo">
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
      <li>
        <a href="<?= $base_url ?>index.php?controller=home&action=coordinadores">
          <i class="fa-solid fa-user-tie"></i> Coordinadores
        </a>
      </li>
    <?php endif; ?>
  </ul>
</aside>

<section class="perfil-contenido" id="perfil-contenido">

  <!-- SECCIÓN: MI PERFIL -->
  <div class="seccion-contenido activa" id="seccion-mi-perfil">
    <h2>Mi Perfil</h2>

    <!-- Información Personal -->
    <div class="perfil-card">
      <div class="card-header">
        <h3><i class="fa-solid fa-user"></i> Información Personal</h3>
        <button class="btn-editar" onclick="editarSeccion('personal')">
          <i class="fa-solid fa-pen"></i> Editar
        </button>
      </div>
      <div class="card-body">
        <div class="info-grid">
          <div class="info-item">
            <label>Nombre completo:</label>
            <span><?php echo htmlspecialchars(($datosUsuario['Nombres'] ?? '') . ' ' . ($datosUsuario['ApellidoPaterno'] ?? '') . ' ' . ($datosUsuario['ApellidoMaterno'] ?? '')); ?></span>
          </div>
          <div class="info-item">
            <label>CURP:</label>
            <span><?php echo htmlspecialchars($datosUsuario['CURP'] ?? 'No especificado'); ?></span>
          </div>
          <div class="info-item">
            <label>Fecha de nacimiento:</label>
            <span><?php echo isset($datosUsuario['FechaNacimiento']) ? date('d/m/Y', strtotime($datosUsuario['FechaNacimiento'])) : 'No especificado'; ?></span>
          </div>
          <div class="info-item">
            <label>Sexo:</label>
            <span><?php echo isset($datosUsuario['Sexo']) ? ($datosUsuario['Sexo'] == 'M' ? 'Masculino' : 'Femenino') : 'No especificado'; ?></span>
          </div>
          <div class="info-item">
            <label>Estado civil:</label>
            <span><?php echo htmlspecialchars($datosUsuario['EstadoCivilNombre'] ?? 'No especificado'); ?></span>
          </div>
          <div class="info-item">
            <label>Grupo sanguíneo:</label>
            <span><?php echo htmlspecialchars($datosUsuario['GrupoSanguineoNombre'] ?? 'No especificado'); ?></span>
          </div>
        </div>
      </div>
    </div>

    <!-- Información de Contacto -->
    <div class="perfil-card">
      <div class="card-header">
        <h3><i class="fa-solid fa-phone"></i> Información de Contacto</h3>
        <button class="btn-editar" onclick="editarSeccion('contacto')">
          <i class="fa-solid fa-pen"></i> Editar
        </button>
      </div>
      <div class="card-body">
        <div class="info-grid">
          <div class="info-item">
            <label>Email:</label>
            <span><?php echo htmlspecialchars($datosUsuario['Email'] ?? 'No especificado'); ?></span>
          </div>
          <div class="info-item">
            <label>Teléfono celular:</label>
            <span class="editable" data-campo="TelefonoCelular"><?php echo htmlspecialchars($datosUsuario['TelefonoCelular'] ?? 'No especificado'); ?></span>
          </div>
          <div class="info-item">
            <label>Teléfono particular:</label>
            <span class="editable" data-campo="TelefonoParticular"><?php echo htmlspecialchars($datosUsuario['TelefonoParticular'] ?? 'No especificado'); ?></span>
          </div>
          <div class="info-item">
            <label>Teléfono de trabajo:</label>
            <span class="editable" data-campo="TelefonoTrabajo"><?php echo htmlspecialchars($datosUsuario['TelefonoTrabajo'] ?? 'No especificado'); ?></span>
          </div>
        </div>
      </div>
    </div>

    <!-- Dirección - COMENTADO: Los datos de dirección están en otra tabla
    <div class="perfil-card">
      <div class="card-header">
        <h3><i class="fa-solid fa-location-dot"></i> Dirección</h3>
        <button class="btn-editar" onclick="editarSeccion('direccion')">
          <i class="fa-solid fa-pen"></i> Editar
        </button>
      </div>
      <div class="card-body">
        <div class="info-grid">
          <div class="info-item">
            <label>Lugar de nacimiento:</label>
            <span><?php echo htmlspecialchars($datosUsuario['LugarNacimiento'] ?? 'No especificado'); ?></span>
          </div>
          <div class="info-item">
            <label>Nacionalidad:</label>
            <span><?php echo htmlspecialchars($datosUsuario['Nacionalidad'] ?? 'No especificado'); ?></span>
          </div>
        </div>
      </div>
    </div>
    -->

    <!-- Información Profesional -->
    <div class="perfil-card">
      <div class="card-header">
        <h3><i class="fa-solid fa-briefcase"></i> Información Profesional</h3>
        <button class="btn-editar" onclick="editarSeccion('profesional')">
          <i class="fa-solid fa-pen"></i> Editar
        </button>
      </div>
      <div class="card-body">
        <div class="info-grid">
          <div class="info-item">
            <label>Grado de estudios:</label>
            <span><?php echo htmlspecialchars($datosUsuario['GradoEstudios'] ?? 'No especificado'); ?></span>
          </div>
          <div class="info-item">
            <label>Profesión:</label>
            <span><?php echo htmlspecialchars($datosUsuario['Profesion'] ?? 'No especificado'); ?></span>
          </div>
          <div class="info-item">
            <label>Ocupación actual:</label>
            <span class="editable" data-campo="OcupacionActual"><?php echo htmlspecialchars($datosUsuario['OcupacionActual'] ?? 'No especificado'); ?></span>
          </div>
          <div class="info-item">
            <label>Empresa:</label>
            <span class="editable" data-campo="EmpresaLabora"><?php echo htmlspecialchars($datosUsuario['EmpresaLabora'] ?? 'No especificado'); ?></span>
          </div>
        </div>
      </div>
    </div>

    <!-- Información Médica -->
    <div class="perfil-card">
      <div class="card-header">
        <h3><i class="fa-solid fa-notes-medical"></i> Información Médica</h3>
        <button class="btn-editar" onclick="editarSeccion('medica')">
          <i class="fa-solid fa-pen"></i> Editar
        </button>
      </div>
      <div class="card-body">
        <div class="info-grid">
          <div class="info-item full-width">
            <label>Enfermedades:</label>
            <span class="editable" data-campo="Enfermedades"><?php echo htmlspecialchars($datosUsuario['Enfermedades'] ?? 'Ninguna'); ?></span>
          </div>
          <div class="info-item full-width">
            <label>Alergias:</label>
            <span class="editable" data-campo="Alergias"><?php echo htmlspecialchars($datosUsuario['Alergias'] ?? 'Ninguna'); ?></span>
          </div>
        </div>
      </div>
    </div>

    <!-- Información de Voluntariado -->
    <div class="perfil-card">
      <div class="card-header">
        <h3><i class="fa-solid fa-hands-helping"></i> Información de Voluntariado</h3>
      </div>
      <div class="card-body">
        <div class="info-grid">
          <div class="info-item">
            <label>Área asignada:</label>
            <span><?php echo htmlspecialchars($datosUsuario['AreaNombre'] ?? 'No asignado'); ?></span>
          </div>
          <div class="info-item">
            <label>Delegación:</label>
            <span><?php echo htmlspecialchars($datosUsuario['DelegacionNombre'] ?? 'No asignado'); ?></span>
          </div>
          <div class="info-item">
            <label>Rol:</label>
            <span class="badge-rol"><?php echo htmlspecialchars($datosUsuario['RolNombre'] ?? 'Voluntario'); ?></span>
          </div>
          <div class="info-item">
            <label>Fecha de registro:</label>
            <span><?php echo isset($datosUsuario['FechaRegistro']) ? date('d/m/Y', strtotime($datosUsuario['FechaRegistro'])) : 'No especificado'; ?></span>
          </div>
        </div>
      </div>
    </div>
  </div>

</section>

<!-- Modal para editar información -->
<div id="modal-editar" class="modal">
  <div class="modal-content">
    <span class="cerrar-modal" onclick="cerrarModal()">&times;</span>
    <h2 id="modal-titulo">Editar información</h2>
    <form id="form-editar" onsubmit="guardarCambios(event)">
      <div id="campos-editar"></div>
      <div class="modal-botones">
        <button type="button" class="btn-cancelar" onclick="cerrarModal()">Cancelar</button>
        <button type="submit" class="btn-guardar">Guardar cambios</button>
      </div>
    </form>
  </div>
</div>

<!-- Pasar datos de permisos a JavaScript -->
<script>
  const camposEditablesTodos = <?php echo json_encode($camposEditablesTodos); ?>;
  const camposSoloAdmin = <?php echo json_encode($camposSoloAdmin); ?>;
  const esAdmin = <?php echo $puedeEditarRol ? 'true' : 'false'; ?>;
  const datosUsuario = <?php echo json_encode($datosUsuario); ?>;

  // Debug: Ver datos en consola (puedes eliminar esto después)
  console.log('Datos del usuario:', datosUsuario);
</script>