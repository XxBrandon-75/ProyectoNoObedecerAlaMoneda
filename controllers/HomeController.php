<?php
class HomeController
{
    private $user_role;
    private $base_url;

    // Definir los roles y sus niveles de acceso
    private $roles = [
        'Voluntario' => 1,
        'Coordinador de Area' => 2,
        'Administrador' => 3,
        'Superadministrador' => 4
    ];

    public function __construct()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        // Calcular la ruta base automáticamente (compatible con Azure y proxies)
        $isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
            || (!empty($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] === 'https')
            || (!empty($_SERVER['HTTP_X_FORWARDED_SSL']) && $_SERVER['HTTP_X_FORWARDED_SSL'] === 'on');

        $protocol = $isHttps ? "https://" : "http://";
        $host = $_SERVER['HTTP_HOST'];
        $script = dirname($_SERVER['SCRIPT_NAME']);
        $this->base_url = $protocol . $host . ($script != '/' ? $script : '') . '/';

        // Verificar si el usuario está logueado
        if (!isset($_SESSION['user'])) {
            header('Location: ' . $this->base_url . 'login.php');
            exit();
        }

        // Obtener el rol del usuario de la sesión
        $this->user_role = isset($_SESSION['user']['rol']) ? $_SESSION['user']['rol'] : 'Voluntario';
    }

    private function tienePermiso($nivelMinimo)
    {
        return $this->roles[$this->user_role] >= $nivelMinimo;
    }

    public function index()
    {
        $titulo_pagina = "Inicio RVS | Red de Voluntarios";

        $styles = [$this->base_url . 'public/css/i.style.css'];

        $scripts = [$this->base_url . 'public/scripts/i.script.js'];

        require_once "views/layout/header.php";

        require_once "views/home/index.php";

        require_once "views/layout/footer.php";
    }

    public function especialidades()
    {
        $titulo_pagina = "Especialidades | Red de Voluntarios";

        $styles = [$this->base_url . 'public/css/e.style.css'];

        $scripts = [$this->base_url . 'public/scripts/e.script.js'];

        require_once "views/layout/header.php";

        require_once "views/home/especialidades.php";

        require_once "views/layout/footer.php";
    }

    public function tramites()
    {
        $titulo_pagina = "Trámites | Red de Voluntarios";

        $styles = [$this->base_url . 'public/css/t.style.css'];

        $scripts = [$this->base_url . 'public/scripts/t.script.js'];

        require_once "views/layout/header.php";

        require_once "views/home/tramites.php";

        require_once "views/layout/footer.php";
    }

    public function documentacion()
    {
        $titulo_pagina = "Documentación | Red de Voluntarios";

        $styles = [$this->base_url . 'public/css/d.style.css'];

        $scripts = [$this->base_url . 'public/scripts/d.script.js'];

        require_once "views/layout/header.php";

        require_once "views/home/documentacion.php";

        require_once "views/layout/footer.php";
    }
    public function notificaciones()
    {
        $titulo_pagina = "Notificaciones | Red de Voluntarios";

        $styles = [$this->base_url . 'public/css/n.style.css'];

        $scripts = [$this->base_url . 'public/scripts/n.script.js'];

        require_once "views/layout/header.php";

        require_once "views/home/notificaciones.php";

        require_once "views/layout/footer.php";
    }

    public function perfil()
    {
        require_once 'models/voluntario.php';
        require_once 'config/database.php';

        $voluntarioModel = new Voluntario();
        $usuario_id = $_SESSION['user']['id'];

        // Obtener datos completos del usuario actual
        $datosUsuario = $voluntarioModel->obtenerDatosCompletos($usuario_id);

        // Variables de permisos según rol
        $puedeEditarDatosBasicos = true; // Todos pueden editar sus datos básicos
        $puedeEditarRol = $this->tienePermiso(3); // Solo Admin o superior
        $puedeVerVoluntarios = $this->tienePermiso(2); // Coordinador o superior
        $puedeEditarOtros = $this->tienePermiso(3); // Solo Admin o superior

        $titulo_pagina = "Mi Perfil | Red de Voluntarios";

        $styles = [$this->base_url . 'public/css/p.style.css'];

        $scripts = [
            $this->base_url . 'public/scripts/p.script.js'
        ];

        require_once "views/layout/header.php";

        require_once "views/home/perfil.php";

        require_once "views/layout/footer.php";
    }

    public function miCargo()
    {
        // Solo coordinadores o superiores
        if (!$this->tienePermiso(2)) {
            header('Location: ' . $this->base_url . 'index.php?controller=home&action=perfil');
            exit();
        }

        require_once 'models/voluntario.php';
        require_once 'config/database.php';

        $voluntarioModel = new Voluntario();
        $usuario_id = $_SESSION['user']['id'];

        // Obtener datos del coordinador para saber su delegación
        $datosCoordinador = $voluntarioModel->obtenerDatosCompletos($usuario_id);

        // Obtener voluntarios de su delegación
        $voluntariosCargo = [];
        if ($datosCoordinador && isset($datosCoordinador['DelegacionID'])) {
            $voluntariosCargo = $voluntarioModel->obtenerVoluntariosPorDelegacion($datosCoordinador['DelegacionID']);
        }

        // Variables de permisos
        $puedeEditarDatosBasicos = true;
        $puedeEditarRol = $this->tienePermiso(3);
        $puedeVerVoluntarios = $this->tienePermiso(2);
        $puedeEditarOtros = $this->tienePermiso(3);

        $titulo_pagina = "Voluntarios a mi Cargo | Red de Voluntarios";

        $styles = [$this->base_url . 'public/css/p.style.css'];

        $scripts = [$this->base_url . 'public/scripts/p.script.js'];

        require_once "views/layout/header.php";

        require_once "views/home/miCargo.php";

        require_once "views/layout/footer.php";
    }

    public function coordinadores()
    {
        // Solo administradores o superiores
        if (!$this->tienePermiso(3)) {
            header('Location: ' . $this->base_url . 'index.php?controller=home&action=perfil');
            exit();
        }

        require_once 'models/voluntario.php';
        require_once 'config/database.php';

        $voluntarioModel = new Voluntario();

        // Obtener el rol del usuario actual
        $rolUsuario = $this->user_role;

        // Obtener todos los coordinadores (filtrando según el rol del usuario)
        $coordinadores = $voluntarioModel->obtenerCoordinadores($rolUsuario);

        // Variables de permisos
        $puedeEditarDatosBasicos = true;
        $puedeEditarRol = $this->tienePermiso(3);
        $puedeVerVoluntarios = $this->tienePermiso(2);
        $puedeEditarOtros = $this->tienePermiso(3);

        $titulo_pagina = "Coordinadores | Red de Voluntarios";

        $styles = [$this->base_url . 'public/css/p.style.css'];

        $scripts = [$this->base_url . 'public/scripts/p.script.js'];

        require_once "views/layout/header.php";

        require_once "views/home/coordinadores.php";

        require_once "views/layout/footer.php";
    }

    public function misSolicitudes()
    {
        require_once 'models/voluntario.php';
        require_once 'config/database.php';

        $voluntarioModel = new Voluntario();
        $usuario_id = $_SESSION['user']['id'];

        // Variables de permisos
        $puedeEditarDatosBasicos = true;
        $puedeEditarRol = $this->tienePermiso(3);
        $puedeVerVoluntarios = $this->tienePermiso(2);
        $puedeEditarOtros = $this->tienePermiso(3);

        $titulo_pagina = "Mis Solicitudes | Red de Voluntarios";

        $styles = [$this->base_url . 'public/css/p.style.css'];

        $scripts = [$this->base_url . 'public/scripts/p.script.js'];

        require_once "views/layout/header.php";

        require_once "views/home/misSolicitudes.php";

        require_once "views/layout/footer.php";
    }
}
