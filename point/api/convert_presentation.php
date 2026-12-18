<?php
header('Content-Type: application/json; charset=utf-8');
$_fouruOrigin = $_SERVER['HTTP_ORIGIN'] ?? ''; if ($_fouruOrigin !== '' && (in_array($_fouruOrigin, ['https://4u.ia.br','https://www.4u.ia.br'], true) || str_starts_with($_fouruOrigin, 'chrome-extension://') || str_starts_with($_fouruOrigin, 'http://localhost') || str_starts_with($_fouruOrigin, 'http://127.0.0.1'))) { header('Access-Control-Allow-Origin: ' . $_fouruOrigin); header('Vary: Origin'); }

$uploaded = $_FILES['pptfile'] ?? $_FILES['file'] ?? null;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $uploaded) {
    $file = $uploaded;
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

    if ($file['error'] !== UPLOAD_ERR_OK) {
        echo json_encode(['success' => false, 'error' => 'Falha no upload do arquivo. Código: ' . $file['error']]);
        exit;
    }

    $tmpDir = sys_get_temp_dir() . '/pres_' . uniqid();
    @mkdir($tmpDir, 0777, true);
    $tmpIn = $tmpDir . '/input.' . $ext;

    if (!move_uploaded_file($file['tmp_name'], $tmpIn)) {
        copy($file['tmp_name'], $tmpIn);
    }

    $pdfPath = '';
    if ($ext === 'pdf') {
        $pdfPath = $tmpIn;
    } else {
        // Converte apresentação para PDF via LibreOffice headless na VPS
        $cmd = 'libreoffice --headless --convert-to pdf ' . escapeshellarg($tmpIn) . ' --outdir ' . escapeshellarg($tmpDir) . ' 2>&1';
        $out = [];
        $code = 0;
        exec($cmd, $out, $code);
        $expectedPdf = $tmpDir . '/input.pdf';
        if (file_exists($expectedPdf) && filesize($expectedPdf) > 0) {
            $pdfPath = $expectedPdf;
        }
    }

    if ($pdfPath && file_exists($pdfPath)) {
        // Converte páginas do PDF para imagens PNG usando pdftoppm
        $prefix = $tmpDir . '/slide';
        $cmdPpm = 'pdftoppm -png -r 150 ' . escapeshellarg($pdfPath) . ' ' . escapeshellarg($prefix) . ' 2>&1';
        exec($cmdPpm);

        // Extrai texto usando pdftotext
        $txtOut = $tmpDir . '/text.txt';
        $cmdTxt = 'pdftotext ' . escapeshellarg($pdfPath) . ' ' . escapeshellarg($txtOut) . ' 2>&1';
        exec($cmdTxt);

        $textPages = [];
        if (file_exists($txtOut)) {
            $rawText = file_get_contents($txtOut);
            $textPages = explode("\x0C", $rawText); // delimitador de página do pdftotext (\f)
        }

        // Pega todos os arquivos de slides gerados: slide-1.png, slide-2.png etc.
        $pngs = glob($tmpDir . '/slide-*.png');
        // Ordena numericamente
        usort($pngs, function($a, $b) {
            preg_match('/slide-(\d+)\.png/', $a, $mA);
            preg_match('/slide-(\d+)\.png/', $b, $mB);
            return (int)($mA[1] ?? 0) - (int)($mB[1] ?? 0);
        });

        $slidesData = [];
        foreach ($pngs as $idx => $pngFile) {
            $imgBytes = file_get_contents($pngFile);
            $base64 = 'data:image/png;base64,' . base64_encode($imgBytes);
            $pageText = trim($textPages[$idx] ?? '');

            $slidesData[] = [
                'index' => $idx + 1,
                'image' => $base64,
                'text' => $pageText,
                'speakerNotes' => ''
            ];
        }

        // Limpa arquivos temporários
        array_map('unlink', glob("$tmpDir/*"));
        @rmdir($tmpDir);

        if (!empty($slidesData)) {
            echo json_encode([
                'success' => true,
                'name' => pathinfo($file['name'], PATHINFO_FILENAME),
                'totalSlides' => count($slidesData),
                'slides' => $slidesData
            ]);
            exit;
        }
    }

    // Limpa
    array_map('unlink', glob("$tmpDir/*"));
    @rmdir($tmpDir);

    echo json_encode(['success' => false, 'error' => 'Não foi possível extrair os slides da apresentação.']);
    exit;
}

echo json_encode(['status' => 'Point Presentation Converter Ready']);
