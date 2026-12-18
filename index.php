<?php
header("Cache-Control: no-cache, no-store, must-revalidate");
$assetVersion = time();
?>
<!DOCTYPE html>
<html lang="pt-BR" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title>OfficeClone® — Suíte Completa de Produtividade Web</title>
    <link rel="manifest" href="manifest.json">
    <link rel="icon" type="image/png" sizes="32x32" href="/favicon-32x32.png?v=20261120-2">
    <link rel="icon" type="image/x-icon" href="/favicon.ico?v=20261120-2">
    <link rel="apple-touch-icon" sizes="180x180" href="apple-touch-icon.png">
    <script>window.OFFICE_ASSET_VER = '<?php echo $assetVersion; ?>';</script>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <!-- Google Identity Services (OAuth 2.0) -->
    <script src="https://accounts.google.com/gsi/client" async defer></script>
    <style>
        * { box-sizing: border-box !important; }
        body { font-family: 'Plus Jakarta Sans', system-ui, sans-serif; background: #060911; color: #e2e8f0; overflow-x: hidden; }
        a:focus-visible, button:focus-visible, input:focus-visible, select:focus-visible { outline: 2px solid #38bdf8; outline-offset: 2px; }
        
        .hero-glow-container {
            box-shadow: 0 30px 80px -20px rgba(37, 99, 235, 0.45), 0 0 0 1px rgba(255, 255, 255, 0.12);
        }

        .app-card {
            transition: all 0.28s cubic-bezier(0.16, 1, 0.3, 1);
        }
        .app-card:hover {
            transform: translateY(-5px);
        }

        .app-icon-squircle {
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 16px;
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.5), inset 0 1px 1px rgba(255, 255, 255, 0.3);
            transition: transform 0.25s ease;
        }
        .app-card:hover .app-icon-squircle {
            transform: scale(1.08) rotate(1deg);
        }
    </style>

    <!-- 4u-Labs SEO & Standard Meta -->
    <meta name="description" content="OfficeClone® — Suíte Completa de Produtividade Web — Aplicativo Web gratuito da 4u-Labs em 4u.ia.br.">
    <link rel="canonical" href="https://4u.ia.br/app/office/">
    <meta property="og:type" content="website"><meta property="og:site_name" content="4u-Labs"><meta property="og:url" content="https://4u.ia.br/app/office/"><meta property="og:title" content="OfficeClone® — Suíte Completa de Produtividade Web"><meta property="og:description" content="OfficeClone® — Suíte Completa de Produtividade Web — Aplicativo Web gratuito da 4u-Labs em 4u.ia.br."><meta property="og:image" content="https://4u.ia.br/app/office/icon-512.png">
</head>
<body class="min-h-screen flex flex-col justify-between select-none">

    <!-- Top Navigation Header -->
    <header class="bg-[#0b0f1a]/85 backdrop-blur-md border-b border-gray-800/80 sticky top-0 z-50 py-3 px-4 sm:px-6">
        <div class="max-w-7xl mx-auto flex flex-wrap items-center justify-between gap-3">
            
            <!-- Brand & 3D Logo -->
            <a href="index.php" class="flex items-center gap-3 group">
                <div class="w-10 h-10 flex-shrink-0 group-hover:scale-105 transition-transform">
                    <svg viewBox="0 0 48 48" fill="none" class="w-full h-full drop-shadow-[0_4px_12px_rgba(56,189,248,0.35)]">
                        <ellipse cx="24" cy="43" rx="14" ry="3.5" fill="#000000" opacity="0.35"/>
                        <path d="M24 5L41.3 14.8L24 24.6L6.7 14.8L24 5Z" fill="url(#cubeTopH)"/>
                        <path d="M6.7 14.8L24 24.6V40.2L6.7 30.4V14.8Z" fill="url(#cubeLeftH)"/>
                        <path d="M24 24.6L41.3 14.8V30.4L24 40.2V24.6Z" fill="url(#cubeRightH)"/>
                        <defs>
                            <linearGradient id="cubeTopH" x1="6.7" y1="5" x2="41.3" y2="24.6" gradientUnits="userSpaceOnUse">
                                <stop stop-color="#38bdf8"/>
                                <stop offset="1" stop-color="#0284c7"/>
                            </linearGradient>
                            <linearGradient id="cubeLeftH" x1="6.7" y1="14.8" x2="24" y2="40.2" gradientUnits="userSpaceOnUse">
                                <stop stop-color="#ec4899"/>
                                <stop offset="1" stop-color="#8b5cf6"/>
                            </linearGradient>
                            <linearGradient id="cubeRightH" x1="41.3" y1="14.8" x2="24" y2="40.2" gradientUnits="userSpaceOnUse">
                                <stop stop-color="#fbbf24"/>
                                <stop offset="1" stop-color="#f97316"/>
                            </linearGradient>
                        </defs>
                    </svg>
                </div>
                <div class="flex flex-col">
                    <div class="flex items-center gap-1.5">
                        <span class="font-extrabold text-xl text-white tracking-tight leading-none">Office<span class="text-transparent bg-clip-text bg-gradient-to-r from-blue-400 via-indigo-400 to-purple-400">Clone®</span></span>
                    </div>
                    <span class="text-[10px] text-blue-400/90 font-bold tracking-widest uppercase mt-0.5" data-i18n="suiteTitle">SUÍTE PROFISSIONAL WEB</span>
                </div>
            </a>

            <!-- Quick Links to Apps (Desktop) -->
            <nav class="hidden lg:flex items-center gap-1.5 text-xs font-semibold flex-wrap">
                <a href="excel/index.php" class="px-2 py-1 rounded-lg text-gray-300 hover:text-emerald-400 hover:bg-emerald-500/10 transition-colors">Excel</a>
                <a href="word/index.php" class="px-2 py-1 rounded-lg text-gray-300 hover:text-blue-400 hover:bg-blue-500/10 transition-colors">Word</a>
                <a href="point/index.php" class="px-2 py-1 rounded-lg text-gray-300 hover:text-orange-400 hover:bg-orange-500/10 transition-colors">Point</a>
                <a href="project/index.php" class="px-2 py-1 rounded-lg text-gray-300 hover:text-purple-400 hover:bg-purple-500/10 transition-colors">Project</a>
                <a href="freepdf/index.php" class="px-2 py-1 rounded-lg text-gray-300 hover:text-rose-400 hover:bg-rose-500/10 transition-colors">FreePdf</a>
                <a href="keepai/index.php" class="px-2 py-1 rounded-lg text-gray-300 hover:text-amber-400 hover:bg-amber-500/10 transition-colors">KeepAi</a>
                <a href="visio/index.php" class="px-2 py-1 rounded-lg text-gray-300 hover:text-cyan-400 hover:bg-cyan-500/10 transition-colors">Visio</a>
                <a href="forms/index.php" class="px-2 py-1 rounded-lg text-gray-300 hover:text-teal-400 hover:bg-teal-500/10 transition-colors">Forms</a>
                <a href="access/index.php" class="px-2 py-1 rounded-lg text-gray-300 hover:text-fuchsia-400 hover:bg-fuchsia-500/10 transition-colors">Access</a>
            </nav>

            <!-- Actions: Instalação PWA, Google Auth, Status & Bilingual Switcher -->
            <div class="flex flex-wrap items-center gap-2 sm:gap-3 text-xs font-semibold">
                <!-- Botão de Instalar OfficeClone no Dispositivo -->
                <button type="button" id="btnInstallOffice" onclick="installOfficeCloneApp()" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-gray-800/80 hover:bg-gray-700/80 text-gray-200 hover:text-white border border-gray-700/80 font-bold text-xs shadow-sm transition-all cursor-pointer whitespace-nowrap" title="Instalar OfficeClone (PWA)">
                    <i class="fa-solid fa-download text-xs text-blue-400"></i>
                    <span data-i18n="installApp">Instalar</span>
                </button>

                <!-- Google Auth & Créditos 4U -->
                <div id="googleAuthContainer" class="flex items-center"></div>
                <!-- Seletor de Dois Botões de Idioma (PT e EN) -->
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
            </div>
        </div>
    </header>

    <!-- Main Workspace Dashboard -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 py-8 sm:py-10 flex-1 w-full">
        
        <!-- ========================================== -->
        <!-- HERO SECTION: ARTE OFICIAL EM DESTAQUE     -->
        <!-- ========================================== -->
        <section class="mb-12 relative">
            <!-- Aura / Glow Ambiente Multicolorido -->
            <div class="absolute -inset-1.5 bg-gradient-to-r from-cyan-500/20 via-blue-600/30 to-fuchsia-600/20 rounded-3xl blur-2xl opacity-75 -z-10"></div>
            
            <!-- Moldura em Destaque Absoluto da Arte OfficeClone® -->
            <div class="relative overflow-hidden rounded-2xl md:rounded-3xl border border-blue-500/25 bg-[#0b101d] hero-glow-container transition-all">
                <img id="officeHeroBanner" 
                     src="banner-officeclone-pt.webp?v=<?php echo $assetVersion; ?>" 
                     alt="OfficeClone® - ExcelClone, WordClone, PointClone, ProjectClone, FreePdf, KeepAi" 
                     class="w-full h-auto block select-none rounded-2xl md:rounded-3xl transition-opacity duration-300"
                     width="1024" height="601"
                     loading="eager">
            </div>

            <!-- Faixa Rápida de Vantagens da Suíte (Inspirada no rodapé da arte) -->
            <div class="mt-6 grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-3">
                <div class="flex items-center gap-3 p-3.5 rounded-xl bg-gray-900/60 border border-gray-800/90 hover:border-blue-500/40 transition-colors">
                    <div class="w-9 h-9 rounded-lg bg-blue-500/10 border border-blue-500/25 flex items-center justify-center text-blue-400 text-sm flex-shrink-0">
                        <i class="fa-solid fa-cloud"></i>
                    </div>
                    <div>
                        <div class="text-xs font-bold text-white">Web App</div>
                        <div class="text-[11px] text-gray-400" data-i18n="feat1">Sem instalação</div>
                    </div>
                </div>

                <div class="flex items-center gap-3 p-3.5 rounded-xl bg-gray-900/60 border border-gray-800/90 hover:border-cyan-500/40 transition-colors">
                    <div class="w-9 h-9 rounded-lg bg-cyan-500/10 border border-cyan-500/25 flex items-center justify-center text-cyan-400 text-sm flex-shrink-0">
                        <i class="fa-solid fa-laptop"></i>
                    </div>
                    <div>
                        <div class="text-xs font-bold text-white" data-i18n="feat2Title">Qualquer Dispositivo</div>
                        <div class="text-[11px] text-gray-400" data-i18n="feat2Desc">PC, Tablet & Celular</div>
                    </div>
                </div>

                <div class="flex items-center gap-3 p-3.5 rounded-xl bg-gray-900/60 border border-gray-800/90 hover:border-emerald-500/40 transition-colors">
                    <div class="w-9 h-9 rounded-lg bg-emerald-500/10 border border-emerald-500/25 flex items-center justify-center text-emerald-400 text-sm flex-shrink-0">
                        <i class="fa-solid fa-file-circle-check"></i>
                    </div>
                    <div>
                        <div class="text-xs font-bold text-white" data-i18n="feat3Title">Compatível</div>
                        <div class="text-[11px] text-gray-400" data-i18n="feat3Desc">.xlsx, .docx, .pdf</div>
                    </div>
                </div>

                <div class="flex items-center gap-3 p-3.5 rounded-xl bg-gray-900/60 border border-gray-800/90 hover:border-purple-500/40 transition-colors">
                    <div class="w-9 h-9 rounded-lg bg-purple-500/10 border border-purple-500/25 flex items-center justify-center text-purple-400 text-sm flex-shrink-0">
                        <i class="fa-solid fa-bolt"></i>
                    </div>
                    <div>
                        <div class="text-xs font-bold text-white" data-i18n="feat4Title">Gratuito &amp; Sem Assinatura</div>
                        <div class="text-[11px] text-gray-400" data-i18n="feat4">Sem mensalidades</div>
                    </div>
                </div>

                <div class="col-span-2 sm:col-span-1 flex items-center gap-3 p-3.5 rounded-xl bg-gray-900/60 border border-gray-800/90 hover:border-rose-500/40 transition-colors">
                    <div class="w-9 h-9 rounded-lg bg-rose-500/10 border border-rose-500/25 flex items-center justify-center text-rose-400 text-sm flex-shrink-0">
                        <i class="fa-solid fa-shield-halved"></i>
                    </div>
                    <div>
                        <div class="text-xs font-bold text-white" data-i18n="feat5Title">Seguro & Privado</div>
                        <div class="text-[11px] text-gray-400" data-i18n="feat5">Direto no navegador</div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Section Title & Subheading -->
        <div class="text-center max-w-2xl mx-auto mb-10">
            <h2 class="text-2xl sm:text-3xl font-extrabold text-white mb-2 tracking-tight" data-i18n="mainHeading">Sua Suíte Completa de Produtividade no Navegador</h2>
            <p class="text-xs sm:text-sm text-gray-400" data-i18n="mainDesc">Crie, edite e exporte planilhas, documentos com formatação ABNT, apresentações de slides, projetos Gantt, arquivos PDF e notas inteligentes com IA!</p>
        </div>

        <!-- ========================================== -->
        <!-- OFFICE APPS GRID (6 CARDS: 3x2)            -->
        <!-- ========================================== -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">

            <!-- 1. EXCELCLONE -->
            <a href="excel/index.php" class="app-card group bg-gray-900/50 hover:bg-gray-900/90 border border-gray-800 hover:border-emerald-500/70 p-6 rounded-2xl shadow-xl flex flex-col justify-between relative overflow-hidden">
                <div class="absolute top-0 right-0 w-28 h-28 bg-emerald-500/5 rounded-full blur-2xl pointer-events-none group-hover:bg-emerald-500/20 transition-all"></div>
                <div>
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-14 h-14 app-icon-squircle bg-gradient-to-tr from-emerald-600 via-teal-600 to-green-500 shadow-emerald-500/25 text-white text-2xl font-bold">
                            <i class="fa-solid fa-file-excel"></i>
                        </div>
                        <span class="text-[10px] font-extrabold px-2.5 py-1 rounded-full bg-emerald-500/10 text-emerald-400 border border-emerald-500/20 uppercase tracking-wider" data-i18n="excelBadge">Planilhas</span>
                    </div>
                    <h3 class="text-xl font-bold text-white mb-1 group-hover:text-emerald-400 transition-colors flex items-center gap-2">
                        ExcelClone
                    </h3>
                    <div class="text-xs font-semibold text-emerald-400/90 mb-2" data-i18n="excelSubtitle">Planilhas poderosas e compatíveis</div>
                    <p class="text-xs text-gray-400 leading-relaxed mb-4" data-i18n="excelDesc">Planilhas profissionais completas, fórmulas avançadas, centenas de funções matemáticas e financeiras, gráficos dinâmicos, múltiplos modelos e exportação nativa para .XLSX via SheetJS.</p>
                </div>
                <div class="text-xs font-bold text-emerald-400 flex items-center gap-1.5 group-hover:translate-x-1.5 transition-transform pt-3.5 border-t border-gray-800/80">
                    <span data-i18n="openExcel">Abrir ExcelClone</span> <i class="fa-solid fa-arrow-right text-[10px]"></i>
                </div>
            </a>

            <!-- 2. WORDCLONE -->
            <a href="word/index.php" class="app-card group bg-gray-900/50 hover:bg-gray-900/90 border border-gray-800 hover:border-blue-500/70 p-6 rounded-2xl shadow-xl flex flex-col justify-between relative overflow-hidden">
                <div class="absolute top-0 right-0 w-28 h-28 bg-blue-500/5 rounded-full blur-2xl pointer-events-none group-hover:bg-blue-500/20 transition-all"></div>
                <div>
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-14 h-14 app-icon-squircle bg-gradient-to-tr from-blue-600 via-indigo-600 to-sky-500 shadow-blue-500/25 text-white text-2xl font-bold">
                            <i class="fa-solid fa-file-word"></i>
                        </div>
                        <span class="text-[10px] font-extrabold px-2.5 py-1 rounded-full bg-blue-500/10 text-blue-400 border border-blue-500/20 uppercase tracking-wider" data-i18n="wordBadge">Documentos</span>
                    </div>
                    <h3 class="text-xl font-bold text-white mb-1 group-hover:text-blue-400 transition-colors flex items-center gap-2">
                        WordClone
                    </h3>
                    <div class="text-xs font-semibold text-blue-400/90 mb-2" data-i18n="wordSubtitle">Documentos profissionais e completos</div>
                    <p class="text-xs text-gray-400 leading-relaxed mb-4" data-i18n="wordDesc">Paginação A4 real em tempo real, réguas métricas interativas com margens ABNT, cabeçalho e rodapé editáveis, assistente IA Copilot para minutas e contratos, e exportação legítima para .DOCX.</p>
                </div>
                <div class="text-xs font-bold text-blue-400 flex items-center gap-1.5 group-hover:translate-x-1.5 transition-transform pt-3.5 border-t border-gray-800/80">
                    <span data-i18n="openWord">Abrir WordClone</span> <i class="fa-solid fa-arrow-right text-[10px]"></i>
                </div>
            </a>

            <!-- 3. POINTCLONE -->
            <a href="point/index.php" class="app-card group bg-gray-900/50 hover:bg-gray-900/90 border border-gray-800 hover:border-orange-500/70 p-6 rounded-2xl shadow-xl flex flex-col justify-between relative overflow-hidden">
                <div class="absolute top-0 right-0 w-28 h-28 bg-orange-500/5 rounded-full blur-2xl pointer-events-none group-hover:bg-orange-500/20 transition-all"></div>
                <div>
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-14 h-14 app-icon-squircle bg-gradient-to-tr from-orange-600 via-amber-600 to-red-500 shadow-orange-500/25 text-white text-2xl font-bold">
                            <i class="fa-solid fa-file-powerpoint"></i>
                        </div>
                        <span class="text-[10px] font-extrabold px-2.5 py-1 rounded-full bg-orange-500/10 text-orange-400 border border-orange-500/20 uppercase tracking-wider" data-i18n="pptBadge">Apresentações</span>
                    </div>
                    <h3 class="text-xl font-bold text-white mb-1 group-hover:text-orange-400 transition-colors flex items-center gap-2">
                        PointClone
                    </h3>
                    <div class="text-xs font-semibold text-orange-400/90 mb-2" data-i18n="pptSubtitle">Apresentações incríveis e modernas</div>
                    <p class="text-xs text-gray-400 leading-relaxed mb-4" data-i18n="pptDesc">Criador de apresentações visuais em proporção widescreen 16:9, biblioteca de temas de cores modernos, caixas de texto extras, imagens, transições fluidas e modo apresentação em tela cheia (F5).</p>
                </div>
                <div class="text-xs font-bold text-orange-400 flex items-center gap-1.5 group-hover:translate-x-1.5 transition-transform pt-3.5 border-t border-gray-800/80">
                    <span data-i18n="openPpt">Abrir PointClone</span> <i class="fa-solid fa-arrow-right text-[10px]"></i>
                </div>
            </a>

            <!-- 4. PROJECTCLONE -->
            <a href="project/index.php" class="app-card group bg-gray-900/50 hover:bg-gray-900/90 border border-gray-800 hover:border-purple-500/70 p-6 rounded-2xl shadow-xl flex flex-col justify-between relative overflow-hidden">
                <div class="absolute top-0 right-0 w-28 h-28 bg-purple-500/5 rounded-full blur-2xl pointer-events-none group-hover:bg-purple-500/20 transition-all"></div>
                <div>
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-14 h-14 app-icon-squircle bg-gradient-to-tr from-purple-600 via-indigo-600 to-violet-500 shadow-purple-500/25 text-white text-2xl font-bold">
                            <i class="fa-solid fa-chart-gantt"></i>
                        </div>
                        <span class="text-[10px] font-extrabold px-2.5 py-1 rounded-full bg-purple-500/10 text-purple-400 border border-purple-500/20 uppercase tracking-wider" data-i18n="projectBadge">Projetos</span>
                    </div>
                    <h3 class="text-xl font-bold text-white mb-1 group-hover:text-purple-400 transition-colors flex items-center gap-2">
                        ProjectClone
                    </h3>
                    <div class="text-xs font-semibold text-purple-400/90 mb-2" data-i18n="projectSubtitle">Planejamento de projetos de forma simples</div>
                    <p class="text-xs text-gray-400 leading-relaxed mb-4" data-i18n="projectDesc">Gestão ágil e profissional com Gráfico de Gantt interativo, visualização Kanban, controle de dependências entre tarefas, gestão de equipe, linha do tempo e sincronização na nuvem.</p>
                </div>
                <div class="text-xs font-bold text-purple-400 flex items-center gap-1.5 group-hover:translate-x-1.5 transition-transform pt-3.5 border-t border-gray-800/80">
                    <span data-i18n="openProject">Abrir ProjectClone</span> <i class="fa-solid fa-arrow-right text-[10px]"></i>
                </div>
            </a>

            <!-- 5. FREEPDF -->
            <a href="freepdf/index.php" class="app-card group bg-gray-900/50 hover:bg-gray-900/90 border border-gray-800 hover:border-rose-500/70 p-6 rounded-2xl shadow-xl flex flex-col justify-between relative overflow-hidden">
                <div class="absolute top-0 right-0 w-28 h-28 bg-rose-500/5 rounded-full blur-2xl pointer-events-none group-hover:bg-rose-500/20 transition-all"></div>
                <div>
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-14 h-14 app-icon-squircle bg-gradient-to-tr from-rose-600 via-red-600 to-pink-500 shadow-rose-500/25 text-white text-2xl font-bold">
                            <i class="fa-solid fa-file-pdf"></i>
                        </div>
                        <span class="text-[10px] font-extrabold px-2.5 py-1 rounded-full bg-rose-500/10 text-rose-400 border border-rose-500/20 uppercase tracking-wider" data-i18n="pdfBadge">PDF Studio</span>
                    </div>
                    <h3 class="text-xl font-bold text-white mb-1 group-hover:text-rose-400 transition-colors flex items-center gap-2">
                        FreePdf
                    </h3>
                    <div class="text-xs font-semibold text-rose-400/90 mb-2" data-i18n="pdfSubtitle">Visualize, edite e converta arquivos PDF</div>
                    <p class="text-xs text-gray-400 leading-relaxed mb-4" data-i18n="pdfDesc">Visualizador, editor e anotador de arquivos PDF com barra vertical de desenho (rabisco, reta, seta, formas geométricas), caneta marca-texto translúcida, notas e conversão rápida.</p>
                </div>
                <div class="text-xs font-bold text-rose-400 flex items-center gap-1.5 group-hover:translate-x-1.5 transition-transform pt-3.5 border-t border-gray-800/80">
                    <span data-i18n="openPdf">Abrir FreePdf</span> <i class="fa-solid fa-arrow-right text-[10px]"></i>
                </div>
            </a>

            <!-- 6. KEEPAI -->
            <a href="keepai/index.php" class="app-card group bg-gray-900/50 hover:bg-gray-900/90 border border-gray-800 hover:border-amber-500/70 p-6 rounded-2xl shadow-xl flex flex-col justify-between relative overflow-hidden">
                <div class="absolute top-0 right-0 w-28 h-28 bg-amber-500/5 rounded-full blur-2xl pointer-events-none group-hover:bg-amber-500/20 transition-all"></div>
                <div>
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-14 h-14 app-icon-squircle bg-gradient-to-tr from-amber-500 via-yellow-500 to-orange-400 shadow-amber-500/25 text-white text-2xl font-bold">
                            <i class="fa-solid fa-lightbulb"></i>
                        </div>
                        <span class="text-[10px] font-extrabold px-2.5 py-1 rounded-full bg-amber-500/10 text-amber-400 border border-amber-500/20 uppercase tracking-wider" data-i18n="keepBadge">Notas &amp; IA</span>
                    </div>
                    <h3 class="text-xl font-bold text-white mb-1 group-hover:text-amber-400 transition-colors flex items-center gap-2">
                        KeepAi
                    </h3>
                    <div class="text-xs font-semibold text-amber-400/90 mb-2" data-i18n="keepSubtitle">Notas inteligentes com o poder da IA</div>
                    <p class="text-xs text-gray-400 leading-relaxed mb-4" data-i18n="keepDesc">Organize suas ideias em notas coloridas, checklists interativos, fixação de prioridades no topo e assistente inteligente de IA para resumir, redigir e estruturar ideias.</p>
                </div>
                <div class="text-xs font-bold text-amber-400 flex items-center gap-1.5 group-hover:translate-x-1.5 transition-transform pt-3.5 border-t border-gray-800/80">
                    <span data-i18n="openKeep">Abrir KeepAi</span> <i class="fa-solid fa-arrow-right text-[10px]"></i>
                </div>
            </a>

            <!-- 7. VISIOCLONE -->
            <a href="visio/index.php" class="app-card group bg-gray-900/50 hover:bg-gray-900/90 border border-gray-800 hover:border-cyan-500/70 p-6 rounded-2xl shadow-xl flex flex-col justify-between relative overflow-hidden">
                <div class="absolute top-0 right-0 w-28 h-28 bg-cyan-500/5 rounded-full blur-2xl pointer-events-none group-hover:bg-cyan-500/20 transition-all"></div>
                <div>
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-14 h-14 app-icon-squircle bg-gradient-to-tr from-cyan-600 via-sky-500 to-blue-600 shadow-cyan-500/25 text-white text-2xl font-bold">
                            <i class="fa-solid fa-diagram-project"></i>
                        </div>
                        <span class="text-[10px] font-extrabold px-2.5 py-1 rounded-full bg-cyan-500/10 text-cyan-400 border border-cyan-500/20 uppercase tracking-wider" data-i18n="visioBadge">Diagramas</span>
                    </div>
                    <h3 class="text-xl font-bold text-white mb-1 group-hover:text-cyan-400 transition-colors flex items-center gap-2">
                        VisioClone
                    </h3>
                    <div class="text-xs font-semibold text-cyan-400/90 mb-2" data-i18n="visioSubtitle">Fluxogramas, BPMN e arquitetura</div>
                    <p class="text-xs text-gray-400 leading-relaxed mb-4" data-i18n="visioDesc">Estúdio vetorial para fluxogramas, organogramas, diagramas BPMN, rede e UML com conectores automáticos, gerador por código Mermaid e exportação .VSDX / SVG / PNG.</p>
                </div>
                <div class="text-xs font-bold text-cyan-400 flex items-center gap-1.5 group-hover:translate-x-1.5 transition-transform pt-3.5 border-t border-gray-800/80">
                    <span data-i18n="openVisio">Abrir VisioClone</span> <i class="fa-solid fa-arrow-right text-[10px]"></i>
                </div>
            </a>

            <!-- 8. FORMSCLONE -->
            <a href="forms/index.php" class="app-card group bg-gray-900/50 hover:bg-gray-900/90 border border-gray-800 hover:border-teal-500/70 p-6 rounded-2xl shadow-xl flex flex-col justify-between relative overflow-hidden">
                <div class="absolute top-0 right-0 w-28 h-28 bg-teal-500/5 rounded-full blur-2xl pointer-events-none group-hover:bg-teal-500/20 transition-all"></div>
                <div>
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-14 h-14 app-icon-squircle bg-gradient-to-tr from-teal-600 via-emerald-500 to-cyan-500 shadow-teal-500/25 text-white text-2xl font-bold">
                            <i class="fa-solid fa-list-check"></i>
                        </div>
                        <span class="text-[10px] font-extrabold px-2.5 py-1 rounded-full bg-teal-500/10 text-teal-400 border border-teal-500/20 uppercase tracking-wider" data-i18n="formsBadge">Formulários</span>
                    </div>
                    <h3 class="text-xl font-bold text-white mb-1 group-hover:text-teal-400 transition-colors flex items-center gap-2">
                        FormsClone
                    </h3>
                    <div class="text-xs font-semibold text-teal-400/90 mb-2" data-i18n="formsSubtitle">Pesquisas, quizzes e coleta em nuvem</div>
                    <p class="text-xs text-gray-400 leading-relaxed mb-4" data-i18n="formsDesc">Crie formulários e provas com pontuação automática, gere link público para respostas em tempo real, acompanhe gráficos Analytics e exporte direto para .XLSX / ExcelClone.</p>
                </div>
                <div class="text-xs font-bold text-teal-400 flex items-center gap-1.5 group-hover:translate-x-1.5 transition-transform pt-3.5 border-t border-gray-800/80">
                    <span data-i18n="openForms">Abrir FormsClone</span> <i class="fa-solid fa-arrow-right text-[10px]"></i>
                </div>
            </a>

            <!-- 9. ACCESSCLONE -->
            <a href="access/index.php" class="app-card group bg-gray-900/50 hover:bg-gray-900/90 border border-gray-800 hover:border-fuchsia-500/70 p-6 rounded-2xl shadow-xl flex flex-col justify-between relative overflow-hidden">
                <div class="absolute top-0 right-0 w-28 h-28 bg-fuchsia-500/5 rounded-full blur-2xl pointer-events-none group-hover:bg-fuchsia-500/20 transition-all"></div>
                <div>
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-14 h-14 app-icon-squircle bg-gradient-to-tr from-fuchsia-600 via-pink-600 to-rose-500 shadow-fuchsia-500/25 text-white text-2xl font-bold">
                            <i class="fa-solid fa-database"></i>
                        </div>
                        <span class="text-[10px] font-extrabold px-2.5 py-1 rounded-full bg-fuchsia-500/10 text-fuchsia-400 border border-fuchsia-500/20 uppercase tracking-wider" data-i18n="accessBadge">Banco de Dados</span>
                    </div>
                    <h3 class="text-xl font-bold text-white mb-1 group-hover:text-fuchsia-400 transition-colors flex items-center gap-2">
                        AccessClone
                    </h3>
                    <div class="text-xs font-semibold text-fuchsia-400/90 mb-2" data-i18n="accessSubtitle">Banco de dados relacional & SQL</div>
                    <p class="text-xs text-gray-400 leading-relaxed mb-4" data-i18n="accessDesc">Tabelas relacionais PK/FK, diagrama visual ER, construtor de consultas SQL (SELECT/JOIN/GROUP BY), formulários automáticos de cadastro e relatórios imprimíveis com exportação XLSX.</p>
                </div>
                <div class="text-xs font-bold text-fuchsia-400 flex items-center gap-1.5 group-hover:translate-x-1.5 transition-transform pt-3.5 border-t border-gray-800/80">
                    <span data-i18n="openAccess">Abrir AccessClone</span> <i class="fa-solid fa-arrow-right text-[10px]"></i>
                </div>
            </a>

        </div>

        <!-- ========================================== -->
        <!-- UNIFIED CLOUD DRIVE ("MEUS DOCUMENTOS")    -->
        <!-- ========================================== -->
        <section id="officeCloudSection" class="mt-12 bg-gray-900/50 border border-gray-800/90 rounded-3xl p-6 shadow-2xl">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-5">
                <div>
                    <h3 class="text-lg sm:text-xl font-extrabold text-white flex items-center gap-2">
                        <span class="text-sky-400"><i class="fa-solid fa-cloud"></i></span>
                        <span data-i18n="cloudHeading">Meus Documentos (OfficeCloud)</span>
                    </h3>
                    <p class="text-xs text-gray-400 mt-0.5" data-i18n="cloudSub">Todos os arquivos salvos na nuvem da suíte ficam sincronizados aqui para abrir de qualquer dispositivo.</p>
                </div>
                <div class="flex flex-wrap items-center gap-2">
                    <div class="relative">
                        <i class="fa-solid fa-magnifying-glass text-gray-500 text-xs absolute left-3 top-1/2 -translate-y-1/2"></i>
                        <input type="text" id="cloudSearchInput" oninput="renderHubCloudDocs()" placeholder="Buscar arquivos..." data-i18n-placeholder="cloudSearchPh" class="bg-gray-950/80 border border-gray-700/80 rounded-xl pl-8 pr-3 py-1.5 text-xs text-gray-200 focus:border-sky-500 outline-none w-48 sm:w-56">
                    </div>
                    <button type="button" onclick="renderHubCloudDocs(true)" class="px-3 py-1.5 rounded-xl bg-gray-800 hover:bg-gray-700 border border-gray-700 text-xs font-bold text-gray-200 flex items-center gap-1.5 cursor-pointer">
                        <i class="fa-solid fa-rotate text-sky-400"></i>
                        <span data-i18n="cloudRefresh">Atualizar</span>
                    </button>
                </div>
            </div>

            <div id="cloudFilterChips" class="flex flex-wrap items-center gap-1.5 mb-5 text-xs font-bold">
                <button type="button" data-cloud-app="" onclick="setHubCloudFilter('')" class="cloud-chip active px-3 py-1 rounded-full bg-sky-600 text-white cursor-pointer" data-i18n="cloudAll">Todos</button>
                <button type="button" data-cloud-app="word" onclick="setHubCloudFilter('word')" class="cloud-chip px-3 py-1 rounded-full bg-gray-800/80 text-gray-300 hover:bg-gray-700 cursor-pointer">Word</button>
                <button type="button" data-cloud-app="excel" onclick="setHubCloudFilter('excel')" class="cloud-chip px-3 py-1 rounded-full bg-gray-800/80 text-gray-300 hover:bg-gray-700 cursor-pointer">Excel</button>
                <button type="button" data-cloud-app="point" onclick="setHubCloudFilter('point')" class="cloud-chip px-3 py-1 rounded-full bg-gray-800/80 text-gray-300 hover:bg-gray-700 cursor-pointer">Point</button>
                <button type="button" data-cloud-app="project" onclick="setHubCloudFilter('project')" class="cloud-chip px-3 py-1 rounded-full bg-gray-800/80 text-gray-300 hover:bg-gray-700 cursor-pointer">Project</button>
                <button type="button" data-cloud-app="freepdf" onclick="setHubCloudFilter('freepdf')" class="cloud-chip px-3 py-1 rounded-full bg-gray-800/80 text-gray-300 hover:bg-gray-700 cursor-pointer">FreePDF</button>
                <button type="button" data-cloud-app="keepai" onclick="setHubCloudFilter('keepai')" class="cloud-chip px-3 py-1 rounded-full bg-gray-800/80 text-gray-300 hover:bg-gray-700 cursor-pointer">KeepAi</button>
                <button type="button" data-cloud-app="visio" onclick="setHubCloudFilter('visio')" class="cloud-chip px-3 py-1 rounded-full bg-gray-800/80 text-gray-300 hover:bg-gray-700 cursor-pointer">Visio</button>
                <button type="button" data-cloud-app="forms" onclick="setHubCloudFilter('forms')" class="cloud-chip px-3 py-1 rounded-full bg-gray-800/80 text-gray-300 hover:bg-gray-700 cursor-pointer">Forms</button>
                <button type="button" data-cloud-app="access" onclick="setHubCloudFilter('access')" class="cloud-chip px-3 py-1 rounded-full bg-gray-800/80 text-gray-300 hover:bg-gray-700 cursor-pointer">Access</button>
            </div>

            <div id="hubCloudDocsList" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3">
                <div class="col-span-full text-center py-8 text-xs text-gray-500">Carregando arquivos da nuvem...</div>
            </div>
        </section>
    </main>

    <!-- Institutional Footer -->
    <footer class="bg-[#0b0f1a] border-t border-gray-800/80 py-6 px-4 sm:px-6 text-center text-xs text-gray-500">
        <div class="max-w-7xl mx-auto flex flex-col md:flex-row items-center justify-between gap-4">
            <div class="flex items-center gap-2">
                <span class="font-bold text-gray-400">OfficeClone®</span> &bull; <span>&copy; <?php echo date("Y"); ?> <span data-i18n="rights">Todos os direitos reservados.</span></span>
            </div>
            <div class="flex items-center gap-4 font-semibold text-gray-400">
                <a href="privacidade.php" target="_blank" class="hover:text-blue-400 transition-colors" data-i18n="privacy">Privacidade</a>
                <span>•</span>
                <a href="termos.php" target="_blank" class="hover:text-blue-400 transition-colors" data-i18n="terms">Termos</a>
                <span>•</span>
                <a href="suporte.php" target="_blank" class="hover:text-blue-400 transition-colors" data-i18n="support">Suporte</a>
            </div>
        </div>
    </footer>

    <!-- Bilingual i18n Translation Script with Auto-detection & Banner Sync -->
    <script>
        function detectInitialLanguage() {
            const saved = localStorage.getItem('officeclone_lang') || localStorage.getItem('office_lang') || localStorage.getItem('4u_lang');
            if (saved === 'pt' || saved === 'en') {
                return saved;
            }
            // Deteccao automatica: qualquer idioma do navegador que NAO for portugues inicia em ingles
            const userLang = (navigator.language || navigator.userLanguage || (navigator.languages && navigator.languages[0]) || 'pt').toLowerCase();
            return userLang.startsWith('pt') ? 'pt' : 'en';
        }

        let currentLang = detectInitialLanguage();

        const i18nDict = {
            pt: {
                suiteTitle: "SUÍTE PROFISSIONAL WEB",
                mainHeading: "Sua Suíte Completa de Produtividade no Navegador",
                mainDesc: "Crie, edite e exporte planilhas, documentos com formatação ABNT, apresentações de slides, projetos Gantt, arquivos PDF e notas inteligentes com IA!",
                feat1: "Sem instalação",
                feat2Title: "Qualquer Dispositivo",
                feat2Desc: "PC, Tablet & Celular",
                feat3Title: "Compatível",
                feat3Desc: ".xlsx, .docx, .pdf",
                feat4Title: "Gratuito & Sem Assinatura",
                feat4: "Sem mensalidades",
                feat5Title: "Seguro & Privado",
                feat5: "Direto no navegador",
                excelBadge: "Planilhas",
                excelSubtitle: "Planilhas poderosas e compatíveis",
                excelDesc: "Planilhas profissionais completas, fórmulas avançadas, centenas de funções matemáticas e financeiras, gráficos dinâmicos, múltiplos modelos e exportação nativa para .XLSX via SheetJS.",
                openExcel: "Abrir ExcelClone",
                wordBadge: "Documentos",
                wordSubtitle: "Documentos profissionais e completos",
                wordDesc: "Paginação A4 real em tempo real, réguas métricas interativas com margens ABNT, cabeçalho e rodapé editáveis, assistente IA Copilot para minutas e contratos, e exportação legítima para .DOCX.",
                openWord: "Abrir WordClone",
                pptBadge: "Apresentações",
                pptSubtitle: "Apresentações incríveis e modernas",
                pptDesc: "Criador de apresentações visuais em proporção widescreen 16:9, biblioteca de temas de cores modernos, caixas de texto extras, imagens, transições fluidas e modo apresentação em tela cheia (F5).",
                openPpt: "Abrir PointClone",
                projectBadge: "Projetos",
                projectSubtitle: "Planejamento de projetos de forma simples",
                projectDesc: "Gestão ágil e profissional com Gráfico de Gantt interativo, visualização Kanban, controle de dependências entre tarefas, gestão de equipe, linha do tempo e sincronização na nuvem.",
                openProject: "Abrir ProjectClone",
                pdfBadge: "PDF Studio",
                pdfSubtitle: "Visualize, edite e converta arquivos PDF",
                pdfDesc: "Visualizador, editor e anotador de arquivos PDF com barra vertical de desenho (rabisco, reta, seta, formas geométricas), caneta marca-texto translúcida, notas e conversão rápida.",
                openPdf: "Abrir FreePdf",
                keepBadge: "Notas & IA",
                keepSubtitle: "Notas inteligentes com o poder da IA",
                keepDesc: "Organize suas ideias em notas coloridas, checklists interativos, fixação de prioridades no topo e assistente inteligente de IA para resumir, redigir e estruturar ideias.",
                openKeep: "Abrir KeepAi",
                visioBadge: "Diagramas",
                visioSubtitle: "Fluxogramas, BPMN e arquitetura",
                visioDesc: "Estúdio vetorial para fluxogramas, organogramas, diagramas BPMN, rede e UML com conectores automáticos, gerador por código Mermaid e exportação .VSDX / SVG / PNG.",
                openVisio: "Abrir VisioClone",
                formsBadge: "Formulários",
                formsSubtitle: "Pesquisas, quizzes e coleta em nuvem",
                formsDesc: "Crie formulários e provas com pontuação automática, gere link público para respostas em tempo real, acompanhe gráficos Analytics e exporte direto para .XLSX / ExcelClone.",
                openForms: "Abrir FormsClone",
                accessBadge: "Banco de Dados",
                accessSubtitle: "Banco de dados relacional & SQL",
                accessDesc: "Tabelas relacionais PK/FK, diagrama visual ER, construtor de consultas SQL (SELECT/JOIN/GROUP BY), formulários automáticos de cadastro e relatórios imprimíveis com exportação XLSX.",
                openAccess: "Abrir AccessClone",
                cloudHeading: "Meus Documentos (OfficeCloud)",
                cloudSub: "Todos os arquivos salvos na nuvem da suíte ficam sincronizados aqui para abrir de qualquer dispositivo.",
                cloudRefresh: "Atualizar",
                cloudAll: "Todos",
                cloudSearchPh: "Buscar arquivos...",
                rights: "Todos os direitos reservados.",
                privacy: "Privacidade",
                terms: "Termos",
                support: "Suporte",
                installApp: "Instalar",
                installAppShort: "Instalar",
                modalInstallTitle: "Instalar o OfficeClone®",
                modalInstallSub: "Aplicativo completo direto na tela do seu dispositivo",
                modalInstallDesc: "Instale o OfficeClone para abrir instantaneamente o ExcelClone, WordClone, PointClone, ProjectClone, FreePdf e KeepAi direto da sua área de trabalho ou celular, com janela própria e sem barras de navegação!",
                instPcTitle: "No Computador (Chrome, Edge, Brave, Opera)",
                instPcDesc: "Clique no ícone de instalação (⊕ ou computador com seta) localizado no lado direito da barra de endereços do navegador no topo, ou clique no menu ⋮ (três pontinhos) > 'Instalar OfficeClone...'.",
                instIosTitle: "No iPhone ou iPad (Safari)",
                instIosDesc: "Toque no botão de Compartilhar (ícone com quadrado e seta para cima ⎋) na barra do Safari e selecione 'Adicionar à Tela de Início'.",
                instAndroidTitle: "No Celular Android (Chrome)",
                instAndroidDesc: "Toque no menu ⋮ (três pontinhos) no canto superior direito do navegador e selecione 'Instalar aplicativo' ou 'Adicionar à tela inicial'.",
                btnUnderstood: "Entendi, fechar"
            },
            en: {
                suiteTitle: "PROFESSIONAL WEB SUITE",
                mainHeading: "Your Complete In-Browser Productivity Suite",
                mainDesc: "Create, edit, and export spreadsheets, professional documents, presentations, Gantt projects, PDF files, and AI-powered smart notes!",
                feat1: "No installation",
                feat2Title: "Works on Any Device",
                feat2Desc: "PC, Tablet and Mobile",
                feat3Title: "Compatible with your files",
                feat3Desc: ".xlsx, .docx, .pdf",
                feat4Title: "Free & No Subscription",
                feat4: "No monthly fees",
                feat5Title: "Secure and private",
                feat5: "Runs in your browser",
                excelBadge: "Spreadsheets",
                excelSubtitle: "Powerful and compatible spreadsheets",
                excelDesc: "Full professional web spreadsheets with advanced formulas, mathematical and financial functions, dynamic charts, templates, and native .XLSX export.",
                openExcel: "Open ExcelClone",
                wordBadge: "Documents",
                wordSubtitle: "Professional documents made easy",
                wordDesc: "Real-time A4 pagination, metric rulers with standard margins, editable header & footer, AI Copilot assistant for drafts and contracts, and genuine .DOCX (Office Open XML) export.",
                openWord: "Open WordClone",
                pptBadge: "Presentations",
                pptSubtitle: "Create amazing and modern presentations",
                pptDesc: "Visual 16:9 widescreen presentation creator with modern color themes library, extra text boxes, images, smooth transitions, and fullscreen presentation mode (F5).",
                openPpt: "Open PointClone",
                projectBadge: "Projects",
                projectSubtitle: "Plan and manage projects with ease",
                projectDesc: "Agile & professional project management with interactive Gantt chart, Kanban board, task dependencies, team management, timeline tracking, and cloud sync.",
                openProject: "Open ProjectClone",
                pdfBadge: "PDF Studio",
                pdfSubtitle: "View, edit & convert PDF files",
                pdfDesc: "Comprehensive PDF viewer, editor, and annotator with vertical drawing tools (freehand, line, arrow, shapes), translucent highlighter, sticky notes, and conversions.",
                openPdf: "Open FreePdf",
                keepBadge: "Notes & AI",
                keepSubtitle: "Smart notes with the power of AI",
                keepDesc: "Organize your ideas with color notes, interactive checklists, top priority pins, and an integrated AI assistant to draft, summarize, and structure notes.",
                openKeep: "Open KeepAi",
                visioBadge: "Diagrams",
                visioSubtitle: "Flowcharts, BPMN & architecture",
                visioDesc: "Vector studio for flowcharts, org charts, BPMN, network & UML diagrams with smart connectors, Mermaid code generator, and native .VSDX / SVG / PNG export.",
                openVisio: "Open VisioClone",
                formsBadge: "Forms & Quiz",
                formsSubtitle: "Surveys, quizzes & cloud analytics",
                formsDesc: "Build forms and auto-graded quizzes, publish public response links, inspect real-time Analytics charts, and export straight to .XLSX / ExcelClone.",
                openForms: "Open FormsClone",
                accessBadge: "Databases",
                accessSubtitle: "Relational database & SQL",
                accessDesc: "Relational PK/FK tables, visual ER diagram, SQL & visual Query Builder (SELECT/JOIN/GROUP BY), auto data forms and printable reports with XLSX export.",
                openAccess: "Open AccessClone",
                cloudHeading: "My Documents (OfficeCloud)",
                cloudSub: "All files saved across the suite sync here so you can open and manage them from any device.",
                cloudRefresh: "Refresh",
                cloudAll: "All",
                cloudSearchPh: "Search files...",
                rights: "All rights reserved.",
                privacy: "Privacy",
                terms: "Terms",
                support: "Support",
                installApp: "Install",
                installAppShort: "Install",
                modalInstallTitle: "Install OfficeClone®",
                modalInstallSub: "Full standalone app on your device screen",
                modalInstallDesc: "Install OfficeClone to instantly launch ExcelClone, WordClone, PointClone, ProjectClone, FreePdf and KeepAi directly from your desktop or phone home screen with its own window!",
                instPcTitle: "On PC / Mac (Chrome, Edge, Brave, Opera)",
                instPcDesc: "Click the install icon (⊕ or computer with arrow) on the right side of the browser address bar at the top, or click the ⋮ menu > 'Install OfficeClone...'.",
                instIosTitle: "On iPhone or iPad (Safari)",
                instIosDesc: "Tap the Share button (square with arrow pointing up ⎋) in Safari and choose 'Add to Home Screen'.",
                instAndroidTitle: "On Android Phone (Chrome)",
                instAndroidDesc: "Tap the ⋮ (three dots) menu in the upper right corner and select 'Install app' or 'Add to Home screen'.",
                btnUnderstood: "Got it, close"
            }
        };

        function setAppLanguage(lang) {
            currentLang = (lang === 'en') ? 'en' : 'pt';
            localStorage.setItem('officeclone_lang', currentLang);
            localStorage.setItem('office_lang', currentLang);
            localStorage.setItem('4u_lang', currentLang);
            applyLanguageTranslations();
            if (window.GoogleAuth && typeof GoogleAuth.renderAuthUI === 'function') {
                GoogleAuth.renderAuthUI();
            }
            if (typeof renderHubCloudDocs === 'function') {
                renderHubCloudDocs(false);
            }
        }

        function applyLanguageTranslations() {
            const dict = i18nDict[currentLang];

            // 1. Atualizar Botoes PT e EN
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

            // 2. Atualizar Banner Oficial de acordo com o idioma
            const banner = document.getElementById('officeHeroBanner');
            if (banner) {
                const targetSrc = currentLang === 'en' 
                    ? `banner-officeclone-en.webp?v=${window.OFFICE_ASSET_VER}` 
                    : `banner-officeclone-pt.webp?v=${window.OFFICE_ASSET_VER}`;
                if (banner.getAttribute('src') !== targetSrc) {
                    banner.style.opacity = '0.7';
                    banner.src = targetSrc;
                    banner.onload = () => { banner.style.opacity = '1'; };
                }
                banner.alt = currentLang === 'en' 
                    ? "OfficeClone® - ExcelClone, WordClone, PointClone, ProjectClone, FreePdf, KeepAi, VisioClone, FormsClone, AccessClone" 
                    : "OfficeClone® - Suíte Web com ExcelClone, WordClone, PointClone, ProjectClone, FreePdf, KeepAi, VisioClone, FormsClone e AccessClone";
            }

            // 3. Atualizar Textos da Pagina e Placeholders
            document.documentElement.lang = currentLang === 'en' ? 'en' : 'pt-BR';
            document.querySelectorAll('[data-i18n]').forEach(el => {
                const key = el.getAttribute('data-i18n');
                if (dict[key]) el.textContent = dict[key];
            });
            document.querySelectorAll('[data-i18n-placeholder]').forEach(el => {
                const key = el.getAttribute('data-i18n-placeholder');
                if (dict[key]) el.setAttribute('placeholder', dict[key]);
            });
        }

        // Pre-carregamento dos banners para troca instantanea sem delay
        const preloadPt = new Image(); preloadPt.src = `banner-officeclone-pt.webp?v=${window.OFFICE_ASSET_VER}`;
        const preloadEn = new Image(); preloadEn.src = `banner-officeclone-en.webp?v=${window.OFFICE_ASSET_VER}`;

        document.addEventListener('DOMContentLoaded', applyLanguageTranslations);

        // ==========================================
        // PWA: Service Worker & Instalação do App
        // ==========================================
        if ('serviceWorker' in navigator) {
            window.addEventListener('load', () => {
                navigator.serviceWorker.register('sw.js?v=' + window.OFFICE_ASSET_VER)
                    .then(reg => console.log('[PWA] Service Worker ativo:', reg.scope))
                    .catch(err => console.warn('[PWA] Falha Service Worker:', err));
            });
        }

        let deferredInstallPrompt = null;

        window.addEventListener('beforeinstallprompt', (e) => {
            e.preventDefault();
            deferredInstallPrompt = e;
            console.log('[PWA] beforeinstallprompt capturado com sucesso.');
        });

        window.addEventListener('appinstalled', () => {
            deferredInstallPrompt = null;
            const btn = document.getElementById('btnInstallOffice');
            if (btn) {
                btn.innerHTML = '<span>✅</span> <span>' + (currentLang === 'en' ? 'App Installed' : 'Instalado') + '</span>';
                btn.disabled = true;
                btn.classList.add('opacity-75', 'cursor-default');
            }
        });

        function isRunningStandalone() {
            return window.matchMedia('(display-mode: standalone)').matches || 
                   window.navigator.standalone === true || 
                   document.referrer.includes('android-app://');
        }

        async function installOfficeCloneApp() {
            if (isRunningStandalone()) {
                alert(currentLang === 'en' 
                    ? 'OfficeClone is already installed and running on your device!' 
                    : 'O OfficeClone já está instalado e rodando como aplicativo no seu dispositivo!');
                return;
            }

            if (deferredInstallPrompt) {
                deferredInstallPrompt.prompt();
                const { outcome } = await deferredInstallPrompt.userChoice;
                if (outcome === 'accepted') {
                    deferredInstallPrompt = null;
                }
                return;
            }

            openInstallInstructionsModal();
        }

        function openInstallInstructionsModal() {
            const modal = document.getElementById('installHelpModal');
            if (modal) modal.classList.remove('hidden');
        }

        function closeInstallInstructionsModal() {
            const modal = document.getElementById('installHelpModal');
            if (modal) modal.classList.add('hidden');
        }

        document.addEventListener('DOMContentLoaded', () => {
            if (isRunningStandalone()) {
                const btn = document.getElementById('btnInstallOffice');
                if (btn) {
                    btn.innerHTML = '<span>✅</span> <span>' + (currentLang === 'en' ? 'App Installed' : 'Instalado') + '</span>';
                    btn.title = (currentLang === 'en' ? 'OfficeClone is installed' : 'OfficeClone está instalado no dispositivo');
                }
            }
            if (window.OfficeCloud) {
                OfficeCloud.claimGuestIfLoggedIn().finally(() => renderHubCloudDocs());
            }
        });

        let activeHubCloudApp = '';
        function setHubCloudFilter(app) {
            activeHubCloudApp = app || '';
            document.querySelectorAll('#cloudFilterChips .cloud-chip').forEach(btn => {
                const isSel = (btn.getAttribute('data-cloud-app') || '') === activeHubCloudApp;
                btn.className = 'cloud-chip px-3 py-1 rounded-full cursor-pointer ' + (isSel ? 'bg-sky-600 text-white' : 'bg-gray-800/80 text-gray-300 hover:bg-gray-700');
            });
            renderHubCloudDocs();
        }

        async function renderHubCloudDocs(showNotice = false) {
            const container = document.getElementById('hubCloudDocsList');
            if (!container || !window.OfficeCloud) return;
            const isEn = currentLang === 'en';
            const q = (document.getElementById('cloudSearchInput')?.value || '').trim();
            try {
                const data = await OfficeCloud.list(activeHubCloudApp, q);
                const docs = data.documents || [];
                if (!docs.length) {
                    container.innerHTML = `<div class="col-span-full text-center py-8 px-4 rounded-2xl border border-dashed border-gray-800 text-xs text-gray-400">
                        ${isEn ? 'No saved documents in OfficeCloud yet. Open any app and click "☁️ Cloud" to save your files!' : 'Nenhum documento salvo no OfficeCloud ainda. Abra qualquer aplicativo e clique em "☁️ Nuvem" para salvar seus arquivos!'}
                    </div>`;
                    return;
                }
                const esc = (s) => String(s ?? '').replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');
                container.innerHTML = docs.map(d => {
                    const meta = OfficeCloud.APP_META[d.app_type] || { label: d.app_type, icon: 'fa-file', badge: 'bg-gray-700 text-gray-200', url: 'index.php' };
                    const href = `${meta.url}?doc=${encodeURIComponent(d.id)}`;
                    const kb = ((Number(d.size_bytes) || 0) / 1024).toFixed(1);
                    return `
                        <div class="bg-gray-950/80 border border-gray-800 hover:border-sky-500/50 rounded-2xl p-3.5 flex flex-col justify-between gap-3 transition-all">
                            <div class="flex items-start justify-between gap-2">
                                <div class="min-w-0">
                                    <span class="inline-flex items-center gap-1 text-[10px] font-bold px-2 py-0.5 rounded-full border ${meta.badge} mb-1.5">
                                        <i class="fa-solid ${meta.icon}"></i> ${esc(meta.label)}
                                    </span>
                                    <div class="font-bold text-sm text-white truncate" title="${esc(d.title)}">${esc(d.title)}</div>
                                    <div class="text-[11px] text-gray-500 mt-0.5">${esc(d.updated_at)} • ${kb} KB</div>
                                </div>
                            </div>
                            <div class="flex items-center justify-between gap-2 pt-2 border-t border-gray-800/80 text-[11px] font-bold">
                                <a href="${href}" class="px-2.5 py-1 rounded-lg bg-sky-600 hover:bg-sky-500 text-white transition-colors">${isEn ? 'Open' : 'Abrir'}</a>
                                <div class="flex items-center gap-1">
                                    <button type="button" onclick="hubCloudRename('${esc(d.id)}','${esc(d.title)}')" class="p-1.5 rounded-lg bg-gray-800 hover:bg-gray-700 text-gray-300 cursor-pointer" title="${isEn ? 'Rename' : 'Renomear'}"><i class="fa-solid fa-pen"></i></button>
                                    <button type="button" onclick="hubCloudDup('${esc(d.id)}')" class="p-1.5 rounded-lg bg-gray-800 hover:bg-gray-700 text-gray-300 cursor-pointer" title="${isEn ? 'Duplicate' : 'Duplicar'}"><i class="fa-regular fa-copy"></i></button>
                                    <button type="button" onclick="hubCloudDel('${esc(d.id)}','${esc(d.title)}')" class="p-1.5 rounded-lg bg-rose-950/60 hover:bg-rose-800 text-rose-300 cursor-pointer" title="${isEn ? 'Delete' : 'Excluir'}"><i class="fa-solid fa-trash"></i></button>
                                </div>
                            </div>
                        </div>
                    `;
                }).join('');
            } catch (err) {
                container.innerHTML = `<div class="col-span-full text-center py-6 text-xs text-rose-400">${err.message}</div>`;
            }
        }

        async function hubCloudRename(id, oldTitle) {
            const name = prompt(currentLang === 'en' ? 'New file name:' : 'Novo nome do arquivo:', oldTitle);
            if (name && name.trim()) {
                await OfficeCloud.rename(id, name.trim());
                renderHubCloudDocs();
            }
        }
        async function hubCloudDup(id) {
            await OfficeCloud.duplicate(id);
            renderHubCloudDocs();
        }
        async function hubCloudDel(id, title) {
            if (confirm(currentLang === 'en' ? `Delete "${title}"?` : `Excluir "${title}" da nuvem?`)) {
                await OfficeCloud.remove(id);
                renderHubCloudDocs();
            }
        }
    </script>

    <!-- Modal Interativo de Instruções de Instalação (PWA) -->
    <div id="installHelpModal" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/80 backdrop-blur-md select-none">
        <div class="bg-[#0b101d] border border-blue-500/30 rounded-3xl p-6 sm:p-7 max-w-lg w-full shadow-2xl relative text-left text-gray-200">
            <button onclick="closeInstallInstructionsModal()" class="absolute top-4 right-4 text-gray-400 hover:text-white font-bold text-lg cursor-pointer">✕</button>
            
            <div class="flex items-center gap-3.5 mb-4">
                <div class="w-12 h-12 flex-shrink-0">
                    <img src="favicon.svg" alt="OfficeClone" class="w-full h-full drop-shadow-[0_4px_12px_rgba(56,189,248,0.4)]">
                </div>
                <div>
                    <h3 class="text-lg font-extrabold text-white" data-i18n="modalInstallTitle">Instalar o OfficeClone®</h3>
                    <p class="text-xs text-blue-400 font-medium" data-i18n="modalInstallSub">Aplicativo completo direto na tela do seu dispositivo</p>
                </div>
            </div>

            <p class="text-xs text-gray-300 leading-relaxed mb-4" data-i18n="modalInstallDesc">
                Instale o OfficeClone para abrir instantaneamente o <strong>ExcelClone, WordClone, PointClone, ProjectClone, FreePdf e KeepAi</strong> direto da sua área de trabalho ou celular, com janela própria e sem barras de navegação!
            </p>

            <!-- Instruções Específicas por Sistema -->
            <div class="space-y-2.5 mb-5 text-xs">
                <div class="p-3 rounded-2xl bg-gray-900/90 border border-gray-800">
                    <div class="font-bold text-white flex items-center gap-2 mb-1">
                        <span>💻</span> <span data-i18n="instPcTitle">No Computador (Chrome, Edge, Brave, Opera)</span>
                    </div>
                    <p class="text-gray-400 leading-normal" data-i18n="instPcDesc">
                        Clique no ícone de <strong>instalação (⊕ ou computador com seta)</strong> localizado no lado direito da barra de endereços do navegador no topo, ou clique no menu <strong>⋮ (três pontinhos) &gt; "Instalar OfficeClone..."</strong>.
                    </p>
                </div>

                <div class="p-3 rounded-2xl bg-gray-900/90 border border-gray-800">
                    <div class="font-bold text-white flex items-center gap-2 mb-1">
                        <span>🍏</span> <span data-i18n="instIosTitle">No iPhone ou iPad (Safari)</span>
                    </div>
                    <p class="text-gray-400 leading-normal" data-i18n="instIosDesc">
                        Toque no botão de <strong>Compartilhar</strong> (ícone com quadrado e seta para cima <span class="text-blue-400 font-bold">⎋</span>) na barra do Safari e selecione <strong>"Adicionar à Tela de Início"</strong>.
                    </p>
                </div>

                <div class="p-3 rounded-2xl bg-gray-900/90 border border-gray-800">
                    <div class="font-bold text-white flex items-center gap-2 mb-1">
                        <span>🤖</span> <span data-i18n="instAndroidTitle">No Celular Android (Chrome)</span>
                    </div>
                    <p class="text-gray-400 leading-normal" data-i18n="instAndroidDesc">
                        Toque no menu <strong>⋮ (três pontinhos)</strong> no canto superior direito do navegador e selecione <strong>"Instalar aplicativo"</strong> ou <strong>"Adicionar à tela inicial"</strong>.
                    </p>
                </div>
            </div>

            <button onclick="closeInstallInstructionsModal()" class="w-full py-2.5 px-4 rounded-xl bg-gradient-to-r from-blue-600 via-indigo-600 to-purple-600 hover:from-blue-500 hover:via-indigo-500 hover:to-purple-500 text-white font-bold text-xs shadow-lg shadow-indigo-500/25 transition-all cursor-pointer text-center" data-i18n="btnUnderstood">
                Entendi, fechar
            </button>
        </div>
    </div>

    <!-- Google Auth & 4U Credits + Unified Cloud -->
    <script src="js/google-auth.js?v=<?= $assetVersion ?>"></script>
    <script src="js/office-cloud.js?v=<?= $assetVersion ?>"></script>

    <script defer src="/assets/4ulabs-ecosystem.js?v=20261201"></script>
</body>
</html>
