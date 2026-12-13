<?php
// settings/mail_cred.example.php
// Copy this file to settings/mail_cred.php and fill in the sending email account.
// AI Contribution: 100%
// Independent Contribution: 0%
// AI-assisted sections: same as settings/db_cred.php (settings)
// Independently developed: same as settings/db_cred.php (settings)

define('MAIL_SMTP_HOST', 'smtp.gmail.com');
define('MAIL_SMTP_PORT', 465);          // 465 with 'ssl', or 587 with 'tls'
define('MAIL_SMTP_SECURE', 'ssl');      // 'ssl' or 'tls'
define('MAIL_SMTP_USER', '');           // sender email address
define('MAIL_SMTP_PASS', '');           // app password

define('MAIL_FROM', '');                // sender address
define('MAIL_FROM_NAME', 'Buzz & Bloom');
