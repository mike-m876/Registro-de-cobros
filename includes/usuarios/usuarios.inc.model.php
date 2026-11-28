<?php 
//*FUNCIONES CON SELECT
function get_areas(JsonDB $pdo){
    return $pdo->all('area');
}

function get_area_by_id(JsonDB $pdo, int $id_area){
    $area = $pdo->first('area', fn(array $a): bool => $a['id_area'] === $id_area);
    return $area === null ? false : ['id_area' => $area['id_area']];
}

function get_roles(JsonDB $pdo) {
    return $pdo->all('roles');
}

function get_usuarios(JsonDB $pdo) {
    $areas = jdb_index($pdo->all('area'), 'id_area');
    $result = [];

    foreach ($pdo->all('usuarios') as $u) {
        if ((int) $u['activo'] !== 1 || !isset($areas[$u['id_area']])) {
            continue;
        }
        $result[] = [
            'id_usuario'   => $u['id_usuario'],
            'area'         => $u['id_area'],
            'full_name'    => jdb_nombre_completo($u),
            'nombre'       => $u['nombre'],
            'apellido_pat' => $u['apellido_pat'],
            'apellido_mat' => $u['apellido_mat'],
            'telefono'     => $u['telefono'],
            'email'        => $u['email'],
            'nom_area'     => $areas[$u['id_area']]['nombre'],
            'activo'       => $u['activo'],
            'fecha'        => $u['fecha'],
        ];
    }
    return $result;
}

//*FUNCIONES CON INSERT

function crear_usuario(JsonDB $pdo, string $nombre, string $apellido_pat, string $apellido_mat, string $email, string $telefono, int $id_area){
    $token_activation = bin2hex(random_bytes(32));
    $token_expiration = date("Y-m-d H:i:s", strtotime("+1 week"));

    $pdo->insert('usuarios', [
        'id_rol'           => 2,
        'id_area'          => $id_area,
        'activo'           => 1,
        'nombre'           => $nombre,
        'apellido_pat'     => $apellido_pat,
        'apellido_mat'     => $apellido_mat,
        'email'            => $email,
        'telefono'         => $telefono,
        'psswd'            => null,
        'token_activation' => $token_activation,
        'token_expiration' => $token_expiration,
        'fecha'            => date('Y-m-d H:i:s'),
    ]);

    return $token_activation;
}

//*FUNCIONES CON UPDATE

function update_token(JsonDB $pdo, int $id_usuario){
    $token_expiration = date("Y-m-d H:i:s", strtotime("+1 week"));

    $pdo->update('usuarios',
        fn(array $u): bool => $u['id_usuario'] === $id_usuario,
        ['token_expiration' => $token_expiration]
    );

    $u = $pdo->first('usuarios', fn(array $u): bool => $u['id_usuario'] === $id_usuario);
    if ($u === null) {
        return false;
    }

    return [
        'fullname'         => jdb_nombre_completo($u),
        'email'            => $u['email'],
        'token_activation' => $u['token_activation'],
    ];
}

function delete_user(JsonDB $pdo, int $id_usuario){
    $pdo->update('usuarios',
        fn(array $u): bool => $u['id_usuario'] === $id_usuario,
        ['activo' => 0]
    );
}

function edit_usuario(JsonDB $pdo, int $id_usuario, string $nombre, string $apellido_pat, string $apellido_mat, string $email, string $telefono, int $id_area){
    $pdo->update('usuarios',
        fn(array $u): bool => $u['id_usuario'] === $id_usuario,
        [
            'nombre'       => $nombre,
            'apellido_pat' => $apellido_pat,
            'apellido_mat' => $apellido_mat,
            'email'        => $email,
            'telefono'     => $telefono,
            'id_area'      => $id_area,
        ]
    );
}
