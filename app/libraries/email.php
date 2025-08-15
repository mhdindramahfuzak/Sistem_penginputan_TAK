<?php

require_once 'vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;


class Email
{
    protected $mail;

    public function __construct()
    {
        $this->mail = new PHPMailer(true);
    }

    public function send($to, $subject, $message, $fromEmail, $fromName)
    {
        try {
            // Konfigurasi SMTP
            $this->mail->isSMTP();
            $this->mail->SMTPAuth = true;
            $this->mail->SMTPSecure = 'tls';
            $this->mail->Host = 'smtp.gmail.com'; // Ganti dengan host SMTP yang sesuai
            $this->mail->Port = 587; // Ganti dengan port yang sesuai
            $this->mail->Username = 'projektia22@gmail.com'; // Ganti dengan email pengirim
            $this->mail->Password = 'btlyeztkxkcsjgqs'; // Ganti dengan password email pengirim

            // Set pengirim
            $this->mail->setFrom($fromEmail, $fromName);

            // Set penerima
            if (is_array($to)) {
                foreach ($to as $recipient) {
                    $this->mail->addAddress($recipient);
                }
            } else {
                $this->mail->addAddress($to);
            }

            // Set subjek dan isi pesan
            $this->mail->isHTML(true);
            $this->mail->Subject = $subject;
            $this->mail->Body = $message;

            // Kirim email
            $this->mail->send();
            return true;
        } catch (Exception $e) {
            return false;
        }
    }
}
?>