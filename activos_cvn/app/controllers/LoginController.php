<?php
class LoginController {
    public function index() {
        require_once ROOT_PATH . '/templates/pages/login.php';
    }

    public function authenticate() {
        $email = $_POST['email'];
        $password = $_POST['password'];

        $db = new Database();
        $conn = $db->connect();
        $stmt = $conn->prepare("SELECT * FROM usuarios WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 1) {
            $user = $result->fetch_assoc();
            if ($password == $user['password']) {
                $_SESSION['usuario_id'] = $user['id'];
                $_SESSION['usuario_nombre'] = $user['nombre'];
                $_SESSION['usuario_rol'] = $user['rol'];
                header('Location: index.php?page=dashboard');
                exit();
            }
        }
        
        $error = "Credenciales incorrectas.";
        require_once ROOT_PATH . '/templates/pages/login.php';
    }
}