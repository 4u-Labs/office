<?php
header("Cache-Control: no-cache, no-store, must-revalidate");
$assetVersion = time();
?>
<!DOCTYPE html>
<html lang="pt-BR" data-lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no, viewport-fit=cover">
    <title>Termos de Uso / Terms of Use — OfficeClone®</title>
    <meta name="description" content="Termos de Uso e Condições Gerais da suíte OfficeClone® (ExcelClone, WordClone, PointClone, ProjectClone, FreePdf e KeepAi).">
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
                    <i class="fa-solid fa-file-contract"></i>
                </div>
                <div>
                    <h1 class="text-2xl sm:text-3xl font-extrabold text-white tracking-tight">
                        <span data-lang="pt">Termos de Uso &amp; Licenciamento</span>
                        <span data-lang="en">Terms of Use &amp; Licensing</span>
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

            <!-- 1. Licença de Uso e Acesso Gratuito -->
            <section class="bg-gray-900/60 p-6 sm:p-7 rounded-2xl border border-gray-800/90 shadow-xl">
                <h2 class="text-lg font-bold text-white mb-3 flex items-center gap-2">
                    <span class="w-6 h-6 rounded-lg bg-blue-500/10 text-blue-400 inline-flex items-center justify-center text-xs font-bold">1</span>
                    <span data-lang="pt">Concessão de Licença &amp; Acesso Livre</span>
                    <span data-lang="en">License Grant &amp; Open Access</span>
                </h2>
                <div data-lang="pt">
                    <p class="mb-3">A suíte <strong>OfficeClone®</strong> é disponibilizada para acesso via web sob licença de uso pessoal, acadêmica e comercial sem a exigência de mensalidades ou assinaturas obrigatórias para suas funções essenciais de edição.</p>
                    <p>Você tem o direito de criar, editar, formatar, salvar e exportar planilhas (ExcelClone), documentos de texto (WordClone), apresentações (PointClone), cronogramas Gantt (ProjectClone), arquivos PDF e assinaturas (FreePdf) e anotações (KeepAi) em qualquer dispositivo compatível.</p>
                </div>
                <div data-lang="en">
                    <p class="mb-3">The <strong>OfficeClone®</strong> suite is provided for web access under a personal, academic, and commercial use license with no mandatory monthly subscription fees for its core editing features.</p>
                    <p>You have full rights to create, modify, format, save, and export spreadsheets (ExcelClone), text documents (WordClone), slide decks (PointClone), Gantt project schedules (ProjectClone), PDF files with signatures (FreePdf), and notes (KeepAi) across any compatible device.</p>
                </div>
            </section>

            <!-- 2. Propriedade Intelectual do Usuário -->
            <section class="bg-gray-900/60 p-6 sm:p-7 rounded-2xl border border-gray-800/90 shadow-xl">
                <h2 class="text-lg font-bold text-white mb-3 flex items-center gap-2">
                    <span class="w-6 h-6 rounded-lg bg-blue-500/10 text-blue-400 inline-flex items-center justify-center text-xs font-bold">2</span>
                    <span data-lang="pt">Propriedade Intelectual &amp; Titularidade dos Documentos</span>
                    <span data-lang="en">Intellectual Property &amp; User Content Ownership</span>
                </h2>
                <div data-lang="pt">
                    <p class="mb-3"><strong>Seus dados e criações pertencem exclusivamente a você.</strong> O OfficeClone não reivindica quaisquer direitos de propriedade, direitos autorais ou cotas de titularidade sobre os textos, planilhas, códigos, apresentações, contratos ou assinaturas criados ou manipulados por você na plataforma.</p>
                    <p>A marca nominativa <em>OfficeClone®</em>, seus logotipos, interfaces visuais, códigos de software e marcas associadas são de propriedade intelectual exclusiva da 4U.IA.BR.</p>
                </div>
                <div data-lang="en">
                    <p class="mb-3"><strong>Your data and creations belong entirely to you.</strong> OfficeClone claims zero ownership, copyright, or moral rights over documents, spreadsheets, slides, code, contracts, or digital signatures produced or handled by you on the platform.</p>
                    <p>The <em>OfficeClone®</em> brand, trademarks, graphical user interface design, and underlying software code are the intellectual property of 4U.IA.BR.</p>
                </div>
            </section>

            <!-- 3. Diretrizes de Uso Aceitável -->
            <section class="bg-gray-900/60 p-6 sm:p-7 rounded-2xl border border-gray-800/90 shadow-xl">
                <h2 class="text-lg font-bold text-white mb-3 flex items-center gap-2">
                    <span class="w-6 h-6 rounded-lg bg-blue-500/10 text-blue-400 inline-flex items-center justify-center text-xs font-bold">3</span>
                    <span data-lang="pt">Diretrizes de Conduta e Uso Aceitável</span>
                    <span data-lang="en">Acceptable Use &amp; Platform Guidelines</span>
                </h2>
                <div data-lang="pt">
                    <p class="mb-3">Ao utilizar as ferramentas da suíte OfficeClone, o usuário concorda em não:</p>
                    <ul class="list-disc pl-5 space-y-1 text-gray-300">
                        <li>Realizar engenharia reversa maliciosa, injeção de malware ou tentativas de desestabilização da infraestrutura;</li>
                        <li>Utilizar robôs automatizados de scraping ou envio abusivo de requisições às APIs de IA;</li>
                        <li>Falsificar identidades de login ou tentar burlar o sistema de créditos do ecossistema;</li>
                        <li>Utilizar os geradores e editores para produzir ou distribuir material ilegal, difamatório ou fraudulento.</li>
                    </ul>
                </div>
                <div data-lang="en">
                    <p class="mb-3">When utilizing the OfficeClone productivity tools, you agree not to:</p>
                    <ul class="list-disc pl-5 space-y-1 text-gray-300">
                        <li>Engage in malicious reverse engineering, code injection, or deliberate platform disruption;</li>
                        <li>Deploy automated scrapers or abusive request loops against backend AI endpoints;</li>
                        <li>Impersonate other user accounts or attempt to manipulate system credit balances;</li>
                        <li>Generate or disseminate illegal, infringing, or fraudulent materials through the document editors.</li>
                    </ul>
                </div>
            </section>

            <!-- 4. Créditos de IA & Compras -->
            <section class="bg-gray-900/60 p-6 sm:p-7 rounded-2xl border border-gray-800/90 shadow-xl">
                <h2 class="text-lg font-bold text-white mb-3 flex items-center gap-2">
                    <span class="w-6 h-6 rounded-lg bg-blue-500/10 text-blue-400 inline-flex items-center justify-center text-xs font-bold">4</span>
                    <span data-lang="pt">Créditos de Inteligência Artificial &amp; Pagamentos</span>
                    <span data-lang="en">AI Credits &amp; Payment Operations</span>
                </h2>
                <div data-lang="pt">
                    <p class="mb-3">Recursos avançados de inteligência artificial utilizam um sistema unificado de créditos. Cada novo usuário recebe créditos de boas-vindas para testar as ferramentas gratuitamente.</p>
                    <p>Pacotes adicionais de créditos adquiridos via PIX (Mercado Pago) ou PayPal são creditados instantaneamente na conta do usuário e possuem validade contínua enquanto a conta estiver ativa. Por se tratarem de bens digitais de consumo imediato, créditos já consumidos em requisições de IA não são reembolsáveis.</p>
                </div>
                <div data-lang="en">
                    <p class="mb-3">Advanced artificial intelligence tools operate on a unified credit system. Every new user receives complementary trial credits to experiment with all AI copilots across the suite.</p>
                    <p>Additional credit packages purchased via PIX (Mercado Pago) or PayPal are immediately topped up to the user's account and do not expire while the account is in good standing. As instant digital consumables, credits already spent on AI queries are non-refundable.</p>
                </div>
            </section>

            <!-- 5. Isenção de Garantias -->
            <section class="bg-gray-900/60 p-6 sm:p-7 rounded-2xl border border-gray-800/90 shadow-xl">
                <h2 class="text-lg font-bold text-white mb-3 flex items-center gap-2">
                    <span class="w-6 h-6 rounded-lg bg-blue-500/10 text-blue-400 inline-flex items-center justify-center text-xs font-bold">5</span>
                    <span data-lang="pt">Isenção de Garantias &amp; Limitação de Responsabilidade</span>
                    <span data-lang="en">Disclaimer of Warranties &amp; Limitation of Liability</span>
                </h2>
                <div data-lang="pt">
                    <p class="mb-3">A suíte é fornecida "no estado em que se encontra" ("as is") e "conforme disponível". Embora adotemos rigorosas práticas de engenharia de software para assegurar estabilidade contínua, recomendamos que o usuário salve e faça backups regulares de seus documentos em mídias locais ou em seus serviços de nuvem de preferência.</p>
                    <p>O OfficeClone não se responsabiliza por perdas ocasionadas por falhas de energia do dispositivo do usuário, fechamento involuntário de abas do navegador ou panes de conexão locais.</p>
                </div>
                <div data-lang="en">
                    <p class="mb-3">The suite is provided on an "as is" and "as available" basis. While we follow rigorous software testing and modern web standards to ensure high reliability, users are encouraged to maintain regular backups of important documents to local media or designated cloud storage.</p>
                    <p>OfficeClone is not liable for data loss caused by local hardware malfunctions, involuntary browser crashes, or power disruptions on the client device.</p>
                </div>
            </section>

            <!-- 6. Legislação e Contato Legal -->
            <section class="bg-gray-900/60 p-6 sm:p-7 rounded-2xl border border-gray-800/90 shadow-xl">
                <h2 class="text-lg font-bold text-white mb-3 flex items-center gap-2">
                    <span class="w-6 h-6 rounded-lg bg-blue-500/10 text-blue-400 inline-flex items-center justify-center text-xs font-bold">6</span>
                    <span data-lang="pt">Legislação Aplicável &amp; Notificações</span>
                    <span data-lang="en">Governing Law &amp; Legal Notices</span>
                </h2>
                <div data-lang="pt">
                    <p class="mb-3">Estes Termos de Uso são regidos pelas leis da República Federativa do Brasil, em especial pelo Marco Civil da Internet (Lei nº 12.965/2014) e pelo Código de Defesa do Consumidor quando aplicável.</p>
                    <p>Para dúvidas jurídicas, licenciamento institucional ou esclarecimentos sobre os presentes termos, contate: <a href="mailto:contato@4u.ia.br" class="text-blue-400 font-semibold hover:underline">contato@4u.ia.br</a>.</p>
                </div>
                <div data-lang="en">
                    <p class="mb-3">These Terms of Use are governed and construed in accordance with the laws of the Federative Republic of Brazil, notably the Brazilian Civil Rights Framework for the Internet (Law No. 12,965/2014).</p>
                    <p>For legal inquiries, corporate licensing, or notifications regarding these Terms, please reach out to: <a href="mailto:contato@4u.ia.br" class="text-blue-400 font-semibold hover:underline">contato@4u.ia.br</a>.</p>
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
                <a href="privacidade.php" class="hover:text-blue-400 transition-colors">
                    <span data-lang="pt">Política de Privacidade</span>
                    <span data-lang="en">Privacy Policy</span>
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
