<?php
/**
 * Simple SMTP Mailer for XAMPP — no Composer or extensions required.
 * Uses PHP fsockopen() to connect directly to Gmail SMTP (TLS/587).
 * 
 * CONFIGURE YOUR CREDENTIALS BELOW:
 */

define('SMTP_HOST', 'smtp.gmail.com');
define('SMTP_PORT', 587);
define('SMTP_USER', 'your_gmail@gmail.com');      // <-- Your Gmail address
define('SMTP_PASS', 'your_app_password_here');    // <-- Gmail App Password (not your normal password)
define('MAIL_FROM_NAME', 'Iyer Matrimony');
define('MAIL_FROM_ADDR', 'your_gmail@gmail.com'); // <-- Same Gmail address

/**
 * Send an email via SMTP.
 * @param string $to       Recipient email
 * @param string $subject  Email subject
 * @param string $body     HTML body
 * @return bool|string     true on success, error string on failure
 */
function sendMail($to, $subject, $body) {
    $host = SMTP_HOST;
    $port = SMTP_PORT;
    $user = base64_encode(SMTP_USER);
    $pass = base64_encode(SMTP_PASS);
    $from = MAIL_FROM_ADDR;
    $fromName = MAIL_FROM_NAME;

    // Connect with STARTTLS
    $socket = fsockopen("tcp://$host", $port, $errno, $errstr, 10);
    if (!$socket) {
        return "Connection failed: $errstr ($errno)";
    }

    $response = fgets($socket, 512);
    if (substr($response, 0, 3) != '220') {
        fclose($socket);
        return "SMTP greeting failed: $response";
    }

    $commands = [
        "EHLO localhost\r\n"    => '250',
        "STARTTLS\r\n"          => '220',
    ];

    foreach ($commands as $cmd => $expectedCode) {
        fputs($socket, $cmd);
        $resp = '';
        while (true) {
            $line = fgets($socket, 512);
            $resp .= $line;
            if ($line[3] == ' ') break;
        }
        if (substr(trim($resp), 0, 3) != $expectedCode) {
            fclose($socket);
            return "SMTP command '$cmd' failed: $resp";
        }
    }

    // Upgrade to TLS
    stream_socket_enable_crypto($socket, true, STREAM_CRYPTO_METHOD_TLS_CLIENT);

    // Re-send EHLO after TLS upgrade
    fputs($socket, "EHLO localhost\r\n");
    $resp = '';
    while (true) {
        $line = fgets($socket, 512);
        $resp .= $line;
        if ($line[3] == ' ') break;
    }

    // AUTH LOGIN
    fputs($socket, "AUTH LOGIN\r\n");
    fgets($socket, 512); // 334 Username

    fputs($socket, "$user\r\n");
    fgets($socket, 512); // 334 Password

    fputs($socket, "$pass\r\n");
    $authResp = fgets($socket, 512);
    if (substr($authResp, 0, 3) != '235') {
        fclose($socket);
        return "Authentication failed. Check SMTP_USER and SMTP_PASS. Response: $authResp";
    }

    // MAIL FROM
    fputs($socket, "MAIL FROM:<$from>\r\n");
    fgets($socket, 512);

    // RCPT TO
    fputs($socket, "RCPT TO:<$to>\r\n");
    fgets($socket, 512);

    // DATA
    fputs($socket, "DATA\r\n");
    fgets($socket, 512);

    // Headers + Body
    $date = date('r');
    $message  = "Date: $date\r\n";
    $message .= "From: =?UTF-8?B?" . base64_encode($fromName) . "?= <$from>\r\n";
    $message .= "To: $to\r\n";
    $message .= "Subject: =?UTF-8?B?" . base64_encode($subject) . "?=\r\n";
    $message .= "MIME-Version: 1.0\r\n";
    $message .= "Content-Type: text/html; charset=UTF-8\r\n";
    $message .= "\r\n";
    $message .= $body;
    $message .= "\r\n.\r\n";

    fputs($socket, $message);
    $sendResp = fgets($socket, 512);

    fputs($socket, "QUIT\r\n");
    fclose($socket);

    if (substr($sendResp, 0, 3) == '250') {
        return true;
    }
    return "Send failed: $sendResp";
}
