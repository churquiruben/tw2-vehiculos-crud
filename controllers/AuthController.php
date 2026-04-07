<?php
require_once __DIR__ . '/../models/User.php';

class AuthController {
    private $userModel;
    
    public function __construct() {
        $this->userModel = new User();
    }
    
    public function login() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $email = $_POST['email'] ?? '';
            $password = $_POST['password'] ?? '';
            
            $user = $this->userModel->findByEmail($email);
            
            if ($user && $this->userModel->verifyPassword($password, $user['password'])) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_name'] = $user['nombre'];
                $_SESSION['user_email'] = $user['email'];
                $_SESSION['idioma'] = $user['idioma'];
                header("Location: index.php?c=vehiculos&accion=index");
                exit();
            } else {
                $error = "Email o contraseña incorrectos";
                include __DIR__ . '/../views/auth/login.php';
            }
        } else {
            include __DIR__ . '/../views/auth/login.php';
        }
    }
    
    public function logout() {
        session_destroy();
        header("Location: index.php?c=auth&accion=login");
        exit();
    }
    
    public function register() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $nombre = $_POST['nombre'] ?? '';
            $email = $_POST['email'] ?? '';
            $password = $_POST['password'] ?? '';
            $idioma = $_POST['idioma'] ?? 'es';
            
            if ($this->userModel->create($nombre, $email, $password, $idioma)) {
                header("Location: index.php?c=auth&accion=login");
                exit();
            } else {
                $error = "Error al registrar usuario";
                include __DIR__ . '/../views/auth/register.php';
            }
        } else {
            include __DIR__ . '/../views/auth/register.php';
        }
    }
}
?>