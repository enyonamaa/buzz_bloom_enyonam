<?php
// controllers/mail_controller.php
// Sends emails through SMTP.
// AI Contribution: 65%
// Independent Contribution: 35%
// AI-assisted sections: same as controllers/customer_controller.php (accounts and email group)
// Independently developed: same as controllers/customer_controller.php (accounts and email group)

require_once __DIR__ . '/../settings/mail_cred.php';

const MAIL_OUTBOX_DIR = __DIR__ . '/../mail_outbox';

// Check that the email settings are filled in
function mail_is_configured()
{
    return MAIL_SMTP_HOST !== '' && MAIL_SMTP_USER !== '' && MAIL_SMTP_PASS !== '';
}

// Send an email
function send_email($to, $subject, $text_body, $html_body)
{
    // Only allow a single valid address
    if (!filter_var($to, FILTER_VALIDATE_EMAIL) || preg_match('/[\r\n]/', $to . $subject)) {
        return false;
    }

    $message = mail_build_message($to, $subject, $text_body, $html_body);

    if (!mail_is_configured()) {
        return mail_save_to_outbox($to, $subject, $message);
    }

    $ok = mail_smtp_send($to, $message);
    if (!$ok) {
        error_log('Buzz & Bloom: could not send email to ' . $to);
    }
    return $ok;
}

// Build the email
function mail_build_message($to, $subject, $text_body, $html_body)
{
    $from      = MAIL_FROM !== '' ? MAIL_FROM : MAIL_SMTP_USER;
    $from_name = '=?UTF-8?B?' . base64_encode(MAIL_FROM_NAME) . '?=';
    $boundary  = 'bb_' . bin2hex(random_bytes(12));
    $domain    = substr(strrchr($from !== '' ? $from : 'shop@localhost', '@'), 1);

    $headers = [
        'Date: ' . date('r'),
        'From: ' . $from_name . ' <' . $from . '>',
        'To: <' . $to . '>',
        'Subject: =?UTF-8?B?' . base64_encode($subject) . '?=',
        'Message-ID: <' . bin2hex(random_bytes(16)) . '@' . $domain . '>',
        'MIME-Version: 1.0',
        'Content-Type: multipart/alternative; boundary="' . $boundary . '"',
    ];

    $parts = [
        '--' . $boundary,
        'Content-Type: text/plain; charset=UTF-8',
        'Content-Transfer-Encoding: base64',
        '',
        rtrim(chunk_split(base64_encode($text_body), 76, "\r\n")),
        '--' . $boundary,
        'Content-Type: text/html; charset=UTF-8',
        'Content-Transfer-Encoding: base64',
        '',
        rtrim(chunk_split(base64_encode($html_body), 76, "\r\n")),
        '--' . $boundary . '--',
    ];

    return implode("\r\n", $headers) . "\r\n\r\n" . implode("\r\n", $parts) . "\r\n";
}

// Save the email as a file instead of sending it
function mail_save_to_outbox($to, $subject, $message)
{
    // Only on a local test computer: on a real server the files could be read by anyone
    $host = strtolower(explode(':', $_SERVER['HTTP_HOST'] ?? 'localhost')[0]);
    if (!in_array($host, ['localhost', '127.0.0.1'], true)) {
        error_log('Buzz & Bloom: email to ' . $to . ' not sent (email settings are not filled in)');
        return false;
    }
    if (!is_dir(MAIL_OUTBOX_DIR) && !@mkdir(MAIL_OUTBOX_DIR, 0700, true)) {
        return false;
    }
    $htaccess = MAIL_OUTBOX_DIR . '/.htaccess';
    if (!is_file($htaccess)) {
        file_put_contents($htaccess, "Require all denied\n");
    }

    // Decode the parts so the file is readable
    $readable = "To: $to\r\nSubject: $subject\r\nSaved: " . date('Y-m-d H:i:s') . "\r\n\r\n";
    if (preg_match_all('/Content-Type: (text\/\w+).*?\r\n\r\n(.*?)\r\n--/s', $message, $m, PREG_SET_ORDER)) {
        foreach ($m as $part) {
            $readable .= '----- ' . $part[1] . " -----\r\n" . base64_decode($part[2]) . "\r\n\r\n";
        }
    }

    $name = date('Ymd-His') . '-' . preg_replace('/[^a-z0-9]+/i', '_', $to) . '-' . bin2hex(random_bytes(3)) . '.txt';
    return file_put_contents(MAIL_OUTBOX_DIR . '/' . $name, $readable) !== false;
}

// Send the email through the SMTP server
function mail_smtp_send($to, $message)
{
    $secure = strtolower(MAIL_SMTP_SECURE);
    $remote = ($secure === 'ssl' ? 'ssl://' : 'tcp://') . MAIL_SMTP_HOST . ':' . (int) MAIL_SMTP_PORT;
    $context = stream_context_create(['ssl' => [
        'verify_peer' => true,
        'verify_peer_name' => true,
        'peer_name' => MAIL_SMTP_HOST,
    ]]);

    $smtp = @stream_socket_client($remote, $errno, $errstr, 15, STREAM_CLIENT_CONNECT, $context);
    if (!$smtp) {
        error_log("SMTP connect failed: $errstr ($errno)");
        return false;
    }
    stream_set_timeout($smtp, 15);

    $from = MAIL_FROM !== '' ? MAIL_FROM : MAIL_SMTP_USER;
    $host = parse_url(BASE_URL, PHP_URL_HOST) ?: 'localhost';

    $ok = mail_smtp_expect($smtp, [220])
        && mail_smtp_command($smtp, "EHLO $host", [250]);

    if ($ok && $secure === 'tls') {
        $ok = mail_smtp_command($smtp, 'STARTTLS', [220])
            && stream_socket_enable_crypto($smtp, true, STREAM_CRYPTO_METHOD_TLS_CLIENT)
            && mail_smtp_command($smtp, "EHLO $host", [250]);
    }

    $ok = $ok
        && mail_smtp_command($smtp, 'AUTH LOGIN', [334])
        && mail_smtp_command($smtp, base64_encode(MAIL_SMTP_USER), [334])
        && mail_smtp_command($smtp, base64_encode(MAIL_SMTP_PASS), [235])
        && mail_smtp_command($smtp, "MAIL FROM:<$from>", [250])
        && mail_smtp_command($smtp, "RCPT TO:<$to>", [250, 251])
        && mail_smtp_command($smtp, 'DATA', [354]);

    if ($ok) {
        // Lines starting with "." must be doubled
        $body = preg_replace('/^\./m', '..', $message);
        $ok = mail_smtp_command($smtp, rtrim($body, "\r\n") . "\r\n.", [250]);
    }

    @fwrite($smtp, "QUIT\r\n");
    fclose($smtp);
    return $ok;
}

// Send a command and check the reply
function mail_smtp_command($smtp, $command, $codes)
{
    if (fwrite($smtp, $command . "\r\n") === false) {
        return false;
    }
    return mail_smtp_expect($smtp, $codes);
}

// Read the server's reply
function mail_smtp_expect($smtp, $codes)
{
    $reply = '';
    while (($line = fgets($smtp, 515)) !== false) {
        $reply .= $line;
        // "250-" means more lines follow
        if (strlen($line) < 4 || $line[3] !== '-') {
            break;
        }
    }
    $code = (int) substr($reply, 0, 3);
    if (!in_array($code, $codes, true)) {
        // Do not log the password
        error_log('SMTP unexpected reply: ' . trim($reply));
        return false;
    }
    return true;
}
