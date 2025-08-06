<?php
class UsuarioModel {
    private $conn;

    public function __construct() {
        $db = new Database();
        $this->conn = $db->connect();
    }

    public function getSupervisores() {
        $rol = 'Supervisor';
        $stmt = $this->conn->prepare("SELECT id, nombre FROM usuarios WHERE rol = ? ORDER BY nombre ASC");
        $stmt->bind_param("s", $rol);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_all(MYSQLI_ASSOC);
    }
}