<?php
require_once __DIR__ . '/../app/helpers.php';
require_once __DIR__ . '/../app/db.php';
require_once __DIR__ . '/../app/twilio.php';
require_once __DIR__ . '/../app/epayco.php';

function ensure_default_professional(): array {
    $config = app_config();
    $existing = db_exec('SELECT * FROM professionals ORDER BY id ASC LIMIT 1')->fetch();
    if ($existing) {
        return $existing;
    }
    $id = db_insert(
        'INSERT INTO professionals (name, phone, created_at) VALUES (?, ?, NOW())',
        [$config['professional']['default_name'], $config['professional']['default_phone']]
    );
    return db_exec('SELECT * FROM professionals WHERE id = ?', [$id])->fetch();
}

function status_label(string $status): string {
    switch ($status) {
        case 'pending_payment':
            return 'Pago pendiente';
        case 'paid':
        case 'waiting':
            return 'En espera';
        case 'in_consult':
            return 'En consulta';
        case 'done':
            return 'Finalizada';
        default:
            return 'Desconocido';
    }
}

$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?? '/';
$basePath = parse_url(app_config()['base_url'], PHP_URL_PATH) ?? '';
if ($basePath !== '' && $basePath !== '/' && strpos($path, $basePath) === 0) {
    $path = substr($path, strlen($basePath));
}
$path = '/' . trim($path, '/');
if ($path === '/') {
    render('home');
    exit;
}

$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

if ($path === '/crear' && $method === 'GET') {
    ensure_default_professional();
    $professionals = db_exec('SELECT * FROM professionals ORDER BY id ASC')->fetchAll();
    render('create', ['professionals' => $professionals]);
    exit;
}

if ($path === '/servicios' && $method === 'GET') {
    render('services');
    exit;
}

if ($path === '/pago-servicio' && $method === 'GET') {
    $service = trim($_GET['service'] ?? '');
    $amount = (int)($_GET['amount'] ?? 0);
    if ($service === '' || $amount <= 0) {
        http_response_code(404);
        echo 'Servicio no encontrado';
        exit;
    }
    $amountFormatted = '$' . number_format($amount, 0, ',', '.');
    render('service_payment', [
        'service' => $service,
        'amount' => $amount,
        'amountFormatted' => $amountFormatted,
    ]);
    exit;
}

if ($path === '/crear' && $method === 'POST') {
    $name = trim($_POST['patient_name'] ?? '');
    $phone = trim($_POST['patient_phone'] ?? '');
    $amount = (int)($_POST['amount'] ?? 0);
    $professionalId = (int)($_POST['professional_id'] ?? 0);

    if ($name === '' || $phone === '' || $amount <= 0 || $professionalId <= 0) {
        http_response_code(400);
        echo 'Datos incompletos';
        exit;
    }

    $patientId = db_insert(
        'INSERT INTO patients (name, phone, created_at) VALUES (?, ?, NOW())',
        [$name, $phone]
    );

    $paymentRef = 'CP-' . time() . '-' . rand(1000, 9999);
    $token = bin2hex(random_bytes(16));

    $appointmentId = db_insert(
        'INSERT INTO appointments (professional_id, patient_id, status, payment_ref, access_token, created_at) VALUES (?, ?, ?, ?, ?, NOW())',
        [$professionalId, $patientId, 'pending_payment', $paymentRef, $token]
    );

    db_insert(
        'INSERT INTO payments (appointment_id, epayco_ref, amount, currency, status, created_at) VALUES (?, ?, ?, ?, ?, NOW())',
        [$appointmentId, $paymentRef, $amount, 'COP', 'pending']
    );

    render('payment_pending', [
        'payment_ref' => $paymentRef,
        'amount' => $amount,
        'appointment_id' => $appointmentId,
    ]);
    exit;
}

