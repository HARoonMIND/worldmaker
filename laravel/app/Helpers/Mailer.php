<?php

namespace App\Helpers;

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

class Mailer
{
    const HOST      = 'mail.worldmakers.in';
    const PORT      = 465;
    const USERNAME  = 'noreply@worldmakers.in';
    const PASSWORD  = 'P2EzIm@MWWK2W#Xx';
    const FROM      = 'noreply@worldmakers.in';
    const FROM_NAME = 'WorldMakers.in';

    /**
     * Send an HTML email via PHPMailer.
     *
     * @param  string       $toEmail
     * @param  string       $toName
     * @param  string       $subject
     * @param  string       $htmlBody   Rendered HTML string
     * @param  string|null  $replyTo
     * @return void
     * @throws \Exception
     */
    public static function send(string $toEmail, string $toName, string $subject, string $htmlBody, ?string $replyTo = null): void
    {
        $mail = new PHPMailer(true);
        $mail->isSMTP();
        $mail->Host       = self::HOST;
        $mail->SMTPAuth   = true;
        $mail->Username   = self::USERNAME;
        $mail->Password   = self::PASSWORD;
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
        $mail->Port       = self::PORT;

        $mail->setFrom(self::FROM, self::FROM_NAME);
        $mail->addAddress($toEmail, $toName);

        if ($replyTo) {
            $mail->addReplyTo($replyTo, $toName);
        }

        $mail->isHTML(true);
        $mail->Subject = $subject;
        $mail->Body    = $htmlBody;

        $mail->send();
    }
}
