<?php
class Proveedor extends Conectar {

    public function get_proveedor() {
        $conectar = parent::conexion();
        parent::set_names();
        $sql = "SELECT * FROM proveedores WHERE estado='A'";
        $sql = $conectar->prepare($sql);
        $sql->execute();
        return $resultado = $sql->fetchAll(PDO::FETCH_ASSOC);
    }

    public function get_proveedor_x_id($id_proveedor) {
        $conectar = parent::conexion();
        parent::set_names();
        $sql = "SELECT * FROM proveedores WHERE estado='A' AND id_proveedor = ?";
        $sql = $conectar->prepare($sql);
        $sql->bindValue(1, $id_proveedor);
        $sql->execute();
        return $resultado = $sql->fetchAll(PDO::FETCH_ASSOC);
    }

    public function insert_proveedor($nombres, $ap, $celular) {
    $conectar = parent::conexion();
    parent::set_names();
    $sql = "INSERT INTO proveedores (id_proveedor, nombres, ap, celular, estado) 
        VALUES (NULL, ?, ?, ?, 'A')";
    $stmt = $conectar->prepare($sql);
    $stmt->bindValue(1, $nombres);
    $stmt->bindValue(2, $ap);
    $stmt->bindValue(3, $celular);
    $stmt->execute();
    // No se retorna fetchAll en un insert
    return true;
    } 

    public function update_proveedor($id_proveedor, $nombres, $ap, $celular) {
        $conectar = parent::conexion();
        parent::set_names();
        $sql = "UPDATE proveedores SET nombres=:nombres, ap=:ap, celular=:celular WHERE id_proveedor=:id_proveedor";
        $stmt = $conectar->prepare($sql);
        $stmt->execute([
            ':nombres' => $nombres,
            ':ap' => $ap,
            ':celular' => $celular,
            ':id_proveedor' => $id_proveedor
        ]);
        // No se retorna fetchAll en un update
        return true;
    }

    public function delete_proveedor($id_proveedor) {
    $conectar = parent::conexion();
    parent::set_names(); 
    $sql = "UPDATE proveedores SET estado = 'I' WHERE id_proveedor = ?";
    $stmt = $conectar->prepare($sql);
    $stmt->bindValue(1, $id_proveedor);
    $stmt->execute();
    // No se retorna fetchAll en un update/delete
    return true;
    }
}
?>
