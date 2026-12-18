<?php
header("Cache-Control: no-cache, no-store, must-revalidate");
$formId = htmlspecialchars($_GET['id'] ?? '', ENT_QUOTES, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FormsClone — Responder Formulário</title>
    <link rel="icon" type="image/png" sizes="32x32" href="/favicon-32x32.png?v=20261120-2">
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-slate-100 text-slate-900 py-8 px-4">
    <div id="responderApp" class="max-w-2xl mx-auto space-y-4">
        <div class="bg-white rounded-xl p-8 text-center shadow-sm text-sm text-slate-500">Carregando formulário...</div>
    </div>

    <script>
        const FORM_ID = <?= json_encode($formId) ?>;
        let formSpec = null;

        function esc(s) {
            return String(s == null ? '' : s).replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');
        }

        async function loadPublicForm() {
            if (!FORM_ID) {
                document.getElementById('responderApp').innerHTML = '<div class="bg-white rounded-xl p-8 text-center text-red-600 font-bold">ID do formulário não especificado.</div>';
                return;
            }
            const res = await fetch('api/forms.php?action=public_get&id=' + encodeURIComponent(FORM_ID));
            const data = await res.json();
            if (!data.ok || !data.form) {
                document.getElementById('responderApp').innerHTML = `<div class="bg-white rounded-xl p-8 text-center text-red-600 font-bold">${esc(data.error || 'Formulário não encontrado ou encerrado.')}</div>`;
                return;
            }
            formSpec = data.form;
            document.title = formSpec.title + ' — FormsClone';
            renderForm();
        }

        function renderForm() {
            const qs = (formSpec.schema && formSpec.schema.questions) || [];
            const theme = formSpec.theme_color || '#6d28d9';

            const cardsHtml = qs.map((q) => {
                if (q.type === 'section') {
                    return `<div class="bg-white rounded-xl p-4 border-l-4 shadow-sm" style="border-left-color:${esc(theme)}"><h3 class="font-bold text-base">${esc(q.label)}</h3></div>`;
                }
                const reqBadge = q.required ? '<span class="text-red-500 ml-1">*</span>' : '';
                let fieldHtml = '';
                if (q.type === 'long_text') {
                    fieldHtml = `<textarea data-qid="${esc(q.id)}" rows="3" class="w-full border border-slate-300 rounded-lg p-2.5 text-sm outline-none focus:border-purple-600" ${q.required ? 'required' : ''}></textarea>`;
                } else if (q.type === 'multiple_choice' || q.type === 'likert') {
                    fieldHtml = (q.options || []).map((opt, oIdx) => `
                        <label class="flex items-center gap-2 py-1 text-sm cursor-pointer">
                            <input type="radio" name="q_${esc(q.id)}" data-qid="${esc(q.id)}" value="${esc(opt)}" ${q.required && oIdx === 0 ? 'required' : ''}> <span>${esc(opt)}</span>
                        </label>`).join('');
                } else if (q.type === 'checkboxes') {
                    fieldHtml = (q.options || []).map((opt) => `
                        <label class="flex items-center gap-2 py-1 text-sm cursor-pointer">
                            <input type="checkbox" data-qid="${esc(q.id)}" value="${esc(opt)}"> <span>${esc(opt)}</span>
                        </label>`).join('');
                } else if (q.type === 'dropdown') {
                    fieldHtml = `<select data-qid="${esc(q.id)}" class="w-full border border-slate-300 rounded-lg p-2.5 text-sm bg-white" ${q.required ? 'required' : ''}>
                        <option value="">Selecione...</option>
                        ${(q.options || []).map(opt => `<option value="${esc(opt)}">${esc(opt)}</option>`).join('')}
                    </select>`;
                } else if (q.type === 'rating') {
                    fieldHtml = `<div class="flex gap-2" data-rating-qid="${esc(q.id)}">
                        ${[1, 2, 3, 4, 5].map((n, rIdx) => `<label class="cursor-pointer px-3 py-1.5 border rounded-lg hover:bg-amber-50 text-sm font-bold"><input type="radio" name="q_${esc(q.id)}" data-qid="${esc(q.id)}" value="${n}" class="mr-1" ${q.required && rIdx === 0 ? 'required' : ''}>${n} ★</label>`).join('')}
                    </div>`;
                } else if (q.type === 'date') {
                    fieldHtml = `<input type="date" data-qid="${esc(q.id)}" class="border border-slate-300 rounded-lg p-2 text-sm" ${q.required ? 'required' : ''}>`;
                } else {
                    fieldHtml = `<input type="${q.type === 'file_url' ? 'url' : 'text'}" data-qid="${esc(q.id)}" placeholder="${q.type === 'file_url' ? 'https://...' : 'Sua resposta...'}" class="w-full border border-slate-300 rounded-lg p-2.5 text-sm outline-none focus:border-purple-600" ${q.required ? 'required' : ''}>`;
                }

                return `<div class="bg-white rounded-xl p-5 shadow-sm border border-slate-200 space-y-2">
                    <label class="block font-semibold text-sm">${esc(q.label)}${reqBadge}</label>
                    ${fieldHtml}
                </div>`;
            }).join('');

            document.getElementById('responderApp').innerHTML = `
                <form id="publicRespondForm" class="space-y-4">
                    <div class="bg-white rounded-xl p-6 shadow-sm border-t-8 space-y-2" style="border-top-color:${esc(theme)}">
                        <h1 class="text-2xl font-extrabold">${esc(formSpec.title)}</h1>
                        ${formSpec.description ? `<p class="text-sm text-slate-600">${esc(formSpec.description)}</p>` : ''}
                        ${formSpec.is_quiz ? '<div class="inline-block px-2.5 py-0.5 bg-amber-100 text-amber-800 rounded text-xs font-bold">🎓 Quiz com correção automática</div>' : ''}
                    </div>
                    <div class="bg-white rounded-xl p-5 shadow-sm border border-slate-200 grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-semibold text-slate-600 mb-1">Seu Nome (opcional)</label>
                            <input id="respName" class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-600 mb-1">Seu E-mail (opcional)</label>
                            <input id="respEmail" type="email" class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm">
                        </div>
                    </div>
                    ${cardsHtml}
                    <div class="flex items-center justify-between pt-2">
                        <button type="submit" class="px-6 py-2.5 rounded-xl text-white font-bold text-sm shadow-md cursor-pointer" style="background:${esc(theme)}">Enviar Resposta</button>
                        <span class="text-xs text-slate-400">Powered by OfficeClone FormsClone</span>
                    </div>
                </form>`;

            document.getElementById('publicRespondForm').onsubmit = submitPublicForm;
        }

        async function submitPublicForm(ev) {
            ev.preventDefault();
            const qs = (formSpec.schema && formSpec.schema.questions) || [];
            const answers = {};
            for (const q of qs) {
                if (q.type === 'section') continue;
                if (q.type === 'checkboxes') {
                    answers[q.id] = Array.from(document.querySelectorAll(`[data-qid="${q.id}"]:checked`)).map(x => x.value);
                    if (q.required && answers[q.id].length === 0) {
                        alert('Por favor, responda à pergunta obrigatória: ' + q.label);
                        return;
                    }
                } else if (['multiple_choice', 'rating', 'likert'].includes(q.type)) {
                    const chk = document.querySelector(`[data-qid="${q.id}"]:checked`);
                    answers[q.id] = chk ? chk.value : '';
                    if (q.required && !answers[q.id]) {
                        alert('Por favor, responda à pergunta obrigatória: ' + q.label);
                        return;
                    }
                } else {
                    const inp = document.querySelector(`[data-qid="${q.id}"]`);
                    answers[q.id] = inp ? inp.value.trim() : '';
                    if (q.required && !answers[q.id]) {
                        alert('Por favor, preencha a pergunta obrigatória: ' + q.label);
                        if (inp) inp.focus();
                        return;
                    }
                }
            }

            const res = await fetch('api/forms.php?action=submit', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({
                    form_id: FORM_ID,
                    respondent_name: document.getElementById('respName').value.trim(),
                    respondent_email: document.getElementById('respEmail').value.trim(),
                    answers
                })
            });
            const data = await res.json();
            if (!data.ok) return alert(data.error || 'Erro ao enviar resposta.');

            let quizHtml = '';
            if (data.is_quiz && data.max_score > 0) {
                const rows = (data.breakdown || []).map(b => `
                    <div class="p-2 rounded border text-xs flex justify-between ${b.correct ? 'bg-emerald-50 border-emerald-200' : 'bg-red-50 border-red-200'}">
                        <span>${esc(b.label)}</span>
                        <strong>${b.points_earned} / ${b.points_possible}</strong>
                    </div>`).join('');
                quizHtml = `<div class="mt-4 pt-4 border-t text-left space-y-2">
                    <div class="text-lg font-extrabold text-purple-700">Sua Nota: ${data.score} / ${data.max_score}</div>
                    ${rows}
                </div>`;
            }

            document.getElementById('responderApp').innerHTML = `
                <div class="bg-white rounded-xl p-8 text-center shadow-md space-y-3">
                    <div class="text-4xl">✅</div>
                    <h2 class="text-xl font-extrabold text-slate-900">Resposta registrada com sucesso!</h2>
                    <p class="text-sm text-slate-500">Obrigado por responder "${esc(formSpec.title)}".</p>
                    ${quizHtml}
                </div>`;
        }

        loadPublicForm();
    </script>
</body>
</html>
