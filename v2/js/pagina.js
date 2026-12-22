/* ==========================================================================
   CONFIGURAÇÃO
   FORM_ENDPOINT: recebe o lead via POST (JSON) e grava no CRM (/jp/admin).
   ========================================================================== */
const FORM_ENDPOINT = '../api/lead.php';

(function () {
  const $ = (s, c = document) => c.querySelector(s);
  const $$ = (s, c = document) => [...c.querySelectorAll(s)];
  window.dataLayer = window.dataLayer || [];
  if (window.clarity) window.clarity('set', 'versao_pagina', 'v2');
  const track = (event, data = {}) => {
    window.dataLayer.push({ event, ...data });
    if (window.clarity) window.clarity('event', event); // filtra gravações no Clarity (ex.: lead_submit)
  };

  /* Transições só depois que a página carregou: no Safari elas disparavam na abertura */
  const pronto = () => requestAnimationFrame(() => requestAnimationFrame(() => document.documentElement.classList.add('pronto')));
  if (document.readyState === 'complete') pronto();
  else { window.addEventListener('load', pronto); setTimeout(pronto, 2500); }

  /* Teste A/B da headline: ?v=b */
  const params = new URLSearchParams(location.search);
  const variant = params.get('v') === 'b' ? 'b' : 'a';
  if (variant === 'b' && $('#hero-title')) {
    $('#hero-title').innerHTML = 'Pare de contratar marketing <span class="apaga">em pedaços.</span>';
    $('#hero-sub').textContent = 'Tráfego + Copy + Criativos + Landing Page + Estratégia + Dados em uma única assessoria.';
  }

  /* Origem do visitante: UTMs e clique do anúncio (fbclid da Meta, gclid do Google).
     Ficam guardados por 90 dias neste navegador: se a pessoa voltar depois e
     preencher o formulário, o CRM ainda sabe de qual anúncio ela veio. */
  const ORIGEM_DIAS = 90;
  const guardar = (chave, valor) => {
    try { localStorage.setItem('jp_' + chave, JSON.stringify({ v: valor, t: Date.now() })); } catch (e) { /* modo privado */ }
  };
  const lembrar = chave => {
    try {
      const item = JSON.parse(localStorage.getItem('jp_' + chave) || 'null');
      if (item && Date.now() - item.t < ORIGEM_DIAS * 864e5) return item.v;
    } catch (e) { /* ignora */ }
    return '';
  };
  const cookie = nome => (document.cookie.match('(?:^|; )' + nome + '=([^;]*)') || [])[1] || '';
  if (params.get('fbclid')) guardar('fbc', 'fb.1.' + Date.now() + '.' + params.get('fbclid'));
  ['gclid', 'gbraid', 'wbraid', 'utm_source', 'utm_medium', 'utm_campaign', 'utm_content', 'utm_term'].forEach(k => {
    if (params.get(k)) guardar(k, params.get(k));
  });
  const preencher = (nome, valor) => {
    const el = document.querySelector(`#lead-form [name="${nome}"]`);
    if (el && valor) el.value = String(valor).slice(0, 500);
  };
  ['utm_source', 'utm_medium', 'utm_campaign', 'utm_content', 'utm_term', 'gclid', 'gbraid', 'wbraid'].forEach(k => preencher(k, params.get(k) || lembrar(k)));
  preencher('fbc', decodeURIComponent(cookie('_fbc')) || lembrar('fbc'));
  preencher('fbp', decodeURIComponent(cookie('_fbp')));

  /* Cliques em CTA */
  $$('[data-cta]').forEach(a => a.addEventListener('click', () => track('cta_click', { cta: a.dataset.cta, variant })));

  /* Entrada discreta das seções */
  const reveals = $$('.reveal');
  if ('IntersectionObserver' in window && !matchMedia('(prefers-reduced-motion: reduce)').matches) {
    const io = new IntersectionObserver(entries => entries.forEach(e => {
      if (e.isIntersecting) { e.target.classList.add('in'); io.unobserve(e.target); }
    }), { rootMargin: '0px 0px -8% 0px' });
    reveals.forEach(el => io.observe(el));
  } else {
    reveals.forEach(el => el.classList.add('in'));
  }

  /* CTA fixo no mobile: aparece depois do hero e some na seção do formulário */
  const mcta = $('.mcta');
  if ('IntersectionObserver' in window && mcta && $('#hero-cta') && $('#formulario')) {
    let heroVisible = true, formVisible = false;
    const update = () => mcta.classList.toggle('show', !heroVisible && !formVisible);
    new IntersectionObserver(([e]) => { heroVisible = e.isIntersecting; update(); }).observe($('#hero-cta'));
    new IntersectionObserver(([e]) => { formVisible = e.isIntersecting; update(); }).observe($('#formulario'));
  }

  /* Carrossel de logos infinito: repete a lista até cobrir a largura da tela,
     duplica esse bloco e desloca -50% em loop, sem emenda visível em nenhuma largura */
  const marquee = $('.marquee');
  if (marquee) {
    const track = $('.marquee-track', marquee);
    const base = $('ul', track);
    const reduceMotion = matchMedia('(prefers-reduced-motion: reduce)');
    let lastWidth = 0;
    const buildMarquee = () => {
      $$('ul[aria-hidden]', track).forEach(ul => ul.remove());
      if (reduceMotion.matches) { marquee.classList.remove('ready'); return; }
      marquee.classList.add('ready');
      const setWidth = base.getBoundingClientRect().width;
      if (!setWidth) return;
      const perHalf = Math.max(1, Math.ceil(marquee.clientWidth / setWidth));
      for (let i = 1; i < perHalf * 2; i++) {
        const copy = base.cloneNode(true);
        copy.setAttribute('aria-hidden', 'true');
        $$('img', copy).forEach(img => { img.alt = ''; });
        track.appendChild(copy);
      }
      const speed = Number(marquee.dataset.speed) || 40; // px por segundo
      track.style.setProperty('--dur', (setWidth * perHalf / speed).toFixed(2) + 's');
      lastWidth = marquee.clientWidth;
    };
    buildMarquee();
    window.addEventListener('load', buildMarquee);
    let resizeTimer;
    window.addEventListener('resize', () => {
      clearTimeout(resizeTimer);
      resizeTimer = setTimeout(() => { if (marquee.clientWidth !== lastWidth) buildMarquee(); }, 200);
    });
    reduceMotion.addEventListener('change', buildMarquee);
  }

  /* Grade de marcas: cada card troca de fundo + logo a cada 2,8s.
     Cards ímpares e pares se alternam (meio ciclo de diferença), como no branding_lp.
     As imagens dos próximos slides só carregam perto da seção, e a troca pausa fora da tela. */
  const brandGrid = $('.bgrid');
  if (brandGrid) {
    const brandCards = $$('.bcard', brandGrid);
    const INTERVAL = 2800;
    const state = new Map(brandCards.map(c => [c, 0]));
    const groups = [brandCards.filter((_, i) => i % 2 === 0), brandCards.filter((_, i) => i % 2 === 1)];
    let loaded = false, timers = [];

    const loadAll = () => {
      if (loaded) return;
      loaded = true;
      $$('img[data-src]', brandGrid).forEach(img => { img.src = img.dataset.src; img.removeAttribute('data-src'); });
    };

    const advance = group => group.forEach(card => {
      if (card.offsetParent === null) return; // card escondido no mobile
      const slides = $$('.bslide', card);
      const cur = state.get(card), next = (cur + 1) % slides.length;
      const nextBg = $('.bslide-bg', slides[next]);
      if (!nextBg.getAttribute('src') || !nextBg.complete) return; // ainda carregando: espera a próxima volta
      slides.forEach(sl => { if (sl !== slides[cur]) sl.classList.remove('is-leaving'); });
      slides[cur].classList.remove('active', 'is-entering');
      slides[cur].classList.add('is-leaving');
      slides[next].classList.remove('is-leaving');
      slides[next].classList.add('active', 'is-entering');
      state.set(card, next);
    });

    const start = () => {
      if (timers.length || matchMedia('(prefers-reduced-motion: reduce)').matches) return;
      timers.push(setInterval(() => advance(groups[0]), INTERVAL));
      timers.push(setTimeout(() => timers.push(setInterval(() => advance(groups[1]), INTERVAL)), INTERVAL / 2));
    };
    const stop = () => { timers.forEach(t => { clearInterval(t); clearTimeout(t); }); timers = []; };

    if ('IntersectionObserver' in window) {
      new IntersectionObserver(([e]) => { if (e.isIntersecting) loadAll(); }, { rootMargin: '800px 0px' }).observe(brandGrid);
      new IntersectionObserver(([e]) => { e.isIntersecting ? start() : stop(); }).observe(brandGrid);
    } else {
      loadAll();
      start();
    }
  }

  /* Prints reais: botões [data-print] abrem as imagens originais em tela cheia.
     Vários prints no mesmo botão: separar os caminhos por | */
  const lightbox = $('#lightbox');
  if (lightbox && lightbox.showModal) {
    const lbScroll = $('.lb-scroll', lightbox), lbCap = $('figcaption', lightbox);
    $$('[data-print]').forEach(btn => btn.addEventListener('click', () => {
      const caption = btn.dataset.caption || 'Print real';
      lbScroll.innerHTML = '';
      btn.dataset.print.split('|').forEach((src, i) => {
        const img = new Image();
        img.alt = i ? '' : caption;
        img.decoding = 'async';
        img.onload = () => img.classList.toggle('tall', img.naturalHeight > img.naturalWidth);
        img.src = src.trim();
        lbScroll.appendChild(img);
      });
      lbCap.textContent = caption;
      lightbox.showModal();
      lightbox.scrollTop = 0;
      track('print_open', { print: btn.dataset.print });
    }));
    $('.lb-close', lightbox).addEventListener('click', () => lightbox.close());
    lightbox.addEventListener('click', e => { if (!e.target.closest('img')) lightbox.close(); });
  }

  /* Ano no rodapé */
  $$('[data-year]').forEach(el => el.textContent = new Date().getFullYear());

  /* ------------------------------------------------------------------------
     Formulário em 2 etapas
     ------------------------------------------------------------------------ */
  const form = $('#lead-form');
  if (!form) return;
  const steps = $$('.fstep', form);
  const labels = $$('.fsteps > span');
  const bar = $('.fprog i');
  const card = $('.form-card');
  let current = 0;

  const showStep = i => {
    current = i;
    steps.forEach((s, k) => { s.hidden = k !== i; });
    labels.forEach((l, k) => { l.classList.toggle('on', k === i); l.classList.toggle('done', k < i); });
    bar.style.width = ((i + 1) / steps.length * 100) + '%';
    track('form_step', { step: i + 1, variant });
  };

  const validStep = i => {
    for (const field of $$('input, select, textarea', steps[i])) {
      if (!field.checkValidity()) { field.reportValidity(); field.focus({ preventScroll: false }); return false; }
    }
    return true;
  };

  const goNext = () => {
    if (!validStep(current)) return;
    showStep(current + 1);
    if (card.getBoundingClientRect().top < 0) card.scrollIntoView({ behavior: 'smooth', block: 'start' });
    const first = $('input:not([type=hidden]), select', steps[current]);
    if (first) first.focus({ preventScroll: true });
  };

  $$('[data-next]', form).forEach(b => b.addEventListener('click', goNext));
  $$('[data-back]', form).forEach(b => b.addEventListener('click', () => showStep(current - 1)));

  /* Máscara do WhatsApp: (00) 00000-0000 */
  const wa = $('#f-whats');
  wa.addEventListener('input', () => {
    const d = wa.value.replace(/\D/g, '').slice(0, 11);
    let out = d;
    if (d.length > 2) out = `(${d.slice(0, 2)}) ${d.slice(2)}`;
    if (d.length > 7) out = `(${d.slice(0, 2)}) ${d.slice(2, 7)}-${d.slice(7)}`;
    wa.value = out;
  });

  form.addEventListener('submit', async e => {
    e.preventDefault();
    if (current < steps.length - 1) { goNext(); return; } // Enter avança a etapa
    if (!validStep(current)) return;
    if (form.website.value) return; // bot

    const data = Object.fromEntries(new FormData(form));
    delete data.website;
    data.variante_headline = variant;
    // o Pixel cria o cookie _fbp depois que a página carrega: lê de novo na hora do envio
    if (!data.fbp) data.fbp = decodeURIComponent((document.cookie.match('(?:^|; )_fbp=([^;]*)') || [])[1] || '');
    if (!data.fbc) data.fbc = decodeURIComponent((document.cookie.match('(?:^|; )_fbc=([^;]*)') || [])[1] || '');
    // mesmo ID no Pixel e no servidor: a Meta conta o Lead uma vez só
    data.evento_id = 'lead-' + (crypto.randomUUID ? crypto.randomUUID() : Date.now().toString(36) + '-' + Math.random().toString(36).slice(2, 12));
    data.pagina = location.href.split('#')[0];
    data.enviado_em = new Date().toISOString();

    const btn = $('[data-submit]', form);
    const err = $('.f-error', form);
    btn.disabled = true;
    btn.firstChild.textContent = 'Enviando... ';
    err.classList.remove('show');

    try {
      let retorno = 'padrao';
      if (FORM_ENDPOINT) {
        const res = await fetch(FORM_ENDPOINT, { method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify(data) });
        const resposta = await res.json().catch(() => ({}));
        if (!res.ok || !resposta.ok) {
          const erro = new Error('HTTP ' + res.status);
          erro.limite = res.status === 429;
          throw erro;
        }
        if (['prioridade', 'padrao', 'fora'].includes(resposta.retorno)) retorno = resposta.retorno;
      } else {
        console.info('[LP] Modo de teste: configure FORM_ENDPOINT. Lead:', data);
      }
      $$('[data-retorno]').forEach(p => { p.hidden = p.dataset.retorno !== retorno; });
      if (window.clarity) window.clarity('set', 'perfil_lead', retorno); // prioridade, padrao ou fora
      if (window.fbq && FORM_ENDPOINT) window.fbq('track', 'Lead', {}, { eventID: data.evento_id });
      track('lead_submit', { lead_fit: retorno, segmento: data.segmento, faturamento: data.faturamento, investimento: data.investimento, variant });
      const firstName = (data.nome || '').trim().split(' ')[0];
      $('[data-name]').textContent = firstName ? `, ${firstName}` : '';
      form.hidden = true;
      $('.fsteps').hidden = true;
      $('.fprog').hidden = true;
      $('.success').classList.add('show');
      // a etapa 2 é longa: sem isso, o formulário encolhe e a confirmação fica acima da tela
      if (card.getBoundingClientRect().top < 0) card.scrollIntoView({ behavior: 'smooth', block: 'start' });
    } catch (ex) {
      err.textContent = ex.limite
        ? 'Recebemos vários envios seguidos deste aparelho. Aguarde alguns minutos e tente de novo.'
        : 'Não foi possível enviar agora. Tente novamente em instantes.';
      err.classList.add('show');
      btn.disabled = false;
      btn.firstChild.textContent = 'Quero falar com um especialista ';
    }
  });

})();
