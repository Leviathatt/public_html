<?php
class EmpresaModel {
    private $db;
    private $conn;

    public function __construct() {
        // La clase Database ya fue cargada por el index.php
        $this->db = new Database();
        $this->conn = $this->db->connect();
    }

    /**
     * Obtiene todas las empresas de la base de datos.
     * @return array Un array con todas las empresas.
     */
    public function getAll() {
        $sql = "SELECT id, nombre FROM empresas ORDER BY nombre ASC";
        $result = $this->conn->query($sql);
        return $result->fetch_all(MYSQLI_ASSOC);
    }
    
    // Podrías añadir más métodos aquí, como getById, etc.
}