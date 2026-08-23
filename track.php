<?php
error_reporting(0);
require 'config.php';

$email_id = isset($_GET['id']) ? $_GET['id'] : 'unknown_target';
$ip_address = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
$user_agent = $_SERVER['HTTP_USER_AGENT'] ?? 'unknown';

if (isset($pdo)) {
    $stmt = $pdo->prepare("INSERT INTO email_tracking (email_id, ip_address, user_agent) VALUES (?, ?, ?)");
    $stmt->execute([$email_id, $ip_address, $user_agent]);
}

header('Content-Type: image/gif');
echo base64_decode('R0lGODlhAQABAJAAAP///wAAACH5BAEAAAAALAAAAAABAAEAAAICRAEAOw==');
exit;
?>