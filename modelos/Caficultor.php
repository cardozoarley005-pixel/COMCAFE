<?php
// modelos/Caficultor.php
require_once __DIR__ . '/Conexion.php';

class Caficultor {
    private $db;

    public function __construct() {
        $conexion = new Conexion();
        $this->db = $conexion->conectar();
    }

    public function listar() {
        $sql = "SELECT * FROM caficultores ORDER BY nombre ASC";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }

    public function buscarPorCedula($cedula) {
        $sql = "SELECT * FROM caficultores WHERE cedula = :cedula LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':cedula' => $cedula]);
        return $stmt->fetch();
    }

    public function crear($datos) {
        $sql = "INSERT INTO caficultores (cedula, nombre, apellido, telefono, finca, vereda) 
                VALUES (:cedula, :nombre, :apellido, :telefono, :finca, :vereda)";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':cedula'   => $datos['cedula'],
            ':nombre'   => $datos['nombre'],
            ':apellido' => $datos['apellido'] ?? '',
            ':telefono' => $datos['telefono'] ?? '',
            ':finca'    => $datos['finca'] ?? '',
            ':vereda'   => $datos['vereda'] ?? ''
        ]);
        return $this->db->lastInsertId();
    }
}