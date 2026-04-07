<?php
require_once __DIR__ . '/Database.php';

class Vehiculo {
    private $db;
    
    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }
    
    public function getAllByUser($usuario_id) {
        $sql = "SELECT * FROM vehiculos WHERE usuario_id = ? ORDER BY creado_en DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$usuario_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    public function create($usuario_id, $marca, $modelo, $año) {
        $sql = "INSERT INTO vehiculos (usuario_id, marca, modelo, año) VALUES (?, ?, ?, ?)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$usuario_id, $marca, $modelo, $año]);
    }
    
    public function getById($id, $usuario_id) {
        $sql = "SELECT * FROM vehiculos WHERE id = ? AND usuario_id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id, $usuario_id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    public function update($id, $usuario_id, $marca, $modelo, $año) {
        $sql = "UPDATE vehiculos SET marca = ?, modelo = ?, año = ? WHERE id = ? AND usuario_id = ?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$marca, $modelo, $año, $id, $usuario_id]);
    }
    
    public function delete($id, $usuario_id) {
        $sql = "DELETE FROM vehiculos WHERE id = ? AND usuario_id = ?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$id, $usuario_id]);
    }
    
    public function search($usuario_id, $termino) {
        $sql = "SELECT * FROM vehiculos WHERE usuario_id = ? AND (marca LIKE ? OR modelo LIKE ? OR año LIKE ?)";
        $stmt = $this->db->prepare($sql);
        $buscar = "%$termino%";
        $stmt->execute([$usuario_id, $buscar, $buscar, $buscar]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>