<?php
// PROXY DE DOWNLOAD DO GOOGLE DRIVE PARA EVITAR BLOQUEIO DE CORS NO NAVEGADOR
if (isset($_GET['gdrive_id']) && !empty($_GET['gdrive_id'])) {
    $fileId = preg_replace('/[^a-zA-Z0-9_-]/', '', $_GET['gdrive_id']);
    $driveUrl = "https://docs.google.com/uc?export=download&id=" . $fileId;
    
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $driveUrl);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, true);
    curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 2);
    curl_setopt($ch, CURLOPT_USERAGENT, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120.0.0.0 Safari/537.36');
    $pdfContent = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if ($pdfContent && strlen($pdfContent) > 200) {
        header('Content-Type: application/pdf');
        $_fouruOrigin = $_SERVER['HTTP_ORIGIN'] ?? ''; if ($_fouruOrigin !== '' && (in_array($_fouruOrigin, ['https://4u.ia.br','https://www.4u.ia.br'], true) || str_starts_with($_fouruOrigin, 'chrome-extension://') || str_starts_with($_fouruOrigin, 'http://localhost') || str_starts_with($_fouruOrigin, 'http://127.0.0.1'))) { header('Access-Control-Allow-Origin: ' . $_fouruOrigin); header('Vary: Origin'); }
        echo $pdfContent;
        exit;
    } else {
        http_response_code(400);
        echo "Erro ao baixar arquivo do Google Drive.";
        exit;
    }
}

