<?php
require_once 'config/database.php';

class Producto {
    private $conexion;
    
    public function __construct() {
        $db = new BaseDatos();
        $this->conexion = $db->conectar();
    }
    
    public function obtenerTodos() {
        $stmt = $this->conexion->prepare("
            SELECT p.*, tp.nombre as tipo_nombre 
            FROM productos p 
            LEFT JOIN tipos_productos tp ON p.tipo_id = tp.id 
            ORDER BY p.nombre
        ");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    public function obtenerPorId($id) {
        $stmt = $this->conexion->prepare("SELECT * FROM productos WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    public function crear($nombre, $descripcion, $precio, $stock, $tipo_id) {
        $stmt = $this->conexion->prepare("INSERT INTO productos (nombre, descripcion, precio, stock, tipo_id) VALUES (?, ?, ?, ?, ?)");
        return $stmt->execute([$nombre, $descripcion, $precio, $stock, $tipo_id]);
    }
    
    public function actualizar($id, $nombre, $descripcion, $precio, $stock, $tipo_id) {
        $stmt = $this->conexion->prepare("UPDATE productos SET nombre = ?, descripcion = ?, precio = ?, stock = ?, tipo_id = ? WHERE id = ?");
        return $stmt->execute([$nombre, $descripcion, $precio, $stock, $tipo_id, $id]);
    }
    
    public function eliminar($id) {
        $stmt = $this->conexion->prepare("DELETE FROM productos WHERE id = ?");
        return $stmt->execute([$id]);
    }
}
?>
