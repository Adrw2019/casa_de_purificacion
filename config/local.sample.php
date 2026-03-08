<?php
// Copy to config/local.php and override settings.
return [
    'base_url' => 'http://localhost/casa_de_purificacion',
    'db' => [
        'host' => 'localhost',
        'name' => 'casa_de_purificacion',
        'user' => 'root',
        'pass' => '',
    ],
    'twilio' => [
        'account_sid' => 'ACxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxx',
        'auth_token' => 'your_auth_token',
        'whatsapp_from' => 'whatsapp:+14155238886',
    ],
    'epayco' => [
        'cust_id_client' => 'your_cust_id_client',
        'p_key' => 'your_p_key',
    ],
];
