<?php
ini_set('display_errors', '0');
date_default_timezone_set('Asia/Kolkata');

// Receives contact-form enquiries when META_WHATSAPP_FIXED_RECIPIENT and
// APPOINTMENT_FALLBACK_WHATSAPP are not set in .env.
const DEFAULT_WHATSAPP_RECIPIENT = '919843880757';

function wantsJson()
{
    $requestedWith = isset($_SERVER['HTTP_X_REQUESTED_WITH']) ? strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) : '';
    $accept = isset($_SERVER['HTTP_ACCEPT']) ? strtolower($_SERVER['HTTP_ACCEPT']) : '';

    return $requestedWith === 'xmlhttprequest' || strpos($accept, 'application/json') !== false;
}

function sendResponse($success, $message, $status = 200, $extra = [])
{
    if (wantsJson()) {
        if (!headers_sent()) {
            http_response_code($status);
            header('Content-Type: application/json; charset=utf-8');
        }

        echo json_encode(array_merge([
            'success' => $success,
            'message' => $message,
        ], $extra));

        return;
    }

    // Plain form post (JavaScript disabled): redirect on success, show a short page on failure.
    if ($success && !headers_sent()) {
        header('Location: ' . (isset($extra['whatsapp_url']) ? $extra['whatsapp_url'] : 'redirect.php'), true, 303);

        return;
    }

    if (!headers_sent()) {
        http_response_code($status);
        header('Content-Type: text/html; charset=utf-8');
    }

    echo '<!DOCTYPE html><html lang="en"><head><meta charset="utf-8"><title>Kishen Structural Consultants</title></head><body>'
        . '<p>' . htmlspecialchars($message, ENT_QUOTES, 'UTF-8') . '</p>'
        . '<p><a href="contact.php">Back to the contact form</a></p>'
        . '</body></html>';
}

function respond($success, $message, $status = 200, $extra = [])
{
    sendResponse($success, $message, $status, $extra);
    exit;
}

function logContactError($message)
{
    error_log('[contact-form] ' . $message);
}

register_shutdown_function(function () {
    $error = error_get_last();

    if (!$error || !in_array($error['type'], [E_ERROR, E_PARSE, E_CORE_ERROR, E_COMPILE_ERROR], true)) {
        return;
    }

    logContactError($error['message'] . ' in ' . $error['file'] . ':' . $error['line']);
    sendResponse(false, 'Server error while sending your message. Please check PHP error logs.', 500);
});

function loadEnvFile($path)
{
    if (!is_readable($path)) {
        return;
    }

    $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

    foreach ($lines as $line) {
        $line = trim($line);

        if ($line === '' || strpos($line, '#') === 0) {
            continue;
        }

        $separator = strpos($line, '=');

        if ($separator === false) {
            continue;
        }

        $key = trim(substr($line, 0, $separator));
        $value = trim(substr($line, $separator + 1));
        $first = substr($value, 0, 1);
        $last = substr($value, -1);

        if (strlen($value) > 1 && (($first === '"' && $last === '"') || ($first === "'" && $last === "'"))) {
            $value = substr($value, 1, -1);
        }

        if ($key !== '') {
            $_ENV[$key] = $value;

            if (function_exists('putenv')) {
                putenv($key . '=' . $value);
            }
        }
    }
}

function envValue($key, $default = '')
{
    $value = getenv($key);

    if ($value === false || $value === '') {
        $value = isset($_ENV[$key]) ? (string) $_ENV[$key] : '';
    }

    return $value === '' ? $default : $value;
}

function postValue($key)
{
    return trim(isset($_POST[$key]) ? (string) $_POST[$key] : '');
}

function onlyDigits($value)
{
    return preg_replace('/\D+/', '', $value);
}

function textLength($value)
{
    return function_exists('mb_strlen') ? mb_strlen($value, 'UTF-8') : strlen($value);
}

// Meta rejects template parameters that contain new lines, tabs or runs of spaces.
function oneLine($value)
{
    return trim(preg_replace('/[ \t\r\n\x0B\x0C]+/', ' ', $value));
}

function buildWhatsAppLink($recipient, $message)
{
    return 'https://wa.me/' . $recipient . '?text=' . rawurlencode($message);
}

