<?php
declare(strict_types=1);

/**
 * PointClone — Backend de Inteligência Artificial (OpenAI gpt-4o-mini)
 * 1. Prompt-to-Deck: Geração completa de apresentações por tema
 * 2. Doc-to-Slides: Transformador de texto/relatório em slides
 * 3. Enhance Slide & Speaker Notes: Aprimorador de slides e roteiro do orador
 */

header('Content-Type: application/json; charset=utf-8');
$_fouruOrigin = $_SERVER['HTTP_ORIGIN'] ?? ''; if ($_fouruOrigin !== '' && (in_array($_fouruOrigin, ['https://4u.ia.br','https://www.4u.ia.br'], true) || str_starts_with($_fouruOrigin, 'chrome-extension://') || str_starts_with($_fouruOrigin, 'http://localhost') || str_starts_with($_fouruOrigin, 'http://127.0.0.1'))) { header('Access-Control-Allow-Origin: ' . $_fouruOrigin); header('Vary: Origin'); }
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

require_once __DIR__ . '/../../api/groq_helper.php';

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Método não permitido. Utilize POST.']);
    exit;
}

office_groq_rate_limit(30);

$rawInput = file_get_contents('php://input');
$data = json_decode($rawInput, true);

if (!$data || !isset($data['action'])) {
    http_response_code(400);
    echo json_encode(['error' => 'Requisição inválida. O parâmetro "action" é obrigatório.']);
    exit;
}

$action = trim($data['action']);

$apiKey = office_get_groq_key();
if (empty($apiKey)) {
    http_response_code(422);
    echo json_encode(['error' => 'Chave da API Groq não configurada no servidor.', 'code' => 'upstream_ai_unavailable', 'fallbackSuggested' => true]);
    exit;
}

try {
    switch ($action) {
        case 'generate_deck':
            handleGenerateDeck($data, $apiKey);
            break;

        case 'text_to_slides':
            handleTextToSlides($data, $apiKey);
            break;

        case 'enhance_slide':
            handleEnhanceSlide($data, $apiKey);
            break;

        case 'speaker_notes':
            handleSpeakerNotes($data, $apiKey);
            break;

        default:
            jsonError('Ação desconhecida: ' . htmlspecialchars($action), 400);
            break;
    }
} catch (Throwable $e) {
    error_log('[PointClone AI] Erro: ' . $e->getMessage());
    http_response_code(422);
    echo json_encode([
        'error' => 'Erro no Assistente IA: ' . $e->getMessage(),
        'code' => 'upstream_ai_unavailable',
        'fallbackSuggested' => true
    ]);
}

/**
 * Comunicação com Groq Cloud via cURL
 */
function callOpenAiChat(array $messages, string $apiKey, float $temperature = 0.4, int $maxTokens = 2500): array
{
    $content = office_groq_chat($messages, true, $temperature, $maxTokens);
    return json_decode($content, true) ?: [];
}

/**
 * Detecta se o idioma solicitado é inglês ou se o prompt/texto está em inglês
 */
function resolvePointLanguage(string $text, string $requestedLang): string
{
    $req = strtolower(trim($requestedLang));
    if ($req === 'en') return 'en';
    if ($req === 'pt') return 'pt';
    
    // Pedido explícito na mensagem do usuário
    if (preg_match('/(em ingl[eê]s|in english|vers[aã]o em ingl[eê]s|english version|translate to english|deck in english)/ui', $text)) {
        return 'en';
    }
    if (preg_match('/(em portugu[eê]s|in portuguese|vers[aã]o em portugu[eê]s)/ui', $text)) {
        return 'pt';
    }

    // Auto-detecção por padrões comuns em inglês
    if (preg_match('/\b(pitch deck|deck for|slides|startup|presentation|saas|roadmap|quarterly|investor|product launch|workshop|overview)\b/i', $text)) {
        if (!preg_match('/\b(para|com|gerar|apresentação|slides de|lançamento|roteiro)\b/i', $text)) {
            return 'en';
        }
    }
    return 'pt';
}

