<?php
declare(strict_types=1);

/**
 * OfficeClone Suite — Unified Cloud Storage API ("OfficeCloud" / OneDrive)
 * Stores & synchronizes documents across Word, Excel, Point, Project, FreePDF, KeepAI, Visio, Forms, Access.
 */

require_once __DIR__ . '/database.php';

$_fouruOrigin = $_SERVER['HTTP_ORIGIN'] ?? '';
if ($_fouruOrigin !== '' && (in_array($_fouruOrigin, ['https://4u.ia.br', 'https://www.4u.ia.br'], true) || str_starts_with($_fouruOrigin, 'chrome-extension://') || str_starts_with($_fouruOrigin, 'http://localhost') || str_starts_with($_fouruOrigin, 'http://127.0.0.1'))) {
    header('Access-Control-Allow-Origin: ' . $_fouruOrigin);
    header('Vary: Origin');
}
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization, X-Office-Guest');

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'OPTIONS') {
    http_response_code(200);
    exit;
}

const MAX_CLOUD_PAYLOAD_BYTES = 8 * 1024 * 1024; // 8 MB
const ALLOWED_OFFICE_APPS = ['word', 'excel', 'point', 'project', 'freepdf', 'keepai', 'visio', 'forms', 'access'];

function ensureCloudSchema(PDO $pdo): void
{
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS office_documents (
            id          TEXT PRIMARY KEY,
            owner_key   TEXT NOT NULL,
            app_type    TEXT NOT NULL,
            title       TEXT NOT NULL,
            payload     TEXT NOT NULL,
            meta_json   TEXT,
            size_bytes  INTEGER NOT NULL DEFAULT 0,
            created_at  TEXT NOT NULL DEFAULT (datetime('now')),
            updated_at  TEXT NOT NULL DEFAULT (datetime('now'))
        )
    ");
    $pdo->exec("CREATE INDEX IF NOT EXISTS idx_office_docs_owner_app ON office_documents(owner_key, app_type, updated_at)");
}

function getHeaderValue(string $name): string
{
    $headers = function_exists('getallheaders') ? getallheaders() : [];
    foreach ($headers as $k => $v) {
        if (strcasecmp((string)$k, $name) === 0) {
            return trim((string)$v);
        }
    }
    $serverKey = 'HTTP_' . strtoupper(str_replace('-', '_', $name));
    return trim((string)($_SERVER[$serverKey] ?? ''));
}

function sanitizeGuestId(string $raw): string
{
    $clean = preg_replace('/[^a-zA-Z0-9_-]/', '', $raw);
    return substr((string)$clean, 0, 64);
}

function resolveOwnerKey(PDO $pdo): array
{
    $auth  = getHeaderValue('Authorization');
    $token = trim(str_ireplace('Bearer ', '', $auth));

    if ($token !== '') {
        $stmt = $pdo->prepare('SELECT id, email, display_name FROM users WHERE token = ?');
        $stmt->execute([$token]);
        $user = $stmt->fetch();
        if ($user) {
            return [
                'owner_key' => 'user:' . (int)$user['id'],
                'is_user'   => true,
                'user_id'   => (int)$user['id'],
                'guest_id'  => sanitizeGuestId(getHeaderValue('X-Office-Guest')),
            ];
        }
    }

    $guestId = sanitizeGuestId(getHeaderValue('X-Office-Guest'));
    if ($guestId !== '') {
        return [
            'owner_key' => 'guest:' . $guestId,
            'is_user'   => false,
            'user_id'   => null,
            'guest_id'  => $guestId,
        ];
    }

    jsonError('Identificação ausente (token de login ou X-Office-Guest).', 401);
}

function sanitizeDocId(string $raw): string
{
    $clean = preg_replace('/[^a-zA-Z0-9_-]/', '', $raw);
    return substr((string)$clean, 0, 80);
}

function readJsonInput(): array
{
    $raw = file_get_contents('php://input');
    if ($raw === false || trim($raw) === '') {
        return [];
    }
    $decoded = json_decode($raw, true);
    return is_array($decoded) ? $decoded : [];
}

$pdo = Database::get();
ensureCloudSchema($pdo);

$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
$action = strtolower(trim((string)($_GET['action'] ?? ($method === 'GET' ? 'list' : 'save'))));

