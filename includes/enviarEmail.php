<?php
// Utilizamos la librería de PHPMailer, instalándola en el terminal de Laragon:
// Primero ponemos cd.. para subir de carpeta
// Luego lo instalamos poniendo composer require PHPMailer/PHPMailer

require('c:/laragon/vendor/autoload.php');
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

// Leemos el archivo blog.env en laragon
$dotenv = Dotenv\Dotenv::createImmutable('c:/laragon/', 'blog.env');
$dotenv->load();

function enviarEmail($cuerpo, $cuerpoAlternativo, $asunto, $emailRemitente, $nombreRemitente, $emailDestinatario){
    // Instanciamos el correo
    $mail = new PHPMailer(true);

    // Configuración del servidor de correo
    $mail->isSMTP();
    $mail->isHTML(true);
    $mail->SMTPAuth = true; // O false, según requiera el servidor
    $mail->Host = $_ENV['emailHost'];
    $mail->Port = $_ENV['emailPort'];
    $mail->Username = $_ENV['emailUsername'];
    $mail->Password = $_ENV['emailPassword'];
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;

    // Configuración del mensaje

    $mail->CharSet = "UTF-8";
    $mail->Encoding = 'base64';

    $mail->SetFrom($emailRemitente, $nombreRemitente);
    $mail->AddReplyTo($emailRemitente, $nombreRemitente);
    $mail->AddAddress($emailDestinatario);
    $mail->Subject= $asunto;
    $mail->AltBody = $cuerpoAlternativo;
    $mail->MsgHTML($cuerpo);

    try{
        $mail->Send();
        $respuesta = [
            'exito' => 'El email se ha enviado correctamente'
        ];
        return $respuesta;
    }catch (Exception $e){
        $respuesta = [
            'error' => 'No se pudo enviar el email',
            'error_tecnico' => $e->getMessage()
        ];
        return $respuesta;
    }
} // Fin enviarEmail()

?>