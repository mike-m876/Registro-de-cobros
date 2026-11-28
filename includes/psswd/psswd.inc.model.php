<?php

declare(strict_types=1);

function get_user(JsonDB $pdo, string $token){
    if ($token === '') {
        return false;
    }

    $usuario = $pdo->first('usuarios', fn(array $u): bool =>
        ($u['token_activation'] ?? null) !== null && hash_equals((string) $u['token_activation'], $token)
    );

    if ($usuario === null) {
        return false;
    }

    return [
        'id_usuario'    => $usuario['id_usuario'],
        'dia_expiracion' => $usuario['token_expiration'],
    ];
}

function new_psswd(JsonDB $pdo, int $id_usuario, string $password){
    $options = [
        'cost' => 12
    ];

    $hashed_pwd = password_hash($password, PASSWORD_BCRYPT, $options);

    $pdo->update('usuarios',
        fn(array $u): bool => $u['id_usuario'] === $id_usuario,
        ['psswd' => $hashed_pwd]
    );
}
