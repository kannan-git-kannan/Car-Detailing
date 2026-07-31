<?php
/**
 * ShineX Car Care — appointment form handler
 * Validates the submitted booking, stores it in appointments.csv,
 * and (optionally) emails the shop. Swap the mail() block for a
 * real mailer (PHPMailer, SMTP, etc.) in production.
 */

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['ok' => false, 'error' => 'Method not allowed']);
    exit;
}

function clean(string $value): string {
    return htmlspecialchars(trim($value), ENT_QUOTES, 'UTF-8');
}

$name    = clean($_POST['name']    ?? '');
$phone   = clean($_POST['phone']   ?? '');
$email   = clean($_POST['email']   ?? '');
$car     = clean($_POST['car']     ?? '');
$service = clean($_POST['service'] ?? '');
$date    = clean($_POST['date']    ?? '');
$time    = clean($_POST['time']    ?? '');

$errors = [];

if ($name === '')                                        $errors[] = 'Name is required.';
if (!preg_match('/^[0-9]{10}$/', $phone))                 $errors[] = 'Enter a valid 10-digit phone number.';
if (!filter_var($email, FILTER_VALIDATE_EMAIL))           $errors[] = 'Enter a valid email address.';
if ($car === '')                                          $errors[] = 'Car model is required.';
if ($service === '')                                      $errors[] = 'Please choose a service.';
if ($date === '' || !strtotime($date))                    $errors[] = 'Enter a valid appointment date.';
if ($time === '')                                         $errors[] = 'Enter a valid appointment time.';

if (!empty($errors)) {
    http_response_code(422);
    echo json_encode(['ok' => false, 'errors' => $errors]);
    exit;
}

// Store the booking as a simple CSV row (swap for a database in production)
$row = [date('Y-m-d H:i:s'), $name, $phone, $email, $car, $service, $date, $time];
$file = __DIR__ . '/appointments.csv';

$isNewFile = !file_exists($file);
$fp = fopen($file, 'a');
if ($fp) {
    if ($isNewFile) {
        fputcsv($fp, ['submitted_at', 'name', 'phone', 'email', 'car', 'service', 'date', 'time']);
    }
    fputcsv($fp, $row);
    fclose($fp);
} else {
    http_response_code(500);
    echo json_encode(['ok' => false, 'error' => 'Could not save the booking. Please try again.']);
    exit;
}

// Optional: notify the shop by email (requires a configured mail server)
$to      = 'info@shinexcarcare.com';
$subject = 'New appointment request — ' . $name;
$body    = "New booking received:\n\n"
         . "Name: $name\nPhone: $phone\nEmail: $email\n"
         . "Car: $car\nService: $service\nDate: $date\nTime: $time\n";
$headers = "From: no-reply@shinexcarcare.com\r\nReply-To: $email\r\n";

@mail($to, $subject, $body, $headers); // suppressed: many local/dev servers have no MTA configured

echo json_encode(['ok' => true, 'message' => 'Appointment request received.']);
