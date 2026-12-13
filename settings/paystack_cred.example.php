<?php
// settings/paystack_cred.example.php
// Copy this file to settings/paystack_cred.php and put in your Paystack secret key.
// AI Contribution: 0%
// Independent Contribution: 100%
// AI-assisted sections: same as settings/db_cred.php (settings)
// Independently developed: same as settings/db_cred.php (settings)

define('PAYSTACK_SECRET_KEY', 'sk_test_your_key_here');

// Payments are charged in Ghana cedis
define('PAYSTACK_CURRENCY', 'GHS');

// Fixed test amount charged by Paystack (null to charge the real total)
define('PAYSTACK_DEMO_AMOUNT', 1.00);
