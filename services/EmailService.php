<?php
    require __DIR__ . '/../config/env.php';
    require_once __DIR__ . '/../controllers/LogsController.php';

    use PHPMailer\PHPMailer\PHPMailer;
    use PHPMailer\PHPMailer\Exception;
    require __DIR__ . '/../vendor/phpmailer/phpmailer/src/Exception.php';
    require __DIR__ . '/../vendor/phpmailer/phpmailer/src/PHPMailer.php';
    require __DIR__ . '/../vendor/phpmailer/phpmailer/src/SMTP.php';


class EmailService {
    private $host;
    private $smtpAuth;
    private $username;
    private $password;
    private $port;
    private $senderEmail = 'batstateunivcart@gmail.com';
    private $senderName = 'BatStateU Cart';

    private $log;

    public function __construct()
    {
        $this->host = $_ENV['SMTP_HOST'];                     
        $this->smtpAuth = $_ENV['SMTP_AUTH'];                              
        $this->username = $_ENV['SMTP_USERNAME'];
        $this->password = $_ENV['SMTP_PASSWORD'];
        $this->port = $_ENV['SMTP_PORT'];
    }

    /**
     * Send Email
     */
    public function send($to, $subject, $body) {

        // Load PHPMailer
        $mail = new \PHPMailer\PHPMailer\PHPMailer(true);
        $log = new LogsController();
        try {
            $mail->isSMTP();                                    
            $mail->Host = $this->host;                     
            $mail->SMTPAuth = $this->smtpAuth;                              
            $mail->Username = $this->username;
            $mail->Password = $this->password;
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port = $this->port;

            // Optional SSL bypass (use only for localhost)
            $mail->SMTPOptions = array(
                'ssl' => array(
                    'verify_peer' => false,
                    'verify_peer_name' => false,
                    'allow_self_signed' => true
                )
            );

            // Sender info (fixed)
            $mail->setFrom($this->senderEmail, $this->senderName);

            // Recipient
            $mail->addAddress($to);

            // Email content
            $mail->isHTML(true);
            $mail->Subject = $subject;
            $mail->Body = $body;

            $mail->send();
            $log->logEmail($to, $subject, $body, "Success");
            return [
                'success' => true,
                'message' => 'Email sent successfully to ' . $to
            ];


        } catch (\PHPMailer\PHPMailer\Exception $e) {
            $log->logEmail($to, $subject, $body . "\nError:" . $mail->ErrorInfo, "Failed");
            return [
                'success' => false,
                'message' => 'Mailer Error: ' . $mail->ErrorInfo
            ];
        } catch (\Exception $e) {
            $log->logEmail($to, $subject, $body . "\nError:" . $e->getMessage(), "Failed");
            return [
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ];
        }
    }
    

}
