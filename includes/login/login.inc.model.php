<?php

declare(strict_types=1);

function find_login(JsonDB $pdo, string $email){
    $email = mb_strtolower(trim($email), 'UTF-8');

    $usuario = $pdo->first('usuarios', fn(array $u): bool =>
        mb_strtolower((string) $u['email'], 'UTF-8') === $email
    );

    if ($usuario === null) {
        return false;
    }

    return [
        'id_usuario' => $usuario['id_usuario'],
        'rol'        => $usuario['id_rol'],
        'nombre'     => jdb_nombre_completo($usuario),
        'email'      => $usuario['email'],
        'telefono'   => $usuario['telefono'],
        'psswd'      => $usuario['psswd'],
    ];
}
