<?php
/**
 * App\Helpers\Mail
 * Email sending. Uses SMTP via whatever transport is configured;
 * falls back to PHP mail() in dev. Wrapped so PHPMailer can be dropped in.
 */
namespace App\Helpers;

class Mail
{
    public static function send(string $to, string $subject, string $bodyHtml): bool
    {
        $host = setting('smtp_host', '');
        if ($host !== '') {
            return self::smtpSend($to, $subject, $bodyHtml);
        }
        return self::mailSend($to, $subject, $bodyHtml);
    }

    private static function mailSend(string $to, string $subject, string $body): bool
    {
        $from = setting('smtp_user', 'no-reply@hr-portal.com');
        $fromName = setting('company_name', 'HR Portal');
        $headers = "MIME-Version: 1.0\r\n"
            . "Content-Type: text/html; charset=UTF-8\r\n"
            . "From: $fromName <$from>\r\n"
            . "X-Mailer: PHP/" . phpversion() . "\r\n";
        return @mail($to, '=?UTF-8?B?' . base64_encode($subject) . '?=', $body, $headers);
    }

    private static function smtpSend(string $to, string $subject, string $body): bool
    {
        // Minimal SMTP transport via fsockopen (plain/TLS), no external deps.
        try {
            $smtp   = setting('smtp_host');
            $port   = (int)setting('smtp_port', 587);
            $user   = setting('smtp_user');
            $pass   = setting('smtp_pass');
            $from   = setting('smtp_user', 'no-reply@hr-portal.com');

            $errnum = 0; $errstr = '';
            $fp = @fsockopen($smtp, $port, $errnum, $errstr, 10);
            if (!$fp) return false;
            $read = static function () use ($fp) { return fgets($fp, 515); };
            $write = static function (string $cmd) use ($fp): string { fwrite($fp, $cmd . "\r\n"); return fgets($fp, 515); };

            if (str_starts_with($read(), '220') === false) return false;
            $write('EHLO ' . ($_SERVER['SERVER_NAME'] ?? 'localhost'));

            // Opportunistic STARTTLS
            if ($port === 587) {
                fwrite($fp, "STARTTLS\r\n"); fgets($fp, 515);
                stream_socket_enable_crypto($fp, true, STREAM_CRYPTO_METHOD_TLS_CLIENT);
                $write('EHLO ' . ($_SERVER['SERVER_NAME'] ?? 'localhost'));
            }
            $write('AUTH LOGIN');
            $write(base64_encode($user));
            $write(base64_encode($pass));
            $write("MAIL FROM:<$from>");
            $write("RCPT TO:<$to>");
            $write('DATA');
            fwrite($fp, "From: <$from>\r\nTo: <$to>\r\nSubject: =?UTF-8?B?" . base64_encode($subject) . "?=\r\n"
                . "MIME-Version: 1.0\r\nContent-Type: text/html; charset=UTF-8\r\n\r\n"
                . $body . "\r\n.\r\n");
            $write('QUIT');
            fclose($fp);
            return true;
        } catch (\Throwable $e) {
            error_log('Mail::smtpSend ' . $e->getMessage());
            return false;
        }
    }
}