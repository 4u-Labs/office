<?php
declare(strict_types=1);

/**
 * OfficeClone Suite — Verificação central e estrita de identidade Google OAuth 2.0.
 * Nunca confia em email, nome, foto, créditos ou privilégios enviados pelo navegador.
 */

if (!function_exists('office_verify_google_identity')) {
    /**
     * Valida access_token ou id_token com o Google e retorna ['email', 'name', 'picture', 'sub'].
     * Lança jsonError (HTTP 401) se o token estiver ausente, inválido ou não verificado.
     */
    function office_verify_google_identity(array $body, array $allowedAudiences = []): array
    {
        $accessToken = trim((string)($body['access_token'] ?? ''));
        $idToken = trim((string)($body['id_token'] ?? ''));

        if ($accessToken === '' && $idToken === '') {
            jsonError('Token de autenticação do Google obrigatório.', 401);
        }

        // Hook exclusivo para suíte de testes CLI (nunca acionável via HTTP)
        if (PHP_SAPI === 'cli' && defined('OFFICE_AUTH_TEST_VERIFIER') && is_callable(OFFICE_AUTH_TEST_VERIFIER)) {
            $verified = (OFFICE_AUTH_TEST_VERIFIER)($accessToken, $idToken);
            if (!is_array($verified) || empty($verified['email'])) {
                jsonError('Token de autenticação do Google inválido ou expirado.', 401);
            }
            $email = strtolower(trim((string)$verified['email']));
            if (!filter_var($email, FILTER_VALIDATE_EMAIL) || (($verified['email_verified'] ?? true) === false)) {
                jsonError('E-mail do Google não verificado.', 401);
            }
            return [
                'email'   => $email,
                'name'    => trim((string)($verified['name'] ?? '')),
                'picture' => trim((string)($verified['picture'] ?? '')),
                'sub'     => trim((string)($verified['sub'] ?? '')),
            ];
        }

        if ($accessToken !== '') {
            $ch = curl_init('https://www.googleapis.com/oauth2/v3/userinfo');
            curl_setopt_array($ch, [
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_HTTPHEADER     => ['Authorization: Bearer ' . $accessToken, 'Accept: application/json'],
                CURLOPT_TIMEOUT        => 8,
                CURLOPT_SSL_VERIFYPEER => true,
                CURLOPT_SSL_VERIFYHOST => 2,
            ]);
            $googleRes = curl_exec($ch);
            $httpCode = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);

            $data = is_string($googleRes) ? json_decode($googleRes, true) : null;
            if ($httpCode !== 200 || !is_array($data) || empty($data['email'])) {
                jsonError('Token de autenticação do Google inválido ou expirado.', 401);
            }
            if (array_key_exists('email_verified', $data) && $data['email_verified'] === false) {
                jsonError('E-mail do Google não verificado.', 401);
            }

            $email = strtolower(trim((string)$data['email']));
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                jsonError('E-mail do Google inválido.', 401);
            }

            return [
                'email'   => $email,
                'name'    => trim((string)($data['name'] ?? ($data['given_name'] ?? ''))),
                'picture' => trim((string)($data['picture'] ?? '')),
                'sub'     => trim((string)($data['sub'] ?? '')),
            ];
        }

        // Verificação via id_token (Google tokeninfo)
        $ch = curl_init('https://oauth2.googleapis.com/tokeninfo?id_token=' . rawurlencode($idToken));
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER     => ['Accept: application/json'],
            CURLOPT_TIMEOUT        => 8,
            CURLOPT_SSL_VERIFYPEER => true,
            CURLOPT_SSL_VERIFYHOST => 2,
        ]);
        $googleRes = curl_exec($ch);
        $httpCode = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        $data = is_string($googleRes) ? json_decode($googleRes, true) : null;
        if ($httpCode !== 200 || !is_array($data) || empty($data['email'])) {
            jsonError('Token de identificação do Google inválido ou expirado.', 401);
        }
        $verifiedFlag = $data['email_verified'] ?? true;
        if ($verifiedFlag === false || $verifiedFlag === 'false' || $verifiedFlag === '0') {
            jsonError('E-mail do Google não verificado.', 401);
        }
        if ($allowedAudiences !== []) {
            $aud = (string)($data['aud'] ?? '');
            if (!in_array($aud, $allowedAudiences, true)) {
                jsonError('Token do Google emitido para outro aplicativo.', 401);
            }
        }
        $email = strtolower(trim((string)$data['email']));
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            jsonError('E-mail do Google inválido.', 401);
        }

        return [
            'email'   => $email,
            'name'    => trim((string)($data['name'] ?? ($data['given_name'] ?? ''))),
            'picture' => trim((string)($data['picture'] ?? '')),
            'sub'     => trim((string)($data['sub'] ?? '')),
        ];
    }
}
