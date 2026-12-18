<?php
/**
 * OfficeClone & Store Shared Gemini Cloud AI Helper
 * Usa a chave gratuita do Google AI Studio em /home/fabiano/private/secrets/office_gemini.env
 * Modelo padrao: gemini-3.5-flash-lite com failover automatico para outros modelos Flash gratuitos.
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

if (!function_exists('office_get_gemini_key')) {
    function office_get_gemini_key(): string
    {
        office_load_env_loader();
        if (function_exists('fouru_secret')) {
            $k = trim((string) fouru_secret('office_gemini', 'GEMINI_API_KEY', ''));
            if ($k !== '') {
                return $k;
            }
        }
        return trim((string) (getenv('GEMINI_API_KEY') ?: ''));
    }
}

if (!function_exists('office_get_gemini_model')) {
    function office_get_gemini_model(): string
    {
        office_load_env_loader();
        if (function_exists('fouru_secret')) {
            $m = trim((string) fouru_secret('office_gemini', 'GEMINI_MODEL', ''));
            if ($m !== '') {
                return $m;
            }
        }
        return trim((string) (getenv('GEMINI_MODEL') ?: 'gemini-3.5-flash-lite'));
    }
}

if (!function_exists('office_gemini_rate_limit')) {
    function office_gemini_rate_limit(int $maxPerMinute = 30): void
    {
        $ip = $_SERVER['HTTP_CF_CONNECTING_IP']
            ?? $_SERVER['HTTP_X_FORWARDED_FOR']
            ?? $_SERVER['REMOTE_ADDR']
            ?? 'cli';
        $ip = preg_replace('/[^a-zA-Z0-9._:-]/', '_', explode(',', (string) $ip)[0]);
        $file = sys_get_temp_dir() . '/office_gemini_rl_' . md5($ip) . '.json';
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
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode([
                'error' => 'Muitas requisições de IA em sequência. Aguarde alguns segundos e tente novamente.',
                'code' => 'rate_limited'
            ], JSON_UNESCAPED_UNICODE);
            exit;
        }
        $hits[] = $now;
        @file_put_contents($file, json_encode($hits), LOCK_EX);
    }
}

if (!function_exists('office_gemini_extract_image')) {
    /**
     * Extrai mime_type e dados base64 limpos de uma imagem enviada como data URL ou base64 puro.
     *
     * @return array{mime: string, data: string}
     */
    function office_gemini_extract_image(string $rawImage, string $defaultMime = 'image/jpeg'): array
    {
        $rawImage = trim($rawImage);
        $mime = $defaultMime;
        $data = $rawImage;

        if (preg_match('/^data:(image\/[a-zA-Z0-9.+_-]+);base64,(.+)$/s', $rawImage, $matches)) {
            $mime = strtolower($matches[1]);
            $data = trim($matches[2]);
        }

        $data = preg_replace('/\s+/', '', $data);
        if ($data === '' || base64_decode($data, true) === false) {
            throw new Exception('Imagem Base64 inválida ou corrompida.');
        }

        return ['mime' => $mime, 'data' => $data];
    }
}

