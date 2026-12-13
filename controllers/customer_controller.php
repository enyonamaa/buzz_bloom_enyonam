<?php
// controllers/customer_controller.php
// Customer functions used by the pages.
// AI Contribution: 65%
// Independent Contribution: 35%
// AI-assisted sections: email confirmation and password reset links (random tokens stored as SHA-256 hashes, expiry times), sending email over SMTP, checking the email domain can receive mail, shared password-rule check, protections (same message for unknown emails, one email a minute, new session id at login)
// Independently developed: registration and login fields, password strength rules, date of birth for the 18+ rule, account flow (confirm email before logging in, admins to the dashboard and customers to the shop), wording of the emails and pages

require_once __DIR__ . '/../classes/customer_class.php';

// Save a new customer
function register_customer_ctr($name, $email, $password_hash, $contact, $dob, $role)
{
    $customer = new customer_class();
    return $customer->add_customer($name, $email, $password_hash, $contact, $dob, $role);
}

// ---------- Password rules ----------

// Check a new password against the rules
function password_errors($password, $confirm)
{
    $errors = [];
    $missing = [];
    if (strlen($password) < 8) {
        $missing[] = 'at least 8 characters';
    }
    if (!preg_match('/[A-Z]/', $password)) {
        $missing[] = 'an uppercase letter';
    }
    if (!preg_match('/[a-z]/', $password)) {
        $missing[] = 'a lowercase letter';
    }
    if (!preg_match('/[0-9]/', $password)) {
        $missing[] = 'a number';
    }
    if (!preg_match('/[^A-Za-z0-9]/', $password)) {
        $missing[] = 'a special character (such as ! @ # $)';
    }
    if ($missing) {
        $errors[] = 'Your password needs ' . implode(', ', $missing) . '.';
    } elseif (strlen($password) > 72) {
        $errors[] = 'Your password must be 72 characters or fewer.';
    }

    if ($password !== $confirm) {
        $errors[] = 'The two passwords do not match.';
    }
    return $errors;
}

// ---------- Password reset ----------
const RESET_LINK_MINUTES = 60;

// Send a reset link
function request_password_reset_ctr($email)
{
    $customer = new customer_class();
    $row = $customer->get_customer_by_email($email);
    if (!$row) {
        return false;
    }

    $token = bin2hex(random_bytes(32));
    $expires = date('Y-m-d H:i:s', time() + RESET_LINK_MINUTES * 60);
    if (!$customer->set_reset_token($row['customer_id'], hash('sha256', $token), $expires)) {
        return false;
    }
    return send_reset_email_ctr($row['customer_name'], $row['customer_email'], $token);
}

// Send the reset email
function send_reset_email_ctr($name, $email, $token)
{
    require_once __DIR__ . '/mail_controller.php';

    $link = BASE_URL . 'views/reset_password.php?token=' . $token;
    $first = explode(' ', trim($name))[0];
    $subject = 'Reset your Buzz & Bloom password';

    $text = "Hi $first,\n\n"
        . "Someone (hopefully you) asked to reset the password for your Buzz & Bloom account. "
        . "To choose a new password, open this link:\n\n"
        . "$link\n\n"
        . 'The link works for ' . RESET_LINK_MINUTES . " minutes and only once. "
        . "If you did not ask for this, you can ignore this email: your password has not changed.\n\n"
        . "Buzz & Bloom\n";

    $safe_first = htmlspecialchars($first, ENT_QUOTES, 'UTF-8');
    $safe_link  = htmlspecialchars($link, ENT_QUOTES, 'UTF-8');
    $html = '<div style="font-family:Arial,sans-serif;max-width:520px;margin:auto;color:#2b1a12">'
        . '<h2 style="color:#800230">Reset your password</h2>'
        . "<p>Hi $safe_first,</p>"
        . '<p>Someone (hopefully you) asked to reset the password for your Buzz &amp; Bloom account.</p>'
        . "<p style=\"margin:28px 0\"><a href=\"$safe_link\" style=\"background:#800230;color:#fff;"
        . 'padding:12px 22px;border-radius:999px;text-decoration:none;font-weight:bold">Choose a new password</a></p>'
        . '<p style="font-size:13px;color:#6b5a50">Or copy this link into your browser:<br>'
        . "<a href=\"$safe_link\" style=\"color:#800230;word-break:break-all\">$safe_link</a></p>"
        . '<p style="font-size:13px;color:#6b5a50">The link works for ' . RESET_LINK_MINUTES . ' minutes and only once. '
        . 'If you did not ask for this, you can ignore this email: your password has not changed.</p>'
        . '</div>';

    return send_email($email, $subject, $text, $html);
}

// Check a reset link
function check_reset_token_ctr($token)
{
    if (!is_string($token) || !preg_match('/^[a-f0-9]{64}$/', $token)) {
        return ['invalid', null];
    }
    $customer = new customer_class();
    $row = $customer->get_customer_by_reset_hash(hash('sha256', $token));
    if (!$row) {
        return ['invalid', null];
    }
    if (strtotime($row['reset_expires']) < time()) {
        return ['expired', null];
    }
    return ['ok', $row];
}

// Save a new password from a reset link
function reset_password_ctr($token, $new_password)
{
    [$status, $row] = check_reset_token_ctr($token);
    if ($status !== 'ok') {
        return false;
    }
    $customer = new customer_class();
    return $customer->reset_password($row['customer_id'], hash('sha256', $token),
        password_hash($new_password, PASSWORD_DEFAULT));
}

function email_exists_ctr($email)
{
    $customer = new customer_class();
    return $customer->email_exists($email);
}

// Check that the email domain can receive mail
function email_domain_accepts_mail($email)
{
    $domain = strtolower(substr(strrchr($email, '@'), 1));
    if ($domain === '') {
        return false;
    }

    $has_mail_server = function ($name) {
        $records = @dns_get_record($name, DNS_MX);
        if (!$records) {
            return false;
        }
        foreach ($records as $record) {
            $target = rtrim($record['target'] ?? '', '.');
            if ($target !== '') {
                return true;
            }
        }
        return false;
    };

    if ($has_mail_server($domain)) {
        return true;
    }
    // Check that DNS is working
    return $has_mail_server('gmail.com') ? false : null;
}

function get_customer_by_email_ctr($email)
{
    $customer = new customer_class();
    return $customer->get_customer_by_email($email);
}

// Check if a customer is under 18
function customer_is_under_18_ctr($customer_id)
{
    $customer = new customer_class();
    $dob = $customer->get_customer_dob($customer_id);
    if (!$dob) {
        return false;
    }
    $age = (new DateTime($dob))->diff(new DateTime('today'))->y;
    return $age < 18;
}

// Check an email and password
function login_customer_ctr($email, $password)
{
    $customer = get_customer_by_email_ctr($email);

    if ($customer && password_verify($password, $customer['customer_pass'])) {
        return $customer;
    }
    return false;
}
