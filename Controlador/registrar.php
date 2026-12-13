<?php
session_start();
header('Content-Type: application/json; charset=utf-8');

$inputJSON = file_get_contents('php://input');
$datos = json_decode($inputJSON, true);

if (!$datos || !isset($datos['usuario']) || !isset($datos['password'])) {
    http_response_code(400);
    echo json_encode(["error" => "Datos incompletos."]);
    exit;
}

$usuario = trim($datos['usuario']);
$password = trim($datos['password']);

// validacion: El nombre de usuario DEBE tener entre 3 y 20 caracteres, y SOLO puede contener letras mayúsculas, minúsculas, números y guiones bajos
if (!preg_match('/^[a-zA-Z0-9_]{3,20}$/', $usuario)) {
    http_response_code(400);
    echo json_encode(["error" => "El usuario debe tener de 3 a 20 caracteres. Solo letras, números y guion bajo."]);
    exit;
}

if (strlen($password) < 4) {
    http_response_code(400);
    echo json_encode(["error" => "La contraseña debe tener mínimo 4 caracteres."]);
    exit;
}

$archivo = __DIR__ . '/usuarios.json';

// si no se crea el archivo usuarios.json, no pasa nada php se da cuenta de que no existe y crea un archivo nuevo, listo para usar
if (!file_exists($archivo)) {
    file_put_contents($archivo, json_encode([], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
}

$usuarios = json_decode(file_get_contents($archivo), true);

if (!is_array($usuarios)) {
    $usuarios = [];
}

// recorrere a cada usuario ya registrado y si existe un usuario registrado con el mismo nombre debe elegir otro nombre
foreach ($usuarios as $user) {
    if (isset($user['usuario']) && strtolower($user['usuario']) === strtolower($usuario)) {
        http_response_code(409);
        echo json_encode(["error" => "Ese usuario ya existe. Usa otro nombre."]);
        exit;
    }
}

$nuevoUsuario = [
    "usuario" => $usuario,
    "password" => password_hash($password, PASSWORD_DEFAULT)
];

$usuarios[] = $nuevoUsuario;

$guardado = file_put_contents(
    $archivo,
    json_encode($usuarios, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE),
    // LoCK_EX bloqueo exclusivo, sirve para poner a un usuario en espera (en milisegundos) si dos personas se registraron al mismo tiempo
    LOCK_EX
);

if ($guardado === false) {
    http_response_code(500);
    echo json_encode(["error" => "No se pudo guardar el usuario."]);
    exit;
}

// Guarda el nombre del usuario en el servidor para mantener su sesión activa
$_SESSION['usuario'] = $usuario;

echo json_encode([
    "success" => true,
    "mensaje" => "Cuenta creada correctamente.",
    "usuario" => $usuario
]);
?>
