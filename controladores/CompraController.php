<?php
// controladores/CompraController.php
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/../middleware/auth.php';
verificarSesion();
require_once __DIR__ . '/../modelos/Compra.php';

$metodo = $_SERVER['REQUEST_METHOD'];

try {
    $compraModel = new Compra();

    if ($metodo === 'GET') {
        $compras = $compraModel->listar();
        echo json_encode([
            'success' => true,
            'data'    => $compras
        ]);
        exit();
    }

    if ($metodo === 'POST') {
        $datos = json_decode(file_get_contents('php://input'), true);

        if (!$datos || empty($datos['cedula']) || empty($datos['nombre'])) {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'Datos de compra incompletos']);
            exit();
        }

        $id = $compraModel->guardar($datos);

        http_response_code(201);
        echo json_encode([
            'success' => true,
            'message' => 'Compra registrada con éxito en MySQL',
            'id'      => $id
        ]);
        exit();
    }

    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Método no permitido']);

} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Error de base de datos al procesar la compra',
        'detalle' => $e->getMessage()
    ]);
}