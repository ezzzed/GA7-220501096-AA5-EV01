<?php
/**
 * login.php
 * -----------------------------------------------------------------
 * Endpoint de la API: recibe correo + clave (por POST, en formato
 * JSON), valida las credenciales contra la base de datos, y
 * responde con un mensaje de autenticación satisfactoria o de error.
 *
 * Requerimiento de la evidencia AA5-EV01:
 * "El servicio recibirá un usuario y una contraseña, si la
 *  autenticación es correcta saldrá un mensaje de autenticación
 *  satisfactoria, en caso contrario, debe devolver error en la
 *  autenticación."
 * -----------------------------------------------------------------
 */

require "conexion.php";

// Le decimos al cliente (Postman, un front-end, etc.) que la
// respuesta va a venir en formato JSON.
header("Content-Type: application/json");

// Este endpoint solo acepta el método POST. Si llega por GET u otro
// método, respondemos con error 405 (Method Not Allowed).
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode([
        "exito" => false,
        "mensaje" => "Método no permitido. Usar POST."
    ]);
    exit;
}

// Leemos el cuerpo de la petición (raw body) y lo interpretamos
// como JSON. Esto es lo que Postman envía cuando el Body está en
// modo "raw" con tipo "JSON".
$datosRecibidos = json_decode(file_get_contents("php://input"), true);

$correo = isset($datosRecibidos['correo']) ? trim($datosRecibidos['correo']) : '';
$clave  = isset($datosRecibidos['clave'])  ? trim($datosRecibidos['clave'])  : '';

// Validamos que ambos campos hayan llegado con contenido.
if ($correo === '' || $clave === '') {
    http_response_code(400); // Bad Request
    echo json_encode([
        "exito" => false,
        "mensaje" => "Debe enviar correo y clave."
    ]);
    exit;
}

// Buscamos al usuario por su correo. Usamos consulta preparada para
// evitar inyección SQL.
$stmt = mysqli_prepare($conexion, "SELECT id_usuario, nombres, apellidos, correo, clave FROM usuarios WHERE correo = ?");
mysqli_stmt_bind_param($stmt, "s", $correo);
mysqli_stmt_execute($stmt);
$resultado = mysqli_stmt_get_result($stmt);
$usuario = mysqli_fetch_assoc($resultado);

mysqli_close($conexion);

// Si no existe un usuario con ese correo, o la contraseña no
// coincide con el hash guardado, devolvemos error de autenticación.
// password_verify() compara el texto plano contra el hash sin
// necesidad de desencriptarlo (los hashes de bcrypt no se desencriptan).
if (!$usuario || !password_verify($clave, $usuario['clave'])) {
    http_response_code(401); // Unauthorized
    echo json_encode([
        "exito" => false,
        "mensaje" => "Error en la autenticación: usuario o contraseña incorrectos."
    ]);
    exit;
}

// Si llegamos hasta acá, las credenciales son correctas.
http_response_code(200);
echo json_encode([
    "exito" => true,
    "mensaje" => "Autenticación satisfactoria.",
    "usuario" => [
        "id" => $usuario['id_usuario'],
        "nombres" => $usuario['nombres'],
        "apellidos" => $usuario['apellidos'],
        "correo" => $usuario['correo'],
    ]
]);
?>
