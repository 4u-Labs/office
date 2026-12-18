<?php
header("Cache-Control: no-cache, no-store, must-revalidate");
$assetVersion = time();
?>
<!DOCTYPE html>
<html lang="pt-BR" data-lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no, viewport-fit=cover">
    <title>Política de Privacidade &amp; LGPD / Privacy Policy — OfficeClone®</title>
    <meta name="description" content="Política de Privacidade e conformidade LGPD/GDPR da suíte OfficeClone® (ExcelClone, WordClone, PointClone, ProjectClone, FreePdf e KeepAi).">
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
                    <i class="fa-solid fa-shield-halved"></i>
                </div>
                <div>
                    <h1 class="text-2xl sm:text-3xl font-extrabold text-white tracking-tight">
                        <span data-lang="pt">Política de Privacidade &amp; LGPD</span>
                        <span data-lang="en">Privacy Policy &amp; LGPD / GDPR</span>
                    </h1>
                    <p class="text-xs text-gray-400 mt-0.5">
                        <span data-lang="pt">OfficeClone® Web Suite &bull; Última atualização: <?php echo date("d/m/Y"); ?></span>
                        <span data-lang="en">OfficeClone® Web Suite &bull; Last updated: <?php echo date("F d, Y"); ?></span>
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

        <!-- Seções do Documento -->
        <div class="space-y-6 text-sm text-gray-300 leading-relaxed">

            <!-- 1. Escopo e Princípio Privacy by Design -->
            <section class="bg-gray-900/60 p-6 sm:p-7 rounded-2xl border border-gray-800/90 shadow-xl">
                <h2 class="text-lg font-bold text-white mb-3 flex items-center gap-2">
                    <span class="w-6 h-6 rounded-lg bg-blue-500/10 text-blue-400 inline-flex items-center justify-center text-xs font-bold">1</span>
                    <span data-lang="pt">Escopo da Suíte &amp; Princípio Privacy by Design</span>
                    <span data-lang="en">Suite Scope &amp; Privacy by Design Architecture</span>
                </h2>
                <div data-lang="pt">
                    <p class="mb-3">Esta Política de Privacidade aplica-se integralmente a todos os produtos, ferramentas e serviços que compõem o ecossistema <strong>OfficeClone®</strong>, incluindo:</p>
                    <ul class="list-disc pl-5 space-y-1 text-gray-300 mb-3">
                        <li><strong>ExcelClone:</strong> Editor completo de planilhas eletrônicas compatível com arquivos <code>.xlsx</code>;</li>
                        <li><strong>WordClone:</strong> Processador de textos profissionais e minutas com paginação A4 e exportação <code>.docx</code>;</li>
                        <li><strong>PointClone:</strong> Criador de apresentações de slides widescreen 16:9;</li>
                        <li><strong>ProjectClone:</strong> Gestor de cronogramas com Gráfico de Gantt e quadros Kanban;</li>
                        <li><strong>FreePdf:</strong> Estúdio de visualização, edição, anotação e assinatura digital de PDFs;</li>
                        <li><strong>KeepAi:</strong> Bloco de notas inteligentes com inteligência artificial integrada.</li>
                    </ul>
                    <p>O OfficeClone foi concebido sob a premissa de <em>Privacy by Design</em> (Privacidade desde a Concepção). Grande parte do núcleo de processamento documental opera no lado do cliente (<em>client-side</em>), garantindo que seus dados nunca trafeguem sem necessidade para servidores centrais.</p>
                </div>
                <div data-lang="en">
                    <p class="mb-3">This Privacy Policy applies to all applications, tools, and services within the <strong>OfficeClone®</strong> productivity suite, including:</p>
                    <ul class="list-disc pl-5 space-y-1 text-gray-300 mb-3">
                        <li><strong>ExcelClone:</strong> Spreadsheet editor natively compatible with <code>.xlsx</code> files;</li>
                        <li><strong>WordClone:</strong> Professional document processor with real-time A4 pagination and <code>.docx</code> export;</li>
                        <li><strong>PointClone:</strong> Presentation and visual slide creator with widescreen 16:9 support;</li>
                        <li><strong>ProjectClone:</strong> Agile project manager with interactive Gantt charts and Kanban boards;</li>
                        <li><strong>FreePdf:</strong> PDF viewer, editor, annotator, and digital signature studio;</li>
                        <li><strong>KeepAi:</strong> AI-powered smart notepad and checklist organizer.</li>
                    </ul>
                    <p>OfficeClone is architected around <em>Privacy by Design</em> principles. The core document processing engines execute on the client side (in-browser), ensuring that your sensitive files do not travel unnecessarily across central servers.</p>
                </div>
            </section>

            <!-- 2. Processamento Local vs Sincronização em Nuvem -->
            <section class="bg-gray-900/60 p-6 sm:p-7 rounded-2xl border border-gray-800/90 shadow-xl">
                <h2 class="text-lg font-bold text-white mb-3 flex items-center gap-2">
                    <span class="w-6 h-6 rounded-lg bg-blue-500/10 text-blue-400 inline-flex items-center justify-center text-xs font-bold">2</span>
                    <span data-lang="pt">Processamento Local &amp; Retenção Zero de Documentos</span>
                    <span data-lang="en">Local Processing &amp; Zero File Retention</span>
                </h2>
                <div data-lang="pt">
                    <p class="mb-3">Nos módulos <strong>ExcelClone</strong>, <strong>WordClone</strong>, <strong>PointClone</strong> e <strong>FreePdf</strong>, toda a leitura, renderização, alteração de fórmulas, edição de parágrafos e inserção de assinaturas digitais ocorrem <strong>100% na memória do navegador do seu dispositivo</strong>.</p>
                    <p>Ao abrir um arquivo do seu computador ou exportar um documento gerado, o arquivo <strong>não é carregado nem armazenado em servidores externos</strong> da 4U. Seus contratos, extratos financeiros, demonstrativos contábeis e apresentações confidenciais permanecem estritamente sob sua guarda e controle.</p>
                </div>
                <div data-lang="en">
                    <p class="mb-3">In <strong>ExcelClone</strong>, <strong>WordClone</strong>, <strong>PointClone</strong>, and <strong>FreePdf</strong>, all file rendering, formula calculations, paragraph formatting, and digital signature placement execute <strong>100% within your local browser sandbox and memory</strong>.</p>
                    <p>When you open a local file or export a generated document, that file is <strong>never uploaded to or permanently stored on central servers</strong>. Your legal contracts, financial sheets, and confidential slides remain strictly in your own possession.</p>
                </div>
            </section>

            <!-- 3. Autenticação Google & Permissões -->
            <section class="bg-gray-900/60 p-6 sm:p-7 rounded-2xl border border-gray-800/90 shadow-xl">
                <h2 class="text-lg font-bold text-white mb-3 flex items-center gap-2">
                    <span class="w-6 h-6 rounded-lg bg-blue-500/10 text-blue-400 inline-flex items-center justify-center text-xs font-bold">3</span>
                    <span data-lang="pt">Autenticação Google Identity Services</span>
                    <span data-lang="en">Google Identity Services &amp; Access Controls</span>
                </h2>
                <div data-lang="pt">
                    <p class="mb-3">Para sincronizar notas no KeepAi ou vincular sua carteira de créditos de IA, o usuário pode opcionalmente conectar sua Conta Google.</p>
                    <p>Coletamos estritamente o identificador público, nome, e-mail e foto de perfil autorizados por você. Todas as requisições de login são validadas criptograficamente no backend através do endpoint oficial do Google OAuth2 (com verificação de <code>access_token</code>). Não temos acesso à sua senha do Google, contatos ou e-mails do Gmail.</p>
                </div>
                <div data-lang="en">
                    <p class="mb-3">To sync notes across devices in KeepAi or connect your unified AI credit wallet, you may optionally sign in using your Google Account.</p>
                    <p>We collect only your public user identifier, full name, email address, and profile picture authorized by you. Every login request is cryptographically validated on our server via Google's OAuth2 userinfo endpoint. We never possess access to your Google password, contact lists, or personal Gmail inbox.</p>
                </div>
            </section>

            <!-- 4. Inteligência Artificial Ética e Proteção de Dados -->
            <section class="bg-gray-900/60 p-6 sm:p-7 rounded-2xl border border-gray-800/90 shadow-xl">
                <h2 class="text-lg font-bold text-white mb-3 flex items-center gap-2">
                    <span class="w-6 h-6 rounded-lg bg-blue-500/10 text-blue-400 inline-flex items-center justify-center text-xs font-bold">4</span>
                    <span data-lang="pt">Uso de Inteligência Artificial &amp; Zero Treinamento de Modelos</span>
                    <span data-lang="en">Artificial Intelligence &amp; Zero Model Training</span>
                </h2>
                <div data-lang="pt">
                    <p class="mb-3">Ao solicitar assistência de IA (como redação de minutas no WordClone, fórmulas no ExcelClone, sugestões no KeepAi ou análise no FreePdf), os dados do prompt são transmitidos via conexão segura e criptografada (TLS 1.3) para as APIs oficiais dos nossos provedores (OpenAI / DeepSeek).</p>
                    <p class="font-medium text-emerald-400 bg-emerald-950/40 border border-emerald-500/20 p-3 rounded-xl">
                        🔒 <strong>Garantia de Privacidade:</strong> Nossos acordos de uso de API corporativa garantem que <strong>nenhum texto, documento ou dado inserido por você é utilizado para treinar ou aprimorar modelos públicos de IA</strong>.
                    </p>
                </div>
                <div data-lang="en">
                    <p class="mb-3">When you interact with AI features (such as draft writing in WordClone, formula generation in ExcelClone, note refinement in KeepAi, or PDF summarization), your prompt data is transmitted over an encrypted TLS 1.3 connection to official API providers (OpenAI / DeepSeek).</p>
                    <p class="font-medium text-emerald-400 bg-emerald-950/40 border border-emerald-500/20 p-3 rounded-xl">
                        🔒 <strong>Zero Training Guarantee:</strong> Our enterprise API configurations guarantee that <strong>no user data, text prompt, or document snippet is ever retained to train public artificial intelligence models</strong>.
                    </p>
                </div>
            </section>

            <!-- 5. Pagamentos Seguros -->
            <section class="bg-gray-900/60 p-6 sm:p-7 rounded-2xl border border-gray-800/90 shadow-xl">
                <h2 class="text-lg font-bold text-white mb-3 flex items-center gap-2">
                    <span class="w-6 h-6 rounded-lg bg-blue-500/10 text-blue-400 inline-flex items-center justify-center text-xs font-bold">5</span>
                    <span data-lang="pt">Segurança Financeira: Mercado Pago (PIX) &amp; PayPal</span>
                    <span data-lang="en">Payment Security: Mercado Pago (PIX) &amp; PayPal Live</span>
                </h2>
                <div data-lang="pt">
                    <p class="mb-3">A aquisição de créditos de IA ou recursos VIP é processada diretamente através das plataformas líderes de pagamento: <strong>Mercado Pago</strong> (PIX instantâneo no Brasil) e <strong>PayPal</strong> (transações internacionais seguras).</p>
                    <p>O OfficeClone <strong>não armazena números de cartão de crédito, códigos de segurança (CVV) nem senhas bancárias</strong>. Toda a liquidação financeira ocorre no ambiente seguro e certificado com padrão PCI-DSS dos próprios intermediadores.</p>
                </div>
                <div data-lang="en">
                    <p class="mb-3">Purchases of AI credits or PRO upgrades are processed directly by industry-leading payment gateways: <strong>Mercado Pago</strong> (instant PIX payments in Brazil) and <strong>PayPal</strong> (secure international transactions).</p>
                    <p>OfficeClone <strong>does not store credit card numbers, CVV security codes, or bank passwords</strong>. All financial transactions take place within PCI-DSS certified checkout environments provided directly by the payment processors.</p>
                </div>
            </section>

            <!-- 6. Conformidade LGPD & GDPR e DPO -->
            <section class="bg-gray-900/60 p-6 sm:p-7 rounded-2xl border border-gray-800/90 shadow-xl">
                <h2 class="text-lg font-bold text-white mb-3 flex items-center gap-2">
                    <span class="w-6 h-6 rounded-lg bg-blue-500/10 text-blue-400 inline-flex items-center justify-center text-xs font-bold">6</span>
                    <span data-lang="pt">Direitos do Usuário (LGPD / GDPR) &amp; Contato do DPO</span>
                    <span data-lang="en">User Rights (LGPD / GDPR) &amp; DPO Inquiries</span>
                </h2>
                <div data-lang="pt">
                    <p class="mb-3">Em conformidade com a Lei Geral de Proteção de Dados (Lei nº 13.709/2018 - LGPD) e com o Regulamento Geral sobre a Proteção de Dados (GDPR), você tem o direito de solicitar confirmação de tratamento, acesso aos seus dados cadastrais, correção de inconsistências e eliminação de seus registros.</p>
                    <p>Para exercer quaisquer desses direitos ou esclarecer dúvidas sobre a privacidade da suíte OfficeClone, entre em contato com nosso Encarregado de Proteção de Dados (DPO):</p>
                    <div class="mt-3 p-3.5 bg-gray-950/80 rounded-xl border border-gray-800 flex items-center justify-between">
                        <div>
                            <div class="font-bold text-white text-xs">Encarregado de Proteção de Dados (DPO)</div>
                            <div class="text-xs text-blue-400 font-mono">contato@4u.ia.br</div>
                        </div>
                        <a href="mailto:contato@4u.ia.br" class="px-3 py-1.5 bg-blue-600 hover:bg-blue-500 text-white font-bold text-xs rounded-lg shadow transition-all">Enviar E-mail</a>
                    </div>
                </div>
                <div data-lang="en">
                    <p class="mb-3">Under the Brazilian General Data Protection Law (LGPD) and the EU General Data Protection Regulation (GDPR), you possess full rights to confirm processing, access your data records, request corrections, and demand permanent erasure of your account.</p>
                    <p>To exercise any of these statutory rights or seek clarifications regarding privacy practices across the OfficeClone suite, please reach out directly to our Data Protection Officer:</p>
                    <div class="mt-3 p-3.5 bg-gray-950/80 rounded-xl border border-gray-800 flex items-center justify-between">
                        <div>
                            <div class="font-bold text-white text-xs">Data Protection Officer (DPO)</div>
                            <div class="text-xs text-blue-400 font-mono">contato@4u.ia.br</div>
                        </div>
                        <a href="mailto:contato@4u.ia.br" class="px-3 py-1.5 bg-blue-600 hover:bg-blue-500 text-white font-bold text-xs rounded-lg shadow transition-all">Send Email</a>
                    </div>
                </div>
            </section>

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
                <a href="termos.php" class="hover:text-blue-400 transition-colors">
                    <span data-lang="pt">Termos de Uso</span>
                    <span data-lang="en">Terms of Use</span>
                </a>
                <span>•</span>
                <a href="suporte.php" class="hover:text-blue-400 transition-colors">
                    <span data-lang="pt">Suporte Técnico &amp; FAQ</span>
                    <span data-lang="en">Technical Support &amp; FAQ</span>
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
