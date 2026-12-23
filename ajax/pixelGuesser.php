<?php
if (session_status() === PHP_SESSION_NONE) session_start();
require_once '/hdd1/clashapp/db/clash-db.php';

// Points always go to the logged-in account, never to a name sent by the client
$username = $_SESSION['user']['username'] ?? null;
$points = filter_input(INPUT_POST, 'points', FILTER_VALIDATE_INT, ['options' => ['min_range' => 100, 'max_range' => 200]]);
// Custom header = CSRF protection (cross-site requests cannot set it). The session token is no option here: it expires after 1h of play
$sameSite = ($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '') === 'XMLHttpRequest';
// The websocket servers start a new round every 4s at most
$tooFast = time() - ($_SESSION['lastScore'] ?? 0) < 3;

// ponytail: the client still reports its own bonus, let the websocket server sign results if cheating becomes a problem
if (!$username || !$points || !$sameSite || $tooFast) {
    die('error');
}
$_SESSION['lastScore'] = time();
echo (new DB())->addPoints($username, $points) ? 'success' : 'error';
