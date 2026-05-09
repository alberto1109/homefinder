<?php

class InmuebleController {
    private $db;
    private $lang;

    public function __construct() {
        if (session_status() === PHP_SESSION_NONE) session_start();
        $this->db = Database::getInstance()->getConnection();
        $this->lang = $GLOBALS['lang'] ?? include("lang/es.php");
    }

    private function chequearSesion() {
        if (!isset($_SESSION['usuario_id'])) {
            header("Location: index.php?action=login");
            exit();
        }
    }

    public function index() {
        $lang = $this->lang;
        $sql = "SELECT i.*, p.planta, p.tiene_ascensor, c.metros_jardin, c.tiene_piscina 
                FROM inmuebles i 
                LEFT JOIN pisos p ON i.id = p.inmueble_id 
                LEFT JOIN casas c ON i.id = c.inmueble_id 
                ORDER BY i.id DESC";
        $stmt = $this->db->query($sql);
        $inmuebles = $stmt->fetchAll(PDO::FETCH_ASSOC);
        require_once 'views/inmuebles/index.php';
    }

    public function crear() {
        $this->chequearSesion();
        $lang = $this->lang; 
        require_once 'views/inmuebles/create.php';
    }

    public function guardar() {
        $this->chequearSesion();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                $this->db->beginTransaction();
                $nombreImagen = '';
                if (!empty($_FILES['imagen']['name'])) {
                    $rutaTarget = 'assets/img/propiedades/';
                    if (!is_dir($rutaTarget)) mkdir($rutaTarget, 0777, true);
                    $nombreImagen = time() . '_' . basename($_FILES['imagen']['name']);
                    move_uploaded_file($_FILES['imagen']['tmp_name'], $rutaTarget . $nombreImagen);
                }
                $sql = "INSERT INTO inmuebles (titulo, precio, direccion, metros_cuadrados, tipo_inmueble, imagen) VALUES (?, ?, ?, ?, ?, ?)";
                $stmt = $this->db->prepare($sql);
                $stmt->execute([$_POST['titulo'], $_POST['precio'], $_POST['direccion'], $_POST['metros_cuadrados'], $_POST['tipo_inmueble'], $nombreImagen]);
                $id = $this->db->lastInsertId();
                if ($_POST['tipo_inmueble'] === 'piso') {
                    $this->db->prepare("INSERT INTO pisos (inmueble_id, planta, tiene_ascensor) VALUES (?, ?, ?)")->execute([$id, $_POST['planta'] ?? 0, isset($_POST['ascensor']) ? 1 : 0]);
                } else {
                    $this->db->prepare("INSERT INTO casas (inmueble_id, metros_jardin, tiene_piscina) VALUES (?, ?, ?)")->execute([$id, $_POST['jardin'] ?? 0, isset($_POST['piscina']) ? 1 : 0]);
                }
                $this->db->commit();
                header("Location: index.php?action=index");
                exit();
            } catch (Exception $e) { 
                $this->db->rollBack(); 
                die("Error: " . $e->getMessage()); 
            }
        }
    }

    public function editar($id) {
        $this->chequearSesion();
        $lang = $this->lang;
        $stmt = $this->db->prepare("SELECT i.*, p.planta, p.tiene_ascensor, c.metros_jardin, c.tiene_piscina FROM inmuebles i LEFT JOIN pisos p ON i.id = p.inmueble_id LEFT JOIN casas c ON i.id = c.inmueble_id WHERE i.id = ?");
        $stmt->execute([$id]);
        $inmueble = $stmt->fetch(PDO::FETCH_ASSOC);
        require_once 'views/inmuebles/edit.php';
    }

    public function actualizar() {
        $this->chequearSesion();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = $_POST['id'];
            try {
                $this->db->beginTransaction();
                $sqlImagen = "";
                $params = [$_POST['titulo'], $_POST['precio'], $_POST['direccion'], $_POST['metros_cuadrados']];
                if (!empty($_FILES['imagen']['name'])) {
                    $nombreImagen = time() . '_' . basename($_FILES['imagen']['name']);
                    move_uploaded_file($_FILES['imagen']['tmp_name'], 'assets/img/propiedades/' . $nombreImagen);
                    if (!empty($_POST['imagen_actual'])) @unlink('assets/img/propiedades/' . $_POST['imagen_actual']);
                    $sqlImagen = ", imagen=?";
                    $params[] = $nombreImagen;
                }
                $params[] = $id;
                $this->db->prepare("UPDATE inmuebles SET titulo=?, precio=?, direccion=?, metros_cuadrados=? $sqlImagen WHERE id=?")->execute($params);
                if ($_POST['tipo_inmueble'] === 'piso') {
                    $this->db->prepare("UPDATE pisos SET planta=?, tiene_ascensor=? WHERE inmueble_id=?")->execute([$_POST['planta'] ?? 0, isset($_POST['ascensor']) ? 1 : 0, $id]);
                } else {
                    $this->db->prepare("UPDATE casas SET metros_jardin=?, tiene_piscina=? WHERE inmueble_id=?")->execute([$_POST['jardin'] ?? 0, isset($_POST['piscina']) ? 1 : 0, $id]);
                }
                $this->db->commit();
                header("Location: index.php?action=index");
                exit();
            } catch (Exception $e) { 
                $this->db->rollBack(); 
                die("Error: " . $e->getMessage()); 
            }
        }
    }

    public function borrar($id) {
        $this->chequearSesion();
        $stmt = $this->db->prepare("SELECT imagen FROM inmuebles WHERE id = ?");
        $stmt->execute([$id]);
        $img = $stmt->fetch();
        if (!empty($img['imagen'])) @unlink('assets/img/propiedades/' . $img['imagen']);
        $this->db->prepare("DELETE FROM pisos WHERE inmueble_id = ?")->execute([$id]);
        $this->db->prepare("DELETE FROM casas WHERE inmueble_id = ?")->execute([$id]);
        $this->db->prepare("DELETE FROM inmuebles WHERE id = ?")->execute([$id]);
        header("Location: index.php?action=index");
        exit();
    }

    public function login() {
        $lang = $this->lang;
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            
            $usuarioLogueado = $_POST['usuario'] ?? $_POST['email'] ?? '';
            $passwordEnviado = $_POST['password'] ?? '';

            $stmt = $this->db->prepare("SELECT * FROM usuarios WHERE email = ?");
            $stmt->execute([$usuarioLogueado]);
            $u = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($u && password_verify($passwordEnviado, $u['password'])) {
                $_SESSION['usuario_id'] = $u['id'];
                $_SESSION['usuario_nombre'] = $u['nombre'];
                header("Location: index.php?action=index");
                exit();
            } else { 
                $error = "Error: Credenciales no válidas"; 
                require_once 'views/usuarios/login.php'; 
            }
        } else { 
            require_once 'views/usuarios/login.php'; 
        }
    }

    public function registrar() {
        $lang = $this->lang;
        $error = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                $nombre = $_POST['nombre'] ?? '';
                $email = $_POST['email'] ?? '';
                $password = $_POST['password'] ?? '';

                $passHashed = password_hash($password, PASSWORD_DEFAULT);
                $stmt = $this->db->prepare("INSERT INTO usuarios (nombre, email, password) VALUES (?, ?, ?)");
                $stmt->execute([$nombre, $email, $passHashed]);
                
                header("Location: index.php?action=login");
                exit();
            } catch (PDOException $e) {
                // SOLUCIÓN AL ERROR FATAL: Capturamos el duplicado
                if ($e->getCode() == 23000) {
                    $error = "Ese correo electrónico ya está registrado.";
                } else {
                    $error = "Error inesperado: " . $e->getMessage();
                }
            }
        }
        require_once 'views/usuarios/register.php';
    }

    public function logout() {
        session_destroy();
        header("Location: index.php?action=index");
        exit();
    }
}