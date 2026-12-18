/**
 * PointClone - Motor de IA Local 100% Gratuito
 * - Prompt-to-Deck, Doc-to-Slides, Enhance Slide e Speaker Notes locais
 */
(function (root, factory) {
  const api = factory(root);
  if (typeof module !== 'undefined' && module.exports) module.exports = api;
  if (root) root.PointLocalAI = api;
})(typeof globalThis !== 'undefined' ? globalThis : this, function (root) {
  function core() {
    if (root && root.OfficeLocalAICore) return root.OfficeLocalAICore;
    if (typeof require === 'function') return require('../../js/office-local-ai-core.js');
    throw new Error('OfficeLocalAICore não carregado.');
  }

  function buildCoverHtml(title, subtitle) {
    const esc = core().escapeHtml;
    return `<div contenteditable="true" class="text-4xl font-black mb-4 outline-none" oninput="handleSlideContentChange()">${esc(title)}</div>`
      + `<div contenteditable="true" class="text-lg opacity-85 outline-none mb-6" oninput="handleSlideContentChange()">${esc(subtitle)}</div>`
      + `<div contenteditable="true" class="text-xs uppercase tracking-wider opacity-70 outline-none" oninput="handleSlideContentChange()">PointClone Executive Deck</div>`;
  }

  function buildBulletsHtml(title, bullets, footerNote = '') {
    const esc = core().escapeHtml;
    const listItems = bullets
      .map(b => `<li class="mb-2">${esc(b)}</li>`)
      .join('');
    return `<h3 contenteditable="true" class="text-2xl font-extrabold mb-4 outline-none" oninput="handleSlideContentChange()">${esc(title)}</h3>`
      + `<ul contenteditable="true" class="list-disc pl-6 space-y-2 text-base outline-none" oninput="handleSlideContentChange()">${listItems}</ul>`
      + (footerNote ? `<p contenteditable="true" class="mt-5 text-xs opacity-75 italic outline-none" oninput="handleSlideContentChange()">${esc(footerNote)}</p>` : '');
  }

  function cleanTopic(promptText, lang) {
    let t = String(promptText || '')
      .replace(/^(criar|gerar|apresentacao|pitch deck|slides?|sobre|para)\s+/i, '')
      .split(/[.\n]/)[0]
      .trim();
    if (!t) t = lang === 'en' ? 'Executive Strategy' : 'Apresentação Executiva';
    return t.length > 70 ? t.slice(0, 67).replace(/\s+\S*$/, '') + '...' : t;
  }

  function generateDeck(promptText, numSlides = 5, theme = 'orange', lang = 'pt') {
    const c = core();
    const resolvedLang = c.detectLanguage(promptText, lang);
    const isEn = resolvedLang === 'en';
    const norm = c.normalizeText(promptText);
    const count = Math.max(3, Math.min(8, parseInt(numSlides, 10) || 5));
    const title = cleanTopic(promptText, resolvedLang);

    const isPitch = /(pitch|investidor|seed|startup|investor|saas|modelo de negocio|tracao)/.test(norm);
    const isQuarterly = /(trimestr|q1|q2|q3|q4|resultados|receita|retencao|earnings|metrics)/.test(norm);
    const isLaunch = /(lancamento|produto|product launch|b2b|roi|diferenciais)/.test(norm);

    const middlePool = [];
    if (isPitch) {
      middlePool.push({
        title: isEn ? 'The Market Problem' : 'O Problema & Oportunidade',
        bullets: isEn
          ? ['High operational friction and manual workflows', 'Legacy tools lack automation and cost efficiency', 'Growing demand for streamlined digital adoption']
          : ['Processos manuais e alta perda de eficiência operacional', 'Ferramentas tradicionais caras e complexas para o mercado atual', 'Demanda crescente por automação ágil e acessível'],
        notes: isEn ? 'Highlight the core market pain before introducing our solution.' : 'Contextualize a dor real do mercado antes de apresentar a solução.'
      });
      middlePool.push({
        title: isEn ? 'Our Solution & Edge' : 'Nossa Solução & Diferenciais',
        bullets: isEn
          ? ['Zero-friction onboarding delivered directly in browser', 'Measurable efficiency gains from day one', 'Built-in security, privacy and predictable pricing']
          : ['Entrega imediata sem fricção técnica de implantação', 'Ganho mensurável de produtividade desde o primeiro dia', 'Arquitetura segura com custo altamente competitivo'],
        notes: isEn ? 'Emphasize what makes the value proposition unique.' : 'Reforce os 3 diferenciais que tornam a solução difícil de copiar.'
      });
      middlePool.push({
        title: isEn ? 'Business Model & Traction' : 'Modelo de Negócio & Tração',
        bullets: isEn
          ? ['Recurring SaaS tiers + enterprise licensing', 'Strong early customer retention and organic referrals', 'Healthy unit economics with scalable margins']
          : ['Receita recorrente previsível com expansão por uso', 'Adoção orgânica consistente e alta taxa de retenção', 'Margem escalável pronta para aceleração comercial'],
        notes: isEn ? 'Present revenue logic and early traction indicators.' : 'Explique como a operação monetiza e os sinais reais de tração.'
      });
    } else if (isQuarterly) {
      middlePool.push({
        title: isEn ? 'Executive Performance Highlights' : 'Destaques do Trimestre',
        bullets: isEn
          ? ['Revenue growth tracking ahead of baseline targets', 'Customer retention stabilized with lower churn', 'Core operational milestones delivered on schedule']
          : ['Crescimento de receita acima da meta base planejada', 'Retenção consolidada com redução consistente de churn', 'Principais entregas estratégicas concluídas no prazo'],
        notes: isEn ? 'Start with the macro picture and overall quarter wins.' : 'Apresente a visão consolidada dos avanços do ciclo.'
      });
      middlePool.push({
        title: isEn ? 'Challenges & Bottlenecks' : 'Desafios & Pontos de Atenção',
        bullets: isEn
          ? ['Acquisition cost pressures in saturated channels', 'Onboarding cycle time for larger accounts', 'Prioritized backlog balancing speed vs reliability']
          : ['Otimização do custo de aquisição nos canais pagos', 'Redução do tempo de ativação de novos clientes', 'Ajustes operacionais para sustentar o crescimento'],
        notes: isEn ? 'Address gaps transparently and focus on mitigations.' : 'Trate os gargalos com transparência e foco em correção.'
      });
      middlePool.push({
        title: isEn ? 'Next Cycle Priorities' : 'Metas do Próximo Ciclo',
        bullets: isEn
          ? ['Accelerate expansion across highest-LTV segments', 'Automate customer health monitoring', 'Hit next quarter profitability and growth KPIs']
          : ['Expandir atuação nos segmentos de maior margem', 'Automatizar processos críticos de atendimento e retenção', 'Cumprir metas trimestrais de receita e eficiência'],
        notes: isEn ? 'Close this section aligning ownership for next cycle.' : 'Alinhe os responsáveis e metas claras para o próximo trimestre.'
      });
    } else if (isLaunch) {
      middlePool.push({
        title: isEn ? 'Why Now & Customer Value' : 'Por que Lançar Agora',
        bullets: isEn
          ? ['Solves urgent B2B efficiency & compliance demands', 'Rapid deployment with fast payback (ROI)', 'Seamless fit into existing team workflows']
          : ['Atende uma demanda imediata de produtividade B2B', 'Retorno rápido sobre o investimento (ROI) para o cliente', 'Integração simples com a rotina atual das equipes'],
        notes: isEn ? 'Connect the launch timing directly to customer ROI.' : 'Conecte o momento do lançamento diretamente ao ganho do cliente.'
      });
      middlePool.push({
        title: isEn ? 'Architecture, ROI & Security' : 'Arquitetura, ROI & Segurança',
        bullets: isEn
          ? ['Modern cloud + local resilience architecture', 'Automated workflows reducing manual errors', 'Enterprise privacy & audit readiness built in']
          : ['Arquitetura moderna com alta disponibilidade e desempenho', 'Automação de rotinas críticas com redução de falhas', 'Segurança, privacidade e rastreabilidade nativas'],
        notes: isEn ? 'Give technical and business stakeholders equal confidence.' : 'Mostre solidez técnica e segurança para decisores.'
      });
    } else {
      middlePool.push({
        title: isEn ? 'Context & Objectives' : 'Contexto & Objetivos',
        bullets: isEn
          ? [`Core scope: ${title}`, 'Clear alignment on measurable success criteria', 'Structured execution tailored to stakeholders']
          : [`Escopo central: ${title}`, 'Alinhamento claro de objetivos e indicadores de sucesso', 'Execução estruturada por etapas e responsáveis'],
        notes: isEn ? 'Set expectations on why this initiative matters.' : 'Alinhe o propósito da iniciativa e o resultado esperado.'
      });
      middlePool.push({
        title: isEn ? 'Execution Pillars' : 'Pilares de Execução',
        bullets: isEn
          ? ['Diagnosis and prioritization of high-impact initiatives', 'Execution with weekly checkpoint governance', 'Continuous measurement and risk mitigation']
          : ['Diagnóstico e priorização das frentes de maior impacto', 'Implementação com rituais curtos de acompanhamento', 'Monitoramento contínuo de indicadores e riscos'],
        notes: isEn ? 'Walk through the practical methodology step by step.' : 'Explique a abordagem prática em etapas claras.'
      });
    }

    middlePool.push(
      {
        title: isEn ? 'Implementation Roadmap' : 'Plano de Ação & Cronograma',
        bullets: isEn
          ? ['Phase 1 (Weeks 1–2): Kickoff & alignment', 'Phase 2 (Weeks 3–6): Core build & validation', 'Phase 3 (Weeks 7–8): Rollout & KPI tracking']
          : ['Fase 1 (Semanas 1–2): Diagnóstico e alinhamento inicial', 'Fase 2 (Semanas 3–6): Execução principal e validação', 'Fase 3 (Semanas 7–8): Implantação e acompanhamento de KPIs'],
        notes: isEn ? 'Summarize timeline milestones clearly.' : 'Apresente a linha do tempo em 3 marcos objetivos.'
      },
      {
        title: isEn ? 'Expected Impact & KPIs' : 'Resultados Esperados & Métricas',
        bullets: isEn
          ? ['Higher operational speed and lower rework rate', 'Clear governance visibility across key metrics', 'Predictable delivery on scope and budget']
          : ['Ganho direto de velocidade operacional e redução de retrabalho', 'Visibilidade executiva contínua através de indicadores claros', 'Previsibilidade de entregas, prazos e orçamento'],
        notes: isEn ? 'Connect operational execution to tangible KPIs.' : 'Reforce os resultados mensuráveis esperados.'
      },
      {
        title: isEn ? 'Risk Management' : 'Gestão de Riscos & Governança',
        bullets: isEn
          ? ['Proactive dependency & bottleneck tracking', 'Contingency buffers on critical deliverables', 'Transparent weekly executive reporting']
          : ['Mapeamento preventivo de dependências e gargalos', 'Planos de contingência para atividades críticas', 'Comunicação transparente de status semanal'],
        notes: isEn ? 'Reassure leadership that risks are actively managed.' : 'Mostre maturidade na mitigação antecipada de riscos.'
      }
    );

    const slides = [];
    slides.push({
      title,
      theme,
      speakerNotes: isEn
        ? `Welcome everyone. Today we will cover "${title}", key takeaways, and our next strategic steps.`
        : `Sejam bem-vindos. Hoje vamos apresentar a visão estratégica sobre "${title}" e os próximos passos.`,
      html: buildCoverHtml(title, String(promptText).slice(0, 140))
    });

    const middleNeeded = Math.max(1, count - 2);
    for (let i = 0; i < middleNeeded; i++) {
      const m = middlePool[i % middlePool.length];
      slides.push({
        title: m.title,
        theme: i % 2 === 1 && theme === 'orange' ? 'dark' : theme,
        speakerNotes: m.notes,
        html: buildBulletsHtml(m.title, m.bullets)
      });
    }

    slides.push({
      title: isEn ? 'Next Steps & Call to Action' : 'Próximos Passos & Decisões',
      theme,
      speakerNotes: isEn
        ? 'Thank the audience, confirm next step owners and open the floor for Q&A.'
        : 'Agradeça a atenção, confirme os responsáveis pelas próximas ações e abra para perguntas.',
      html: buildBulletsHtml(
        isEn ? 'Next Steps & Decision Points' : 'Próximos Passos & Ações Imediatas',
        isEn
          ? ['Approve scope and align milestone owners', 'Kick off Phase 1 execution this week', 'Schedule first KPI check-in review']
          : ['Validar prioridades e definir responsáveis imediatos', 'Iniciar a Fase 1 do plano ainda esta semana', 'Agendar revisão executiva dos primeiros resultados'],
        isEn ? 'Questions & Discussion' : 'Dúvidas e Alinhamento Final'
      )
    });

    return { presentationTitle: title, slides: slides.slice(0, count) };
  }

  function textToSlides(text, theme = 'blue', lang = 'pt') {
    const c = core();
    const resolvedLang = c.detectLanguage(text, lang);
    const isEn = resolvedLang === 'en';
    const blocks = String(text || '')
      .split(/\n{2,}/)
      .map(b => b.trim())
      .filter(b => b.length >= 12);

    if (!blocks.length) {
      throw new Error(isEn ? 'Please paste enough text to convert into slides.' : 'Cole um texto com conteúdo suficiente para converter.');
    }

    const presentationTitle = blocks[0].split('\n')[0].replace(/^#+\s*/, '').slice(0, 65) || (isEn ? 'Converted Presentation' : 'Apresentação Convertida');
    const slides = [];
    const maxSlides = Math.min(8, Math.max(2, blocks.length));

    for (let i = 0; i < maxSlides; i++) {
      const blk = blocks[i];
      const lines = blk.split('\n').map(l => l.trim()).filter(Boolean);
      let heading = lines[0].replace(/^#+\s*/, '').replace(/^[-*•]\s*/, '').slice(0, 68);
      let rest = lines.slice(1).join(' ');
      if (!rest) {
        const sents = c.splitSentences(blk);
        heading = sents[0] ? sents[0].slice(0, 64) : `${isEn ? 'Topic' : 'Tópico'} ${i + 1}`;
        rest = sents.slice(1).join(' ') || sents[0] || blk;
      }
      const bullets = c.splitSentences(rest).slice(0, 4);
      if (!bullets.length) bullets.push(blk.slice(0, 180));

      slides.push({
        title: heading,
        theme: i === 0 ? theme : (i % 2 === 1 ? theme : 'light'),
        speakerNotes: `${heading}: ${bullets.join(' ')}`.slice(0, 260),
        html: i === 0 && lines.length <= 2
          ? buildCoverHtml(heading, bullets[0] || '')
          : buildBulletsHtml(heading, bullets.map(b => b.length > 130 ? b.slice(0, 127) + '...' : b))
      });
    }

    return { presentationTitle, slides };
  }

  function enhanceSlide(slideHtml, lang = 'pt') {
    const c = core();
    const plain = String(slideHtml || '').replace(/<[^>]+>/g, '\n').replace(/\n+/g, '\n').trim();
    const resolvedLang = c.detectLanguage(plain, lang);
    const isEn = resolvedLang === 'en';
    const lines = plain.split('\n').map(l => l.trim()).filter(Boolean);
    const title = (lines[0] || (isEn ? 'Key Highlights' : 'Pontos-Chave')).slice(0, 72);
    const rawBody = lines.slice(1).join('. ');
    const bullets = c.splitSentences(rawBody).slice(0, 4).map(s => s.length > 110 ? s.slice(0, 107) + '...' : s);
    if (!bullets.length && lines.length > 1) {
      bullets.push(...lines.slice(1, 5));
    }
    if (!bullets.length) {
      bullets.push(isEn ? 'Clear executive summary of the main takeaway' : 'Síntese executiva clara do ponto principal do slide');
    }

    const enhancedHtml = buildBulletsHtml(
      title,
      bullets,
      isEn ? 'Focused message • Direct executive impact' : 'Mensagem objetiva • Alto impacto visual'
    );
    const speakerNotes = isEn
      ? `Focus the audience on "${title}". Emphasize these points: ${bullets.join(' ')}.`
      : `Direcione a atenção para "${title}". Reforce na fala: ${bullets.join(' ')}.`;

    return {
      enhancedHtml,
      speakerNotes,
      tips: isEn
        ? 'Applied executive 1-headline + max-4 scannable bullets structure for readability.'
        : 'Texto condensado em 1 título forte + no máximo 4 tópicos curtos para leitura instantânea.'
    };
  }

  function generateSpeakerNotes(slideHtml, lang = 'pt') {
    const c = core();
    const lines = String(slideHtml || '')
      .replace(/<\/(h[1-6]|p|li|div)>/gi, '\n')
      .replace(/<[^>]+>/g, ' ')
      .split(/\n+/)
      .map(s => s.replace(/\s+/g, ' ').trim())
      .filter(s => s.length >= 4);
    const resolvedLang = c.detectLanguage(lines.join(' '), lang);
    const isEn = resolvedLang === 'en';
    const sents = lines.slice(0, 5);
    if (!sents.length) {
      return isEn
        ? 'Present the key message of this slide clearly and link it to the overall objective.'
        : 'Apresente a ideia central deste slide de forma clara e conecte com o objetivo principal da reunião.';
    }
    return isEn
      ? `Key talking points for this slide:\n- Start by highlighting: ${sents[0]}\n${sents.slice(1).map(s => `- Reinforce: ${s}`).join('\n')}\n- Transition: Connect these points cleanly to the next slide.`
      : `Roteiro sugerido para este slide:\n- Abra destacando: ${sents[0]}\n${sents.slice(1).map(s => `- Reforce na sequência: ${s}`).join('\n')}\n- Transição: Conecte esta conclusão com o próximo tópico.`;
  }

  return {
    generateDeck,
    textToSlides,
    enhanceSlide,
    generateSpeakerNotes
  };
});
