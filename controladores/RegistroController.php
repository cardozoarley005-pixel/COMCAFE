<?php
// controladores/RegistroController.php
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/../modelos/Usuario.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Método no permitido']);
    exit();
}

try {
    $datos = json_decode(file_get_contents('php://input'), true);

    if (empty($datos['nombre']) || empty($datos['correo']) || empty($datos['password'])) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Nombre, correo y contraseña son obligatorio']);
        exit();
    }

    $usuarioModel = new Usuario();

    if ($usuarioModel->buscarPorCorreo(trim($datos['correo']))) {
        http_response_code(409);
        echo json_encode(['success' => false, 'message' => 'El correo ya está registrado']);
        exit();
    }

    $id = $usuarioModel->registrar([
        'nombre'   => trim($datos['nombre']),
        'apellido' => trim($datos['apellido'] ?? ''),
        'correo'   => trim($datos['correo']),
        'password' => $datos['password'],
        'rol'      => $datos['rol'] ?? 'comprador'
    ]);

    http_response_code(201);
    echo json_encode([
        'success' => true,
        'message' => 'Usuario registrado correctamente',
        'id'      => $id
    ]);

} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Error al registrar usuario', 'detalle' => $e->getMessage()]);
}