if ($method === 'GET') {
    $ctx = resolveOwnerKey($pdo);

    if ($action === 'list') {
        $app = strtolower(trim((string)($_GET['app'] ?? '')));
        $q   = trim((string)($_GET['q'] ?? ''));

        $sql    = 'SELECT id, app_type, title, meta_json, size_bytes, created_at, updated_at FROM office_documents WHERE owner_key = ?';
        $params = [$ctx['owner_key']];

        if ($app !== '' && in_array($app, ALLOWED_OFFICE_APPS, true)) {
            $sql .= ' AND app_type = ?';
            $params[] = $app;
        }
        if ($q !== '') {
            $sql .= ' AND title LIKE ?';
            $params[] = '%' . $q . '%';
        }
        $sql .= ' ORDER BY updated_at DESC LIMIT 200';

        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        $docs = $stmt->fetchAll();

        foreach ($docs as &$doc) {
            $doc['size_bytes'] = (int)$doc['size_bytes'];
            $doc['meta']       = $doc['meta_json'] ? (json_decode((string)$doc['meta_json'], true) ?: []) : [];
            unset($doc['meta_json']);
        }
        unset($doc);

        jsonResponse([
            'success'   => true,
            'owner_key' => $ctx['owner_key'],
            'is_user'   => $ctx['is_user'],
            'documents' => $docs,
        ]);
    } elseif ($action === 'get') {
        $id = sanitizeDocId((string)($_GET['id'] ?? ''));
        if ($id === '') {
            jsonError('ID do documento é obrigatório.');
        }
        $stmt = $pdo->prepare('SELECT id, app_type, title, payload, meta_json, size_bytes, created_at, updated_at FROM office_documents WHERE id = ? AND owner_key = ?');
        $stmt->execute([$id, $ctx['owner_key']]);
        $doc = $stmt->fetch();
        if (!$doc) {
            jsonError('Documento não encontrado.', 404);
        }
        $doc['size_bytes'] = (int)$doc['size_bytes'];
        $doc['meta']       = $doc['meta_json'] ? (json_decode((string)$doc['meta_json'], true) ?: []) : [];
        unset($doc['meta_json']);

        jsonResponse(['success' => true, 'document' => $doc]);
    } else {
        jsonError('Ação GET inválida.', 400);
    }
} elseif ($method === 'POST') {
    $ctx  = resolveOwnerKey($pdo);
    $body = readJsonInput();

    if ($action === 'save' || $action === 'create' || $action === 'update') {
        $app   = strtolower(trim((string)($body['app_type'] ?? $body['app'] ?? '')));
        $title = trim((string)($body['title'] ?? ''));
        $rawPayload = $body['payload'] ?? '';
        $payload = is_string($rawPayload) ? $rawPayload : json_encode($rawPayload, JSON_UNESCAPED_UNICODE);
        $forceNew = ($action === 'create') || !empty($body['force_new']);

        if (!in_array($app, ALLOWED_OFFICE_APPS, true)) {
            jsonError('Aplicativo inválido para OfficeCloud.');
        }
        if ($title === '') {
            $title = 'Documento sem título';
        }
        $title = mb_substr($title, 0, 160, 'UTF-8');

        $sizeBytes = strlen((string)$payload);
        if ($sizeBytes > MAX_CLOUD_PAYLOAD_BYTES) {
            jsonError('Documento excede o limite de 8 MB.', 413);
        }

        $meta = isset($body['meta']) && is_array($body['meta']) ? $body['meta'] : [];
        $metaJson = json_encode($meta, JSON_UNESCAPED_UNICODE) ?: '{}';

        $id = $forceNew ? '' : sanitizeDocId((string)($body['id'] ?? ''));

        if ($action === 'update') {
            if ($id === '') {
                jsonError('ID do documento é obrigatório para atualização.', 400);
            }
            $existsStmt = $pdo->prepare('SELECT id FROM office_documents WHERE id = ? AND owner_key = ?');
            $existsStmt->execute([$id, $ctx['owner_key']]);
            if (!$existsStmt->fetch()) {
                jsonError('Documento não encontrado para atualização.', 404);
            }
            $upd = $pdo->prepare('UPDATE office_documents SET title = ?, payload = ?, meta_json = ?, size_bytes = ?, updated_at = datetime("now") WHERE id = ? AND owner_key = ?');
            $upd->execute([$title, $payload, $metaJson, $sizeBytes, $id, $ctx['owner_key']]);
        } else {
            if ($id === '') {
                $id = 'doc_' . bin2hex(random_bytes(10));
            }

            $existsStmt = $pdo->prepare('SELECT id FROM office_documents WHERE id = ? AND owner_key = ?');
            $existsStmt->execute([$id, $ctx['owner_key']]);
            $exists = !$forceNew && (bool)$existsStmt->fetch();

            if ($exists) {
                $upd = $pdo->prepare('UPDATE office_documents SET title = ?, payload = ?, meta_json = ?, size_bytes = ?, updated_at = datetime("now") WHERE id = ? AND owner_key = ?');
                $upd->execute([$title, $payload, $metaJson, $sizeBytes, $id, $ctx['owner_key']]);
            } else {
                // Avoid overwriting another user's ID collision
                $collision = $pdo->prepare('SELECT id FROM office_documents WHERE id = ?');
                $collision->execute([$id]);
                if ($collision->fetch()) {
                    $id = 'doc_' . bin2hex(random_bytes(10));
                }
                $ins = $pdo->prepare('INSERT INTO office_documents (id, owner_key, app_type, title, payload, meta_json, size_bytes) VALUES (?, ?, ?, ?, ?, ?, ?)');
                $ins->execute([$id, $ctx['owner_key'], $app, $title, $payload, $metaJson, $sizeBytes]);
            }
        }

        $fetch = $pdo->prepare('SELECT id, app_type, title, size_bytes, created_at, updated_at FROM office_documents WHERE id = ? AND owner_key = ?');
        $fetch->execute([$id, $ctx['owner_key']]);
        $saved = $fetch->fetch();
        if ($saved) {
            $saved['size_bytes'] = (int)$saved['size_bytes'];
        }

        jsonResponse(['success' => true, 'doc' => $saved]);
    } elseif ($action === 'rename') {
        $id    = sanitizeDocId((string)($body['id'] ?? ''));
        $title = trim((string)($body['title'] ?? ''));
        if ($id === '' || $title === '') {
            jsonError('ID e novo título são obrigatórios.');
        }
        $title = mb_substr($title, 0, 160, 'UTF-8');
        $stmt = $pdo->prepare('UPDATE office_documents SET title = ?, updated_at = datetime("now") WHERE id = ? AND owner_key = ?');
        $stmt->execute([$title, $id, $ctx['owner_key']]);
        if ($stmt->rowCount() === 0) {
            jsonError('Documento não encontrado.', 404);
        }
        jsonResponse(['success' => true, 'id' => $id, 'title' => $title]);
    } elseif ($action === 'duplicate') {
        $id = sanitizeDocId((string)($body['id'] ?? ''));
        if ($id === '') {
            jsonError('ID do documento é obrigatório.');
        }
        $stmt = $pdo->prepare('SELECT * FROM office_documents WHERE id = ? AND owner_key = ?');
        $stmt->execute([$id, $ctx['owner_key']]);
        $orig = $stmt->fetch();
        if (!$orig) {
            jsonError('Documento não encontrado.', 404);
        }
        $newId    = 'doc_' . bin2hex(random_bytes(10));
        $newTitle = mb_substr($orig['title'] . ' (Cópia)', 0, 160, 'UTF-8');
        $ins = $pdo->prepare('INSERT INTO office_documents (id, owner_key, app_type, title, payload, meta_json, size_bytes) VALUES (?, ?, ?, ?, ?, ?, ?)');
        $ins->execute([$newId, $ctx['owner_key'], $orig['app_type'], $newTitle, $orig['payload'], $orig['meta_json'], (int)$orig['size_bytes']]);

        jsonResponse([
            'success' => true,
            'doc'     => ['id' => $newId, 'app_type' => $orig['app_type'], 'title' => $newTitle, 'size_bytes' => (int)$orig['size_bytes']],
        ]);
    } elseif ($action === 'delete') {
        $id = sanitizeDocId((string)($body['id'] ?? ''));
        if ($id === '') {
            jsonError('ID do documento é obrigatório.');
        }
        $stmt = $pdo->prepare('DELETE FROM office_documents WHERE id = ? AND owner_key = ?');
        $stmt->execute([$id, $ctx['owner_key']]);
        jsonResponse(['success' => true, 'deleted' => $stmt->rowCount() > 0]);
    } elseif ($action === 'claim_guest') {
        if (!$ctx['is_user']) {
            jsonError('Autenticação necessária para migrar documentos locais.', 401);
        }
        $guestId = sanitizeGuestId((string)($body['guest_id'] ?? $ctx['guest_id']));
        if ($guestId === '') {
            jsonResponse(['success' => true, 'migrated' => 0]);
        }
        $stmt = $pdo->prepare('UPDATE office_documents SET owner_key = ?, updated_at = datetime("now") WHERE owner_key = ?');
        $stmt->execute([$ctx['owner_key'], 'guest:' . $guestId]);
        jsonResponse(['success' => true, 'migrated' => $stmt->rowCount()]);
    } else {
        jsonError('Ação POST inválida.', 400);
    }
} else {
    jsonError('Método não permitido.', 405);
}