if ($path === '/api/crear-servicio' && $method === 'POST') {
    ensure_default_professional();

    $name = trim($_POST['patient_name'] ?? '');
    $phone = trim($_POST['patient_phone'] ?? '');
    $amount = (int)($_POST['amount'] ?? 0);

    if ($name === '' || $phone === '' || $amount <= 0) {
        json_response(['ok' => false, 'error' => 'Datos incompletos'], 400);
    }

    $professional = db_exec('SELECT * FROM professionals ORDER BY id ASC LIMIT 1')->fetch();
    if (!$professional) {
        json_response(['ok' => false, 'error' => 'Profesional no disponible'], 500);
    }

    $patientId = db_insert(
        'INSERT INTO patients (name, phone, created_at) VALUES (?, ?, NOW())',
        [$name, $phone]
    );

    $paymentRef = 'CP-' . time() . '-' . rand(1000, 9999);
    $token = bin2hex(random_bytes(16));

    $appointmentId = db_insert(
        'INSERT INTO appointments (professional_id, patient_id, status, payment_ref, access_token, created_at) VALUES (?, ?, ?, ?, ?, NOW())',
        [$professional['id'], $patientId, 'pending_payment', $paymentRef, $token]
    );

    db_insert(
        'INSERT INTO payments (appointment_id, epayco_ref, amount, currency, status, created_at) VALUES (?, ?, ?, ?, ?, NOW())',
        [$appointmentId, $paymentRef, $amount, 'COP', 'pending']
    );

    json_response([
        'ok' => true,
        'appointment_id' => $appointmentId,
        'payment_ref' => $paymentRef,
        'amount' => $amount,
    ]);
}

if ($path === '/simular-pago' && $method === 'GET') {
    $id = (int)($_GET['id'] ?? 0);
    if ($id <= 0) {
        http_response_code(400);
        echo 'ID invalido';
        exit;
    }

    $appointment = db_exec('SELECT a.*, p.phone as patient_phone, p.name as patient_name, pr.phone as pro_phone FROM appointments a JOIN patients p ON p.id = a.patient_id JOIN professionals pr ON pr.id = a.professional_id WHERE a.id = ?', [$id])->fetch();
    if (!$appointment) {
        http_response_code(404);
        echo 'No encontrado';
        exit;
    }

    db_exec('UPDATE appointments SET status = ?, paid_at = NOW() WHERE id = ?', ['waiting', $id]);
    db_exec('UPDATE payments SET status = ? WHERE appointment_id = ?', ['paid', $id]);

    $waitUrl = base_url('espera?id=' . $id . '&token=' . $appointment['access_token']);
    $proMessage = 'Pago confirmado. Paciente: ' . $appointment['patient_name'] . '. Panel: ' . base_url('profesional');
    $patientMessage = 'Pago confirmado. Te notificaremos cuando el profesional esté disponible. Sala de espera: ' . $waitUrl;

    twilio_send_whatsapp($appointment['pro_phone'], $proMessage);
    twilio_send_whatsapp($appointment['patient_phone'], $patientMessage);

    redirect($waitUrl);
}

if ($path === '/espera' && $method === 'GET') {
    $id = (int)($_GET['id'] ?? 0);
    $token = (string)($_GET['token'] ?? '');
    $appointment = db_exec('SELECT * FROM appointments WHERE id = ? AND access_token = ?', [$id, $token])->fetch();
    if (!$appointment) {
        http_response_code(404);
        echo 'No encontrado';
        exit;
    }
    render('patient_wait', [
        'appointment_id' => $id,
        'token' => $token,
        'status_label' => status_label($appointment['status']),
    ]);
    exit;
}

if ($path === '/consulta' && $method === 'GET') {
    $id = (int)($_GET['id'] ?? 0);
    $token = (string)($_GET['token'] ?? '');
    $appointment = db_exec('SELECT a.*, pr.phone as pro_phone FROM appointments a JOIN professionals pr ON pr.id = a.professional_id WHERE a.id = ? AND a.access_token = ?', [$id, $token])->fetch();
    if (!$appointment) {
        http_response_code(404);
        echo 'No encontrado';
        exit;
    }
    if ($appointment['status'] !== 'in_consult') {
        http_response_code(403);
        echo 'Aun no tienes acceso.';
        exit;
    }
    $whatsappUrl = 'https://wa.me/' . normalize_phone($appointment['pro_phone']);
    render('consult', ['whatsapp_url' => $whatsappUrl]);
    exit;
}

if ($path === '/profesional' && $method === 'GET') {
    ensure_default_professional();
    $appointments = db_exec(
        "SELECT a.*, p.name as patient_name, p.phone as patient_phone FROM appointments a JOIN patients p ON p.id = a.patient_id ORDER BY a.created_at DESC LIMIT 50"
    )->fetchAll();
    render('pro_dashboard', ['appointments' => $appointments]);
    exit;
}

