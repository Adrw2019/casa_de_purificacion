<?php
require_once __DIR__ . '/helpers.php';

function twilio_send_whatsapp(string $toPhone, string $message): array {
    $config = app_config();
    $sid = $config['twilio']['account_sid'] ?? '';
    $token = $config['twilio']['auth_token'] ?? '';
    $from = $config['twilio']['whatsapp_from'] ?? '';

    if ($sid === '' || $token === '' || $from === '') {
        return ['ok' => false, 'error' => 'Twilio not configured'];
    }

    $to = to_whatsapp($toPhone);
    if ($to === '') {
        return ['ok' => false, 'error' => 'Invalid phone'];
    }

    $url = 'https://api.twilio.com/2010-04-01/Accounts/' . $sid . '/Messages.json';
    $postFields = http_build_query([
        'To' => $to,
        'From' => $from,
        'Body' => $message,
    ]);

    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $postFields);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_USERPWD, $sid . ':' . $token);
    $response = curl_exec($ch);
    $err = curl_error($ch);
    $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if ($err) {
        return ['ok' => false, 'error' => $err];
    }

    if ($code < 200 || $code >= 300) {
        return ['ok' => false, 'error' => 'Twilio error', 'status' => $code, 'response' => $response];
    }

    return ['ok' => true, 'response' => $response];
}
