<?php
// Shared page setup: connect to MariaDB, start the optional reader session, and define simple helpers.
declare(strict_types=1);
require_once __DIR__ . '/../server/database.php';
$configFile = __DIR__ . '/../server/config.local.php';
if (!is_file($configFile)) {
    http_response_code(503);
    exit('Database is not configured. Run make setup, then make install.');
}
$databaseConfig = require $configFile;
$db = database($databaseConfig);
if (session_status() !== PHP_SESSION_ACTIVE) session_start();
if (empty($_SESSION['csrf_token'])) $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
// Keep the starter choices and include any category already saved in MariaDB.
$savedCategories = $db->query("SELECT DISTINCT category FROM articles WHERE category <> '' ORDER BY category")->fetchAll(PDO::FETCH_COLUMN);
$categories = array_values(array_unique(array_merge(['AI', 'Space', 'Cybersecurity', 'Gadgets'], $savedCategories)));

// Escape database and form text before showing it in HTML.
function e(?string $value): string
{
    return htmlspecialchars($value ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

// Add a token to forms and check it before changing database records.
function csrf_field(): string
{
    return '<input type="hidden" name="csrf_token" value="' . e($_SESSION['csrf_token']) . '">';
}
function check_csrf(): void
{
    if (!hash_equals($_SESSION['csrf_token'] ?? '', $_POST['csrf_token'] ?? '')) {
        http_response_code(403);
        exit('This form expired. Go back, refresh the page, and try again.');
    }
}
