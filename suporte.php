<?php
header("Cache-Control: no-cache, no-store, must-revalidate");
$assetVersion = time();
$feedbackMsg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_once dirname(__DIR__, 2) . '/contact-service.php';
    $contactRes = contact_4u_handle_legacy_post('4U Office', $_POST, $_SERVER, false);
    $feedbackMsg = $contactRes['message'];
}
?>
<!DOCTYPE html>
<html lang="pt-BR" data-lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no, viewport-fit=cover">
    <title>Suporte &amp; Ajuda / Support Center — OfficeClone®</title>
    <meta name="description" content="Central de Suporte Oficial, Perguntas Frequentes (FAQ) e Contato para a suíte OfficeClone® (ExcelClone, WordClone, PointClone, ProjectClone, FreePdf e KeepAi).">
    <link rel="icon" type="image/png" sizes="32x32" href="/favicon-32x32.png?v=20261120-2">
    <link rel="icon" type="image/x-icon" href="/favicon.ico?v=20261120-2">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        body { font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif; background: #070b14; color: #e2e8f0; }
        html[data-lang="pt"] [data-lang="en"] { display: none !important; }
        html[data-lang="en"] [data-lang="pt"] { display: none !important; }
        .app-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 4px 10px;
            border-radius: 9999px;
            font-size: 11px;
            font-weight: 700;
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }
    </style>
