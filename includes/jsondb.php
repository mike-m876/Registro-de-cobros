<?php

declare(strict_types=1);

/**
 * Almacenamiento en archivo JSON (reemplaza a MySQL/PDO).
 *
 * Todo vive en un único archivo: data/db.json. Cada tabla es una lista de filas
 * (arreglos asociativos) con los mismos nombres de columna que tenía MySQL.
 *
 * - Escrituras atómicas (archivo temporal + rename) y con bloqueo (flock),
 *   así que dos peticiones simultáneas no se pisan.
 * - Transacciones: beginTransaction() / commit() / rollBack().
 * - Si data/db.json no existe, se crea con los catálogos iniciales y un admin.
 */

class JsonDBException extends RuntimeException {}

/** Número con 2 decimales como texto, igual que devolvía DECIMAL(10,2) de MySQL. */
function dec($valor): string
{
    return number_format((float) $valor, 2, '.', '');
}

/** Indexa una lista de filas por una columna (equivale a un JOIN por llave). */
function jdb_index(array $filas, string $columna): array
{
    $mapa = [];
    foreach ($filas as $fila) {
        $mapa[$fila[$columna]] = $fila;
    }
    return $mapa;
}

/** CONCAT(nombre, ' ', apellido_pat, ' ', apellido_mat) */
function jdb_nombre_completo(array $usuario): string
{
    return $usuario['nombre'] . ' ' . $usuario['apellido_pat'] . ' ' . $usuario['apellido_mat'];
}

final class JsonDB
{
    /** Columna llave primaria (autoincremental) de cada tabla. */
    private const PK = [
        'metodo_pago'       => 'id_metodo',
        'pagos'             => 'id_pago',
        'roles'             => 'id_rol',
        'area'              => 'id_area',
        'usuarios'          => 'id_usuario',
        'concepto'          => 'id_concepto',
        'ventas'            => 'id_venta',
        'detalle_ventas'    => 'id_detalle',
        'detalle_uniformes' => 'id_uniforme',
        'detalle_lunch'     => 'id_lunch',
        'deudas'            => 'id_deuda',
    ];

    private string $path;
    private string $lockPath;
    private ?array $cache = null;   // lectura en memoria durante la petición
    private ?array $tx = null;      // copia de trabajo durante una transacción
    private $txLock = null;         // handle del bloqueo mientras dura la transacción
    private int $lastId = 0;

    public function __construct(?string $path = null)
    {
        $this->path = $path ?? dirname(__DIR__) . '/data/db.json';
        $this->lockPath = $this->path . '.lock';
        $this->prepararAlmacen();
    }

    // ------------------------------------------------------------------ lectura

    /** Todas las filas de una tabla. */
    public function all(string $tabla): array
    {
        return array_values($this->snapshot()[$tabla] ?? []);
    }

    /** Filas que cumplen el predicado. */
    public function where(string $tabla, callable $predicado): array
    {
        return array_values(array_filter($this->all($tabla), $predicado));
    }

    /** Primera fila que cumple el predicado, o null. */
    public function first(string $tabla, callable $predicado): ?array
    {
        foreach ($this->all($tabla) as $fila) {
            if ($predicado($fila)) {
                return $fila;
            }
        }
        return null;
    }

    // ---------------------------------------------------------------- escritura

    /** INSERT. Asigna la llave primaria autoincremental y la devuelve. */
    public function insert(string $tabla, array $fila): int
    {
        $pk = self::PK[$tabla] ?? throw new JsonDBException("Tabla desconocida: $tabla");

        $this->lastId = $this->mutate(function (array &$d) use ($tabla, $pk, $fila): int {
            $d[$tabla] ??= [];
            $ultimo = (int) ($d['_seq'][$tabla] ?? 0);
            foreach ($d[$tabla] as $existente) {
                $ultimo = max($ultimo, (int) ($existente[$pk] ?? 0));
            }
            $id = $ultimo + 1;
            $d['_seq'][$tabla] = $id;
            $d[$tabla][] = [$pk => $id] + $fila;
            return $id;
        });

        return $this->lastId;
    }

