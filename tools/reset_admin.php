<?php
// Uso (desde la carpeta SRC):  php tools/reset_admin.php correo@ejemplo.com NuevaContraseña
// Crea un administrador con ese correo, o si ya existe le cambia la contraseña y lo reactiva.

if (PHP_SAPI !== 'cli') {
    exit("Este script solo se ejecuta desde la terminal.\n");
}
if ($argc < 3) {
    exit("Uso: php tools/reset_admin.php correo contraseña\n");
}

require __DIR__ . '/../includes/jsondb.php';

[, $email, $password] = $argv;

$db = new JsonDB(__DIR__ . '/../data/db.json');
$hash = password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]);
$buscado = mb_strtolower($email, 'UTF-8');
$coincide = fn(array $u): bool => mb_strtolower((string) $u['email'], 'UTF-8') === $buscado;

if ($db->update('usuarios', $coincide, ['psswd' => $hash, 'activo' => 1, 'id_rol' => 1]) > 0) {
    echo "Listo: se actualizó la contraseña de $email (y quedó como administrador).\n";
} else {
    $db->insert('usuarios', [
        'id_rol' => 1, 'id_area' => 1, 'activo' => 1,
        'nombre' => 'ADMIN', 'apellido_pat' => 'SISTEMA', 'apellido_mat' => 'COLEGIO',
        'email' => $email, 'telefono' => '0000000000', 'psswd' => $hash,
        'token_activation' => null, 'token_expiration' => null, 'fecha' => date('Y-m-d H:i:s'),
    ]);
    echo "Listo: se creó el administrador $email.\n";
}
echo "Archivo de datos: " . realpath(__DIR__ . '/../data/db.json') . "\n";
