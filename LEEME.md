# GameTestPro - API de Autenticación
Evidencia GA7-220501096-AA5-EV01 (API) / AA5-EV02 (Testing con Postman)

## Requisitos
- XAMPP (Apache + MySQL + PHP), ya lo tenés funcionando
- Postman instalado

## Paso 1: Copiar el proyecto a XAMPP
Copiá toda esta carpeta `GameTestPro-API-Auth` dentro de `C:\xampp\htdocs\`

## Paso 2: Preparar la base de datos
1. Con MySQL corriendo, abrí `http://localhost/phpmyadmin`
2. Seleccioná la base **`registro_usuarios`** (NO game_test_pro, es otra base distinta)
3. Pestaña SQL, pegá el contenido de `script_bd.sql`, y ejecutá
4. Esto agrega la columna `clave` a la tabla `usuarios`, y les pone la contraseña de prueba `123456` (hasheada) a los 2 usuarios que ya tenías: `logan@test.com` y `jackson@test.com`

## Paso 3: Arrancar Apache
En el Panel de XAMPP, click en **Start** al lado de Apache (si no está corriendo ya)

## Paso 4: Probar con Postman

### Opción rápida: importar la colección
1. Abrí Postman
2. **Import** → arrastrá el archivo `GameTestPro-Auth.postman_collection.json`
3. Ya te quedan armadas 3 peticiones: Login correcto, Login con clave incorrecta, y Registro de un usuario nuevo
4. Simplemente hacé click en **Send** en cada una

### Opción manual (si preferís armarlo vos mismo, para el video)
**POST** `http://localhost/GameTestPro-API-Auth/login.php`
- Headers: `Content-Type: application/json`
- Body (raw, JSON):
```json
{
    "correo": "logan@test.com",
    "clave": "123456"
}
```
- Respuesta esperada (200 OK):
```json
{
    "exito": true,
    "mensaje": "Autenticación satisfactoria.",
    "usuario": { "id": 2, "nombres": "logan", "apellidos": "parker", "correo": "logan@test.com" }
}
```

Probá también con una clave incorrecta, para mostrar el caso de error (401):
```json
{
    "correo": "logan@test.com",
    "clave": "clave-mala"
}
```
Respuesta esperada:
```json
{
    "exito": false,
    "mensaje": "Error en la autenticación: usuario o contraseña incorrectos."
}
```

**POST** `http://localhost/GameTestPro-API-Auth/registro.php` (opcional, para crear un usuario nuevo)
- Body (raw, JSON):
```json
{
    "documento": "1122334455",
    "nombres": "Carlos",
    "apellidos": "Pineda",
    "correo": "carlos@test.com",
    "telefono": "3009998877",
    "clave": "miclave123"
}
```

## Para el video de AA5-EV02
Grabá tu pantalla (con audio, explicando qué estás haciendo) mostrando:
1. El endpoint `login.php` con credenciales correctas → respuesta de autenticación satisfactoria
2. El endpoint `login.php` con una contraseña incorrecta → respuesta de error
3. (Opcional) El endpoint `registro.php` creando un usuario nuevo
4. Mostrá también el código PHP en el editor mientras explicás qué hace cada endpoint

## Qué cumple esta evidencia
- Servicio web (API REST) que recibe usuario (correo) y contraseña
- Si la autenticación es correcta: responde con mensaje de autenticación satisfactoria
- Si es incorrecta: responde con error en la autenticación
- El código contiene comentarios explicando cada bloque
- Las contraseñas se almacenan como hash (bcrypt), nunca en texto plano — buena práctica de seguridad
- Proyecto creado con herramientas de versionamiento (falta el paso de subirlo a GitHub)
