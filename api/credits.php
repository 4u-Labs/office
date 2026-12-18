<?php
declare(strict_types=1);

/**
 * OfficeClone Suite Hub — Consulta de Créditos
 */

require_once __DIR__ . '/database.php';

$_fouruOrigin = $_SERVER['HTTP_ORIGIN'] ?? ''; if ($_fouruOrigin !== '' && (in_array($_fouruOrigin, ['https://4u.ia.br','https://www.4u.ia.br'], true) || str_starts_with($_fouruOrigin, 'chrome-extension://') || str_starts_with($_fouruOrigin, 'http://localhost') || str_starts_with($_fouruOrigin, 'http://127.0.0.1'))) { header('Access-Control-Allow-Origin: ' . $_fouruOrigin); header('Vary: Origin'); }
header("Access-Control-Allow-Methods: GET, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

$user = verifyAuthToken();
$userId = (int)$user['id'];
$pdo = Database::get();

$stmt = $pdo->prepare('SELECT credits, email FROM users WHERE id = ?');
$stmt->execute([$userId]);
$u = $stmt->fetch();

$email = strtolower($u['email'] ?? '');
$isVip = in_array($email, ADMIN_EMAILS);

jsonResponse([
    'success' => true,
    'credits' => $isVip ? ADMIN_CREDITS : (int)($u['credits'] ?? 0),
    'is_vip'  => $isVip
]);
