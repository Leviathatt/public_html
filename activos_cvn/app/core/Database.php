<?php
class Database {
    private $host = DB_HOST;
    private $user = DB_USER;
    private $pass = DB_PASS;
    private $dbname = DB_NAME;

    private $conn;
    private $error;

    public function __construct() {
        // La conexión se hará cuando se necesite
    }

    // Método para conectar a la base de datos
    public function connect() {
        $this->conn = new mysqli($this->host, $this->user, $this->pass, $this->dbname);

        if ($this->conn->connect_error) {
            $this->error = "Error de conexión: " . $this->conn->connect_error;
            // En un entorno de producción, registrarías este error en un archivo en lugar de mostrarlo.
            die($this->error); 
        }
        
        // Asegurar que la conexión use UTF-8
        $this->conn->set_charset("utf8");

        return $this->conn;
    }
}