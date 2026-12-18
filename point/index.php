<?php
header("Cache-Control: no-cache, no-store, must-revalidate");
$assetVersion = time();
?>
<!DOCTYPE html>
<html lang="pt-BR" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no, viewport-fit=cover">
    <title>Apresentação1 - PointClone</title>
    <link rel="icon" type="image/png" sizes="32x32" href="/favicon-32x32.png?v=20261120-2">
    <link rel="icon" type="image/x-icon" href="/favicon.ico?v=20261120-2">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://accounts.google.com/gsi/client" async defer></script>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="js/google-auth.js?v=<?= $assetVersion ?>"></script>
    <script src="../js/office-cloud.js?v=<?= $assetVersion ?>"></script>
    <script src="../js/office-local-ai-core.js?v=<?= $assetVersion ?>"></script>
    <script src="js/point-local-ai.js?v=<?= $assetVersion ?>"></script>
    <script src="js/point-ai.js?v=<?= $assetVersion ?>"></script>
    <script src="js/point-pro.js?v=<?= $assetVersion ?>"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        html[data-office-lang="en"] [data-lang="pt"],
        html[data-office-lang="pt"] [data-lang="en"],
        html:not([data-office-lang]) [data-lang="en"] { display: none !important; }
        * { box-sizing: border-box !important; margin: 0; padding: 0; font-family: 'Segoe UI', -apple-system, BlinkMacSystemFont, sans-serif; }

        :root {
            --primary: #c43e1c;
            --primary-hover: #a03014;
            --ribbon-bg: #f3f3f3;
            --border-color: #e1dfdd;
            --text-color: #323130;
            --page-bg: #edebe9;
            --toolbar-hover: #edebe9;
            --toolbar-active: #fce8e6;
        }

        .dark-mode {
            --primary: #ea580c;
            --primary-hover: #c43e1c;
            --ribbon-bg: #201f1e;
            --border-color: #3b3a39;
            --text-color: #f3f2f1;
            --page-bg: #11100f;
            --toolbar-hover: #292827;
            --toolbar-active: #323130;
        }

        body { height: 100vh; display: flex; flex-direction: column; overflow: hidden; background: var(--page-bg); color: var(--text-color); }

        /* Title Bar */
        .title-bar { background: var(--ribbon-bg); border-bottom: 1px solid var(--border-color); height: 38px; display: flex; align-items: center; padding: 0 12px; flex-shrink: 0; gap: 8px; }

        /* Ribbon Tabs */
        .ribbon-tabs { background: var(--ribbon-bg); border-bottom: 1px solid var(--border-color); display: flex; align-items: flex-end; padding: 0 10px; height: 32px; gap: 2px; }
        .ribbon-tab { padding: 5px 14px; font-size: 12.5px; font-weight: 500; cursor: pointer; border-radius: 4px 4px 0 0; border: 1px solid transparent; border-bottom: none; color: var(--text-color); transition: all 0.15s; }
        .ribbon-tab:hover { background: rgba(0,0,0,0.04); }
        .ribbon-tab.active { background: #ffffff; border-color: var(--border-color); border-bottom: 1px solid #ffffff; font-weight: 600; color: var(--primary); margin-bottom: -1px; }
        .dark-mode .ribbon-tab.active { background: #2b2b2b; border-bottom-color: #2b2b2b; }
        .ribbon-tab.file-btn { background: var(--primary); color: #ffffff !important; font-weight: 700; border-radius: 4px; padding: 4px 14px; margin-right: 6px; margin-bottom: 2px; }
        .ribbon-tab.file-btn:hover { background: var(--primary-hover); }

        /* Ribbon Content Toolbars */
        .ribbon-content { background: #ffffff; border-bottom: 1px solid var(--border-color); height: 86px; display: flex; align-items: center; padding: 4px 12px; gap: 12px; overflow-x: auto; flex-shrink: 0; }
        .dark-mode .ribbon-content { background: #2b2b2b; }
        .ribbon-group { display: flex; flex-direction: column; justify-content: space-between; height: 100%; padding: 0 6px; border-right: 1px solid var(--border-color); flex-shrink: 0; }
        .ribbon-group-content { display: flex; align-items: center; gap: 4px; flex: 1; }
        .ribbon-group-label { font-size: 10px; color: #8a8886; text-align: center; font-weight: 500; text-transform: uppercase; letter-spacing: 0.5px; }

        /* Toolbar Button */
        .tool-btn { width: 28px; height: 28px; border: 1px solid transparent; background: transparent; border-radius: 4px; cursor: pointer; display: flex; align-items: center; justify-content: center; color: var(--text-color); font-size: 13px; transition: all 0.15s; }
        .tool-btn:hover { background: var(--toolbar-hover); }
        .tool-btn.active { background: var(--toolbar-active); border-color: #fca5a5; color: var(--primary); }
        .tool-btn-lg { height: 56px; padding: 4px 8px; border-radius: 4px; border: 1px solid transparent; background: transparent; cursor: pointer; display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 3px; font-size: 11px; color: var(--text-color); transition: all 0.15s; }
        .tool-btn-lg:hover { background: var(--toolbar-hover); }

        /* 16:9 Slide Canvas */
        .slide-canvas {
            width: 880px;
            height: 495px;
            background: #ffffff;
            color: #0f172a;
            position: relative;
            box-shadow: 0 4px 24px rgba(0, 0, 0, 0.18);
            border-radius: 4px;
            overflow: hidden;
            transition: all 0.2s ease-in-out;
            padding: 48px;
            margin: auto;
        }

        /* Listas nos Slides */
        .slide-canvas ul {
            display: block !important;
            list-style-type: disc !important;
            margin: 8px 0 !important;
            padding-left: 28px !important;
        }
        .slide-canvas ul ul {
            list-style-type: circle !important;
            padding-left: 20px !important;
        }
        .slide-canvas ol {
            display: block !important;
            list-style-type: decimal !important;
            margin: 8px 0 !important;
            padding-left: 28px !important;
        }
        .slide-canvas ol ol {
            list-style-type: lower-alpha !important;
            padding-left: 20px !important;
        }
        .slide-canvas li {
            display: list-item !important;
            margin-bottom: 4px !important;
            padding-left: 2px !important;
        }

        /* Slide Thumbnails */
        .slide-thumb-card {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 4px 6px;
            border-radius: 6px;
            cursor: pointer;
            transition: all 0.15s;
        }
        .slide-thumb-card:hover { background: rgba(0,0,0,0.05); }
        .slide-thumb-card.active { background: #fee7e2; }
        .slide-num { font-size: 11px; font-weight: 700; color: #8a8886; width: 14px; text-align: right; }
        .slide-thumb-card.active .slide-num { color: var(--primary); }

        .slide-thumb {
            width: 110px;
            height: 62px;
            background: #ffffff;
            color: #0f172a;
            border-radius: 4px;
            overflow: hidden;
            border: 1.5px solid #d1d1d1;
            transition: all 0.15s;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 4px;
            font-size: 7px;
            text-align: center;
            box-shadow: 0 1px 4px rgba(0,0,0,0.08);
        }
        .slide-thumb-card.active .slide-thumb { border-color: var(--primary); box-shadow: 0 0 0 2px rgba(196, 62, 28, 0.3); }

        /* Fullscreen Presentation */
        .presentation-mode {
            position: fixed;
            inset: 0;
            background: #000000;
            z-index: 1000;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .presentation-mode .slide-canvas {
            width: 100vw;
            height: 56.25vw;
            max-height: 100vh;
            max-width: 177.78vh;
            border-radius: 0;
            box-shadow: none;
        }

        .theme-card {
            border: 2px solid #e1dfdd;
            border-radius: 6px;
            padding: 4px 8px;
            cursor: pointer;
            text-align: center;
            font-size: 11px;
            font-weight: 600;
            transition: 0.15s;
            width: 74px;
        }
        .theme-card:hover { border-color: var(--primary); transform: translateY(-1px); }
        .theme-card.active { border-color: var(--primary); box-shadow: 0 0 0 2px rgba(196, 62, 28, 0.3); }

        @media print {
            .title-bar, .ribbon-tabs, .ribbon-content, aside, footer, #presentControls { display: none !important; }
            body { background: white !important; }
            .slide-canvas { box-shadow: none !important; margin: 0 auto 30px !important; page-break-after: always; }
        }
    </style>
</head>
<body id="pptAppBody">

    <!-- 1. Authentic PointClone Title Bar -->
    <div class="title-bar">
        <a href="../index.php" title="Voltar ao OfficeClone®" class="px-2 py-1 bg-[#c43e1c] hover:bg-[#a03014] text-white font-bold rounded flex items-center gap-1 text-xs transition-colors shadow-sm">
            <span>←</span> <span data-i18n="back_office">OfficeClone®</span>
        </a>

        <div class="flex items-center gap-1 ml-1">
            <button onclick="savePresentation()" class="tool-btn" data-i18n-title="tip_save" title="Salvar (Ctrl+S)"><i class="fa-regular fa-floppy-disk text-[#c43e1c]"></i></button>
            <button onclick="PointPro.undo()" class="tool-btn" data-i18n-title="tip_undo" title="Desfazer (Ctrl+Z)"><i class="fa-solid fa-rotate-left"></i></button>
            <button onclick="PointPro.redo()" class="tool-btn" data-i18n-title="tip_redo" title="Refazer (Ctrl+Y)"><i class="fa-solid fa-rotate-right"></i></button>
            <button onclick="PointPro.openCloudManager()" class="tool-btn text-sky-600" title="OfficeCloud"><i class="fa-solid fa-cloud"></i></button>
        </div>

        <div class="h-4 w-px bg-gray-300 mx-1"></div>

        <!-- Auto-save Switch -->
        <div class="flex items-center gap-2 text-xs">
            <span class="text-gray-500 font-medium" data-i18n="autosave_label">Salvamento Automático</span>
            <div class="w-8 h-4 bg-[#c43e1c] rounded-full relative cursor-pointer transition-all">
                <div class="w-3 h-3 bg-white rounded-full absolute top-0.5 right-0.5 transition-all"></div>
            </div>
        </div>

        <!-- Title Input -->
        <div class="flex items-center gap-1.5 ml-2 font-semibold text-xs text-gray-700">
            <i class="fa-solid fa-file-powerpoint text-[#c43e1c] text-sm"></i>
            <input type="text" id="pptTitleInput" value="Apresentação1" onchange="handleTitleChange(this.value)" class="bg-transparent hover:bg-black/5 focus:bg-white px-2 py-0.5 rounded border border-transparent focus:border-[#c43e1c] outline-none text-xs font-semibold max-w-[150px]">
            <span id="saveStatusBadge" class="text-[11px] text-green-600 font-normal ml-1" data-i18n="status_saved">Salvo</span>
        </div>

        <!-- Search Box -->
        <div class="flex-1 max-w-sm mx-auto flex items-center bg-gray-100 dark:bg-gray-800 border border-gray-300 dark:border-gray-700 rounded px-2.5 py-1 gap-2">
            <i class="fa-solid fa-magnifying-glass text-gray-400 text-xs"></i>
            <input type="text" placeholder="Pesquisar nos slides..." data-i18n-placeholder="search_placeholder" onkeydown="if(event.key==='Enter') window.find(this.value)" class="bg-transparent border-none outline-none text-xs w-full text-gray-700 dark:text-gray-200">
        </div>

        <!-- Right Quick Actions -->
        <div class="flex items-center gap-2 ml-auto">
            <button onclick="PointAi.openDeckModal()" class="px-2.5 py-1 bg-gradient-to-r from-orange-500 to-amber-500 hover:from-orange-600 hover:to-amber-600 text-white rounded text-xs font-bold flex items-center gap-1.5 shadow-sm cursor-pointer transition-all">
                <i class="fa-solid fa-wand-magic-sparkles"></i> <span data-i18n="btn_ai_deck">Criar c/ IA</span>
            </button>
            <button onclick="PointPro.startPresenterMode()" class="px-3 py-1 bg-[#c43e1c] hover:bg-[#a03014] text-white rounded text-xs font-bold flex items-center gap-1 shadow-sm cursor-pointer">
                <i class="fa-solid fa-play"></i> <span data-i18n="btn_present">Apresentar (F5)</span>
            </button>
            <button onclick="PointPro.exportPptx()" class="px-2.5 py-1 bg-orange-600 hover:bg-orange-700 text-white rounded text-xs font-bold flex items-center gap-1 shadow-sm cursor-pointer" title="Exportar PowerPoint (.PPTX)">
                <i class="fa-solid fa-file-powerpoint"></i> <span data-i18n="btn_pptx">PPTX</span>
            </button>
            <button onclick="PointPro.openCloudManager()" class="px-2.5 py-1 bg-sky-600 hover:bg-sky-700 text-white rounded text-xs font-bold flex items-center gap-1 shadow-sm cursor-pointer" title="OfficeCloud">
                <i class="fa-solid fa-cloud"></i> <span data-i18n="btn_cloud">Nuvem</span>
            </button>
            <label class="px-2.5 py-1 bg-amber-600 hover:bg-amber-700 text-white rounded text-xs font-bold flex items-center gap-1.5 shadow-sm cursor-pointer transition-all" title="Abrir Apresentação (.pptx, .ppt, .odp, .pdf, .key)">
                <i class="fa-solid fa-folder-open"></i> <span data-i18n="btn_open_presentation">Abrir</span>
                <input type="file" id="pptFileInput" accept=".pptx,.ppt,.odp,.pdf,.key" class="hidden" onchange="handlePresentationFile(event)">
            </label>
            <button onclick="window.print()" class="px-2.5 py-1 bg-gray-200 hover:bg-gray-300 text-gray-800 rounded text-xs font-semibold flex items-center gap-1 shadow-sm cursor-pointer" title="Exportar slides para PDF">
                <i class="fa-solid fa-file-pdf text-red-600"></i> <span data-i18n="btn_pdf">PDF</span>
            </button>

            <!-- Dual Language Toggle (PT / EN) -->
            <div class="inline-flex rounded-md p-0.5 bg-black/10 dark:bg-white/10 border border-gray-300 dark:border-gray-600 shadow-inner">
                <button type="button" onclick="setPointLanguage('pt')" id="langBtnPt" class="px-2 py-0.5 text-xs font-bold rounded transition-all bg-white text-[#c43e1c] shadow-sm cursor-pointer">
                    🇧🇷 PT
                </button>
                <button type="button" onclick="setPointLanguage('en')" id="langBtnEn" class="px-2 py-0.5 text-xs font-bold rounded transition-all text-gray-600 hover:text-gray-900 cursor-pointer">
                    🇺🇸 EN
                </button>
            </div>

            <!-- Google Auth & 4U Credits -->
            <div id="googleAuthContainer" class="flex items-center"></div>
        </div>
    </div>

    <!-- 2. Authentic Ribbon Tabs -->
    <div class="ribbon-tabs">
        <button class="ribbon-tab file-btn" onclick="openFileDrawer()"><i class="fa-solid fa-bars mr-1"></i> <span data-i18n="tab_file">Arquivo</span></button>
        <button class="ribbon-tab active" data-tab="home" onclick="switchRibbonTab('home')" data-i18n="tab_home">Página Inicial</button>
        <button class="ribbon-tab" data-tab="insert" onclick="switchRibbonTab('insert')" data-i18n="tab_insert">Inserir</button>
        <button class="ribbon-tab" data-tab="design" onclick="switchRibbonTab('design')" data-i18n="tab_design">Design</button>
        <button class="ribbon-tab" data-tab="transitions" onclick="switchRibbonTab('transitions')" data-i18n="tab_transitions">Transições</button>
        <button class="ribbon-tab" data-tab="animations" onclick="switchRibbonTab('animations')" data-i18n="tab_animations">Animações</button>
        <button class="ribbon-tab" data-tab="slideshow" onclick="switchRibbonTab('slideshow')" data-i18n="tab_slideshow">Apresentação</button>
        <button class="ribbon-tab" data-tab="view" onclick="switchRibbonTab('view')" data-i18n="tab_view">Exibir</button>
    </div>

    <!-- 3. Ribbon Content Toolbars -->
    <div class="ribbon-content">
        
        <!-- TAB: PÁGINA INICIAL -->
        <div id="tab-home" class="flex items-center gap-2 h-full">
            
            <!-- Slides Group -->
            <div class="ribbon-group">
                <div class="ribbon-group-content">
                    <button onclick="addNewSlide()" class="tool-btn-lg" data-i18n-title="tip_new_slide" title="Novo Slide (Ctrl+M)">
                        <i class="fa-solid fa-file-circle-plus text-[#c43e1c] text-lg"></i>
                        <span data-i18n="btn_new_slide">Novo Slide</span>
                    </button>
                    <button onclick="duplicateCurrentSlide()" class="tool-btn-lg" data-i18n-title="tip_duplicate" title="Duplicar Slide">
                        <i class="fa-regular fa-copy text-blue-600 text-lg"></i>
                        <span data-i18n="btn_duplicate">Duplicar</span>
                    </button>
                    <button onclick="deleteCurrentSlide()" class="tool-btn-lg" data-i18n-title="tip_delete" title="Excluir Slide">
                        <i class="fa-regular fa-trash-can text-red-600 text-lg"></i>
                        <span data-i18n="btn_delete">Excluir</span>
                    </button>
                    <div class="flex flex-col gap-1 px-1">
                        <span class="text-[10px] font-semibold text-gray-500">Layout</span>
                        <select onchange="if(this.value){PointPro.applyLayout(this.value);this.value='';}" class="text-xs border border-gray-300 dark:border-gray-600 rounded px-1.5 py-1 bg-transparent outline-none cursor-pointer">
                            <option value="">Aplicar Layout...</option>
                            <option value="title">Título Principal</option>
                            <option value="titleContent">Título e Conteúdo</option>
                            <option value="twoCols">Duas Colunas</option>
                            <option value="comparison">Comparação</option>
                            <option value="section">Cabeçalho Seção</option>
                            <option value="blank">Em Branco</option>
                        </select>
                    </div>
                </div>
                <span class="ribbon-group-label" data-i18n="group_slides">Slides</span>
            </div>

            <!-- Font -->
            <div class="ribbon-group">
                <div class="ribbon-group-content flex-col justify-center gap-1">
                    <div class="flex items-center gap-1.5">
                        <select onchange="formatDoc('fontName', this.value)" class="text-xs border border-gray-300 dark:border-gray-600 rounded px-2 py-0.5 bg-transparent outline-none w-32 font-medium">
                            <option value="Segoe UI">Segoe UI</option>
                            <option value="Arial">Arial</option>
                            <option value="Calibri">Calibri</option>
                            <option value="Georgia">Georgia</option>
                            <option value="Impact">Impact</option>
                        </select>
                        <select onchange="formatDoc('fontSize', this.value)" class="text-xs border border-gray-300 dark:border-gray-600 rounded px-1.5 py-0.5 bg-transparent outline-none w-14 font-medium">
                            <option value="2">14pt</option>
                            <option value="3">18pt</option>
                            <option value="4">24pt</option>
                            <option value="5" selected>32pt</option>
                            <option value="6">44pt</option>
                            <option value="7">60pt</option>
                        </select>
                    </div>
                    <div class="flex items-center gap-1">
                        <button onclick="formatDoc('bold')" class="tool-btn font-bold" data-i18n-title="tip_bold" title="Negrito"><b>B</b></button>
                        <button onclick="formatDoc('italic')" class="tool-btn italic" data-i18n-title="tip_italic" title="Itálico"><i>I</i></button>
                        <button onclick="formatDoc('underline')" class="tool-btn underline" data-i18n-title="tip_underline" title="Sublinhado"><u>U</u></button>
                        <div class="h-4 w-px bg-gray-300 mx-0.5"></div>
                        <label class="tool-btn cursor-pointer" data-i18n-title="tip_font_color" title="Cor da Fonte">
                            <i class="fa-solid fa-font text-red-600"></i>
                            <input type="color" onchange="formatDoc('foreColor', this.value)" class="hidden">
                        </label>
                        <label class="tool-btn cursor-pointer" data-i18n-title="tip_hilite_color" title="Cor de Fundo">
                            <i class="fa-solid fa-fill-drip text-yellow-500"></i>
                            <input type="color" value="#fef08a" onchange="formatDoc('hiliteColor', this.value)" class="hidden">
                        </label>
                    </div>
                </div>
                <span class="ribbon-group-label" data-i18n="group_font">Fonte</span>
            </div>

            <!-- Paragraph -->
            <div class="ribbon-group">
                <div class="ribbon-group-content flex-col justify-center gap-1">
                    <div class="flex items-center gap-1">
                        <button onmousedown="event.preventDefault()" onclick="formatDoc('insertUnorderedList')" class="tool-btn" data-i18n-title="tip_bullets" title="Marcadores"><i class="fa-solid fa-list-ul"></i></button>
                        <button onmousedown="event.preventDefault()" onclick="formatDoc('insertOrderedList')" class="tool-btn" data-i18n-title="tip_numbering" title="Numeração"><i class="fa-solid fa-list-ol"></i></button>
                    </div>
                    <div class="flex items-center gap-1">
                        <button onmousedown="event.preventDefault()" onclick="formatDoc('justifyLeft')" class="tool-btn" data-i18n-title="tip_align_left" title="Esquerda"><i class="fa-solid fa-align-left"></i></button>
                        <button onmousedown="event.preventDefault()" onclick="formatDoc('justifyCenter')" class="tool-btn" data-i18n-title="tip_align_center" title="Centro"><i class="fa-solid fa-align-center"></i></button>
                        <button onmousedown="event.preventDefault()" onclick="formatDoc('justifyRight')" class="tool-btn" data-i18n-title="tip_align_right" title="Direita"><i class="fa-solid fa-align-right"></i></button>
                    </div>
                </div>
                <span class="ribbon-group-label" data-i18n="group_paragraph">Parágrafo</span>
            </div>

            <!-- Drawing & Insertion -->
            <div class="ribbon-group">
                <div class="ribbon-group-content gap-1.5">
                    <button onclick="addTextBoxToSlide()" class="tool-btn-lg" data-i18n-title="tip_textbox" title="Caixa de Texto">
                        <i class="fa-solid fa-font text-blue-600 text-lg"></i>
                        <span data-i18n="btn_textbox">Caixa Texto</span>
                    </button>
                    <label class="tool-btn-lg cursor-pointer" data-i18n-title="tip_image" title="Inserir Imagem">
                        <i class="fa-regular fa-image text-green-600 text-lg"></i>
                        <span data-i18n="btn_image">Imagem</span>
                        <input type="file" accept="image/*" class="hidden" onchange="insertImageToSlide(event)">
                    </label>
                    <button onclick="insertShape('rect')" class="tool-btn-lg" data-i18n-title="tip_shapes" title="Retângulo">
                        <i class="fa-regular fa-square text-orange-600 text-lg"></i>
                        <span data-i18n="btn_shapes">Formas</span>
                    </button>
                    <button onclick="PointPro.openChartModal()" class="tool-btn-lg" title="Gráfico">
                        <i class="fa-solid fa-chart-column text-purple-600 text-lg"></i>
                        <span data-i18n="btn_chart">Gráfico</span>
                    </button>
                    <div class="flex flex-col gap-1">
                        <div class="flex items-center gap-0.5">
                            <button onclick="PointPro.zOrder('front')" class="tool-btn" title="Trazer para Frente"><i class="fa-solid fa-layer-group text-xs"></i></button>
                            <button onclick="PointPro.alignSelected('center')" class="tool-btn" title="Centralizar no Slide"><i class="fa-solid fa-align-center text-xs"></i></button>
                            <button onclick="PointPro.toggleGroupSelected()" class="tool-btn" title="Agrupar / Desagrupar (Ctrl+G)"><i class="fa-regular fa-object-group text-xs"></i></button>
                        </div>
                        <div class="flex items-center gap-0.5">
                            <button onclick="PointPro.zOrder('back')" class="tool-btn" title="Enviar para Trás"><i class="fa-solid fa-arrow-down-short-wide text-xs"></i></button>
                            <button onclick="PointPro.alignSelected('middle')" class="tool-btn" title="Centralizar Vertical"><i class="fa-solid fa-arrows-up-down text-xs"></i></button>
                            <button onclick="PointPro.deleteSelectedObjects()" class="tool-btn text-red-600" title="Remover Objeto (Del)"><i class="fa-solid fa-eraser text-xs"></i></button>
                        </div>
                    </div>
                </div>
                <span class="ribbon-group-label" data-i18n="group_drawing">Desenho &amp; Objetos</span>
            </div>

            <!-- AI Copilot Group -->
            <div class="ribbon-group">
                <div class="ribbon-group-content gap-2">
                    <button onclick="PointAi.openDeckModal()" class="tool-btn-lg" data-i18n-title="tip_ai_deck" title="Criar Apresentação Completa com IA">
                        <i class="fa-solid fa-wand-magic-sparkles text-amber-500 text-lg"></i>
                        <span data-i18n="btn_ai_deck_ribbon">Criar c/ IA</span>
                    </button>
                    <button onclick="PointAi.openDocModal()" class="tool-btn-lg" data-i18n-title="tip_ai_doc" title="Transformar Texto em Slides">
                        <i class="fa-solid fa-file-lines text-blue-500 text-lg"></i>
                        <span data-i18n="btn_ai_doc_ribbon">Texto p/ Slides</span>
                    </button>
                    <button onclick="PointAi.openEnhanceModal()" class="tool-btn-lg" data-i18n-title="tip_ai_enhance" title="Aprimorar Slide Atual com IA">
                        <i class="fa-solid fa-sparkles text-orange-500 text-lg"></i>
                        <span data-i18n="btn_ai_enhance_ribbon">Aprimorar Slide</span>
                    </button>
                </div>
                <span class="ribbon-group-label" data-i18n="group_ai">Inteligência Artificial</span>
            </div>

        </div>

        <!-- TAB: INSERIR -->
        <div id="tab-insert" class="hidden items-center gap-2 h-full">
            <div class="ribbon-group">
                <div class="ribbon-group-content gap-2">
                    <button onclick="addNewSlide()" class="tool-btn-lg"><i class="fa-solid fa-file-circle-plus text-[#c43e1c] text-lg"></i><span data-i18n="btn_new_slide">Novo Slide</span></button>
                    <button onclick="PointAi.openDocModal()" class="tool-btn-lg" data-i18n-title="tip_ai_doc" title="Transformar Texto em Slides"><i class="fa-solid fa-file-lines text-blue-500 text-lg"></i><span data-i18n="btn_ai_doc_ribbon">Texto p/ Slides</span></button>
                    <button onclick="addTextBoxToSlide()" class="tool-btn-lg"><i class="fa-solid fa-font text-blue-600 text-lg"></i><span data-i18n="btn_text">Texto</span></button>
                    <label class="tool-btn-lg cursor-pointer"><i class="fa-regular fa-image text-green-600 text-lg"></i><span data-i18n="btn_image">Imagem</span><input type="file" accept="image/*" class="hidden" onchange="insertImageToSlide(event)"></label>
                    <button onclick="insertTable()" class="tool-btn-lg"><i class="fa-solid fa-table text-blue-600 text-lg"></i><span data-i18n="btn_table">Tabela</span></button>
                    <button onclick="PointPro.openChartModal()" class="tool-btn-lg"><i class="fa-solid fa-chart-pie text-purple-600 text-lg"></i><span data-i18n="btn_chart">Gráfico</span></button>
                </div>
                <span class="ribbon-group-label" data-i18n="group_elements">Elementos de Slide</span>
            </div>
            <div class="ribbon-group">
                <div id="pptShapeGallery" class="ribbon-group-content gap-1 flex-wrap max-w-[190px]"></div>
                <span class="ribbon-group-label" data-i18n="btn_shapes">10 Formas Vetoriais</span>
            </div>
        </div>

        <!-- TAB: DESIGN -->
        <div id="tab-design" class="hidden items-center gap-2 h-full">
            <div class="ribbon-group">
                <div class="ribbon-group-content gap-2">
                    <button onclick="applySlideTheme('light')" class="theme-card active bg-white text-gray-800" data-i18n="theme_light">Claro</button>
                    <button onclick="applySlideTheme('dark')" class="theme-card bg-slate-900 text-white" data-i18n="theme_dark">Dark Pro</button>
                    <button onclick="applySlideTheme('blue')" class="theme-card bg-blue-800 text-white" data-i18n="theme_blue">Blue</button>
                    <button onclick="applySlideTheme('orange')" class="theme-card bg-orange-700 text-white" data-i18n="theme_orange">Orange</button>
                    <button onclick="applySlideTheme('emerald')" class="theme-card bg-emerald-800 text-white" data-i18n="theme_emerald">Emerald</button>
                </div>
                <span class="ribbon-group-label" data-i18n="group_themes">Temas da Apresentação</span>
            </div>
            <div class="ribbon-group">
                <div class="ribbon-group-content gap-2">
                    <button onclick="PointPro.openMasterModal()" class="tool-btn-lg"><i class="fa-solid fa-layer-group text-[#c43e1c] text-lg"></i><span data-i18n="btn_slide_master">Slide Mestre</span></button>
                </div>
                <span class="ribbon-group-label">Slide Mestre</span>
            </div>
        </div>

        <!-- TAB: TRANSIÇÕES -->
        <div id="tab-transitions" class="hidden items-center gap-2 h-full">
            <div class="ribbon-group">
                <div class="ribbon-group-content gap-2">
                    <select id="pptTransitionSelect" onchange="PointPro.setTransition(this.value, undefined)" class="text-xs border border-gray-300 dark:border-gray-600 rounded px-2 py-1 bg-transparent outline-none"></select>
                    <label class="text-xs flex items-center gap-1">Duração:
                        <input id="pptTransitionDuration" type="number" step="0.1" min="0.1" max="3" value="0.5" onchange="PointPro.setTransition(undefined, this.value)" class="w-14 text-xs border border-gray-300 dark:border-gray-600 rounded px-1.5 py-0.5 bg-transparent">s
                    </label>
                    <button onclick="PointPro.previewTransition()" class="tool-btn-lg"><i class="fa-solid fa-wand-sparkles text-orange-500 text-lg"></i><span>Visualizar</span></button>
                    <button onclick="PointPro.applyTransitionToAll()" class="tool-btn-lg"><i class="fa-solid fa-clone text-blue-600 text-lg"></i><span>Aplicar a Todos</span></button>
                </div>
                <span class="ribbon-group-label" data-i18n="tab_transitions">Transições</span>
            </div>
        </div>

        <!-- TAB: ANIMAÇÕES -->
        <div id="tab-animations" class="hidden items-center gap-2 h-full">
            <div class="ribbon-group">
                <div class="ribbon-group-content gap-2">
                    <select id="pptAnimSelect" onchange="PointPro.setObjectAnimation(this.value)" class="text-xs border border-gray-300 dark:border-gray-600 rounded px-2 py-1 bg-transparent outline-none"></select>
                    <button onclick="PointPro.previewAnimations()" class="tool-btn-lg"><i class="fa-solid fa-star text-amber-500 text-lg"></i><span>Reproduzir Animações</span></button>
                </div>
                <span class="ribbon-group-label" data-i18n="tab_animations">Animações de Objeto</span>
            </div>
        </div>

        <!-- TAB: APRESENTAÇÃO DE SLIDES -->
        <div id="tab-slideshow" class="hidden items-center gap-2 h-full">
            <div class="ribbon-group">
                <div class="ribbon-group-content gap-2">
                    <button onclick="selectSlide(0); startPresentation();" class="tool-btn-lg"><i class="fa-solid fa-play text-green-600 text-lg"></i><span data-i18n="btn_from_start">Do Começo</span></button>
                    <button onclick="startPresentation();" class="tool-btn-lg"><i class="fa-solid fa-forward-step text-blue-600 text-lg"></i><span data-i18n="btn_current_slide">Slide Atual</span></button>
                    <button onclick="PointPro.startPresenterMode();" class="tool-btn-lg"><i class="fa-solid fa-chalkboard-user text-[#c43e1c] text-lg"></i><span data-i18n="btn_presenter">Modo Apresentador</span></button>
                </div>
                <span class="ribbon-group-label" data-i18n="group_start_slideshow">Iniciar Apresentação</span>
            </div>
        </div>

        <!-- TAB: EXIBIR -->
        <div id="tab-view" class="hidden items-center gap-2 h-full">
            <div class="ribbon-group">
                <div class="ribbon-group-content gap-2">
                    <button onclick="toggleDarkMode()" class="tool-btn-lg"><i class="fa-solid fa-circle-half-stroke text-lg"></i><span id="viewTabDarkModeLabel" data-i18n="btn_dark_mode">Modo Escuro</span></button>
                </div>
                <span class="ribbon-group-label" data-i18n="group_view">Exibição</span>
            </div>
        </div>

    </div>

    <!-- 4. Main Workspace (Left Sidebar Thumbnails + Center Slide Canvas) -->
    <div class="flex-1 flex overflow-hidden">
        
        <!-- Left Slides Sidebar Navigator -->
        <aside class="w-48 bg-[#faf9f8] dark:bg-[#1f1f1f] border-r border-gray-300 dark:border-gray-800 p-3 flex flex-col justify-between z-20">
            <div class="space-y-3">
                <div class="flex justify-between items-center text-xs text-gray-500 font-bold uppercase tracking-wider">
                    <span><span data-i18n="sidebar_slides">Slides</span> (<span id="slideCountBadge">1</span>)</span>
                    <div class="flex items-center gap-2">
                        <button onclick="PointAi.openDeckModal()" class="text-amber-600 hover:text-amber-700 text-xs font-bold cursor-pointer" data-i18n-title="tip_ai_deck" title="Criar Apresentação com IA"><i class="fa-solid fa-wand-magic-sparkles"></i></button>
                        <button onclick="addNewSlide()" class="text-[#c43e1c] hover:text-orange-700 text-base font-extrabold cursor-pointer" data-i18n-title="tip_add_slide" title="Adicionar Slide">+</button>
                    </div>
                </div>

                <div id="slidesThumbList" class="space-y-2 max-h-[calc(100vh-180px)] overflow-y-auto pr-1">
                    <!-- Slides gerados via JS -->
                </div>
            </div>

            <button onclick="addNewSlide()" class="w-full py-2 bg-orange-50 text-[#c43e1c] border border-orange-300 hover:bg-[#c43e1c] hover:text-white rounded-lg text-xs font-bold transition-all flex items-center justify-center gap-1 cursor-pointer">
                <i class="fa-solid fa-plus"></i> <span data-i18n="btn_new_slide">Novo Slide</span>
            </button>
        </aside>

        <!-- Center Slide Editor Canvas -->
        <main class="flex-1 p-6 overflow-auto flex flex-col items-center justify-start gap-4 relative select-text">
            <div id="activeSlideCanvas" class="slide-canvas">
                <div contenteditable="true" class="text-4xl font-extrabold mb-4 outline-none text-[#c43e1c]" oninput="handleSlideContentChange()" data-i18n-default="default_slide_title">Título da Apresentação</div>
                <div contenteditable="true" class="text-lg text-gray-600 outline-none" oninput="handleSlideContentChange()" data-i18n-default="default_slide_sub">Clique para adicionar um subtítulo profissional</div>
            </div>

            <!-- Collapsible Speaker Notes (Roteiro do Orador) -->
            <div class="w-full max-w-[960px] bg-white dark:bg-gray-900 border border-gray-300 dark:border-gray-800 rounded-lg shadow-sm overflow-hidden text-xs">
                <div class="px-3 py-2 bg-gray-50 dark:bg-gray-800/80 border-b border-gray-200 dark:border-gray-800 flex items-center justify-between">
                    <div class="flex items-center gap-2 font-bold text-gray-700 dark:text-gray-300 cursor-pointer" onclick="PointAi.toggleSpeakerNotes()">
                        <i class="fa-solid fa-microphone-lines text-orange-600"></i>
                        <span data-i18n="speaker_notes_title">Notas do Orador (Roteiro de Fala)</span>
                        <i id="speakerNotesChevron" class="fa-solid fa-chevron-down text-gray-400 text-[10px] ml-1"></i>
                    </div>
                    <button type="button" id="btnAiGenSpeakerNotes" onclick="PointAi.generateSpeakerNotesForCurrentSlide()" class="px-2 py-0.5 bg-orange-100 hover:bg-orange-200 dark:bg-orange-950/40 text-orange-700 dark:text-orange-300 rounded font-semibold text-[11px] flex items-center gap-1 transition-all cursor-pointer">
                        <i class="fa-solid fa-wand-magic-sparkles mr-1"></i>
                        <span data-i18n="btn_ai_notes">Gerar Roteiro c/ IA</span>
                    </button>
                </div>
                <div id="speakerNotesBody" class="p-2.5">
                    <textarea id="slideSpeakerNotes" rows="2" placeholder="O que o apresentador deve falar neste slide (ou clique em 'Gerar Roteiro c/ IA')..." data-i18n-placeholder="speaker_notes_placeholder" class="w-full bg-gray-50 dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded p-2 text-xs text-gray-800 dark:text-gray-200 resize-y outline-none focus:border-orange-500" oninput="PointAi.handleSpeakerNotesChange(this.value)"></textarea>
                </div>
            </div>
        </main>
    </div>

    <!-- 5. Bottom Status Bar -->
    <footer class="bg-gray-100 dark:bg-gray-900 border-t border-gray-300 dark:border-gray-800 px-4 py-1 text-xs text-gray-600 dark:text-gray-400 flex justify-between items-center select-none z-30">
        <div class="flex items-center gap-4">
            <span id="statusBarSlideIndex"><i class="fa-solid fa-sliders mr-1"></i> Slide 1 de 1</span>
            <span id="statusBarLang"><i class="fa-solid fa-globe mr-1"></i> Português (Brasil)</span>
        </div>
        <div class="flex items-center gap-4">
            <span id="autoSaveIndicator" class="text-green-600 dark:text-green-400 font-semibold"><i class="fa-solid fa-cloud-arrow-up mr-1"></i> <span data-i18n="status_auto_saved">Salvo Localmente</span></span>
            <button onclick="startPresentation()" class="hover:text-[#c43e1c] font-semibold cursor-pointer"><i class="fa-solid fa-expand mr-1"></i> <span data-i18n="status_slideshow">Apresentação de Slides</span></button>
        </div>
    </footer>

    <!-- Fullscreen Presentation Controls -->
    <div id="presentControls" class="hidden fixed bottom-6 left-1/2 -translate-x-1/2 bg-black/80 backdrop-blur text-white px-4 py-2 rounded-full z-50 flex items-center gap-4 text-xs font-semibold">
        <button onclick="prevSlide()" class="hover:text-orange-400 cursor-pointer" data-i18n="ctrl_prev">◀ Anterior</button>
        <span id="presentSlideIndicator">1 / 1</span>
        <button onclick="nextSlide()" class="hover:text-orange-400 cursor-pointer" data-i18n="ctrl_next">Próximo ▶</button>
        <div class="h-3 w-px bg-gray-600"></div>
        <button onclick="togglePresentNotesModal()" class="hover:text-amber-400 cursor-pointer flex items-center gap-1"><i class="fa-solid fa-microphone-lines"></i> <span data-i18n="ctrl_notes">Notas</span></button>
        <div class="h-3 w-px bg-gray-600"></div>
        <button onclick="stopPresentation()" class="hover:text-red-400 font-bold cursor-pointer" data-i18n="ctrl_exit">✕ Sair (ESC)</button>
    </div>

    <!-- Floating Presenter Notes popup when presenting -->
    <div id="presentNotesPopup" class="hidden fixed bottom-20 left-1/2 -translate-x-1/2 max-w-lg w-11/12 bg-gray-900/95 border border-gray-700 text-gray-100 p-4 rounded-xl shadow-2xl z-50 text-xs backdrop-blur">
        <div class="flex items-center justify-between font-bold text-orange-400 mb-2">
            <span class="flex items-center gap-1.5"><i class="fa-solid fa-microphone-lines"></i> <span data-i18n="speaker_notes_title">Roteiro do Orador</span></span>
            <button onclick="togglePresentNotesModal()" class="text-gray-400 hover:text-white">✕</button>
        </div>
        <div id="presentNotesContent" class="leading-relaxed whitespace-pre-wrap max-h-40 overflow-y-auto"></div>
    </div>

    <!-- File Menu Drawer -->
    <div id="fileDrawerModal" class="fixed inset-0 bg-black/60 hidden z-50" onclick="closeFileDrawer()">
        <div class="w-80 h-full bg-[#c43e1c] text-white p-6 shadow-2xl flex flex-col justify-between" onclick="event.stopPropagation()">
            <div class="space-y-4">
                <div class="flex items-center gap-2.5 pb-4 border-b border-orange-400/30">
                    <i class="fa-solid fa-file-powerpoint text-3xl"></i>
                    <div>
                        <h2 class="font-bold text-lg leading-tight">PointClone</h2>
                        <span class="text-xs text-orange-200">OfficeClone® Suite</span>
                    </div>
                </div>

                <div class="space-y-1">
                    <button onclick="resetPresentation(); closeFileDrawer();" class="w-full text-left px-3 py-2.5 hover:bg-[#a03014] rounded-lg text-sm font-semibold flex items-center gap-3 cursor-pointer"><i class="fa-regular fa-file"></i> <span data-i18n="drawer_new">Nova Apresentação</span></button>
                    <label class="w-full text-left px-3 py-2.5 hover:bg-[#a03014] rounded-lg text-sm font-semibold flex items-center gap-3 cursor-pointer">
                        <i class="fa-solid fa-folder-open text-amber-300"></i>
                        <div class="flex flex-col">
                            <span data-i18n="drawer_open">Abrir Apresentação</span>
                            <span class="text-[10px] text-orange-200 font-normal">PPTX, PPT, ODP, PDF, KEY...</span>
                        </div>
                        <input type="file" accept=".pptx,.ppt,.odp,.pdf,.key" class="hidden" onchange="handlePresentationFile(event); closeFileDrawer();">
                    </label>
                    <button onclick="savePresentation(); closeFileDrawer();" class="w-full text-left px-3 py-2.5 hover:bg-[#a03014] rounded-lg text-sm font-semibold flex items-center gap-3 cursor-pointer"><i class="fa-regular fa-floppy-disk"></i> <span data-i18n="drawer_save">Salvar Agora</span></button>
                    <button onclick="PointPro.openCloudManager(); closeFileDrawer();" class="w-full text-left px-3 py-2.5 hover:bg-[#a03014] rounded-lg text-sm font-semibold flex items-center gap-3 cursor-pointer"><i class="fa-solid fa-cloud text-sky-200"></i> <span>OfficeCloud (Nuvem)</span></button>
                    <button onclick="PointPro.exportPptx(); closeFileDrawer();" class="w-full text-left px-3 py-2.5 hover:bg-[#a03014] rounded-lg text-sm font-semibold flex items-center gap-3 cursor-pointer"><i class="fa-solid fa-file-powerpoint text-amber-200"></i> <span>Exportar PowerPoint (.PPTX)</span></button>
                    <button onclick="PointPro.startPresenterMode(); closeFileDrawer();" class="w-full text-left px-3 py-2.5 hover:bg-[#a03014] rounded-lg text-sm font-semibold flex items-center gap-3 cursor-pointer"><i class="fa-solid fa-play"></i> <span data-i18n="drawer_start">Iniciar Apresentação</span></button>
                    <button onclick="downloadAsHtmlSlides(); closeFileDrawer();" class="w-full text-left px-3 py-2.5 hover:bg-[#a03014] rounded-lg text-sm font-semibold flex items-center gap-3 cursor-pointer"><i class="fa-solid fa-file-code text-amber-300"></i> <span data-i18n="drawer_html">Baixar Slides Web (.HTML)</span></button>
                    <button onclick="window.print(); closeFileDrawer();" class="w-full text-left px-3 py-2.5 hover:bg-[#a03014] rounded-lg text-sm font-semibold flex items-center gap-3 cursor-pointer"><i class="fa-solid fa-print text-red-300"></i> <span data-i18n="drawer_pdf">Exportar para PDF</span></button>
                </div>
            </div>

            <div class="pt-4 border-t border-orange-400/30 text-xs text-orange-200" data-i18n="drawer_rights">
                OfficeClone® &copy; 2026. Todos os direitos reservados.
            </div>
        </div>
    </div>

    <script>
        // Internationalization / Bilingue (PT / EN)
        const pointI18n = {
            pt: {
                app_title: "PointClone - Apresentações de Slides",
                default_presentation_title: "Apresentação1",
                back_office: "OfficeClone®",
                autosave_label: "Salvamento Automático",
                status_saved: "Salvo",
                search_placeholder: "Pesquisar nos slides...",
                btn_present: "Apresentar (F5)",
                btn_pdf: "PDF",
                tab_file: "Arquivo",
                tab_home: "Página Inicial",
                tab_insert: "Inserir",
                tab_design: "Design",
                tab_transitions: "Transições",
                tab_animations: "Animações",
                tab_slideshow: "Apresentação",
                tab_view: "Exibir",
                btn_pptx: "PPTX",
                btn_cloud: "Nuvem",
                btn_chart: "Gráfico",
                btn_slide_master: "Slide Mestre",
                btn_presenter: "Modo Apresentador",
                btn_new_slide: "Novo Slide",
                tip_new_slide: "Novo Slide (Ctrl+M)",
                btn_duplicate: "Duplicar",
                tip_duplicate: "Duplicar Slide",
                btn_delete: "Excluir",
                tip_delete: "Excluir Slide",
                group_slides: "Slides",
                tip_bold: "Negrito",
                tip_italic: "Itálico",
                tip_underline: "Sublinhado",
                tip_font_color: "Cor da Fonte",
                tip_hilite_color: "Cor de Fundo",
                group_font: "Fonte",
                tip_bullets: "Marcadores",
                tip_numbering: "Numeração",
                tip_align_left: "Esquerda",
                tip_align_center: "Centro",
                tip_align_right: "Direita",
                group_paragraph: "Parágrafo",
                btn_textbox: "Caixa Texto",
                tip_textbox: "Caixa de Texto",
                btn_image: "Imagem",
                tip_image: "Inserir Imagem",
                btn_shapes: "Formas",
                tip_shapes: "Retângulo / Formas",
                group_drawing: "Desenho",
                btn_text: "Texto",
                btn_circle: "Círculo",
                btn_table: "Tabela",
                group_elements: "Elementos de Slide",
                theme_light: "Claro",
                theme_dark: "Dark Pro",
                theme_blue: "Blue",
                theme_orange: "Orange",
                theme_emerald: "Emerald",
                group_themes: "Temas da Apresentação",
                btn_from_start: "Do Começo",
                btn_current_slide: "Slide Atual",
                group_start_slideshow: "Iniciar Apresentação",
                btn_dark_mode: "Modo Escuro",
                btn_light_mode: "Modo Claro",
                group_view: "Exibição",
                sidebar_slides: "Slides",
                tip_add_slide: "Adicionar Slide",
                default_slide_title: "Título da Apresentação",
                default_slide_sub: "Clique para adicionar um subtítulo profissional",
                new_slide_title: "Novo Slide",
                new_slide_sub: "Adicione tópicos, dados ou gráficos...",
                textbox_placeholder: "Novo bloco de texto editável...",
                status_slide_index: "Slide {curr} de {total}",
                status_lang_name: "Português (Brasil)",
                status_auto_saved: "Salvo Localmente",
                status_slideshow: "Apresentação de Slides",
                ctrl_prev: "◀ Anterior",
                ctrl_next: "Próximo ▶",
                ctrl_exit: "✕ Sair (ESC)",
                btn_open_presentation: "Abrir Apresentação",
                drawer_open: "Abrir Apresentação",
                drawer_html: "Baixar Slides Web (.HTML)",
                drawer_new: "Nova Apresentação",
                drawer_save: "Salvar Agora",
                drawer_start: "Iniciar Apresentação",
                drawer_pdf: "Exportar para PDF",
                drawer_rights: "OfficeClone® © 2026. Todos os direitos reservados.",
                confirm_new: "Deseja iniciar uma nova apresentação?",
                alert_min_slide: "A apresentação deve conter pelo menos 1 slide.",
                btn_ai_deck: "Criar c/ IA",
                btn_ai_enhance: "Aprimorar Slide",
                btn_ai_deck_ribbon: "Criar c/ IA",
                btn_ai_doc_ribbon: "Texto p/ Slides",
                btn_ai_enhance_ribbon: "Aprimorar Slide",
                tip_ai_deck: "Criar Apresentação Completa com IA",
                tip_ai_doc: "Transformar Texto em Slides",
                tip_ai_enhance: "Aprimorar Slide Atual com IA",
                group_ai: "Inteligência Artificial",
                speaker_notes_title: "Notas do Orador (Roteiro de Fala)",
                speaker_notes_placeholder: "O que o apresentador deve falar neste slide (ou gere com a IA)...",
                btn_ai_notes: "Gerar Roteiro c/ IA",
                ctrl_notes: "Notas",
                modal_deck_title: "Criar Apresentação com IA",
                modal_deck_subtitle: "Gere apresentações completas com slides visuais, tópicos e roteiro do orador",
                modal_deck_prompt_label: "Descreva o tema, público-alvo ou objetivo da apresentação:",
                modal_deck_chips_title: "Sugestões Rápidas:",
                modal_deck_slides_label: "Qtd. de Slides:",
                modal_deck_theme_label: "Estilo Visual:",
                modal_deck_mode_label: "Inserção:",
                modal_deck_cost: "Custo: 1 crédito 4U",
                btn_cancel: "Cancelar",
                btn_generate_deck: "Gerar Apresentação ✨",
                modal_doc_title: "Transformar Texto em Slides",
                modal_doc_subtitle: "Converta relatórios, resumos e documentos em tópicos visuais claros",
                modal_doc_label: "Cole o texto, artigo ou resumo do documento:",
                btn_generate_doc_slides: "Transformar em Slides 🪄",
                modal_enhance_title: "Aprimorar Slide Atual com IA",
                modal_enhance_subtitle: "Reescreva textos para máxima persuasão e gere o roteiro do orador",
                modal_enhance_current_label: "Slide Atual:",
                modal_enhance_suggested_label: "Proposta Aprimorada:",
                modal_enhance_tip_title: "Dica de Apresentação:",
                btn_run_enhance: "Analisar e Aprimorar ✨",
                btn_apply_enhance: "Aplicar ao Slide"
            },
            en: {
                app_title: "PointClone - Slide Presentations",
                default_presentation_title: "Presentation1",
                back_office: "OfficeClone®",
                autosave_label: "Auto-save",
                status_saved: "Saved",
                search_placeholder: "Search slides...",
                btn_present: "Present (F5)",
                btn_pdf: "PDF",
                tab_file: "File",
                tab_home: "Home",
                tab_insert: "Insert",
                tab_design: "Design",
                tab_transitions: "Transitions",
                tab_animations: "Animations",
                tab_slideshow: "Slide Show",
                tab_view: "View",
                btn_pptx: "PPTX",
                btn_cloud: "Cloud",
                btn_chart: "Chart",
                btn_slide_master: "Slide Master",
                btn_presenter: "Presenter View",
                btn_new_slide: "New Slide",
                tip_new_slide: "New Slide (Ctrl+M)",
                btn_duplicate: "Duplicate",
                tip_duplicate: "Duplicate Slide",
                btn_delete: "Delete",
                tip_delete: "Delete Slide",
                group_slides: "Slides",
                tip_bold: "Bold",
                tip_italic: "Italic",
                tip_underline: "Underline",
                tip_font_color: "Font Color",
                tip_hilite_color: "Highlight Color",
                group_font: "Font",
                tip_bullets: "Bullets",
                tip_numbering: "Numbering",
                tip_align_left: "Left",
                tip_align_center: "Center",
                tip_align_right: "Right",
                group_paragraph: "Paragraph",
                btn_textbox: "Text Box",
                tip_textbox: "Text Box",
                btn_image: "Image",
                tip_image: "Insert Image",
                btn_shapes: "Shapes",
                tip_shapes: "Rectangle / Shapes",
                group_drawing: "Drawing",
                btn_text: "Text",
                btn_circle: "Circle",
                btn_table: "Table",
                group_elements: "Slide Elements",
                theme_light: "Light",
                theme_dark: "Dark Pro",
                theme_blue: "Blue",
                theme_orange: "Orange",
                theme_emerald: "Emerald",
                group_themes: "Presentation Themes",
                btn_from_start: "From Beginning",
                btn_current_slide: "Current Slide",
                group_start_slideshow: "Start Slide Show",
                btn_dark_mode: "Dark Mode",
                btn_light_mode: "Light Mode",
                group_view: "View",
                sidebar_slides: "Slides",
                tip_add_slide: "Add Slide",
                default_slide_title: "Presentation Title",
                default_slide_sub: "Click to add a professional subtitle",
                new_slide_title: "New Slide",
                new_slide_sub: "Add bullets, data, or charts...",
                textbox_placeholder: "New editable text box...",
                status_slide_index: "Slide {curr} of {total}",
                status_lang_name: "English (US)",
                status_auto_saved: "Saved Locally",
                status_slideshow: "Slide Show",
                ctrl_prev: "◀ Previous",
                ctrl_next: "Next ▶",
                ctrl_exit: "✕ Exit (ESC)",
                btn_open_presentation: "Open Presentation",
                drawer_open: "Open Presentation",
                drawer_html: "Download Web Slides (.HTML)",
                drawer_new: "New Presentation",
                drawer_save: "Save Now",
                drawer_start: "Start Slide Show",
                drawer_pdf: "Export to PDF",
                drawer_rights: "OfficeClone® © 2026. All rights reserved.",
                confirm_new: "Do you want to start a new presentation?",
                alert_min_slide: "The presentation must contain at least 1 slide.",
                btn_ai_deck: "Create w/ AI",
                btn_ai_enhance: "Enhance Slide",
                btn_ai_deck_ribbon: "Create w/ AI",
                btn_ai_doc_ribbon: "Doc to Slides",
                btn_ai_enhance_ribbon: "Enhance Slide",
                tip_ai_deck: "Create Complete Presentation with AI",
                tip_ai_doc: "Transform Text into Slides",
                tip_ai_enhance: "Enhance Current Slide with AI",
                group_ai: "Artificial Intelligence",
                speaker_notes_title: "Speaker Notes (Presentation Script)",
                speaker_notes_placeholder: "What the speaker should say on this slide (or generate with AI)...",
                btn_ai_notes: "Generate Script w/ AI",
                ctrl_notes: "Notes",
                modal_deck_title: "Create Presentation with AI",
                modal_deck_subtitle: "Generate complete presentations with visual slides, bullet points and speaker scripts",
                modal_deck_prompt_label: "Describe the theme, target audience or objective:",
                modal_deck_chips_title: "Quick Suggestions:",
                modal_deck_slides_label: "Slide Count:",
                modal_deck_theme_label: "Visual Theme:",
                modal_deck_mode_label: "Insertion Mode:",
                modal_deck_cost: "Cost: 1 4U credit",
                btn_cancel: "Cancel",
                btn_generate_deck: "Generate Presentation ✨",
                modal_doc_title: "Transform Text into Slides",
                modal_doc_subtitle: "Convert reports, summaries and documents into clear visual slides",
                modal_doc_label: "Paste the document text, article or summary:",
                btn_generate_doc_slides: "Convert into Slides 🪄",
                modal_enhance_title: "Enhance Current Slide with AI",
                modal_enhance_subtitle: "Rewrite texts for maximum persuasiveness and generate speaker notes",
                modal_enhance_current_label: "Current Slide:",
                modal_enhance_suggested_label: "Enhanced Proposal:",
                modal_enhance_tip_title: "Presentation Tip:",
                btn_run_enhance: "Analyze & Enhance ✨",
                btn_apply_enhance: "Apply to Slide"
            }
        };

        let currentLang = 'pt';

        function detectInitialLanguage() {
            const saved = localStorage.getItem('office_lang');
            if (saved === 'en' || saved === 'pt') return saved;
            const nav = (navigator.language || navigator.userLanguage || '').toLowerCase();
            return nav.startsWith('pt') ? 'pt' : 'en';
        }

        function detectInitialLanguage() {
            const saved = localStorage.getItem('officeclone_lang') || localStorage.getItem('office_lang') || localStorage.getItem('4u_lang');
            if (saved === 'en' || saved === 'pt') return saved;
            const nav = (navigator.language || navigator.userLanguage || '').toLowerCase();
            return nav.startsWith('pt') ? 'pt' : 'en';
        }

        function setPointLanguage(lang) {
            currentLang = lang;
            localStorage.setItem('officeclone_lang', lang);
            localStorage.setItem('office_lang', lang);
            localStorage.setItem('4u_lang', lang);
            applyPointTranslations(true);
        }

        function applyPointTranslations(notify = false) {
            const t = pointI18n[currentLang] || pointI18n.pt;
            document.documentElement.setAttribute('data-office-lang', currentLang);
            document.documentElement.lang = currentLang === 'en' ? 'en' : 'pt-BR';
            
            const titleInput = document.getElementById('pptTitleInput');
            if (titleInput && (titleInput.value === 'Apresentação1' || titleInput.value === 'Presentation1')) {
                titleInput.value = t.default_presentation_title;
                document.title = `${t.default_presentation_title} - PointClone`;
            }

            // Buttons visual toggle
            const btnPt = document.getElementById('langBtnPt');
            const btnEn = document.getElementById('langBtnEn');
            if (btnPt && btnEn) {
                if (currentLang === 'pt') {
                    btnPt.className = 'px-2 py-0.5 text-xs font-bold rounded transition-all bg-white text-[#c43e1c] shadow-sm cursor-pointer';
                    btnEn.className = 'px-2 py-0.5 text-xs font-bold rounded transition-all text-gray-600 hover:text-gray-900 cursor-pointer';
                } else {
                    btnPt.className = 'px-2 py-0.5 text-xs font-bold rounded transition-all text-gray-600 hover:text-gray-900 cursor-pointer';
                    btnEn.className = 'px-2 py-0.5 text-xs font-bold rounded transition-all bg-white text-[#c43e1c] shadow-sm cursor-pointer';
                }
            }

            // Translate elements
            document.querySelectorAll('[data-i18n]').forEach(el => {
                const key = el.getAttribute('data-i18n');
                if (t[key]) el.textContent = t[key];
            });

            // Translate attributes
            document.querySelectorAll('[data-i18n-title]').forEach(el => {
                const key = el.getAttribute('data-i18n-title');
                if (t[key]) el.setAttribute('title', t[key]);
            });

            document.querySelectorAll('[data-i18n-placeholder]').forEach(el => {
                const key = el.getAttribute('data-i18n-placeholder');
                if (t[key]) el.setAttribute('placeholder', t[key]);
            });

            // Status bar lang
            const langEl = document.getElementById('statusBarLang');
            if (langEl) {
                langEl.innerHTML = `<i class="fa-solid fa-globe mr-1"></i> ${t.status_lang_name}`;
            }

            // Update save status badge
            const badge = document.getElementById('saveStatusBadge');
            if (badge) badge.textContent = t.status_saved;

            // Update slide index text
            if (typeof renderThumbnails === 'function') {
                renderThumbnails();
            }

            // Update GoogleAuth header UI
            if (window.GoogleAuth && typeof GoogleAuth.renderAuthUI === 'function') {
                GoogleAuth.renderAuthUI();
            }
        }

        let slides = [
            {
                id: 1,
                theme: 'light',
                html: '<div contenteditable="true" class="text-4xl font-extrabold mb-4 outline-none text-[#c43e1c]" oninput="handleSlideContentChange()">Título da Apresentação</div><div contenteditable="true" class="text-lg text-gray-600 outline-none" oninput="handleSlideContentChange()">Clique para adicionar um subtítulo profissional</div>'
            }
        ];
        let currentSlideIndex = 0;

        function switchRibbonTab(tabName) {
            document.querySelectorAll('.ribbon-tab').forEach(t => t.classList.remove('active'));
            const activeTab = document.querySelector(`.ribbon-tab[data-tab="${tabName}"]`);
            if (activeTab) activeTab.classList.add('active');

            ['home', 'insert', 'design', 'transitions', 'animations', 'slideshow', 'view'].forEach(t => {
                const el = document.getElementById(`tab-${t}`);
                if (el) el.classList.add('hidden');
            });
            const target = document.getElementById(`tab-${tabName}`);
            if (target) {
                target.classList.remove('hidden');
                target.classList.add('flex');
            }
        }

        function openFileDrawer() { document.getElementById('fileDrawerModal').classList.remove('hidden'); }
        function closeFileDrawer() { document.getElementById('fileDrawerModal').classList.add('hidden'); }

        function toggleDarkMode() {
            const isDark = document.body.classList.toggle('dark-mode');
            const t = pointI18n[currentLang] || pointI18n.pt;
            const label = document.getElementById('viewTabDarkModeLabel');
            if (label) {
                label.textContent = isDark ? t.btn_light_mode : t.btn_dark_mode;
            }
        }

        function formatDoc(cmd, value = null) {
            document.execCommand(cmd, false, value);
            handleSlideContentChange();
        }

        function renderThumbnails() {
            const list = document.getElementById('slidesThumbList');
            if (!list) return;
            const t = pointI18n[currentLang] || pointI18n.pt;
            list.innerHTML = '';
            document.getElementById('slideCountBadge').textContent = slides.length;
            const indexText = (t.status_slide_index || 'Slide {curr} de {total}')
                .replace('{curr}', currentSlideIndex + 1)
                .replace('{total}', slides.length);
            document.getElementById('statusBarSlideIndex').innerHTML = `<i class="fa-solid fa-sliders mr-1"></i> ${indexText}`;

            slides.forEach((slide, idx) => {
                const card = document.createElement('div');
                card.className = `slide-thumb-card ${idx === currentSlideIndex ? 'active' : ''}`;
                card.onclick = () => selectSlide(idx);

                const isObjSlide = (slide.html || '').includes('ppt-obj');
                const innerStyle = isObjSlide
                    ? 'position: relative; width: 880px; height: 495px; transform: scale(0.125); transform-origin: top left; pointer-events: none; text-align: left;'
                    : 'transform: scale(0.25); transform-origin: center center; width: 340px; pointer-events: none;';
                const thumbExtraStyle = isObjSlide ? 'display:block;padding:0;position:relative;' : '';

                card.innerHTML = `
                    <span class="slide-num">${idx + 1}</span>
                    <div class="slide-thumb" style="${getThemeStyles(slide.theme)}${thumbExtraStyle}">
                        <div style="${innerStyle}">
                            ${slide.html}
                        </div>
                    </div>
                `;
                list.appendChild(card);
            });
        }

        function getThemeStyles(theme) {
            switch(theme) {
                case 'dark': return 'background: #0f172a; color: #f8fafc;';
                case 'blue': return 'background: linear-gradient(135deg, #1e3a8a, #0284c7); color: #ffffff;';
                case 'orange': return 'background: linear-gradient(135deg, #9a3412, #ea580c); color: #ffffff;';
                case 'emerald': return 'background: linear-gradient(135deg, #064e3b, #059669); color: #ffffff;';
                default: return 'background: #ffffff; color: #0f172a;';
            }
        }

        function selectSlide(idx) {
            currentSlideIndex = idx;
            const slide = slides[idx];
            const canvas = document.getElementById('activeSlideCanvas');
            canvas.style = getThemeStyles(slide.theme);
            canvas.innerHTML = slide.html;

            // Speaker notes update
            const notesEl = document.getElementById('slideSpeakerNotes');
            if (notesEl) {
                notesEl.value = (slide && slide.speakerNotes) || '';
            }

            // Presenter notes update
            const presentNotes = document.getElementById('presentNotesContent');
            if (presentNotes) {
                presentNotes.textContent = (slide && slide.speakerNotes) || (currentLang === 'en' ? 'No speaker notes for this slide.' : 'Nenhuma anotação do orador para este slide.');
            }

            renderThumbnails();
            if (window.PointPro) {
                PointPro.refreshSlideRender();
                if (document.body.classList.contains('presentation-mode')) PointPro.syncPresenterSlide();
            }
        }

        function togglePresentNotesModal() {
            const popup = document.getElementById('presentNotesPopup');
            if (!popup) return;
            const isHidden = popup.classList.toggle('hidden');
            if (!isHidden) {
                const cur = slides[currentSlideIndex];
                const content = document.getElementById('presentNotesContent');
                if (content) {
                    content.textContent = (cur && cur.speakerNotes) || (currentLang === 'en' ? 'No speaker notes for this slide.' : 'Nenhuma anotação do orador para este slide.');
                }
            }
        }

        function addNewSlide() {
            const newId = Date.now();
            const t = pointI18n[currentLang] || pointI18n.pt;
            slides.push({
                id: newId,
                theme: (slides[currentSlideIndex] && slides[currentSlideIndex].theme) || 'light',
                speakerNotes: '',
                html: `<div contenteditable="true" class="text-3xl font-bold mb-3 outline-none" oninput="handleSlideContentChange()">${t.new_slide_title}</div><div contenteditable="true" class="text-base text-gray-600 outline-none" oninput="handleSlideContentChange()">${t.new_slide_sub}</div>`
            });
            selectSlide(slides.length - 1);
        }

        function duplicateCurrentSlide() {
            const current = slides[currentSlideIndex];
            slides.splice(currentSlideIndex + 1, 0, {
                id: Date.now(),
                theme: current.theme,
                speakerNotes: current.speakerNotes || '',
                html: current.html
            });
            selectSlide(currentSlideIndex + 1);
        }

        function deleteCurrentSlide() {
            const t = pointI18n[currentLang] || pointI18n.pt;
            if (slides.length <= 1) {
                alert(t.alert_min_slide);
                return;
            }
            slides.splice(currentSlideIndex, 1);
            selectSlide(Math.max(0, currentSlideIndex - 1));
        }

        function handleSlideContentChange() {
            const canvas = document.getElementById('activeSlideCanvas');
            slides[currentSlideIndex].html = window.PointPro ? PointPro.cleanCanvasHtml(canvas) : canvas.innerHTML;
            renderThumbnails();
            savePresentation();
        }

        function applySlideTheme(theme) {
            slides[currentSlideIndex].theme = theme;
            document.querySelectorAll('.theme-card').forEach(c => c.classList.remove('active'));
            const activeCard = document.querySelector(`.theme-card[onclick*="${theme}"]`);
            if (activeCard) activeCard.classList.add('active');
            selectSlide(currentSlideIndex);
            savePresentation();
        }

        function addTextBoxToSlide() {
            if (window.PointPro) { PointPro.addTextBox(); return; }
            const canvas = document.getElementById('activeSlideCanvas');
            const newBox = document.createElement('div');
            const t = pointI18n[currentLang] || pointI18n.pt;
            newBox.contentEditable = "true";
            newBox.className = "text-base p-2 border border-dashed border-gray-300 hover:border-orange-500 rounded my-2 outline-none";
            newBox.textContent = t.textbox_placeholder;
            newBox.oninput = handleSlideContentChange;
            canvas.appendChild(newBox);
            newBox.focus();
            handleSlideContentChange();
        }

        function insertShape(shape) {
            if (window.PointPro) { PointPro.insertShape(shape === 'rect' ? 'rect' : (shape === 'circle' ? 'circle' : shape)); return; }
            const canvas = document.getElementById('activeSlideCanvas');
            const el = document.createElement('div');
            if (shape === 'circle') {
                el.className = "w-24 h-24 rounded-full bg-gradient-to-tr from-orange-500 to-amber-400 my-2 shadow-md";
            } else {
                el.className = "w-32 h-20 rounded-lg bg-gradient-to-tr from-blue-600 to-indigo-500 my-2 shadow-md";
            }
            canvas.appendChild(el);
            handleSlideContentChange();
        }

        function insertTable() {
            if (window.PointPro) { PointPro.insertTableObject(); return; }
            const canvas = document.getElementById('activeSlideCanvas');
            const isEn = (currentLang === 'en');
            const tableHtml = `
                <table style="width:100%; border-collapse:collapse; margin:12px 0; border:1px solid #cbd5e1;">
                    <tr style="background:#f1f5f9; font-weight:bold;">
                        <th style="border:1px solid #cbd5e1; padding:6px;">${isEn ? 'Item' : 'Item'}</th>
                        <th style="border:1px solid #cbd5e1; padding:6px;">${isEn ? 'Qty' : 'Qtd'}</th>
                        <th style="border:1px solid #cbd5e1; padding:6px;">${isEn ? 'Value' : 'Valor'}</th>
                    </tr>
                    <tr>
                        <td style="border:1px solid #cbd5e1; padding:6px;">A</td>
                        <td style="border:1px solid #cbd5e1; padding:6px;">10</td>
                        <td style="border:1px solid #cbd5e1; padding:6px;">${isEn ? '$ 100' : 'R$ 100'}</td>
                    </tr>
                </table>
            `;
            const wrapper = document.createElement('div');
            wrapper.innerHTML = tableHtml;
            canvas.appendChild(wrapper);
            handleSlideContentChange();
        }

        function insertImageToSlide(event) {
            if (window.PointPro) { PointPro.insertImageFromFile(event); return; }
            const file = event.target.files[0];
            if (!file) return;
            const reader = new FileReader();
            reader.onload = function(e) {
                const canvas = document.getElementById('activeSlideCanvas');
                const img = document.createElement('img');
                img.src = e.target.result;
                img.className = "max-h-48 rounded shadow-md my-3 border border-gray-200";
                canvas.appendChild(img);
                handleSlideContentChange();
            };
            reader.readAsDataURL(file);
        }

        function handleTitleChange(val) {
            document.title = `${val} - PointClone`;
            savePresentation();
        }

        const PointStorage = (() => {
            const DB_NAME = 'pointclone_db';
            const STORE = 'presentations';
            let dbPromise = null;
            function openDb() {
                if (typeof indexedDB === 'undefined') return Promise.resolve(null);
                if (!dbPromise) {
                    dbPromise = new Promise((resolve) => {
                        try {
                            const req = indexedDB.open(DB_NAME, 1);
                            req.onupgradeneeded = () => {
                                const db = req.result;
                                if (!db.objectStoreNames.contains(STORE)) {
                                    db.createObjectStore(STORE, { keyPath: 'key' });
                                }
                            };
                            req.onsuccess = () => resolve(req.result);
                            req.onerror = () => resolve(null);
                        } catch (_) { resolve(null); }
                    });
                }
                return dbPromise;
            }
            async function put(key, val) {
                const db = await openDb();
                if (!db) return false;
                return new Promise((resolve) => {
                    try {
                        const tx = db.transaction(STORE, 'readwrite');
                        tx.objectStore(STORE).put({ key, ...val });
                        tx.oncomplete = () => resolve(true);
                        tx.onerror = () => resolve(false);
                    } catch (_) { resolve(false); }
                });
            }
            async function get(key) {
                const db = await openDb();
                if (!db) return null;
                return new Promise((resolve) => {
                    try {
                        const tx = db.transaction(STORE, 'readonly');
                        const req = tx.objectStore(STORE).get(key);
                        req.onsuccess = () => resolve(req.result || null);
                        req.onerror = () => resolve(null);
                    } catch (_) { resolve(null); }
                });
            }
            return { put, get };
        })();

        let _pointIdbWarned = false;
        function setPointSaveBadge(status, text) {
            const badge = document.getElementById('saveStatusBadge');
            if (!badge) return;
            badge.textContent = text;
            badge.style.color = status === 'error' ? '#dc2626' : (status === 'idb' ? '#d97706' : '');
            badge.style.fontWeight = (status === 'error' || status === 'idb') ? '700' : '';
        }

        async function savePresentation() {
            const title = document.getElementById('pptTitleInput')?.value || 'Apresentacao1';
            const savedAt = new Date().toISOString();
            const t = pointI18n[currentLang] || pointI18n.pt;
            let lsOk = false;
            try {
                localStorage.setItem('freeppt_slides', JSON.stringify(slides));
                localStorage.setItem('freeppt_title', title);
                localStorage.setItem('freeppt_saved_at', savedAt);
                lsOk = true;
            } catch (e) {
                console.warn('Point localStorage quota/write error:', e);
            }

            const idbOk = await PointStorage.put('autosave', { slides, title, savedAt });
            if (lsOk) {
                setPointSaveBadge('ok', t.status_saved);
                return true;
            }
            if (idbOk) {
                setPointSaveBadge('idb', 'Salvo (IndexedDB)');
                if (!_pointIdbWarned) {
                    _pointIdbWarned = true;
                    showPointToast('⚠️ Apresentação grande salva no IndexedDB local (limite de localStorage atingido).', 'info');
                }
                return true;
            }
            setPointSaveBadge('error', '⚠️ Erro ao salvar!');
            showPointToast('❌ Falha ao salvar no navegador! Exporte os slides para não perder alterações.', 'error');
            return false;
        }

        function resetPresentation() {
            const t = pointI18n[currentLang] || pointI18n.pt;
            if (confirm(t.confirm_new)) {
                localStorage.removeItem('freeppt_slides');
                slides = [{
                    id: 1,
                    theme: 'light',
                    speakerNotes: '',
                    html: `<div contenteditable="true" class="text-4xl font-extrabold mb-4 outline-none text-[#c43e1c]" oninput="handleSlideContentChange()">${t.default_slide_title}</div><div contenteditable="true" class="text-lg text-gray-600 outline-none" oninput="handleSlideContentChange()">${t.default_slide_sub}</div>`
                }];
                selectSlide(0);
            }
        }

        function startPresentation(fromIdx, isPresenter) {
            if (typeof fromIdx === 'number' && slides[fromIdx]) {
                selectSlide(fromIdx);
            }
            document.body.classList.add('presentation-mode');
            document.getElementById('presentControls').classList.remove('hidden');
            document.getElementById('presentControls').classList.add('flex');
            updatePresentationIndicator();
            if (window.PointPro) PointPro.onEnterSlideshow();
            if (document.documentElement.requestFullscreen && !isPresenter) {
                document.documentElement.requestFullscreen().catch(()=>{});
            }
        }

        function stopPresentation() {
            document.body.classList.remove('presentation-mode');
            document.getElementById('presentControls').classList.add('hidden');
            document.getElementById('presentControls').classList.remove('flex');
            if (window.PointPro) PointPro.onExitSlideshow();
            if (document.exitFullscreen) {
                document.exitFullscreen().catch(()=>{});
            }
        }

        function nextSlide() {
            if (document.body.classList.contains('presentation-mode') && window.PointPro && PointPro.consumeAnimationStep()) {
                return;
            }
            if (currentSlideIndex < slides.length - 1) {
                selectSlide(currentSlideIndex + 1);
                updatePresentationIndicator();
            }
        }

        function prevSlide() {
            if (currentSlideIndex > 0) {
                selectSlide(currentSlideIndex - 1);
                updatePresentationIndicator();
            }
        }

        function updatePresentationIndicator() {
            document.getElementById('presentSlideIndicator').textContent = `${currentSlideIndex + 1} / ${slides.length}`;
        }

        document.addEventListener('DOMContentLoaded', () => {
            currentLang = detectInitialLanguage();
            applyPointTranslations(false);

            const saved = localStorage.getItem('freeppt_slides');
            const savedAtLs = localStorage.getItem('freeppt_saved_at') || '';
            if (saved) {
                try {
                    slides = JSON.parse(saved);
                } catch(e){}
            } else {
                const t = pointI18n[currentLang] || pointI18n.pt;
                slides = [{
                    id: 1,
                    theme: 'light',
                    speakerNotes: '',
                    html: `<div contenteditable="true" class="text-4xl font-extrabold mb-4 outline-none text-[#c43e1c]" oninput="handleSlideContentChange()">${t.default_slide_title}</div><div contenteditable="true" class="text-lg text-gray-600 outline-none" oninput="handleSlideContentChange()">${t.default_slide_sub}</div>`
                }];
            }
            const savedTitle = localStorage.getItem('freeppt_title');
            if (savedTitle) {
                document.getElementById('pptTitleInput').value = savedTitle;
                document.title = `${savedTitle} - PointClone`;
            }
            selectSlide(0);

            if (typeof PointStorage !== 'undefined' && PointStorage.get) {
                PointStorage.get('autosave').then((idbRec) => {
                    if (idbRec && Array.isArray(idbRec.slides) && idbRec.slides.length && (!saved || (idbRec.savedAt && idbRec.savedAt > savedAtLs))) {
                        slides = idbRec.slides;
                        if (idbRec.title) {
                            document.getElementById('pptTitleInput').value = idbRec.title;
                            document.title = `${idbRec.title} - PointClone`;
                        }
                        selectSlide(0);
                        renderThumbnails();
                        if (!saved) setPointSaveBadge('idb', 'Salvo (IndexedDB)');
                    }
                }).catch(() => {});
            }

            window.PointProHost = {
                getSlides: () => slides,
                setSlides: (s) => { slides = s; },
                getCurrentIdx: () => currentSlideIndex,
                setCurrentIdx: (i) => { currentSlideIndex = i; },
                selectSlide,
                addNewSlide,
                renderThumbnails,
                getThemeStyles,
                handleSlideContentChange,
                savePresentation,
                startPresentation,
                stopPresentation,
                nextSlide,
                prevSlide,
                updatePresentationIndicator,
                showPointToast,
                getLang: () => currentLang
            };

            if (window.PointPro) {
                PointPro.init(window.PointProHost);
            }

            if (window.OfficeCloud && typeof OfficeCloud.autoLoadFromUrl === 'function') {
                OfficeCloud.autoLoadFromUrl('point', (doc) => {
                    if (doc && doc.data && window.PointPro) {
                        PointPro.loadPayload(doc.data, doc.id);
                    }
                });
            }

            if (window.GoogleAuth && typeof GoogleAuth.init === 'function') {
                GoogleAuth.init();
            }
        });

        function showPointToast(msg, type = 'success') {
            if (window.PointAi && typeof PointAi.showToast === 'function') {
                PointAi.showToast(msg, type);
            } else if (window.PointAi && typeof PointAi.notify === 'function') {
                PointAi.notify(msg, type);
            } else {
                let toast = document.getElementById('pointFallbackToast');
                if (!toast) {
                    toast = document.createElement('div');
                    toast.id = 'pointFallbackToast';
                    toast.style.cssText = 'position:fixed;bottom:24px;right:24px;background:#c43e1c;color:#fff;padding:10px 18px;border-radius:8px;font-size:12px;font-weight:700;z-index:9999;box-shadow:0 6px 20px rgba(0,0,0,0.25);transition:opacity .25s;';
                    document.body.appendChild(toast);
                }
                toast.textContent = msg;
                toast.style.background = type === 'error' ? '#dc2626' : (type === 'info' ? '#1e293b' : '#c43e1c');
                toast.style.opacity = '1';
                clearTimeout(window.__pointToastTimer);
                window.__pointToastTimer = setTimeout(() => { toast.style.opacity = '0'; }, 3500);
            }
        }

        function escapePointHtml(str) {
            if (!str) return '';
            return String(str)
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#039;');
        }

        async function handlePresentationFile(event) {
            const file = event.target ? event.target.files[0] : event;
            if (!file) return;

            const name = file.name.toLowerCase();
            const docBaseName = file.name.replace(/\.[^/.]+$/, "");
            document.getElementById('pptTitleInput').value = docBaseName;
            document.title = `${docBaseName} - PointClone`;

            showPointToast(`⏳ Abrindo apresentação: ${file.name}...`, 'info');

            // 1. Se for PPTX, tenta ler de forma nativa e instantânea no navegador via JSZip
            if (name.endsWith('.pptx')) {
                try {
                    const parsedSlides = await parsePptxClientSide(file);
                    if (parsedSlides && parsedSlides.length > 0) {
                        slides = parsedSlides;
                        currentSlideIndex = 0;
                        selectSlide(0);
                        renderThumbnails();
                        savePresentation();
                        showPointToast(`✅ Apresentação carregada: ${file.name} (${parsedSlides.length} slides)`, 'success');
                        if (event && event.target) event.target.value = '';
                        return;
                    }
                } catch (clientErr) {
                    console.warn("Leitura client-side falhou, acionando conversor na VPS:", clientErr);
                }
            }

            // 2. Fallback ou formatos legados (.ppt, .odp, .pdf, .key): converte no servidor na VPS
            await convertPresentationViaServer(file);
            if (event && event.target) event.target.value = '';
        }

        async function parsePptxClientSide(file) {
            if (typeof JSZip === 'undefined') {
                throw new Error('JSZip not loaded');
            }
            const zip = await JSZip.loadAsync(file);

            // Read canonical slide dimensions in EMU from ppt/presentation.xml (default 16:9 12192000x6858000)
            let slideW = 12192000;
            let slideH = 6858000;
            const parser = new DOMParser();
            if (zip.file('ppt/presentation.xml')) {
                try {
                    const presXml = await zip.file('ppt/presentation.xml').async('string');
                    const presDoc = parser.parseFromString(presXml, 'text/xml');
                    const sldSz = presDoc.getElementsByTagName('p:sldSz')[0];
                    if (sldSz) {
                        const cx = parseInt(sldSz.getAttribute('cx') || '0', 10);
                        const cy = parseInt(sldSz.getAttribute('cy') || '0', 10);
                        if (cx > 0 && cy > 0) { slideW = cx; slideH = cy; }
                    }
                } catch (_) {}
            }

            // Mapeia slides respeitando a ordem de <p:sldIdLst> em ppt/presentation.xml (fallback numérico)
            const slideFileNames = [];
            let orderedTargets = [];
            if (zip.file('ppt/presentation.xml') && zip.file('ppt/_rels/presentation.xml.rels')) {
                try {
                    const presXml = await zip.file('ppt/presentation.xml').async('string');
                    const presRelsXml = await zip.file('ppt/_rels/presentation.xml.rels').async('string');
                    const presDoc = parser.parseFromString(presXml, 'text/xml');
                    const presRelsDoc = parser.parseFromString(presRelsXml, 'text/xml');
                    const relMap = {};
                    Array.from(presRelsDoc.getElementsByTagName('Relationship')).forEach(r => {
                        relMap[r.getAttribute('Id') || ''] = r.getAttribute('Target') || '';
                    });
                    Array.from(presDoc.getElementsByTagName('p:sldId')).forEach(sldId => {
                        const rId = sldId.getAttribute('r:id') || sldId.getAttribute('id') || '';
                        let target = relMap[rId] || '';
                        if (target) {
                            target = target.replace(/^\/+/, '');
                            if (!target.startsWith('ppt/')) target = 'ppt/' + target;
                            if (zip.file(target)) orderedTargets.push(target);
                        }
                    });
                } catch (_) {}
            }
            if (orderedTargets.length > 0) {
                orderedTargets.forEach((p, idx) => {
                    const m = p.match(/slide([0-9]+)\.xml$/i);
                    slideFileNames.push({ path: p, num: m ? parseInt(m[1], 10) : (idx + 1) });
                });
            } else {
                zip.forEach((relativePath) => {
                    const match = relativePath.match(/^ppt\/slides\/slide([0-9]+)\.xml$/i);
                    if (match) {
                        slideFileNames.push({ path: relativePath, num: parseInt(match[1], 10) });
                    }
                });
                slideFileNames.sort((a, b) => a.num - b.num);
            }

            if (slideFileNames.length === 0) {
                throw new Error('Nenhum slide encontrado no arquivo PPTX.');
            }
            const newSlides = [];

            const extractSolidHex = (parentEl) => {
                if (!parentEl) return null;
                const fill = parentEl.getElementsByTagName('a:solidFill')[0];
                if (!fill) return null;
                const srgb = fill.getElementsByTagName('a:srgbClr')[0];
                const val = srgb ? srgb.getAttribute('val') : null;
                return (val && /^[0-9A-Fa-f]{6}$/.test(val)) ? ('#' + val) : null;
            };

            const extractBox = (el) => {
                const xfrm = el.getElementsByTagName('a:xfrm')[0];
                if (!xfrm) return null;
                const off = xfrm.getElementsByTagName('a:off')[0];
                const ext = xfrm.getElementsByTagName('a:ext')[0];
                if (!off || !ext) return null;
                const x = parseFloat(off.getAttribute('x') || '0');
                const y = parseFloat(off.getAttribute('y') || '0');
                const cx = parseFloat(ext.getAttribute('cx') || '0');
                const cy = parseFloat(ext.getAttribute('cy') || '0');
                if (cx <= 0 || cy <= 0) return null;
                return {
                    leftPct: Math.max(0, Math.min(98, (x / slideW) * 100)).toFixed(2),
                    topPct: Math.max(0, Math.min(98, (y / slideH) * 100)).toFixed(2),
                    widthPct: Math.max(2, Math.min(100, (cx / slideW) * 100)).toFixed(2),
                    heightPct: Math.max(2, Math.min(100, (cy / slideH) * 100)).toFixed(2)
                };
            };

            for (let i = 0; i < slideFileNames.length; i++) {
                const slideItem = slideFileNames[i];
                const xmlText = await zip.file(slideItem.path).async('string');
                const xmlDoc = parser.parseFromString(xmlText, 'text/xml');

                // Extrai notas do orador se existirem
                let notesText = '';
                const notePath = `ppt/notesSlides/notesSlide${slideItem.num}.xml`;
                if (zip.file(notePath)) {
                    try {
                        const noteXml = await zip.file(notePath).async('string');
                        const noteDoc = parser.parseFromString(noteXml, 'text/xml');
                        const noteRuns = noteDoc.getElementsByTagName('a:t');
                        const noteParts = [];
                        for (let n = 0; n < noteRuns.length; n++) {
                            const txt = noteRuns[n].textContent;
                            if (txt && !txt.match(/^[0-9]+$/)) noteParts.push(txt);
                        }
                        notesText = noteParts.join(' ').trim();
                    } catch (ne) {}
                }

                // Indexa imagens do slide por rId para manter correspondência exata em p:pic
                const imgByRelId = {};
                const orderedImages = [];
                const relsPath = `ppt/slides/_rels/slide${slideItem.num}.xml.rels`;
                if (zip.file(relsPath)) {
                    try {
                        const relsXml = await zip.file(relsPath).async('string');
                        const relsDoc = parser.parseFromString(relsXml, 'text/xml');
                        const relNodes = relsDoc.getElementsByTagName('Relationship');
                        for (let r = 0; r < relNodes.length; r++) {
                            const type = relNodes[r].getAttribute('Type') || '';
                            const rId = relNodes[r].getAttribute('Id') || '';
                            if (type.includes('image')) {
                                let target = relNodes[r].getAttribute('Target') || '';
                                target = target.replace(/^\.\.\//, 'ppt/');
                                if (!target.startsWith('ppt/')) target = 'ppt/' + target;
                                if (zip.file(target)) {
                                    const imgData = await zip.file(target).async('base64');
                                    const ext = target.split('.').pop().toLowerCase();
                                    const mime = (ext === 'png') ? 'image/png' : (ext === 'jpg' || ext === 'jpeg') ? 'image/jpeg' : (ext === 'svg' ? 'image/svg+xml' : 'image/png');
                                    const dataUri = `data:${mime};base64,${imgData}`;
                                    if (rId) imgByRelId[rId] = dataUri;
                                    orderedImages.push(dataUri);
                                }
                            }
                        }
                    } catch (re) {}
                }

                const bgEl = xmlDoc.getElementsByTagName('p:bg')[0];
                const bgHex = extractSolidHex(bgEl);
                const spTree = xmlDoc.getElementsByTagName('p:spTree')[0];
                const treeNodes = spTree ? Array.from(spTree.children) : [];
                const positionedBlocks = [];
                let fallbackTitle = '';
                const fallbackBody = [];

                const renderShapeText = (shape) => {
                    const txBody = shape.getElementsByTagName('p:txBody')[0];
                    if (!txBody) return { html: '', text: '' };
                    const paragraphs = txBody.getElementsByTagName('a:p');
                    const pHtmls = [];
                    const pTexts = [];
                    for (let p = 0; p < paragraphs.length; p++) {
                        const pEl = paragraphs[p];
                        const pPr = pEl.getElementsByTagName('a:pPr')[0];
                        const algn = pPr?.getAttribute('algn') || '';
                        const cssAlign = algn === 'ctr' ? 'center' : (algn === 'r' ? 'right' : (algn === 'just' ? 'justify' : 'left'));
                        const runs = pEl.getElementsByTagName('a:r');
                        let runsHtml = '';
                        let plainP = '';
                        if (runs.length > 0) {
                            for (let r = 0; r < runs.length; r++) {
                                const rPr = runs[r].getElementsByTagName('a:rPr')[0];
                                const tEl = runs[r].getElementsByTagName('a:t')[0];
                                const rText = tEl ? tEl.textContent : '';
                                if (!rText) continue;
                                plainP += rText;
                                const isBold = rPr?.getAttribute('b') === '1';
                                const isItalic = rPr?.getAttribute('i') === '1';
                                const sz = parseInt(rPr?.getAttribute('sz') || '0', 10);
                                const px = sz > 0 ? Math.max(10, Math.min(48, Math.round((sz / 100) * 0.85))) : 0;
                                const rColor = extractSolidHex(rPr);
                                const styles = [];
                                if (isBold) styles.push('font-weight:700');
                                if (isItalic) styles.push('font-style:italic');
                                if (px > 0) styles.push(`font-size:${px}px`);
                                if (rColor) styles.push(`color:${rColor}`);
                                runsHtml += styles.length
                                    ? `<span style="${styles.join(';')}">${escapePointHtml(rText)}</span>`
                                    : escapePointHtml(rText);
                            }
                        } else {
                            const ts = pEl.getElementsByTagName('a:t');
                            for (let t = 0; t < ts.length; t++) plainP += ts[t].textContent;
                            runsHtml = escapePointHtml(plainP);
                        }
                        if (plainP.trim()) {
                            pTexts.push(plainP.trim());
                            pHtmls.push(`<p style="text-align:${cssAlign};margin-bottom:4px;line-height:1.3;">${runsHtml}</p>`);
                        }
                    }
                    return { html: pHtmls.join(''), text: pTexts.join(' ') };
                };

                for (const node of treeNodes) {
                    const tag = node.tagName || node.nodeName || '';
                    if (tag === 'p:sp') {
                        const box = extractBox(node);
                        const ph = node.getElementsByTagName('p:ph')[0];
                        const phType = ph ? ph.getAttribute('type') : null;
                        const rendered = renderShapeText(node);
                        const spPr = node.getElementsByTagName('p:spPr')[0];
                        const fillHex = extractSolidHex(spPr);

                        if (rendered.text) {
                            if ((phType === 'title' || phType === 'ctrTitle') && !fallbackTitle) fallbackTitle = rendered.text;
                            else fallbackBody.push(rendered.text);
                        }

                        if (box && (rendered.html || fillHex)) {
                            const leftPx = Math.round((parseFloat(box.leftPct) / 100) * 880);
                            const topPx = Math.round((parseFloat(box.topPct) / 100) * 495);
                            const widthPx = Math.max(40, Math.round((parseFloat(box.widthPct) / 100) * 880));
                            const heightPx = Math.max(24, Math.round((parseFloat(box.heightPct) / 100) * 495));
                            const bgStyle = fillHex ? `background:${fillHex};padding:8px 10px;border-radius:6px;` : 'padding:4px 6px;';
                            const objAttr = fillHex ? `data-obj-type="shape" data-shape="rect" data-fill="${fillHex}"` : 'data-obj-type="text"';
                            positionedBlocks.push(
                                `<div class="ppt-obj" ${objAttr} style="position:absolute;left:${leftPx}px;top:${topPx}px;width:${widthPx}px;height:${heightPx}px;${bgStyle}"><div class="ppt-obj-body outline-none overflow-hidden text-gray-800" contenteditable="true" oninput="handleSlideContentChange()">${rendered.html}</div></div>`
                            );
                        }
                    } else if (tag === 'p:pic') {
                        const box = extractBox(node);
                        const blip = node.getElementsByTagName('a:blip')[0];
                        const rId = blip ? (blip.getAttribute('r:embed') || blip.getAttribute('embed') || '') : '';
                        const src = (rId && imgByRelId[rId]) || orderedImages[0] || '';
                        if (src && box) {
                            const leftPx = Math.round((parseFloat(box.leftPct) / 100) * 880);
                            const topPx = Math.round((parseFloat(box.topPct) / 100) * 495);
                            const widthPx = Math.max(40, Math.round((parseFloat(box.widthPct) / 100) * 880));
                            const heightPx = Math.max(24, Math.round((parseFloat(box.heightPct) / 100) * 495));
                            positionedBlocks.push(
                                `<div class="ppt-obj" data-obj-type="image" style="position:absolute;left:${leftPx}px;top:${topPx}px;width:${widthPx}px;height:${heightPx}px;"><img src="${src}" style="width:100%;height:100%;object-fit:contain;" /></div>`
                            );
                        }
                    }
                }

                let slideHtml = '';
                if (positionedBlocks.length > 0) {
                    const canvasBg = bgHex ? `background:${bgHex};` : '';
                    slideHtml = `<div style="position:absolute;inset:0;overflow:hidden;${canvasBg}">${positionedBlocks.join('')}</div>`;
                } else {
                    if (!fallbackTitle && fallbackBody.length > 0) fallbackTitle = fallbackBody.shift();
                    if (!fallbackTitle) fallbackTitle = `Slide ${i + 1}`;
                    const slideImagesHtml = orderedImages.map(src => `<img src="${src}" class="max-h-48 rounded shadow my-2 object-contain" />`).join('');
                    const bodyHtml = fallbackBody.length > 0
                        ? fallbackBody.map(p => `<p class="mb-2 leading-relaxed">• ${escapePointHtml(p)}</p>`).join('')
                        : `<p class="text-gray-500 italic">${currentLang === 'en' ? 'Click to add slide content' : 'Clique para adicionar tópicos ou conteúdo...'}</p>`;
                    slideHtml = `
                        <div contenteditable="true" class="text-3xl font-extrabold mb-4 outline-none text-[#c43e1c]" oninput="handleSlideContentChange()">${escapePointHtml(fallbackTitle)}</div>
                        ${slideImagesHtml}
                        <div contenteditable="true" class="text-base text-gray-700 outline-none" oninput="handleSlideContentChange()">${bodyHtml}</div>
                    `;
                }

                newSlides.push({
                    id: Date.now() + i,
                    theme: 'light',
                    speakerNotes: notesText,
                    html: slideHtml
                });
            }

            return newSlides;
        }

        async function convertPresentationViaServer(file) {
            showPointToast(`⏳ Convertendo ${file.name} no servidor da VPS...`, 'info');
            try {
                const formData = new FormData();
                formData.append('pptfile', file);
                const res = await fetch('api/convert_presentation.php', { method: 'POST', body: formData });
                const result = await res.json();
                if (result.success && result.slides && result.slides.length > 0) {
                    const newSlides = result.slides.map((s, idx) => {
                        return {
                            id: Date.now() + idx,
                            theme: 'light',
                            speakerNotes: s.speakerNotes || '',
                            html: `
                                <div class="w-full h-full flex flex-col items-center justify-center relative">
                                    <img src="${s.image}" class="max-h-[380px] w-auto max-w-full rounded shadow-md object-contain select-none" />
                                    ${s.text ? `<div contenteditable="true" class="w-full mt-3 p-2 bg-gray-50 dark:bg-gray-800 rounded border border-gray-200 dark:border-gray-700 text-xs text-gray-700 dark:text-gray-200 outline-none" oninput="handleSlideContentChange()">${escapePointHtml(s.text)}</div>` : ''}
                                </div>
                            `
                        };
                    });

                    slides = newSlides;
                    currentSlideIndex = 0;
                    selectSlide(0);
                    renderThumbnails();
                    savePresentation();
                    showPointToast(`✅ Apresentação carregada: ${file.name} (${newSlides.length} slides)`, 'success');
                } else {
                    alert("Erro ao converter apresentação: " + (result.error || "Falha desconhecida."));
                }
            } catch (err) {
                console.error("Erro na conversão remota da apresentação:", err);
                alert("Falha de conexão ao converter apresentação no servidor.");
            }
        }

        function downloadAsHtmlSlides() {
            const title = (document.getElementById('pptTitleInput').value || 'Apresentacao').trim();
            let slidesHtml = '';
            slides.forEach((s, idx) => {
                slidesHtml += `
                <div class="slide" id="slide-${idx+1}">
                    <div class="slide-header">Slide ${idx+1}</div>
                    <div class="slide-content" style="${getThemeStyles(s.theme)}">
                        ${s.html}
                    </div>
                    ${s.speakerNotes ? `<div class="notes"><strong>Notas do Orador:</strong> ${escapePointHtml(s.speakerNotes)}</div>` : ''}
                </div>`;
            });

            const fullHtml = `<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>${escapePointHtml(title)}</title>
<style>
  * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Segoe UI', Arial, sans-serif; }
  body { background: #0f172a; color: #fff; display: flex; flex-direction: column; align-items: center; padding: 40px 15px; }
  .slide { width: 100%; max-width: 960px; margin-bottom: 40px; background: #fff; border-radius: 12px; overflow: hidden; box-shadow: 0 10px 30px rgba(0,0,0,0.5); }
  .slide-header { background: #c43e1c; color: white; padding: 8px 16px; font-weight: bold; font-size: 13px; }
  .slide-content { padding: 40px 50px; min-height: 480px; display: flex; flex-direction: column; justify-content: center; }
  .notes { background: #f8fafc; color: #475569; padding: 12px 20px; font-size: 13px; border-top: 1px solid #e2e8f0; }
  img { max-width: 100%; height: auto; }
</style>
</head>
<body>
  <h1 style="margin-bottom: 30px; font-size: 26px; color: #ea580c;">${escapePointHtml(title)}</h1>
  ${slidesHtml}
</body>
</html>`;

            const blob = new Blob([fullHtml], { type: 'text/html;charset=utf-8' });
            const url = URL.createObjectURL(blob);
            const a = document.createElement('a');
            a.href = url;
            a.download = `${title}.html`;
            a.click();
            URL.revokeObjectURL(url);
            showPointToast('✅ Apresentação baixada como Slides HTML!');
        }

        // Suporte a Arrastar e Soltar (Drag & Drop) de apresentações (.pptx, .ppt, .odp, .pdf)
        window.addEventListener('dragover', (e) => {
            e.preventDefault();
            if (e.dataTransfer) e.dataTransfer.dropEffect = 'copy';
        });
        window.addEventListener('drop', (e) => {
            e.preventDefault();
            if (e.dataTransfer && e.dataTransfer.files && e.dataTransfer.files.length > 0) {
                handlePresentationFile(e.dataTransfer.files[0]);
            }
        });

        document.addEventListener('keydown', (e) => {
            if (e.key === 'F5') { e.preventDefault(); startPresentation(); }
            if (e.key === 'Escape' && document.body.classList.contains('presentation-mode')) stopPresentation();
            if (document.body.classList.contains('presentation-mode')) {
                if (e.key === 'ArrowRight' || e.key === ' ') nextSlide();
                if (e.key === 'ArrowLeft') prevSlide();
            }
        });
    </script>

    <!-- MODAL 1: PROMPT-TO-DECK (Criar Apresentação com IA) -->
    <div id="aiDeckModal" class="fixed inset-0 bg-black/60 hidden z-50 items-center justify-center p-4" onclick="PointAi.closeDeckModal()">
        <div class="bg-white dark:bg-gray-900 border border-gray-300 dark:border-gray-800 rounded-2xl max-w-2xl w-full shadow-2xl overflow-hidden flex flex-col max-h-[90vh]" onclick="event.stopPropagation()">
            <!-- Header -->
            <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-800 flex items-center justify-between bg-gradient-to-r from-orange-500/10 via-amber-500/5 to-transparent">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-gradient-to-tr from-[#c43e1c] to-amber-500 flex items-center justify-center text-white shadow-md">
                        <i class="fa-solid fa-wand-magic-sparkles text-lg"></i>
                    </div>
                    <div>
                        <h3 class="font-bold text-base text-gray-900 dark:text-white" data-i18n="modal_deck_title">Criar Apresentação com IA</h3>
                        <p class="text-xs text-gray-500 dark:text-gray-400" data-i18n="modal_deck_subtitle">Gere apresentações completas com slides visuais, tópicos e roteiro do orador</p>
                    </div>
                </div>
                <button onclick="PointAi.closeDeckModal()" class="text-gray-400 hover:text-gray-700 dark:hover:text-white text-lg cursor-pointer">✕</button>
            </div>

            <!-- Body -->
            <div class="p-6 overflow-y-auto space-y-4">
                <!-- Prompt Textarea -->
                <div>
                    <label class="block text-xs font-bold text-gray-700 dark:text-gray-300 mb-1.5" data-i18n="modal_deck_prompt_label">Descreva o tema, público-alvo ou objetivo da apresentação:</label>
                    <textarea id="aiDeckPromptInput" rows="3" class="w-full text-xs p-3 rounded-lg border border-gray-300 dark:border-gray-700 bg-gray-50 dark:bg-gray-800 text-gray-900 dark:text-white outline-none focus:border-[#c43e1c] focus:ring-1 focus:ring-[#c43e1c]" placeholder="Ex: Pitch deck para captar investimento seed em uma startup de IA na área da saúde, abordando dor do mercado, solução, modelo de negócio e tração..."></textarea>
                </div>

                <!-- Quick Chips -->
                <div>
                    <span class="text-[11px] font-semibold text-gray-500 block mb-1.5">
                        <span data-lang="pt">Sugestões Rápidas:</span>
                        <span data-lang="en">Quick Suggestions:</span>
                    </span>
                    <!-- PT Chips -->
                    <div data-lang="pt" class="flex flex-wrap gap-1.5">
                        <button type="button" onclick="PointAi.setDeckChip('Pitch deck executivo para captação de investimento seed em startup SaaS, abordando problema, solução, modelo de negócio e tração')" class="text-[11px] px-2.5 py-1 rounded-full bg-orange-50 dark:bg-gray-800 text-[#c43e1c] dark:text-orange-400 hover:bg-orange-100 dark:hover:bg-gray-700 border border-orange-200 dark:border-gray-700 cursor-pointer">🚀 Pitch para Investidores</button>
                        <button type="button" onclick="PointAi.setDeckChip('Apresentação executiva de resultados trimestrais (Q1) com métricas de receita, retenção e metas do próximo ciclo')" class="text-[11px] px-2.5 py-1 rounded-full bg-orange-50 dark:bg-gray-800 text-[#c43e1c] dark:text-orange-400 hover:bg-orange-100 dark:hover:bg-gray-700 border border-orange-200 dark:border-gray-700 cursor-pointer">📊 Resultados Trimestrais</button>
                        <button type="button" onclick="PointAi.setDeckChip('Lançamento de novo produto inovador para clientes B2B destacando diferenciais, ROI e segurança')" class="text-[11px] px-2.5 py-1 rounded-full bg-orange-50 dark:bg-gray-800 text-[#c43e1c] dark:text-orange-400 hover:bg-orange-100 dark:hover:bg-gray-700 border border-orange-200 dark:border-gray-700 cursor-pointer">💡 Lançamento de Produto</button>
                        <button type="button" onclick="PointAi.setDeckChip('Workshop executivo sobre Inteligência Artificial Generativa e produtividade corporativa')" class="text-[11px] px-2.5 py-1 rounded-full bg-orange-50 dark:bg-gray-800 text-[#c43e1c] dark:text-orange-400 hover:bg-orange-100 dark:hover:bg-gray-700 border border-orange-200 dark:border-gray-700 cursor-pointer">🎓 Workshop de IA</button>
                    </div>
                    <!-- EN Chips -->
                    <div data-lang="en" class="flex flex-wrap gap-1.5">
                        <button type="button" onclick="PointAi.setDeckChip('Pitch deck for seed investment in an enterprise AI startup, covering market problem, solution, business model, go-to-market and traction')" class="text-[11px] px-2.5 py-1 rounded-full bg-orange-50 dark:bg-gray-800 text-[#c43e1c] dark:text-orange-400 hover:bg-orange-100 dark:hover:bg-gray-700 border border-orange-200 dark:border-gray-700 cursor-pointer">🚀 Investor Pitch Deck</button>
                        <button type="button" onclick="PointAi.setDeckChip('Quarterly business review (Q1) presenting financial metrics, revenue growth, customer retention and next quarter objectives')" class="text-[11px] px-2.5 py-1 rounded-full bg-orange-50 dark:bg-gray-800 text-[#c43e1c] dark:text-orange-400 hover:bg-orange-100 dark:hover:bg-gray-700 border border-orange-200 dark:border-gray-700 cursor-pointer">📊 Q1 Earnings & Goals</button>
                        <button type="button" onclick="PointAi.setDeckChip('Product launch deck for enterprise B2B customers highlighting innovative features, architecture, ROI and benefits')" class="text-[11px] px-2.5 py-1 rounded-full bg-orange-50 dark:bg-gray-800 text-[#c43e1c] dark:text-orange-400 hover:bg-orange-100 dark:hover:bg-gray-700 border border-orange-200 dark:border-gray-700 cursor-pointer">💡 B2B Product Launch</button>
                        <button type="button" onclick="PointAi.setDeckChip('Executive workshop on Generative AI and corporate workplace productivity frameworks')" class="text-[11px] px-2.5 py-1 rounded-full bg-orange-50 dark:bg-gray-800 text-[#c43e1c] dark:text-orange-400 hover:bg-orange-100 dark:hover:bg-gray-700 border border-orange-200 dark:border-gray-700 cursor-pointer">🎓 GenAI Workshop</button>
                    </div>
                </div>

                <!-- Presentation Parameters -->
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 pt-2">
                    <div>
                        <label class="block text-[11px] font-bold text-gray-700 dark:text-gray-300 mb-1" data-i18n="modal_deck_slides_label">Qtd. de Slides:</label>
                        <select id="aiDeckSlidesSelect" class="w-full text-xs p-2 rounded-lg border border-gray-300 dark:border-gray-700 bg-gray-50 dark:bg-gray-800 text-gray-900 dark:text-white outline-none focus:border-[#c43e1c]">
                            <option value="3">3 slides (Pitch Rápido)</option>
                            <option value="4">4 slides (Resumido)</option>
                            <option value="5" selected>5 slides (Padrão Executivo)</option>
                            <option value="6">6 slides (Detalhado)</option>
                            <option value="8">8 slides (Completo)</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-[11px] font-bold text-gray-700 dark:text-gray-300 mb-1" data-i18n="modal_deck_theme_label">Estilo Visual:</label>
                        <select id="aiDeckThemeSelect" class="w-full text-xs p-2 rounded-lg border border-gray-300 dark:border-gray-700 bg-gray-50 dark:bg-gray-800 text-gray-900 dark:text-white outline-none focus:border-[#c43e1c]">
                            <option value="orange" selected>Orange (Laranja Executivo)</option>
                            <option value="blue">Blue (Azul Corporativo)</option>
                            <option value="emerald">Emerald (Verde Sustentável)</option>
                            <option value="dark">Dark Pro (Moderno Escuro)</option>
                            <option value="light">Light (Minimalista Claro)</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-[11px] font-bold text-gray-700 dark:text-gray-300 mb-1" data-i18n="modal_deck_mode_label">Inserção:</label>
                        <select id="aiDeckModeSelect" class="w-full text-xs p-2 rounded-lg border border-gray-300 dark:border-gray-700 bg-gray-50 dark:bg-gray-800 text-gray-900 dark:text-white outline-none focus:border-[#c43e1c]">
                            <option value="replace" selected>Substituir slides atuais</option>
                            <option value="append">Adicionar ao final</option>
                        </select>
                    </div>
                </div>

                <!-- Loader -->
                <div id="aiDeckLoader" class="hidden flex-col items-center justify-center p-6 bg-orange-50/50 dark:bg-gray-800/50 rounded-xl border border-orange-200 dark:border-gray-700 gap-3">
                    <div class="w-8 h-8 border-3 border-orange-500 border-t-transparent rounded-full animate-spin"></div>
                    <span class="ai-loader-text text-xs font-semibold text-gray-700 dark:text-gray-300">Criando slides executivos e roteiros de apresentação...</span>
                    <span class="text-[11px] text-gray-500">Isto leva apenas alguns instantes via GPT-4o mini</span>
                </div>
            </div>

            <!-- Footer -->
            <div class="px-6 py-3.5 bg-gray-50 dark:bg-gray-800/50 border-t border-gray-200 dark:border-gray-800 flex items-center justify-between">
                <div class="flex items-center gap-1.5 text-xs text-gray-500 dark:text-gray-400">
                    <i class="fa-solid fa-coins text-amber-500"></i>
                    <span data-i18n="modal_deck_cost">Custo: 1 crédito 4U</span>
                </div>
                <div class="flex items-center gap-2">
                    <button type="button" onclick="PointAi.closeDeckModal()" class="px-4 py-2 rounded-lg text-xs font-semibold text-gray-600 dark:text-gray-300 hover:bg-gray-200 dark:hover:bg-gray-700 cursor-pointer" data-i18n="btn_cancel">Cancelar</button>
                    <button type="button" onclick="PointAi.runGenerateDeck()" class="px-5 py-2 rounded-lg text-xs font-bold text-white bg-gradient-to-r from-[#c43e1c] to-amber-600 hover:from-[#a03014] hover:to-amber-700 shadow-md flex items-center gap-2 cursor-pointer transition-all">
                        <i class="fa-solid fa-wand-magic-sparkles"></i>
                        <span data-i18n="btn_generate_deck">Gerar Apresentação ✨</span>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- MODAL 2: DOC-TO-SLIDES (Transformar Texto em Slides) -->
    <div id="aiDocModal" class="fixed inset-0 bg-black/60 hidden z-50 items-center justify-center p-4" onclick="PointAi.closeDocModal()">
        <div class="bg-white dark:bg-gray-900 border border-gray-300 dark:border-gray-800 rounded-2xl max-w-2xl w-full shadow-2xl overflow-hidden flex flex-col max-h-[90vh]" onclick="event.stopPropagation()">
            <!-- Header -->
            <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-800 flex items-center justify-between bg-gradient-to-r from-blue-500/10 via-indigo-500/5 to-transparent">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-gradient-to-tr from-blue-600 to-indigo-600 flex items-center justify-center text-white shadow-md">
                        <i class="fa-solid fa-file-lines text-lg"></i>
                    </div>
                    <div>
                        <h3 class="font-bold text-base text-gray-900 dark:text-white" data-i18n="modal_doc_title">Transformar Texto em Slides</h3>
                        <p class="text-xs text-gray-500 dark:text-gray-400" data-i18n="modal_doc_subtitle">Converta relatórios, resumos e documentos em tópicos visuais claros</p>
                    </div>
                </div>
                <button onclick="PointAi.closeDocModal()" class="text-gray-400 hover:text-gray-700 dark:hover:text-white text-lg cursor-pointer">✕</button>
            </div>

            <!-- Body -->
            <div class="p-6 overflow-y-auto space-y-4">
                <div>
                    <label class="block text-xs font-bold text-gray-700 dark:text-gray-300 mb-1.5" data-i18n="modal_doc_label">Cole o texto, artigo ou resumo do documento:</label>
                    <textarea id="aiDocTextInput" rows="6" class="w-full text-xs p-3 rounded-lg border border-gray-300 dark:border-gray-700 bg-gray-50 dark:bg-gray-800 text-gray-900 dark:text-white outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500" placeholder="Cole aqui seu conteúdo longo para que a IA resuma e formate em slides estruturados..."></textarea>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-[11px] font-bold text-gray-700 dark:text-gray-300 mb-1" data-i18n="modal_deck_theme_label">Estilo Visual:</label>
                        <select id="aiDocThemeSelect" class="w-full text-xs p-2 rounded-lg border border-gray-300 dark:border-gray-700 bg-gray-50 dark:bg-gray-800 text-gray-900 dark:text-white outline-none focus:border-blue-500">
                            <option value="orange">Orange (Laranja Executivo)</option>
                            <option value="blue" selected>Blue (Azul Corporativo)</option>
                            <option value="emerald">Emerald (Verde Sustentável)</option>
                            <option value="dark">Dark Pro (Moderno Escuro)</option>
                            <option value="light">Light (Minimalista Claro)</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-gray-700 dark:text-gray-300 mb-1" data-i18n="modal_deck_mode_label">Inserção:</label>
                        <select id="aiDocModeSelect" class="w-full text-xs p-2 rounded-lg border border-gray-300 dark:border-gray-700 bg-gray-50 dark:bg-gray-800 text-gray-900 dark:text-white outline-none focus:border-blue-500">
                            <option value="append" selected>Adicionar ao final</option>
                            <option value="replace">Substituir slides atuais</option>
                        </select>
                    </div>
                </div>

                <!-- Loader -->
                <div id="aiDocLoader" class="hidden flex-col items-center justify-center p-6 bg-blue-50/50 dark:bg-gray-800/50 rounded-xl border border-blue-200 dark:border-gray-700 gap-3">
                    <div class="w-8 h-8 border-3 border-blue-500 border-t-transparent rounded-full animate-spin"></div>
                    <span class="ai-loader-text text-xs font-semibold text-gray-700 dark:text-gray-300">Sintetizando documento em slides executivos...</span>
                </div>
            </div>

            <!-- Footer -->
            <div class="px-6 py-3.5 bg-gray-50 dark:bg-gray-800/50 border-t border-gray-200 dark:border-gray-800 flex items-center justify-between">
                <div class="flex items-center gap-1.5 text-xs text-gray-500 dark:text-gray-400">
                    <i class="fa-solid fa-coins text-amber-500"></i>
                    <span data-i18n="modal_deck_cost">Custo: 1 crédito 4U</span>
                </div>
                <div class="flex items-center gap-2">
                    <button type="button" onclick="PointAi.closeDocModal()" class="px-4 py-2 rounded-lg text-xs font-semibold text-gray-600 dark:text-gray-300 hover:bg-gray-200 dark:hover:bg-gray-700 cursor-pointer" data-i18n="btn_cancel">Cancelar</button>
                    <button type="button" onclick="PointAi.runTextToSlides()" class="px-5 py-2 rounded-lg text-xs font-bold text-white bg-blue-600 hover:bg-blue-700 shadow-md flex items-center gap-2 cursor-pointer transition-all">
                        <i class="fa-solid fa-file-powerpoint"></i>
                        <span data-i18n="btn_generate_doc_slides">Transformar em Slides 🪄</span>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- MODAL 3: ENHANCE SLIDE & SPEAKER NOTES -->
    <div id="aiEnhanceModal" class="fixed inset-0 bg-black/60 hidden z-50 items-center justify-center p-4" onclick="PointAi.closeEnhanceModal()">
        <div class="bg-white dark:bg-gray-900 border border-gray-300 dark:border-gray-800 rounded-2xl max-w-3xl w-full shadow-2xl overflow-hidden flex flex-col max-h-[92vh]" onclick="event.stopPropagation()">
            <!-- Header -->
            <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-800 flex items-center justify-between bg-gradient-to-r from-orange-500/10 via-amber-500/5 to-transparent">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-gradient-to-tr from-orange-500 to-amber-500 flex items-center justify-center text-white shadow-md">
                        <i class="fa-solid fa-sparkles text-lg"></i>
                    </div>
                    <div>
                        <h3 class="font-bold text-base text-gray-900 dark:text-white" data-i18n="modal_enhance_title">Aprimorar Slide Atual com IA</h3>
                        <p class="text-xs text-gray-500 dark:text-gray-400" data-i18n="modal_enhance_subtitle">Reescreva textos para máxima persuasão e gere o roteiro do orador</p>
                    </div>
                </div>
                <button onclick="PointAi.closeEnhanceModal()" class="text-gray-400 hover:text-gray-700 dark:hover:text-white text-lg cursor-pointer">✕</button>
            </div>

            <!-- Body -->
            <div class="p-6 overflow-y-auto space-y-4">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <!-- Current Slide Preview -->
                    <div>
                        <label class="block text-xs font-bold text-gray-700 dark:text-gray-300 mb-1.5" data-i18n="modal_enhance_current_label">Slide Atual:</label>
                        <div class="border border-gray-300 dark:border-gray-700 rounded-xl p-4 bg-gray-50 dark:bg-gray-800 min-h-[180px] max-h-[220px] overflow-hidden relative">
                            <div id="aiEnhanceCurrentPreview" style="transform: scale(0.48); transform-origin: top left; width: 600px; pointer-events: none;"></div>
                        </div>
                    </div>

                    <!-- Enhanced Slide Preview -->
                    <div>
                        <label class="block text-xs font-bold text-orange-600 dark:text-orange-400 mb-1.5 flex items-center gap-1">
                            <i class="fa-solid fa-wand-magic-sparkles"></i> <span data-i18n="modal_enhance_suggested_label">Proposta Aprimorada:</span>
                        </label>
                        <div class="border border-orange-300 dark:border-orange-800 rounded-xl p-4 bg-orange-50/30 dark:bg-gray-800 min-h-[180px] max-h-[220px] overflow-hidden relative">
                            <div id="aiEnhanceOutputPreview" style="transform: scale(0.48); transform-origin: top left; width: 600px; pointer-events: none;">
                                <div class="text-xs text-gray-400 italic">Clique em "Analisar e Aprimorar" para gerar a proposta.</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Loader -->
                <div id="aiEnhanceLoader" class="hidden flex-col items-center justify-center p-6 bg-orange-50/50 dark:bg-gray-800/50 rounded-xl border border-orange-200 dark:border-gray-700 gap-3">
                    <div class="w-8 h-8 border-3 border-orange-500 border-t-transparent rounded-full animate-spin"></div>
                    <span class="ai-loader-text text-xs font-semibold text-gray-700 dark:text-gray-300">Aprimorando textos e roteiro...</span>
                </div>

                <!-- Result Details (Speaker notes + tips) -->
                <div id="aiEnhanceResultBox" class="hidden space-y-3 pt-2">
                    <div class="bg-gray-50 dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-xl p-3">
                        <div class="text-xs font-bold text-gray-700 dark:text-gray-300 mb-1 flex items-center gap-1.5">
                            <i class="fa-solid fa-microphone-lines text-orange-600"></i>
                            <span data-i18n="speaker_notes_title">Roteiro Sugerido para o Orador</span>
                        </div>
                        <p id="aiEnhanceSpeakerNotesOutput" class="text-xs text-gray-800 dark:text-gray-200 leading-relaxed"></p>
                    </div>

                    <div class="bg-amber-50 dark:bg-amber-950/30 border border-amber-200 dark:border-amber-800 rounded-xl p-3 flex items-start gap-2.5 text-xs text-amber-900 dark:text-amber-200">
                        <i class="fa-solid fa-lightbulb text-amber-600 text-sm mt-0.5"></i>
                        <div>
                            <span class="font-bold block" data-i18n="modal_enhance_tip_title">Dica de Apresentação:</span>
                            <span id="aiEnhanceTipsOutput"></span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Footer -->
            <div class="px-6 py-3.5 bg-gray-50 dark:bg-gray-800/50 border-t border-gray-200 dark:border-gray-800 flex items-center justify-between">
                <div class="flex items-center gap-1.5 text-xs text-gray-500 dark:text-gray-400">
                    <i class="fa-solid fa-coins text-amber-500"></i>
                    <span data-i18n="modal_deck_cost">Custo: 1 crédito 4U</span>
                </div>
                <div class="flex items-center gap-2">
                    <button type="button" onclick="PointAi.closeEnhanceModal()" class="px-4 py-2 rounded-lg text-xs font-semibold text-gray-600 dark:text-gray-300 hover:bg-gray-200 dark:hover:bg-gray-700 cursor-pointer" data-i18n="btn_cancel">Cancelar</button>
                    <button type="button" onclick="PointAi.runEnhanceSlide()" class="px-4 py-2 rounded-lg text-xs font-bold text-orange-700 dark:text-orange-300 bg-orange-100 hover:bg-orange-200 border border-orange-300 dark:border-orange-800 cursor-pointer transition-all flex items-center gap-1.5">
                        <i class="fa-solid fa-wand-magic-sparkles"></i>
                        <span data-i18n="btn_run_enhance">Analisar e Aprimorar ✨</span>
                    </button>
                    <button type="button" onclick="PointAi.applyEnhancedSlide()" class="px-5 py-2 rounded-lg text-xs font-bold text-white bg-gradient-to-r from-orange-600 to-amber-600 hover:from-orange-700 hover:to-amber-700 shadow-md flex items-center gap-2 cursor-pointer transition-all">
                        <i class="fa-solid fa-check"></i>
                        <span data-i18n="btn_apply_enhance">Aplicar ao Slide</span>
                    </button>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