/**
 * 1. Gerador de Apresentação Completa por Tema (Prompt-to-Deck)
 */
function handleGenerateDeck(array $data, string $apiKey): void
{
    $prompt = trim($data['prompt'] ?? '');
    $numSlides = max(3, min(8, (int)($data['numSlides'] ?? 5)));
    $theme = trim($data['theme'] ?? 'orange'); // 'orange', 'blue', 'emerald', 'dark', 'light'
    $lang = resolvePointLanguage($prompt, trim($data['lang'] ?? ''));

    if (empty($prompt)) {
        jsonError($lang === 'en' ? 'Please describe the presentation theme.' : 'Descreva o tema ou objetivo da apresentação.');
    }

    $themeNote = $lang === 'en' 
        ? "The chosen color theme is '{$theme}'." 
        : "O tema de cores escolhido para a apresentação é '{$theme}'.";

    if ($lang === 'en') {
        $system = "You are a Senior Presentation Designer and Executive Pitch Strategist (McKinsey, TED, and Silicon Valley pitch deck standards).
Create a complete, high-impact presentation deck with EXACTLY {$numSlides} slides in English.
{$themeNote}

Crucial Slide Design Rules:
1. Return each slide with modern, 100% editable HTML (all text elements with contenteditable='true' and oninput='handleSlideContentChange()').
2. Recommended structure:
   - Slide 1: Cover (bold title, clear subtitle, presenter/date).
   - Slide 2: The Problem / Market Opportunity (pain points cards or metrics).
   - Slide 3: The Solution / Core Value Proposition.
   - Slide 4: Metrics / Traction / Expected Outcomes.
   - Slide 5+: Next Steps / Roadmap or Call to Action.
3. For each slide, provide 'speakerNotes' (succinct spoken talking points for the presenter in English).
4. HTML must use clean semantic tags: <div>, <h3>, <p>, <ul>, <li> with simple Tailwind utility classes.
5. All slide titles, headings, body text, and speaker notes MUST be in English.

Return ONLY valid JSON in this format:
{
  \"presentationTitle\": \"Executive Pitch Deck\",
  \"slides\": [
    {
      \"title\": \"Slide Title\",
      \"theme\": \"{$theme}\",
      \"speakerNotes\": \"Welcome everyone. Today we are presenting our strategic vision for...\",
      \"html\": \"<div contenteditable=\\\"true\\\" class=\\\"text-4xl font-black mb-3 outline-none\\\" oninput=\\\"handleSlideContentChange()\\\">Title</div><div contenteditable=\\\"true\\\" class=\\\"text-lg opacity-80 outline-none\\\" oninput=\\\"handleSlideContentChange()\\\">Explanatory subtitle</div>\"
    }
  ]
}";
        $userMsg = "Presentation Theme: {$prompt}\n"
                 . "Slide Count: {$numSlides}\n"
                 . "Visual Theme: {$theme}\n"
                 . "Language: English";
    } else {
        $system = "Você é um Designer e Estrategista de Apresentações Executivas sênior (estilo McKinsey, TED e Pitch Decks Vale do Silício).
Crie uma apresentação completa e impactante com EXATAMENTE {$numSlides} slides em Português.
{$themeNote}

Regras Cruciais de Design dos Slides:
1. Retorne cada slide com HTML moderno e 100% editável (todos os textos com contenteditable='true' e oninput='handleSlideContentChange()').
2. Estrutura recomendada da apresentação:
   - Slide 1: Capa (Título principal impactante, subtítulo explicativo e autor/data).
   - Slide 2: O Problema / Oportunidade (Cards com pontos de dor ou estatísticas).
   - Slide 3: A Solução / Metodologia (Diferenciais claros).
   - Slide 4: Métricas / Tração / Resultados Esperados.
   - Slide 5 em diante: Próximos Passos ou Conclusão com Call-to-Action.
3. Para cada slide, inclua também 'speakerNotes' (roteiro sucinto do que o orador deve falar durante o slide).
4. O HTML deve ser bem formatado usando tags nativas como <div>, <h3>, <p>, <ul>, <li> com classes Tailwind simples e legíveis.
5. 'theme': use '{$theme}' para todos os slides ou varie entre '{$theme}' e 'dark'/'light' harmonicamente.

Retorne APENAS um JSON no formato:
{
  \"presentationTitle\": \"Título Geral da Apresentação\",
  \"slides\": [
    {
      \"title\": \"Título Curto do Slide\",
      \"theme\": \"{$theme}\",
      \"speakerNotes\": \"Diga aos participantes que hoje vamos explorar...\",
      \"html\": \"<div contenteditable=\\\"true\\\" class=\\\"text-4xl font-black mb-3 outline-none\\\" oninput=\\\"handleSlideContentChange()\\\">Título</div><div contenteditable=\\\"true\\\" class=\\\"text-lg opacity-80 outline-none\\\" oninput=\\\"handleSlideContentChange()\\\">Subtítulo explicativo</div>\"
    }
  ]
}";
        $userMsg = "Tema da Apresentação: {$prompt}\n"
                 . "Quantidade de Slides: {$numSlides}\n"
                 . "Tema Visual: {$theme}\n"
                 . "Idioma: Português do Brasil";
    }

    $result = callOpenAiChat([
        ['role' => 'system', 'content' => $system],
        ['role' => 'user', 'content' => $userMsg]
    ], $apiKey, 0.4, 2500);

    jsonResponse([
        'success' => true,
        'action' => 'generate_deck',
        'presentationTitle' => $result['presentationTitle'] ?? ($lang === 'en' ? 'AI Presentation' : 'Apresentação IA'),
        'slides' => $result['slides'] ?? []
    ]);
}

