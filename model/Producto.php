<?php
class Producto extends Conectar {

    public function get_producto() {
        $conectar = parent::conexion();
        parent::set_names();
        $sql = "SELECT * FROM productos WHERE estado='A'";
        $sql = $conectar->prepare($sql);
        $sql->execute();
        return $resultado = $sql->fetchAll(PDO::FETCH_ASSOC);
    }

    public function get_producto_x_id($id_producto) {
        $conectar = parent::conexion();
        parent::set_names();
        $sql = "SELECT * FROM productos WHERE estado='A' AND id_producto = ?";
        $sql = $conectar->prepare($sql);
        $sql->bindValue(1, $id_producto);
        $sql->execute();
        return $resultado = $sql->fetchAll(PDO::FETCH_ASSOC);
    }

    // Obtener productos por proveedor
    public function get_producto_x_proveedor($id_proveedor) {
        $conectar = parent::conexion();
        parent::set_names();
        $sql = "SELECT * FROM productos WHERE estado='A' AND id_proveedor = ?";
        $sql = $conectar->prepare($sql);
        $sql->bindValue(1, $id_proveedor);
        $sql->execute();
        return $resultado = $sql->fetchAll(PDO::FETCH_ASSOC);
    }

    public function insert_producto($id_proveedor, $marca, $talla, $modelo) {
        $conectar = parent::conexion();
        parent::set_names();
        $sql = "INSERT INTO productos (id_producto, id_proveedor, marca, talla, modelo, estado) 
                VALUES (NULL, ?, ?, ?, ?, 'A')";
        $sql = $conectar->prepare($sql);
        $sql->bindValue(1, $id_proveedor);
        $sql->bindValue(2, $marca);
        $sql->bindValue(3, $talla);
        $sql->bindValue(4, $modelo);
        $sql->execute();
        return $resultado = $sql->fetchAll(PDO::FETCH_ASSOC);
    }

    public function update_producto($id_producto, $id_proveedor, $marca, $talla, $modelo) {
        $conectar = parent::conexion();
        parent::set_names();
        $sql = "UPDATE productos 
                   SET id_proveedor = ?, marca = ?, talla = ?, modelo = ?, estado = 'A' 
                 WHERE id_producto = ?";
        $sql = $conectar->prepare($sql);
        $sql->bindValue(1, $id_proveedor);
        $sql->bindValue(2, $marca);
        $sql->bindValue(3, $talla);
        $sql->bindValue(4, $modelo);
        $sql->bindValue(5, $id_producto);
        $sql->execute();
        return $resultado = $sql->fetchAll(PDO::FETCH_ASSOC);
    }   

    public function delete_producto($id_producto) {
        $conectar = parent::conexion();
        parent::set_names();
        
        $sql = "UPDATE productos SET estado = 'I' WHERE id_producto = ?";
        $sql = $conectar->prepare($sql);
        $sql->bindValue(1, $id_producto);
        $sql->execute();
        return $resultado = $sql->fetchAll(PDO::FETCH_ASSOC);
    }   
}
?>
