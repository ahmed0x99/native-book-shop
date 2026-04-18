<?php
declare(strict_types=1);

return [
    'mail' => [
        'admin_email' => '01030976488aa@gmail.com',
        'host' => 'sandbox.smtp.mailtrap.io',
        'username' => '34825f3d055c2c',
        'password' => 'bf9290b0562d99',
        'port' => 587,
        'encryption' => 'tls',
        'from_address' => 'no-reply@example.com',
        'from_name' => 'Library Website',
    ],
    'botpress' => [
        'enabled' => true,
        'inject_url' => 'https://cdn.botpress.cloud/webchat/v3.6/inject.js',
        'config_url' => 'https://files.bpcontent.cloud/2026/04/17/15/20260417153341-ODKS73ED.js',
        'auto_open' => false,
    ],
];
