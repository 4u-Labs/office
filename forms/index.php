<?php
header("Cache-Control: no-cache, no-store, must-revalidate");
$assetVer = time();
?>
<!DOCTYPE html>
<html lang="pt-BR" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FormsClone Pro - Formulários, Pesquisas &amp; Quizzes</title>
    <link rel="icon" type="image/png" sizes="32x32" href="/favicon-32x32.png?v=20261120-2">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/xlsx@0.18.5/dist/xlsx.full.min.js"></script>
    <script src="https://accounts.google.com/gsi/client" async defer></script>
    <script src="../js/google-auth.js?v=<?= $assetVer ?>"></script>
    <script src="../js/office-cloud.js?v=<?= $assetVer ?>"></script>
    <script src="js/forms-app.js?v=<?= $assetVer ?>"></script>
</head>
<body class="h-full flex flex-col bg-slate-100 text-slate-900 dark:bg-slate-950 dark:text-slate-100 overflow-hidden">

    <header class="h-12 bg-white dark:bg-slate-900 border-b border-slate-200 dark:border-slate-800 px-3 flex items-center gap-2 flex-shrink-0 overflow-x-auto">
        <a href="../index.php" class="px-2.5 py-1 bg-purple-700 hover:bg-purple-800 text-white rounded text-xs font-bold flex items-center gap-1 flex-shrink-0">← OfficeClone®</a>
        <div class="flex items-center gap-1.5 font-bold text-sm flex-shrink-0">
            <i class="fa-solid fa-square-poll-vertical text-purple-600"></i>
            <span>FormsClone</span>
        </div>

        <div class="flex items-center gap-1 bg-slate-100 dark:bg-slate-800 p-1 rounded-lg text-xs font-semibold ml-2">
            <button data-ftab="editor" onclick="switchFormsTab('editor')" class="ftab-btn px-3 py-1 rounded bg-white dark:bg-slate-700 text-purple-700 shadow-sm" data-i18n="tab_editor">Perguntas</button>
            <button data-ftab="share" onclick="switchFormsTab('share')" class="ftab-btn px-3 py-1 rounded" data-i18n="tab_share">Compartilhar</button>
            <button data-ftab="responses" onclick="switchFormsTab('responses')" class="ftab-btn px-3 py-1 rounded" data-i18n="tab_responses">Respostas &amp; Analytics</button>
        </div>

        <div class="ml-auto flex items-center gap-2 flex-shrink-0">
            <button onclick="FormsApp.saveToBackend().catch(e=>alert(e.message))" class="px-3 py-1 bg-purple-600 hover:bg-purple-700 text-white rounded text-xs font-bold flex items-center gap-1 shadow-sm">
                <i class="fa-solid fa-paper-plane"></i> <span data-i18n="btn_publish">Publicar / Salvar Link</span>
            </button>
            <button onclick="FormsApp.openCloudManager()" class="px-2.5 py-1 bg-sky-600 hover:bg-sky-700 text-white rounded text-xs font-bold flex items-center gap-1">
                <i class="fa-solid fa-cloud"></i> <span data-i18n="btn_cloud">Nuvem</span>
            </button>
            <div class="flex bg-slate-200 dark:bg-slate-800 rounded p-0.5 text-[11px] font-bold">
                <button id="frmLangPt" onclick="setFormsLang('pt')" class="px-1.5 py-0.5 rounded bg-white text-purple-700">PT</button>
                <button id="frmLangEn" onclick="setFormsLang('en')" class="px-1.5 py-0.5 rounded">EN</button>
            </div>
            <div id="googleAuthContainer" class="flex items-center"></div>
        </div>
    </header>

    <div class="flex-1 flex overflow-hidden">
        <!-- Left Palette & My Forms -->
        <aside class="w-64 bg-white dark:bg-slate-900 border-r border-slate-200 dark:border-slate-800 p-3 overflow-y-auto flex-shrink-0 space-y-5">
            <div>
                <div class="text-xs font-bold uppercase text-slate-500 mb-2" data-i18n="add_field">Adicionar Campo</div>
                <div id="frmPaletteGrid" class="grid grid-cols-1 gap-1.5 text-xs"></div>
            </div>
            <div class="pt-3 border-t border-slate-200 dark:border-slate-800">
                <div class="flex items-center justify-between mb-2">
                    <span class="text-xs font-bold uppercase text-slate-500" data-i18n="my_forms">Meus Formulários</span>
                    <button onclick="FormsApp.form={id:'',title:'Novo Formulário',description:'',theme_color:'#6d28d9',is_quiz:false,is_published:true,questions:[]};FormsApp.loadStarterForm();FormsApp.renderAll();" class="text-xs text-purple-600 font-bold">+ Novo</button>
                </div>
                <div id="frmMyFormsList" class="space-y-1.5"></div>
            </div>
        </aside>

        <!-- Main Workspace -->
        <main class="flex-1 overflow-y-auto p-6">
            <div id="fpanel-editor" class="max-w-3xl mx-auto space-y-4">
                <div class="bg-white dark:bg-slate-900 rounded-xl p-5 border-t-8 border-purple-600 shadow-sm space-y-3">
                    <input id="frmTitleInput" oninput="FormsApp.form.title=this.value;FormsApp.saveLocal()" class="w-full text-2xl font-extrabold border-b border-transparent focus:border-purple-500 pb-1 outline-none bg-transparent" placeholder="Título do Formulário">
                    <input id="frmDescInput" oninput="FormsApp.form.description=this.value;FormsApp.saveLocal()" class="w-full text-sm text-slate-600 dark:text-slate-300 border-b border-transparent focus:border-purple-500 pb-1 outline-none bg-transparent" placeholder="Descrição...">
                    <div class="flex flex-wrap items-center gap-4 pt-2 text-xs">
                        <label class="flex items-center gap-2 font-semibold">
                            <span data-i18n="theme_color">Cor do Tema:</span>
                            <input type="color" id="frmThemeColor" oninput="FormsApp.form.theme_color=this.value;FormsApp.saveLocal()" class="h-6 w-10 rounded cursor-pointer border">
                        </label>
                        <label class="flex items-center gap-2 font-bold text-amber-700 dark:text-amber-400 cursor-pointer">
                            <input type="checkbox" id="frmIsQuiz" onchange="FormsApp.form.is_quiz=this.checked;FormsApp.saveLocal();FormsApp.renderQuestions()">
                            <span>🎓 <span data-i18n="quiz_mode">Modo Teste / Quiz (Correção Automática)</span></span>
                        </label>
                    </div>
                </div>

                <div id="frmQuestionsList" class="space-y-3"></div>
            </div>

            <div id="fpanel-share" class="hidden max-w-2xl mx-auto bg-white dark:bg-slate-900 rounded-xl p-6 border border-slate-200 dark:border-slate-800 space-y-4">
                <h2 class="text-lg font-bold" data-i18n="share_title">Link Público para Respostas</h2>
                <p class="text-xs text-slate-500" data-i18n="share_desc">Envie este link para qualquer pessoa responder pelo celular ou computador — sem precisar fazer login.</p>
                <div class="flex gap-2">
                    <input id="frmShareLinkInput" readonly class="flex-1 border rounded-lg px-3 py-2 text-xs font-mono bg-slate-50 dark:bg-slate-800 dark:border-slate-700">
                    <button onclick="navigator.clipboard.writeText(document.getElementById('frmShareLinkInput').value);showFormsToast('📋 Link copiado!')" class="px-4 py-2 bg-purple-600 text-white rounded-lg text-xs font-bold">Copiar</button>
                </div>
                <div class="pt-2 flex flex-wrap items-center gap-4">
                    <a id="frmOpenRespondBtn" href="#" target="_blank" class="inline-flex items-center gap-2 px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white rounded-lg text-xs font-bold">
                        <i class="fa-solid fa-arrow-up-right-from-square"></i> <span data-i18n="open_public">Abrir Página de Resposta</span>
                    </a>
                    <label class="flex items-center gap-2 text-xs font-semibold cursor-pointer">
                        <input type="checkbox" id="frmIsPublished" checked onchange="FormsApp.togglePublished(this.checked)">
                        <span>Aceitar respostas (Publicado)</span>
                    </label>
                </div>
            </div>

            <div id="fpanel-responses" class="hidden max-w-4xl mx-auto">
                <div id="frmAnalyticsContainer"></div>
            </div>
        </main>
    </div>

    <div id="formsToast" class="hidden fixed bottom-5 right-5 bg-slate-900 text-white px-4 py-2.5 rounded-xl text-xs font-bold shadow-xl z-50"></div>

    <script>
        const frmI18n = {
            pt: {
                tab_editor: "Perguntas", tab_share: "Compartilhar", tab_responses: "Respostas & Analytics",
                btn_publish: "Publicar / Salvar Link", btn_cloud: "Nuvem", add_field: "Adicionar Campo",
                my_forms: "Meus Formulários", theme_color: "Cor do Tema:", quiz_mode: "Modo Teste / Quiz (Correção Automática)",
                share_title: "Link Público para Respostas", share_desc: "Envie este link para qualquer pessoa responder pelo celular ou computador.",
                open_public: "Abrir Página de Resposta"
            },
            en: {
                tab_editor: "Questions", tab_share: "Share Link", tab_responses: "Responses & Analytics",
                btn_publish: "Publish / Save Link", btn_cloud: "Cloud", add_field: "Add Field",
                my_forms: "My Forms", theme_color: "Theme Color:", quiz_mode: "Quiz Mode (Auto-Grading)",
                share_title: "Public Response Link", share_desc: "Share this link so anyone can respond on mobile or desktop.",
                open_public: "Open Responder Page"
            }
        };
        let curLang = localStorage.getItem('office_lang') || ((navigator.language || '').toLowerCase().startsWith('pt') ? 'pt' : 'en');
        function setFormsLang(l) { curLang = l; localStorage.setItem('office_lang', l); applyFormsLang(); }
        function applyFormsLang() {
            const d = frmI18n[curLang] || frmI18n.pt;
            document.querySelectorAll('[data-i18n]').forEach(el => {
                const k = el.getAttribute('data-i18n');
                if (d[k]) el.textContent = d[k];
            });
            document.getElementById('frmLangPt').className = 'px-1.5 py-0.5 rounded ' + (curLang === 'pt' ? 'bg-white text-purple-700 shadow-sm' : 'text-slate-500');
            document.getElementById('frmLangEn').className = 'px-1.5 py-0.5 rounded ' + (curLang === 'en' ? 'bg-white text-purple-700 shadow-sm' : 'text-slate-500');
            renderPalette();
            if (window.FormsApp) FormsApp.renderQuestions();
        }
        function renderPalette() {
            const box = document.getElementById('frmPaletteGrid');
            if (!box || !window.FormsApp) return;
            box.innerHTML = FormsApp.QUESTION_TYPES.map(qt => `
                <button onclick="FormsApp.addQuestion('${qt.id}')" class="flex items-center gap-2 px-2.5 py-2 border border-slate-200 dark:border-slate-700 hover:border-purple-500 rounded-lg text-left hover:bg-purple-50 dark:hover:bg-slate-800 transition cursor-pointer">
                    <i class="fa-solid ${qt.icon} text-purple-600 w-4 text-center"></i>
                    <span class="font-medium">${curLang === 'en' ? qt.en : qt.pt}</span>
                </button>`).join('');
        }
        function switchFormsTab(tab) {
            document.querySelectorAll('.ftab-btn').forEach(b => {
                const act = b.dataset.ftab === tab;
                b.className = 'ftab-btn px-3 py-1 rounded ' + (act ? 'bg-white dark:bg-slate-700 text-purple-700 shadow-sm' : '');
            });
            ['editor', 'share', 'responses'].forEach(p => document.getElementById('fpanel-' + p).classList.toggle('hidden', p !== tab));
            if (tab === 'share') FormsApp.renderShareBox();
            if (tab === 'responses') FormsApp.loadResponsesAnalytics();
        }
        window.showFormsToast = function(msg) {
            const t = document.getElementById('formsToast');
            t.textContent = msg;
            t.classList.remove('hidden');
            setTimeout(() => t.classList.add('hidden'), 3000);
        };
        document.addEventListener('DOMContentLoaded', () => {
            applyFormsLang();
            FormsApp.init();
            if (window.GoogleAuth) GoogleAuth.init();
            if (window.OfficeCloud && typeof OfficeCloud.autoLoadFromUrl === 'function') {
                OfficeCloud.autoLoadFromUrl('forms', (doc) => {
                    if (doc && doc.data) FormsApp.loadCloudPayload(doc.data, doc.id);
                });
            }
        });
    </script>
</body>
</html>
