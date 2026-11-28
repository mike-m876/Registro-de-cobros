<?php

declare(strict_types=1);

function check_login_errors(){
    if(isset($_SESSION['errors_login'])){
        $errors = $_SESSION['errors_login'];
        foreach ($errors as $error): ?>
            <div class="alert alert-warning alert-dismissible fade show" role="alert">
                <?= $error ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endforeach;
        unset($_SESSION["errors_login"]);
    }
}