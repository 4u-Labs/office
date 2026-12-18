<?php
/**
 * OfficeClone Shared Groq Cloud AI Helper
 * Usa a chave armazenada em /home/fabiano/private/secrets/office_groq.env
 * Modelo padrao: qwen/qwen3.8-27b (rapido, gratuito na cota Groq, excelente PT-BR/EN e JSON)
 */

if (!function_exists('office_load_env_loader')) {
    function office_load_env_loader(): void
    {
        if (!function_exists('fouru_secret')) {
            $loader = '/home/fabiano/private/env_loader.php';
            if (is_file($loader) && is_readable($loader)) {
                require_once $loader;
            }
        }
    }
}

if (!function_exists('office_get_groq_key')) {
    function office_get_groq_key(): string
    {
        office_load_env_loader();
        if (function_exists('fouru_secret')) {
            $k = trim((string) fouru_secret('office_groq', 'GROQ_API_KEY', ''));
            if ($k !== '') return $k;
        }
        return trim((string) (getenv('GROQ_API_KEY') ?: ''));
    }
}

if (!function_exists('office_get_groq_model')) {
    function office_get_groq_model(): string
    {
        office_load_env_loader();
        if (function_exists('fouru_secret')) {
            $m = trim((string) fouru_secret('office_groq', 'GROQ_MODEL', ''));
            if ($m !== '') return $m;
        }
        return trim((string) (getenv('GROQ_MODEL') ?: 'qwen/qwen3.8-27b'));
    }
}

if (!function_exists('office_groq_rate_limit')) {
    function office_groq_rate_limit(int $maxPerMinute = 30): void
    {
        $ip = $_SERVER['HTTP_CF_CONNECTING_IP']
            ?? $_SERVER['HTTP_X_FORWARDED_FOR']
            ?? $_SERVER['REMOTE_ADDR']
            ?? 'unknown';
        $ip = preg_replace('/[^a-zA-Z0-9._:-]/', '_', explode(',', (string) $ip)[0]);
        $file = sys_get_temp_dir() . '/office_groq_rl_' . md5($ip) . '.json';
        $now = time();
        $hits = [];
        if (is_file($file)) {
            $raw = @file_get_contents($file);
            $decoded = json_decode((string) $raw, true);
            if (is_array($decoded)) {
                $hits = array_values(array_filter($decoded, fn($ts) => is_int($ts) && ($now - $ts) < 60));
            }
        }
        if (count($hits) >= $maxPerMinute) {
            http_response_code(429);
            echo json_encode([
                'error' => 'Muitas requisições em sequência. Aguarde alguns segundos ou use a IA Local Rápida.',
                'code' => 'rate_limited',
                'fallbackSuggested' => true
            ]);
            exit;
        }
        $hits[] = $now;
        @file_put_contents($file, json_encode($hits), LOCK_EX);
    }
}

if (!function_exists('jsonResponse')) {
    function jsonResponse(array $payload, int $statusCode = 200): void
    {
        http_response_code($statusCode);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($payload, JSON_UNESCAPED_UNICODE);
        exit;
    }
}

if (!function_exists('jsonError')) {
    function jsonError(string $message, int $statusCode = 400): void
    {
        jsonResponse(['error' => $message], $statusCode);
    }
}

