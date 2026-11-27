<?php
// modelos/Usuario.php
require_once __DIR__ . '/Conexion.php';

class Usuario {
    private $db;

    public function __construct() {
        $conexion = new Conexion();
        $this->db = $conexion->conectar();
    }

    public function buscarPorCorreo($correo) {
        $sql = "SELECT * FROM usuarios WHERE correo = :correo LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':correo' => $correo]);
        return $stmt->fetch();
    }

    public function registrar($datos) {
        $sql = "INSERT INTO usuarios (nombre, correo, password, rol) 
                VALUES (:nombre, :correo, :password, :rol)";
        $stmt = $this->db->prepare($sql);
        $hash = password_hash($datos['password'], PASSWORD_DEFAULT);

        $stmt->execute([
            ':nombre'   => $datos['nombre'],
            ':correo'   => $datos['correo'],
            ':password' => $hash,
            ':rol'      => $datos['rol'] ?? 'operador'
        ]);

        return $this->db->lastInsertId();
    }
}