<?php
/**
 * conexion.php
 * -----------------------------------------------------------------
 * Conexión a la base de datos registro_usuarios, usada por la API
 * de autenticación (login.php y registro.php).
 * -----------------------------------------------------------------
 */

$servidor = "localhost";
$usuario  = "root";
$clave    = "";
$baseDatos = "registro_usuarios";

$conexion = mysqli_connect($servidor, $usuario, $clave, $baseDatos);

if (!$conexion) {
    // Si algo falla acá, la API responde con un JSON de error en vez
    // de un mensaje HTML, para que Postman (o cualquier cliente)
    // pueda leerlo de forma consistente.
    http_response_code(500);
    header("Content-Type: application/json");
    echo json_encode([
        "exito" => false,
        "mensaje" => "Error de conexión a la base de datos."
    ]);
    exit;
}

mysqli_set_charset($conexion, "utf8mb4");
?>
