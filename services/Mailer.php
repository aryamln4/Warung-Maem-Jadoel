<?php
declare(strict_types=1);

use PHPMailer\PHPMailer\PHPMailer;

final class MailerService
{
    public function sendReset(
        string $to,
        string $name,
        string $link
    ): void {
        $autoload = BASE_PATH . '/vendor/autoload.php';

        if (!is_file($autoload)) {
            throw new RuntimeException(
                'PHPMailer tidak ditemukan. Folder vendor belum terpasang.'
            );
        }

        require_once $autoload;

        $host = trim((string) env('SMTP_HOST', ''));
        $username = trim((string) env('SMTP_USERNAME', ''));
        $password = (string) env('SMTP_PASSWORD', '');
        $encryption = strtolower(trim((string) env('SMTP_ENCRYPTION', 'tls')));
        $portValue = trim((string) env('SMTP_PORT', ''));
        $port = $portValue !== '' ? (int) $portValue : ($encryption === 'ssl' || $encryption === 'smtps' ? 465 : 587);
        $from = trim((string) env('MAIL_FROM', $username));
        $fromName = trim((string) env('MAIL_FROM_NAME', 'Warung Maem Jadoel'));

        if ($host === '' || $username === '' || $password === '') {
            throw new RuntimeException('Konfigurasi SMTP belum lengkap di .env');
        }
        if ($port < 1 || $port > 65535) {
            throw new RuntimeException('SMTP_PORT harus berupa port yang valid.');
        }
        if (!filter_var($from, FILTER_VALIDATE_EMAIL)) {
            throw new RuntimeException('MAIL_FROM harus berisi alamat email pengirim yang valid.');
        }
        if (!in_array($encryption, ['tls', 'starttls', 'ssl', 'smtps', 'none', 'off'], true)) {
            throw new RuntimeException('SMTP_ENCRYPTION hanya boleh tls, ssl, atau none.');
        }

        $mail = new PHPMailer(true);
        $mail->isSMTP();
        $mail->Host = $host;
        $mail->SMTPAuth = true;
        $mail->Username = $username;
        $mail->Password = $password;
        $mail->Port = $port;
        $mail->CharSet = 'UTF-8';
        $mail->Timeout = max(5, min(60, (int) env('SMTP_TIMEOUT', 15)));
        $mail->SMTPDebug = 0;

        if (in_array($encryption, ['ssl', 'smtps'], true)) {
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
            $mail->SMTPAutoTLS = false;
        } elseif (in_array($encryption, ['tls', 'starttls'], true)) {
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->SMTPAutoTLS = true;
        } else {
            $mail->SMTPSecure = '';
            $mail->SMTPAutoTLS = false;
        }

        $mail->setFrom($from, $fromName !== '' ? $fromName : 'Warung Maem Jadoel');

        $mail->addAddress($to, $name);

        $mail->isHTML(true);
        $mail->Subject = 'Reset Sandi Warung Maem Jadoel';

        $mail->Body = '
            <div style="font-family:Arial,sans-serif">
                <h2>Permintaan Reset Sandi</h2>
                <p>Halo ' . htmlspecialchars(
                    $name,
                    ENT_QUOTES,
                    'UTF-8'
                ) . ',</p>

                <p>Klik tombol berikut untuk mengatur
                ulang kata sandi akun kamu.</p>

                <p>
                    <a href="' . htmlspecialchars(
                        $link,
                        ENT_QUOTES,
                        'UTF-8'
                    ) . '"
                    style="background:#7c4b2a;color:white;
                    padding:12px 20px;text-decoration:none;
                    border-radius:8px">
                    Reset Kata Sandi
                    </a>
                </p>

                <p>Tautan berlaku selama 1 jam.</p>
                <p>Jika kamu tidak meminta reset sandi,
                abaikan email ini.</p>
            </div>
        ';

        $mail->AltBody =
            "Halo $name.\n\nReset sandi melalui tautan berikut:\n$link\n\nTautan berlaku 1 jam.";

        $mail->send();
    }
}