function httpRequest($url, $options)
{
    if (!function_exists('curl_init')) {
        logContactError('PHP curl extension is not enabled.');
        respond(false, 'PHP curl extension is not enabled on this server.', 500);
    }

    $ch = curl_init($url);

    if ($ch === false) {
        logContactError('Unable to initialize curl.');
        respond(false, 'Unable to initialize WhatsApp request.', 500);
    }

    curl_setopt_array($ch, $options + [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_CONNECTTIMEOUT => 10,
        CURLOPT_TIMEOUT => 20,
    ]);

    $response = curl_exec($ch);
    $curlError = curl_error($ch);
    $statusCode = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);

    if (PHP_VERSION_ID < 80000) {
        curl_close($ch);
    }

    return [$response, $statusCode, $curlError];
}

function buildMetaPayload($recipient, $details, $message)
{
    $sendMode = strtolower(envValue('META_WHATSAPP_SEND_MODE', 'template'));

    if ($sendMode === 'text') {
        return [
            'messaging_product' => 'whatsapp',
            'recipient_type' => 'individual',
            'to' => $recipient,
            'type' => 'text',
            'text' => [
                'preview_url' => false,
                'body' => $message,
            ],
        ];
    }

    $templateName = envValue('META_WHATSAPP_TEMPLATE_NAME');
    $templateLanguage = envValue('META_WHATSAPP_TEMPLATE_LANGUAGE', 'en_US');

    if ($templateName === '') {
        respond(false, 'WhatsApp template name is missing in .env.', 500);
    }

    $summary = sprintf(
        'Name: %s, Email: %s, Mobile: %s, Message: %s',
        oneLine($details['name']),
        oneLine($details['email']),
        oneLine($details['mobile']),
        oneLine($details['message'])
    );

    return [
        'messaging_product' => 'whatsapp',
        'to' => $recipient,
        'type' => 'template',
        'template' => [
            'name' => $templateName,
            'language' => [
                'code' => $templateLanguage,
            ],
            'components' => [
                [
                    'type' => 'body',
                    'parameters' => [
                        ['type' => 'text', 'text' => $summary],
                    ],
                ],
            ],
        ],
    ];
}

function metaErrorMessage($response, $statusCode)
{
    $decoded = json_decode($response, true);
    $message = '';

    if (isset($decoded['error']['message'])) {
        $message = trim((string) $decoded['error']['message']);
    }

    if ($message === '') {
        $message = 'Meta returned HTTP ' . $statusCode . '.';
    }

    return 'WhatsApp API rejected the request: ' . $message;
}

// Meta WhatsApp Cloud API.
function sendViaMeta($accessToken, $phoneNumberId, $recipient, $details, $message)
{
    $apiBase = rtrim(envValue('META_WHATSAPP_API_URL', 'https://graph.facebook.com/v23.0'), '/');
    $requestBody = json_encode(buildMetaPayload($recipient, $details, $message));

    if ($requestBody === false) {
        respond(false, 'Unable to prepare WhatsApp message.', 500);
    }

    list($response, $statusCode, $curlError) = httpRequest($apiBase . '/' . rawurlencode($phoneNumberId) . '/messages', [
        CURLOPT_POST => true,
        CURLOPT_HTTPHEADER => [
            'Authorization: Bearer ' . $accessToken,
            'Content-Type: application/json',
        ],
        CURLOPT_POSTFIELDS => $requestBody,
    ]);

    if ($response === false) {
        logContactError('WhatsApp API curl error: ' . $curlError);
        respond(false, 'Server cannot reach WhatsApp API. Please check hosting internet/DNS access to ' . parse_url($apiBase, PHP_URL_HOST) . '.', 502);
    }

    if ($statusCode < 200 || $statusCode >= 300) {
        logContactError('WhatsApp API error ' . $statusCode . ': ' . $response);
        respond(false, metaErrorMessage($response, $statusCode), 502);
    }
}

// Returns an error message when the wapionline gateway did not accept the message, or '' when it did.
function wapiErrorMessage($response, $statusCode)
{
    $decoded = json_decode($response, true);
    $failed = $statusCode < 200 || $statusCode >= 300 || trim($response) === '';
    $reason = '';

    if (is_array($decoded)) {
        $status = isset($decoded['status']) ? $decoded['status'] : null;

        if ($status === false || (is_string($status) && in_array(strtolower($status), ['error', 'failed', 'fail', 'false'], true))) {
            $failed = true;
        }

        if (isset($decoded['success']) && $decoded['success'] === false) {
            $failed = true;
        }

        if (isset($decoded['message']) && is_string($decoded['message'])) {
            $reason = trim($decoded['message']);
        }
    }

    if (!$failed) {
        return '';
    }

    if ($reason === '') {
        $reason = 'Gateway returned HTTP ' . $statusCode . '.';
    }

    return 'WhatsApp gateway rejected the request: ' . $reason;
}

