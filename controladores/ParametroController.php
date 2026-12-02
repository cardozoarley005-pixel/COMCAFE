<?php
// controladores/ParametroController.php
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/../middleware/auth.php';
verificarSesion();
require_once __DIR__ . '/../modelos/Parametro.php';

$metodo = $_SERVER['REQUEST_METHOD'];

try {
    $parametroModel = new Parametro();

    if ($metodo === 'GET') {
        $parametros = $parametroModel->obtenerVigente();
        if ($parametros) {
            http_response_code(200);
            echo json_encode(['success' => true, 'data' => $parametros]);
        } else {
            http_response_code(200);
            echo json_encode([
                'success' => true,
                'data'    => [
                    'precio_carga'   => 2000000,
                    'factor_base'    => 94,
                    'humedad_maxima' => 12.0
                ]
            ]);
        }

    } elseif ($metodo === 'POST') {
        $datos = json_decode(file_get_contents('php://input'), true);

        if (empty($datos['precio_carga']) || $datos['precio_carga'] <= 0) {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'El precio de la carga debe ser mayor a cero']);
            exit();
        }

        $id = $parametroModel->actualizar($datos);
        http_response_code(201);
        echo json_encode([
            'success' => true,
            'message' => 'Parámetros del día actualizados correctamente',
            'id'      => $id
        ]);

    } else {
        http_response_code(405);
        echo json_encode(['success' => false, 'message' => 'Método no permitido']);
    }

} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Error al consultar o actualizar parámetros',
        'detalle' => $e->getMessage()
    ]);
}