    /**
     * UPDATE. $cambios es un arreglo de columnas nuevas o un Closure(fila): array.
     * Devuelve cuántas filas se modificaron.
     */
    public function update(string $tabla, callable $predicado, array|Closure $cambios): int
    {
        return $this->mutate(function (array &$d) use ($tabla, $predicado, $cambios): int {
            $n = 0;
            foreach ($d[$tabla] ?? [] as $i => $fila) {
                if ($predicado($fila)) {
                    $nuevos = $cambios instanceof Closure ? $cambios($fila) : $cambios;
                    $d[$tabla][$i] = array_merge($fila, $nuevos);
                    $n++;
                }
            }
            return $n;
        });
    }

    /** DELETE. Devuelve cuántas filas se borraron. */
    public function delete(string $tabla, callable $predicado): int
    {
        return $this->mutate(function (array &$d) use ($tabla, $predicado): int {
            $antes = count($d[$tabla] ?? []);
            $d[$tabla] = array_values(array_filter(
                $d[$tabla] ?? [],
                static fn(array $fila): bool => !$predicado($fila)
            ));
            return $antes - count($d[$tabla]);
        });
    }

    public function lastInsertId(): int
    {
        return $this->lastId;
    }

    // ------------------------------------------------------------ transacciones

    public function beginTransaction(): bool
    {
        if ($this->tx !== null) {
            throw new JsonDBException('Ya hay una transacción activa.');
        }
        $this->txLock = $this->bloquear(LOCK_EX);
        try {
            $this->tx = $this->cargar();
        } catch (Throwable $e) {
            $this->liberar($this->txLock);
            $this->txLock = null;
            throw $e;
        }
        return true;
    }

    public function commit(): bool
    {
        if ($this->tx === null) {
            throw new JsonDBException('No hay una transacción activa.');
        }
        try {
            $this->guardar($this->tx);
        } finally {
            $this->tx = null;
            $this->liberar($this->txLock);
            $this->txLock = null;
        }
        return true;
    }

    public function rollBack(): bool
    {
        if ($this->tx === null) {
            return false;
        }
        $this->tx = null;
        $this->cache = null;
        $this->liberar($this->txLock);
        $this->txLock = null;
        return true;
    }

    public function inTransaction(): bool
    {
        return $this->tx !== null;
    }

    // ----------------------------------------------------------------- internos

    private function snapshot(): array
    {
        if ($this->tx !== null) {
            return $this->tx;
        }
        if ($this->cache === null) {
            $h = $this->bloquear(LOCK_SH);
            try {
                $this->cache = $this->cargar();
            } finally {
                $this->liberar($h);
            }
        }
        return $this->cache;
    }

    /** Aplica un cambio. Fuera de transacción: bloquea, relee, aplica y guarda. */
    private function mutate(Closure $fn)
    {
        if ($this->tx !== null) {
            return $fn($this->tx);
        }
        $h = $this->bloquear(LOCK_EX);
        try {
            $datos = $this->cargar();
            $resultado = $fn($datos);
            $this->guardar($datos);
            return $resultado;
        } finally {
            $this->liberar($h);
        }
    }

    private function bloquear(int $modo)
    {
        $h = @fopen($this->lockPath, 'c');
        if ($h === false) {
            throw new JsonDBException('No se pudo abrir el archivo de bloqueo: ' . $this->lockPath);
        }
        flock($h, $modo);
        return $h;
    }

    private function liberar($h): void
    {
        if (is_resource($h)) {
            flock($h, LOCK_UN);
            fclose($h);
        }
    }

    private function cargar(): array
    {
        $crudo = @file_get_contents($this->path);
        if ($crudo === false) {
            throw new JsonDBException('No se pudo leer ' . $this->path);
        }
        $datos = json_decode($crudo, true);
        if (!is_array($datos)) {
            throw new JsonDBException('El archivo JSON está dañado: ' . json_last_error_msg());
        }
        return $datos;
    }

