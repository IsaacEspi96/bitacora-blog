<?php

require_once __DIR__ . '/../../../vendor/autoload.php';

Dotenv\Dotenv::createImmutable(__DIR__ . '/../../../', 'bitacora.env')->load();

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

function enviarEmail($cuerpo, $cuerpoAlternativo, $asunto, $emailRemitente, $nombreRemitente, $emailDestinatario)
{

    $mail = new PHPMailer(true);

    $mail->isSMTP();
    $mail->isHTML(true);
    $mail->SMTPAuth = true;
    $mail->Host = $_ENV['emailHost'];
    $mail->Port = $_ENV['emailPort'];
    $mail->Username = $_ENV['emailUsername'];
    $mail->Password = $_ENV['emailPassword'];
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;

    $mail->CharSet = "UTF-8";
    $mail->Encoding = 'base64';

    $mail->SetFrom($emailRemitente, $nombreRemitente);
    $mail->AddReplyTo($emailRemitente, $nombreRemitente);
    $mail->AddAddress($emailDestinatario);
    $mail->Subject = $asunto;
    $mail->AltBody = $cuerpoAlternativo;
    $mail->MsgHTML($cuerpo);

    try {
        $mail->Send();
        $respuesta = [
            'exito' => 'El email se ha enviado correctamente'
        ];
        return $respuesta;
    } catch (Exception $e) {
        $respuesta = [
            'error' => 'No se pudo enviar el email',
            'error_tecnico' => $e->getMessage()
        ];
        return $respuesta;
    }
}
