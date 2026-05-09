<?php

class Usuario {

    
    public static function login($email, $password) {
        $db = Database::getInstance()->getConnection();
        
        $sql = "SELECT * FROM usuarios WHERE email = :email";
        $stmt = $db->prepare($sql);
        $stmt->execute([':email' => $email]);
        $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($usuario && password_verify($password, $usuario['password'])) {
            
            $_SESSION['usuario_id'] = $usuario['id'];
            $_SESSION['usuario_nombre'] = $usuario['nombre'];
            $_SESSION['rol'] = $usuario['rol'] ?? 'agente';
            return true;
        }
        return false;
    }

    
    public static function registrar($nombre, $email, $password) {
        $db = Database::getInstance()->getConnection();
        
        
        $passwordHash = password_hash($password, PASSWORD_BCRYPT);
        
        $sql = "INSERT INTO usuarios (nombre, email, password, rol) VALUES (:n, :e, :p, 'agente')";
        $stmt = $db->prepare($sql);
        
        return $stmt->execute([
            ':n' => $nombre,
            ':e' => $email,
            ':p' => $passwordHash
        ]);
    }

   
    public static function estaLogueado() {
        return isset($_SESSION['usuario_id']);
    }
}