<?php
// modelos/Compra.php
require_once __DIR__ . '/Conexion.php';

class Compra {
    private $db;

    public function __construct() {
        $conexion = new Conexion();
        $this->db = $conexion->conectar();
    }

    public function guardar($datos) {
        $sql = "INSERT INTO compras (
                    cedula_caficultor, nombre_caficultor, finca, tipo_cafe, 
                    sacos, peso_bruto, tara, peso_neto, humedad, broca, 
                    defectos, factor, ajuste_factor, 
                    descuento_humedad, precio_final_kg, total_neto
                ) VALUES (
                    :cedula, :nombre, :finca, :tipo_cafe, 
                    :sacos, :peso_bruto, :tara, :peso_neto, :humedad, :broca, 
                    :defectos, :factor, :ajuste_factor, 
                    :descuento_humedad, :precio_final_kg, :total_neto
                )";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':cedula'            => $datos['cedula'],
            ':nombre'            => $datos['nombre'],
            ':finca'             => $datos['finca'] ?? '',
            ':tipo_cafe'         => $datos['tipo_cafe'] ?? 'pergamino',
            ':sacos'             => $datos['sacos'],
            ':peso_bruto'        => $datos['peso_bruto'],
            ':tara'              => $datos['tara'],
            ':peso_neto'         => $datos['peso_neto'],
            ':humedad'           => $datos['humedad'],
            ':broca'             => $datos['broca'] ?? 0,
            ':defectos'          => $datos['defectos'] ?? 0,
            ':factor'            => $datos['factor'],
            ':ajuste_factor'     => $datos['ajuste_factor'] ?? 0,
            ':descuento_humedad' => $datos['descuento_humedad'] ?? 0,
            ':precio_final_kg'   => $datos['precio_final_kg'],
            ':total_neto'        => $datos['total_neto']
        ]);

        return $this->db->lastInsertId();
    }

    public function listar() {
        $sql = "SELECT * FROM compras ORDER BY id DESC";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }
}