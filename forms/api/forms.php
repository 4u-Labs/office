<?php
declare(strict_types=1);

require_once __DIR__ . '/../../api/database.php';

$_fouruOrigin = $_SERVER['HTTP_ORIGIN'] ?? '';
if ($_fouruOrigin !== '' && (
    in_array($_fouruOrigin, ['https://4u.ia.br', 'https://www.4u.ia.br'], true) ||
    str_starts_with($_fouruOrigin, 'chrome-extension://') ||
    str_starts_with($_fouruOrigin, 'http://localhost') ||
    str_starts_with($_fouruOrigin, 'http://127.0.0.1')
)) {
    header('Access-Control-Allow-Origin: ' . $_fouruOrigin);
    header('Vary: Origin');
}
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization, X-Office-Guest');

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'OPTIONS') {
    http_response_code(200);
    exit;
}

function formsBootstrap(PDO $db): void {
    $db->exec("CREATE TABLE IF NOT EXISTS office_forms (
        id TEXT PRIMARY KEY,
        owner_user_id INTEGER NULL,
        guest_id TEXT NULL,
        title TEXT NOT NULL,
        description TEXT DEFAULT '',
        theme_color TEXT DEFAULT '#6d28d9',
        is_quiz INTEGER DEFAULT 0,
        schema_json TEXT NOT NULL,
        is_published INTEGER DEFAULT 1,
        created_at TEXT NOT NULL,
        updated_at TEXT NOT NULL
    )");
    $db->exec("CREATE TABLE IF NOT EXISTS office_form_responses (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        form_id TEXT NOT NULL,
        respondent_name TEXT DEFAULT '',
        respondent_email TEXT DEFAULT '',
        answers_json TEXT NOT NULL,
        score REAL DEFAULT 0,
        max_score REAL DEFAULT 0,
        created_at TEXT NOT NULL
    )");
    $db->exec("CREATE INDEX IF NOT EXISTS idx_office_forms_owner ON office_forms(owner_user_id, guest_id, updated_at DESC)");
    $db->exec("CREATE INDEX IF NOT EXISTS idx_office_form_resp_fid ON office_form_responses(form_id, id DESC)");
}

function getBearerUserId(PDO $db): ?int {
    $hdr = $_SERVER['HTTP_AUTHORIZATION'] ?? $_SERVER['REDIRECT_HTTP_AUTHORIZATION'] ?? '';
    if (preg_match('/Bearer\s+(\S+)/i', $hdr, $m)) {
        $st = $db->prepare("SELECT id FROM users WHERE token = ? LIMIT 1");
        $st->execute([trim($m[1])]);
        $u = $st->fetch(PDO::FETCH_ASSOC);
        if ($u && isset($u['id'])) return (int)$u['id'];
    }
    return null;
}

function getGuestId(): string {
    $g = trim($_SERVER['HTTP_X_OFFICE_GUEST'] ?? ($_GET['guest'] ?? ''));
    return preg_replace('/[^a-zA-Z0-9_\-]/', '', substr($g, 0, 64));
}

function readJsonBody(): array {
    $raw = file_get_contents('php://input');
    if (!$raw) return $_POST ?: [];
    $dec = json_decode($raw, true);
    return is_array($dec) ? $dec : [];
}

function formsOwnerCheck(array $row, ?int $uid, string $guest): bool {
    if ($uid !== null && (int)$row['owner_user_id'] === $uid) return true;
    if ($guest !== '' && $row['guest_id'] === $guest) return true;
    return false;
}

