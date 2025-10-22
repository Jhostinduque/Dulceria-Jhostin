<?php
require_once 'modelos/Producto.php';
require_once 'modelos/TipoProducto.php';

$producto = new Producto();
$tipoProducto = new TipoProducto();
$mensaje = '';
$tipo_mensaje = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $accion = $_POST['accion'];
    
    switch ($accion) {
        case 'crear':
            if ($producto->crear($_POST['nombre'], $_POST['descripcion'], $_POST['precio'], $_POST['stock'], $_POST['tipo_id'])) {
                $mensaje = 'Producto creado exitosamente';
                $tipo_mensaje = 'success';
            } else {
                $mensaje = 'Error al crear el producto';
                $tipo_mensaje = 'danger';
            }
            break;
            
        case 'actualizar':
            if ($producto->actualizar($_POST['id'], $_POST['nombre'], $_POST['descripcion'], $_POST['precio'], $_POST['stock'], $_POST['tipo_id'])) {
                $mensaje = 'Producto actualizado exitosamente';
                $tipo_mensaje = 'success';
            } else {
                $mensaje = 'Error al actualizar el producto';
                $tipo_mensaje = 'danger';
            }
            break;
            
        case 'eliminar':
            if ($producto->eliminar($_POST['id'])) {
                $mensaje = 'Producto eliminado exitosamente';
                $tipo_mensaje = 'success';
            } else {
                $mensaje = 'Error al eliminar el producto';
                $tipo_mensaje = 'danger';
            }
            break;
    }
}

$productos = $producto->obtenerTodos();
$tipos = $tipoProducto->obtenerTodos();
?>