header("Cache-Control: no-cache, no-store, must-revalidate");
$assetVersion = time();
?>
<!DOCTYPE html>
<html lang="pt-BR" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no, viewport-fit=cover">
    <title>Free PDF — Studio de Edição e Assinatura Visual</title>
    <meta name="description" content="Free PDF Web App — Edição visual, assinatura por imagem, marca d'água e manipulação de PDF no navegador.">
    <link rel="icon" type="image/png" sizes="32x32" href="/favicon-32x32.png?v=20261120-2">
    <link rel="icon" type="image/x-icon" href="/favicon.ico?v=20261120-2">
    <link rel="manifest" href="manifest.json">
    <script>window.tailwind = { config: { corePlugins: { preflight: true } } };</script>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@700&family=Inter:wght@300;400;500;600;700;800&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet">
    
    <!-- PDF-Lib Engine & PDF.js da Mozilla -->
    <script src="https://unpkg.com/pdf-lib@1.17.1/dist/pdf-lib.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.min.js"></script>

    <!-- FontAwesome Oficial -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <!-- Google Identity Services (OAuth 2.0 Oficial 4U) -->
    <script src="https://accounts.google.com/gsi/client" async defer></script>
    <!-- Módulo de Autenticação Google & Gestão de Créditos 4U -->
    <script src="js/google-auth.js?v=<?= $assetVersion ?>"></script>
    <script src="../js/office-cloud.js?v=<?= $assetVersion ?>"></script>
    <script src="../word/js/docx.umd.js?v=<?= $assetVersion ?>"></script>
    <script src="js/pdf-toolkit.js?v=<?= $assetVersion ?>"></script>
    <!-- Módulo Assistente de IA do PDF -->
    <script src="../js/office-local-ai-core.js?v=<?= $assetVersion ?>"></script>
    <script src="js/pdf-local-ai.js?v=<?= $assetVersion ?>"></script>
    <script src="js/pdf-ai-assistant.js?v=<?= $assetVersion ?>"></script>

    <style>
        * { box-sizing: border-box !important; }
        body { font-family: 'Inter', system-ui, -apple-system, sans-serif; background: #070a12; color: #e2e8f0; }
        .mono { font-family: 'JetBrains Mono', monospace; }
        .script-font { font-family: 'Dancing Script', cursive; }
        
        /* FREE PDF EXACT COLOR PALETTE & LAYOUT TOKENS */
        .stirling-sidebar { background: #0b0f19; border-right: 1px solid #1e293b; transition: width 0.3s cubic-bezier(0.4, 0, 0.2, 1); }
        .stirling-header { background: #0f172a; border-bottom: 1px solid #1e293b; }
        .stirling-right-panel { background: #0b0f19; border-left: 1px solid #1e293b; transition: all 0.3s; }
        
        .stirling-tool-btn {
            background: #1e293b/60;
            color: #cbd5e1;
            padding: 6px 12px;
            border-radius: 8px;
            font-weight: 600;
            font-size: 12px;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            border: 1px solid rgba(255,255,255,0.05);
            transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
            white-space: nowrap;
        }
        .stirling-tool-btn:hover { background: #334155; color: #ffffff; border-color: rgba(255,255,255,0.15); transform: translateY(-1px); }
        .stirling-tool-btn.active { background: #2563eb; color: #ffffff; border-color: #3b82f6; box-shadow: 0 4px 12px rgba(37,99,235,0.3); }

        .stirling-tab-btn {
            background: #1e293b; color: #94a3b8; border-radius: 6px; font-weight: 600; font-size: 11px; padding: 6px 12px; transition: all 0.2s;
        }
        .stirling-tab-btn.active { background: #2563eb; color: #ffffff; }

        /* Canvas & PDF Placement Layer */
        .pdf-page-container { position: relative; display: inline-block; margin-bottom: 24px; box-shadow: 0 25px 50px -12px rgba(0,0,0,0.7); border-radius: 4px; overflow: hidden; background: white; transition: filter 0.3s ease; }
        .pdf-text-layer { position: absolute; left: 0; top: 0; right: 0; bottom: 0; overflow: hidden; pointer-events: none; }
        .pdf-drawing-canvas { position: absolute; left: 0; top: 0; right: 0; bottom: 0; z-index: 20; pointer-events: none; }

        .pdf-text-item {
            position: absolute;
            color: transparent;
            cursor: default;
            white-space: pre;
            transform-origin: 0% 0%;
            border-radius: 2px;
        }
        
        /* EDICAO ATIVA (ENQUANTO DIGITA) */
        .pdf-text-item.editing {
            outline: 2px solid #2563eb !important;
            background: #ffffff !important;
            color: #000000 !important;
            z-index: 50 !important;
            padding: 0 4px !important;
            font-weight: bold !important;
            box-shadow: 0 4px 12px rgba(0,0,0,0.3) !important;
        }

        /* TEXTO EDITADO */
        .pdf-text-item.permanently-edited {
            color: transparent !important;
            background: transparent !important;
            z-index: 40 !important;
            outline: none !important;
            border: none !important;
            box-shadow: none !important;
        }

        /* MARCA-TEXTO AMARELO 100% NITIDO */
        .pdf-text-item.highlighted {
            background: rgba(250, 204, 21, 0.45) !important;
            color: transparent !important;
            z-index: 45 !important;
            border-radius: 2px;
        }

        /* CAMADA E RETÂNGULOS DE DESTAQUE DA PESQUISA (EXATO E SUB-PIXEL) */
        .pdf-search-layer {
            position: absolute;
            left: 0;
            top: 0;
            right: 0;
            bottom: 0;
            pointer-events: none;
            z-index: 25;
            overflow: hidden;
        }

        .pdf-search-highlight-box {
            position: absolute;
            pointer-events: none;
            background: rgba(244, 63, 94, 0.42);
            outline: 2px solid rgba(244, 63, 94, 0.90);
            outline-offset: 1px;
            border-radius: 3px;
            box-shadow: 0 0 8px rgba(244, 63, 94, 0.40);
            transition: background 0.15s ease, outline-color 0.15s ease, box-shadow 0.15s ease;
        }

        .pdf-search-highlight-box.current-match {
            background: rgba(244, 63, 94, 0.72) !important;
            outline: 2px solid #e11d48 !important;
            box-shadow: 0 0 14px rgba(225, 29, 72, 0.85) !important;
        }

        .pdf-text-item.search-match {
            background: rgba(244, 63, 94, 0.40) !important;
            color: transparent !important;
            outline: 2px solid rgba(244, 63, 94, 0.85) !important;
            outline-offset: 1px;
            z-index: 48 !important;
            border-radius: 2px;
        }

        /* CAIXA DE TEXTO LIVRE INSERIDA NA PÁGINA (T+) */
        .pdf-custom-text-box {
            position: absolute;
            border: 1px dashed #2563eb;
            background: rgba(255, 255, 255, 0.95);
            color: #000000;
            padding: 4px 8px;
            border-radius: 4px;
            cursor: move;
            z-index: 60;
            box-shadow: 0 4px 10px rgba(0,0,0,0.15);
            user-select: none;
            display: flex;
            align-items: center;
            gap: 6px;
        }
        .pdf-custom-text-box [contenteditable="true"] {
            outline: none;
            cursor: text;
            min-width: 60px;
            font-weight: bold;
        }

        /* MODO ESCURO NATIVO NO CANVAS DO PDF */
        .pdf-dark-mode-active .pdf-page-container canvas:not(.pdf-drawing-canvas) {
            filter: invert(0.92) hue-rotate(180deg) !important;
        }

        /* EXIBIÇÃO EM GRADE DE PÁGINAS PERFEITA (PAGE GRID THUMBNAILS) */
        .page-grid-mode #pdfPagesContainer {
            display: flex !important;
            flex-wrap: wrap !important;
            justify-content: center !important;
            gap: 24px !important;
            width: 100% !important;
            padding: 24px !important;
        }
        .page-grid-mode .pdf-page-container {
            width: 220px !important;
            height: 300px !important;
            max-width: 220px !important;
            max-height: 300px !important;
            margin-bottom: 0 !important;
            cursor: pointer !important;
            border: 2px solid #334155 !important;
            border-radius: 8px !important;
            transition: all 0.25s ease !important;
            position: relative !important;
            overflow: hidden !important;
            background: #ffffff !important;
            box-shadow: 0 10px 25px rgba(0,0,0,0.5) !important;
        }
        .page-grid-mode .pdf-page-container:hover {
            border-color: #2563eb !important;
            transform: translateY(-4px) scale(1.04) !important;
            box-shadow: 0 15px 30px rgba(37, 99, 235, 0.4) !important;
        }
        .page-grid-mode .pdf-page-container canvas {
            width: 100% !important;
            height: 100% !important;
            object-fit: contain !important;
            pointer-events: none !important;
        }
        .page-grid-mode .pdf-page-container .pdf-text-layer {
            display: none !important;
        }

        /* Movable Signature Overlay Handle */
        .signature-overlay-box {
            position: absolute;
            border: 2px solid #3b82f6;
            background: transparent;
            cursor: move;
            z-index: 60;
            user-select: none;
        }
        .signature-handle {
            position: absolute;
            width: 10px;
            height: 10px;
            background: #3b82f6;
            border-radius: 50%;
        }
        .handle-tl { top: -5px; left: -5px; cursor: nwse-resize; }
        .handle-tr { top: -5px; right: -5px; cursor: nesw-resize; }
        .handle-bl { bottom: -5px; left: -5px; cursor: nesw-resize; }
        .handle-br { bottom: -5px; right: -5px; cursor: nwse-resize; }
        
        .signature-action-bar {
            position: absolute;
            bottom: -36px;
            left: 50%;
            transform: translateX(-50%);
            background: #0f172a;
            border: 1px solid #334155;
            border-radius: 8px;
            padding: 4px 8px;
            display: flex;
            gap: 8px;
            box-shadow: 0 10px 15px -3px rgba(0,0,0,0.5);
        }

        /* Ocultação de barra de rolagem horizontal indesejada */
        .no-scrollbar {
            -ms-overflow-style: none !important;
            scrollbar-width: none !important;
        }
        .no-scrollbar::-webkit-scrollbar {
            display: none !important;
            width: 0 !important;
            height: 0 !important;
        }

        .pan-grab { cursor: grab !important; }
        .pan-grabbing { cursor: grabbing !important; }

        /* MODOS DE INTERAÇÃO DO WORKSPACE */
        #pdfWorkspaceCanvas.mode-pan {
            cursor: grab !important;
        }
        #pdfWorkspaceCanvas.mode-pan.pan-grabbing,
        #pdfWorkspaceCanvas.mode-pan.pan-grabbing * {
            cursor: grabbing !important;
            user-select: none !important;
        }
        #pdfWorkspaceCanvas.mode-pan .pdf-page-container {
            cursor: grab !important;
        }
        #pdfWorkspaceCanvas.mode-pan .pdf-drawing-canvas {
            pointer-events: none !important;
            cursor: grab !important;
        }
        #pdfWorkspaceCanvas.mode-pan .pdf-text-layer {
            pointer-events: none !important;
            user-select: none !important;
            cursor: grab !important;
        }
        #pdfWorkspaceCanvas.mode-pan .pdf-text-item {
            pointer-events: none !important;
            cursor: grab !important;
        }

        /* MODO EDITAR TEXTO NATIVO */
        #pdfWorkspaceCanvas.mode-edit .pdf-drawing-canvas {
            pointer-events: none !important;
            z-index: 10 !important;
        }
        #pdfWorkspaceCanvas.mode-edit .pdf-text-layer {
            pointer-events: auto !important;
            z-index: 35 !important;
        }
        #pdfWorkspaceCanvas.mode-edit .pdf-text-item {
            pointer-events: auto !important;
            cursor: text !important;
        }
        #pdfWorkspaceCanvas.mode-edit .pdf-text-item:hover {
            outline: 2px dashed #2563eb !important;
            background: rgba(37, 99, 235, 0.22) !important;
            cursor: text !important;
        }

        /* MODO MARCA-TEXTO TRANSPARENTE */
        #pdfWorkspaceCanvas.mode-highlight .pdf-drawing-canvas {
            pointer-events: auto !important;
            z-index: 25 !important;
            cursor: crosshair !important;
        }
        #pdfWorkspaceCanvas.mode-highlight .pdf-text-layer {
            pointer-events: none !important;
            z-index: 10 !important;
        }

        /* MODO DESENHO LIVRE E FORMAS GEOMÉTRICAS (LATERAL) */
        #pdfWorkspaceCanvas.mode-draw .pdf-drawing-canvas {
            pointer-events: auto !important;
            z-index: 25 !important;
            cursor: crosshair !important;
        }
        #pdfWorkspaceCanvas.mode-draw .pdf-text-layer {
            pointer-events: none !important;
            z-index: 10 !important;
        }

        /* RECOLHIMENTO DA BARRA LATERAL (SIDEBAR COLLAPSED) */
        .sidebar-collapsed { width: 4.5rem !important; }
        .sidebar-collapsed .sidebar-text { display: none !important; }
        .sidebar-collapsed .sidebar-full-only { display: none !important; }
        .sidebar-collapsed .sidebar-icon-only { justify-content: center !important; padding-left: 0 !important; padding-right: 0 !important; }
        .sidebar-collapsed .sidebar-drawing-toolbar { flex-direction: column !important; gap: 6px !important; padding: 8px 4px !important; }

        /* BARRINHA DE EDIÇÃO LATERAL SOLICITADA */
        .sidebar-drawing-toolbar {
            background: #111827;
            border: 1px solid #374151;
            border-radius: 12px;
            padding: 4px 6px;
            display: flex;
            align-items: center;
            justify-content: space-around;
            box-shadow: 0 4px 12px rgba(0,0,0,0.4);
        }
        .side-tool-btn {
            padding: 5px 7px;
            border-radius: 8px;
            color: #9ca3af;
            font-size: 13px;
            transition: all 0.2s;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .side-tool-btn:hover { color: #ffffff; background: #1f2937; }
        .side-tool-btn.active { color: #ffffff; background: #2563eb; box-shadow: 0 2px 8px rgba(37,99,235,0.4); }
    </style>
</head>
<body class="h-screen flex flex-col overflow-hidden select-none">

    <div class="flex-1 flex overflow-hidden">

        <!-- 1. LEFT SIDEBAR (DARK GLASS FREE PDF PANEL - RECOLHÍVEL + BARRINHA DE EDIÇÃO ANOTAÇÕES) -->
        <aside id="mainLeftSidebar" class="w-64 stirling-sidebar flex flex-col justify-between p-4 z-40 text-xs">
            <div class="space-y-4">
                <!-- Brand Header -->
                <div class="flex items-center gap-3 select-none py-1">
                    <button onclick="toggleLeftSidebar()" title="Recolher / Expandir Menu Lateral" class="text-gray-400 hover:text-white text-xl font-bold p-1 rounded-lg hover:bg-gray-800 transition-all">≡</button>
                    <div class="flex items-center gap-2.5 sidebar-text">
                        <div class="relative w-8 h-8 rounded-xl bg-gradient-to-tr from-blue-600 via-indigo-600 to-cyan-500 p-0.5 shadow-lg shadow-blue-500/25 flex items-center justify-center">
                            <div class="w-full h-full bg-[#0b0f19] rounded-[10px] flex items-center justify-center relative overflow-hidden">
                                <div class="absolute -top-2 -right-2 w-5 h-5 bg-blue-500/30 rounded-full blur-xs"></div>
                                <svg class="w-4 h-4 text-blue-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                </svg>
                            </div>
                        </div>
                        <div class="flex flex-col">
                            <span class="font-extrabold text-base tracking-tight text-white leading-none">Free <span class="text-transparent bg-clip-text bg-gradient-to-r from-blue-400 to-indigo-400">PDF</span></span>
                            <span class="text-[9px] text-blue-400/80 font-bold tracking-widest uppercase mt-0.5">STUDIO</span>
                        </div>
                    </div>
                </div>

                <!-- Botão Voltar ao OfficeClone® no Menu Lateral -->
                <a href="../index.php" title="Voltar ao OfficeClone®" class="w-full flex items-center gap-2 px-3 py-2 bg-blue-600/20 hover:bg-blue-600 border border-blue-500/40 text-blue-300 hover:text-white rounded-xl font-bold text-xs transition-all shadow-sm sidebar-icon-only">
                    <span class="text-sm">←</span>
                    <span class="sidebar-text">OfficeClone®</span>
                </a>

                <!-- Navigation Items BILINGUE -->
                <div class="space-y-1">
                    <button onclick="toggleSearchInput()" title="Pesquisar" class="w-full flex items-center gap-2.5 px-3 py-2 text-gray-300 hover:bg-gray-800/80 rounded-xl text-left font-medium transition-all sidebar-icon-only">
                        <span class="text-base">🔍</span> <span class="sidebar-text" data-i18n="search">Pesquisar</span>
                    </button>
                    <label title="Abrir do computador" class="w-full flex items-center gap-2.5 px-3 py-2 text-gray-300 hover:bg-gray-800/80 rounded-xl text-left font-medium cursor-pointer transition-all sidebar-icon-only">
                        <span class="text-base">📂</span> <span class="sidebar-text" data-i18n="openComputer">Abrir do computador</span>
                        <input type="file" id="sidebarPdfInput" accept=".pdf,.txt" multiple class="hidden" onchange="handleNativePdfUpload(event)">
                    </label>
                    <button onclick="openGoogleDriveImportModal()" title="Google Drive" class="w-full flex items-center gap-2.5 px-3 py-2 text-gray-300 hover:bg-gray-800/80 rounded-xl text-left font-medium transition-all sidebar-icon-only">
                        <span class="text-base">☁️</span> <span class="sidebar-text">Google Drive</span>
                    </button>
                    <button onclick="PdfAiAssistant.openModal()" title="Assistente IA (Resumir, Perguntar, Explicar)" class="w-full flex items-center gap-2.5 px-3 py-2 text-purple-300 hover:text-white bg-purple-900/25 hover:bg-purple-800/40 border border-purple-500/30 rounded-xl text-left font-semibold transition-all sidebar-icon-only">
                        <span class="text-base">✨</span> <span class="sidebar-text" data-i18n="aiAssistant">Assistente IA</span>
                    </button>
                </div>

                <!-- BARRINHA DE EDIÇÃO LATERAL DA IMAGEM DO USUÁRIO (RABISCO, RETA, SETA, QUADRADO, MARCA-TEXTO TRANSPARENTE MULTIPLY, 4 CORES PRIMÁRIAS, DESFAZER) -->
                <div class="pt-2">
                    <div class="sidebar-drawing-toolbar relative">
                        <!-- 1. RABISCO LIVRE (PEN) -->
                        <button onclick="setSideDrawTool('draw-free')" id="sidetool-draw-free" class="side-tool-btn" title="Rabisco Livre">✏️</button>
                        <!-- 2. RETA -->
                        <button onclick="setSideDrawTool('draw-line')" id="sidetool-draw-line" class="side-tool-btn" title="Reta">📏</button>
                        <!-- 3. SETA -->
                        <button onclick="setSideDrawTool('draw-arrow')" id="sidetool-draw-arrow" class="side-tool-btn" title="Seta">↗️</button>
                        <!-- 4. QUADRADO -->
                        <button onclick="setSideDrawTool('draw-box')" id="sidetool-draw-box" class="side-tool-btn" title="Quadrado / Retângulo">⬜</button>
                        <!-- 5. CANETA MARCA-TEXTO (TRANSPARÊNCIA E MESCLAGEM MULTIPLY REAL) -->
                        <button onclick="setSideDrawTool('draw-highlight')" id="sidetool-draw-highlight" class="side-tool-btn" title="Caneta Marca-Texto Transparente">🖍️</button>
                        
                        <!-- 6. SELETOR DE COR (POP-UP COM 4 CORES PRIMÁRIAS) -->
                        <div class="relative inline-block">
                            <button onclick="toggleSideColorPicker()" id="sideColorPickerBtn" class="side-tool-btn p-1" title="Escolher Cor">
                                <span id="sideActiveColorIndicator" class="w-3.5 h-3.5 rounded-full bg-red-500 inline-block border border-white/50"></span>
                            </button>
                            <div id="sideColorPickerMenu" class="hidden absolute top-full left-0 mt-2 w-32 bg-gray-900 border border-gray-700 rounded-xl p-2 shadow-2xl z-50 flex justify-between items-center">
                                <button onclick="setSideDrawColor('#ef4444')" class="w-5 h-5 rounded-full bg-red-500 border border-white/30 hover:scale-125 transition-transform" title="Vermelho"></button>
                                <button onclick="setSideDrawColor('#3b82f6')" class="w-5 h-5 rounded-full bg-blue-500 border border-white/30 hover:scale-125 transition-transform" title="Azul"></button>
                                <button onclick="setSideDrawColor('#22c55e')" class="w-5 h-5 rounded-full bg-green-500 border border-white/30 hover:scale-125 transition-transform" title="Verde"></button>
                                <button onclick="setSideDrawColor('#eab308')" class="w-5 h-5 rounded-full bg-yellow-500 border border-white/30 hover:scale-125 transition-transform" title="Amarelo"></button>
                            </div>
                        </div>

                        <!-- 7. BOTÃO DESFAZER (PASSO A PASSO HISTÓRICO DE DESENHOS) -->
                        <button onclick="undoSideDrawingStep()" class="side-tool-btn text-red-400 hover:text-red-300" title="Desfazer Anotação Passo a Passo">↩️</button>
                    </div>
                </div>

                <!-- Recent Files Section (MULTIDOCUMENTOS ATIVOS) -->
                <div class="pt-3 border-t border-gray-800/80 sidebar-full-only">
                    <div class="flex justify-between items-center mb-2.5 text-gray-400 font-bold tracking-wider text-[10px] uppercase">
                        <span data-i18n="activeFiles">ARQUIVOS ATIVOS</span>
                        <button onclick="document.getElementById('sidebarPdfInput').click()" class="hover:text-white font-extrabold text-sm" title="Adicionar documento">+</button>
                    </div>
                    <div id="sidebarFilesListContainer" class="space-y-2 max-h-56 overflow-y-auto pr-1">
                        <!-- Itens dinâmicos gerados via JS -->
                    </div>
                </div>
            </div>

            <!-- Rodapé da Barra Lateral -->
            <div class="pt-3 border-t border-gray-800/80 flex flex-col gap-2 text-xs text-gray-400">
                <!-- Links Institucionais Obrigatórios (Privacidade, Termos e Suporte) -->
                <div class="flex items-center justify-between text-[11px] text-gray-400 sidebar-text px-1">
                    <a href="../privacidade.php" target="_blank" class="hover:text-blue-400 transition-colors" data-i18n="privacy">Privacidade</a>
                    <span>•</span>
                    <a href="../termos.php" target="_blank" class="hover:text-blue-400 transition-colors" data-i18n="terms">Termos</a>
                    <span>•</span>
                    <a href="../suporte.php" target="_blank" class="hover:text-blue-400 transition-colors" data-i18n="support">Suporte</a>
                </div>
                <div class="flex items-center justify-between text-xs pt-1">
                    <div class="flex items-center gap-2">
                        <span class="w-2 h-2 rounded-full bg-green-500 animate-pulse"></span>
                        <span class="font-semibold text-gray-300 sidebar-text">Free PDF v2.0</span>
                    </div>
                </div>
            </div>
        </aside>

        <!-- 2. MAIN CENTER WORKSPACE -->
        <main class="flex-1 flex flex-col overflow-hidden relative">

            <!-- Stirling Top Header & Canvas Toolbar -->
            <header class="stirling-header px-3 h-14 flex items-center justify-between text-xs select-none gap-2 z-30">
                
                <!-- Left Navigation, Language Switcher & Brand -->
                <div class="flex items-center gap-1.5 flex-shrink-0">
                    <a href="../index.php" title="Voltar ao OfficeClone®" class="px-2.5 py-1.5 bg-blue-600 hover:bg-blue-500 text-white font-bold text-xs rounded-lg shadow-md flex items-center gap-1.5 transition-all mr-1 border border-blue-400/30">
                        <span>←</span> <span>OfficeClone®</span>
                    </a>
                    <button class="hidden sm:inline-block px-2.5 py-1.5 bg-blue-600 text-white font-bold rounded-lg shadow-sm" data-i18n="viewer">Visualizador</button>

                    <!-- Seletor de Dois Botões de Idioma (PT e EN) Lado a Lado -->
                    <div class="inline-flex items-center p-0.5 rounded-xl bg-gray-900/90 border border-gray-700/80 shadow-inner">
                        <button id="btnLangPt" onclick="setAppLanguage('pt')" 
                                class="px-2.5 py-1 rounded-lg text-xs font-bold transition-all flex items-center gap-1 cursor-pointer" 
                                title="Mudar para Português">
                            <span>🇧🇷</span> <span>PT</span>
                        </button>
                        <button id="btnLangEn" onclick="setAppLanguage('en')" 
                                class="px-2.5 py-1 rounded-lg text-xs font-bold transition-all flex items-center gap-1 cursor-pointer" 
                                title="Switch to English">
                            <span>🇺🇸</span> <span>EN</span>
                        </button>
                    </div>

                    <!-- BARRA DE PESQUISA REAL INTEGRADA (SEARCH) -->
                    <div id="topSearchContainer" class="hidden items-center bg-gray-900 border border-blue-500/60 rounded-lg px-2 py-1 gap-1 shadow-lg">
                        <span class="text-xs text-blue-400">🔍</span>
                        <input type="text" id="pdfSearchInput" oninput="searchInPdfDocument(this.value)" placeholder="Pesquisar texto no PDF..." data-i18n-ph="searchPlaceholder" class="bg-transparent text-white text-xs focus:outline-none w-36">
                        <span id="pdfSearchCount" class="text-[11px] text-gray-400 font-mono select-none px-1"></span>
                        <button onclick="prevSearchMatch()" title="Anterior (Shift+Enter)" class="text-gray-400 hover:text-white text-xs px-1">▲</button>
                        <button onclick="nextSearchMatch()" title="Próximo (Enter)" class="text-gray-400 hover:text-white text-xs px-1">▼</button>
                        <button onclick="toggleSearchInput()" title="Fechar (Esc)" class="text-gray-400 hover:text-white text-xs font-bold px-1 ml-0.5">✕</button>
                    </div>
                </div>

                <!-- Center Canvas Toolbar -->
                <div class="flex items-center gap-1 bg-gray-900/90 border border-gray-800 p-1 rounded-xl shadow-xl overflow-x-auto max-w-full flex-shrink no-scrollbar">
                    <button title="Pan Tool (Arraste o documento)" onclick="activateTool('pan')" id="tool-pan" class="stirling-tool-btn active">✋ <span data-i18n="hand">Hand</span></button>
                    <button title="Editar Texto Nativo" onclick="activateTool('edit')" id="tool-edit" class="stirling-tool-btn">✏️ <span data-i18n="edit">Edit</span></button>
                    <button title="Rotate Page" onclick="rotateCurrentPdfPage()" class="stirling-tool-btn">🔄 <span data-i18n="rotate">Rotate</span></button>
                    <button title="Highlight / Marca-Texto Amarelo" onclick="activateHighlightTool()" id="tool-highlight" class="stirling-tool-btn">🔲 <span data-i18n="highlight">Highlight</span></button>
                    <button title="Adicionar Nota Adesiva" onclick="addStickyNoteToPdf()" id="tool-note" class="stirling-tool-btn">📝 <span data-i18n="note">Note</span></button>
                    <button title="Inserir Carimbo (Personalizável)" onclick="addStampToPdf()" id="tool-stamp" class="stirling-tool-btn">✉️ <span data-i18n="stamp">Stamp</span></button>
                    
                    <span class="w-px h-5 bg-gray-800 mx-0.5"></span>

                    <!-- ASSINATURA DIGITAL (SIGN) -->
                    <button title="Assinatura Visual por Imagem (não criptográfica)" onclick="openRightSignPanel()" id="tool-sign" class="stirling-tool-btn bg-blue-600/20 text-blue-400 hover:bg-blue-600 hover:text-white border border-blue-500/30">
                        🖊️ <span data-i18n="sign">Sign</span>
                    </button>
                    
                    <!-- INSERIR TEXTO LIVRE (TEXT) -->
                    <button title="Inserir Texto Livre na Página (Text)" onclick="addCustomTextToPage()" id="tool-addtext" class="stirling-tool-btn bg-emerald-600/20 text-emerald-400 hover:bg-emerald-600 hover:text-white border border-emerald-500/30">
                        T+ <span data-i18n="text">Text</span>
                    </button>
                </div>

                <!-- Right Action Buttons & Google Auth (SEMPRE VISÍVEIS) -->
                <div class="flex items-center gap-1.5 flex-shrink-0">
                    <button title="Pesquisar no PDF" onclick="toggleSearchInput()" class="hidden lg:flex stirling-tool-btn">🔍 <span data-i18n="search">Search</span></button>
                    <button title="Print" onclick="window.print()" class="hidden md:flex stirling-tool-btn">🖨️ <span data-i18n="print">Print</span></button>
                    <button title="Ferramentas PDF Pro (Mesclar, Dividir, Comprimir, AcroForm, Converter)" onclick="PdfToolkit.openModal('merge')" class="px-2.5 py-1.5 bg-slate-800 hover:bg-slate-700 text-emerald-300 font-bold rounded-xl border border-emerald-500/40 flex items-center gap-1.5 text-xs flex-shrink-0 cursor-pointer">
                        <span>🛠️</span> <span class="hidden sm:inline">Toolkit Pro</span>
                    </button>
                    <button title="OfficeCloud" onclick="PdfToolkit.openCloudManager()" class="px-2.5 py-1.5 bg-sky-700 hover:bg-sky-600 text-white font-bold rounded-xl flex items-center gap-1 text-xs flex-shrink-0 cursor-pointer">
                        <i class="fa-solid fa-cloud"></i> <span class="hidden lg:inline">Nuvem</span>
                    </button>
                    <!-- BOTÃO ASSISTENTE IA (DESTAQUE NO CABEÇALHO) -->
                    <button title="Assistente de Inteligência Artificial do PDF" onclick="PdfAiAssistant.openModal()" class="px-3 py-1.5 bg-gradient-to-r from-purple-600 via-indigo-600 to-blue-600 hover:from-purple-500 hover:to-blue-500 text-white font-bold rounded-xl shadow-lg flex items-center gap-1.5 transition-all text-xs border border-purple-400/40 flex-shrink-0 cursor-pointer">
                        <i class="fa-solid fa-wand-magic-sparkles text-amber-300"></i> <span data-i18n="aiAssistant">Assistente IA</span>
                    </button>
                    <button title="Download PDF" onclick="downloadModifiedNativePdf()" class="text-white font-extrabold bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-500 hover:to-indigo-500 px-3 py-1.5 rounded-xl shadow-lg flex items-center gap-1.5 transition-all text-xs border border-blue-400/30 flex-shrink-0">
                        📥 <span class="hidden sm:inline" data-i18n="downloadPdf">Download PDF</span><span class="sm:hidden">PDF</span>
                    </button>
                    <!-- Google OAuth & 4U Credits Container (DESTAQUE PERMANENTE) -->
                    <div id="googleAuthContainer" class="flex items-center ml-1 flex-shrink-0"></div>
                </div>
            </header>

            <!-- Center Canvas View Area -->
            <div id="pdfWorkspaceCanvas" class="flex-1 bg-[#090d16] p-6 overflow-auto flex justify-center relative pan-grab">
                <div id="pdfViewerCanvasContainer" class="flex flex-col items-center w-full">
                    <!-- Default State or Rendered PDF Canvas -->
                    <div id="pdfPlaceholder" class="text-center py-24 text-gray-400 select-none">
                        <div class="text-6xl mb-4">📄</div>
                        <h2 class="text-2xl font-bold text-white mb-2" data-i18n="placeholderTitle">Free PDF Studio</h2>
                        <p class="text-sm text-gray-400 max-w-md mx-auto mb-6" data-i18n="placeholderDesc">Carregue um arquivo PDF para utilizar as ferramentas de assinatura visual por imagem, edição de texto e conversão!</p>
                        <div class="flex items-center justify-center gap-3 flex-wrap">
                            <label class="px-5 py-2.5 bg-blue-600 hover:bg-blue-500 text-white font-bold rounded-xl cursor-pointer shadow-xl inline-flex items-center gap-2">
                                📂 <span data-i18n="openFromCompBtn">Open from computer</span>
                                <input type="file" accept=".pdf,.txt" multiple class="hidden" onchange="handleNativePdfUpload(event)">
                            </label>
                            <button onclick="PdfAiAssistant.openModal()" class="px-5 py-2.5 bg-gradient-to-r from-purple-600 to-indigo-600 hover:from-purple-500 hover:to-indigo-500 text-white font-bold rounded-xl shadow-xl inline-flex items-center gap-2 cursor-pointer border border-purple-400/40">
                                ✨ <span data-i18n="aiAssistantPrompt">Resumir & Analisar c/ IA</span>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Bottom Floating Control Bar -->
                <div class="absolute bottom-6 left-1/2 transform -translate-x-1/2 bg-gray-900/90 border border-gray-800 px-4 py-2 rounded-xl shadow-2xl flex items-center gap-4 text-xs select-none z-40">
                    <div class="flex items-center gap-2 text-gray-400">
                        <button onclick="prevPdfPage()" class="hover:text-white font-bold">|&lt;</button>
                        <button onclick="prevPdfPage()" class="hover:text-white font-bold">&lt;</button>
                        <span id="pdfPageIndicator" class="font-bold text-white mx-1">1 / 1</span>
                        <button onclick="nextPdfPage()" class="hover:text-white font-bold">&gt;</button>
                        <button onclick="nextPdfPage()" class="hover:text-white font-bold">&gt;|</button>
                    </div>
                    <span class="text-gray-700">|</span>
                    <!-- BOTÃO 1: PAGE GRID (GRADE DE PÁGINAS) -->
                    <button title="Grade de Páginas (Page Grid)" onclick="togglePdfPageGrid()" id="btn-page-grid" class="text-gray-400 hover:text-white">📑</button>
                    <!-- BOTÃO 2: DARK MODE (MODO ESCURO DO DOCUMENTO) -->
                    <button title="Modo Escuro do Documento (Dark Mode)" onclick="togglePdfDarkMode()" id="btn-dark-mode" class="text-gray-400 hover:text-white">🌙</button>
                    <span class="text-gray-700">|</span>
                    <div class="flex items-center gap-2 text-gray-400">
                        <button onclick="zoomOutPdf()" class="hover:text-white font-bold">🔍-</button>
                        <span id="pdfZoomVal" class="font-bold text-white">67%</span>
                        <button onclick="zoomInPdf()" class="hover:text-white font-bold">🔍+</button>
                    </div>
                </div>
            </div>

            <!-- Floating AI Assistant Button (FAB) -->
            <button onclick="PdfAiAssistant.openModal()" title="Assistente IA do PDF" class="fixed bottom-6 right-6 z-40 bg-gradient-to-r from-purple-600 via-indigo-600 to-blue-600 hover:from-purple-500 hover:to-blue-500 text-white font-bold px-4 py-3 rounded-full shadow-2xl flex items-center gap-2.5 border border-purple-300/40 hover:scale-105 transition-all text-xs sm:text-sm cursor-pointer">
                <i class="fa-solid fa-wand-magic-sparkles text-amber-300 text-base"></i>
                <span class="font-bold" data-i18n="aiAssistant">Assistente IA</span>
            </button>
        </main>

        <!-- 3. RIGHT SIDEBAR (SIGN & CONFIGURE SIGNATURE PANEL) -->
        <aside id="rightSignPanel" class="hidden w-80 stirling-right-panel flex flex-col p-4 text-xs select-none">
            <!-- Header -->
            <div class="flex justify-between items-center pb-3 border-b border-gray-800 mb-4">
                <h3 class="font-extrabold text-sm text-white flex items-center gap-2">
                    <span>🖊️</span> <span data-i18n="signPanelTitle">Assinatura Visual (Imagem)</span>
                </h3>
                <div class="flex items-center gap-2">
                    <button onclick="showToast('🔍 Buscar assinaturas')" class="text-gray-400 hover:text-white">🔍</button>
                    <button onclick="closeRightSignPanel()" class="text-gray-400 hover:text-white">✕</button>
                </div>
            </div>

            <!-- Step 1: Files -->
            <div class="mb-5 space-y-2">
                <div class="font-bold text-gray-300 text-xs flex items-center gap-1.5">
                    <span class="w-4 h-4 rounded-full bg-gray-800 flex items-center justify-center text-[10px] text-gray-400">1</span>
                    <span>Files</span>
                </div>
                <div id="signFileList" class="p-2.5 rounded-lg bg-gray-900 border border-gray-800 text-gray-300 font-mono text-[11px] truncate flex items-center gap-1.5">
                    <span class="text-green-400 font-bold">✓</span>
                    <span id="signFileNameLabel" class="truncate">Nenhum arquivo ativo</span>
                </div>
            </div>

            <!-- Step 2: Configure Signature -->
            <div class="mb-5 space-y-3">
                <div class="font-bold text-gray-300 text-xs flex items-center gap-1.5">
                    <span class="w-4 h-4 rounded-full bg-gray-800 flex items-center justify-center text-[10px] text-gray-400">2</span>
                    <span data-i18n="configureSignature">Configure Signature</span>
                </div>
                <p class="text-[11px] text-gray-400" data-i18n="chooseSigType">Choose how you want to create the signature</p>

                <!-- Signature Tabs (Canvas, Image, Text, Saved) -->
                <div class="flex gap-1 bg-gray-950 p-1 rounded-lg border border-gray-800">
                    <button onclick="switchSigTab('canvas')" id="sigtab-canvas" class="stirling-tab-btn active flex-1">Canvas</button>
                    <button onclick="switchSigTab('image')" id="sigtab-image" class="stirling-tab-btn flex-1">Image</button>
                    <button onclick="switchSigTab('text')" id="sigtab-text" class="stirling-tab-btn flex-1">Text</button>
                    <button onclick="switchSigTab('saved')" id="sigtab-saved" class="stirling-tab-btn flex-1" data-i18n="savedSigs">Saved</button>
                </div>

                <!-- TAB 1: Canvas Drawing Box -->
                <div id="sigbody-canvas" class="space-y-2">
                    <div class="text-[11px] font-semibold text-gray-300" data-i18n="drawSig">Draw your signature</div>
                    <div class="bg-white rounded-xl p-2 border border-gray-700 relative flex flex-col items-center">
                        <canvas id="signatureCanvas" width="260" height="110" class="cursor-crosshair bg-white w-full h-[110px]"></canvas>
                        <span class="text-[10px] text-gray-400 absolute bottom-1 pointer-events-none">Click to open the drawing canvas</span>
                    </div>
                    <div class="flex justify-between items-center pt-1">
                        <button onclick="clearSignatureCanvas()" class="text-gray-400 hover:text-white text-[11px]" data-i18n="clearCanvas">Clear Canvas</button>
                        <button onclick="saveAndPlaceSignature()" class="px-4 py-1.5 bg-blue-600 hover:bg-blue-500 text-white font-bold rounded-lg shadow-md flex items-center gap-1">
                            <span>👤</span> <span data-i18n="saveSig">Save Signature</span>
                        </button>
                    </div>
                </div>

                <!-- TAB 2: Image File Upload -->
                <div id="sigbody-image" class="space-y-3 hidden">
                    <div class="text-[11px] font-semibold text-gray-300" data-i18n="uploadSigImg">Upload signature image (.png / .jpg)</div>
                    <label class="w-full py-8 border-2 border-dashed border-gray-700 hover:border-blue-500 rounded-xl bg-gray-900 flex flex-col items-center justify-center cursor-pointer">
                        <span class="text-2xl mb-1">🖼️</span>
                        <span class="text-xs text-gray-300 font-bold">Escolher Imagem de Assinatura</span>
                        <span class="text-[10px] text-gray-500">PNG transparente recomendado</span>
                        <input type="file" accept="image/*" class="hidden" onchange="handleSignatureImageUpload(event)">
                    </label>
                </div>

                <!-- TAB 3: Text Script Signature Generator -->
                <div id="sigbody-text" class="space-y-3 hidden">
                    <div class="text-[11px] font-semibold text-gray-300" data-i18n="typeYourName">Digite seu nome para assinar</div>
                    <input type="text" id="sigTextInput" oninput="renderTextSignatureOnCanvas(this.value)" placeholder="Digite seu nome (ex: Assinatura)..." class="w-full bg-gray-950 border border-gray-800 rounded-lg p-2 text-xs text-white focus:border-blue-500 focus:outline-none">
                    <div class="bg-white rounded-xl p-3 text-center border border-gray-700 min-h-[70px] flex items-center justify-center">
                        <span id="sigTextPreview" class="script-font text-3xl text-black">Assinatura</span>
                    </div>
                    <button onclick="saveTextSignatureToCanvas()" class="w-full py-2 bg-blue-600 hover:bg-blue-500 text-white rounded-lg shadow-md">
                        Usar Assinatura Digitada
                    </button>
                </div>

                <!-- TAB 4: Saved Signatures List -->
                <div id="sigbody-saved" class="space-y-3 hidden">
                    <div class="text-[11px] font-semibold text-gray-300" data-i18n="savedSigs">Assinaturas Salvas no Navegador</div>
                    <div id="savedSignaturesList" class="space-y-2 max-h-48 overflow-y-auto pr-1">
                        <!-- Lista dinâmica via JS -->
                    </div>
                </div>
            </div>

            <!-- Step 3: Place & save -->
            <div class="space-y-3 pt-3 border-t border-gray-800">
                <div class="font-bold text-gray-300 text-xs" data-i18n="placeAndSave">Place &amp; save</div>
                <p class="text-[11px] text-gray-400" data-i18n="positionSig">Position the signature on your PDF</p>
                
                <div class="flex gap-2">
                    <button onclick="undoPdfAction()" class="flex-1 py-1.5 bg-gray-800 hover:bg-gray-700 text-gray-300 rounded-lg text-xs font-semibold flex items-center justify-center gap-1">
                        <span>↩️</span> <span data-i18n="undo">Undo</span>
                    </button>
                    <button onclick="redoPdfAction()" class="flex-1 py-1.5 bg-gray-800 hover:bg-gray-700 text-gray-300 rounded-lg text-xs font-semibold flex items-center justify-center gap-1">
                        <span>↪️</span> <span data-i18n="redo">Redo</span>
                    </button>
                </div>

                <button onclick="saveAndPlaceSignature()" class="w-full py-2 bg-blue-900/60 border border-blue-700 text-blue-200 font-bold rounded-lg text-xs flex items-center justify-center gap-2">
                    <span>▶️</span> <span data-i18n="resumePlacement">Resume placement</span>
                </button>

                <div id="placementStatusBadge" class="w-full py-2 bg-emerald-950/80 border border-emerald-700 text-emerald-300 font-bold rounded-lg text-xs text-center">
                    Placement paused
                </div>
            </div>
        </aside>

    </div>

    <!-- MODAL DO GOOGLE DRIVE FUNCIONAL -->
    <div id="gdriveImportModal" class="fixed inset-0 bg-black/75 hidden items-center justify-center z-50 p-4 select-text">
        <div class="bg-gray-900 border border-gray-700 rounded-2xl max-w-md w-full p-6 shadow-2xl space-y-4">
            <div class="flex justify-between items-center border-b border-gray-800 pb-3">
                <h3 class="font-bold text-base text-white flex items-center gap-2">
                    <span>☁️</span> <span data-i18n="gdriveTitle">Importar PDF do Google Drive</span>
                </h3>
                <button onclick="closeGoogleDriveImportModal()" class="text-gray-400 hover:text-white font-bold">✕</button>
            </div>
            
            <p class="text-xs text-gray-400" data-i18n="gdriveDesc">Cole o link público de compartilhamento do arquivo PDF no Google Drive:</p>

            <div>
                <input type="text" id="gdriveUrlInput" placeholder="https://drive.google.com/file/d/..." class="w-full bg-gray-950 border border-gray-800 rounded-xl p-3 text-xs text-white focus:border-blue-500 focus:outline-none">
            </div>

            <div class="flex justify-end gap-2 pt-2">
                <button onclick="closeGoogleDriveImportModal()" class="px-4 py-2 bg-gray-800 hover:bg-gray-700 text-gray-300 rounded-xl text-xs font-bold" data-i18n="cancel">Cancelar</button>
                <button onclick="importPdfFromGoogleDriveUrl()" class="px-5 py-2 bg-blue-600 hover:bg-blue-500 text-white rounded-xl text-xs font-bold shadow-md" data-i18n="loadFromDrive">Carregar do Drive</button>
            </div>
        </div>
    </div>

    <!-- Toast Notification -->
    <div id="officeToast" class="fixed bottom-12 right-6 bg-gray-900 border border-blue-500 text-white text-xs font-semibold px-4 py-2.5 rounded-xl shadow-2xl hidden z-50 flex items-center gap-2">
        <span id="officeToastMsg">Operação concluída</span>
    </div>

    <!-- Core Free PDF Engine Script -->
    <script>
        if (window.pdfjsLib) {
            pdfjsLib.GlobalWorkerOptions.workerSrc = 'https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.worker.min.js';
        }

        /* RECOLHER / EXPANDIR MENU LATERAL (SIDEBAR COLLAPSE TOGGLE) */
        function toggleLeftSidebar() {
            const sidebar = document.getElementById('mainLeftSidebar');
            if (sidebar) {
                sidebar.classList.toggle('sidebar-collapsed');
                const isCollapsed = sidebar.classList.contains('sidebar-collapsed');
                showToast(isCollapsed ? '◀️ Menu lateral recolhido!' : '▶️ Menu lateral expandido!');
            }
        }

        /* LÓGICA DA BARRINHA DE EDIÇÃO LATERAL */
        let sideActiveDrawTool = 'none'; // Padrão 'none' para que a ferramenta Mão / Pan tenha prioridade inicial
        let sideActiveDrawColor = '#ef4444'; // Cor padrão de desenho
        let sideDrawHistoryStack = {}; // Armazena o histórico de traços por página para desfazer passo a passo

        function setSideDrawTool(tool) {
            sideActiveDrawTool = tool;
            activeTool = tool;

            // Atualiza botões da lateral
            document.querySelectorAll('.side-tool-btn').forEach(b => b.classList.remove('active'));
            const activeBtn = document.getElementById('sidetool-' + tool);
            if (activeBtn) activeBtn.classList.add('active');

            // Desativa botões conflitantes do topo
            document.querySelectorAll('.stirling-tool-btn').forEach(b => b.classList.remove('active'));

            if (tool === 'draw-highlight') {
                const topHl = document.getElementById('tool-highlight');
                if (topHl) topHl.classList.add('active');
                sideActiveDrawColor = '#eab308';
                const indicator = document.getElementById('sideActiveColorIndicator');
                if (indicator) indicator.style.backgroundColor = '#eab308';
            }

            if (typeof updateToolModeUI === 'function') {
                updateToolModeUI();
            }

            const toolNames = {
                'draw-free': 'Rabisco Livre ✏️',
                'draw-line': 'Reta 📏',
                'draw-arrow': 'Seta ↗️',
                'draw-box': 'Quadrado ⬜',
                'draw-highlight': 'Caneta Marca-Texto Transparente 🖍️'
            };
            showToast(`Ferramenta ativa: ${toolNames[tool] || tool}`);
        }

        function toggleSideColorPicker() {
            const menu = document.getElementById('sideColorPickerMenu');
            menu.classList.toggle('hidden');
        }

        function setSideDrawColor(color) {
            sideActiveDrawColor = color;
            document.getElementById('sideActiveColorIndicator').style.backgroundColor = color;
            document.getElementById('sideColorPickerMenu').classList.add('hidden');
            showToast('🎨 Cor selecionada!');
        }

        function undoSideDrawingStep() {
            const currentCanvases = document.querySelectorAll('.pdf-drawing-canvas');
            let undone = false;

            currentCanvases.forEach(c => {
                const pageNum = c.getAttribute('data-page-num');
                if (sideDrawHistoryStack[pageNum] && sideDrawHistoryStack[pageNum].length > 0) {
                    const ctx = c.getContext('2d');
                    sideDrawHistoryStack[pageNum].pop(); // Remove o ultimo traço

                    ctx.clearRect(0, 0, c.width, c.height);
                    if (sideDrawHistoryStack[pageNum].length > 0) {
                        const lastState = sideDrawHistoryStack[pageNum][sideDrawHistoryStack[pageNum].length - 1];
                        ctx.putImageData(lastState, 0, 0);
                    }
                    undone = true;
                }
            });

            if (undone) {
                showToast('↩️ Último traço desfeito passo a passo!');
            } else {
                showToast('Nenhum traço para desfazer nesta página.');
            }
        }

        document.addEventListener('click', (e) => {
            if (!e.target.closest('#sideColorPickerBtn') && !e.target.closest('#sideColorPickerMenu')) {
                const menu = document.getElementById('sideColorPickerMenu');
                if (menu) menu.classList.add('hidden');
            }
        });

        /* DICIONÁRIO E MOTOR DE IDIOMAS BILINGUE (PT / EN) */
        let currentLang = localStorage.getItem('freepdf_lang') || localStorage.getItem('officeclone_lang') || 'pt';

        const i18nDict = {
            pt: {
                viewer: "Visualizador",
                search: "Pesquisar",
                openComputer: "Abrir do computador",
                activeFiles: "ARQUIVOS ATIVOS",
                hand: "Mão",
                edit: "Editar",
                rotate: "Girar",
                highlight: "Marca-Texto",
                note: "Nota",
                stamp: "Carimbo",
                sign: "Assinar",
                text: "Texto",
                print: "Imprimir",
                downloadPdf: "Download PDF",
                placeholderTitle: "Free PDF Studio",
                placeholderDesc: "Carregue um arquivo PDF para utilizar as ferramentas de assinatura visual por imagem, edição de texto e conversão!",
                openFromCompBtn: "Abrir do computador",
                searchPlaceholder: "Pesquisar texto no PDF...",
                gdriveTitle: "Importar PDF do Google Drive",
                gdriveDesc: "Cole o link público de compartilhamento do arquivo PDF no Google Drive:",
                cancel: "Cancelar",
                loadFromDrive: "Carregar do Drive",
                signPanelTitle: "Assinatura Visual (Imagem)",
                configureSignature: "Configurar Assinatura",
                chooseSigType: "Escolha como deseja criar a assinatura",
                drawSig: "Desenhe sua assinatura",
                clearCanvas: "Limpar",
                saveSig: "Salvar Assinatura",
                uploadSigImg: "Carregar imagem (.png / .jpg)",
                typeYourName: "Digite seu nome para assinar",
                savedSigs: "Assinaturas Salvas",
                placeAndSave: "Posicionar & Salvar",
                positionSig: "Posicione a assinatura no PDF",
                undo: "Desfazer",
                redo: "Refazer",
                resumePlacement: "Continuar Posicionamento",
                aiAssistant: "Assistente IA",
                aiAssistantPrompt: "Resumir & Analisar c/ IA",
                privacy: "Privacidade",
                terms: "Termos",
                support: "Suporte"
            },
            en: {
                viewer: "Viewer",
                search: "Search",
                openComputer: "Open from computer",
                activeFiles: "ACTIVE FILES",
                hand: "Hand",
                edit: "Edit",
                rotate: "Rotate",
                highlight: "Highlight",
                note: "Note",
                stamp: "Stamp",
                sign: "Sign",
                text: "Text",
                print: "Print",
                downloadPdf: "Download PDF",
                placeholderTitle: "Free PDF Studio",
                placeholderDesc: "Upload a PDF file to use all digital signature, text editing and conversion tools!",
                openFromCompBtn: "Open from computer",
                searchPlaceholder: "Search text in PDF...",
                gdriveTitle: "Import PDF from Google Drive",
                gdriveDesc: "Paste the public sharing link of the PDF file from Google Drive:",
                cancel: "Cancel",
                loadFromDrive: "Load from Drive",
                signPanelTitle: "Visual Signature (Image)",
                configureSignature: "Configure Signature",
                chooseSigType: "Choose how you want to create the signature",
                drawSig: "Draw your signature",
                clearCanvas: "Clear Canvas",
                saveSig: "Save Signature",
                uploadSigImg: "Upload image (.png / .jpg)",
                typeYourName: "Type your name to sign",
                savedSigs: "Saved Signatures",
                placeAndSave: "Place & Save",
                positionSig: "Position the signature on your PDF",
                undo: "Undo",
                redo: "Redo",
                resumePlacement: "Resume Placement",
                aiAssistant: "AI Assistant",
                aiAssistantPrompt: "Summarize & Analyze w/ AI",
                privacy: "Privacy",
                terms: "Terms",
                support: "Support"
            }
        };

        function setAppLanguage(lang) {
            currentLang = (lang === 'en') ? 'en' : 'pt';
            localStorage.setItem('freepdf_lang', currentLang);
            localStorage.setItem('officeclone_lang', currentLang);
            applyLanguageTranslations();
        }

        function toggleAppLanguage() {
            setAppLanguage(currentLang === 'pt' ? 'en' : 'pt');
        }

        function applyLanguageTranslations(showNotification = false) {
            const dict = i18nDict[currentLang];

            // 1. Atualizar Botoes PT e EN Lado a Lado
            const btnPt = document.getElementById('btnLangPt');
            const btnEn = document.getElementById('btnLangEn');
            if (btnPt && btnEn) {
                if (currentLang === 'pt') {
                    btnPt.className = "px-2.5 py-1 rounded-lg text-xs font-bold transition-all flex items-center gap-1 cursor-pointer bg-blue-600 text-white shadow-md shadow-blue-500/30 border border-blue-400/40";
                    btnEn.className = "px-2.5 py-1 rounded-lg text-xs font-bold transition-all flex items-center gap-1 cursor-pointer text-gray-400 hover:text-white hover:bg-gray-800/80";
                } else {
                    btnPt.className = "px-2.5 py-1 rounded-lg text-xs font-bold transition-all flex items-center gap-1 cursor-pointer text-gray-400 hover:text-white hover:bg-gray-800/80";
                    btnEn.className = "px-2.5 py-1 rounded-lg text-xs font-bold transition-all flex items-center gap-1 cursor-pointer bg-blue-600 text-white shadow-md shadow-blue-500/30 border border-blue-400/40";
                }
            }

            document.querySelectorAll('[data-i18n]').forEach(el => {
                const key = el.getAttribute('data-i18n');
                if (dict[key]) el.textContent = dict[key];
            });

            document.querySelectorAll('[data-i18n-ph]').forEach(el => {
                const key = el.getAttribute('data-i18n-ph');
                if (dict[key]) el.placeholder = dict[key];
            });

            if (showNotification && typeof showToast === 'function') {
                showToast(currentLang === 'pt' ? '🇧🇷 Idioma alterado para Português!' : '🇺🇸 Language changed to English!');
            }
        }

        document.addEventListener('DOMContentLoaded', () => {
            applyLanguageTranslations(false);
            if (window.GoogleAuth) GoogleAuth.init();
            if (window.PdfAiAssistant) PdfAiAssistant.init();
            if (typeof activateTool === 'function') activateTool('pan');
        });

        /* GERENCIADOR DE MÚLTIPLOS DOCUMENTOS */
        let uploadedFilesList = [];
        let activeFileIndex = -1;

        let currentPdfBytes = null;
        let loadedPdfDoc = null;
        window.uploadedFilesList = uploadedFilesList;
        window.activeFileIndex = activeFileIndex;
        window.currentPdfBytes = null;
        window.currentPdfDoc = null;
        window.pdfViewer = null;
        let pdfEditedTextItems = [];
        let pdfUndoStack = [];
        let pdfRedoStack = [];

        let currentScale = 1.4;
        let pdfPageNum = 1;
        let pdfTotalPages = 1;
        let pdfRotation = 0;
        let activeTool = 'pan';

        /* MODO ESCURO E GRADE DE PÁGINAS STATES */
        let isDarkModeActive = false;
        let isPageGridActive = false;

        /* GERENCIADOR DE MODOS DE FERRAMENTA DO WORKSPACE */
        function updateToolModeUI() {
            const ws = document.getElementById('pdfWorkspaceCanvas');
            if (!ws) return;
            ws.classList.remove('mode-pan', 'mode-edit', 'mode-highlight', 'mode-draw');

            if (activeTool === 'pan') {
                ws.classList.add('mode-pan');
            } else if (activeTool === 'edit') {
                ws.classList.add('mode-edit');
            } else if (activeTool === 'highlight' || sideActiveDrawTool === 'draw-highlight') {
                ws.classList.add('mode-highlight');
            } else if (sideActiveDrawTool && sideActiveDrawTool.startsWith('draw-')) {
                ws.classList.add('mode-draw');
            }
        }

        /* PAN / HAND DRAG TOOL LOGIC */
        const workspace = document.getElementById('pdfWorkspaceCanvas');
        let isPanMouseDown = false;
        let panStartX = 0, panStartY = 0, scrollLeftStart = 0, scrollTopStart = 0;

        workspace.addEventListener('mousedown', (e) => {
            if (activeTool !== 'pan') return;
            if (e.target.closest('.signature-overlay-box') || e.target.closest('.pdf-custom-text-box') || e.target.closest('button')) return;
            isPanMouseDown = true;
            workspace.classList.add('pan-grabbing');
            panStartX = e.pageX - workspace.offsetLeft;
            panStartY = e.pageY - workspace.offsetTop;
            scrollLeftStart = workspace.scrollLeft;
            scrollTopStart = workspace.scrollTop;
            e.preventDefault();
        });

        window.addEventListener('mouseup', () => {
            if (isPanMouseDown) {
                isPanMouseDown = false;
                workspace.classList.remove('pan-grabbing');
            }
        });

        window.addEventListener('mousemove', (e) => {
            if (!isPanMouseDown || activeTool !== 'pan') return;
            e.preventDefault();
            const x = e.pageX - workspace.offsetLeft;
            const y = e.pageY - workspace.offsetTop;
            const walkX = (x - panStartX) * 1.5;
            const walkY = (y - panStartY) * 1.5;
            workspace.scrollLeft = scrollLeftStart - walkX;
            workspace.scrollTop = scrollTopStart - walkY;
        });

        /* FUNÇÃO DE PESQUISA REAL NO PDF (SEARCH FUNCIONAL COM ALTA PRECISÃO DE SUBSTRING) */
        let currentSearchQuery = '';
        let currentSearchMatches = [];
        let currentSearchMatchIndex = -1;

        function toggleSearchInput() {
            const container = document.getElementById('topSearchContainer');
            container.classList.toggle('hidden');
            container.classList.toggle('flex');
            if (!container.classList.contains('hidden')) {
                const input = document.getElementById('pdfSearchInput');
                input.focus();
                input.select();
                if (input.value && input.value.trim().length >= 2) {
                    searchInPdfDocument(input.value, true);
                }
            } else {
                clearSearchMatches();
            }
        }

        function clearSearchMatches() {
            document.querySelectorAll('.pdf-search-layer').forEach(layer => {
                layer.innerHTML = '';
            });
            document.querySelectorAll('.pdf-text-item.search-match').forEach(el => {
                el.classList.remove('search-match');
            });
            currentSearchMatches = [];
            currentSearchMatchIndex = -1;
            const countEl = document.getElementById('pdfSearchCount');
            if (countEl) countEl.textContent = '';
        }

        function highlightCurrentSearchMatch(shouldScroll = true) {
            if (currentSearchMatches.length === 0) return;

            currentSearchMatches.forEach((matchObj, i) => {
                const el = matchObj.element;
                const el2 = matchObj.secondElement;
                const isCurrent = (i === currentSearchMatchIndex);

                [el, el2].forEach(elem => {
                    if (!elem) return;
                    if (isCurrent) {
                        elem.classList.add('current-match');
                        elem.style.background = 'rgba(244, 63, 94, 0.72)';
                        elem.style.outline = '2px solid #e11d48';
                        elem.style.boxShadow = '0 0 14px rgba(225, 29, 72, 0.85)';
                        elem.style.zIndex = '30';
                    } else {
                        elem.classList.remove('current-match');
                        elem.style.background = 'rgba(244, 63, 94, 0.42)';
                        elem.style.outline = '2px solid rgba(244, 63, 94, 0.90)';
                        elem.style.boxShadow = '0 0 8px rgba(244, 63, 94, 0.40)';
                        elem.style.zIndex = '25';
                    }
                });

                if (isCurrent && shouldScroll && el) {
                    el.scrollIntoView({ behavior: 'smooth', block: 'center' });
                }
            });

            const countEl = document.getElementById('pdfSearchCount');
            if (countEl && currentSearchMatches.length > 0) {
                countEl.textContent = `${currentSearchMatchIndex + 1}/${currentSearchMatches.length}`;
            }
        }

        function nextSearchMatch() {
            if (currentSearchMatches.length === 0) return;
            currentSearchMatchIndex = (currentSearchMatchIndex + 1) % currentSearchMatches.length;
            highlightCurrentSearchMatch(true);
        }

        function prevSearchMatch() {
            if (currentSearchMatches.length === 0) return;
            currentSearchMatchIndex = (currentSearchMatchIndex - 1 + currentSearchMatches.length) % currentSearchMatches.length;
            highlightCurrentSearchMatch(true);
        }

        function searchInPdfDocument(query, shouldScroll = true) {
            clearSearchMatches();
            if (!query || query.trim().length < 2) return;

            const q = query.trim();
            const qLower = q.toLowerCase();
            currentSearchQuery = q;

            const measureCanvas = document.createElement('canvas');
            const measureCtx = measureCanvas.getContext('2d');

            const textItems = Array.from(document.querySelectorAll('.pdf-text-item'));
            if (!textItems.length) return;

            textItems.forEach((item, itemIdx) => {
                const text = item.textContent || item.dataset.str || '';
                const textLower = text.toLowerCase();
                const itemLeft = parseFloat(item.dataset.left || item.style.left || 0);
                const itemTop = parseFloat(item.dataset.top || item.style.top || 0);
                const fontHeight = parseFloat(item.dataset.fontSize || item.style.fontSize || 14);
                const itemWidth = parseFloat(item.dataset.width || 0);

                const pageContainer = item.closest('.pdf-page-container');
                if (!pageContainer) return;

                let searchLayer = pageContainer.querySelector('.pdf-search-layer');
                if (!searchLayer) {
                    searchLayer = document.createElement('div');
                    searchLayer.className = 'pdf-search-layer';
                    pageContainer.appendChild(searchLayer);
                }

                measureCtx.font = `${fontHeight}px sans-serif`;
                const totalMeasuredWidth = measureCtx.measureText(text).width;
                const scale = (totalMeasuredWidth > 0 && itemWidth > 0) ? (itemWidth / totalMeasuredWidth) : 1;

                if (textLower.includes(qLower)) {
                    let startIndex = 0;
                    let matchIdx = -1;

                    while ((matchIdx = textLower.indexOf(qLower, startIndex)) !== -1) {
                        const prefix = text.substring(0, matchIdx);
                        const matchedStr = text.substring(matchIdx, matchIdx + q.length);

                        const prefixWidth = measureCtx.measureText(prefix).width * scale;
                        const matchedWidth = measureCtx.measureText(matchedStr).width * scale;

                        const rectLeft = itemLeft + prefixWidth - 1;
                        const rectTop = itemTop - (fontHeight * 0.08);
                        const rectWidth = Math.max(matchedWidth + 2, 6);
                        const rectHeight = fontHeight * 1.16;

                        const highlightBox = document.createElement('div');
                        highlightBox.className = 'pdf-search-highlight-box';
                        highlightBox.style.cssText = `
                            position: absolute;
                            left: ${rectLeft}px;
                            top: ${rectTop}px;
                            width: ${rectWidth}px;
                            height: ${rectHeight}px;
                        `;

                        searchLayer.appendChild(highlightBox);
                        currentSearchMatches.push({
                            element: highlightBox,
                            pageContainer: pageContainer
                        });

                        startIndex = matchIdx + q.length;
                    }
                } else if (itemIdx < textItems.length - 1) {
                    // Verificação para termos que cruzam itens consecutivos na mesma linha
                    const nextItem = textItems[itemIdx + 1];
                    const nextContainer = nextItem.closest('.pdf-page-container');
                    if (nextContainer === pageContainer) {
                        const nextLeft = parseFloat(nextItem.dataset.left || nextItem.style.left || 0);
                        const nextTop = parseFloat(nextItem.dataset.top || nextItem.style.top || 0);
                        const nextFontHeight = parseFloat(nextItem.dataset.fontSize || nextItem.style.fontSize || 14);
                        const nextWidth = parseFloat(nextItem.dataset.width || 0);

                        if (Math.abs(itemTop - nextTop) < fontHeight * 0.5 && nextLeft >= itemLeft && (nextLeft - (itemLeft + itemWidth)) < fontHeight * 1.5) {
                            const nextText = nextItem.textContent || nextItem.dataset.str || '';
                            const combined = text + (nextLeft > itemLeft + itemWidth ? ' ' : '') + nextText;
                            const combinedLower = combined.toLowerCase();
                            const crossIdx = combinedLower.indexOf(qLower);

                            if (crossIdx !== -1 && crossIdx < text.length && (crossIdx + q.length) > text.length) {
                                const portionInFirst = text.length - crossIdx;
                                const portionInSecond = q.length - portionInFirst;

                                const prefix1 = text.substring(0, crossIdx);
                                const match1 = text.substring(crossIdx);
                                const p1Width = measureCtx.measureText(prefix1).width * scale;
                                const m1Width = measureCtx.measureText(match1).width * scale;

                                const box1 = document.createElement('div');
                                box1.className = 'pdf-search-highlight-box';
                                box1.style.cssText = `
                                    position: absolute;
                                    left: ${itemLeft + p1Width - 1}px;
                                    top: ${itemTop - (fontHeight * 0.08)}px;
                                    width: ${Math.max(m1Width + 2, 4)}px;
                                    height: ${fontHeight * 1.16}px;
                                `;
                                searchLayer.appendChild(box1);

                                measureCtx.font = `${nextFontHeight}px sans-serif`;
                                const nextTotalWidth = measureCtx.measureText(nextText).width;
                                const nextScale = (nextTotalWidth > 0 && nextWidth > 0) ? (nextWidth / nextTotalWidth) : 1;
                                const match2 = nextText.substring(0, Math.min(portionInSecond, nextText.length));
                                const m2Width = measureCtx.measureText(match2).width * nextScale;

                                const box2 = document.createElement('div');
                                box2.className = 'pdf-search-highlight-box';
                                box2.style.cssText = `
                                    position: absolute;
                                    left: ${nextLeft - 1}px;
                                    top: ${nextTop - (nextFontHeight * 0.08)}px;
                                    width: ${Math.max(m2Width + 2, 4)}px;
                                    height: ${nextFontHeight * 1.16}px;
                                `;
                                searchLayer.appendChild(box2);

                                currentSearchMatches.push({
                                    element: box1,
                                    secondElement: box2,
                                    pageContainer: pageContainer
                                });
                            }
                        }
                    }
                }
            });

            const countEl = document.getElementById('pdfSearchCount');
            if (currentSearchMatches.length > 0) {
                currentSearchMatchIndex = 0;
                highlightCurrentSearchMatch(shouldScroll);
                showToast(`🔍 ${currentSearchMatches.length} ocorrência(s) encontrada(s) para "${q}"!`);
            } else {
                if (countEl) countEl.textContent = '0/0';
                showToast(`🔍 Nenhuma ocorrência encontrada para "${q}".`);
            }
        }

        // Suporte a teclado: Enter (próximo), Shift+Enter (anterior), Esc (fechar), Ctrl+F / Cmd+F (abrir busca)
        document.addEventListener('keydown', (e) => {
            if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 'f') {
                e.preventDefault();
                const container = document.getElementById('topSearchContainer');
                if (container && container.classList.contains('hidden')) {
                    toggleSearchInput();
                } else {
                    const input = document.getElementById('pdfSearchInput');
                    if (input) { input.focus(); input.select(); }
                }
            } else if (e.key === 'Escape') {
                const container = document.getElementById('topSearchContainer');
                if (container && !container.classList.contains('hidden')) {
                    toggleSearchInput();
                }
            }
        });

        const searchInputKeyEl = document.getElementById('pdfSearchInput');
        if (searchInputKeyEl) {
            searchInputKeyEl.addEventListener('keydown', (e) => {
                if (e.key === 'Enter') {
                    e.preventDefault();
                    if (e.shiftKey) {
                        prevSearchMatch();
                    } else {
                        nextSearchMatch();
                    }
                }
            });
        }

        /* FUNÇÃO GOOGLE DRIVE VIA SERVIDOR PHP PROXY (100% SEM BLOQUEIO DE CORS!) */
        function openGoogleDriveImportModal() {
            document.getElementById('gdriveImportModal').classList.remove('hidden');
        }

        function closeGoogleDriveImportModal() {
            document.getElementById('gdriveImportModal').classList.add('hidden');
        }

        async function importPdfFromGoogleDriveUrl() {
            const urlInput = document.getElementById('gdriveUrlInput').value.trim();
            if (!urlInput) { alert('Insira um link do Google Drive.'); return; }

            const match = urlInput.match(/\/d\/([a-zA-Z0-9_-]+)/);
            if (!match || !match[1]) {
                alert('Formato de link inválido. Copie o link de compartilhamento do arquivo no Google Drive (ex: https://drive.google.com/file/d/ID...)');
                return;
            }

            const fileId = match[1];

            try {
                showToast('☁️ Baixando PDF do Google Drive via Proxy seguro...');
                
                const res = await fetch(`index.php?gdrive_id=${fileId}`);
                if (!res.ok) {
                    throw new Error('Falha no download via Proxy');
                }

                const arrayBuf = await res.arrayBuffer();

                if (!arrayBuf || arrayBuf.byteLength < 500) {
                    throw new Error('Arquivo retornado não é um PDF válido.');
                }

                uploadedFilesList.push({
                    name: `GoogleDrive_${fileId.substring(0, 6)}.pdf`,
                    date: 'Today',
                    bytes: arrayBuf
                });

                activeFileIndex = uploadedFilesList.length - 1;
                renderFilesSidebarList();
                switchActiveDocument(activeFileIndex);
                closeGoogleDriveImportModal();
                showToast('☁️ Documento do Google Drive carregado com sucesso!');
            } catch (err) {
                console.error('Erro ao baixar do Drive:', err);
                alert('Erro ao carregar o PDF do Google Drive. Verifique se a permissão do link está como "Qualquer pessoa com o link".');
            }
        }

        /* MODO ESCURO NATIVO DO DOCUMENTO (DARK MODE) */
        function togglePdfDarkMode() {
            isDarkModeActive = !isDarkModeActive;
            const btn = document.getElementById('btn-dark-mode');
            if (isDarkModeActive) {
                document.body.classList.add('pdf-dark-mode-active');
                btn.classList.add('text-yellow-400');
                showToast('🌙 Modo Escuro do Documento Ativado!');
            } else {
                document.body.classList.remove('pdf-dark-mode-active');
                btn.classList.remove('text-yellow-400');
                showToast('☀️ Modo Claro do Documento Ativado!');
            }
        }

        /* GRADE DE PÁGINAS / THUMBNAILS (PAGE GRID) */
        function togglePdfPageGrid() {
            isPageGridActive = !isPageGridActive;
            const btn = document.getElementById('btn-page-grid');

            if (isPageGridActive) {
                workspace.classList.add('page-grid-mode');
                btn.classList.add('text-blue-400');
                showToast('📑 Exibição em Grade de Páginas Ativada! Clique em uma página para ampliar.');
            } else {
                workspace.classList.remove('page-grid-mode');
                btn.classList.remove('text-blue-400');
                showToast('📄 Exibição Normal de Páginas Ativada!');
            }
        }

        /* Signature Canvas Drawing State */
        let sigCanvas = document.getElementById('signatureCanvas');
        let sigCtx = sigCanvas.getContext('2d');
        let isDrawing = false;
        let signatureImageDataUrl = null;

        function showToast(msg) {
            const toast = document.getElementById('officeToast');
            document.getElementById('officeToastMsg').textContent = msg;
            toast.classList.remove('hidden');
            setTimeout(() => toast.classList.add('hidden'), 3500);
        }

        function activateTool(tool) {
            activeTool = tool;

            // Atualiza botões superiores
            document.querySelectorAll('.stirling-tool-btn').forEach(b => b.classList.remove('active'));
            const btn = document.getElementById('tool-' + tool);
            if (btn) btn.classList.add('active');

            // Limpa ativação dos botões da lateral
            document.querySelectorAll('.side-tool-btn').forEach(b => b.classList.remove('active'));

            if (tool === 'pan') {
                sideActiveDrawTool = 'none';
            } else if (tool === 'edit') {
                sideActiveDrawTool = 'none';
            } else if (tool === 'highlight') {
                sideActiveDrawTool = 'draw-highlight';
                sideActiveDrawColor = '#eab308';
                const sideHl = document.getElementById('sidetool-draw-highlight');
                if (sideHl) sideHl.classList.add('active');
                const indicator = document.getElementById('sideActiveColorIndicator');
                if (indicator) indicator.style.backgroundColor = '#eab308';
            } else {
                sideActiveDrawTool = 'none';
            }

            if (typeof updateToolModeUI === 'function') {
                updateToolModeUI();
            }

            const toolLabels = {
                'pan': 'Mão / Pan (Arraste o documento)',
                'edit': 'Editar Texto Nativo (Clique em qualquer palavra)',
                'highlight': 'Marca-Texto Amarelo (Arraste ou clique)',
                'note': 'Nota Adesiva',
                'stamp': 'Carimbo',
                'sign': 'Assinatura',
                'addtext': 'Inserir Texto'
            };

            showToast(`Ferramenta: ${toolLabels[tool] || tool.toUpperCase()}`);
        }

        function switchSigTab(tab) {
            document.querySelectorAll('.stirling-tab-btn').forEach(b => b.classList.remove('active'));
            document.getElementById('sigtab-' + tab).classList.add('active');

            document.getElementById('sigbody-canvas').classList.add('hidden');
            document.getElementById('sigbody-image').classList.add('hidden');
            document.getElementById('sigbody-text').classList.add('hidden');
            document.getElementById('sigbody-saved').classList.add('hidden');

            document.getElementById('sigbody-' + tab).classList.remove('hidden');

            if (tab === 'saved') {
                renderSavedSignaturesTab();
            }
        }

        /* CARIMBO PERSONALIZÁVEL E EDITÁVEL */
        function addStampToPdf() {
            activateTool('stamp');
            const targetContainer = document.querySelector('.pdf-page-container');
            if (!targetContainer) { alert('Carregue um PDF primeiro!'); return; }

            const customText = prompt('Digite o texto do carimbo (ex: APROVADO, PAGO, CONFIDENCIAL, CANCELADO):', 'APROVADO');
            if (!customText) return;

            const stampDiv = document.createElement('div');
            stampDiv.className = 'absolute border-4 border-green-600 text-green-600 font-extrabold px-4 py-2 text-xl rounded-lg transform -rotate-12 z-50 cursor-move select-none shadow-xl';
            stampDiv.style.left = '250px';
            stampDiv.style.top = '250px';
            stampDiv.innerHTML = `
                <span class="stamp-text" onclick="editStampText(this)" title="Clique para alterar o texto do carimbo">${customText.toUpperCase()}</span>
                <button onclick="this.parentElement.remove()" class="absolute -top-3 -right-3 w-5 h-5 bg-red-600 text-white rounded-full text-xs flex items-center justify-center font-bold">✕</button>
            `;
            targetContainer.appendChild(stampDiv);
            makeElementDraggable(stampDiv);
            showToast(`✉️ Carimbo "${customText.toUpperCase()}" inserido no PDF!`);
        }

        function editStampText(el) {
            const newTxt = prompt('Alterar texto do carimbo:', el.textContent);
            if (newTxt) el.textContent = newTxt.toUpperCase();
        }

        function handleSignatureImageUpload(e) {
            const file = e.target.files[0];
            if (!file) return;
            const reader = new FileReader();
            reader.onload = function(evt) {
                signatureImageDataUrl = evt.target.result;
                saveAndPlaceSignature();
            };
            reader.readAsDataURL(file);
        }

        function renderTextSignatureOnCanvas(val) {
            document.getElementById('sigTextPreview').textContent = val || 'Assinatura';
        }

        function saveTextSignatureToCanvas() {
            const val = document.getElementById('sigTextInput').value.trim() || 'Assinatura';
            const tempCanvas = document.createElement('canvas');
            tempCanvas.width = 300;
            tempCanvas.height = 100;
            const ctx = tempCanvas.getContext('2d');
            ctx.fillStyle = '#ffffff';
            ctx.fillRect(0, 0, 300, 100);
            ctx.font = '36px "Dancing Script", cursive';
            ctx.fillStyle = '#000000';
            ctx.fillText(val, 20, 60);

            signatureImageDataUrl = tempCanvas.toDataURL('image/png');
            saveAndPlaceSignature();
        }

        /* GRAVAÇÃO PERMANENTE EM LOCALSTORAGE (TAB SAVED) */
        function renderSavedSignaturesTab() {
            const container = document.getElementById('savedSignaturesList');
            const saved = JSON.parse(localStorage.getItem('freepdf_saved_signatures') || '[]');

            if (saved.length === 0) {
                container.innerHTML = `
                    <div class="p-3 bg-gray-900 rounded-xl border border-gray-800 text-center text-xs text-gray-400">
                        Nenhuma assinatura salva ainda. Desenhe uma e clique em Save!
                    </div>
                `;
                return;
            }

            container.innerHTML = saved.map((dataUrl, idx) => `
                <div class="p-2 bg-gray-900 border border-gray-800 rounded-xl flex items-center justify-between gap-2">
                    <img src="${dataUrl}" class="h-10 bg-white rounded border border-gray-300 object-contain p-1">
                    <div class="flex items-center gap-1">
                        <button onclick="useSavedSignature(${idx})" class="px-2.5 py-1 bg-blue-600 text-white font-bold rounded text-xs">Usar</button>
                        <button onclick="deleteSavedSignature(${idx})" class="px-2 py-1 bg-red-900/80 text-red-200 font-bold rounded text-xs">✕</button>
                    </div>
                </div>
            `).join('');
        }

        function useSavedSignature(idx) {
            const saved = JSON.parse(localStorage.getItem('freepdf_saved_signatures') || '[]');
            if (saved[idx]) {
                signatureImageDataUrl = saved[idx];
                saveAndPlaceSignature();
            }
        }

        function deleteSavedSignature(idx) {
            let saved = JSON.parse(localStorage.getItem('freepdf_saved_signatures') || '[]');
            saved.splice(idx, 1);
            localStorage.setItem('freepdf_saved_signatures', JSON.stringify(saved));
            renderSavedSignaturesTab();
        }

        /* Undo & Redo System */
        function undoPdfAction() {
            if (pdfEditedTextItems.length === 0) {
                showToast('Nenhuma alteração para desfazer.');
                return;
            }
            const last = pdfEditedTextItems.pop();
            pdfRedoStack.push(last);
            renderPdfWorkspace();
            showToast('↩️ Ação desfeita!');
        }

        function redoPdfAction() {
            if (pdfRedoStack.length === 0) {
                showToast('Nenhuma alteração para refazer.');
                return;
            }
            const last = pdfRedoStack.pop();
            pdfEditedTextItems.push(last);
            renderPdfWorkspace();
            showToast('↪️ Ação refeita!');
        }

        /* FERRAMENTA MARCA-TEXTO AMARELO REAL */
        function activateHighlightTool() {
            activateTool('highlight');
            showToast('🔲 Modo Marca-Texto Amarelo! Clique em qualquer palavra/linha no PDF para destacar com nitidez 100%.');
        }

        function addStickyNoteToPdf() {
            activateTool('note');
            const targetContainer = document.querySelector('.pdf-page-container');
            if (!targetContainer) { alert('Carregue um PDF primeiro!'); return; }

            const noteText = prompt('Digite o texto da nota adesiva:');
            if (!noteText) return;

            const noteDiv = document.createElement('div');
            noteDiv.className = 'absolute bg-yellow-200 text-yellow-900 border border-yellow-400 p-2 rounded shadow-xl text-xs z-50 cursor-move';
            noteDiv.style.left = '150px';
            noteDiv.style.top = '150px';
            noteDiv.style.width = '160px';
            noteDiv.innerHTML = `
                <div class="flex justify-between items-center font-bold mb-1 border-b border-yellow-300 pb-1">
                    <span>📝 Nota</span>
                    <button onclick="this.parentElement.parentElement.remove()" class="text-red-600 font-bold">✕</button>
                </div>
                <div>${noteText}</div>
            `;
            targetContainer.appendChild(noteDiv);
            makeElementDraggable(noteDiv);
            showToast('📝 Nota adesiva adicionada ao PDF!');
        }

        /* BOTÃO 1 CORRIGIDO: ABRE O PAINEL LATERAL DE ASSINATURA */
        function openRightSignPanel() {
            activateTool('sign');
            document.getElementById('rightSignPanel').classList.remove('hidden');
            showToast('🖊️ Painel de Assinatura Visual (Imagem) aberto à direita!');
        }

        function closeRightSignPanel() {
            document.getElementById('rightSignPanel').classList.add('hidden');
        }

        /* BOTÃO 2 CORRIGIDO: INSERIR CAIXA DE TEXTO LIVRE DRAGGABLE E EDITÁVEL */
        function addCustomTextToPage() {
            activateTool('addtext');
            const targetContainer = document.querySelector('.pdf-page-container');
            if (!targetContainer) { alert('Carregue um PDF primeiro!'); return; }

            const textDiv = document.createElement('div');
            textDiv.className = 'pdf-custom-text-box';
            textDiv.style.left = '180px';
            textDiv.style.top = '180px';
            textDiv.innerHTML = `
                <span contenteditable="true" class="text-base text-black font-bold focus:outline-none">Novo Texto Clique Aqui</span>
                <button onclick="this.parentElement.remove()" title="Deletar Caixa" class="w-4 h-4 rounded-full bg-red-600 text-white font-bold flex items-center justify-center text-[10px] ml-1">✕</button>
            `;
            targetContainer.appendChild(textDiv);
            makeElementDraggable(textDiv);

            const editSpan = textDiv.querySelector('[contenteditable="true"]');
            if (editSpan) {
                editSpan.focus();
                document.execCommand('selectAll', false, null);
            }

            showToast('✍️ Caixa de Texto adicionada! Arraste e digite o texto desejado.');
        }

        /* Signature Canvas Drawing Handlers */
        sigCtx.lineWidth = 2.5;
        sigCtx.strokeStyle = '#000000';
        sigCtx.lineCap = 'round';

        sigCanvas.addEventListener('mousedown', (e) => {
            isDrawing = true;
            sigCtx.beginPath();
            const rect = sigCanvas.getBoundingClientRect();
            sigCtx.moveTo(e.clientX - rect.left, e.clientY - rect.top);
        });

        sigCanvas.addEventListener('mousemove', (e) => {
            if (!isDrawing) return;
            const rect = sigCanvas.getBoundingClientRect();
            sigCtx.lineTo(e.clientX - rect.left, e.clientY - rect.top);
            sigCtx.stroke();
        });

        sigCanvas.addEventListener('mouseup', () => { isDrawing = false; });
        sigCanvas.addEventListener('mouseleave', () => { isDrawing = false; });

        function clearSignatureCanvas() {
            sigCtx.clearRect(0, 0, sigCanvas.width, sigCanvas.height);
            signatureImageDataUrl = null;
        }

        /* Saves Signature and places movable overlay directly on PDF Page */
        function saveAndPlaceSignature() {
            if (!signatureImageDataUrl) {
                signatureImageDataUrl = sigCanvas.toDataURL('image/png');
            }
            
            let saved = JSON.parse(localStorage.getItem('freepdf_saved_signatures') || '[]');
            if (!saved.includes(signatureImageDataUrl)) {
                saved.push(signatureImageDataUrl);
                localStorage.setItem('freepdf_saved_signatures', JSON.stringify(saved));
            }

            const containers = document.querySelectorAll('.pdf-page-container');
            const targetContainer = containers[Math.max(0, (pdfPageNum || 1) - 1)] || containers[0];
            if (!targetContainer) {
                alert('Carregue um arquivo PDF primeiro!');
                return;
            }

            const sigBox = document.createElement('div');
            sigBox.className = 'signature-overlay-box';
            sigBox.style.left = '200px';
            sigBox.style.top = '400px';
            sigBox.style.width = '240px';
            sigBox.style.height = '100px';

            const img = document.createElement('img');
            img.src = signatureImageDataUrl;
            img.style.width = '100%';
            img.style.height = '100%';
            img.style.objectFit = 'contain';
            img.style.pointerEvents = 'none';

            const actionBar = document.createElement('div');
            actionBar.className = 'signature-action-bar';
            const delBtn = document.createElement('button');
            delBtn.type = 'button';
            delBtn.title = 'Deletar';
            delBtn.className = 'text-red-400 text-xs px-1';
            delBtn.textContent = '🗑️';
            delBtn.onclick = () => sigBox.remove();
            actionBar.appendChild(delBtn);

            const handleTL = document.createElement('div'); handleTL.className = 'signature-handle handle-tl';
            const handleTR = document.createElement('div'); handleTR.className = 'signature-handle handle-tr';
            const handleBL = document.createElement('div'); handleBL.className = 'signature-handle handle-bl';
            const handleBR = document.createElement('div'); handleBR.className = 'signature-handle handle-br';

            [handleTL, handleTR, handleBL, handleBR].forEach(h => {
                h.onmousedown = (ev) => {
                    ev.preventDefault();
                    ev.stopPropagation();
                    const startX = ev.clientX, startY = ev.clientY;
                    const startW = sigBox.offsetWidth, startH = sigBox.offsetHeight;
                    const startL = sigBox.offsetLeft, startT = sigBox.offsetTop;
                    const isLeft = h.classList.contains('handle-tl') || h.classList.contains('handle-bl');
                    const isTop = h.classList.contains('handle-tl') || h.classList.contains('handle-tr');
                    const onMove = (mv) => {
                        const dx = mv.clientX - startX, dy = mv.clientY - startY;
                        const newW = Math.max(60, isLeft ? startW - dx : startW + dx);
                        const newH = Math.max(30, isTop ? startH - dy : startH + dy);
                        sigBox.style.width = newW + 'px';
                        sigBox.style.height = newH + 'px';
                        if (isLeft) sigBox.style.left = (startL + (startW - newW)) + 'px';
                        if (isTop) sigBox.style.top = (startT + (startH - newH)) + 'px';
                    };
                    const onUp = () => {
                        document.removeEventListener('mousemove', onMove);
                        document.removeEventListener('mouseup', onUp);
                    };
                    document.addEventListener('mousemove', onMove);
                    document.addEventListener('mouseup', onUp);
                };
            });

            sigBox.appendChild(img);
            sigBox.appendChild(actionBar);
            sigBox.appendChild(handleTL);
            sigBox.appendChild(handleTR);
            sigBox.appendChild(handleBL);
            sigBox.appendChild(handleBR);

            targetContainer.appendChild(sigBox);
            makeElementDraggable(sigBox);

            document.getElementById('placementStatusBadge').textContent = 'Placement active';
            document.getElementById('placementStatusBadge').className = 'w-full py-2 bg-blue-950/80 border border-blue-700 text-blue-300 font-bold rounded-lg text-xs text-center';
            showToast('✅ Assinatura visual (imagem) posicionada no PDF!');
        }

        function makeElementDraggable(elmnt) {
            let pos1 = 0, pos2 = 0, pos3 = 0, pos4 = 0;
            elmnt.onmousedown = dragMouseDown;

            function dragMouseDown(e) {
                if (e.target.classList.contains('signature-handle') || e.target.tagName === 'BUTTON' || e.target.classList.contains('stamp-text') || e.target.getAttribute('contenteditable') === 'true') return;
                e = e || window.event;
                e.preventDefault();
                pos3 = e.clientX;
                pos4 = e.clientY;
                document.onmouseup = closeDragElement;
                document.onmousemove = elementDrag;
            }

            function elementDrag(e) {
                e = e || window.event;
                e.preventDefault();
                pos1 = pos3 - e.clientX;
                pos2 = pos4 - e.clientY;
                pos3 = e.clientX;
                pos4 = e.clientY;
                elmnt.style.top = (elmnt.offsetTop - pos2) + "px";
                elmnt.style.left = (elmnt.offsetLeft - pos1) + "px";
            }

            function closeDragElement() {
                document.onmouseup = null;
                document.onmousemove = null;
            }
        }

        /* MULTI-DOCUMENT UPLOAD & SWITCHER SYSTEM COM VERIFICAÇÃO NULA SEGURA */
        async function handleNativePdfUpload(e) {
            const files = Array.from(e.target.files);
            if (!files.length) return;

            for (const file of files) {
                let arrayBuf;
                if (file.name.toLowerCase().endsWith('.txt') && typeof PDFLib !== 'undefined') {
                    const text = await file.text();
                    const pdfDoc = await PDFLib.PDFDocument.create();
                    const font = await pdfDoc.embedFont(PDFLib.StandardFonts.Helvetica);
                    let page = pdfDoc.addPage([595, 842]);
                    let y = 790;
                    const lines = text.split(/\r?\n/);
                    for (const line of lines) {
                        if (y < 50) {
                            page = pdfDoc.addPage([595, 842]);
                            y = 790;
                        }
                        page.drawText(line.slice(0, 95), { x: 48, y, size: 11, font, color: PDFLib.rgb(0.1, 0.1, 0.1) });
                        y -= 16;
                    }
                    const u8 = await pdfDoc.save();
                    arrayBuf = u8.buffer.slice(u8.byteOffset, u8.byteOffset + u8.byteLength);
                } else {
                    arrayBuf = await file.arrayBuffer();
                }
                uploadedFilesList.push({
                    name: file.name.toLowerCase().endsWith('.txt') ? file.name.replace(/\.txt$/i, '.pdf') : file.name,
                    date: 'Today',
                    bytes: arrayBuf
                });
            }

            activeFileIndex = uploadedFilesList.length - 1;
            renderFilesSidebarList();
            switchActiveDocument(activeFileIndex);
        }

        /* REMOVE UM ARQUIVO DA LISTA DE ATIVOS */
        function removeFileFromList(idx) {
            uploadedFilesList.splice(idx, 1);
            if (uploadedFilesList.length === 0) {
                activeFileIndex = -1;
                currentPdfBytes = null;
                loadedPdfDoc = null;
                window.currentPdfDoc = null;
                window.pdfViewer = null;
                window.currentPdfBytes = null;
                window.activeFileIndex = -1;
                document.getElementById('pdfViewerCanvasContainer').innerHTML = `
                    <div id="pdfPlaceholder" class="text-center py-24 text-gray-400 select-none">
                        <div class="text-6xl mb-4">📄</div>
                        <h2 class="text-2xl font-bold text-white mb-2" data-i18n="placeholderTitle">Free PDF Studio</h2>
                        <p class="text-sm text-gray-400 max-w-md mx-auto mb-6" data-i18n="placeholderDesc">Carregue um arquivo PDF para utilizar as ferramentas de assinatura visual por imagem, edição de texto e conversão!</p>
                        <label class="px-5 py-2.5 bg-blue-600 hover:bg-blue-500 text-white font-bold rounded-xl cursor-pointer shadow-xl inline-block">
                            📂 <span data-i18n="openFromCompBtn">Open from computer</span>
                            <input type="file" accept=".pdf,.txt" multiple class="hidden" onchange="handleNativePdfUpload(event)">
                        </label>
                    </div>
                `;
            } else {
                activeFileIndex = Math.max(0, activeFileIndex - 1);
                switchActiveDocument(activeFileIndex);
            }
            renderFilesSidebarList();
            showToast('🗑️ Arquivo removido da lista.');
        }

        function renderFilesSidebarList() {
            const container = document.getElementById('sidebarFilesListContainer');
            if (!container) return;

            if (uploadedFilesList.length === 0) {
                container.innerHTML = `
                    <div class="p-2.5 rounded-xl bg-gray-900/40 border border-gray-800/80 flex items-center gap-2">
                        <span class="text-blue-400 text-base">📄</span>
                        <div class="truncate sidebar-text">
                            <div class="font-semibold text-gray-400 text-xs">Nenhum arquivo ativo</div>
                        </div>
                    </div>
                `;
                return;
            }

            const escPdfHtml = (s) => String(s || '').replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');
            container.innerHTML = uploadedFilesList.map((file, idx) => {
                const isActive = idx === activeFileIndex;
                return `
                <div onclick="switchActiveDocument(${idx})" class="p-2.5 rounded-xl ${isActive ? 'bg-blue-950/60 border-blue-600/80 text-white shadow-md' : 'bg-gray-900/40 border-gray-800/80 text-gray-400'} border flex items-center gap-2 cursor-pointer hover:border-blue-500 transition-all">
                    <span class="${isActive ? 'w-4 h-4 rounded-full bg-green-500 flex items-center justify-center text-black font-extrabold text-[9px]' : 'text-blue-400'}">
                        ${isActive ? '✓' : '📄'}
                    </span>
                    <div class="truncate flex-1 sidebar-text">
                        <div class="font-semibold text-xs truncate ${isActive ? 'text-white' : 'text-gray-300'}">${escPdfHtml(file.name)}</div>
                        <div class="text-[10px] text-gray-500">${escPdfHtml(file.date)} - PDF</div>
                    </div>
                    ${isActive 
                        ? `<button onclick="event.stopPropagation(); removeFileFromList(${idx})" title="Fechar arquivo" class="text-xs text-red-400 hover:text-red-300 p-1 sidebar-text">🗑️</button>` 
                        : `<span title="Clique para Visualizar este PDF" class="text-xs text-blue-400 hover:text-white sidebar-text">👁️</span>`}
                </div>
            `;
            }).join('');
        }

        async function switchActiveDocument(idx) {
            if (idx < 0 || idx >= uploadedFilesList.length) return;
            activeFileIndex = idx;
            const fileObj = uploadedFilesList[idx];

            const signNameEl = document.getElementById('signFileNameLabel');
            if (signNameEl) signNameEl.textContent = fileObj.name;

            showToast(`📄 Alternando para o documento: ${fileObj.name}`);

            try {
                currentPdfBytes = fileObj.bytes;
                window.currentPdfBytes = currentPdfBytes;
                window.uploadedFilesList = uploadedFilesList;
                window.activeFileIndex = activeFileIndex;
                loadedPdfDoc = await PDFLib.PDFDocument.load(currentPdfBytes.slice(0));
                pdfEditedTextItems = [];
                pdfTotalPages = loadedPdfDoc.getPageCount();

                renderFilesSidebarList();
                renderPdfWorkspace();
            } catch (err) {
                console.error('Erro ao alternar documento:', err);
                alert('Erro ao carregar o documento selecionado.');
            }
        }

        /* FUNÇÕES AUXILIARES PARA DESENHO DA BARRINHA LATERAL (PEN, LINE, ARROW, BOX, HIGHLIGHT) */
        function drawArrowOnCtx(ctx, fromX, fromY, toX, toY, color, width) {
            const headlen = 16;
            const dx = toX - fromX;
            const dy = toY - fromY;
            const angle = Math.atan2(dy, dx);
            
            ctx.strokeStyle = color;
            ctx.fillStyle = color;
            ctx.lineWidth = width;
            ctx.lineCap = 'round';
            
            ctx.beginPath();
            ctx.moveTo(fromX, fromY);
            ctx.lineTo(toX, toY);
            ctx.stroke();
            
            ctx.beginPath();
            ctx.moveTo(toX, toY);
            ctx.lineTo(toX - headlen * Math.cos(angle - Math.PI / 6), toY - headlen * Math.sin(angle - Math.PI / 6));
            ctx.lineTo(toX - headlen * Math.cos(angle + Math.PI / 6), toY - headlen * Math.sin(angle + Math.PI / 6));
            ctx.lineTo(toX, toY);
            ctx.fill();
        }

        function drawRectOnCtx(ctx, x1, y1, x2, y2, color, width) {
            ctx.strokeStyle = color;
            ctx.lineWidth = width;
            const x = Math.min(x1, x2);
            const y = Math.min(y1, y2);
            const w = Math.abs(x2 - x1);
            const h = Math.abs(y2 - y1);
            ctx.strokeRect(x, y, w, h);
        }

        async function renderPdfWorkspace() {
            if (!currentPdfBytes) return;

            const container = document.getElementById('pdfViewerCanvasContainer');
            container.innerHTML = `<div id="pdfPagesContainer" class="space-y-8 flex flex-col items-center w-full"></div>`;

            const pdfViewer = await pdfjsLib.getDocument({ data: currentPdfBytes.slice(0) }).promise;
            window.currentPdfDoc = pdfViewer;
            window.pdfViewer = pdfViewer;
            const pagesContainer = document.getElementById('pdfPagesContainer');

            document.getElementById('pdfPageIndicator').textContent = `${pdfPageNum} / ${pdfViewer.numPages}`;
            document.getElementById('pdfZoomVal').textContent = `${Math.round(currentScale * 50)}%`;

            for (let pageNum = 1; pageNum <= pdfViewer.numPages; pageNum++) {
                const page = await pdfViewer.getPage(pageNum);
                const viewport = page.getViewport({ scale: currentScale, rotation: pdfRotation });

                const pageCard = document.createElement('div');
                pageCard.className = 'pdf-page-container';
                pageCard.style.width = `${viewport.width}px`;
                pageCard.style.height = `${viewport.height}px`;

                pageCard.onclick = function() {
                    if (isPageGridActive) {
                        togglePdfPageGrid();
                    }
                };

                const canvas = document.createElement('canvas');
                const context = canvas.getContext('2d');
                canvas.height = viewport.height;
                canvas.width = viewport.width;

                // CAMADA DE ANOTAÇÕES DESENHÁVEL
                const drawCanvas = document.createElement('canvas');
                drawCanvas.className = 'pdf-drawing-canvas';
                drawCanvas.setAttribute('data-page-num', pageNum);
                drawCanvas.width = viewport.width;
                drawCanvas.height = viewport.height;
                const drawCtx = drawCanvas.getContext('2d');

                let isDrawingSideShape = false;
                let sStartX = 0, sStartY = 0;
                let tempCanvasSnapshot = null;
                let highlightPathPoints = [];
                let hasMovedSignificantly = false;

                drawCanvas.addEventListener('mousedown', (e) => {
                    if (!sideActiveDrawTool || !sideActiveDrawTool.startsWith('draw-')) return;
                    isDrawingSideShape = true;
                    hasMovedSignificantly = false;
                    sStartX = e.offsetX;
                    sStartY = e.offsetY;

                    // Guarda snapshot inicial do canvas antes de começar a desenhar
                    tempCanvasSnapshot = drawCtx.getImageData(0, 0, drawCanvas.width, drawCanvas.height);

                    if (sideActiveDrawTool === 'draw-highlight') {
                        highlightPathPoints = [{ x: sStartX, y: sStartY }];
                    } else if (sideActiveDrawTool === 'draw-free') {
                        drawCtx.beginPath();
                        drawCtx.strokeStyle = sideActiveDrawColor;
                        drawCtx.lineWidth = 4;
                        drawCtx.globalAlpha = 1.0;
                        drawCtx.globalCompositeOperation = 'source-over';
                        drawCtx.lineCap = 'round';
                        drawCtx.lineJoin = 'round';
                        drawCtx.moveTo(sStartX, sStartY);
                    }
                });

                drawCanvas.addEventListener('mousemove', (e) => {
                    if (!isDrawingSideShape || !sideActiveDrawTool || !sideActiveDrawTool.startsWith('draw-')) return;
                    const cX = e.offsetX;
                    const cY = e.offsetY;

                    if (Math.abs(cX - sStartX) > 4 || Math.abs(cY - sStartY) > 4) {
                        hasMovedSignificantly = true;
                    }

                    if (sideActiveDrawTool === 'draw-highlight') {
                        highlightPathPoints.push({ x: cX, y: cY });

                        // Restaura o snapshot inicial para NÃO acumular opacidade no mesmo traço
                        drawCtx.putImageData(tempCanvasSnapshot, 0, 0);

                        // Desenha o traço do Marca-Texto com transparência perfeita (Multiply + 0.40 Alpha)
                        drawCtx.save();
                        drawCtx.beginPath();
                        drawCtx.strokeStyle = sideActiveDrawColor || '#eab308';
                        drawCtx.lineWidth = 20;
                        drawCtx.lineCap = 'round';
                        drawCtx.lineJoin = 'round';
                        drawCtx.globalAlpha = 0.40;
                        drawCtx.globalCompositeOperation = 'multiply';

                        drawCtx.moveTo(highlightPathPoints[0].x, highlightPathPoints[0].y);
                        for (let i = 1; i < highlightPathPoints.length; i++) {
                            drawCtx.lineTo(highlightPathPoints[i].x, highlightPathPoints[i].y);
                        }
                        drawCtx.stroke();
                        drawCtx.restore();
                    } else if (sideActiveDrawTool === 'draw-free') {
                        drawCtx.lineTo(cX, cY);
                        drawCtx.stroke();
                    } else {
                        // Formas geométricas (reta, seta, quadrado)
                        drawCtx.putImageData(tempCanvasSnapshot, 0, 0);
                        drawCtx.globalAlpha = 1.0;
                        drawCtx.globalCompositeOperation = 'source-over';

                        if (sideActiveDrawTool === 'draw-line') {
                            drawCtx.beginPath();
                            drawCtx.strokeStyle = sideActiveDrawColor;
                            drawCtx.lineWidth = 4;
                            drawCtx.lineCap = 'round';
                            drawCtx.moveTo(sStartX, sStartY);
                            drawCtx.lineTo(cX, cY);
                            drawCtx.stroke();
                        } else if (sideActiveDrawTool === 'draw-arrow') {
                            drawArrowOnCtx(drawCtx, sStartX, sStartY, cX, cY, sideActiveDrawColor, 4);
                        } else if (sideActiveDrawTool === 'draw-box') {
                            drawRectOnCtx(drawCtx, sStartX, sStartY, cX, cY, sideActiveDrawColor, 4);
                        }
                    }
                });

                drawCanvas.addEventListener('mouseup', (e) => {
                    if (isDrawingSideShape) {
                        isDrawingSideShape = false;
                        drawCtx.globalAlpha = 1.0;
                        drawCtx.globalCompositeOperation = 'source-over';

                        // Se foi apenas um clique rápido (< 5px) com Marca-Texto, verifica se clicou sobre uma palavra
                        if (!hasMovedSignificantly && sideActiveDrawTool === 'draw-highlight') {
                            drawCtx.putImageData(tempCanvasSnapshot, 0, 0); // Reverte o pontinho
                            const elements = document.elementsFromPoint(e.clientX, e.clientY);
                            const textItem = elements.find(el => el.classList && el.classList.contains('pdf-text-item'));
                            if (textItem) {
                                textItem.classList.toggle('highlighted');
                                showToast('🔲 Palavra destacada com sucesso!');
                                return;
                            }
                        }

                        // Salva o snapshot final no historico da pagina para desfazer passo a passo
                        if (!sideDrawHistoryStack[pageNum]) sideDrawHistoryStack[pageNum] = [];
                        sideDrawHistoryStack[pageNum].push(drawCtx.getImageData(0, 0, drawCanvas.width, drawCanvas.height));

                        showToast('✍️ Marcação salva!');
                    }
                });

                drawCanvas.addEventListener('mouseleave', () => { isDrawingSideShape = false; });

                const searchLayerDiv = document.createElement('div');
                searchLayerDiv.className = 'pdf-search-layer';

                const textLayerDiv = document.createElement('div');
                textLayerDiv.className = 'pdf-text-layer';

                pageCard.appendChild(canvas);
                pageCard.appendChild(drawCanvas);
                pageCard.appendChild(searchLayerDiv);
                pageCard.appendChild(textLayerDiv);
                pagesContainer.appendChild(pageCard);

                await page.render({ canvasContext: context, viewport: viewport }).promise;

                // Extrai itens de texto para edição in-place
                const textContent = await page.getTextContent();
                textContent.items.forEach((item) => {
                    if (!item.str || !item.str.trim()) return;

                    const tx = pdfjsLib.Util.transform(viewport.transform, item.transform);
                    const fontHeight = Math.sqrt(tx[2] * tx[2] + tx[3] * tx[3]);

                    const textSpan = document.createElement('span');
                    textSpan.className = 'pdf-text-item';
                    textSpan.textContent = item.str;
                    textSpan.contentEditable = "true";

                    const itemLeft = tx[4];
                    const itemTop = tx[5] - fontHeight;
                    const itemWidth = item.width ? (item.width * viewport.scale) : (item.str.length * fontHeight * 0.5);

                    textSpan.dataset.left = itemLeft;
                    textSpan.dataset.top = itemTop;
                    textSpan.dataset.width = itemWidth;
                    textSpan.dataset.fontSize = fontHeight;
                    textSpan.dataset.fontFamily = item.fontName || 'sans-serif';
                    textSpan.dataset.str = item.str;

                    textSpan.style.left = `${itemLeft}px`;
                    textSpan.style.top = `${itemTop}px`;
                    textSpan.style.fontSize = `${fontHeight}px`;
                    textSpan.style.fontFamily = item.fontName || 'sans-serif';

                    // DESTAQUE MARCA-TEXTO E EDIÇÃO NATIVA
                    textSpan.addEventListener('click', function(e) {
                        if (activeTool === 'highlight') {
                            e.stopPropagation();
                            this.classList.toggle('highlighted');
                            showToast('🔲 Marca-texto amarelo aplicado com nitidez perfeita!');
                        } else if (activeTool === 'edit') {
                            e.stopPropagation();
                            this.focus();
                        }
                    });

                    textSpan.addEventListener('focus', function() {
                        if (activeTool === 'edit') {
                            this.classList.add('editing');
                        }
                    });

                    const saveChanges = function() {
                        if (activeTool === 'highlight') return;

                        const newText = textSpan.innerText.trim();
                        if (newText && newText !== item.str) {
                            textSpan.classList.remove('editing');
                            textSpan.classList.add('permanently-edited');
                            textSpan.innerText = newText;

                            context.font = `bold ${fontHeight}px sans-serif`;
                            const oldTextWidth = context.measureText(item.str).width || itemWidth;
                            const newTextWidth = context.measureText(newText).width || itemWidth;
                            const eraseWidth = Math.max(oldTextWidth, newTextWidth, itemWidth, item.str.length * fontHeight * 0.9) + 80;

                            // 1. Apaga totalmente a frase e símbolos antigos no canvas com retângulo branco amplo (+80px)
                            context.fillStyle = "#ffffff";
                            context.fillRect(itemLeft - 6, itemTop - 6, eraseWidth, fontHeight + 12);

                            // 2. Desenha a nova palavra preta diretamente no canvas 2D
                            context.fillStyle = "#000000";
                            context.fillText(newText, itemLeft, itemTop + fontHeight - 2);

                            pdfEditedTextItems.push({
                                pageNum: pageNum,
                                originalStr: item.str,
                                newStr: newText,
                                x: item.transform[4],
                                y: item.transform[5],
                                fontSize: fontHeight
                            });
                            showToast(`✅ Texto gravado: "${newText}"`);
                        } else {
                            textSpan.classList.remove('editing');
                        }
                    };

                    textSpan.addEventListener('blur', saveChanges);
                    textSpan.addEventListener('keydown', (evt) => {
                        if (evt.key === 'Enter') { evt.preventDefault(); textSpan.blur(); }
                    });

                    textLayerDiv.appendChild(textSpan);
                });
            }

            if (typeof updateToolModeUI === 'function') {
                updateToolModeUI();
            }

            if (currentSearchQuery && currentSearchQuery.length >= 2) {
                searchInPdfDocument(currentSearchQuery, false);
            }

            showToast('✅ Free PDF Studio Pronto!');
        }

        function zoomInPdf() { currentScale += 0.2; renderPdfWorkspace(); }
        function zoomOutPdf() { if (currentScale > 0.6) { currentScale -= 0.2; renderPdfWorkspace(); } }
        function rotateCurrentPdfPage() { pdfRotation = (pdfRotation + 90) % 360; renderPdfWorkspace(); }
        function prevPdfPage() { if (pdfPageNum > 1) { pdfPageNum--; renderPdfWorkspace(); } }
        function nextPdfPage() { if (pdfPageNum < pdfTotalPages) { pdfPageNum++; renderPdfWorkspace(); } }

        /* DOWNLOAD VETORIAL COM PDF-LIB PRESERVANDO TEXTO, VETORES E ANOTAÇÕES SOBREPOSTAS */
        async function downloadModifiedNativePdf() {
            if (document.activeElement && document.activeElement.blur) {
                document.activeElement.blur();
            }

            const pageContainers = document.querySelectorAll('.pdf-page-container');
            if (!pageContainers || pageContainers.length === 0) {
                alert('Carregue um arquivo PDF primeiro!');
                return;
            }

            try {
                showToast('💾 Gerando PDF preservando texto e camadas vetoriais...');

                const pdfDoc = (typeof currentPdfBytes !== 'undefined' && currentPdfBytes)
                    ? await PDFLib.PDFDocument.load(currentPdfBytes.slice(0))
                    : await PDFLib.PDFDocument.create();
                const fontBold = await pdfDoc.embedFont(PDFLib.StandardFonts.HelveticaBold);
                const fontReg = await pdfDoc.embedFont(PDFLib.StandardFonts.Helvetica);
                const existingPages = pdfDoc.getPages();

                for (let i = 0; i < pageContainers.length; i++) {
                    const container = pageContainers[i];
                    const originalCanvas = container.querySelector('canvas:not(.pdf-drawing-canvas)');
                    const drawCanvas = container.querySelector('.pdf-drawing-canvas');
                    if (!originalCanvas) continue;

                    const domW = container.clientWidth || originalCanvas.width || 595;
                    const domH = container.clientHeight || originalCanvas.height || 842;
                    const pdfPage = existingPages[i] || pdfDoc.addPage([domW, domH]);
                    const { width: pdfW, height: pdfH } = pdfPage.getSize();
                    const sx = pdfW / domW;
                    const sy = pdfH / domH;

                    // 1. Camada de desenho livre (somente se houver pixels desenhados)
                    if (drawCanvas && drawCanvas.width > 0 && drawCanvas.height > 0) {
                        const dCtx = drawCanvas.getContext('2d');
                        const px = dCtx.getImageData(0, 0, drawCanvas.width, drawCanvas.height).data;
                        let hasInk = false;
                        for (let p = 3; p < px.length; p += 16) {
                            if (px[p] > 0) { hasInk = true; break; }
                        }
                        if (hasInk) {
                            const overlayPng = await pdfDoc.embedPng(drawCanvas.toDataURL('image/png'));
                            pdfPage.drawImage(overlayPng, { x: 0, y: 0, width: pdfW, height: pdfH });
                        }
                    }

                    // 2. Textos editados (retângulo opaco + texto vetorial)
                    container.querySelectorAll('.pdf-text-item.permanently-edited, .pdf-text-item.editing').forEach(item => {
                        const left = (parseFloat(item.style.left) || 0) * sx;
                        const top = (parseFloat(item.style.top) || 0) * sy;
                        const fontSize = Math.max(6, (parseFloat(item.style.fontSize) || 12) * sy);
                        const txt = (item.textContent || '').trim();
                        if (txt) {
                            const boxW = Math.max(60 * sx, txt.length * fontSize * 0.6);
                            pdfPage.drawRectangle({
                                x: left - 2,
                                y: pdfH - top - fontSize - 2,
                                width: boxW + 12,
                                height: fontSize + 6,
                                color: PDFLib.rgb(1, 1, 1)
                            });
                            pdfPage.drawText(txt, {
                                x: left,
                                y: pdfH - top - fontSize + 1,
                                size: fontSize,
                                font: fontBold,
                                color: PDFLib.rgb(0, 0, 0)
                            });
                        }
                    });

                    // 3. Marca-texto amarelo
                    container.querySelectorAll('.pdf-text-item.highlighted').forEach(item => {
                        const left = (parseFloat(item.style.left) || 0) * sx;
                        const top = (parseFloat(item.style.top) || 0) * sy;
                        const fontSize = Math.max(6, (parseFloat(item.style.fontSize) || 12) * sy);
                        const w = Math.max(40 * sx, (item.textContent || '').length * fontSize * 0.55);
                        pdfPage.drawRectangle({
                            x: left - 1,
                            y: pdfH - top - fontSize - 1,
                            width: w + 4,
                            height: fontSize + 3,
                            color: PDFLib.rgb(0.98, 0.8, 0.08),
                            opacity: 0.4
                        });
                    });

                    // 4. Caixas de texto livres (T+)
                    container.querySelectorAll('.pdf-custom-text-box').forEach(box => {
                        const left = (box.offsetLeft || 0) * sx;
                        const top = (box.offsetTop || 0) * sy;
                        const txtSpan = box.querySelector('[contenteditable="true"]');
                        const txt = txtSpan ? txtSpan.innerText.trim() : '';
                        if (txt) {
                            pdfPage.drawText(txt, {
                                x: left + 4 * sx,
                                y: pdfH - top - 14 * sy,
                                size: Math.max(8, 12 * sy),
                                font: fontBold,
                                color: PDFLib.rgb(0, 0, 0)
                            });
                        }
                    });

                    // 5. Notas adesivas (Sticky Notes)
                    container.querySelectorAll('.sticky-note, .pdf-sticky-note').forEach(note => {
                        const left = (note.offsetLeft || 0) * sx;
                        const top = (note.offsetTop || 0) * sy;
                        const nw = Math.max(80 * sx, (note.offsetWidth || 140) * sx);
                        const nh = Math.max(40 * sy, (note.offsetHeight || 80) * sy);
                        const txtEl = note.querySelector('textarea, [contenteditable="true"]') || note;
                        const txt = (txtEl.value !== undefined ? txtEl.value : txtEl.innerText || '').trim();
                        pdfPage.drawRectangle({
                            x: left,
                            y: pdfH - top - nh,
                            width: nw,
                            height: nh,
                            color: PDFLib.rgb(0.996, 0.94, 0.54),
                            borderColor: PDFLib.rgb(0.91, 0.7, 0.03),
                            borderWidth: 1
                        });
                        if (txt) {
                            pdfPage.drawText(txt.slice(0, 120), {
                                x: left + 6 * sx,
                                y: pdfH - top - 14 * sy,
                                size: Math.max(8, 9.5 * sy),
                                font: fontReg,
                                color: PDFLib.rgb(0.2, 0.2, 0.2)
                            });
                        }
                    });

                    // 6. Assinaturas visuais por imagem (múltiplas, em qualquer página)
                    const sigBoxes = container.querySelectorAll('.signature-overlay-box, #activeSignatureOverlay');
                    for (const sigOverlay of sigBoxes) {
                        const img = sigOverlay.querySelector('img');
                        if (img && img.src) {
                            const left = (sigOverlay.offsetLeft || 0) * sx;
                            const top = (sigOverlay.offsetTop || 0) * sy;
                            const width = (sigOverlay.offsetWidth || 180) * sx;
                            const height = (sigOverlay.offsetHeight || 75) * sy;
                            try {
                                const embedded = img.src.startsWith('data:image/jpeg') || img.src.startsWith('data:image/jpg')
                                    ? await pdfDoc.embedJpg(img.src)
                                    : await pdfDoc.embedPng(img.src);
                                pdfPage.drawImage(embedded, {
                                    x: left,
                                    y: pdfH - top - height,
                                    width,
                                    height
                                });
                            } catch (_) {}
                        }
                    }

                    // 7. Carimbos visíveis
                    container.querySelectorAll('.stamp-text').forEach(stamp => {
                        const parent = stamp.parentElement;
                        const left = ((parent && parent.offsetLeft) || 0) * sx;
                        const top = ((parent && parent.offsetTop) || 0) * sy;
                        pdfPage.drawRectangle({
                            x: left,
                            y: pdfH - top - 34 * sy,
                            width: 140 * sx,
                            height: 36 * sy,
                            borderColor: PDFLib.rgb(0.086, 0.639, 0.29),
                            borderWidth: 2,
                            rotate: PDFLib.degrees(12)
                        });
                        pdfPage.drawText((stamp.textContent || '').trim(), {
                            x: left + 8 * sx,
                            y: pdfH - top - 22 * sy,
                            size: Math.max(10, 14 * sy),
                            font: fontBold,
                            color: PDFLib.rgb(0.086, 0.639, 0.29),
                            rotate: PDFLib.degrees(12)
                        });
                    });
                }

                const pdfBytes = await pdfDoc.save();
                const blob = new Blob([pdfBytes], { type: 'application/pdf' });
                const a = document.createElement('a');
                a.href = URL.createObjectURL(blob);
                a.download = 'freepdf_editado.pdf';
                a.click();

                showToast('💾 PDF gerado com texto original e anotações preservadas!');
            } catch (err) {
                console.error('Erro ao baixar PDF:', err);
                alert('Erro ao gerar o PDF editado.');
            }
        }

        window.FreePdfHost = {
            getBytes: () => currentPdfBytes,
            getFileName: () => (uploadedFilesList[activeFileIndex] && uploadedFilesList[activeFileIndex].name) || 'documento.pdf',
            setBytesAndReload: async (bytes, name = 'documento_editado.pdf') => {
                const u8 = bytes instanceof Uint8Array ? bytes : new Uint8Array(bytes);
                uploadedFilesList.push({
                    name,
                    date: new Date().toLocaleTimeString('pt-BR', { hour: '2-digit', minute: '2-digit' }),
                    bytes: u8
                });
                activeFileIndex = uploadedFilesList.length - 1;
                renderFilesSidebarList();
                await switchActiveDocument(activeFileIndex);
            }
        };

        document.addEventListener('DOMContentLoaded', () => {
            if (window.PdfToolkit) PdfToolkit.init(window.FreePdfHost);
            if (window.OfficeCloud && typeof OfficeCloud.autoLoadFromUrl === 'function') {
                OfficeCloud.autoLoadFromUrl('freepdf', async (doc) => {
                    if (doc && doc.data && doc.data.pdfBase64) {
                        const bin = atob(doc.data.pdfBase64);
                        const u8 = new Uint8Array(bin.length);
                        for (let i = 0; i < bin.length; i++) u8[i] = bin.charCodeAt(i);
                        await window.FreePdfHost.setBytesAndReload(u8, doc.data.name || doc.title || 'nuvem.pdf');
                    }
                });
            }
        });
    </script>

    <script>
      if ("serviceWorker" in navigator) {
        window.addEventListener("load", () => {
          navigator.serviceWorker.register("sw.js").catch(err => console.log("SW reg error:", err));
        });
      }
    </script>
</body>
</html>
