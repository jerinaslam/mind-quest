<?php

function sendNotificationEmail(string $toEmail, string $toName, string $subject, string $body): bool
{
    $smtpHost  = 'smtp.gmail.com';
    $smtpPort  = 587;
    $smtpUser  = 'jerinaslam56@gmail.com';     // আপনার নিজের Gmail ঠিকানা
    $smtpPass  = 'cixu sylo ujee lfmc';        // ১৬ অক্ষরের App Password (স্পেস ছাড়া)
    $fromEmail = $smtpUser;
    $fromName  = 'MIND QUEST';

    if ($toEmail === '' || $smtpUser === 'yourgmail@gmail.com') {
        return false;
    }

    $socket = @fsockopen($smtpHost, $smtpPort, $errno, $errstr, 10);
    if (!$socket) {
        return false;
    }

    $read = function () use ($socket) {
        $data = '';
        while ($line = fgets($socket, 515)) {
            $data .= $line;
            if (isset($line[3]) && $line[3] === ' ') {
                break;
            }
        }
        return $data;
    };

    $send = function (string $cmd) use ($socket, $read) {
        fwrite($socket, $cmd . "\r\n");
        return $read();
    };

    $read();
    $send('EHLO localhost');

    $tlsResp = $send('STARTTLS');
    if (strpos($tlsResp, '220') !== 0) {
        fclose($socket);
        return false;
    }

    stream_socket_enable_crypto($socket, true, STREAM_CRYPTO_METHOD_TLS_CLIENT);
    $send('EHLO localhost');

    $send('AUTH LOGIN');
    $send(base64_encode($smtpUser));
    $authResp = $send(base64_encode($smtpPass));

    if (strpos($authResp, '235') !== 0) {
        fclose($socket);
        return false;
    }

    $send("MAIL FROM:<{$fromEmail}>");
    $send("RCPT TO:<{$toEmail}>");
    $send('DATA');

    $headers  = "From: {$fromName} <{$fromEmail}>\r\n";
    $headers .= "To: {$toName} <{$toEmail}>\r\n";
    $headers .= "Subject: {$subject}\r\n";
    $headers .= "MIME-Version: 1.0\r\n";
    $headers .= "Content-Type: text/plain; charset=UTF-8\r\n";

    $mailResp = $send($headers . "\r\n" . $body . "\r\n.");
    $send('QUIT');
    fclose($socket);

    return strpos($mailResp, '250') === 0;
}