-- ============================================
-- Script_BD: registro_usuarios
-- Módulo: API de autenticación
-- Evidencia GA7-220501096-AA5-EV01/EV02
-- ============================================

USE registro_usuarios;

-- Agregamos la columna de contraseña a la tabla que ya existía.
-- Se guarda como VARCHAR(255) porque los hashes de bcrypt (los que
-- genera password_hash() de PHP) ocupan 60 caracteres, pero se deja
-- margen por si en el futuro se usa un algoritmo con hash más largo.
ALTER TABLE usuarios
    ADD COLUMN clave VARCHAR(255) NOT NULL DEFAULT '' AFTER correo;

-- Le seteamos una contraseña de prueba ("123456") a los 2 usuarios
-- que ya existían, para poder probar el login sin tener que
-- registrar un usuario nuevo primero.
-- Este valor es un HASH (no la contraseña en texto plano) generado
-- con el mismo algoritmo que usa la API (bcrypt), así que el login
-- funciona probando la contraseña real: 123456
UPDATE usuarios SET clave = '$2b$12$HnD2qCWrVJ9yG3xCDU9creVeyTtHPZsd7rkBf7enPSBCPU3rU49aq'
WHERE correo IN ('logan@test.com', 'jackson@test.com');
