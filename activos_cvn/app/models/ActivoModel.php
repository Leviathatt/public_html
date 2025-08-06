<?php
class ActivoModel {
    private $conn;

    public function __construct() {
        $db = new Database();
        $this->conn = $db->connect();
    }

    public function getActivos() {
        $stmt = $this->conn->prepare("SELECT * FROM vista_activos_detalle ORDER BY id DESC");
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_all(MYSQLI_ASSOC);
    }
    
    public function getEstadisticas() {
        $stats = ['total_activos' => 0, 'total_asignados' => 0, 'total_almacen' => 0];
        $sql = "SELECT COUNT(*) AS total_activos,
                       SUM(CASE WHEN estado = 'Asignado' THEN 1 ELSE 0 END) AS total_asignados,
                       SUM(CASE WHEN estado = 'En Almacén' THEN 1 ELSE 0 END) AS total_almacen
                FROM activos";
        
        $result = $this->conn->query($sql);

        if ($result->num_rows > 0) {
            $fetched_stats = $result->fetch_assoc();
            foreach ($fetched_stats as $key => $value) {
                $stats[$key] = $value ?? 0;
            }
        }
        return $stats;
    }

    public function create($data, $usuario_id) {
        $this->conn->begin_transaction();
        try {
            $stmt1 = $this->conn->prepare(
                "INSERT INTO activos (nombre_activo, descripcion, serial, modelo, marca, estado) VALUES (?, ?, ?, ?, ?, 'En Almacén')");
            $stmt1->bind_param("sssss", $data['nombre_activo'], $data['descripcion'], $data['serial'], $data['modelo'], $data['marca']);
            $stmt1->execute();
            $nuevo_activo_id = $this->conn->insert_id;

            $tipo = 'Alta en Sistema';
            $detalle = 'Activo registrado en el sistema.';
            $stmt2 = $this->conn->prepare(
                "INSERT INTO historial_movimientos (activo_id, tipo_movimiento, usuario_origen_id, detalle) VALUES (?, ?, ?, ?)");
            $stmt2->bind_param("isis", $nuevo_activo_id, $tipo, $usuario_id, $detalle);
            $stmt2->execute();
            
            $this->conn->commit();
            return true;
        } catch (Exception $e) {
            $this->conn->rollback();
            error_log($e->getMessage());
            return false;
        }
    }
    
    public function assignToSupervisor($activo_id, $supervisor_id, $admin_id, $firma_digital) {
        $this->conn->begin_transaction();
        try {
            $stmt1 = $this->conn->prepare("UPDATE activos SET estado = 'Asignado', usuario_id = ? WHERE id = ?");
            $stmt1->bind_param("ii", $supervisor_id, $activo_id);
            $stmt1->execute();

            if ($stmt1->affected_rows === 0) throw new Exception("El activo no se encontró.");

            $tipo = 'Asignacion a Supervisor';
            $stmt2 = $this->conn->prepare("INSERT INTO historial_movimientos (activo_id, tipo_movimiento, usuario_origen_id, usuario_destino_id, firma_digital) VALUES (?, ?, ?, ?, ?)");
            $stmt2->bind_param("isiss", $activo_id, $tipo, $admin_id, $supervisor_id, $firma_digital);
            $stmt2->execute();
            
            $this->conn->commit();
            return true;
        } catch (Exception $e) {
            $this->conn->rollback();
            error_log($e->getMessage());
            return false;
        }
    }
}