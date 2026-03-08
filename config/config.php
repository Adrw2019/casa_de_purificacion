<?php
// Base config. Copy config/local.sample.php to config/local.php and edit.
return [
    'app_name' => 'Casa de Purificacion',
    'base_url' => 'http://localhost/casa_de_purificacion',
    'timezone' => 'America/Bogota',

    'db' => [
        'host' => 'localhost',
        'name' => 'casa_de_purificacion',
        'user' => 'root',
        'pass' => '',
        'charset' => 'utf8mb4',
    ],

    'twilio' => [
        'account_sid' => '',
        'auth_token' => '',
        'whatsapp_from' => 'whatsapp:+14155238886',
        'default_country_code' => '57',
    ],

    'epayco' => [
        'cust_id_client' => '',
        'p_key' => '',
        'use_signature_check' => true,
        // Checkout public key (frontend)
        'public_key' => '',
        // true = pruebas, false = produccion
        'test_mode' => true,
    ],

    'professional' => [
        'default_name' => 'Profesional',
        'default_phone' => '3180088508',
    ],
];