/**
 * 2. Transformador de Texto/Relatório em Slides (Doc-to-Slides)
 */
function handleTextToSlides(array $data, string $apiKey): void
{
    $text = trim($data['text'] ?? '');
    $theme = trim($data['theme'] ?? 'orange');
    $lang = resolvePointLanguage($text, trim($data['lang'] ?? ''));

    if (empty($text)) {
        jsonError($lang === 'en' ? 'Please provide the text to convert into slides.' : 'Cole o texto ou documento a ser transformado em slides.');
    }

    if ($lang === 'en') {
        $system = "You are an expert in visual synthesis and executive presentation creation.
Transform the provided text into a sequence of 3 to 5 clear, concise, visually appealing slides in English.
Convert dense paragraphs into objective bullet points and highlight cards.
Each slide must have:
- 'title': section title
- 'theme': '{$theme}'
- 'html': HTML code with contenteditable='true' and oninput='handleSlideContentChange()'
- 'speakerNotes': brief talking points for the presenter in English.";
        $userMsg = "Source Text:\n\"\"\"\n" . mb_substr($text, 0, 8000) . "\n\"\"\"\nLanguage: English";
    } else {
        $system = "Você é um especialista em síntese visual e criação de apresentações executivas.
Transforme o texto fornecido pelo usuário em uma sequência de 3 a 5 slides claros, concisos e fáceis de ler em Português.
Elimine parágrafos densos e converta em tópicos objetivos (bullet points) e cards de destaque.
Cada slide deve ter:
- 'title': título da seção
- 'theme': '{$theme}'
- 'html': código HTML com contenteditable='true' e oninput='handleSlideContentChange()'
- 'speakerNotes': breve síntese para o orador.";
        $userMsg = "Texto Base:\n\"\"\"\n" . mb_substr($text, 0, 8000) . "\n\"\"\"\nIdioma: Português";
    }

    $result = callOpenAiChat([
        ['role' => 'system', 'content' => $system],
        ['role' => 'user', 'content' => $userMsg]
    ], $apiKey, 0.3, 2000);

    jsonResponse([
        'success' => true,
        'action' => 'text_to_slides',
        'presentationTitle' => $result['presentationTitle'] ?? ($lang === 'en' ? 'Slides Summary' : 'Resumo em Slides'),
        'slides' => $result['slides'] ?? []
    ]);
}

