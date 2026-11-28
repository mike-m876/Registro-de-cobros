<?php
// Página temporal de diagnóstico. BÓRRALA cuando termines (muestra correos de usuarios).
if (!in_array($_SERVER['REMOTE_ADDR'] ?? '', ['127.0.0.1', '::1'], true)) { http_response_code(403); exit('Solo desde este equipo.'); }

require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/jsondb.php';

$_SESSION['diag_contador'] = ($_SESSION['diag_contador'] ?? 0) + 1;
$dataDir = __DIR__ . '/data';
$dbFile = $dataDir . '/db.json';
$h = fn($s) => htmlspecialchars((string) $s);
$ok = fn($b) => $b ? '✅' : '❌';

$cookies = substr_count($_SERVER['HTTP_COOKIE'] ?? '', 'PHPSESSID=');
$db = null; $usuarios = []; $err = '';
try { $db = new JsonDB($dbFile); $usuarios = $db->all('usuarios'); } catch (Throwable $e) { $err = $e->getMessage(); }

$resultado = '';
if ($db && isset($_POST['email'])) {
    $mail = mb_strtolower(trim($_POST['email']));
    $u = null;
    foreach ($usuarios as $x) { if (mb_strtolower($x['email']) === $mail) { $u = $x; break; } }
    if (!$u) $resultado = '❌ No existe un usuario con ese correo.';
    elseif (empty($u['psswd'])) $resultado = '❌ El usuario existe pero no tiene contraseña.';
    elseif (!password_verify($_POST['psswd'] ?? '', $u['psswd'])) $resultado = '❌ El usuario existe pero la contraseña NO coincide.';
    else $resultado = '✅ Correo y contraseña correctos (rol ' . $u['id_rol'] . ', activo ' . $u['activo'] . ').';
}
?>
<!doctype html><meta charset="utf-8"><title>Diagnóstico</title>
<body style="font-family:sans-serif;max-width:760px;margin:30px auto;line-height:1.6">
<h2>Diagnóstico del sistema</h2>
<p><b>Carpeta que está sirviendo Apache:</b> <code><?= $h(__DIR__) ?></code><br>
<small>Debe ser la carpeta donde descomprimiste ESTE proyecto.</small></p>
<ul>
<li><?= $ok(PHP_VERSION_ID >= 80000) ?> PHP <?= $h(PHP_VERSION) ?></li>
<li><?= $ok(is_dir($dataDir)) ?> Existe la carpeta <code>data</code></li>
<li><?= $ok(is_writable($dataDir)) ?> <code>data</code> tiene permiso de escritura</li>
<li><?= $ok(file_exists($dbFile)) ?> Existe <code>data/db.json</code></li>
<li><?= $ok($err === '') ?> Se puede leer la base <?= $err ? '→ ' . $h($err) : '' ?></li>
<li><?= $ok(extension_loaded('curl') && extension_loaded('gd')) ?> Extensiones curl y gd (para PDF)</li>
<li><?= $ok(session_status() === PHP_SESSION_ACTIVE) ?> Sesión activa. Contador de recargas: <b><?= (int) $_SESSION['diag_contador'] ?></b>
  <small>(recarga la página: si siempre vale 1, el navegador NO está guardando la cookie de sesión)</small></li>
<li><?= $ok($cookies <= 1) ?> Cookies PHPSESSID recibidas: <b><?= $cookies ?></b>
  <small>(si es 2 o más: borra las cookies de localhost o usa una ventana de incógnito)</small></li>
</ul>
<h3>Usuarios en la base (<?= count($usuarios) ?>)</h3>
<ul><?php foreach ($usuarios as $u): ?><li><?= $h($u['email']) ?> — rol <?= (int) $u['id_rol'] ?>, activo <?= (int) $u['activo'] ?>, contraseña: <?= empty($u['psswd']) ? 'no' : 'sí' ?></li><?php endforeach; ?></ul>
<h3>Probar credenciales</h3>
<form method="post"><input name="email" placeholder="correo" size="30"> <input name="psswd" type="password" placeholder="contraseña"> <button>Probar</button></form>
<p><b><?= $h($resultado) ?></b></p>
</body>
