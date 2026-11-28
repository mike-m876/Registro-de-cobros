<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/env_loader.php';


use PHPMailer\PHPMailer\PHPMailer;



function send_email(string $email, string $nombre, string $asunto, string $mensaje) {
    $mail = new PHPMailer(true);
    
    try {
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com'; 
        $mail->SMTPAuth = true;
        $mail->Username   = $_ENV['MAIL_USERNAME'];
        $mail->Password   = $_ENV['MAIL_PASSWORD'];
        $mail->setFrom($_ENV['MAIL_USERNAME'], 'Director General');
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = 587;
        
        $mail->addAddress($email, $nombre);

        $mail->isHTML(true);
        $mail->Subject = $asunto;
        $mail->Body    = $mensaje;

        $mail->send();
    } catch (Exception $e){
        error_log("Error al enviar el correo: {$mail->ErrorInfo}");
    }
}

if (!isset($_ENV['MAIL_USERNAME'])) {
    die('❌ Las variables de entorno no están cargadas.');
}