// wapionline.com gateway (the provider this form used before).
function sendViaWapi($instanceId, $accessToken, $recipient, $message)
{
    $apiUrl = envValue('WAPI_API_URL', 'https://uae.wapionline.com/api/send');
    $query = http_build_query([
        'number' => $recipient,
        'type' => 'text',
        'message' => $message,
        'instance_id' => $instanceId,
        'access_token' => $accessToken,
    ]);

    list($response, $statusCode, $curlError) = httpRequest($apiUrl . '?' . $query, [
        CURLOPT_HTTPGET => true,
    ]);

    if ($response === false) {
        logContactError('WhatsApp gateway curl error: ' . $curlError);
        respond(false, 'Server cannot reach WhatsApp gateway. Please check hosting internet/DNS access to ' . parse_url($apiUrl, PHP_URL_HOST) . '.', 502);
    }

    $error = wapiErrorMessage($response, $statusCode);

    if ($error !== '') {
        logContactError('WhatsApp gateway error ' . $statusCode . ': ' . $response);
        respond(false, $error, 502);
    }
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    respond(false, 'Invalid request method.', 405);
}

loadEnvFile(__DIR__ . '/.env');

$name = postValue('name');
$email = postValue('email');
$mobile = postValue('mobile');
$enquiry = postValue('message');

$requiredFields = [
    'Name' => $name,
    'Email' => $email,
    'Mobile number' => $mobile,
    'Message' => $enquiry,
];

foreach ($requiredFields as $label => $value) {
    if ($value === '') {
        respond(false, $label . ' is required.', 400);
    }
}

if (textLength($name) > 100) {
    respond(false, 'Name must be 100 characters or fewer.', 400);
}

if (filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
    respond(false, 'Please enter a valid email address.', 400);
}

$cleanMobile = onlyDigits($mobile);

if (strlen($cleanMobile) < 10 || strlen($cleanMobile) > 15) {
    respond(false, 'Please enter a valid mobile number.', 400);
}

if (textLength($enquiry) > 1000) {
    respond(false, 'Message must be 1000 characters or fewer.', 400);
}

$recipient = onlyDigits(envValue('META_WHATSAPP_FIXED_RECIPIENT', envValue('APPOINTMENT_FALLBACK_WHATSAPP', DEFAULT_WHATSAPP_RECIPIENT)));

if ($recipient === '') {
    respond(false, 'WhatsApp recipient number is missing in .env.', 500);
}

$details = [
    'name' => $name,
    'email' => $email,
    'mobile' => $mobile,
    'message' => $enquiry,
];

$message = implode("\n", [
    'Hi M/s Kishen Structural Consultants - Admin',
    '',
    'New contact has submitted with the following information:',
    '',
    'Name: ' . $details['name'],
    'Email: ' . $details['email'],
    'Mobile: ' . $details['mobile'],
    'Message: ' . $details['message'],
    'Submitted: ' . date('d M Y h:i A'),
]);

$metaAccessToken = envValue('META_WHATSAPP_ACCESS_TOKEN');
$metaPhoneNumberId = envValue('META_WHATSAPP_PHONE_NUMBER_ID');
$wapiInstanceId = envValue('WAPI_INSTANCE_ID');
$wapiAccessToken = envValue('WAPI_ACCESS_TOKEN');

if ($metaAccessToken !== '' && $metaPhoneNumberId !== '') {
    sendViaMeta($metaAccessToken, $metaPhoneNumberId, $recipient, $details, $message);
} elseif ($wapiInstanceId !== '' && $wapiAccessToken !== '') {
    sendViaWapi($wapiInstanceId, $wapiAccessToken, $recipient, $message);
} else {
    // No API configured: hand the visitor a pre-filled WhatsApp chat instead.
    respond(true, 'Your message is ready. WhatsApp will open — please tap Send to complete your enquiry.', 200, [
        'whatsapp_url' => buildWhatsAppLink($recipient, $message),
        'delivery' => 'whatsapp_link',
    ]);
}

respond(true, 'Thank you! Your message has been sent. We will contact you soon.', 200, [
    'delivery' => 'whatsapp_api',
    'redirect' => 'redirect.php',
]);
