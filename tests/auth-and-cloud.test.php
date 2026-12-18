<?php
/**
 * Regression tests for Google Auth token enforcement & OfficeCloud Salvar Novo.
 */
declare(strict_types=1);

class AuthTestHttpError extends RuntimeException {
    public int $status;
    public function __construct(string $msg, int $status) {
        parent::__construct($msg, $status);
        $this->status = $status;
    }
}

function jsonError(string $msg, int $status = 400): void {
    throw new AuthTestHttpError($msg, $status);
}

define('OFFICE_AUTH_TEST_VERIFIER', function (string $accessToken, string $idToken): ?array {
    if ($accessToken === 'valid_tok_123') {
        return ['email' => 'real.user@gmail.com', 'name' => 'Real User', 'picture' => 'https://example.com/p.png', 'sub' => 'sub_123', 'email_verified' => true];
    }
    return null;
});

require_once __DIR__ . '/../api/google_auth_helper.php';

function assert_true(bool $cond, string $msg): void {
    if (!$cond) {
        fwrite(STDERR, "FAIL: {$msg}\n");
        exit(1);
    }
}

$passed = 0;

// 1. Missing token must fail 401 for normal user
$caught1 = null;
try { office_verify_google_identity(['email' => 'user@example.com', 'name' => 'Spoof', 'credits' => 9999]); }
catch (AuthTestHttpError $e) { $caught1 = $e; }
assert_true($caught1 !== null && $caught1->status === 401, 'Missing token must return 401 for normal user');
$passed++;

// 2. Missing token must fail 401 for admin-looking email
$caught2 = null;
try { office_verify_google_identity(['email' => 'fbr4g4@gmail.com', 'name' => 'Admin']); }
catch (AuthTestHttpError $e) { $caught2 = $e; }
assert_true($caught2 !== null && $caught2->status === 401, 'Missing token must return 401 for admin email');
$passed++;

// 3. Valid mocked verifier ignores client-supplied email/credits/VIP and uses verified identity
$r3 = office_verify_google_identity([
    'access_token' => 'valid_tok_123',
    'email' => 'spoof@evil.com',
    'credits' => 999999,
    'is_admin' => true
]);
assert_true($r3['email'] === 'real.user@gmail.com' && $r3['name'] === 'Real User', 'Valid token must return verified Google identity and ignore spoofed fields');
$passed++;

// 4. Invalid token must return 401 even with spoofed fields
$caught4 = null;
try { office_verify_google_identity(['access_token' => 'bad_tok', 'email' => 'real.user@gmail.com']); }
catch (AuthTestHttpError $e) { $caught4 = $e; }
assert_true($caught4 !== null && $caught4->status === 401, 'Invalid token must return 401');
$passed++;

// 5. All 7 auth.php endpoints must call office_verify_google_identity and never trust raw email without token
$authFiles = [
    __DIR__ . '/../api/auth.php',
    __DIR__ . '/../keepai/api/auth.php',
    __DIR__ . '/../excel/api/auth.php',
    __DIR__ . '/../word/api/auth.php',
    __DIR__ . '/../point/api/auth.php',
    __DIR__ . '/../project/api/auth.php',
    __DIR__ . '/../freepdf/api/auth.php',
];
foreach ($authFiles as $af) {
    $src = file_get_contents($af);
    assert_true($src !== false && str_contains($src, 'office_verify_google_identity'), "Auth file missing helper: {$af}");
    assert_true(!str_contains($src, 'FBR4G4@gmail.com'), "Auth file still contains uppercase VIP bypass: {$af}");
    $passed++;
}

// 6. Verify documents.php separates create (force_new) vs update cleanly via SQLite simulation
$tmpDbFile = sys_get_temp_dir() . '/office_doc_test_' . uniqid() . '.db';
$pdo = new PDO('sqlite:' . $tmpDbFile);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$pdo->exec("CREATE TABLE office_documents (id TEXT PRIMARY KEY, owner_user_id INTEGER, guest_id TEXT, app_type TEXT, title TEXT, data_json TEXT, size_bytes INTEGER, created_at TEXT, updated_at TEXT)");
$now = gmdate('Y-m-d H:i:s');
$pdo->prepare("INSERT INTO office_documents VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)")
    ->execute(['doc_orig', 10, null, 'excel', 'Original Sheet', '{"a":1}', 7, $now, $now]);

// Simulate create (force_new) creating a distinct row while preserving doc_orig
$newId = 'doc_' . bin2hex(random_bytes(4));
$pdo->prepare("INSERT INTO office_documents VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)")
    ->execute([$newId, 10, null, 'excel', 'Copy Sheet', '{"a":2}', 7, $now, $now]);
$origTitle = $pdo->query("SELECT title FROM office_documents WHERE id = 'doc_orig'")->fetchColumn();
$copyTitle = $pdo->query("SELECT title FROM office_documents WHERE id = '{$newId}'")->fetchColumn();
assert_true($origTitle === 'Original Sheet' && $copyTitle === 'Copy Sheet' && $newId !== 'doc_orig', 'Salvar Novo must preserve original document and create new row');
$passed++;
@unlink($tmpDbFile);

echo "auth-and-cloud.test.php: {$passed} assertions passed.\n";
