<?php
// controladores/LogoutController.php
header('Content-Type: application/json; charset=utf-8');
session_start();
session_unset();
session_destroy();

http_response_code(200);
echo json_encode([
    'success' => true,
    'message' => 'Sesión cerrada correctamente'
]);