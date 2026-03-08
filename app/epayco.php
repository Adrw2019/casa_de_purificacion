<?php
require_once __DIR__ . '/helpers.php';

function epayco_verify_signature(array $payload): bool {
    $config = app_config();
    if (!($config['epayco']['use_signature_check'] ?? true)) {
        return true;
    }
    $custId = $config['epayco']['cust_id_client'] ?? '';
    $pKey = $config['epayco']['p_key'] ?? '';
    if ($custId === '' || $pKey === '') {
        return false;
    }

    $refPayco = $payload['x_ref_payco'] ?? '';
    $transactionId = $payload['x_transaction_id'] ?? '';
    $amount = $payload['x_amount'] ?? '';
    $currency = $payload['x_currency_code'] ?? '';
    $signature = $payload['x_signature'] ?? '';

    if ($refPayco === '' || $transactionId === '' || $amount === '' || $currency === '' || $signature === '') {
        return false;
    }

    $expected = md5($custId . '^' . $pKey . '^' . $refPayco . '^' . $transactionId . '^' . $amount . '^' . $currency);
    return hash_equals($expected, $signature);
}

function epayco_is_paid(array $payload): bool {
    $response = strtolower((string)($payload['x_response'] ?? ''));
    $approval = (string)($payload['x_approval_code'] ?? '');
    return $response === 'accepted' && $approval !== '';
}
