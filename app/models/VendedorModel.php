<?php
require_once __DIR__ . '/../../config/conex.php';

class VendedorModel extends Conexion {
    public function listar() {
        $conexion = Conexion::conectar();
        $stmt = $conexion->prepare("SELECT id, cedula, nombre, apellido, password, estatus AS status, cod_rol FROM usuarios ORDER BY id DESC");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function crear($data) {
        $conexion = Conexion::conectar();
        $stmt = $conexion->prepare("INSERT INTO usuarios (cedula, nombre, apellido, password, estatus, cod_rol) VALUES (?, ?, ?, ?, ?, ?)");
        return $stmt->execute([$data['cedula'], $data['nombre'], $data['apellido'], $data['password'], $data['status'], $data['cod_rol']]);
    }

    public function editar($data) {
        $conexion = Conexion::conectar();
        $stmt = $conexion->prepare("UPDATE usuarios SET cedula=?, nombre=?, apellido=?, password=?, estatus=?, cod_rol=? WHERE id=?");
        return $stmt->execute([$data['cedula'], $data['nombre'], $data['apellido'], $data['password'], $data['status'], $data['cod_rol'], $data['id']]);
    }

    public function eliminar($id) {
        $conexion = Conexion::conectar();
        $stmt = $conexion->prepare("DELETE FROM usuarios WHERE id=?");
        return $stmt->execute([$id]);
    }
}
?>
