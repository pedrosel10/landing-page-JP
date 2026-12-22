/* A estrela da marca em 3D, desenhada só com letras (JetBrains Mono), no canvas .estrela-letras.
   Usada na entrada e na primeira dobra da Central. */
(function () {
  var tela = document.querySelector('.estrela-letras');
  if (!tela || !window.requestAnimationFrame) { return; }
  var parado = !!(window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches);
  var mira = { x: 0, y: 0 };
  var olho = { x: 0, y: 0 };

  if (!parado && window.matchMedia && window.matchMedia('(pointer: fine)').matches) {
    window.addEventListener('mousemove', function (e) {
      mira.x = e.clientX / window.innerWidth * 2 - 1;
      mira.y = e.clientY / window.innerHeight * 2 - 1;
    });
  }

  var ctx = tela.getContext('2d');
  if (!ctx) { return; }
  var NIVEIS = 28;
  /* Do mais leve ao mais cheio: a densidade do desenho da letra também faz a sombra */
  var TIPOS = ['..,\'', ':;-~', '=+rj/', '1t7ic!', 'JLT3sz', 'PGROH5', 'GROWTH&', 'BWM8#%@'];
  var QUENTE = [[0, 58, 18, 21], [0.22, 104, 32, 38], [0.45, 178, 56, 60], [0.66, 226, 104, 92], [0.84, 245, 178, 146], [1, 255, 238, 218]];
  var FRIO = [[0, 62, 44, 41], [0.3, 104, 78, 72], [0.6, 168, 142, 130], [1, 236, 226, 212]];
  /* Aparência clara: no papel é a sombra que tem tinta. Letra cheia e escura na sombra, leve e quente na luz */
  var claro = document.documentElement.classList.contains('claro');
  var TINTA = [[0, 22, 6, 8], [0.36, 58, 16, 20], [0.6, 122, 34, 40], [0.8, 196, 62, 60], [1, 236, 122, 98]];
  if (claro) { QUENTE = FRIO = TINTA; }
  var ultima = '';
  var nome = document.querySelector('.capa-nome'), marca = null, placa, corpo, manchas, nx0, ny0;
  var vistas, W, H, dpr, cw, ch, cols, linhas, atlas, sorte, ordem = [], ini = [];
  var texto = '', fonteOk = false, medidoEm = 0;
  TIPOS.forEach(function (t) { ini.push(texto.length); ordem.push(t.length); texto += t; });

  /* Pétala da marca: ponta no centro, 11,8 graus de cada lado, fechada por um círculo */
  var ALT = 0.8302, RAIO = 0.1698, SENO = RAIO / ALT, COSS = Math.sqrt(1 - SENO * SENO);
  var MEIA = 0.17, CHANFRO = 0.034;
  var C45 = Math.SQRT1_2, C22 = Math.cos(Math.PI / 8), S22 = Math.sin(Math.PI / 8);

  function dist(x, y, z) {
    var a = x < 0 ? -x : x, b = y < 0 ? -y : y, t, d;
    if (a > b) { t = a; a = b; b = t; }
    /* agora 0 <= a <= b: dobra a metade de fora sobre a pétala do eixo */
    t = a * C22 - b * S22;
    if (t > 0) { t = (a + b) * C45; a = (b - a) * C45; b = t; if (a < 0) { a = -a; } }
    t = a * SENO + b * COSS;
    if (t < 0) { d = Math.sqrt(a * a + b * b); }
    else if (t > ALT * COSS) { b -= ALT; d = Math.sqrt(a * a + b * b) - RAIO; }
    else { d = a * COSS - b * SENO; }
    d += CHANFRO;
    z = (z < 0 ? -z : z) - MEIA + CHANFRO;
    if (d > 0 && z > 0) { return Math.sqrt(d * d + z * z) - CHANFRO; }
    return (d > z ? d : z) - CHANFRO;
  }

  function cor(rampa, t) {
    var i = 1, a, b, k;
    while (i < rampa.length - 1 && t > rampa[i][0]) { i++; }
    a = rampa[i - 1]; b = rampa[i]; k = (t - a[0]) / (b[0] - a[0]);
    return 'rgb(' + [1, 2, 3].map(function (n) { return Math.round(a[n] + (b[n] - a[n]) * k); }).join(',') + ')';
  }

  /* muda quando a janela, o zoom ou a posição do nome mudam */
  function medida() {
    var n = nome ? nome.getBoundingClientRect() : { left: 0, width: 0 }, t = tela.getBoundingClientRect();
    return [tela.clientWidth, tela.clientHeight, tela.parentNode.clientHeight, Math.round(n.width), Math.round(t.left - n.left), window.devicePixelRatio, fonteOk].join();
  }

  function medir() {
    ultima = medida(); medidoEm = Date.now();
    var fonte, g, n, i;
    W = tela.clientWidth; H = tela.clientHeight;
    dpr = Math.min(window.devicePixelRatio || 1, 2);
    fonte = Math.max(6.5, Math.min(10, Math.sqrt(W * H) / 114));
    cw = Math.max(1, Math.round(fonte * 0.62 * dpr)); ch = Math.max(1, Math.round(fonte * 1.0 * dpr));
    tela.width = Math.round(W * dpr); tela.height = Math.round(H * dpr);
    cols = Math.ceil(tela.width / cw); linhas = Math.ceil(tela.height / ch);
    /* só calcula as linhas que aparecem: o resto fica cortado pela caixa de fora */
    vistas = Math.max(0, Math.min(linhas, Math.ceil((tela.parentNode.clientHeight - tela.offsetTop) * dpr / ch)));
    if (marca) { gravarNome(); }
    atlas = document.createElement('canvas');
    atlas.width = cw * texto.length; atlas.height = ch * NIVEIS * 2;
    g = atlas.getContext('2d');
    g.font = (claro ? '700 ' : '500 ') + (fonte * (claro ? 1.12 : 1) * dpr) + 'px "JetBrains Mono",ui-monospace,Menlo,monospace';
    g.textAlign = 'center'; g.textBaseline = 'middle';
    for (n = 0; n < NIVEIS * 2; n++) {
      g.fillStyle = n < NIVEIS ? cor(QUENTE, n / (NIVEIS - 1)) : cor(FRIO, (n - NIVEIS) / (NIVEIS - 1));
      for (i = 0; i < texto.length; i++) { g.fillText(texto.charAt(i), (i + 0.5) * cw, (n + 0.54) * ch); }
    }
    sorte = new Uint16Array(cols * linhas);
    for (i = 0; i < sorte.length; i++) { sorte[i] = Math.random() * 65536; }
  }

  function folha(w, h) { var c = document.createElement('canvas'); c.width = w; c.height = h; return c; }

  /* O nome da marca, gravado uma vez; a cada quadro a estrela só apaga o pedaço que ela cobre */
  function gravarNome() {
    var a = nome.getBoundingClientRect(), b = tela.getBoundingClientRect(), w = Math.round(a.width * dpr), h = Math.round(a.height * dpr), g, luz, borda, k;
    nome.width = w; nome.height = h; nx0 = Math.round((b.left - a.left) * dpr); ny0 = Math.round((b.top - a.top) * dpr);
    corpo = folha(cols, linhas); manchas = corpo.getContext('2d').createImageData(cols, linhas);
    placa = folha(w, h); g = placa.getContext('2d');
    if (claro) { gravarNoPapel(g, w, h); return; }
    var cx = nx0 + tela.width * 0.5, cy = ny0 + tela.height * 0.5, r = tela.width;
    /* o corpo quase preto, um pouco mais claro perto da estrela */
    g.drawImage(marca, 0, 0, w, h); g.globalCompositeOperation = 'source-in';
    luz = g.createRadialGradient(cx, cy, r * 0.2, cx, cy, r * 0.86);
    luz.addColorStop(0, '#140A09'); luz.addColorStop(0.5, '#0D0706'); luz.addColorStop(1, '#090504');
    g.fillStyle = luz; g.fillRect(0, 0, w, h); g.globalCompositeOperation = 'source-over';
    /* filete de luz só na quina de baixo, virada para a estrela */
    borda = folha(w, h); k = borda.getContext('2d');
    k.drawImage(marca, 0, 0, w, h); k.globalCompositeOperation = 'destination-out'; k.drawImage(marca, 0, -1.4 * dpr, w, h);
    luz = k.createRadialGradient(cx, cy, r * 0.2, cx, cy, r * 0.86);
    luz.addColorStop(0, 'rgba(250,200,172,.95)'); luz.addColorStop(0.4, 'rgba(226,104,92,.8)'); luz.addColorStop(1, 'rgba(170,130,120,.42)');
    k.globalCompositeOperation = 'source-in'; k.fillStyle = luz; k.fillRect(0, 0, w, h);
    g.drawImage(borda, 0, 0);
  }

  /* No claro o nome é baixo relevo: o fundo um pouco mais escuro que o papel, sombra na quina de cima, luz na de baixo */
  function gravarNoPapel(g, w, h) {
    var luz = g.createLinearGradient(0, 0, 0, h);
    luz.addColorStop(0, 'rgba(122,84,68,.2)'); luz.addColorStop(1, 'rgba(122,84,68,.09)');
    g.drawImage(marca, 0, 0, w, h); g.globalCompositeOperation = 'source-in'; g.fillStyle = luz; g.fillRect(0, 0, w, h);
    g.globalCompositeOperation = 'source-over';
    [[1.6, 'rgba(74,30,22,.42)', 0], [-1.2, 'rgba(255,255,255,.95)', 1.2]].forEach(function (q) {
      var b = folha(w, h), k = b.getContext('2d');
      k.drawImage(marca, 0, 0, w, h); k.globalCompositeOperation = 'destination-out'; k.drawImage(marca, 0, q[0] * dpr, w, h);
      k.globalCompositeOperation = 'source-in'; k.fillStyle = q[1]; k.fillRect(0, 0, w, h);
      g.drawImage(b, 0, q[2] * dpr);
    });
  }

  function cobrirNome() {
    var g = nome.getContext('2d'), w = cols * cw, h = linhas * ch, f = cw * 0.9;
    corpo.getContext('2d').putImageData(manchas, 0, 0);
    g.globalCompositeOperation = 'copy'; g.drawImage(placa, 0, 0);
    g.globalCompositeOperation = 'destination-out'; g.imageSmoothingEnabled = true;
    [[0, 0], [f, 0], [-f, 0], [0, f], [0, -f]].forEach(function (d) { g.drawImage(corpo, nx0 + d[0], ny0 + d[1], w, h); });
  }

  function quadro(seg) {
    /* giro próprio + balanço da inclinação */
    var g = seg * 0.13 + 0.35, ry = -0.5 + 0.16 * Math.sin(seg * 0.23) + olho.x * 0.16, rx = 0.4 + 0.1 * Math.cos(seg * 0.19) + olho.y * 0.12;
    var cg = Math.cos(g), sg = Math.sin(g), cy = Math.cos(ry), sy = Math.sin(ry), cx = Math.cos(rx), sx = Math.sin(rx);
    /* matriz objeto para mundo: Rx * Ry * Rz */
    var m00 = cy * cg, m01 = -cy * sg, m02 = sy;
    var m10 = cx * sg + sx * sy * cg, m11 = cx * cg - sx * sy * sg, m12 = -sx * cy;
    var m20 = sx * sg - cx * sy * cg, m21 = sx * cg + cx * sy * sg, m22 = cx * cy;
    var CAM = 2.7, esc = 2.12 / Math.max(Math.min(tela.width, tela.height * 1.02), tela.width * 0.84), meioX = tela.width * 0.48, meioY = tela.height * 0.515;
    var ox = m20 * CAM, oy = m21 * CAM, oz = m22 * CAM;
    var c, l, i, px, py, n, dx, dy, dz, b, det, t, fim, p, d, x, y, z, e = 0.004, nx, ny, nz, wx, wy, wz, w, luz, frio, wpx, wpy, ao, tipo, nivel, qual;
    ctx.clearRect(0, 0, tela.width, tela.height);
    if (placa) { manchas.data.fill(0); }
    for (l = 0; l < vistas; l++) {
      py = -((l + 0.5) * ch - meioY) * esc;
      for (c = 0; c < cols; c++) {
        px = ((c + 0.5) * cw - meioX) * esc;
        /* raio no espaço da estrela */
        n = 1 / Math.sqrt(px * px + py * py + CAM * CAM);
        wx = px * n; wy = py * n; wz = -CAM * n;
        dx = m00 * wx + m10 * wy + m20 * wz; dy = m01 * wx + m11 * wy + m21 * wz; dz = m02 * wx + m12 * wy + m22 * wz;
        b = ox * dx + oy * dy + oz * dz; det = b * b - (CAM * CAM - 1.08);
        if (det <= 0) { continue; }
        det = Math.sqrt(det); t = -b - det; fim = -b + det; d = 1;
        for (p = 0; p < 48 && t < fim; p++) {
          x = ox + dx * t; y = oy + dy * t; z = oz + dz * t;
          d = dist(x, y, z);
          if (d < 0.003) { break; }
          t += d;
        }
        if (d >= 0.012) { continue; }
        nx = dist(x + e, y, z) - dist(x - e, y, z); ny = dist(x, y + e, z) - dist(x, y - e, z); nz = dist(x, y, z + e) - dist(x, y, z - e);
        n = 1 / (Math.sqrt(nx * nx + ny * ny + nz * nz) || 1); nx *= n; ny *= n; nz *= n;
        ao = dist(x + nx * 0.2, y + ny * 0.2, z + nz * 0.2) / 0.2; ao = ao < 0 ? 0 : ao > 1 ? 1 : ao;
        frio = nz > 0.93 || nz < -0.93;
        var ax = m00 * nx + m01 * ny + m02 * nz, ay = m10 * nx + m11 * ny + m12 * nz, az = m20 * nx + m21 * ny + m22 * nz;
        wpx = m00 * x + m01 * y + m02 * z; wpy = m10 * x + m11 * y + m12 * z;
        /* luz quente de baixo e da direita, contraluz fria em cima, brilho no chanfro */
        w = ax * 0.72 - ay * 0.62 + az * 0.3; w = w < 0 ? 0 : w;
        b = wx * ax + wy * ay + wz * az;
        var qx = wx - 2 * b * ax, qy = wy - 2 * b * ay, qz = wz - 2 * b * az;
        var br = qx * 0.8 - qy * 0.35 + qz * 0.48; br = br < 0 ? 0 : br; br *= br; br *= br; br *= br;
        var topo = -ax * 0.45 + ay * 0.85 + az * 0.1; topo = topo < 0 ? 0 : topo;
        var perto = 0.72 + 0.4 * (wpx * 0.7 - wpy * 0.55); perto = perto < 0.25 ? 0.25 : perto;
        if (frio) { luz = (0.19 + w * 0.34 + br * 0.6) * perto + topo * 0.06; }
        else { luz = (0.05 + w * w * 1.15 + br * 1.5) * (0.12 + 0.88 * ao * ao) * perto + topo * topo * 0.5; }
        /* o chanfro acende em volta de cada pétala: é ele que desenha a forma */
        if (!frio && (nz > 0.3)) { luz += (0.3 + 0.42 * w) * perto; }
        luz = 1 - Math.exp(-luz * 2.7);
        i = l * cols + c;
        if (placa) { manchas.data[i * 4 + 3] = 255; }
        tipo = claro ? Math.max(5, 7 - Math.floor(luz * 2.6)) : Math.min(7, Math.floor(1.6 + luz * 7));
        nivel = Math.min(NIVEIS - 1, Math.floor(luz * 1.12 * NIVEIS));
        /* cada casa troca de letra no próprio ritmo */
        qual = sorte[i] + Math.floor(seg * (0.8 + (sorte[i] & 15) * 0.22) + (sorte[i] >> 8) / 256) * 40503;
        qual = ini[tipo] + ((qual >>> 3) & 1023) % ordem[tipo];
        ctx.drawImage(atlas, qual * cw, (nivel + (frio ? NIVEIS : 0)) * ch, cw, ch, c * cw, l * ch, cw, ch);
      }
    }
    if (placa) { cobrirNome(); }
  }

  var seg = 0, ultimo = 0, id = 0, custo = 0, naTela = true;
  function laco(agora) {
    id = requestAnimationFrame(laco);
    /* em máquina lenta o ritmo cai sozinho: o desenho nunca passa de um quarto do tempo */
    if (agora - ultimo < Math.max(48, custo * 4)) { return; }
    seg += Math.min(0.1, (agora - ultimo) / 1000);
    ultimo = agora;
    olho.x += (mira.x - olho.x) * 0.08;
    olho.y += (mira.y - olho.y) * 0.08;
    var antes = performance.now();
    quadro(seg);
    custo += (performance.now() - antes - custo) * 0.2;
  }
  function ligar() {
    cancelAnimationFrame(id);
    if (!parado && naTela && !document.hidden) { id = requestAnimationFrame(laco); }
  }
  var espera = 0;
  function conferir() {
    clearTimeout(espera);
    if (medida() === ultima) { return; }
    /* a primeira mudança é redesenhada na hora, antes de aparecer; ao arrastar a janela, espera parar */
    if (Date.now() - medidoEm > 150) { medir(); quadro(seg); } else { espera = setTimeout(conferir, 160); }
  }
  function pedirFonte() {
    return document.fonts.load('500 20px "JetBrains Mono"').then(function (f) { fonteOk = f.length > 0; }, function () {});
  }
  function comecar() {
    medir(); quadro(seg); ligar();
    tela.classList.add('surgir'); if (nome) { nome.classList.add('surgir'); }
    /* o Safari pode rodar este arquivo antes de o estilo chegar: a caixa ainda tem o tamanho padrão
       do canvas e a fonte ainda não existe. Por isso a medida é refeita quando a caixa ou a fonte mudam */
    if (window.ResizeObserver) {
      var vigia = new ResizeObserver(conferir);
      vigia.observe(tela); vigia.observe(tela.parentNode);
      if (nome) { vigia.observe(nome); }
    }
    window.addEventListener('resize', conferir);
    var depois = function () { conferir(); if (!fonteOk && document.fonts && document.fonts.load) { pedirFonte().then(conferir); } };
    if (document.readyState === 'complete') { depois(); } else { window.addEventListener('load', depois); }
    document.addEventListener('visibilitychange', ligar);
    /* fora da tela, para de desenhar */
    if (window.IntersectionObserver) {
      new IntersectionObserver(function (v) { naTela = v[v.length - 1].isIntersecting; ligar(); }).observe(tela);
    }
  }
  function esperarFonte() {
    if (document.fonts && document.fonts.load) {
      pedirFonte().then(comecar);
    } else { comecar(); }
  }
  if (nome) {
    marca = new Image();
    marca.onload = esperarFonte;
    marca.onerror = function () { marca = null; esperarFonte(); };
    marca.src = nome.getAttribute('data-src');
  } else { esperarFonte(); }
})();
