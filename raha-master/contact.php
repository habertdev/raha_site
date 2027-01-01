?php
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.html');
    exit;
}

function field($key) {
    $value = $_POST[$key] ?? '';
    return is_string($value) ? trim($value) : '';
}

$name = field('name');
$phone = field('phone');
$email = field('email');
$company = field('company');
$service = field('service');
$date = field('appointment_date');
$message = field('message');

if ($name === '' || $phone === '' || $message === '' ||
    !filter_var($email, FILTER_VALIDATE_EMAIL) ||
    preg_match('/[\\r\\n]/', $email)) {
    http_response_code(400);
    exit('Please return to the website and complete all required fields.');
}

$to = 'siiraplan@gmail.com';
$subject = 'Raha HotelConsult - Website enquiry';
$body = "Name: $name\\nPhone: $phone\\nEmail: $email\\nCompany: $company\\nService: $service\\nAppointment date: $date\\n\\nMessage:\\n$message\\n";
$headers = [
    'MIME-Version: 1.0',
    'Content-Type: text/plain; charset=UTF-8',
    'Reply-To: ' . $email
];
$sent = mail($to, $subject, $body, implode("\\r\\n", $headers));
if (!$sent) {
    http_response_code(500);
    exit('Message could not be sent. Please go back and try again or call +256 772 642101.');
}
header('Location: success.html');
exit;
