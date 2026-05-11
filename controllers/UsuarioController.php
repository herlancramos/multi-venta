<?php
// controllers/UsuarioController.php
require_once __DIR__ . '/../models/Usuario.php';
require_once __DIR__ . '/../config/auth.php';

class UsuarioController {
    private $model;

    public function __construct() {
        $this->model = new Usuario();
    }

    public function getAll() {
        return $this->model->getAll();
    }

    public function findById($id) {
        return $this->model->findById($id);
    }

    public function getClientes() {
        return $this->model->getClientes();
    }

    public function create($data) {
        $nombre = trim(sanitize($data['nombre'] ?? ''));
        $email = trim(sanitize($data['email'] ?? ''));
        $password = $data['password'] ?? '';
        $rol = $data['rol'] ?? 'cliente';
        $telefono = trim($data['telefono'] ?? '');
        $tiendaId = !empty($data['tienda_id']) ? intval($data['tienda_id']) : null;
        
        $currentUser = currentUser();
        $isSuperAdmin = ($currentUser && $currentUser['rol'] === 'super_admin');
        
        $allowedRoles = ['cliente', 'vendedor'];
        if ($isSuperAdmin) {
            $allowedRoles[] = 'admin_tienda';
            $allowedRoles[] = 'super_admin';
        }
        
        if (!in_array($rol, $allowedRoles)) {
            return ['success' => false, 'message' => 'Rol no permitido'];
        }
        
        if (!$nombre) return ['success' => false, 'message' => 'El nombre es obligatorio'];
        if (!$email) return ['success' => false, 'message' => 'El email es obligatorio'];
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return ['success' => false, 'message' => 'Email inválido'];
        }
        if ($this->model->emailExists($email)) {
            return ['success' => false, 'message' => 'El email ya está registrado'];
        }
        
        if ($rol !== 'cliente') {
            if (!$password) return ['success' => false, 'message' => 'La contraseña es obligatoria'];
            if (strlen($password) < 6) {
                return ['success' => false, 'message' => 'La contraseña debe tener mínimo 6 caracteres'];
            }
        }
        
        $hash = !empty($password) ? password_hash($password, PASSWORD_DEFAULT) : null;
        $ok = $this->model->create($nombre, $email, $hash, $rol, $telefono, $tiendaId);
        
        return $ok ? ['success' => true, 'message' => 'Usuario creado correctamente'] 
                   : ['success' => false, 'message' => 'Error al crear el usuario'];
    }

    public function update($id, $data) {
        $nombre = trim(sanitize($data['nombre'] ?? ''));
        $email = trim(sanitize($data['email'] ?? ''));
        $rol = $data['rol'] ?? 'cliente';
        $telefono = trim($data['telefono'] ?? '');
        $tiendaId = !empty($data['tienda_id']) ? intval($data['tienda_id']) : null;
        $estado = intval($data['estado'] ?? 1);
        
        $currentUser = currentUser();
        $isSuperAdmin = ($currentUser && $currentUser['rol'] === 'super_admin');
        
        if (!$isSuperAdmin && $rol === 'super_admin') {
            return ['success' => false, 'message' => 'No tienes permiso para asignar rol Super Admin'];
        }
        
        if (!$nombre) return ['success' => false, 'message' => 'El nombre es obligatorio'];
        if (!$email) return ['success' => false, 'message' => 'El email es obligatorio'];
        
        $existing = $this->model->findByEmail($email);
        if ($existing && $existing['id'] != $id) {
            return ['success' => false, 'message' => 'El email ya está en uso'];
        }
        
        $ok = $this->model->update($id, $nombre, $email, $rol, $telefono, $tiendaId, $estado);
        
        if (!empty($data['password']) && strlen($data['password']) >= 6) {
            $hash = password_hash($data['password'], PASSWORD_DEFAULT);
            $this->model->updatePassword($id, $hash);
        }
        
        if ($currentUser && $currentUser['id'] == $id) {
            $_SESSION['user']['nombre'] = $nombre;
            $_SESSION['user']['email'] = $email;
            $_SESSION['user']['rol'] = $rol;
            $_SESSION['user']['tienda_asignada_id'] = $tiendaId;
        }
        
        return $ok ? ['success' => true, 'message' => 'Usuario actualizado correctamente']
                   : ['success' => false, 'message' => 'Error al actualizar'];
    }

    public function delete($id) {
        $currentUser = currentUser();
        if ($currentUser && $currentUser['id'] == $id) {
            return ['success' => false, 'message' => 'No puedes eliminar tu propia cuenta'];
        }
        
        $userToDelete = $this->model->findById($id);
        if ($userToDelete && $userToDelete['rol'] === 'super_admin' && $currentUser['rol'] !== 'super_admin') {
            return ['success' => false, 'message' => 'No puedes eliminar un Super Administrador'];
        }
        
        $ok = $this->model->delete($id);
        return $ok ? ['success' => true, 'message' => 'Usuario eliminado correctamente']
                   : ['success' => false, 'message' => 'Error al eliminar'];
    }
}
?>