    private function guardar(array $datos): void
    {
        try {
            $json = json_encode(
                $datos,
                JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR
            );
        } catch (JsonException $e) {
            throw new JsonDBException('No se pudo codificar el JSON: ' . $e->getMessage());
        }

        $tmp = $this->path . '.tmp';
        if (file_put_contents($tmp, $json) === false) {
            throw new JsonDBException('No se pudo escribir ' . $tmp);
        }
        if (!@rename($tmp, $this->path)) {
            // Respaldo por si el sistema de archivos no deja reemplazar con rename()
            if (file_put_contents($this->path, $json) === false) {
                throw new JsonDBException('No se pudo escribir ' . $this->path);
            }
            @unlink($tmp);
        }
        $this->cache = $datos;
    }

    private function prepararAlmacen(): void
    {
        $dir = dirname($this->path);
        if (!is_dir($dir) && !@mkdir($dir, 0775, true) && !is_dir($dir)) {
            throw new JsonDBException('No se pudo crear la carpeta de datos: ' . $dir);
        }

        // La carpeta guarda hashes de contraseñas y tokens: que Apache no la sirva.
        $htaccess = $dir . '/.htaccess';
        if (!file_exists($htaccess)) {
            @file_put_contents(
                $htaccess,
                "# Datos privados: no servir por HTTP\n<IfModule mod_authz_core.c>\n    Require all denied\n</IfModule>\n"
                . "<IfModule !mod_authz_core.c>\n    Order allow,deny\n    Deny from all\n</IfModule>\n"
            );
        }

        if (file_exists($this->path)) {
            return;
        }
        $h = $this->bloquear(LOCK_EX);
        try {
            if (!file_exists($this->path)) {   // otro proceso pudo crearlo mientras esperábamos
                $this->guardar(self::datosIniciales());
            }
        } finally {
            $this->liberar($h);
        }
    }

    /** Catálogos iniciales + un administrador para poder entrar la primera vez. */
    private static function datosIniciales(): array
    {
        $ahora = date('Y-m-d H:i:s');

        $conceptos = [
            [1,  'Inscripción',           0.0],
            [2,  'Colegiatura',           0.0],
            [3,  'Uniforme',              0.0],
            [4,  'Curso Extracurricular', 0.0],
            [5,  'Lunch',                 100.0],
            [6,  'Otros',                 0.0],
            [7,  'short_falda',           100.0],
            [8,  'short',                 100.0],
            [9,  'playera',               100.0],
            [10, 'gala',                  100.0],
        ];

        $datos = [
            '_seq' => [],
            'metodo_pago' => [
                ['id_metodo' => 1, 'nombre' => 'Efectivo'],
                ['id_metodo' => 2, 'nombre' => 'Transferencia'],
                ['id_metodo' => 3, 'nombre' => 'Tarjeta'],
            ],
            'roles' => [
                ['id_rol' => 1, 'nombre' => 'Administrador'],
                ['id_rol' => 2, 'nombre' => 'Alumno'],
            ],
            'area' => [
                ['id_area' => 1, 'nombre' => 'Maternal'],
                ['id_area' => 2, 'nombre' => 'Kinder'],
                ['id_area' => 3, 'nombre' => 'Primaria'],
            ],
            'concepto' => array_map(
                static fn(array $c): array => [
                    'id_concepto' => $c[0], 'nombre' => $c[1], 'descripcion' => null, 'precio' => $c[2],
                ],
                $conceptos
            ),
            'usuarios' => [[
                'id_usuario'       => 1,
                'id_rol'           => 1,
                'id_area'          => 1,
                'activo'           => 1,
                'nombre'           => 'ADMIN',
                'apellido_pat'     => 'SISTEMA',
                'apellido_mat'     => 'COLEGIO',
                'email'            => 'admin@colegio.local',
                'telefono'         => '0000000000',
                'psswd'            => password_hash('admin123', PASSWORD_BCRYPT, ['cost' => 12]),
                'token_activation' => null,
                'token_expiration' => null,
                'fecha'            => $ahora,
            ]],
            'ventas'            => [],
            'detalle_ventas'    => [],
            'detalle_uniformes' => [],
            'detalle_lunch'     => [],
            'deudas'            => [],
            'pagos'             => [],
        ];

        foreach ($datos as $tabla => $filas) {
            if ($tabla !== '_seq') {
                $datos['_seq'][$tabla] = count($filas);
            }
        }
        return $datos;
    }
}
