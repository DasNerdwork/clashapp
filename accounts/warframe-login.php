<?php
// Hands the ClashScout login over to warframe.dasnerdwork.net (counterpart: /hdd1/warframe/login.php)
if (session_status() === PHP_SESSION_NONE) session_start();

$state = $_GET['state'] ?? '';
$key = getenv('WARFRAME_SSO_KEY');
if (!$key || !is_string($state) || !preg_match('/^[a-f0-9]{32}$/', $state)) {
    http_response_code(400);
    die('Invalid login request.');
}
if (!isset($_SESSION['user']['id'], $_SESSION['user']['username'])) {
    header('Location: /login?location=' . urlencode('/warframe-login?state=' . $state));
    exit;
}
$payload = bin2hex(json_encode([
    'id' => $_SESSION['user']['id'],
    'username' => $_SESSION['user']['username'],
    'state' => $state,
    'exp' => time() + 60
]));
header('Location: https://warframe.dasnerdwork.net/login?token=' . $payload . '.' . hash_hmac('sha256', $payload, $key));
