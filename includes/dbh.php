<?php

// Antes: conexión PDO a MySQL (registro_cobros).
// Ahora: la información se guarda en data/db.json mediante JsonDB.
// La variable se sigue llamando $pdo para no tener que tocar el resto del código.

require_once __DIR__ . '/jsondb.php';

try {
    $pdo = new JsonDB(__DIR__ . '/../data/db.json');
} catch (JsonDBException $e) {
    echo "Connection failed: " . $e->getMessage();
    exit;
}