if ($path === '/admitir' && $method === 'GET') {
    $id = (int)($_GET['id'] ?? 0);
    if ($id <= 0) {
        http_response_code(400);
        echo 'ID invalido';
        exit;
    }

    $appointment = db_exec('SELECT a.*, p.phone as patient_phone, p.name as patient_name, pr.phone as pro_phone FROM appointments a JOIN patients p ON p.id = a.patient_id JOIN professionals pr ON pr.id = a.professional_id WHERE a.id = ?', [$id])->fetch();
    if (!$appointment) {
        http_response_code(404);
        echo 'No encontrado';
        exit;
    }

    db_exec('UPDATE appointments SET status = ?, access_granted_at = NOW() WHERE id = ?', ['in_consult', $id]);

    $consultUrl = base_url('consulta?id=' . $id . '&token=' . $appointment['access_token']);
    $patientMessage = 'El profesional ya esta disponible. Ingresa aqui: ' . $consultUrl;
    twilio_send_whatsapp($appointment['patient_phone'], $patientMessage);

    redirect(base_url('profesional'));
}

if ($path === '/api/estado' && $method === 'GET') {
    $id = (int)($_GET['id'] ?? 0);
    $token = (string)($_GET['token'] ?? '');
    $appointment = db_exec('SELECT a.*, pr.phone as pro_phone FROM appointments a JOIN professionals pr ON pr.id = a.professional_id WHERE a.id = ? AND a.access_token = ?', [$id, $token])->fetch();
    if (!$appointment) {
        json_response(['ok' => false]);
    }
    $access = $appointment['status'] === 'in_consult';
    $whatsappUrl = 'https://wa.me/' . normalize_phone($appointment['pro_phone']);
    json_response([
        'ok' => true,
        'status' => $appointment['status'],
        'status_label' => status_label($appointment['status']),
        'access' => $access,
        'whatsapp_url' => $whatsappUrl,
    ]);
}

if ($path === '/webhook/epayco' && $method === 'POST') {
    $payload = $_POST;

    if (!epayco_verify_signature($payload)) {
        http_response_code(400);
        echo 'Invalid signature';
        exit;
    }

    $refPayco = $payload['x_ref_payco'] ?? '';
    $extra = $payload['x_extra1'] ?? '';

    $appointment = null;
    if ($extra !== '' && ctype_digit($extra)) {
        $appointment = db_exec('SELECT a.*, p.phone as patient_phone, p.name as patient_name, pr.phone as pro_phone FROM appointments a JOIN patients p ON p.id = a.patient_id JOIN professionals pr ON pr.id = a.professional_id WHERE a.id = ?', [(int)$extra])->fetch();
    }
    if (!$appointment && $refPayco !== '') {
        $appointment = db_exec('SELECT a.*, p.phone as patient_phone, p.name as patient_name, pr.phone as pro_phone FROM appointments a JOIN patients p ON p.id = a.patient_id JOIN professionals pr ON pr.id = a.professional_id WHERE a.payment_ref = ?', [$refPayco])->fetch();
    }

    if (!$appointment) {
        http_response_code(404);
        echo 'Appointment not found';
        exit;
    }

    $isPaid = epayco_is_paid($payload);
    $status = $isPaid ? 'paid' : 'failed';

    db_exec('UPDATE payments SET status = ?, payload = ? WHERE appointment_id = ?', [$status, json_encode($payload), $appointment['id']]);

    if ($isPaid) {
        db_exec('UPDATE appointments SET status = ?, paid_at = NOW() WHERE id = ?', ['waiting', $appointment['id']]);
        $waitUrl = base_url('espera?id=' . $appointment['id'] . '&token=' . $appointment['access_token']);

        $proMessage = 'Pago confirmado. Paciente: ' . $appointment['patient_name'] . '. Panel: ' . base_url('profesional');
        $patientMessage = 'Pago confirmado. Espera la autorizacion del profesional. Sala de espera: ' . $waitUrl;

        twilio_send_whatsapp($appointment['pro_phone'], $proMessage);
        twilio_send_whatsapp($appointment['patient_phone'], $patientMessage);
    }

    echo 'OK';
    exit;
}

http_response_code(404);
echo 'Ruta no encontrada';
