<?php
// modelos/Parametro.php
require_once __DIR__ . '/Conexion.php';

class Parametro {
    private $db;

    public function __construct() {
        $conexion = new Conexion();
        $this->db = $conexion->conectar();
    }

    public function obtenerVigente() {
        $sql = "SELECT * FROM parametros_liquidacion ORDER BY id DESC LIMIT 1";
        $stmt = $this->db->query($sql);
        return $stmt->fetch();
    }

    public function actualizar($datos) {
        $sql = "INSERT INTO parametros_liquidacion (precio_carga, factor_base, humedad_maxima) 
                VALUES (:precio_carga, :factor_base, :humedad_maxima)";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':precio_carga'   => $datos['precio_carga'],
            ':factor_base'    => $datos['factor_base'] ?? 94,
            ':humedad_maxima' => $datos['humedad_maxima'] ?? 12.0
        ]);
        return $this->db->lastInsertId();
    }
}