<?php

function contact_mail_settings(?PDO $pdo = null): array {
    $settings = [
        'smtp_host' => 'smtp.gmail.com',
        'smtp_port' => 587,
        'smtp_encryption' => 'tls',
        'smtp_username' => 'dadebaygurbanow333@gmail.com',
        'smtp_password' => '',
        'from_email' => 'dadebaygurbanow333@gmail.com',
        'from_name' => 'Gerçek Ýigit',
        'to_email' => 'info@gercekyigit.com.tm, dadebaygurbanow333@gmail.com',
    ];

    // Retain existing hosted SMTP settings, while allowing local use without a database.
    if ($pdo) {
        try {
            $row = $pdo->query('SELECT * FROM smtp_settings WHERE is_active=1 LIMIT 1')->fetch(PDO::FETCH_ASSOC);
            if ($row) $settings = array_replace($settings, $row);
        } catch (Exception $e) {
            error_log('Contact SMTP settings could not be loaded from the database.');
        }
    }
    $local_file = __DIR__.'/mail.local.php';
    if (is_file($local_file)) {
        $local = require $local_file;
        if (!is_array($local)) throw new RuntimeException('Invalid local SMTP configuration.');
        $settings = array_replace($settings, $local);
    }
    foreach ([
        'GERCEK_SMTP_HOST'=>'smtp_host', 'GERCEK_SMTP_PORT'=>'smtp_port',
        'GERCEK_SMTP_ENCRYPTION'=>'smtp_encryption', 'GERCEK_SMTP_USER'=>'smtp_username',
        'GERCEK_SMTP_PASS'=>'smtp_password', 'GERCEK_MAIL_FROM'=>'from_email',
        'GERCEK_MAIL_FROM_NAME'=>'from_name', 'GERCEK_CONTACT_TO'=>'to_email',
    ] as $variable=>$key) {
        $value = getenv($variable);
        if ($value !== false) $settings[$key] = $value;
    }
    return $settings;
}

function contact_send_message(array $settings, array $fields, array $labels = []): void {
    $username = trim((string)($settings['smtp_username'] ?? ''));
    $password = (string)($settings['smtp_password'] ?? '');
    $host = trim((string)($settings['smtp_host'] ?? ''));
    $from = trim((string)($settings['from_email'] ?? '')) ?: $username;
    $recipients = array_map('trim', explode(',', (string)($settings['to_email'] ?? '')));
    $email = trim((string)($fields['email'] ?? ''));
    $name = trim((string)($fields['name'] ?? ''));
    $message = trim((string)($fields['message'] ?? ''));

    if ($host === '' || ($username !== '' && trim($password) === '')) {
        throw new RuntimeException('SMTP authentication has not been configured.');
    }
    foreach ([$from, $email, ...$recipients] as $address) {
        if (!filter_var($address, FILTER_VALIDATE_EMAIL)) throw new InvalidArgumentException('Invalid email address.');
    }
    if ($name === '' || $message === '') throw new InvalidArgumentException('Contact name and message are required.');

    require_once __DIR__.'/../vendor/autoload.php';
    $mail = new \PHPMailer\PHPMailer\PHPMailer(true);
    $mail->isSMTP();
    $mail->Host = $host;
    $mail->Port = (int)($settings['smtp_port'] ?? 587);
    $mail->Timeout = 15;
    $mail->SMTPAuth = $username !== '';
    $mail->Username = $username;
    $mail->Password = $host === 'smtp.gmail.com' ? preg_replace('/\s+/', '', $password) : $password;
    $encryption = strtolower(trim((string)($settings['smtp_encryption'] ?? 'tls')));
    if (in_array($encryption, ['ssl','smtps'], true)) $mail->SMTPSecure = \PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_SMTPS;
    elseif (in_array($encryption, ['tls','starttls'], true)) $mail->SMTPSecure = \PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_STARTTLS;

    $mail->CharSet = \PHPMailer\PHPMailer\PHPMailer::CHARSET_UTF8;
    $mail->Encoding = \PHPMailer\PHPMailer\PHPMailer::ENCODING_BASE64;
    $mail->setFrom($from, (string)($settings['from_name'] ?? 'Gerçek Ýigit'));
    // The visible sender may differ from the mailbox; the envelope sender stays the authenticated account.
    if (filter_var($username, FILTER_VALIDATE_EMAIL)) $mail->Sender = $username;
    // The configured recipients are independent from both the sender and visitor input.
    foreach ($recipients as $recipient) $mail->addAddress($recipient);
    $mail->addReplyTo($email, $name);
    $mail->Subject = trim(str_replace(["\r","\n"], ' ', (string)($fields['subject'] ?? ''))) ?: 'Gerçek Ýigit — Contact';

    $escape = static fn($value) => htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    $html = '';
    $plain = [];
    foreach (['name'=>'Name','email'=>'Email','phone'=>'Phone','project'=>'Product / service'] as $key=>$fallback) {
        $value = trim((string)($fields[$key] ?? ''));
        if ($value === '') continue;
        $label = $labels[$key] ?? $fallback;
        $html .= '<p><strong>'.$escape($label).':</strong> '.$escape($value).'</p>';
        $plain[] = $label.': '.$value;
    }
    $mail->isHTML(true);
    $mail->Body = $html.'<hr><div>'.nl2br($escape($message)).'</div>';
    $mail->AltBody = implode("\n", $plain)."\n\n".$message;
    if (!$mail->send()) throw new RuntimeException('SMTP delivery failed.');
}
