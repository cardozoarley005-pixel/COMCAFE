<?php
// controladores/CaficultorController.php
header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/../modelos/Caficultor.php';
// require_once __DIR__ . '/../middleware/auth.php';
// verificarSesion(); // Descomenta cuando conectes el login con $_SESSION['usuario_id']

$metodo = $_SERVER['REQUEST_METHOD'];

try {
    $caficultorModel = new Caficultor();

    if ($metodo === 'GET') {
        if (!empty($_GET['cedula'])) {
            $caficultor = $caficultorModel->buscarPorCedula(trim($_GET['cedula']));
            if ($caficultor) {
                http_response_code(200);
                echo json_encode(['success' => true, 'data' => $caficultor]);
            } else {
                http_response_code(404);
                echo json_encode(['success' => false, 'message' => 'Caficultor no encontrado']);
            }
        } else {
            $lista = $caficultorModel->listar();
            http_response_code(200);
            echo json_encode(['success' => true, 'data' => $lista]);
        }

    } elseif ($metodo === 'POST') {
        $datos = json_decode(file_get_contents('php://input'), true);

        if (empty($datos['cedula']) || empty($datos['nombre'])) {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'Cédula y nombre son obligatorios']);
            exit();
        }

        // Evitar duplicados por cédula
        if ($caficultorModel->buscarPorCedula(trim($datos['cedula']))) {
            http_response_code(409);
            echo json_encode(['success' => false, 'message' => 'Ya existe un caficultor registrado con esa cédula']);
            exit();
        }

        $id = $caficultorModel->crear($datos);
        http_response_code(201);
        echo json_encode([
            'success' => true,
            'message' => 'Caficultor registrado correctamente',
            'id'      => $id
        ]);

    } else {
        http_response_code(405);
        echo json_encode(['success' => false, 'message' => 'Método HTTP no permitido']);
    }

} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Error de base de datos en caficultores',
        'detalle' => $e->getMessage()
    ]);
}