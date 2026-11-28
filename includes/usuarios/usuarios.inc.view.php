<?php 

function new_row(array $usuarios){ 
    foreach($usuarios as $usuario): ?>
        <tr class="text-center">
            <td><?= htmlspecialchars($usuario['full_name']) ?></td>             
            <td><?= htmlspecialchars($usuario['email']) ?></td>
            <td><?= htmlspecialchars($usuario['telefono']) ?></td>
            <td><?= htmlspecialchars($usuario['nom_area']) ?></td>
            <td>
                <div class="d-flex gap-2 justify-content-center">
                    <button class="btn btn-sm btn-primary"
                            name="edit_user" 
                            data-bs-toggle="modal"  
                            data-bs-target="#modal_user"
                            onclick="
                                editar_usuario(
                                    '<?= htmlspecialchars(strval($usuario['id_usuario'] ?? '')) ?>',
                                    '<?= htmlspecialchars($usuario['nombre'] ?? '') ?>',
                                    '<?= htmlspecialchars($usuario['apellido_pat'] ?? '') ?>',
                                    '<?= htmlspecialchars($usuario['apellido_mat'] ?? '') ?>',
                                    '<?= htmlspecialchars($usuario['email'] ?? '') ?>',
                                    '<?= htmlspecialchars($usuario['telefono'] ?? '') ?>',
                                    '<?= htmlspecialchars(strval($usuario['area'] ?? '')) ?>')">  
                        <i class="bi bi-pencil-fill"></i>
                    </button>
                    <form method="POST" action="../includes/usuarios/usuarios.inc.php">
                        <input type="hidden" name="re_id" id="re_id" value="<?= htmlspecialchars($usuario['id_usuario']) ?>">
                        <button class="btn btn-sm btn-warning" name="email_send" id="send_email" type="submit">
                            <i class="bi bi-envelope"></i>
                        </button>
                        <button class="btn btn-sm btn-danger" name="del_usuario" id="del_user" 
                        type="submit" onclick="return confirm('¿Seguro que desea eliminar al usuario?');">
                            <i class="bi bi-trash"></i>
                        </button>
                    </form>
                </div>
            </td>
        </tr>
    <?php endforeach;
}

function check_user_errors(){
    if(isset($_SESSION['errors'])){
        $errors = $_SESSION['errors'];
        foreach ($errors as $error): ?>
            <div class="alert alert-warning alert-dismissible fade show" role="alert">
                <?= $error ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endforeach;
        unset($_SESSION["errors"]);
    }
}