if (!function_exists('office_groq_chat')) {
    function office_groq_chat(array $messages, bool $jsonMode = true, float $temperature = 0.3, int $maxTokens = 3000): string
    {
        $apiKey = office_get_groq_key();
        if ($apiKey === '') {
            throw new Exception('Chave da API Groq não configurada no servidor.');
        }

        $primaryModel = office_get_groq_model();
        $modelsToTry = array_values(array_unique([$primaryModel, 'openai/gpt-oss-20b', 'openai/gpt-oss-120b']));
        $lastError = 'Falha desconhecida na Groq Cloud.';

        foreach ($modelsToTry as $idx => $modelName) {
            $payload = [
                'model' => $modelName,
                'messages' => $messages,
                'temperature' => $temperature,
                'max_tokens' => $maxTokens
            ];

            if ($jsonMode) {
                $payload['response_format'] = ['type' => 'json_object'];
            }

            $ch = curl_init('https://api.groq.com/openai/v1/chat/completions');
            curl_setopt_array($ch, [
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_POST => true,
                CURLOPT_HTTPHEADER => [
                    'Content-Type: application/json',
                    'Authorization: Bearer ' . $apiKey
                ],
                CURLOPT_POSTFIELDS => json_encode($payload),
                CURLOPT_TIMEOUT => 60
            ]);

            $response = curl_exec($ch);
            $httpCode = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
            $curlErr = curl_error($ch);
            curl_close($ch);

            if ($curlErr) {
                throw new Exception('Erro de conexão com Groq Cloud: ' . $curlErr);
            }

            $decoded = json_decode((string) $response, true);
            if ($httpCode === 200 && is_array($decoded) && !isset($decoded['error'])) {
                $content = (string) ($decoded['choices'][0]['message']['content'] ?? '');
                if (trim($content) !== '') {
                    return $content;
                }
                $lastError = 'Resposta vazia retornada pela Groq Cloud.';
                continue;
            }

            $msg = is_array($decoded) ? ($decoded['error']['message'] ?? "HTTP {$httpCode}") : "HTTP {$httpCode}";
            $lastError = 'Groq Cloud Error: ' . $msg;

            // Em rate-limit (429) ou indisponibilidade temporaria (503), tenta o proximo modelo Groq
            if (($httpCode === 429 || $httpCode === 503) && $idx < count($modelsToTry) - 1) {
                continue;
            }
            throw new Exception($lastError);
        }

        throw new Exception($lastError);
    }
}

if (!function_exists('office_groq_transcribe')) {
    function office_groq_transcribe(string $filePath, string $mimeType = 'audio/webm', string $filename = 'audio.webm', string $language = 'pt'): string
    {
        $apiKey = office_get_groq_key();
        if ($apiKey === '') {
            throw new Exception('Chave da API Groq não configurada no servidor.');
        }
        if (!is_file($filePath) || !is_readable($filePath)) {
            throw new Exception('Arquivo de áudio inválido para transcrição.');
        }

        $modelsToTry = ['whisper-large-v3-turbo', 'whisper-large-v3'];
        $lastError = 'Falha desconhecida ao transcrever áudio na Groq Cloud.';

        foreach ($modelsToTry as $idx => $modelName) {
            $postData = [
                'file' => curl_file_create($filePath, $mimeType ?: 'audio/webm', $filename ?: 'audio.webm'),
                'model' => $modelName,
                'response_format' => 'json'
            ];
            if ($language !== '') {
                $postData['language'] = $language;
            }

            $ch = curl_init('https://api.groq.com/openai/v1/audio/transcriptions');
            curl_setopt_array($ch, [
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_POST => true,
                CURLOPT_POSTFIELDS => $postData,
                CURLOPT_HTTPHEADER => [
                    'Authorization: Bearer ' . $apiKey
                ],
                CURLOPT_TIMEOUT => 45
            ]);

            $response = curl_exec($ch);
            $httpCode = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
            $curlErr = curl_error($ch);
            curl_close($ch);

            if ($curlErr) {
                throw new Exception('Erro de conexão com Groq Whisper: ' . $curlErr);
            }

            $decoded = json_decode((string) $response, true);
            if ($httpCode === 200 && is_array($decoded) && isset($decoded['text'])) {
                return trim((string) $decoded['text']);
            }

            $msg = is_array($decoded) ? ($decoded['error']['message'] ?? "HTTP {$httpCode}") : "HTTP {$httpCode}";
            $lastError = 'Groq Whisper Error: ' . $msg;

            if (($httpCode === 429 || $httpCode === 503) && $idx < count($modelsToTry) - 1) {
                continue;
            }
            throw new Exception($lastError);
        }

        throw new Exception($lastError);
    }
}