if (!function_exists('office_gemini_generate')) {
    function office_gemini_generate(
        string $prompt,
        ?string $systemInstruction = null,
        ?string $imageBase64 = null,
        string $mimeType = 'image/jpeg',
        bool $jsonMode = false,
        float $temperature = 0.3,
        int $maxOutputTokens = 4096
    ): string {
        $apiKey = office_get_gemini_key();
        if ($apiKey === '') {
            throw new Exception('Chave da API Gemini não configurada no servidor.');
        }

        $primaryModel = office_get_gemini_model();
        $modelsToTry = array_values(array_unique([
            $primaryModel,
            'gemini-flash-lite-latest',
            'gemini-3.1-flash-lite',
            'gemini-3.8-flash',
            'gemini-flash-latest'
        ]));

        $parts = [['text' => $prompt]];
        if ($imageBase64 !== null && $imageBase64 !== '') {
            $parts[] = [
                'inline_data' => [
                    'mime_type' => $mimeType !== '' ? $mimeType : 'image/jpeg',
                    'data' => $imageBase64
                ]
            ];
        }

        $generationConfig = [
            'temperature' => $temperature,
            'maxOutputTokens' => $maxOutputTokens
        ];
        if ($jsonMode) {
            $generationConfig['responseMimeType'] = 'application/json';
        }

        $payload = [
            'contents' => [
                ['parts' => $parts]
            ],
            'generationConfig' => $generationConfig
        ];

        if ($systemInstruction !== null && trim($systemInstruction) !== '') {
            $payload['system_instruction'] = [
                'parts' => [['text' => trim($systemInstruction)]]
            ];
        }

        $encodedPayload = json_encode($payload, JSON_UNESCAPED_UNICODE);
        if ($encodedPayload === false) {
            throw new Exception('Falha ao codificar payload para a API Gemini.');
        }

        $lastError = 'Falha desconhecida no Gemini.';

        foreach ($modelsToTry as $idx => $modelName) {
            $url = 'https://generativelanguage.googleapis.com/v1beta/models/'
                . rawurlencode($modelName)
                . ':generateContent?key='
                . urlencode($apiKey);

            $ch = curl_init($url);
            curl_setopt_array($ch, [
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_POST => true,
                CURLOPT_HTTPHEADER => ['Content-Type: application/json'],
                CURLOPT_POSTFIELDS => $encodedPayload,
                CURLOPT_TIMEOUT => 45,
                CURLOPT_SSL_VERIFYPEER => true
            ]);

            $response = curl_exec($ch);
            $httpCode = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
            $curlErr = curl_error($ch);
            curl_close($ch);

            if ($curlErr) {
                $lastError = 'Erro de conexão com Gemini (' . $modelName . '): ' . $curlErr;
                if ($idx < count($modelsToTry) - 1) {
                    continue;
                }
                throw new Exception($lastError);
            }

            $decoded = json_decode((string) $response, true);
            if ($httpCode === 200 && is_array($decoded) && !isset($decoded['error'])) {
                $candidateParts = $decoded['candidates'][0]['content']['parts'] ?? [];
                $textOut = '';
                foreach ($candidateParts as $part) {
                    if (!empty($part['thought'])) {
                        continue;
                    }
                    if (isset($part['text'])) {
                        $textOut .= (string) $part['text'];
                    }
                }
                $textOut = trim($textOut);

                if ($jsonMode && $textOut !== '') {
                    $textOut = preg_replace('/^```(?:json)?\s*/i', '', $textOut);
                    $textOut = preg_replace('/\s*```$/', '', $textOut);
                    $textOut = trim($textOut);
                }

                if ($textOut !== '') {
                    return $textOut;
                }

                $lastError = 'Resposta vazia retornada pelo Gemini (' . $modelName . ').';
                if ($idx < count($modelsToTry) - 1) {
                    continue;
                }
                throw new Exception($lastError);
            }

            $msg = is_array($decoded) ? ($decoded['error']['message'] ?? "HTTP {$httpCode}") : "HTTP {$httpCode}";
            $lastError = 'Gemini API Error (' . $modelName . '): ' . $msg;

            if (in_array($httpCode, [404, 429, 500, 503], true) && $idx < count($modelsToTry) - 1) {
                continue;
            }
            throw new Exception($lastError);
        }

        throw new Exception($lastError);
    }
}

if (!function_exists('office_pcm_to_wav')) {
    function office_pcm_to_wav(string $pcmBytes, int $sampleRate = 24000, int $channels = 1, int $bitsPerSample = 16): string
    {
        $dataLen = strlen($pcmBytes);
        $byteRate = $sampleRate * $channels * ($bitsPerSample / 8);
        $blockAlign = $channels * ($bitsPerSample / 8);
        $header = 'RIFF'
            . pack('V', 36 + $dataLen)
            . 'WAVE'
            . 'fmt '
            . pack('V', 16)
            . pack('v', 1)
            . pack('v', $channels)
            . pack('V', $sampleRate)
            . pack('V', (int) $byteRate)
            . pack('v', (int) $blockAlign)
            . pack('v', $bitsPerSample)
            . 'data'
            . pack('V', $dataLen);
        return $header . $pcmBytes;
    }
}

if (!function_exists('office_wav_extract_pcm')) {
    function office_wav_extract_pcm(string $wavBytes): string
    {
        if (strlen($wavBytes) > 44 && substr($wavBytes, 0, 4) === 'RIFF' && substr($wavBytes, 8, 4) === 'WAVE') {
            $pos = strpos($wavBytes, 'data');
            if ($pos !== false && $pos + 8 <= strlen($wavBytes)) {
                return substr($wavBytes, $pos + 8);
            }
            return substr($wavBytes, 44);
        }
        return $wavBytes;
    }
}

