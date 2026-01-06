<?php
ob_start(); // Start output buffering

require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php'; 
require 'PHPMailer/src/SMTP.php';

error_reporting(E_ALL);
ini_set('display_errors', 1);

class MailSender {
    var $mailer;
    var $body = '';
    var $body_alt = '';

    public function __construct($host, $username, $password, $isHTML = true) {
        $mail = new PHPMailer\PHPMailer\PHPMailer;
        $mail->isSMTP();
        $mail->Host = $host;
        $mail->SMTPAuth = true;
        $mail->Username = $username;
        $mail->Password = $password;
        $mail->isHTML($isHTML);
        $mail->CharSet = 'UTF-8';
        $mail->SMTPDebug = 0;  // Disable debugging
        $mail->Debugoutput = 'html';
        $this->mailer = $mail;
    }

    public function compose($args) {
        $this->body = "Name: " . $args['name'] . "<br>Phone: " . $args['phone'] . "<br>Email: " . $args['email'];
    }

    public function send($from, $to, $subject) {
        $this->mailer->Subject = $subject;
        $this->mailer->Body = $this->body;
        $this->mailer->AltBody = $this->body_alt;
        $this->mailer->setFrom($from);
        $this->mailer->addAddress($to);
        return $this->mailer->send();
    }
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = htmlspecialchars($_POST['name']);
    $phone = htmlspecialchars($_POST['phone']);
    $email = htmlspecialchars($_POST['email']);
 
    $mailer = new MailSender('smtp.gmail.com', 'hamzajannu74@gmail.com', 'lvrh fzbf bwib yppf');
    $mailer->compose(array('name' => $name, 'phone' => $phone, 'email' => $email));

    try {
        $sent = $mailer->send('info@zabrin.xyz', 'shmai.com@gmail.com', 'New Service Request');
        if ($sent) {
            header('Location: thankyou.html');
            exit();
        }
    } catch (Exception $e) {
        echo "Error sending email: " . $e->getMessage();
    }
} else {
    echo "Invalid request method.";
}

ob_end_flush(); // End output buffering and flush output
?>
