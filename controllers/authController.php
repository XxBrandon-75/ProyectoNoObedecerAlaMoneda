<?php
function requireAuth()
{
    // Verificar si el usuario está autenticado
    if (!isset($_SESSION['user'])) {
        // Calcular base_url dinámicamente
        $isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
            || (!empty($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] === 'https')
            || (!empty($_SERVER['HTTP_X_FORWARDED_SSL']) && $_SERVER['HTTP_X_FORWARDED_SSL'] === 'on');
        $protocol = $isHttps ? "https://" : "http://";
        $host = $_SERVER['HTTP_HOST'];
        $script = dirname($_SERVER['SCRIPT_NAME']);
        $base_url = $protocol . $host . ($script != '/' ? $script : '') . '/';

        // Redirigir al login si no está autenticado
        header('Location: ' . $base_url . 'login.php');
        exit();
    }
}

function preventAuthAccess()
{
    // Si ya está autenticado, redirigir al dashboard
    if (isset($_SESSION['user'])) {
        // Calcular base_url dinámicamente
        $isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
            || (!empty($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] === 'https')
            || (!empty($_SERVER['HTTP_X_FORWARDED_SSL']) && $_SERVER['HTTP_X_FORWARDED_SSL'] === 'on');
        $protocol = $isHttps ? "https://" : "http://";
        $host = $_SERVER['HTTP_HOST'];
        $script = dirname($_SERVER['SCRIPT_NAME']);
        $base_url = $protocol . $host . ($script != '/' ? $script : '') . '/';

        header('Location: ' . $base_url . 'index.php');
        exit();
    }
}

// para manejar el cierre de sesión
class AuthController
{
    public function logout()
    {
        // Limpiar todas las variables de sesión
        $_SESSION = array();

        // borramos tmb la cookie de sesión
        if (ini_get("session.use_cookies")) {
            $params = session_get_cookie_params();
            setcookie(
                session_name(),
                '',
                time() - 42000,
                $params["path"],
                $params["domain"],
                $params["secure"],
                $params["httponly"]
            );
        }
        // esta madre cierra la sesion a la verga
        session_destroy();

        // Calcular base_url dinámicamente
        $isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
            || (!empty($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] === 'https')
            || (!empty($_SERVER['HTTP_X_FORWARDED_SSL']) && $_SERVER['HTTP_X_FORWARDED_SSL'] === 'on');
        $protocol = $isHttps ? "https://" : "http://";
        $host = $_SERVER['HTTP_HOST'];
        $script = dirname($_SERVER['SCRIPT_NAME']);
        $base_url = $protocol . $host . ($script != '/' ? $script : '') . '/';

        header('Location: ' . $base_url . 'login.php');
        exit();
    }
}
