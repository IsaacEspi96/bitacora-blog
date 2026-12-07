<?php

require_once __DIR__ . '/../../../vendor/autoload.php';

Dotenv\Dotenv::createImmutable(__DIR__ . '/../../../', 'Bitacora.env')->load();

use PHPMailer\PHPMailer\PHPMailer;

function enviarEmail($cuerpo, $cuerpoAlternativo, $asunto, $emailRemitente, $nombreRemitente, $emailDestinatario)
{
    if (($_ENV['emailHost'] ?? '') === '') {
        return [
            'error' => 'El envío de correo no está configurado',
            'error_tecnico' => 'Falta emailHost en el archivo de entorno'
        ];
    }

    try {
        $mail = new PHPMailer(true);

        $mail->isSMTP();
        $mail->isHTML(true);
        $mail->SMTPAuth = true;
        $mail->Host = $_ENV['emailHost'];
        $mail->Port = (int) ($_ENV['emailPort'] ?? 587);
        $mail->Username = $_ENV['emailUsername'] ?? '';
        $mail->Password = $_ENV['emailPassword'] ?? '';
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;

        $mail->CharSet = 'UTF-8';
        $mail->Encoding = 'base64';

        $mail->setFrom($emailRemitente, $nombreRemitente);
        $mail->addReplyTo($emailRemitente, $nombreRemitente);
        $mail->addAddress($emailDestinatario);
        $mail->Subject = $asunto;
        $mail->AltBody = $cuerpoAlternativo;
        $mail->msgHTML($cuerpo);

        $mail->send();

        return ['exito' => 'El email se ha enviado correctamente'];
    } catch (Throwable $e) {
        return [
            'error' => 'No se pudo enviar el email',
            'error_tecnico' => $e->getMessage()
        ];
    }
}
