<?php 
require_once '../dbh.php';

header('Content-Type: application/json; charset=utf-8');

$number_of_records = 5;

if(!isset($_POST['search'])){
    $alumnos = $pdo->all('usuarios');
    usort($alumnos, fn(array $a, array $b): int => $a['id_area'] <=> $b['id_area']);
} else {
    $search = mb_strtolower((string) $_POST['search'], 'UTF-8');

    // Equivale a: nombre LIKE %search% OR apellido_pat LIKE %search% OR apellido_mat LIKE %search% LIMIT 10
    $alumnos = $pdo->where('usuarios', function (array $u) use ($search): bool {
        foreach (['nombre', 'apellido_pat', 'apellido_mat'] as $campo) {
            if (mb_stripos((string) $u[$campo], $search, 0, 'UTF-8') !== false) {
                return true;
            }
        }
        return false;
    });
    $alumnos = array_slice($alumnos, 0, 10);
}

$response = [];

foreach ($alumnos as $alumno){
    $response[] = array(
        "id" => $alumno['id_usuario'],
        "text" => $alumno['nombre'] . ' ' . $alumno['apellido_pat'] . ' ' . $alumno['apellido_mat']
    );
}

echo json_encode(['results' => $response]);
exit();
