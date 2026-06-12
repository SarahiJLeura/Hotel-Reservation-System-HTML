<?php
    /*
    Las conexiones entrantes al servidor IMAP en imap.gmail.com:993 
    y al servidor POP en pop.gmail.com:995 requieren SSL. 
    El servidor SMTP saliente, smtp.gmail.com, admite TLS. 
    Si tu cliente comienza con texto sin formato, antes de emitir el comando STARTTLS, 
    usa el puerto 465 (para SSL) o el puerto 587 (para TLS). */
    /*IMPORTAR LAS CLASES DEL PHPMAILER*/

    use PHPMailer\PHPMailer\PHPMailer;
    use PHPMailer\PHPMailer\Exception;

    /* REQUERIR LOS ARCHIVOS... */
    require '../PHPMailer/src/PHPMailer.php';
    require '../PHPMailer/src/SMTP.php';
    require '../PHPMailer/src/Exception.php';


    class Correo{
        private $mail;
        private $host;
        private $username;
        private $pass;
        private $port;
        private $destinatario;
        private $asunto;
        private $mensaje;

        public function __construct($destinatario, $asunto, $mensaje){
            $this->mail = new PHPMailer(true);
            $this->host = 'smtp.gmail.com';
            $this->username='TU_EMAIL_APP'; // Reemplaza con tu correo electrónico
            $this->pass='TU_PASSWORD_APP'; // Reemplaza con tu contraseña de aplicación
            $this->port= 587;

            $this->destinatario = $destinatario;
            $this->asunto = $asunto;
            $this->mensaje = $mensaje;
        }

        public function configuracionServidor(){
            $this->mail->isSMTP();
            $this->mail->Host       = $this->host;
            $this->mail->SMTPAuth   = true;
            $this->mail->Username   = $this->username;
            $this->mail->Password   = $this->pass;
            $this->mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $this->mail->Port       = $this->port;
        }

        public function sendCorreo(){
            try{
                $this->configuracionServidor();

                // Remitente y destinatario
                $this->mail->setFrom($this->username, 'Serenety Bay Hotel');
                $this->mail->addAddress($this->destinatario);

                $this->mail->isHTML(true);
                $this->mail->Subject = $this->asunto;
                $this->mail->Body    = nl2br($this->mensaje);
                $this->mail->AltBody = strip_tags($this->mensaje);

                $this->mail->send();

            }catch(Exception $e){
                echo "Error to send the mail: {$this->mail->ErrorInfo}";
            }
        }

    }
?>