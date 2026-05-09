<?php
class UsuarioController {

    public function cambiar_idioma() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['lang'])) {
            $_SESSION['lang'] = $_POST['lang'];
        }
        $back = $_SERVER['HTTP_REFERER'] ?? 'index.php?action=listar';
        header("Location: " . $back);
        exit();
    }

    public function login() {
        require_once 'views/usuarios/login.php';
    }

public function registro() {
        
        $lang = $GLOBALS['lang']; 
        
        
        require_once 'views/usuarios/register.php';
    }

    public function procesar_login() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $db = Database::getInstance()->getConnection();
            $stmt = $db->prepare("SELECT * FROM usuarios WHERE email = ?");
            $stmt->execute([$_POST['email']]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($user && password_verify($_POST['password'], $user['password'])) {
                $_SESSION['usuario_id'] = $user['id'];
                $_SESSION['usuario_nombre'] = $user['nombre'];
                header("Location: index.php?action=listar");
                exit();
            }
            header("Location: index.php?action=login&error=1");
            exit();
        }
    }

    public function procesar_registro() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $db = Database::getInstance()->getConnection();
            $pass = password_hash($_POST['password'], PASSWORD_BCRYPT);
            $stmt = $db->prepare("INSERT INTO usuarios (nombre, email, password) VALUES (?, ?, ?)");
            $stmt->execute([$_POST['nombre'], $_POST['email'], $pass]);
            header("Location: index.php?action=login&success=1");
            exit();
        }
    }

    public function logout() {
        if (session_status() === PHP_SESSION_NONE) session_start();
        $_SESSION = array(); 
        session_destroy();   
        header("Location: index.php?action=login");
        exit();
    }
}