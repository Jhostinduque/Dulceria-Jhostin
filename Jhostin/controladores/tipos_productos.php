<?php
require_once 'modelos/TipoProducto.php';

$tipoProducto = new TipoProducto();
$mensaje = '';
$tipo_mensaje = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $accion = $_POST['accion'];
    
    switch ($accion) {
        case 'crear':
            if ($tipoProducto->crear($_POST['nombre'], $_POST['descripcion'])) {
                $mensaje = 'Tipo de producto creado exitosamente';
                $tipo_mensaje = 'success';
            } else {
                $mensaje = 'Error al crear el tipo de producto';
                $tipo_mensaje = 'danger';
            }
            break;
            
        case 'actualizar':
            if ($tipoProducto->actualizar($_POST['id'], $_POST['nombre'], $_POST['descripcion'])) {
                $mensaje = 'Tipo de producto actualizado exitosamente';
                $tipo_mensaje = 'success';
            } else {
                $mensaje = 'Error al actualizar el tipo de producto';
                $tipo_mensaje = 'danger';
            }
            break;
            
        case 'eliminar':
            if ($tipoProducto->eliminar($_POST['id'])) {
                $mensaje = 'Tipo de producto eliminado exitosamente';
                $tipo_mensaje = 'success';
            } else {
                $mensaje = 'Error al eliminar el tipo de producto';
                $tipo_mensaje = 'danger';
            }
            break;
    }
}

$tipos = $tipoProducto->obtenerTodos();
?>
