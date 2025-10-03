<?php 
header('Content-Type: application/json');

require_once '../config/conexion.php';
require_once '../model/Producto.php';

$producto = new Producto();
$body = json_decode(file_get_contents("php://input"), true);

switch($_GET["op"]){
    case "GetAll":
        $datos = $producto->get_producto();
        echo json_encode($datos);
    break;

    case "GetId":
        $datos = $producto->get_producto_x_id($body["id_producto"]);
        echo json_encode($datos);
    break;

    case "GetxProveedor":
        $datos = $producto->get_producto_x_proveedor($body["id_proveedor"]);
        echo json_encode($datos);
    break;

    case "Insert":
        $datos = $producto->insert_producto(
            $body["id_proveedor"], 
            $body["marca"], 
            $body["talla"], 
            $body["modelo"], 
     
        );
        echo json_encode("Producto Agregado");
    break;

    case "Update":
        $datos = $producto->update_producto(
            $body["id_producto"], 
            $body["id_proveedor"], 
            $body["marca"], 
            $body["talla"], 
            $body["modelo"], 
         
        );
        echo json_encode("Producto Actualizado");
    break;

    case "Delete":
        $datos = $producto->delete_producto($body["id_producto"]);
        echo json_encode("Producto Eliminado");
    break;
}
?>
