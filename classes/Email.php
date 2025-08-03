<?php 
    namespace Classes;

use PHPMailer\PHPMailer\PHPMailer;

    class Email {

        public $email;
        public $nombre;
        public $token;

        public function __construct($email, $nombre, $token) {
            $this->email = $email;
            $this->nombre = $nombre;
            $this->token = $token;

        }
        
        public function enviarConfirmacion() {

            // Crear el objeto de Email
            $mail = new PHPMailer();

            // Configurar el SMTP
            $mail->isSMTP();
            $mail->Host = $_ENV['EMAIL_HOST']; //'sandbox.smtp.mailtrap.io';
            $mail->SMTPAuth = true;
            $mail->Username = $_ENV['EMAIL_USER']; //'8f38a96f15bdd1';
            $mail->Password = $_ENV['EMAIL_PASS']; //'50975c7810a8c2';
            $mail->SMTPSecure = $_ENV['EMAIL_SMTPSECURE']; //'tls';
            $mail->Port = $_ENV['EMAIL_PORT']; //2525;

            // Configurar el contenido del Email
            $mail->setFrom('gullit.espinoza@gmail.com');
            $mail->addAddress('gullit.espinoza@gmail.com', 'AppSalon.com'); 
            $mail->Subject = 'Confirma Tu Cuenta';

            // Habiltar HTML
            $mail->isHTML(true);
            $mail->CharSet = 'UTF-8';

            // Definir el Contenido
            $contenido = "<html>";
            $contenido .= "<p><strong>Hola" . $this->nombre . "</strong> Has Creado Tu Cuenta en App Salón, solo debes confirmarla presionando el siguiente enlace</p>";
            $contenido .= "<p>Presiona aquí: <a href='" . $_ENV['APP_URL'] . "/confirmar-cuenta?token=" . $this->token . "'>Confirmar Cuenta</a></p>";
            $contenido .= "<p>Si tu No Solicitaste esta Cuenta, Puedes Ignorar el Mensaje</p>";
            $contenido .= "</html>";

            $mail->Body = $contenido;

            // Enviar el email
            if ($mail->send()) {
                $mensaje = 'Mensaje Enviado Correctamente';
             } else { $mensaje = 'El Mensaje no se Pudo Enviar'; }

        }

        public function enviarInstrucciones() {
            // Crear el objeto de Email
            $mail = new PHPMailer();

            // Configurar el SMTP
            $mail->isSMTP();
            $mail->Host = $_ENV['EMAIL_HOST']; //'sandbox.smtp.mailtrap.io';
            $mail->SMTPAuth = true;
            $mail->Username = $_ENV['EMAIL_USER']; //'8f38a96f15bdd1';
            $mail->Password = $_ENV['EMAIL_PASS']; //'50975c7810a8c2';
            $mail->SMTPSecure = $_ENV['EMAIL_SMTPSECURE']; //'tls';
            $mail->Port = $_ENV['EMAIL_PORT']; //2525;

             // Configurar el contenido del Email
            $mail->setFrom('gullit.espinoza@gmail.com');
            $mail->addAddress('gullit.espinoza@gmail.com', 'AppSalon.com'); 
            $mail->Subject = 'Reestablece Tu Password';

            // Habiltar HTML
            $mail->isHTML(true);
            $mail->CharSet = 'UTF-8';

            // Definir el Contenido
            $contenido = "<html>";
            $contenido .= "<p>Hola <strong>" . $this->nombre . "</strong> Has Solicitado Reestablecer Tu Password, Sigue el Siguiente Enlace para Hacerlo</p>";
            $contenido .= "<p>Presiona aquí: <a href='" . $_ENV['APP_URL'] . "/recuperar?token=" . $this->token . "'>Reestablecer Password</a></p>";
            $contenido .= "<p>Si tu No Solicitaste esta Cuenta, Puedes Ignorar el Mensaje</p>";
            $contenido .= "</html>";

            $mail->Body = $contenido;

            // Enviar el email
            if ($mail->send()) {
                $mensaje = 'Mensaje Enviado Correctamente';
             } else { $mensaje = 'El Mensaje no se Pudo Enviar'; }
        }
    }
?>