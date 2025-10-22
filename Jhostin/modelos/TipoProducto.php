<?php
require_once 'config/database.php';

class TipoProducto {
    private $conexion;
    
    public function __construct() {
        $db = new BaseDatos();
        $this->conexion = $db->conectar();
    }
    
    public function obtenerTodos() {
        $stmt = $this->conexion->prepare("SELECT * FROM tipos_productos ORDER BY nombre");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    public function obtenerPorId($id) {
        $stmt = $this->conexion->prepare("SELECT * FROM tipos_productos WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    public function crear($nombre, $descripcion) {
        $stmt = $this->conexion->prepare("INSERT INTO tipos_productos (nombre, descripcion) VALUES (?, ?)");
        return $stmt->execute([$nombre, $descripcion]);
    }
    
    public function actualizar($id, $nombre, $descripcion) {
        $stmt = $this->conexion->prepare("UPDATE tipos_productos SET nombre = ?, descripcion = ? WHERE id = ?");
        return $stmt->execute([$nombre, $descripcion, $id]);
    }
    
    public function eliminar($id) {
        $stmt = $this->conexion->prepare("DELETE FROM tipos_productos WHERE id = ?");
        return $stmt->execute([$id]);
    }
}
?>