try {
    $db = Database::get();
    formsBootstrap($db);

    $action = $_GET['action'] ?? ($_POST['action'] ?? 'list');
    $uid = getBearerUserId($db);
    $guest = getGuestId();

    if ($action === 'list') {
        if ($uid === null && $guest === '') {
            echo json_encode(['ok' => true, 'forms' => []]);
            exit;
        }
        $sql = "SELECT f.id, f.title, f.description, f.theme_color, f.is_quiz, f.is_published, f.created_at, f.updated_at,
                (SELECT COUNT(*) FROM office_form_responses r WHERE r.form_id = f.id) AS response_count
                FROM office_forms f WHERE ";
        $params = [];
        if ($uid !== null && $guest !== '') {
            $sql .= "(f.owner_user_id = ? OR f.guest_id = ?)";
            $params = [$uid, $guest];
        } elseif ($uid !== null) {
            $sql .= "f.owner_user_id = ?";
            $params = [$uid];
        } else {
            $sql .= "f.guest_id = ?";
            $params = [$guest];
        }
        $sql .= " ORDER BY f.updated_at DESC LIMIT 100";
        $st = $db->prepare($sql);
        $st->execute($params);
        echo json_encode(['ok' => true, 'forms' => $st->fetchAll(PDO::FETCH_ASSOC)]);
        exit;
    }

    if ($action === 'get') {
        $id = trim($_GET['id'] ?? '');
        $st = $db->prepare("SELECT * FROM office_forms WHERE id = ? LIMIT 1");
        $st->execute([$id]);
        $row = $st->fetch(PDO::FETCH_ASSOC);
        if (!$row || !formsOwnerCheck($row, $uid, $guest)) {
            http_response_code(404);
            echo json_encode(['ok' => false, 'error' => 'Form not found or unauthorized']);
            exit;
        }
        $row['schema'] = json_decode($row['schema_json'], true) ?: [];
        unset($row['schema_json']);
        echo json_encode(['ok' => true, 'form' => $row]);
        exit;
    }

    if ($action === 'public_get') {
        $id = trim($_GET['id'] ?? '');
        $st = $db->prepare("SELECT id, title, description, theme_color, is_quiz, schema_json, is_published FROM office_forms WHERE id = ? LIMIT 1");
        $st->execute([$id]);
        $row = $st->fetch(PDO::FETCH_ASSOC);
        if (!$row || !(int)$row['is_published']) {
            http_response_code(404);
            echo json_encode(['ok' => false, 'error' => 'Form not found or closed']);
            exit;
        }
        $schema = json_decode($row['schema_json'], true) ?: [];
        $questions = is_array($schema['questions'] ?? null) ? $schema['questions'] : [];
        foreach ($questions as &$q) {
            unset($q['correctAnswer']); // Never expose quiz answer key publicly!
        }
        $schema['questions'] = $questions;
        echo json_encode([
            'ok' => true,
            'form' => [
                'id' => $row['id'],
                'title' => $row['title'],
                'description' => $row['description'],
                'theme_color' => $row['theme_color'],
                'is_quiz' => (int)$row['is_quiz'],
                'schema' => $schema
            ]
        ]);
        exit;
    }

    if ($action === 'save') {
        if ($uid === null && $guest === '') {
            http_response_code(401);
            echo json_encode(['ok' => false, 'error' => 'Authentication or Guest ID required']);
            exit;
        }
        $body = readJsonBody();
        $id = trim($body['id'] ?? '');
        if ($id !== '' && !preg_match('/^[a-zA-Z0-9_-]{4,64}$/', $id)) {
            http_response_code(400);
            echo json_encode(['ok' => false, 'error' => 'Invalid form ID format']);
            exit;
        }
        $title = trim($body['title'] ?? 'Formulário sem título');
        $desc = trim($body['description'] ?? '');
        $theme = trim($body['theme_color'] ?? '#6d28d9');
        $isQuiz = !empty($body['is_quiz']) ? 1 : 0;
        $isPub = isset($body['is_published']) ? (!empty($body['is_published']) ? 1 : 0) : 1;
        $schema = $body['schema'] ?? ['questions' => []];
        $now = gmdate('Y-m-d H:i:s');

        if ($id === '') {
            $id = 'frm_' . bin2hex(random_bytes(6));
            $st = $db->prepare("INSERT INTO office_forms (id, owner_user_id, guest_id, title, description, theme_color, is_quiz, schema_json, is_published, created_at, updated_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
            $st->execute([$id, $uid, $guest !== '' ? $guest : null, $title, $desc, $theme, $isQuiz, json_encode($schema, JSON_UNESCAPED_UNICODE), $isPub, $now, $now]);
        } else {
            $chk = $db->prepare("SELECT * FROM office_forms WHERE id = ? LIMIT 1");
            $chk->execute([$id]);
            $existing = $chk->fetch(PDO::FETCH_ASSOC);
            if ($existing) {
                if (!formsOwnerCheck($existing, $uid, $guest)) {
                    http_response_code(403);
                    echo json_encode(['ok' => false, 'error' => 'Unauthorized']);
                    exit;
                }
                $st = $db->prepare("UPDATE office_forms SET owner_user_id = COALESCE(?, owner_user_id), guest_id = CASE WHEN ? IS NOT NULL THEN NULL ELSE guest_id END, title = ?, description = ?, theme_color = ?, is_quiz = ?, schema_json = ?, is_published = ?, updated_at = ? WHERE id = ?");
                $st->execute([$uid, $uid, $title, $desc, $theme, $isQuiz, json_encode($schema, JSON_UNESCAPED_UNICODE), $isPub, $now, $id]);
            } else {
                $st = $db->prepare("INSERT INTO office_forms (id, owner_user_id, guest_id, title, description, theme_color, is_quiz, schema_json, is_published, created_at, updated_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
                $st->execute([$id, $uid, $guest !== '' ? $guest : null, $title, $desc, $theme, $isQuiz, json_encode($schema, JSON_UNESCAPED_UNICODE), $isPub, $now, $now]);
            }
        }
        echo json_encode(['ok' => true, 'id' => $id, 'share_url' => 'respond.php?id=' . urlencode($id)]);
        exit;
    }

    if ($action === 'delete') {
        $body = readJsonBody();
        $id = trim($body['id'] ?? ($_GET['id'] ?? ''));
        $chk = $db->prepare("SELECT * FROM office_forms WHERE id = ? LIMIT 1");
        $chk->execute([$id]);
        $row = $chk->fetch(PDO::FETCH_ASSOC);
        if (!$row || !formsOwnerCheck($row, $uid, $guest)) {
            http_response_code(404);
            echo json_encode(['ok' => false, 'error' => 'Form not found']);
            exit;
        }
        $db->prepare("DELETE FROM office_form_responses WHERE form_id = ?")->execute([$id]);
        $db->prepare("DELETE FROM office_forms WHERE id = ?")->execute([$id]);
        echo json_encode(['ok' => true]);
        exit;
    }

    if ($action === 'submit') {
        $body = readJsonBody();
        $formId = trim($body['form_id'] ?? '');
        $st = $db->prepare("SELECT * FROM office_forms WHERE id = ? LIMIT 1");
        $st->execute([$formId]);
        $form = $st->fetch(PDO::FETCH_ASSOC);
        if (!$form || !(int)$form['is_published']) {
            http_response_code(404);
            echo json_encode(['ok' => false, 'error' => 'Form not found or closed']);
            exit;
        }
        $schema = json_decode($form['schema_json'], true) ?: [];
        $questions = is_array($schema['questions'] ?? null) ? $schema['questions'] : [];
        $answers = is_array($body['answers'] ?? null) ? $body['answers'] : [];

        // Validate required & compute quiz grade
        $score = 0.0;
        $maxScore = 0.0;
        $breakdown = [];
        foreach ($questions as $q) {
            if (($q['type'] ?? '') === 'section') continue;
            $qid = $q['id'] ?? '';
            $ans = $answers[$qid] ?? null;
            if (is_string($ans)) $ans = trim($ans);
            $isEmpty = ($ans === null || $ans === '' || (is_array($ans) && count(array_filter(array_map('trim', array_map('strval', $ans)), fn($v) => $v !== '')) === 0));
            if (!empty($q['required']) && $isEmpty) {
                http_response_code(400);
                echo json_encode(['ok' => false, 'error' => 'Required question missing: ' . ($q['label'] ?? $qid)]);
                exit;
            }
            if ((int)$form['is_quiz'] === 1) {
                $pts = (float)($q['points'] ?? 0);
                $correct = $q['correctAnswer'] ?? '';
                if ($pts > 0 && $correct !== '') {
                    $maxScore += $pts;
                    $normSet = function ($val) {
                        $arr = is_array($val) ? $val : explode(',', (string)$val);
                        $arr = array_values(array_filter(array_map(fn($x) => mb_strtolower(trim((string)$x), 'UTF-8'), $arr), fn($x) => $x !== ''));
                        sort($arr);
                        return implode('|', $arr);
                    };
                    if (($q['type'] ?? '') === 'checkboxes' || is_array($ans) || is_array($correct)) {
                        $ok = $normSet($ans) === $normSet($correct);
                    } else {
                        $ok = mb_strtolower(trim((string)$ans), 'UTF-8') === mb_strtolower(trim((string)$correct), 'UTF-8');
                    }
                    if ($ok) $score += $pts;
                    $breakdown[] = [
                        'id' => $qid,
                        'label' => $q['label'] ?? '',
                        'correct' => $ok,
                        'points_earned' => $ok ? $pts : 0,
                        'points_possible' => $pts
                    ];
                }
            }
        }

        $now = gmdate('Y-m-d H:i:s');
        $ins = $db->prepare("INSERT INTO office_form_responses (form_id, respondent_name, respondent_email, answers_json, score, max_score, created_at) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $ins->execute([
            $formId,
            trim((string)($body['respondent_name'] ?? '')),
            trim((string)($body['respondent_email'] ?? '')),
            json_encode($answers, JSON_UNESCAPED_UNICODE),
            $score,
            $maxScore,
            $now
        ]);
        echo json_encode([
            'ok' => true,
            'response_id' => (int)$db->lastInsertId(),
            'is_quiz' => (int)$form['is_quiz'],
            'score' => $score,
            'max_score' => $maxScore,
            'breakdown' => $breakdown
        ]);
        exit;
    }

    if ($action === 'responses') {
        $formId = trim($_GET['form_id'] ?? ($_GET['id'] ?? ''));
        $st = $db->prepare("SELECT * FROM office_forms WHERE id = ? LIMIT 1");
        $st->execute([$formId]);
        $form = $st->fetch(PDO::FETCH_ASSOC);
        if (!$form || !formsOwnerCheck($form, $uid, $guest)) {
            http_response_code(404);
            echo json_encode(['ok' => false, 'error' => 'Form not found or unauthorized']);
            exit;
        }
        $rst = $db->prepare("SELECT * FROM office_form_responses WHERE form_id = ? ORDER BY id DESC");
        $rst->execute([$formId]);
        $rows = $rst->fetchAll(PDO::FETCH_ASSOC);
        foreach ($rows as &$r) {
            $r['answers'] = json_decode($r['answers_json'], true) ?: [];
            unset($r['answers_json']);
        }
        $schema = json_decode($form['schema_json'], true) ?: [];
        $questions = is_array($schema['questions'] ?? null) ? $schema['questions'] : [];

        // Compute aggregated stats
        $stats = [];
        foreach ($questions as $q) {
            if (($q['type'] ?? '') === 'section') continue;
            $qid = $q['id'] ?? '';
            $counts = [];
            $sumNum = 0;
            $numCount = 0;
            foreach ($rows as $r) {
                $val = $r['answers'][$qid] ?? null;
                if ($val === null || $val === '') continue;
                if (is_array($val)) {
                    foreach ($val as $v) $counts[(string)$v] = ($counts[(string)$v] ?? 0) + 1;
                } else {
                    $counts[(string)$val] = ($counts[(string)$val] ?? 0) + 1;
                    if (is_numeric($val)) {
                        $sumNum += (float)$val;
                        $numCount++;
                    }
                }
            }
            $stats[$qid] = [
                'counts' => $counts,
                'average' => $numCount > 0 ? round($sumNum / $numCount, 2) : null
            ];
        }

        echo json_encode([
            'ok' => true,
            'form' => ['id' => $form['id'], 'title' => $form['title'], 'is_quiz' => (int)$form['is_quiz'], 'schema' => $schema],
            'responses' => $rows,
            'stats' => $stats
        ]);
        exit;
    }

    http_response_code(400);
    echo json_encode(['ok' => false, 'error' => 'Unknown action']);
} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode(['ok' => false, 'error' => $e->getMessage()]);
}
