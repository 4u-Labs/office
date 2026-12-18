<?php
declare(strict_types=1);

require_once __DIR__ . '/../../api/groq_helper.php';

$_fouruOrigin = $_SERVER['HTTP_ORIGIN'] ?? ''; if ($_fouruOrigin !== '' && (in_array($_fouruOrigin, ['https://4u.ia.br','https://www.4u.ia.br'], true) || str_starts_with($_fouruOrigin, 'chrome-extension://') || str_starts_with($_fouruOrigin, 'http://localhost') || str_starts_with($_fouruOrigin, 'http://127.0.0.1'))) { header('Access-Control-Allow-Origin: ' . $_fouruOrigin); header('Vary: Origin'); }
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization");
header("Content-Type: application/json; charset=UTF-8");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Método não permitido. Utilize POST.']);
    exit();
}

office_groq_rate_limit(30);

$rawInput = file_get_contents('php://input');
$data = json_decode($rawInput, true) ?? [];

$action = $data['action'] ?? 'summarize';
$text = trim($data['text'] ?? '');
$question = trim($data['question'] ?? '');

if (empty($text) && empty($question)) {
    http_response_code(400);
    echo json_encode(['error' => 'Conteúdo do PDF ou pergunta não informados.']);
    exit();
}

$groqKey = office_get_groq_key();
if (empty($groqKey)) {
    http_response_code(422);
    echo json_encode(['error' => 'Chave da API Groq não configurada no servidor.', 'code' => 'upstream_ai_unavailable', 'fallbackSuggested' => true]);
    exit();
}

// 3. Preparar Prompts para OpenAI GPT-4o-mini
$requestedLang = strtolower(trim($data['lang'] ?? ''));
$isEnglish = ($requestedLang === 'en');
if (preg_match('/(em ingl[eê]s|in english|vers[aã]o em ingl[eê]s|english version)/ui', $question . ' ' . $text)) {
    $isEnglish = true;
} elseif (!$isEnglish && $requestedLang !== 'pt') {
    if (preg_match('/\b(what|how|who|summarize|explain|tell me|when|why|where)\b/i', $question)) {
        if (!preg_match('/\b(qual|quem|como|onde|resumo|explique|em português)\b/i', $question)) {
            $isEnglish = true;
        }
    }
}

if ($isEnglish) {
    $systemPrompt = "You are the PDF Document AI Assistant for 4U.IA.BR.
Respond in clear, professional English with clean executive formatting.
Use bullet points, bold highlights, and structured headings.";

    if ($action === 'summarize') {
        $userPrompt = "Analyze the following extracted content from a PDF document and provide a COMPLETE, STRUCTURED EXECUTIVE SUMMARY in English:
- **Executive Overview & Core Objective**
- **Key Points, Main Clauses & Decisions**
- **Deadlines, Dates, Values & Financials (if applicable)**
- **Critical Takeaways & Next Steps**

PDF Content:
\"\"\"
" . mb_substr($text, 0, 15000) . "
\"\"\"";
    } elseif ($action === 'ask') {
        if (empty($question)) {
            jsonError('Please provide your question.');
        }
        $userPrompt = "Based SOLELY on the extracted content of this PDF document, accurately answer the user's question in English.
If the information is not contained in the text, politely state that the document does not contain this information.

User Question:
\"{$question}\"

Context from PDF:
\"\"\"
" . mb_substr($text, 0, 15000) . "
\"\"\"";
    } elseif ($action === 'translate') {
        $targetLang = $data['target_lang'] ?? 'Portuguese';
        $userPrompt = "Translate the following excerpt from the PDF into {$targetLang}, preserving technical and legal terminology:
\"\"\"
" . mb_substr($text, 0, 8000) . "
\"\"\"";
    } else {
        jsonError('Unknown AI action: ' . htmlspecialchars($action));
    }
} else {
    $systemPrompt = "Você é o Assistente Especialista em Documentos PDF do ecossistema 4U.IA.BR.
Responda em Português do Brasil com clareza, formatação profissional e alto rigor técnico.
Use listas, tópicos em negrito e subtítulos quando apropriado.";

    if ($action === 'summarize') {
        $userPrompt = "Analise o seguinte conteúdo extraído de um documento PDF e forneça um RESUMO EXECUTIVO COMPLETO e estruturado:
- **Objetivo Central do Documento**
- **Principais Tópicos & Cláusulas/Decisões**
- **Datas, Prazos, Valores e Métricas (se houver)**
- **Conclusões e Pontos Críticos**

Texto do PDF:
\"\"\"
" . mb_substr($text, 0, 15000) . "
\"\"\"";
    } elseif ($action === 'ask') {
        if (empty($question)) {
            jsonError('Pergunta não informada.');
        }
        $userPrompt = "Com base EXCLUSIVAMENTE no conteúdo deste documento PDF, responda com precisão à pergunta do usuário.
Se a informação não estiver no texto, declare educadamente que o documento não contém essa informação.

Pergunta do Usuário:
\"{$question}\"

Contexto extraído do PDF:
\"\"\"
" . mb_substr($text, 0, 15000) . "
\"\"\"";
    } elseif ($action === 'translate') {
        $targetLang = $data['target_lang'] ?? 'inglês';
        $userPrompt = "Traduza o seguinte trecho extraído do PDF para {$targetLang}, preservando a terminologia técnica e jurídica:
\"\"\"
" . mb_substr($text, 0, 8000) . "
\"\"\"";
    } else {
        jsonError('Ação de IA desconhecida: ' . htmlspecialchars($action));
    }
}

// 4. Chamada à OpenAI protegida contra HTTP 500
try {
    $aiResponse = callOpenAiChat($groqKey, $systemPrompt, $userPrompt);
} catch (Throwable $e) {
    http_response_code(422);
    echo json_encode([
        'error' => $e->getMessage(),
        'code' => 'upstream_ai_unavailable',
        'fallbackSuggested' => true
    ]);
    exit();
}

echo json_encode([
    'success' => true,
    'action'  => $action,
    'result'  => $aiResponse,
    'engine'  => 'groq'
], JSON_UNESCAPED_UNICODE);

function callOpenAiChat(string $apiKey, string $systemPrompt, string $userPrompt): string
{
    return trim(office_groq_chat(
        [
            ['role' => 'system', 'content' => $systemPrompt],
            ['role' => 'user', 'content' => $userPrompt],
        ],
        false,
        0.3,
        2200
    ));
}
