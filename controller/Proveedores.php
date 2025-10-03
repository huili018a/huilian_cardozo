<?php
header('Content-Type: application/json');

require_once '../config/conexion.php';
require_once '../model/Proveedores.php';

$proveedor = new Proveedor();

$body = json_decode(file_get_contents("php://input"), true);

switch ($_GET["op"]) {
    case "GetAll":
        $datos = $proveedor->get_proveedor();
        echo json_encode($datos);
    break;

    case "GetId":
        $datos = $proveedor->get_proveedor_x_id($body["id_proveedor"]);
        echo json_encode($datos);
    break;

    case "Insert":
        $datos = $proveedor->insert_proveedor(
            $body["nombres"], 
            $body["ap"], 
            $body["celular"]
       
        );
        echo json_encode("Proveedor agregado");
    break; 

    case "Update":
        $datos = $proveedor->update_proveedor(
            $body["id_proveedor"], 
            $body["nombres"], 
            $body["ap"], 
            $body["celular"]
        );
        echo json_encode("Proveedor actualizado");
    break;
   
    case "Delete":
        $datos = $proveedor->delete_proveedor($body["id_proveedor"]);
        echo json_encode("Proveedor eliminado");
    break;
}
?>
