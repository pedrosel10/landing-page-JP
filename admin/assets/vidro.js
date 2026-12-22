/* Vidro com refração nas bordas, no espírito do Liquid Glass da Apple.
   Para cada elemento, calcula quanto uma borda curva de vidro desviaria a luz (lei de Snell) e grava
   isso num mapa que o filtro SVG usa para entortar o que passa atrás.
   Só navegadores da família do Chrome aceitam esse filtro no fundo; os outros ficam com o vidro do CSS. */
(function () {
  var marcas = navigator.userAgentData && navigator.userAgentData.brands;
  var chrome = marcas && marcas.some(function (m) { return m.brand === 'Chromium'; });
  var opaco = window.matchMedia && window.matchMedia('(prefers-reduced-transparency: reduce)').matches;
  if (!chrome || opaco || !window.ResizeObserver) { return; }

  /* aba: largura da borda curva; altura: espessura do vidro; luz: quanto o fundo claro é contido */
  var PECAS = [
    { alvo: '.bar', aba: 25, altura: 58, borrao: 2, luz: 0.5, cor: 1.5 },
    { alvo: '.capa-regua', aba: 40, altura: 92, borrao: 2.2, luz: 0.62, cor: 1.5 }
  ];
  /* Aparência clara: em vez de escurecer o fundo, o vidro clareia (soma) para a tinta continuar legível */
  var claro = document.documentElement.classList.contains('claro');
  if (claro) { PECAS[0].luz = 0.5; PECAS[0].soma = 0.49; PECAS[1].luz = 0.44; PECAS[1].soma = 0.56; PECAS[1].borrao = 6; PECAS[0].cor = PECAS[1].cor = 1.2; }
  var NS = 'http://www.w3.org/2000/svg', INDICE = 1.5;
  var svg = document.createElementNS(NS, 'svg');
  svg.setAttribute('width', '0'); svg.setAttribute('height', '0'); svg.setAttribute('aria-hidden', 'true'); svg.setAttribute('class', 'vidro-filtros');

  function no(nome, atributos, pai) {
    var n = document.createElementNS(NS, nome), k;
    for (k in atributos) { n.setAttribute(k, atributos[k]); }
    pai.appendChild(n);
    return n;
  }

  /* desvio em px conforme a distância da borda, de 0 (na borda) a 1 (onde o vidro fica plano) */
  function desvios(p) {
    var t = [], i, x, f, inclina, a;
    for (i = 0; i <= 128; i++) {
      x = Math.max(0.012, i / 128);
      f = Math.pow(1 - Math.pow(1 - x, 4), 0.25);
      inclina = Math.pow(1 - x, 3) / Math.pow(f, 3) * (p.altura * 0.5 / p.aba);
      a = Math.atan(inclina);
      t.push((p.altura * 0.5 + f * p.altura * 0.5) * Math.tan(a - Math.asin(Math.sin(a) / INDICE)));
    }
    return t;
  }

  function mapa(w, h, raio, p) {
    var c = document.createElement('canvas'), g, im, d, t = desvios(p), max = Math.max.apply(null, t), x, y, i = 0, px, py, qx, qy, fora, nx, ny, dist, v;
    c.width = w; c.height = h; g = c.getContext('2d'); im = g.createImageData(w, h); d = im.data;
    for (y = 0; y < h; y++) {
      for (x = 0; x < w; x++, i += 4) {
        px = x + 0.5 - w / 2; py = y + 0.5 - h / 2;
        qx = Math.abs(px) - (w / 2 - raio); qy = Math.abs(py) - (h / 2 - raio);
        if (qx > 0 && qy > 0) { fora = Math.sqrt(qx * qx + qy * qy) || 1; nx = qx / fora; ny = qy / fora; dist = raio - fora; }
        else if (qx > qy) { nx = 1; ny = 0; dist = raio - qx; } else { nx = 0; ny = 1; dist = raio - qy; }
        v = dist <= 0 ? t[0] : dist >= p.aba ? 0 : t[Math.round(dist / p.aba * 128)];
        v = v / max * 127;
        d[i] = 128 - (px < 0 ? -nx : nx) * v; d[i + 1] = 128 - (py < 0 ? -ny : ny) * v; d[i + 2] = 128; d[i + 3] = 255;
      }
    }
    g.putImageData(im, 0, 0);
    return { url: c.toDataURL(), escala: max * 2 };
  }

  function montar(el, p, id) {
    var ultimo = '', espera = 0, filtro = null;
    function refazer() {
      var w = el.offsetWidth, h = el.offsetHeight, raio, m, luz;
      raio = Math.min(parseFloat(getComputedStyle(el).borderTopLeftRadius) || 0, h / 2, w / 2);
      if (!w || !h || ultimo === w + 'x' + h + 'x' + raio) { return; }
      ultimo = w + 'x' + h + 'x' + raio;
      /* canto do mapa nunca menor que a aba, senão a curva quebra na diagonal */
      m = mapa(w, h, Math.min(Math.max(raio, p.aba), h / 2, w / 2), p);
      if (filtro) { svg.removeChild(filtro); }
      filtro = no('filter', { id: id, filterUnits: 'userSpaceOnUse', primitiveUnits: 'userSpaceOnUse', 'color-interpolation-filters': 'sRGB', x: 0, y: 0, width: w, height: h }, svg);
      no('feImage', { href: m.url, x: 0, y: 0, width: w, height: h, preserveAspectRatio: 'none', result: 'mapa' }, filtro);
      no('feGaussianBlur', { 'in': 'SourceGraphic', stdDeviation: p.borrao, result: 'fundo' }, filtro);
      no('feDisplacementMap', { 'in': 'fundo', in2: 'mapa', scale: m.escala, xChannelSelector: 'R', yChannelSelector: 'G', result: 'torto' }, filtro);
      no('feColorMatrix', { 'in': 'torto', type: 'saturate', values: p.cor, result: 'vivo' }, filtro);
      luz = no('feComponentTransfer', { 'in': 'vivo' }, filtro);
      ['feFuncR', 'feFuncG', 'feFuncB'].forEach(function (f, i) { no(f, p.soma ? { type: 'linear', slope: p.luz, intercept: p.soma - i * 0.028 } : { type: 'linear', slope: p.luz }, luz); });
      el.style.backdropFilter = 'url(#' + id + ')';
      el.classList.add('vidro-curvo');
    }
    refazer();
    new ResizeObserver(function () { clearTimeout(espera); espera = setTimeout(refazer, 120); }).observe(el);
  }

  document.body.appendChild(svg);
  PECAS.forEach(function (p, i) {
    var el = document.querySelector(p.alvo);
    if (el) { montar(el, p, 'vidro-' + i); }
  });
})();
