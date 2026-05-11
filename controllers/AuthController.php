<?php
// controllers/AuthController.php
require_once __DIR__ . '/../models/Usuario.php';
require_once __DIR__ . '/../config/auth.php';

class AuthController {
    private $model;

    public function __construct() {
        $this->model = new Usuario();
    }

    public function login($email, $password) {
        $email = trim(sanitize($email));
        
        if (empty($email) || empty($password)) {
            return ['success' => false, 'message' => 'Ingresa tu email y contraseña'];
        }

        $user = $this->model->findByEmail($email);

        if (!$user || !$user['estado']) {
            return ['success' => false, 'message' => 'Credenciales inválidas o cuenta inactiva'];
        }

        if (!password_verify($password, $user['password'])) {
            return ['success' => false, 'message' => 'Credenciales inválidas'];
        }

        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        session_regenerate_id(true);

        $_SESSION['user'] = [
            'id'     => $user['id'],
            'nombre' => $user['nombre'],
            'email'  => $user['email'],
            'rol'    => $user['rol'],
            'tienda_asignada_id' => $user['tienda_asignada_id']
        ];

        // Redirección según rol
        $redirectUrl = BASE_URL . '/';
        
        switch ($user['rol']) {
            case 'super_admin':
                $redirectUrl = BASE_URL . '/admin/super_dashboard.php';
                break;
            case 'admin_tienda':
                $redirectUrl = BASE_URL . '/admin/admin_dashboard.php';
                break;
            case 'vendedor':
                $redirectUrl = BASE_URL . '/admin/vendedor_dashboard.php';
                break;
            case 'cliente':
                $redirectUrl = BASE_URL . '/';
                break;
        }

        return [
            'success' => true, 
            'message' => 'Bienvenido, ' . $user['nombre'],
            'redirect' => $redirectUrl
        ];
    }

    public function logout() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        
        $_SESSION = array();

        if (ini_get("session.use_cookies")) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000,
                $params["path"], $params["domain"],
                $params["secure"], $params["httponly"]
            );
        }

        session_destroy();
    }
}
?>