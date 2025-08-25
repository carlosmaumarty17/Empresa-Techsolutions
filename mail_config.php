<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

require 'vendor/autoload.php';

class MailSender {
    private $mail;
    private $error = '';
    private $debug = [];

    public function __construct() {
        $this->mail = new PHPMailer(true);
        
        try {
            // Habilitar depuración detallada
            $this->mail->SMTPDebug = SMTP::DEBUG_SERVER;
            $this->mail->Debugoutput = function($str, $level) {
                $this->debug[] = "Debug level $level: $str";
            };
            
            // Configuración del servidor Mailtrap
            $this->mail->isSMTP();
            $this->mail->Host = 'sandbox.smtp.mailtrap.io';
            $this->mail->SMTPAuth = true;
            $this->mail->Port = 2525;  // Usando el puerto 2525 como indicaste
            $this->mail->Username = '647659fc67faa0';  // Tu usuario de Mailtrap
            $this->mail->Password = 'a930c1da27bece';  // Tu contraseña de Mailtrap
            
            // Configuración adicional de seguridad
            $this->mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $this->mail->SMTPAutoTLS = true;
            $this->mail->AuthType = 'LOGIN';  // Especificar el tipo de autenticación
            $this->mail->SMTPOptions = [
                'ssl' => [
                    'verify_peer' => false,
                    'verify_peer_name' => false,
                    'allow_self_signed' => true
                ]
            ];
            
            // Configuración de timeouts
            $this->mail->Timeout = 30;  // 30 segundos de timeout
            
            // Configuración del correo
            $this->mail->setFrom('techsolutions@gmail.com', 'TechSolutions');
            $this->mail->isHTML(true);
            
            $this->debug[] = "Configuración de PHPMailer completada";
            
        } catch (Exception $e) {
            $this->error = "Error al configurar el envío de correo: " . $e->getMessage();
            $this->debug[] = $this->error;
            error_log($this->error);
        }
    }

    public function sendContactForm($name, $email, $phone, $message) {
        try {
            $this->debug[] = "Preparando para enviar correo a carlosmaumarty17@gmail.com";
            
            // Destinatario
            $this->mail->addAddress('carlosmaumarty17@gmail.com', 'Carlos Mauricio Martinez Perez');
            
            // Asunto
            $subject = 'Nuevo mensaje de contacto de ' . $name;
            $this->mail->Subject = $subject;
            $this->debug[] = "Asunto del correo: $subject";
            
            // Cuerpo del mensaje
            $email_template = "
                <h2>Nuevo mensaje de contacto</h2>
                <p><strong>Nombre:</strong> {$name}</p>
                <p><strong>Email:</strong> {$email}</p>
                <p><strong>Telefono:</strong> {$phone}</p>
                <p><strong>Mensaje:</strong><br>" . nl2br(htmlspecialchars($message)) . "</p>
            ";
            
            $this->mail->Body = $email_template;
            $this->mail->AltBody = strip_tags(str_replace("<br>", "\n", $email_template));
            
            $this->debug[] = "Intentando enviar el correo...";
            
            // Enviar correo
            $result = $this->mail->send();
            
            if ($result) {
                $this->debug[] = "Correo enviado exitosamente";
                return [
                    'status' => 'success', 
                    'message' => 'Mensaje enviado correctamente. Nos pondremos en contacto contigo pronto.',
                    'debug' => $this->debug
                ];
            } else {
                throw new Exception("El envío falló sin lanzar excepción");
            }
            
        } catch (Exception $e) {
            $errorMsg = 'Error al enviar el correo: ' . $e->getMessage() . ' - ' . $this->mail->ErrorInfo;
            $this->debug[] = $errorMsg;
            error_log($errorMsg);
            
            return [
                'status' => 'error', 
                'message' => 'No se pudo enviar el mensaje. Por favor, inténtalo de nuevo más tarde.',
                'debug' => $this->debug,
                'error' => $e->getMessage(),
                'mailer_error' => $this->mail->ErrorInfo
            ];
        }
    }
    
    public function getDebugInfo() {
        return $this->debug;
    }
}
?>