if (!function_exists('office_gemini_tts')) {
    /**
     * Gera áudio neural via Google Gemini TTS (tier gratuito) com failover entre modelos TTS.
     *
     * @return array{wav: string, pcm: string, model: string, voice: string}
     */
    function office_gemini_tts(string $text, string $voice = 'Kore'): array
    {
        $apiKey = office_get_gemini_key();
        if ($apiKey === '') {
            throw new Exception('Chave da API Gemini não configurada no servidor.');
        }

        $voiceMap = [
            'alloy' => 'Aoede',
            'echo' => 'Puck',
            'fable' => 'Charon',
            'onyx' => 'Fenrir',
            'nova' => 'Kore',
            'shimmer' => 'Leda',
            'ash' => 'Orus',
            'coral' => 'Zephyr',
            'sage' => 'Gacrux',
            'ballad' => 'Callirrhoe',
            'verse' => 'Enceladus',
        ];
        $lowerVoice = strtolower(trim($voice));
        $geminiVoice = $voiceMap[$lowerVoice] ?? (trim($voice) !== '' ? trim($voice) : 'Kore');

        $modelsToTry = [
            'gemini-3.8-flash-lite-tts',
            'gemini-3.8-flash-tts',
            'gemini-3.1-flash-tts-preview',
            'gemini-2.5-flash-preview-tts',
        ];

        $payload = [
            'contents' => [
                ['parts' => [['text' => $text]]]
            ],
            'generationConfig' => [
                'responseModalities' => ['AUDIO'],
                'speechConfig' => [
                    'voiceConfig' => [
                        'prebuiltVoiceConfig' => [
                            'voiceName' => $geminiVoice
                        ]
                    ]
                ]
            ]
        ];

        $encodedPayload = json_encode($payload, JSON_UNESCAPED_UNICODE);
        if ($encodedPayload === false) {
            throw new Exception('Falha ao codificar payload TTS para o Gemini.');
        }

        $lastError = 'Falha desconhecida no Gemini TTS.';
        foreach ($modelsToTry as $idx => $modelName) {
            $url = 'https://generativelanguage.googleapis.com/v1beta/models/'
                . rawurlencode($modelName)
                . ':generateContent?key='
                . urlencode($apiKey);

            $ch = curl_init($url);
            curl_setopt_array($ch, [
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_POST => true,
                CURLOPT_HTTPHEADER => ['Content-Type: application/json'],
                CURLOPT_POSTFIELDS => $encodedPayload,
                CURLOPT_TIMEOUT => 60,
                CURLOPT_SSL_VERIFYPEER => true
            ]);

            $response = curl_exec($ch);
            $httpCode = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
            $curlErr = curl_error($ch);
            curl_close($ch);

            if ($curlErr) {
                $lastError = 'Erro de conexão com Gemini TTS (' . $modelName . '): ' . $curlErr;
                if ($idx < count($modelsToTry) - 1) {
                    continue;
                }
                throw new Exception($lastError);
            }

            $decoded = json_decode((string) $response, true);
            if ($httpCode === 200 && is_array($decoded) && !isset($decoded['error'])) {
                $parts = $decoded['candidates'][0]['content']['parts'] ?? [];
                foreach ($parts as $part) {
                    $inline = $part['inlineData'] ?? $part['inline_data'] ?? null;
                    if (is_array($inline) && !empty($inline['data'])) {
                        $rawBytes = base64_decode((string) $inline['data'], true);
                        if ($rawBytes === false || $rawBytes === '') {
                            continue;
                        }
                        $mime = strtolower((string) ($inline['mimeType'] ?? $inline['mime_type'] ?? 'audio/l16'));
                        if (str_contains($mime, 'wav') || substr($rawBytes, 0, 4) === 'RIFF') {
                            $wav = $rawBytes;
                            $pcm = office_wav_extract_pcm($rawBytes);
                        } else {
                            $pcm = $rawBytes;
                            $wav = office_pcm_to_wav($rawBytes, 24000, 1, 16);
                        }
                        return [
                            'wav' => $wav,
                            'pcm' => $pcm,
                            'model' => $modelName,
                            'voice' => $geminiVoice
                        ];
                    }
                }
                $lastError = 'Áudio vazio retornado pelo Gemini TTS (' . $modelName . ').';
                if ($idx < count($modelsToTry) - 1) {
                    continue;
                }
                throw new Exception($lastError);
            }

            $msg = is_array($decoded) ? ($decoded['error']['message'] ?? "HTTP {$httpCode}") : "HTTP {$httpCode}";
            $lastError = 'Gemini TTS Error (' . $modelName . '): ' . $msg;
            if (in_array($httpCode, [404, 429, 500, 503], true) && $idx < count($modelsToTry) - 1) {
                continue;
            }
            throw new Exception($lastError);
        }

        throw new Exception($lastError);
    }
}