</head>
<body class="min-h-screen flex flex-col justify-between selection:bg-blue-600 selection:text-white">

    <!-- Header Superior Oficial OfficeClone -->
    <header class="bg-[#0b101d]/90 backdrop-blur-md border-b border-gray-800/80 py-3.5 px-4 sm:px-6 sticky top-0 z-40">
        <div class="max-w-5xl mx-auto flex items-center justify-between gap-4">
            <a href="index.php" class="flex items-center gap-2.5 group transition-transform hover:scale-[1.02]">
                <div class="w-8 h-8 flex-shrink-0">
                    <img src="favicon.svg" alt="OfficeClone" class="w-full h-full drop-shadow-[0_2px_8px_rgba(56,189,248,0.4)]">
                </div>
                <div class="flex flex-col">
                    <span class="text-base font-black tracking-tight text-white flex items-center gap-1">
                        Office<span class="text-transparent bg-clip-text bg-gradient-to-r from-blue-400 via-indigo-300 to-purple-400">Clone</span><sup class="text-[9px] text-blue-400 font-bold">®</sup>
                    </span>
                    <span class="text-[8px] font-extrabold tracking-widest text-blue-400 uppercase -mt-0.5" data-lang="pt">Suíte de Produtividade</span>
                    <span class="text-[8px] font-extrabold tracking-widest text-blue-400 uppercase -mt-0.5" data-lang="en">Productivity Suite</span>
                </div>
            </a>

            <div class="flex items-center gap-3">
                <a href="index.php" class="text-xs font-bold text-gray-300 hover:text-white flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-gray-800/70 hover:bg-gray-700/70 border border-gray-700/60 transition-all">
                    <span>←</span>
                    <span data-lang="pt">Voltar ao Início</span>
                    <span data-lang="en">Back to Home</span>
                </a>

                <!-- Seletor de Dois Botões de Idioma (PT e EN) Lado a Lado -->
                <div class="inline-flex items-center p-0.5 rounded-xl bg-gray-900 border border-gray-700 shadow-inner">
                    <button id="btnLangPt" onclick="setPageLang('pt')" 
                            class="px-2.5 py-1 rounded-lg text-xs font-bold transition-all flex items-center gap-1 cursor-pointer" 
                            title="Mudar para Português">
                        <span>🇧🇷</span> <span>PT</span>
                    </button>
                    <button id="btnLangEn" onclick="setPageLang('en')" 
                            class="px-2.5 py-1 rounded-lg text-xs font-bold transition-all flex items-center gap-1 cursor-pointer" 
                            title="Switch to English">
                        <span>🇺🇸</span> <span>EN</span>
                    </button>
                </div>
            </div>
        </div>
    </header>

    <!-- Conteúdo Principal -->
    <main class="max-w-5xl mx-auto px-4 sm:px-6 py-10 sm:py-12 flex-1 w-full">
        
        <!-- Cabeçalho do Documento -->
        <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 mb-8 pb-6 border-b border-gray-800/80">
            <div class="flex items-center gap-3.5">
                <div class="w-12 h-12 rounded-2xl bg-gradient-to-tr from-blue-600 via-indigo-600 to-cyan-500 flex items-center justify-center text-white text-xl shadow-lg shadow-blue-500/25 flex-shrink-0">
                    <i class="fa-solid fa-headset"></i>
                </div>
                <div>
                    <h1 class="text-2xl sm:text-3xl font-extrabold text-white tracking-tight">
                        <span data-lang="pt">Central de Suporte &amp; Ajuda</span>
                        <span data-lang="en">Support Center &amp; Help Desk</span>
                    </h1>
                    <p class="text-xs text-gray-400 mt-0.5">
                        <span data-lang="pt">Atendimento unificado para todas as ferramentas da suíte OfficeClone®</span>
                        <span data-lang="en">Unified support for all apps across the OfficeClone® suite</span>
                    </p>
                </div>
            </div>

            <!-- Badges dos 6 Aplicativos -->
            <div class="flex flex-wrap gap-1.5 max-w-sm">
                <span class="app-badge text-emerald-400 border-emerald-500/20"><i class="fa-solid fa-file-excel"></i> ExcelClone</span>
                <span class="app-badge text-blue-400 border-blue-500/20"><i class="fa-solid fa-file-word"></i> WordClone</span>
                <span class="app-badge text-orange-400 border-orange-500/20"><i class="fa-solid fa-file-powerpoint"></i> PointClone</span>
                <span class="app-badge text-indigo-400 border-indigo-500/20"><i class="fa-solid fa-diagram-project"></i> ProjectClone</span>
                <span class="app-badge text-rose-400 border-rose-500/20"><i class="fa-solid fa-file-pdf"></i> FreePdf</span>
                <span class="app-badge text-amber-400 border-amber-500/20"><i class="fa-solid fa-lightbulb"></i> KeepAi</span>
            </div>
        </div>

        <?php if ($feedbackMsg): ?>
            <div class="mb-8 p-4 rounded-xl text-sm font-semibold border <?php echo $feedbackType === 'success' ? 'bg-emerald-950/80 border-emerald-700 text-emerald-300' : 'bg-rose-950/80 border-rose-700 text-rose-300'; ?>">
                <?php echo $feedbackMsg; ?>
            </div>
        <?php endif; ?>

        <!-- Grid de Contato e FAQ -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            
            <!-- Coluna Esquerda: Formulário de Contato Direto (5 Colunas) -->
            <div class="lg:col-span-5 bg-gray-900/60 p-6 sm:p-7 rounded-2xl border border-gray-800/90 shadow-xl">
                <h2 class="text-base font-bold text-white mb-2 flex items-center gap-2">
                    <i class="fa-regular fa-paper-plane text-blue-400"></i>
                    <span data-lang="pt">Enviar Mensagem ao Suporte</span>
                    <span data-lang="en">Send Message to Support</span>
                </h2>
                <p class="text-xs text-gray-400 mb-5 leading-relaxed">
                    <span data-lang="pt">Dúvidas, sugestões ou reporte de problemas? Preencha os campos abaixo:</span>
                    <span data-lang="en">Questions, feedback or bug reports? Fill in the fields below:</span>
                </p>

                <form data-4u-contact-form="4U Office" action="suporte.php" method="POST" class="space-y-4">
                    <input type="hidden" name="lang" id="formLangInput" value="pt">

                    <div>
                        <label class="block text-xs font-semibold text-gray-300 mb-1">
                            <span data-lang="pt">Seu Nome *</span>
                            <span data-lang="en">Your Name *</span>
                        </label>
                        <input type="text" name="nome" required class="w-full bg-gray-950 border border-gray-800 rounded-xl p-2.5 text-xs text-white placeholder-gray-600 focus:border-blue-500 focus:ring-1 focus:ring-blue-500 focus:outline-none transition-all" id="inputNome" placeholder="Ex: Maria Silva">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-gray-300 mb-1">
                            <span data-lang="pt">Seu E-mail *</span>
                            <span data-lang="en">Your Email *</span>
                        </label>
                        <input type="email" name="email" required class="w-full bg-gray-950 border border-gray-800 rounded-xl p-2.5 text-xs text-white placeholder-gray-600 focus:border-blue-500 focus:ring-1 focus:ring-blue-500 focus:outline-none transition-all" id="inputEmail" placeholder="seu.email@exemplo.com">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-gray-300 mb-1">
                            <span data-lang="pt">Aplicativo ou Assunto Principal *</span>
                            <span data-lang="en">Application or Main Topic *</span>
                        </label>
                        <select name="modulo" class="w-full bg-gray-950 border border-gray-800 rounded-xl p-2.5 text-xs text-white focus:border-blue-500 focus:outline-none">
                            <option value="Suíte OfficeClone (Geral)">OfficeClone (Geral / Hub)</option>
                            <option value="ExcelClone">ExcelClone (Planilhas)</option>
                            <option value="WordClone">WordClone (Documentos &amp; ABNT)</option>
                            <option value="PointClone">PointClone (Apresentações)</option>
                            <option value="ProjectClone">ProjectClone (Projetos &amp; Gantt)</option>
                            <option value="FreePdf">FreePdf (Editor &amp; Assinador)</option>
                            <option value="KeepAi">KeepAi (Notas &amp; Checklists)</option>
                            <option value="Pagamentos e Créditos">Pagamentos, PIX ou Créditos de IA</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-gray-300 mb-1">
                            <span data-lang="pt">Assunto Resumido</span>
                            <span data-lang="en">Subject</span>
                        </label>
                        <input type="text" name="assunto" class="w-full bg-gray-950 border border-gray-800 rounded-xl p-2.5 text-xs text-white placeholder-gray-600 focus:border-blue-500 focus:outline-none transition-all" id="inputAssunto" placeholder="Ex: Dúvida sobre exportação XLSX">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-gray-300 mb-1">
                            <span data-lang="pt">Mensagem Detalhada *</span>
                            <span data-lang="en">Detailed Message *</span>
                        </label>
                        <textarea name="mensagem" rows="4" required class="w-full bg-gray-950 border border-gray-800 rounded-xl p-2.5 text-xs text-white placeholder-gray-600 focus:border-blue-500 focus:outline-none transition-all" id="inputMensagem" placeholder="Descreva sua dúvida, sugestão ou dificuldade..."></textarea>
                    </div>

                    <button type="submit" class="w-full bg-blue-600 hover:bg-blue-500 text-white font-bold py-2.5 px-4 rounded-xl text-xs transition-all shadow-lg shadow-blue-600/30 flex items-center justify-center gap-2 cursor-pointer">
                        <i class="fa-solid fa-paper-plane text-[11px]"></i>
                        <span data-lang="pt">Enviar Mensagem</span>
                        <span data-lang="en">Send Message</span>
                    </button>
                </form>

                <div class="mt-5 pt-4 border-t border-gray-800/80 flex items-center gap-2 text-[11px] text-gray-400">
                    <i class="fa-solid fa-envelope text-blue-400"></i>
                    <span>E-mail direto: <a href="mailto:contato@4u.ia.br" class="text-blue-400 hover:underline font-mono">contato@4u.ia.br</a></span>
                </div>
            </div>

            <!-- Coluna Direita: Perguntas Frequentes (FAQ) da Suíte (7 Colunas) -->
            <div class="lg:col-span-7 space-y-4">
                <div class="flex items-center gap-2 mb-1">
                    <div class="w-8 h-8 rounded-xl bg-amber-500/10 text-amber-400 flex items-center justify-center text-sm font-bold">
                        <i class="fa-solid fa-circle-question"></i>
                    </div>
                    <div>
                        <h2 class="text-base font-bold text-white">
                            <span data-lang="pt">Perguntas Frequentes (FAQ)</span>
                            <span data-lang="en">Frequently Asked Questions (FAQ)</span>
                        </h2>
                        <p class="text-xs text-gray-400">
                            <span data-lang="pt">Respostas rápidas para as dúvidas mais comuns sobre o OfficeClone®.</span>
                            <span data-lang="en">Quick answers to common questions about OfficeClone®.</span>
                        </p>
                    </div>
                </div>

                <!-- FAQ 1: Gratuito e sem instalação -->
                <div class="bg-gray-900/60 p-5 rounded-2xl border border-gray-800/90 shadow-md">
                    <h3 class="font-bold text-xs text-white mb-1.5 flex items-center gap-2">
                        <span class="text-emerald-400">●</span>
                        <span data-lang="pt">O OfficeClone® é realmente gratuito e sem necessidade de instalação?</span>
                        <span data-lang="en">Is OfficeClone® genuinely free with zero installation needed?</span>
                    </h3>
                    <p class="text-xs text-gray-400 leading-relaxed">
                        <span data-lang="pt">Sim! Todos os 6 aplicativos rodam diretamente dentro de qualquer navegador moderno (Chrome, Edge, Safari, Firefox, Opera, Brave). Você não precisa baixar instaladores pesados nem pagar mensalidades obrigatórias para criar, editar e exportar seus arquivos.</span>
                        <span data-lang="en">Yes! All 6 productivity tools run entirely inside any modern web browser (Chrome, Edge, Safari, Firefox, Opera, Brave). You do not need to install heavy desktop packages or pay recurring fees to create, edit, and export your files.</span>
                    </p>
                </div>

                <!-- FAQ 2: Compatibilidade com Microsoft Office -->
                <div class="bg-gray-900/60 p-5 rounded-2xl border border-gray-800/90 shadow-md">
                    <h3 class="font-bold text-xs text-white mb-1.5 flex items-center gap-2">
                        <span class="text-blue-400">●</span>
                        <span data-lang="pt">Meus arquivos são compatíveis com o Microsoft Office (.xlsx, .docx, .pdf)?</span>
                        <span data-lang="en">Are my documents compatible with Microsoft Office (.xlsx, .docx, .pdf)?</span>
                    </h3>
                    <p class="text-xs text-gray-400 leading-relaxed">
                        <span data-lang="pt">Sim. O ExcelClone importa e exporta planilhas nativas em <code>.XLSX</code> via SheetJS; o WordClone gera arquivos <code>.DOCX</code> no padrão internacional Office Open XML com margens ABNT; o FreePdf manipula PDFs de acordo com o padrão ISO 32000; e o ProjectClone importa cronogramas MS Project XML.</span>
                        <span data-lang="en">Yes. ExcelClone natively imports and exports <code>.XLSX</code> spreadsheets via SheetJS; WordClone outputs genuine <code>.DOCX</code> files conforming to Office Open XML standards; FreePdf complies with ISO 32000 PDF specifications; and ProjectClone imports MS Project XML files.</span>
                    </p>
                </div>

                <!-- FAQ 3: Onde os arquivos ficam salvos -->
                <div class="bg-gray-900/60 p-5 rounded-2xl border border-gray-800/90 shadow-md">
                    <h3 class="font-bold text-xs text-white mb-1.5 flex items-center gap-2">
                        <span class="text-purple-400">●</span>
                        <span data-lang="pt">Onde meus documentos ficam guardados? Estão seguros?</span>
                        <span data-lang="en">Where are my files stored? Are they confidential?</span>
                    </h3>
                    <p class="text-xs text-gray-400 leading-relaxed">
                        <span data-lang="pt">No ExcelClone, WordClone, PointClone e FreePdf, o processamento ocorre 100% no seu dispositivo (Client-Side). Os arquivos nunca são carregados em servidores nossos. No KeepAi e ProjectClone, suas notas e projetos são criptografados e salvos com controle estrito vinculado à sua sessão.</span>
                        <span data-lang="en">In ExcelClone, WordClone, PointClone, and FreePdf, file processing runs 100% locally on your machine (client-side). Your files are never sent to external servers. In KeepAi and ProjectClone, your notes and tasks are encrypted and saved under your private account session.</span>
                    </p>
                </div>

                <!-- FAQ 4: Créditos de IA -->
                <div class="bg-gray-900/60 p-5 rounded-2xl border border-gray-800/90 shadow-md">
                    <h3 class="font-bold text-xs text-white mb-1.5 flex items-center gap-2">
                        <span class="text-amber-400">●</span>
                        <span data-lang="pt">Como funcionam os créditos de Inteligência Artificial?</span>
                        <span data-lang="en">How do the unified Artificial Intelligence credits work?</span>
                    </h3>
                    <p class="text-xs text-gray-400 leading-relaxed">
                        <span data-lang="pt">Os créditos de IA são compartilhados por toda a suíte. Ao entrar com sua Conta Google, você recebe créditos gratuitos para testar os assistentes de redação, análise de PDF e fórmulas inteligentes. Recargas adicionais são liberadas instantaneamente via PIX ou PayPal.</span>
                        <span data-lang="en">AI credits are unified across the entire suite. When signing in with your Google Account, you receive complimentary trial credits to test AI copilots in Word, PDF analysis, and Excel formulas. Additional credits are topped up instantly via PIX or PayPal.</span>
                    </p>
                </div>

                <!-- FAQ 5: Instalação PWA -->
                <div class="bg-gray-900/60 p-5 rounded-2xl border border-gray-800/90 shadow-md">
                    <h3 class="font-bold text-xs text-white mb-1.5 flex items-center gap-2">
                        <span class="text-cyan-400">●</span>
                        <span data-lang="pt">Como instalar o OfficeClone® como aplicativo (PWA) no PC ou celular?</span>
                        <span data-lang="en">How do I install OfficeClone® as a standalone app (PWA)?</span>
                    </h3>
                    <p class="text-xs text-gray-400 leading-relaxed">
                        <span data-lang="pt">Basta acessar a página inicial do OfficeClone e clicar no botão "Instalar" no topo direito. No Chrome ou Edge, clique no ícone de computador na barra de endereço; no iPhone/iPad, toque em "Compartilhar" e depois em "Adicionar à Tela de Início".</span>
                        <span data-lang="en">Simply visit the OfficeClone homepage and tap the "Install" button in the upper right. On Chrome or Edge, click the desktop install icon in the address bar; on iOS Safari, tap "Share" and select "Add to Home Screen".</span>
                    </p>
                </div>

            </div>

        </div>
    </main>

    <!-- Rodapé Oficial Unificado -->
    <footer class="bg-[#0b0f1a] border-t border-gray-800/80 py-6 px-4 sm:px-6 text-center text-xs text-gray-500">
        <div class="max-w-5xl mx-auto flex flex-col sm:flex-row items-center justify-between gap-4">
            <div class="flex items-center gap-2">
                <span class="font-bold text-gray-400">OfficeClone®</span> &bull; 
                <span>&copy; <?php echo date("Y"); ?> <span data-lang="pt">Todos os direitos reservados.</span><span data-lang="en">All rights reserved.</span></span>
            </div>
            
            <div class="flex items-center gap-4 font-semibold text-gray-400">
                <a href="privacidade.php" class="hover:text-blue-400 transition-colors">
                    <span data-lang="pt">Política de Privacidade</span>
                    <span data-lang="en">Privacy Policy</span>
                </a>
                <span>•</span>
                <a href="termos.php" class="hover:text-blue-400 transition-colors">
                    <span data-lang="pt">Termos de Uso</span>
                    <span data-lang="en">Terms of Use</span>
                </a>
            </div>
        </div>
    </footer>

    <!-- Script de Alternância de Idioma e Sincronização -->
    <script>
        function setPageLang(lang) {
            if (lang !== 'pt' && lang !== 'en') lang = 'pt';
            document.documentElement.setAttribute('data-lang', lang);
            try {
                localStorage.setItem('officeclone_lang', lang);
                localStorage.setItem('freepdf_lang', lang);
            } catch(e) {}
            
            const formLang = document.getElementById('formLangInput');
            if (formLang) formLang.value = lang;

            // Placeholders dinâmicos do formulário
            const inputNome = document.getElementById('inputNome');
            const inputEmail = document.getElementById('inputEmail');
            const inputAssunto = document.getElementById('inputAssunto');
            const inputMensagem = document.getElementById('inputMensagem');

            if (lang === 'en') {
                if (inputNome) inputNome.placeholder = "E.g.: Mary Johnson";
                if (inputEmail) inputEmail.placeholder = "your.email@example.com";
                if (inputAssunto) inputAssunto.placeholder = "E.g.: Question about XLSX export";
                if (inputMensagem) inputMensagem.placeholder = "Describe your question, suggestion or issue in detail...";
            } else {
                if (inputNome) inputNome.placeholder = "Ex: Maria Silva";
                if (inputEmail) inputEmail.placeholder = "seu.email@exemplo.com";
                if (inputAssunto) inputAssunto.placeholder = "Ex: Dúvida sobre exportação XLSX";
                if (inputMensagem) inputMensagem.placeholder = "Descreva sua dúvida, sugestão ou dificuldade...";
            }

            const btnPt = document.getElementById('btnLangPt');
            const btnEn = document.getElementById('btnLangEn');
            if (btnPt && btnEn) {
                if (lang === 'pt') {
                    btnPt.className = "px-2.5 py-1 rounded-lg text-xs font-bold transition-all flex items-center gap-1 cursor-pointer bg-blue-600 text-white shadow-md shadow-blue-500/30 border border-blue-400/40";
                    btnEn.className = "px-2.5 py-1 rounded-lg text-xs font-bold transition-all flex items-center gap-1 cursor-pointer text-gray-400 hover:text-white hover:bg-gray-800/80";
                } else {
                    btnPt.className = "px-2.5 py-1 rounded-lg text-xs font-bold transition-all flex items-center gap-1 cursor-pointer text-gray-400 hover:text-white hover:bg-gray-800/80";
                    btnEn.className = "px-2.5 py-1 rounded-lg text-xs font-bold transition-all flex items-center gap-1 cursor-pointer bg-blue-600 text-white shadow-md shadow-blue-500/30 border border-blue-400/40";
                }
            }
        }

        (function() {
            let initialLang = 'pt';
            try {
                const params = new URLSearchParams(window.location.search);
                const urlLang = params.get('lang');
                const saved = localStorage.getItem('officeclone_lang') || localStorage.getItem('freepdf_lang');
                if (urlLang === 'en' || urlLang === 'pt') {
                    initialLang = urlLang;
                } else if (saved === 'en') {
                    initialLang = 'en';
                }
            } catch(e) {}
            setPageLang(initialLang);
        })();
    </script>
  <script src="/assets/4u-contact.js?v=1" defer></script>
</body>
</html>
