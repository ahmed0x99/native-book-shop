<?php
declare(strict_types=1);

use PHPMailer\PHPMailer\Exception as MailerException;
use PHPMailer\PHPMailer\PHPMailer;

require_once dirname(__DIR__) . '/vendor/autoload.php';

function app_config(): array
{
    // Load local project configuration from a simple PHP array file.
    static $config = null;

    if ($config !== null) {
        return $config;
    }

    $path = __DIR__ . '/config.php';
    $config = is_file($path) ? (array) require $path : [];

    return $config;
}

function config_value(string $section, string $key, mixed $default = null): mixed
{
    // Allow environment variables to override local config values.
    $envKey = strtoupper($section . '_' . $key);
    $envValue = getenv($envKey);

    if ($envValue !== false && $envValue !== '') {
        return $envValue;
    }

    $config = app_config();
    return $config[$section][$key] ?? $default;
}

function library_admin_email(): string
{
    // Read the library admin email from config with env override support.
    return trim((string) config_value('mail', 'admin_email', 'library-admin@example.com'));
}

function send_library_admin_mail(string $subject, string $htmlBody, string $plainBody): array
{
    // Prepare a PHPMailer instance that can work with SMTP or local mail().
    $mailer = new PHPMailer(true);

    try {
        $host = trim((string) config_value('mail', 'host', ''));
        $username = trim((string) config_value('mail', 'username', ''));
        $password = (string) config_value('mail', 'password', '');
        $port = (int) config_value('mail', 'port', 587);
        $encryption = trim((string) config_value('mail', 'encryption', ''));

        if ($host !== '') {
            $mailer->isSMTP();
            $mailer->Host = $host;
            $mailer->Port = $port > 0 ? $port : 587;
            $mailer->SMTPAuth = $username !== '';
            $mailer->Timeout = 10;
            $mailer->SMTPKeepAlive = false;

            if ($mailer->SMTPAuth) {
                $mailer->Username = $username;
                $mailer->Password = $password;
            }

            if ($encryption !== '') {
                $mailer->SMTPSecure = $encryption;
            }
        }

        $fromEmail = trim((string) config_value('mail', 'from_address', 'no-reply@example.com'));
        $fromName = trim((string) config_value('mail', 'from_name', 'Library Website'));

        $mailer->setFrom($fromEmail, $fromName);
        $mailer->addAddress(library_admin_email(), 'Library Admin');
        $mailer->Subject = $subject;
        $mailer->isHTML(true);
        $mailer->Body = $htmlBody;
        $mailer->AltBody = $plainBody;
        $mailer->CharSet = 'UTF-8';
        $mailer->send();

        return ['success' => true, 'message' => 'Email sent successfully.'];
    } catch (MailerException $exception) {
        return ['success' => false, 'message' => $exception->getMessage()];
    }
}
