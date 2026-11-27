<?php
// controladores/LoginController.php
header('Content-Type: application/json; charset=utf-8');
session_start();
require_once __DIR__ . '/../modelos/Usuario.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Método no permitido']);
    exit();
}

try {
    $datos = json_decode(file_get_contents('php://input'), true);

    if (empty($datos['correo']) || empty($datos['password'])) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Ingresa correo y contraseña']);
        exit();
    }

    $usuarioModel = new Usuario();
    $usuario = $usuarioModel->buscarPorCorreo(trim($datos['correo']));

    if (!$usuario || !password_verify($datos['password'], $usuario['password'])) {
        http_response_code(401);
        echo json_encode(['success' => false, 'message' => 'Credenciales incorrectas']);
        exit();
    }

    // Guardar datos en la sesión activa
    $_SESSION['usuario_id']     = $usuario['id'];
    $_SESSION['usuario_nombre'] = $usuario['nombre'];
    $_SESSION['usuario_rol']    = $usuario['rol'];

    http_response_code(200);
    echo json_encode([
        'success' => true,
        'message' => 'Bienvenido a COMCAFE',
        'usuario' => [
            'id'     => $usuario['id'],
            'nombre' => $usuario['nombre'],
            'rol'    => $usuario['rol']
        ]
    ]);

} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Error de conexión al iniciar sesión']);
}