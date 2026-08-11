<?php
/**
 * registro.php
 * -----------------------------------------------------------------
 * Endpoint de la API: registra un nuevo usuario, guardando su
 * contraseña como un hash (nunca en texto plano).
 *
 * No es parte estricta del requerimiento de la evidencia (que solo
 * pide un servicio de login), pero se agrega para poder crear
 * usuarios de prueba fácilmente desde Postman, sin tener que
 * insertarlos a mano en la base de datos.
 * -----------------------------------------------------------------
 */

require "conexion.php";

header("Content-Type: application/json");

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(["exito" => false, "mensaje" => "Método no permitido. Usar POST."]);
    exit;
}

$datosRecibidos = json_decode(file_get_contents("php://input"), true);

$documento = isset($datosRecibidos['documento']) ? trim($datosRecibidos['documento']) : '';
$nombres   = isset($datosRecibidos['nombres'])   ? trim($datosRecibidos['nombres'])   : '';
$apellidos = isset($datosRecibidos['apellidos']) ? trim($datosRecibidos['apellidos']) : '';
$correo    = isset($datosRecibidos['correo'])    ? trim($datosRecibidos['correo'])    : '';
$telefono  = isset($datosRecibidos['telefono'])  ? trim($datosRecibidos['telefono'])  : '';
$clave     = isset($datosRecibidos['clave'])     ? trim($datosRecibidos['clave'])     : '';

// Validamos que los campos obligatorios hayan llegado.
if ($nombres === '' || $correo === '' || $clave === '') {
    http_response_code(400);
    echo json_encode(["exito" => false, "mensaje" => "nombres, correo y clave son obligatorios."]);
    exit;
}

// Revisamos que no exista ya un usuario con ese correo.
$stmt = mysqli_prepare($conexion, "SELECT id_usuario FROM usuarios WHERE correo = ?");
mysqli_stmt_bind_param($stmt, "s", $correo);
mysqli_stmt_execute($stmt);
mysqli_stmt_store_result($stmt);

if (mysqli_stmt_num_rows($stmt) > 0) {
    http_response_code(409); // Conflict
    echo json_encode(["exito" => false, "mensaje" => "Ya existe un usuario registrado con ese correo."]);
    exit;
}

// password_hash() genera un hash seguro (bcrypt) de la contraseña.
// Nunca se guarda la contraseña en texto plano en la base de datos.
$claveHasheada = password_hash($clave, PASSWORD_DEFAULT);

$stmt = mysqli_prepare(
    $conexion,
    "INSERT INTO usuarios (documento, nombres, apellidos, correo, clave, telefono, fecha_registro)
     VALUES (?, ?, ?, ?, ?, ?, NOW())"
);
mysqli_stmt_bind_param($stmt, "ssssss", $documento, $nombres, $apellidos, $correo, $claveHasheada, $telefono);
mysqli_stmt_execute($stmt);

mysqli_close($conexion);

http_response_code(201); // Created
echo json_encode(["exito" => true, "mensaje" => "Usuario registrado correctamente."]);
?>
