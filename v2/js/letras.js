/* Desenhos feitos só com letras (JetBrains Mono), da landing v2. Dois tipos:

   1) Objeto 3D girando, a partir de uma forma chapada qualquer:
      <canvas class="letras" data-forma="estrela"></canvas>
      data-forma: estrela | seta | alvo | peca | check | cursor | pergunta | balao, ou um desenho SVG
      próprio em data-desenho="M10 10 L90 10 ..." (caixa de 100 x 100, preenchido).
      data-tamanho="0.9" (quanto ocupa da caixa), data-giro="1" (velocidade; 0 = só balança),
      data-letra="10" (corpo da letra em px), data-x / data-y (centro, de 0 a 1), data-frente="0.25" (inclinação)

   2) Campo de letras que cobre a caixa inteira:
      <canvas class="letras" data-campo="onda"></canvas>   ondas de luz diagonais
      data-campo="barras"  colunas que sobem e descem, mais altas à direita
      data-campo="imagem" data-src="../central/img/dunas.webp"  uma foto escura redesenhada em letras

   Em dobra clara, data-tema="claro" troca as tintas.
   A caixa precisa ter tamanho definido no CSS. Fora da tela, nada é calculado. */
(function () {
  var telas = [].slice.call(document.querySelectorAll('canvas.letras'));
  if (!telas.length || !window.requestAnimationFrame) { return; }
  var parado = !!(window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches);
  var NIVEIS = 28;
  /* do mais leve ao mais cheio: a densidade do desenho da letra também faz a sombra */
  var TIPOS = ['..,\'', ':;-~', '=+rj/', '1t7ic!', 'JLT3sz', 'PGROH5', 'GROWTH&', 'BWM8#%@'];
  var QUENTE = [[0, 58, 18, 21], [0.22, 104, 32, 38], [0.45, 178, 56, 60], [0.66, 226, 104, 92], [0.84, 245, 178, 146], [1, 255, 238, 218]];
  var FRIO = [[0, 62, 44, 41], [0.3, 104, 78, 72], [0.6, 168, 142, 130], [1, 236, 226, 212]];
  /* no fundo claro a sombra é que tem tinta: letra cheia e escura na sombra, leve e quente na luz */
  var TINTA = [[0, 22, 6, 8], [0.36, 58, 16, 20], [0.6, 122, 34, 40], [0.8, 196, 62, 60], [1, 236, 122, 98]];
  var FORMAS = {
    estrela: null,
    seta: 'M14 72 L52 34 L28 34 L28 14 L86 14 L86 72 L66 72 L66 48 L28 86 Z',
    alvo: 'M50 6 A44 44 0 1 1 49.9 6 Z M50 19 A31 31 0 1 0 50.1 19 Z M50 30 A20 20 0 1 1 49.9 30 Z M50 41 A9 9 0 1 0 50.1 41 Z',
    peca: 'M20 30 L38 30 A11 11 0 1 1 56 30 L74 30 L74 48 A11 11 0 1 1 74 66 L74 84 L56 84 A11 11 0 1 0 38 84 L20 84 L20 66 A11 11 0 1 0 20 48 Z',
    check: 'M10 54 L26 38 L42 54 L76 20 L92 36 L42 86 Z',
    cursor: 'M24 8 L82 56 L54 58 L70 90 L55 96 L40 64 L24 82 Z',
    pergunta: 'M24 36 A26 26 0 1 1 60 58 L60 68 L42 68 L42 46 A10 10 0 1 0 42 34 L42 38 L24 38 Z M42 76 L60 76 L60 94 L42 94 Z',
    balao: 'M12 16 L88 16 L88 70 L46 70 L26 90 L26 70 L12 70 Z'
  };
  var texto = '', ordem = [], ini = [];
  TIPOS.forEach(function (t) { ini.push(texto.length); ordem.push(t.length); texto += t; });
  var mira = { x: 0, y: 0 }, fonteOk = false;
  if (!parado && window.matchMedia && window.matchMedia('(pointer: fine)').matches) {
    window.addEventListener('mousemove', function (e) { mira.x = e.clientX / window.innerWidth * 2 - 1; mira.y = e.clientY / window.innerHeight * 2 - 1; }, { passive: true });
  }

  function cor(rampa, t) {
    var i = 1, a, b, k;
    while (i < rampa.length - 1 && t > rampa[i][0]) { i++; }
    a = rampa[i - 1]; b = rampa[i]; k = (t - a[0]) / (b[0] - a[0]);
    return 'rgb(' + [1, 2, 3].map(function (n) { return Math.round(a[n] + (b[n] - a[n]) * k); }).join(',') + ')';
  }

  /* ---- distância até a borda da forma, em unidades do objeto (raio ~1). Negativa por dentro ---- */
  var ALT = 0.8302, RAIO = 0.1698, SENO = RAIO / ALT, COSS = Math.sqrt(1 - SENO * SENO), C45 = Math.SQRT1_2, C22 = Math.cos(Math.PI / 8), S22 = Math.sin(Math.PI / 8);
  function planoEstrela(x, y) {
    var a = x < 0 ? -x : x, b = y < 0 ? -y : y, t;
    if (a > b) { t = a; a = b; b = t; }
    t = a * C22 - b * S22;
    if (t > 0) { t = (a + b) * C45; a = (b - a) * C45; b = t; if (a < 0) { a = -a; } }
    t = a * SENO + b * COSS;
    if (t < 0) { return Math.sqrt(a * a + b * b); }
    if (t > ALT * COSS) { b -= ALT; return Math.sqrt(a * a + b * b) - RAIO; }
    return a * COSS - b * SENO;
  }
  /* qualquer desenho vira um mapa de distâncias 144 x 144 (transformada de Felzenszwalb) */
  function planoDesenho(d) {
    var N = 144, c = document.createElement('canvas'), g, px, i, x, y, fora = [], dentro = [], INF = 1e6, mapa = new Float32Array(N * N), max = 0;
    c.width = c.height = N; g = c.getContext('2d', { willReadFrequently: true });
    g.setTransform(N / 140, 0, 0, N / 140, N * 20 / 140, N * 20 / 140); g.fill(new Path2D(d), 'evenodd');
    px = g.getImageData(0, 0, N, N).data;
    for (i = 0; i < N * N; i++) { x = px[i * 4 + 3] / 255; fora[i] = x > 0.99 ? 0 : x < 0.01 ? INF : Math.pow(Math.max(0, 0.5 - x), 2); dentro[i] = x < 0.01 ? 0 : x > 0.99 ? INF : Math.pow(Math.max(0, x - 0.5), 2); }
    function linha(f) {
      var n = N, v = [0], z = [-INF, INF], k = 0, q, s, r = [];
      for (q = 1; q < n; q++) {
        do { s = ((f[q] + q * q) - (f[v[k]] + v[k] * v[k])) / (2 * q - 2 * v[k]); } while (s <= z[k] && k-- > 0);
        k++; v[k] = q; z[k] = s; z[k + 1] = INF;
      }
      for (q = 0, k = 0; q < n; q++) { while (z[k + 1] < q) { k++; } r[q] = (q - v[k]) * (q - v[k]) + f[v[k]]; }
      return r;
    }
    function edt(m) {
      var col, r;
      for (x = 0; x < N; x++) { col = []; for (y = 0; y < N; y++) { col.push(m[y * N + x]); } r = linha(col); for (y = 0; y < N; y++) { m[y * N + x] = r[y]; } }
      for (y = 0; y < N; y++) { r = linha(m.slice(y * N, y * N + N)); for (x = 0; x < N; x++) { m[y * N + x] = r[x]; } }
    }
    edt(fora); edt(dentro);
    var UN = 2.8 / N; /* a caixa de 140 vale 2.8 unidades: 100 vale 2 */
    for (i = 0; i < N * N; i++) { mapa[i] = (Math.sqrt(fora[i]) - Math.sqrt(dentro[i])) * UN; if (mapa[i] < 0) { x = i % N - N / 2; y = Math.floor(i / N) - N / 2; max = Math.max(max, Math.sqrt(x * x + y * y) * UN); } }
    var f = function (x, y) {
      var u = (x / 2.8 + 0.5) * N - 0.5, v = (0.5 - y / 2.8) * N - 0.5, a, b, p, sobra = 0;
      if (u < 0) { sobra = -u; u = 0; } else if (u > N - 1.001) { sobra = u - N + 1.001; u = N - 1.001; }
      if (v < 0) { sobra = Math.max(sobra, -v); v = 0; } else if (v > N - 1.001) { sobra = Math.max(sobra, v - N + 1.001); v = N - 1.001; }
      a = u | 0; b = v | 0; u -= a; v -= b; p = b * N + a;
      return (mapa[p] * (1 - u) + mapa[p + 1] * u) * (1 - v) + (mapa[p + N] * (1 - u) + mapa[p + N + 1] * u) * v + sobra * UN;
    };
    f.raio = max + 0.05;
    return f;
  }

  function Peca(tela) {
    var ctx = tela.getContext('2d'), eu = this, dados = tela.dataset;
    if (!ctx) { return; }
    var claro = dados.tema === 'claro', campo = dados.campo || '', forma = dados.forma || 'estrela', plano = null, foto = null, fotoLuz = null;
    var tam = parseFloat(dados.tamanho) || 0.9, giro = dados.giro === undefined ? 1 : parseFloat(dados.giro), px0 = parseFloat(dados.x || 0.5), py0 = parseFloat(dados.y || 0.5), frente = parseFloat(dados.frente || 0.4);
    var W, H, dpr, cw, ch, cols, linhas, atlas, sorte, ultima = '', medidoEm = 0, espera = 0, seg = Math.random() * 3, ultimo = 0, custo = 0, olho = { x: 0, y: 0 };
    var CH = 0.034, MEIA = 0.17, R2;
    if (!campo) { plano = dados.desenho ? planoDesenho(dados.desenho) : forma === 'estrela' || !FORMAS[forma] ? planoEstrela : planoDesenho(FORMAS[forma]); R2 = Math.pow(plano.raio || 1, 2) + 0.04; }

    function dist(x, y, z) {
      var d = plano(x, y) + CH; z = (z < 0 ? -z : z) - MEIA + CH;
      if (d > 0 && z > 0) { return Math.sqrt(d * d + z * z) - CH; }
      return (d > z ? d : z) - CH;
    }
    function medida() { return [tela.clientWidth, tela.clientHeight, window.devicePixelRatio, fonteOk].join(); }
    function medir() {
      var fonte, g, n, i;
      ultima = medida(); medidoEm = Date.now(); W = tela.clientWidth; H = tela.clientHeight;
      dpr = Math.min(window.devicePixelRatio || 1, 2);
      fonte = parseFloat(dados.letra) || Math.max(6.5, Math.min(11, Math.sqrt(W * H) / 105));
      cw = Math.max(1, Math.round(fonte * 0.62 * dpr)); ch = Math.max(1, Math.round(fonte * dpr));
      tela.width = Math.max(1, Math.round(W * dpr)); tela.height = Math.max(1, Math.round(H * dpr));
      cols = Math.ceil(tela.width / cw); linhas = Math.ceil(tela.height / ch);
      atlas = document.createElement('canvas'); atlas.width = cw * texto.length; atlas.height = ch * NIVEIS * 2;
      g = atlas.getContext('2d'); g.font = (claro ? '700 ' : '500 ') + (fonte * (claro ? 1.12 : 1) * dpr) + 'px "JetBrains Mono",ui-monospace,Menlo,monospace'; g.textAlign = 'center'; g.textBaseline = 'middle';
      for (n = 0; n < NIVEIS * 2; n++) {
        g.fillStyle = claro ? cor(TINTA, (n % NIVEIS) / (NIVEIS - 1)) : n < NIVEIS ? cor(QUENTE, n / (NIVEIS - 1)) : cor(FRIO, (n - NIVEIS) / (NIVEIS - 1));
        for (i = 0; i < texto.length; i++) { g.fillText(texto.charAt(i), (i + 0.5) * cw, (n + 0.54) * ch); }
      }
      sorte = new Uint16Array(cols * linhas);
      for (i = 0; i < sorte.length; i++) { sorte[i] = Math.random() * 65536; }
      if (foto) { lerFoto(); }
    }
    function lerFoto() {
      var c = document.createElement('canvas'), g, d, i, k = Math.max(tela.width / foto.width, tela.height / foto.height), w = foto.width * k / cw, h = foto.height * k / ch;
      c.width = cols; c.height = linhas; g = c.getContext('2d', { willReadFrequently: true }); g.drawImage(foto, (cols - w) / 2, linhas - h, w, h);
      d = g.getImageData(0, 0, cols, linhas).data; fotoLuz = new Float32Array(cols * linhas);
      for (i = 0; i < fotoLuz.length; i++) { fotoLuz[i] = (d[i * 4] * 0.35 + d[i * 4 + 1] * 0.5 + d[i * 4 + 2] * 0.15) / 255 * d[i * 4 + 3] / 255; }
      var pico = 0.05; for (i = 0; i < fotoLuz.length; i++) { pico = Math.max(pico, fotoLuz[i]); }
      for (i = 0; i < fotoLuz.length; i++) { fotoLuz[i] = Math.pow(fotoLuz[i] / pico, 0.8) * 0.66; }
    }
    function letra(i, c, l, luz, frio) {
      var tipo = claro ? Math.max(5, 7 - Math.floor(luz * 2.6)) : Math.min(7, Math.floor(1.6 + luz * 7)), nivel = Math.max(0, Math.min(NIVEIS - 1, Math.floor(luz * 1.12 * NIVEIS)));
      /* cada casa troca de letra no próprio ritmo */
      var qual = sorte[i] + Math.floor(seg * (0.8 + (sorte[i] & 15) * 0.22) + (sorte[i] >> 8) / 256) * 40503;
      qual = ini[tipo] + ((qual >>> 3) & 1023) % ordem[tipo];
      ctx.drawImage(atlas, qual * cw, (nivel + (frio ? NIVEIS : 0)) * ch, cw, ch, c * cw, l * ch, cw, ch);
    }
    function quadroCampo() {
      var c, l, i, u, v, luz, t = seg, topo, alt;
      ctx.clearRect(0, 0, tela.width, tela.height);
      for (l = 0; l < linhas; l++) {
        v = l / linhas;
        for (c = 0; c < cols; c++) {
          i = l * cols + c; u = c / cols;
          if (campo === 'barras') {
            var col = Math.floor(c / 4); if (c % 4 === 3) { continue; }
            alt = 0.12 + 0.7 * Math.pow(col * 4 / cols, 1.7) + 0.09 * Math.sin(t * 0.7 + col * 1.3) + 0.05 * Math.sin(t * 1.1 + col * 0.37);
            topo = 1 - alt; if (v < topo) { continue; }
            luz = 0.08 + Math.pow((v - topo) / Math.max(0.05, alt), 1.5) * (0.35 + u * 0.75) + ((c % 4) === 2 ? 0.12 : 0);
          } else if (campo === 'imagem') {
            if (!fotoLuz) { return; }
            luz = fotoLuz[i]; if (luz < 0.03) { continue; }
            luz = luz * 1.5 + 0.12 * Math.sin(t * 0.8 + u * 9 + v * 6) * luz;
          } else {
            var a = Math.sin(u * 5.2 + v * 2.6 - t * 0.35 + Math.sin(v * 4 + t * 0.21) * 0.9), b = Math.sin(u * 2.1 - v * 5.4 + t * 0.27);
            luz = a * 0.5 + b * 0.38 - 0.12; if (luz < 0.04) { continue; }
            luz = luz * luz * 1.25 + 0.05;
          }
          letra(i, c, l, luz, false);
        }
      }
    }
    function quadroForma() {
      var g = giro ? seg * 0.13 * giro + 0.35 : 0, vira = giro ? 0.16 : 0.3;
      var ry = (giro ? -0.5 : -0.42) + vira * Math.sin(seg * 0.23 * (giro || 1.6)) + olho.x * 0.16, rx = frente + 0.1 * Math.cos(seg * 0.19) + olho.y * 0.12;
      if (!giro) { g = 0.05 * Math.sin(seg * 0.31); }
      var cg = Math.cos(g), sg = Math.sin(g), cy = Math.cos(ry), sy = Math.sin(ry), cx = Math.cos(rx), sx = Math.sin(rx);
      var m00 = cy * cg, m01 = -cy * sg, m02 = sy, m10 = cx * sg + sx * sy * cg, m11 = cx * cg - sx * sy * sg, m12 = -sx * cy, m20 = sx * sg - cx * sy * cg, m21 = sx * cg + cx * sy * sg, m22 = cx * cy;
      var CAM = 2.7, esc = 2.12 / (Math.min(tela.width, tela.height) * tam), meioX = tela.width * px0, meioY = tela.height * py0;
      var ox = m20 * CAM, oy = m21 * CAM, oz = m22 * CAM, c, l, i, px, py, n, dx, dy, dz, b, det, t, fim, p, d, x, y, z, e = 0.012, nx, ny, nz, wx, wy, wz, w, luz, frio, ao;
      ctx.clearRect(0, 0, tela.width, tela.height);
      for (l = 0; l < linhas; l++) {
        py = -((l + 0.5) * ch - meioY) * esc;
        for (c = 0; c < cols; c++) {
          px = ((c + 0.5) * cw - meioX) * esc; n = 1 / Math.sqrt(px * px + py * py + CAM * CAM);
          wx = px * n; wy = py * n; wz = -CAM * n;
          dx = m00 * wx + m10 * wy + m20 * wz; dy = m01 * wx + m11 * wy + m21 * wz; dz = m02 * wx + m12 * wy + m22 * wz;
          b = ox * dx + oy * dy + oz * dz; det = b * b - (CAM * CAM - R2); if (det <= 0) { continue; }
          det = Math.sqrt(det); t = -b - det; fim = -b + det; d = 1;
          for (p = 0; p < 48 && t < fim; p++) { x = ox + dx * t; y = oy + dy * t; z = oz + dz * t; d = dist(x, y, z); if (d < 0.003) { break; } t += d; }
          if (d >= 0.012) { continue; }
          nx = dist(x + e, y, z) - dist(x - e, y, z); ny = dist(x, y + e, z) - dist(x, y - e, z); nz = dist(x, y, z + e) - dist(x, y, z - e);
          n = 1 / (Math.sqrt(nx * nx + ny * ny + nz * nz) || 1); nx *= n; ny *= n; nz *= n;
          ao = dist(x + nx * 0.2, y + ny * 0.2, z + nz * 0.2) / 0.2; ao = ao < 0 ? 0 : ao > 1 ? 1 : ao;
          frio = nz > 0.93 || nz < -0.93;
          var ax = m00 * nx + m01 * ny + m02 * nz, ay = m10 * nx + m11 * ny + m12 * nz, az = m20 * nx + m21 * ny + m22 * nz, wpx = m00 * x + m01 * y + m02 * z, wpy = m10 * x + m11 * y + m12 * z;
          /* luz quente de baixo e da direita, contraluz fria em cima, brilho no chanfro */
          w = ax * 0.72 - ay * 0.62 + az * 0.3; w = w < 0 ? 0 : w; b = wx * ax + wy * ay + wz * az;
          var br = (wx - 2 * b * ax) * 0.8 - (wy - 2 * b * ay) * 0.35 + (wz - 2 * b * az) * 0.48; br = br < 0 ? 0 : br; br *= br; br *= br; br *= br;
          var topo = -ax * 0.45 + ay * 0.85 + az * 0.1; topo = topo < 0 ? 0 : topo;
          var perto = 0.72 + 0.4 * (wpx * 0.7 - wpy * 0.55); perto = perto < 0.25 ? 0.25 : perto;
          if (frio) { luz = (0.19 + w * 0.34 + br * 0.6) * perto + topo * 0.06; } else { luz = (0.05 + w * w * 1.15 + br * 1.5) * (0.12 + 0.88 * ao * ao) * perto + topo * topo * 0.5; }
          if (!frio && nz > 0.3) { luz += (0.3 + 0.42 * w) * perto; }
          letra(l * cols + c, c, l, 1 - Math.exp(-luz * 2.7), frio);
        }
      }
    }
    function desenhar() { if (campo) { quadroCampo(); } else { quadroForma(); } }
    function conferir() {
      clearTimeout(espera); if (medida() === ultima || !tela.clientWidth) { return; }
      if (Date.now() - medidoEm > 150) { medir(); if (eu.naTela || !eu.pronta) { desenhar(); } } else { espera = setTimeout(conferir, 160); }
    }
    eu.conferir = conferir; eu.naTela = false; eu.pronta = false;
    eu.passo = function (agora) {
      /* em máquina lenta o ritmo cai sozinho: o desenho nunca passa de um quarto do tempo */
      if (agora - ultimo < Math.max(campo ? 70 : 48, custo * 4)) { return; }
      seg += Math.min(0.1, (agora - ultimo) / 1000); ultimo = agora;
      olho.x += (mira.x - olho.x) * 0.08; olho.y += (mira.y - olho.y) * 0.08;
      var antes = performance.now(); desenhar(); custo += (performance.now() - antes - custo) * 0.2;
    };
    /* só mede e desenha quando chega perto da tela */
    eu.acordar = function () { if (eu.pronta || !tela.clientWidth) { return; } medir(); desenhar(); eu.pronta = true; tela.classList.add('surgir'); };
    if (campo === 'imagem') { var im = new Image(); im.onload = function () { foto = im; if (eu.pronta) { lerFoto(); desenhar(); } }; im.src = dados.src; }
    /* o Safari pode rodar antes de o estilo chegar: refaz a medida quando a caixa muda */
    if (window.ResizeObserver) { new ResizeObserver(conferir).observe(tela); }
  }

  var pecas = telas.map(function (t) { t.setAttribute('aria-hidden', 'true'); return new Peca(t); }).filter(function (p) { return p.passo; }), id = 0;
  function laco(agora) {
    var alguma = false;
    pecas.forEach(function (p) { if (p.naTela && p.pronta) { alguma = true; p.passo(agora); } });
    id = alguma && !document.hidden && !parado ? requestAnimationFrame(laco) : 0;
  }
  function ligar() { if (!id && !parado && !document.hidden) { id = requestAnimationFrame(laco); } }
  function comecar() {
    if (window.IntersectionObserver) {
      var v = new IntersectionObserver(function (es) {
        es.forEach(function (e) { var p = pecas[telas.indexOf(e.target)]; if (!p) { return; } p.naTela = e.isIntersecting; if (e.isIntersecting) { p.acordar(); } });
        ligar();
      }, { rootMargin: '120px 0px' });
      telas.forEach(function (t) { v.observe(t); });
    } else { pecas.forEach(function (p) { p.naTela = true; p.acordar(); }); ligar(); }
    window.addEventListener('resize', function () { pecas.forEach(function (p) { if (p.pronta) { p.conferir(); } }); });
    document.addEventListener('visibilitychange', ligar);
    window.addEventListener('load', function () { if (!fonteOk) { fonte().then(function () { pecas.forEach(function (p) { if (p.pronta) { p.conferir(); } }); }); } });
  }
  function fonte() {
    if (!document.fonts || !document.fonts.load) { return Promise.resolve(); }
    document.fonts.load('700 20px "JetBrains Mono"');
    return document.fonts.load('500 20px "JetBrains Mono"').then(function (f) { fonteOk = f.length > 0; }, function () {});
  }
  fonte().then(comecar);
})();