/**
 * 3. Aprimorador de Slide Individual & Notas do Orador
 */
function handleEnhanceSlide(array $data, string $apiKey): void
{
    $slideHtml = trim($data['slideHtml'] ?? '');
    $lang = resolvePointLanguage($slideHtml, trim($data['lang'] ?? ''));

    if (empty($slideHtml)) {
        jsonError($lang === 'en' ? 'Slide content missing.' : 'Conteúdo do slide não fornecido.');
    }

    if ($lang === 'en') {
        $system = "You are a senior rhetoric and executive communication consultant.
Analyze the slide HTML and:
1. 'enhancedHtml': rewrite texts to be more impactful, persuasive, and concise in English, preserving tags and contenteditable='true' and oninput='handleSlideContentChange()'.
2. 'speakerNotes': draft a 2-3 sentence verbal script for the presenter in English.
3. 'tips': one practical delivery tip for this slide.";
        $userMsg = "Slide HTML:\n" . $slideHtml . "\nLanguage: English";
    } else {
        $system = "Você é um consultor sênior de comunicação e retórica.
Analise o HTML do slide atual e:
1. 'enhancedHtml': reescreva os textos tornando-os mais profissionais, persuasivos e sintéticos, preservando as tags e atributos contenteditable='true' e oninput='handleSlideContentChange()'.
2. 'speakerNotes': redija um roteiro falado em 2 ou 3 frases com o que o orador deve dizer com confiança neste slide.
3. 'tips': uma dica de apresentação para este slide.";
        $userMsg = "HTML do Slide Atual:\n" . $slideHtml . "\nIdioma: Português";
    }

    $result = callOpenAiChat([
        ['role' => 'system', 'content' => $system],
        ['role' => 'user', 'content' => $userMsg]
    ], $apiKey, 0.3, 1000);

    jsonResponse([
        'success' => true,
        'action' => 'enhance_slide',
        'enhancedHtml' => $result['enhancedHtml'] ?? $slideHtml,
        'speakerNotes' => $result['speakerNotes'] ?? '',
        'tips' => $result['tips'] ?? ''
    ]);
}

/**
 * 4. Gerador de Roteiro do Orador (Speaker Notes)
 */
function handleSpeakerNotes(array $data, string $apiKey): void
{
    $slideHtml = trim($data['slideHtml'] ?? '');
    $lang = trim($data['lang'] ?? 'pt');

    if (empty($slideHtml)) {
        jsonError('Conteúdo do slide não fornecido.');
    }

    $system = "Você é um mestre de oratória e comunicação para apresentações executivas e palestras (TED style).
Analise o conteúdo do slide e redija um roteiro de fala natural, persuasivo e fluido que o orador deve falar durante este slide (2 a 4 frases assertivas).
Não leia o slide literalmente: complemente o conteúdo visual com contextualização e convicção.

Retorne APENAS um JSON no formato:
{
  \"speakerNotes\": \"Texto do que deve ser falado...\",
  \"bulletPoints\": [\"Ponto chave 1\", \"Ponto chave 2\"]
}";

    $userMsg = "Conteúdo do Slide:\n\"\"\"\n" . strip_tags($slideHtml) . "\n\"\"\"\n"
             . "HTML original:\n" . $slideHtml . "\n"
             . "Idioma: " . ($lang === 'en' ? 'Inglês' : 'Português');

    $result = callOpenAiChat([
        ['role' => 'system', 'content' => $system],
        ['role' => 'user', 'content' => $userMsg]
    ], $apiKey, 0.4, 700);

    jsonResponse([
        'success' => true,
        'action' => 'speaker_notes',
        'speakerNotes' => $result['speakerNotes'] ?? '',
        'bulletPoints' => $result['bulletPoints'] ?? []
    ]);
}

