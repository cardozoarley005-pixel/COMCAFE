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

$datos = json_decode(file_get_contents('php://input'), true);
$correo = trim($datos['correo'] ?? '');
$password = $datos['password'] ?? '';

if (empty($correo) || empty($password)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Debes ingresar correo y contraseña']);
    exit();
}

try {
    $usuarioModel = new Usuario();
    $usuario = $usuarioModel->buscarPorCorreo($correo);

    if ($usuario && password_verify($password, $usuario['password'])) {
        $_SESSION['usuario_id'] = $usuario['id'];
        $_SESSION['usuario_nombre'] = $usuario['nombre'];
        $_SESSION['usuario_rol'] = $usuario['rol'];

        http_response_code(200);
        echo json_encode([
            'success' => true,
            'message' => 'Bienvenido, ' . $usuario['nombre'],
            'usuario' => [
                'id'     => $usuario['id'],
                'nombre' => $usuario['nombre'],
                'correo' => $usuario['correo'],
                'rol'    => $usuario['rol']
            ]
        ]);
    } else {
        http_response_code(401);
        echo json_encode([
            'success' => false,
            'message' => 'Correo o contraseña incorrectos'
        ]);
    }
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Error interno al autenticar usuario',
        'detalle' => $e->getMessage()
    ]);
}