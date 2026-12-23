<?php
// Receives the browser beacon sent by js/home.js.
http_response_code(204);
header('Cache-Control: no-store');
$type = $_POST['type'] ?? '';
$page = $_POST['page'] ?? '';
$host = strtok($_SERVER['HTTP_HOST'] ?? '', ':');
$origin = parse_url($_SERVER['HTTP_ORIGIN'] ?? '', PHP_URL_HOST);
// Contact messages are counted on the server after a successful send, not here.
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !$origin || $origin !== $host || !is_string($page)
    || !preg_match('/\A[a-z_]{1,30}\z/', $page) || !in_array($type, ['view', 'download', 'phone', 'mail'], true)) exit;
require_once __DIR__ . '/admin/includes/db.php';
require_once __DIR__ . '/inc/visitor-stats.php';
stats_record($pdo, $type, $page);
