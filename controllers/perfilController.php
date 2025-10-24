<?php
// Iniciar buffer de salida para capturar cualquier output no deseado
ob_start();

require_once __DIR__ . '/../models/voluntario.php';

class PerfilController
{
    private $voluntarioModel;

    public function __construct()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (!isset($_SESSION['user'])) {
            // Limpiar buffer antes de enviar JSON
            if (ob_get_level() > 0) {
                ob_end_clean();
            }
            header('Content-Type: application/json');
            echo json_encode(['success' => false, 'message' => 'No autorizado']);
            exit();
        }

        $this->voluntarioModel = new Voluntario();
    }

    public function actualizarDatos()
    {
        // Limpiar cualquier output no deseado antes de enviar JSON
        if (ob_get_level() > 0) {
            ob_end_clean();
        }
        header('Content-Type: application/json');

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode(['success' => false, 'message' => 'Método no permitido']);
            return;
        }

        $voluntarioID = $_SESSION['user']['id'];
        $datos = $_POST;

        // Determinar campos permitidos según rol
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

        $rol = $_SESSION['user']['rol'];
        $esAdmin = in_array($rol, ['Administrador', 'Superadministrador']);

        // Solo admin puede editar campos sensibles
        $camposPermitidos = $camposEditablesTodos;
        if ($esAdmin) {
            $camposPermitidos = array_merge($camposPermitidos, [
                'Nombres',
                'ApellidoPaterno',
                'ApellidoMaterno',
                'Email',
                'EstadoCivilID',
                'GrupoSanguineoID',
                'AreaID',
                'DelegacionID'
            ]);
        }

        $resultado = $this->voluntarioModel->actualizarDatosEditables($voluntarioID, $datos, $camposPermitidos);

        // Actualizar sesión si fue exitoso
        if ($resultado['success']) {
            $datosActualizados = $this->voluntarioModel->obtenerDatosCompletos($voluntarioID);
            if ($datosActualizados) {
                $_SESSION['user']['nombre'] = $datosActualizados['Nombres'];
                $_SESSION['user']['rol'] = $datosActualizados['RolNombre'];
            }
        }

        echo json_encode($resultado);
    }
}

// Si se llama directamente
if (basename($_SERVER['PHP_SELF']) == basename(__FILE__)) {
    $controller = new PerfilController();
    $action = isset($_GET['action']) ? $_GET['action'] : 'actualizarDatos';

    if (method_exists($controller, $action)) {
        $controller->$action();
    }
}
