<?php
/* Modelo da página de onboarding. Não é aberto direto: quem usa é onboarding/index.php
   (link do cliente) e admin/onboarding-exemplo.php (prévia com dados de exemplo).
   Recebe: $onboardingJson (dados do cliente, já em JSON seguro), $paginaTitulo e
   $nonce (libera só o script desta página).
   Mudou ACESSOS, CADERNOS ou as seções? Mude também as listas de inc/onboarding.php. */
if (!defined('CRM_ONBOARDING_MODELO')) {
    http_response_code(404);
    exit;
}
?>
<!doctype html>
<html lang="pt-BR">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<meta name="referrer" content="no-referrer">
<title><?= h($paginaTitulo) ?></title>
<meta name="description" content="Reunião de início da operação de marketing com a J.P.Growth: pauta, cronograma, imersão no negócio e acessos.">
<link rel="icon" href="../marca/icone.svg" type="image/svg+xml">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Caveat:wght@500;600;700&family=Instrument+Serif:ital@0;1&family=Inter+Tight:wght@400;500;600;700;800&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet">
<!--
  Onboarding do cliente · J.P.Growth
  Mesmo sistema visual da proposta (inc/proposta-modelo.php).
  Os dados do cliente ficam no objeto ONBOARDING, vindos do CRM.
  Setas ↑ ↓ (ou os botões no canto) pulam de etapa em etapa na apresentação ao vivo.
-->
<style>
:root{
  --paper:#EEE9E1;--paper-2:#E6DFD3;--card:#F6F2EC;--sheet:#FBF9F5;--note:#EADFC9;
  --ink:#1E1412;--ink-2:#5E514B;--mute:#8F847B;
  --rule:rgba(30,20,18,.17);--rule-2:rgba(30,20,18,.08);
  --wine:#7A2E33;--wine-h:#64242A;--wine-lt:#C9575E;--wine-tint:rgba(122,46,51,.07);
  --brown:#2A1512;--brown-2:#361E1A;--brown-3:#48302B;
  --on-dark:#F1ECE4;--on-dark-mute:#A39188;--rule-dark:rgba(241,236,228,.13);
  --tape:rgba(206,190,158,.62);
  --f:"Inter Tight",system-ui,-apple-system,"Segoe UI",sans-serif;
  --serif:"Instrument Serif",Georgia,serif;
  --hand:"Caveat","Bradley Hand",cursive;
  --mono:"JetBrains Mono",ui-monospace,SFMono-Regular,Menlo,monospace;
  --max:1320px;--gut:clamp(16px,3vw,36px);--hdr:58px;
  --ease:cubic-bezier(.16,1,.3,1);
  --estrela:url("data:image/svg+xml,%3Csvg viewBox='0 0 35 35' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M17.4999 17.5L14.5927 31.432C14.2057 33.2727 15.6121 35 17.4999 35C19.3783 35 20.7847 33.2727 20.4072 31.432L17.4999 17.5ZM17.5 17.5L25.2967 29.4026C26.3255 30.979 28.5437 31.2055 29.8746 29.8746C31.2055 28.5437 30.979 26.3255 29.4026 25.2967L17.5 17.5ZM17.5 17.501L31.432 20.4083C33.2727 20.7953 35 19.3888 35 17.501C35 15.6227 33.2727 14.2162 31.432 14.5938L17.5 17.501ZM17.5 17.4995L29.4026 9.70287C30.979 8.67401 31.2055 6.45583 29.8746 5.12493C28.5437 3.79402 26.3255 4.02056 25.2967 5.59688L17.5 17.4995ZM17.5001 17.5L20.4073 3.56796C20.7943 1.72735 19.3879 0 17.5001 0C15.6217 0 14.2153 1.72735 14.5928 3.56796L17.5001 17.5ZM17.4999 17.4995L9.70323 5.59688C8.67438 4.02056 6.4562 3.79402 5.12529 5.12493C3.79439 6.45583 4.02092 8.67401 5.59725 9.70287L17.4999 17.4995ZM17.5 17.5004L3.56796 14.5932C1.72735 14.2062 0 15.6126 0 17.5004C0 19.3788 1.72735 20.7852 3.56796 20.4077L17.5 17.5004ZM17.4999 17.5L5.59725 25.2967C4.02092 26.3255 3.79439 28.5437 5.12529 29.8746C6.4562 31.2055 8.67438 30.979 9.70323 29.4026L17.4999 17.5Z'/%3E%3C/svg%3E");
}
*,*::before,*::after{box-sizing:border-box}
html{-webkit-text-size-adjust:100%}
@media (prefers-reduced-motion:no-preference){html{scroll-behavior:smooth}}
body{margin:0;background:var(--paper);color:var(--ink);font:400 16px/1.55 var(--f);-webkit-font-smoothing:antialiased;overflow-x:clip}
body::after{content:"";position:fixed;inset:0;pointer-events:none;z-index:80;opacity:.6;mix-blend-mode:multiply;background-image:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='180' height='180'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='.85' numOctaves='3' stitchTiles='stitch'/%3E%3CfeColorMatrix values='0 0 0 0 .12 0 0 0 0 .08 0 0 0 0 .07 0 0 0 .085 0'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23n)'/%3E%3C/svg%3E")}
img{max-width:100%;display:block}
button{font:inherit;color:inherit}
a{color:inherit}
h1,h2,h3,h4,p,ul,ol,dl,dd,figure{margin:0}
ul,ol{padding:0;list-style:none}
.sr{position:absolute!important;width:1px;height:1px;overflow:hidden;clip:rect(0 0 0 0);white-space:nowrap}
.mono{font-family:var(--mono);font-size:11.5px;line-height:1.5;letter-spacing:.12em;text-transform:uppercase}
.mini{font-size:11px;color:var(--ink-2)}
.dark .mini{color:var(--on-dark-mute)}

/* Moldura: as linhas verticais da grade correm a página inteira */
.wrap{max-width:var(--max);margin:0 auto;border-left:1px solid var(--rule);border-right:1px solid var(--rule);position:relative}
.sec>.wrap:first-child{border-top:1px solid var(--rule)}
.dark{background:var(--brown);color:var(--on-dark)}
.dark .wrap,.dark .sec>.wrap:first-child{border-color:var(--rule-dark)}
.pad{padding:clamp(64px,9vw,128px) var(--gut)}
[data-nome]{scroll-margin-top:var(--hdr)}

/* Tipografia */
.eyebrow{display:inline-flex;align-items:center;gap:10px;margin-bottom:22px;font:500 11.5px/1 var(--mono);letter-spacing:.15em;text-transform:uppercase;color:var(--ink-2)}
.eyebrow::before{content:"";width:12px;height:12px;flex:none;background:var(--wine);-webkit-mask:var(--estrela) center/contain no-repeat;mask:var(--estrela) center/contain no-repeat}
.dark .eyebrow{color:var(--on-dark-mute)}
.dark .eyebrow::before{background:var(--wine-lt)}
.display{font-weight:800;text-transform:uppercase;letter-spacing:-.055em;line-height:.84}
.h2{font-size:clamp(36px,5.2vw,72px);line-height:.98;letter-spacing:-.042em;font-weight:600;text-wrap:balance}
.h2-s{font-size:clamp(30px,3.8vw,52px)}
.h3{font-size:clamp(26px,2.6vw,36px);line-height:1.04;letter-spacing:-.035em;font-weight:600;text-wrap:balance}
.h2 em,.h3 em,.serif{font-family:var(--serif);font-style:italic;font-weight:400;letter-spacing:-.012em;color:var(--ink-2)}
.h2 em,.h3 em{font-size:1.07em}
.dark .h2 em,.dark .h3 em,.dark .serif{color:var(--on-dark-mute)}
.lead{font-size:clamp(17px,1.45vw,20px);line-height:1.5;color:var(--ink-2);max-width:58ch}
.dark .lead{color:var(--on-dark-mute)}
.hand{font-family:var(--hand);font-weight:600;color:var(--wine);font-size:clamp(22px,2vw,28px);line-height:1.02;letter-spacing:0;text-transform:none}
.hand.tinta{color:var(--ink)}
.dark .hand{color:var(--wine-lt)}
.estrela-i{display:inline-block;width:.8em;height:.8em;background:currentColor;-webkit-mask:var(--estrela) center/contain no-repeat;mask:var(--estrela) center/contain no-repeat;vertical-align:-.05em}

/* Elementos de papel */
.fita{position:absolute;z-index:3;width:96px;height:28px;top:-13px;left:50%;background:var(--tape);transform:translateX(-50%) rotate(-4deg);mix-blend-mode:multiply;box-shadow:0 1px 0 rgba(0,0,0,.05)}
.polaroid{position:relative;background:var(--sheet);padding:12px 12px 18px;box-shadow:0 22px 44px -22px rgba(42,21,18,.5),0 2px 6px rgba(42,21,18,.12);transform:rotate(var(--r,0deg))}
.carimbo{display:inline-block;font:600 11.5px/1 var(--mono);letter-spacing:.18em;text-transform:uppercase;color:var(--wine);border:2px solid currentColor;padding:8px 11px 7px;border-radius:4px;transform:rotate(-7deg);opacity:.88}
.rv .carimbo,.rv.carimbo{transition:transform .55s cubic-bezier(.5,1.8,.5,1) calc(var(--d,0s) + .5s),opacity .3s calc(var(--d,0s) + .5s)}
.rv:not(.on) .carimbo,.rv.carimbo:not(.on){transform:rotate(-14deg) scale(1.7);opacity:0}
.pill{display:inline-flex;align-items:center;gap:8px;border:1px solid var(--rule);border-radius:999px;padding:8px 13px 7px;font:500 11px/1 var(--mono);letter-spacing:.12em;text-transform:uppercase;color:var(--ink-2);background:transparent}
.dark .pill{border-color:var(--rule-dark);color:var(--on-dark-mute)}
.pill-vinho{background:var(--wine);border-color:var(--wine);color:#F6F1EA}
.btn{display:inline-flex;align-items:center;gap:12px;background:var(--wine);color:#F6F1EA;font:500 16px/1 var(--f);padding:18px 24px;border-radius:6px;text-decoration:none;border:0;cursor:pointer;transition:background .2s,transform .2s}
.btn:hover{background:var(--wine-h);transform:translateY(-1px)}
.btn svg{width:18px;height:18px}

/* Revelação no scroll */
.rv{opacity:0;transform:translateY(28px);transition:opacity .9s var(--ease) var(--d,0s),transform .9s var(--ease) var(--d,0s)}
.rv.on{opacity:1;transform:none}
.polaroid.rv{transform:translateY(40px) rotate(calc(var(--r,0deg) * 2.2))}
.polaroid.rv.on{transform:rotate(var(--r,0deg))}

/* Setas desenhadas à mão (desenham quando o bloco aparece) */
.seta{fill:none;stroke:var(--wine);stroke-width:2.3;stroke-linecap:round;stroke-linejoin:round;overflow:visible;display:block}
.dark .seta{stroke:var(--wine-lt)}
.seta path{stroke-dasharray:1 2;stroke-dashoffset:1.02;transition:stroke-dashoffset .9s var(--ease) calc(var(--d,0s) + .35s)}
.seta path+path{transition-duration:.35s;transition-delay:calc(var(--d,0s) + 1.1s)}
.on .seta path,.seta.on path{stroke-dashoffset:0}

/* Cabeçalho */
.hdr{position:fixed;top:0;left:0;right:0;z-index:60;background:rgba(238,233,225,.9);-webkit-backdrop-filter:blur(12px);backdrop-filter:blur(12px)}
.hdr .wrap{display:grid;grid-template-columns:auto 1fr auto auto;align-items:stretch;height:var(--hdr);border-bottom:1px solid var(--rule)}
.hdr .wrap>*{display:flex;align-items:center;padding:0 clamp(14px,1.6vw,22px)}
.hdr .wrap>*+*{border-left:1px solid var(--rule)}
.hdr-logo{gap:9px;color:var(--ink);text-decoration:none}
.hdr-logo .lg-icone{height:28px;width:auto;color:var(--wine)}
.hdr-logo .lg-texto{height:19px;width:auto;color:var(--ink)}
.hdr-meta{flex-direction:column;align-items:flex-start!important;justify-content:center;gap:1px;font-size:10.5px;color:var(--ink-2)}
.hdr-meta b{color:var(--ink);font-weight:600}
.hdr-nav{gap:2px}
.hdr-nav a{font:500 10.5px/1 var(--mono);letter-spacing:.13em;text-transform:uppercase;text-decoration:none;color:var(--ink-2);padding:9px 10px;border-radius:4px;transition:background .2s,color .2s}
.hdr-nav a:hover,.hdr-nav a.ativo{color:var(--ink);background:var(--rule-2)}
.hdr-conta{gap:10px;font-size:10.5px;min-width:190px;justify-content:flex-end}
.hdr-conta b{color:var(--wine);font-weight:600}
.hdr-prog{position:absolute;left:0;right:0;bottom:-1px;height:2px}
.hdr-prog i{display:block;height:100%;background:var(--wine);transform-origin:0 50%;transform:scaleX(0)}
main{padding-top:var(--hdr);overflow-x:clip}
@media (max-width:1080px){.hdr-nav{display:none!important}}
@media (max-width:640px){.hdr-meta{display:none!important}.hdr .wrap{grid-template-columns:1fr auto}.hdr-conta{min-width:0}}

/* Controles fixos de apresentação */
.ctl{position:fixed;right:18px;bottom:18px;z-index:55;display:flex;align-items:center;gap:6px;background:var(--brown);color:var(--on-dark);border-radius:999px;padding:6px;box-shadow:0 10px 30px -10px rgba(42,21,18,.6)}
.ctl button{width:38px;height:38px;border-radius:50%;border:0;background:transparent;color:inherit;cursor:pointer;display:grid;place-items:center;transition:background .2s}
.ctl button:hover{background:rgba(255,255,255,.1)}
.ctl svg{width:16px;height:16px}
.ctl span{font-size:10px;color:var(--on-dark-mute);padding:0 4px}
@media (pointer:coarse){.ctl{display:none}}
.aviso-exemplo{display:none;position:fixed;left:18px;bottom:18px;z-index:55;background:var(--wine);color:#F6F1EA;border-radius:999px;padding:9px 14px 8px;font-size:10px}
.is-exemplo .aviso-exemplo{display:block}

/* Selo giratório */
.selo-giro{width:clamp(104px,10vw,136px);height:auto;color:var(--ink);animation:giro 26s linear infinite}
.selo-giro text{font:600 12.5px var(--mono);letter-spacing:.06em;fill:currentColor}
.selo-giro .miolo{fill:var(--wine)}
.dark .selo-giro{color:var(--on-dark)}
.dark .selo-giro .miolo{fill:var(--wine-lt)}
@keyframes giro{to{transform:rotate(360deg)}}

/* ============ 00 CAPA ============ */
.hero .wrap{border-top:0!important}
.hero-l1{padding:clamp(26px,3.6vw,44px) var(--gut) 0}
.hero-l1 .eyebrow{margin-bottom:clamp(14px,2vw,22px)}
.hero-h1{font-size:clamp(52px,17vw,246px);white-space:nowrap}
.hero-meio{position:relative;display:grid;grid-template-columns:1fr minmax(280px,1.3fr) 1fr;border-top:1px solid var(--rule);border-bottom:1px solid var(--rule);margin-top:clamp(14px,2vw,22px)}
.hero-col{padding:clamp(22px,2.6vw,34px) var(--gut);display:flex;flex-direction:column;gap:18px}
.hero-col.esq{border-right:1px solid var(--rule)}
.hero-col.dir{border-left:1px solid var(--rule);justify-content:flex-end}
.hero-lema{font-weight:700;text-transform:uppercase;letter-spacing:-.02em;font-size:clamp(18px,1.7vw,23px);line-height:1.02}
.traco{display:block;width:34px;height:2px;background:var(--ink)}
.hero-col .selo-giro{margin-top:auto}
.hero-col.dir p:first-child{font-size:17px;line-height:1.4;color:var(--ink-2);max-width:26ch}
.hero-col.dir p:first-child b{color:var(--ink);font-weight:600}
.hero-estrela{position:relative;display:grid;place-items:center;min-height:clamp(320px,37vw,500px);overflow:hidden}
.mira{position:absolute;inset:0;width:100%;height:100%;fill:none;stroke:var(--rule);stroke-width:1}
.mira .tr{stroke-dasharray:3 5}
.estrela-hero{position:relative;width:min(70%,390px);aspect-ratio:1;color:var(--wine);filter:drop-shadow(0 30px 44px rgba(122,46,51,.28));will-change:transform}
.estrela-hero svg{width:100%;height:100%;fill:currentColor}
.nota-colada{position:absolute;z-index:4;right:calc(33.333% - 54px);top:30px;width:154px;padding:22px 16px 18px;background:var(--note);transform:rotate(6deg);box-shadow:0 14px 26px -16px rgba(42,21,18,.5);text-align:center}
.nota-colada .hand{font-size:24px}
.hero-l3{display:grid;grid-template-columns:auto 1fr auto;align-items:stretch;border-bottom:1px solid var(--rule)}
.hero-l3>*{display:flex;align-items:center;padding:clamp(14px,1.8vw,24px) var(--gut)}
.h-pesado{font-size:clamp(46px,9.6vw,138px);border-right:1px solid var(--rule)}
.h-italico{font-size:clamp(42px,7.6vw,116px);line-height:.95;color:var(--ink-2)}
.hero-acoes{border-left:1px solid var(--rule);font-size:11px;line-height:1.7;color:var(--ink-2)}
.hero-rod{display:grid;grid-template-columns:repeat(4,1fr)}
.hero-rod>*{padding:16px var(--gut);font-size:10.5px;color:var(--ink-2)}
.hero-rod>*+*{border-left:1px solid var(--rule)}
.hero-rod b{color:var(--ink);font-weight:600}
.rolar{display:flex;align-items:center;gap:8px}
.rolar i{width:7px;height:7px;border-radius:50%;background:var(--wine);animation:pisca 1.6s ease-in-out infinite}
@keyframes pisca{50%{opacity:.25}}
@media (max-width:860px){
  .hero-meio{grid-template-columns:1fr 1fr}
  .hero-estrela{grid-column:1/-1;order:-1;border-bottom:1px solid var(--rule)}
  .hero-col.esq{border-right:0}
  .nota-colada{right:14px;top:16px;width:128px;padding:18px 12px 14px}
  .nota-colada .hand{font-size:20px}
  .hero-l3{grid-template-columns:1fr}
  .h-pesado{border-right:0;border-bottom:1px solid var(--rule)}
  .hero-acoes{display:none!important}
  .hero-rod{grid-template-columns:1fr 1fr}
  .hero-rod>*:nth-child(3){border-left:0}
  .hero-rod>*:nth-child(n+3){border-top:1px solid var(--rule)}
}
@media (max-width:560px){
  .hero-meio{grid-template-columns:1fr}
  .hero-col.dir{border-left:0;border-top:1px solid var(--rule)}
  .hero-col .selo-giro{display:none}
}
/* ============ 13 OS PRIMEIROS 90 DIAS ============ */
.noventa{display:grid;grid-template-columns:1fr 1.05fr;gap:clamp(36px,6vw,96px);align-items:start}
.noventa-esq{position:sticky;top:calc(var(--hdr) + 48px)}
.semanas{display:grid;grid-template-columns:repeat(6,1fr);gap:6px;margin-top:clamp(28px,4vw,44px)}
.sem{position:relative;aspect-ratio:1/1.05;border:1px solid var(--rule);border-radius:8px;display:flex;flex-direction:column;justify-content:space-between;padding:8px;font:500 10px var(--mono);letter-spacing:.06em;color:var(--mute);transition:background .4s,color .4s,border-color .4s}
.sem i{width:6px;height:6px;border-radius:50%;background:var(--rule);align-self:flex-end;transition:background .4s}
.sem.on{color:#F6F1EA;border-color:transparent}
.sem.on i{background:rgba(246,241,234,.85)}
.sem.on[data-f="1"]{background:var(--brown-3)}
.sem.on[data-f="2"]{background:#6B4A3F}
.sem.on[data-f="3"]{background:#9A4A4F}
.sem.on[data-f="4"]{background:var(--wine)}
.legenda{display:flex;flex-wrap:wrap;gap:6px 16px;margin-top:14px;font-size:10px;color:var(--ink-2)}
.legenda span{display:inline-flex;align-items:center;gap:6px}
.legenda span::before{content:"";width:9px;height:9px;border-radius:2px;background:var(--c)}
.legenda .rel::before{border-radius:50%;width:6px;height:6px;background:var(--ink-2)}
.noventa-hand{display:flex;align-items:flex-start;gap:8px;margin-top:28px}
.noventa-hand svg{width:56px;height:46px;flex:none;transform:rotate(200deg)}
.fases{position:relative;padding-left:44px}
.fases-linha{position:absolute;left:8px;top:10px;bottom:10px;width:2px;background:var(--rule)}
.fases-linha b{position:absolute;inset:0;background:var(--wine);transform-origin:50% 0;transform:scaleY(0)}
.fase{position:relative;padding:4px 0 clamp(52px,8vh,88px)}
.fase::before{content:"";position:absolute;left:-44px;top:6px;width:18px;height:18px;border-radius:50%;background:var(--paper);border:2px solid var(--rule);transition:all .4s var(--ease)}
.fase.on::before{background:var(--wine);border-color:var(--wine);box-shadow:0 0 0 7px rgba(122,46,51,.12)}
.fase .mono{font-size:10.5px;color:var(--mute);transition:color .4s}
.fase.on .mono{color:var(--wine)}
.fase h3{font-size:clamp(30px,3vw,42px);letter-spacing:-.045em;margin:6px 0 8px;font-weight:600}
.fase p{color:var(--ink-2);font-size:17px;max-width:42ch}
.fase>*{opacity:.4;transition:opacity .5s}
.fase.on>*{opacity:1}
.fase.seg{padding-bottom:8px}
.fase.seg h3{font-family:var(--serif);font-style:italic;font-weight:400;letter-spacing:-.01em}
@media (max-width:860px){.noventa{grid-template-columns:1fr}.noventa-esq{position:static}}
/* ============ 16 PRÓXIMOS PASSOS ============ */
.passos{display:grid;grid-template-columns:1fr auto 1fr auto 1fr auto 1fr;align-items:stretch;margin-top:clamp(36px,5vw,56px)}
.passo{background:var(--card);border:1px solid var(--rule);border-radius:18px;padding:22px 20px 24px;display:flex;flex-direction:column;gap:8px}
.passo .mono{font-size:10.5px;color:var(--wine)}
.passo b{font-size:19px;letter-spacing:-.025em;line-height:1.2;font-weight:600}
.passo p{font-size:15px;color:var(--ink-2)}
.passo-seta{display:grid;place-items:center;width:56px}
.passo-seta svg{width:46px;height:30px}
.final{display:grid;grid-template-columns:1fr auto;gap:28px;align-items:end;margin-top:clamp(72px,10vw,140px);padding-top:clamp(40px,5vw,64px);border-top:1px solid var(--rule)}
.final-t .display{font-size:clamp(44px,8.4vw,124px)}
.final-t .serif{display:block;font-size:clamp(46px,8vw,120px);line-height:.95;color:var(--wine)!important;margin-top:4px}
.final-acao{display:grid;justify-items:end;gap:20px;text-align:right}
.final-acao p{color:var(--ink-2);max-width:30ch}
.final-acao .final-fala{color:var(--wine);font-size:clamp(24px,2.2vw,30px);max-width:18ch}
@media (max-width:900px){
  .passos{grid-template-columns:1fr}
  .passo-seta{width:100%;height:44px}
  .passo-seta svg{transform:rotate(90deg)}
  .final{grid-template-columns:1fr}
  .final-acao{justify-items:start;text-align:left}
}
/* ============ 17 ENCERRAMENTO ============ */
.fim .pad{text-align:center;display:grid;justify-items:center;gap:26px}
.fim .lema-fim .display{display:block;font-size:clamp(46px,10vw,150px)}
.fim .lema-fim .serif{display:block;font-size:clamp(46px,9.4vw,140px);line-height:.95;color:var(--wine-lt)!important}
.rodape{display:grid;grid-template-columns:auto 1fr auto auto;border-top:1px solid var(--rule-dark)!important}
.rodape>*{padding:22px var(--gut);display:flex;align-items:center;font-size:10.5px;color:var(--on-dark-mute)}
.rodape>*+*{border-left:1px solid var(--rule-dark)}
.rodape a{text-decoration:none}
.rodape a:hover{color:var(--on-dark)}
.rodape .lg{display:flex;gap:9px;align-items:center;color:var(--on-dark)}
.rodape .lg .lg-icone{height:26px;width:auto;color:var(--wine-lt)}
.rodape .lg .lg-texto{height:17px;width:auto;color:var(--on-dark)}
.rodape a{overflow-wrap:anywhere}
@media (max-width:860px){.rodape{grid-template-columns:1fr 1fr}.rodape>*:nth-child(3){border-left:0}.rodape>*:nth-child(n+3){border-top:1px solid var(--rule-dark)}}
@media (max-width:560px){.rodape{grid-template-columns:1fr}.rodape>*+*{border-left:0!important;border-top:1px solid var(--rule-dark)}}
@media (prefers-reduced-motion:reduce){
  *,*::before,*::after{animation-duration:.01ms!important;animation-iteration-count:1!important;transition-duration:.01ms!important;transition-delay:0s!important}
}

/* =====================================================================
   ONBOARDING · peças novas (o resto vem do mesmo sistema da proposta)
   ===================================================================== */
.cab{display:grid;grid-template-columns:1.2fr 1fr;gap:clamp(24px,4vw,64px);align-items:end;margin-bottom:clamp(36px,5vw,60px)}
@media (max-width:900px){.cab{grid-template-columns:1fr}}

/* Capa: o "1" ganha um círculo à mão */
.hero-h1 .um{position:relative;display:inline-block;color:var(--wine);padding:0 .06em}
.hero-h1 .um svg{position:absolute;left:-28%;top:-10%;width:156%;height:120%;overflow:visible;fill:none;stroke:var(--wine);stroke-width:2.4;stroke-linecap:round}
.hero-h1 .um path{stroke-dasharray:1 2;stroke-dashoffset:1.02;animation:risca 1.5s var(--ease) .5s forwards}
@keyframes risca{to{stroke-dashoffset:0}}
@media (prefers-reduced-motion:reduce){.hero-h1 .um path{animation:none;stroke-dashoffset:0}}

/* ============ 01 A PAUTA ============ */
.regua-box{margin-bottom:6px}
.regua{display:flex;gap:3px;height:clamp(46px,5vw,62px)}
.regua a{flex:var(--m) 1 0%;min-width:0;border-radius:8px;background:var(--c);color:rgba(246,241,234,.85);text-decoration:none;display:flex;align-items:flex-end;padding:7px 8px;font:500 10px/1 var(--mono);letter-spacing:.04em;transform-origin:0 50%;transition:transform .9s var(--ease) var(--d,0s),filter .2s;overflow:hidden}
.regua a:hover{filter:brightness(1.18)}
.regua-box:not(.on) .regua a{transform:scaleX(0)}
.regua-esc{display:flex;justify-content:space-between;margin-top:10px;font-size:10px;color:var(--mute)}
.pauta{margin-top:clamp(28px,4vw,44px);border-top:1px solid var(--rule)}
.pauta li>a{display:grid;grid-template-columns:44px minmax(0,1fr) minmax(0,1.1fr) minmax(150px,auto) 64px;gap:18px;align-items:center;padding:17px 8px;border-bottom:1px solid var(--rule);text-decoration:none;transition:background .2s}
.pauta li>a:hover{background:var(--wine-tint)}
.pauta .n{font:500 12px var(--mono);color:var(--mute)}
.pauta b{font-size:clamp(19px,1.6vw,22px);font-weight:600;letter-spacing:-.025em;display:flex;align-items:center;gap:10px;line-height:1.15}
.pauta b i{width:10px;height:10px;border-radius:3px;background:var(--c);flex:none}
.pauta .desc{color:var(--ink-2);font-size:15px;line-height:1.4}
.pauta .pill{justify-self:start;font-size:10px;padding:7px 10px 6px}
.pauta .min{font:600 13px var(--mono);text-align:right}
.pauta li.total{display:flex;justify-content:space-between;align-items:center;gap:12px;padding:20px 8px;border-bottom:2px solid var(--ink)}
.pauta li.total .mono{font-size:10.5px;color:var(--ink-2)}
.pauta li.total b{font-size:clamp(26px,2.4vw,34px);letter-spacing:-.04em;color:var(--wine)}
.pauta-hand{display:flex;align-items:flex-start;gap:10px;margin:30px 0 0 auto;max-width:max-content}
.pauta-hand svg{width:56px;height:44px;flex:none;transform:scaleX(-1) rotate(-20deg)}
@media (max-width:900px){
  .pauta li>a{grid-template-columns:36px 1fr auto;row-gap:6px}
  .pauta .desc{grid-column:2/-1;grid-row:2}
  .pauta .pill{display:none}
  .pauta-hand{margin-left:0}
}

/* ============ 02 QUEM ESTÁ NA MESA ============ */
.mesa{display:grid;grid-template-columns:1fr 1.2fr;gap:14px;align-items:stretch}
.mesa-card{position:relative;background:var(--card);border:1px solid var(--rule);border-radius:20px;padding:clamp(22px,2.6vw,34px);display:flex;flex-direction:column}
.mesa-card.cli{background:var(--sheet)}
.mesa-card>.mono{font-size:10.5px;color:var(--wine)}
.mesa-card .h3{margin:8px 0 4px}
.duo{display:grid;grid-template-columns:1fr 1fr;gap:clamp(14px,2vw,22px);margin:26px 0 22px;padding:0 6px}
.duo .polaroid{padding:10px 10px 14px}
.duo img{height:auto;aspect-ratio:4/5;object-fit:cover;object-position:50% 20%;width:100%;filter:grayscale(.9) sepia(.22) contrast(1.06);transition:filter .6s}
.duo .polaroid:hover img{filter:none}
.duo .polaroid:nth-child(2){margin-top:34px}
.duo figcaption{margin-top:10px;font-size:23px;line-height:1}
.duo figcaption small{display:block;font-size:18px;color:var(--ink-2);margin-top:2px}
.nossos{margin-top:auto}
.nossos li{padding:12px 0;border-top:1px dashed var(--rule);font-size:15.5px;color:var(--ink-2)}
.nossos b{color:var(--ink);font-weight:600;margin-right:6px}
.papeis{margin-top:14px}
.papeis>div{display:grid;grid-template-columns:minmax(0,1.15fr) minmax(0,1fr);gap:16px;padding:16px 0;border-bottom:1px dashed var(--rule);align-items:center}
.papeis dt b{display:block;font-size:17.5px;font-weight:600;letter-spacing:-.02em}
.papeis dt span{display:block;font-size:14px;color:var(--ink-2);margin-top:2px}
.papeis dd{font-size:19px;font-weight:600;letter-spacing:-.02em}
.papeis dd.vazio{font:600 25px/1 var(--hand);color:var(--mute);border-bottom:1.5px dotted var(--mute);padding-bottom:4px}
.mesa-hand{margin-top:22px;font-size:clamp(22px,1.9vw,26px);max-width:30ch}
@media (max-width:900px){.mesa{grid-template-columns:1fr}}
@media (max-width:480px){.papeis>div{grid-template-columns:1fr;gap:6px}}

/* ============ 03 EXPECTATIVAS ============ */
.expec{display:grid;grid-template-columns:1fr 1fr;gap:14px}
.ex-col{position:relative;border-radius:20px;padding:clamp(24px,3vw,40px)}
.ex-col.sim{background:var(--sheet);border:1px solid var(--rule)}
.ex-col.nao{background:var(--brown);color:var(--on-dark)}
.ex-col>.mono{font-size:10.5px;color:var(--wine)}
.ex-col.nao>.mono{color:var(--wine-lt)}
.ex-col h3{font-size:clamp(26px,2.6vw,34px);letter-spacing:-.04em;font-weight:600;margin:6px 0 18px;max-width:14ch;line-height:1.05}
.ex-col li{display:grid;grid-template-columns:24px 1fr;gap:12px;padding:14px 0;border-top:1px dashed var(--rule);font-size:17px;font-weight:500;line-height:1.35;letter-spacing:-.01em}
.ex-col.nao li{border-color:var(--rule-dark)}
.ex-col li small{display:block;color:var(--ink-2);font-size:14.5px;font-weight:400;margin-top:3px;letter-spacing:0}
.ex-col.nao li small{color:var(--on-dark-mute)}
.ex-col li svg{width:20px;height:20px;margin-top:2px;fill:none;stroke:var(--wine);stroke-width:2.6;stroke-linecap:round;stroke-linejoin:round}
.ex-col.nao li svg{stroke:var(--wine-lt)}
.ex-col .carimbo{position:absolute;top:clamp(20px,2.6vw,34px);right:clamp(20px,2.6vw,34px)}
.ex-col.nao .carimbo{color:var(--wine-lt)}
.curva{display:grid;grid-template-columns:1fr 1.1fr;gap:clamp(28px,5vw,72px);align-items:end;margin-top:clamp(56px,7vw,96px);padding-top:clamp(40px,5vw,64px);border-top:1px solid var(--rule)}
.curva .lead{margin-top:16px}
.degraus{display:grid;grid-template-columns:repeat(3,1fr);gap:10px;align-items:end;height:clamp(220px,24vw,300px)}
.degrau{height:var(--h);background:var(--card);border:1px solid var(--rule);border-radius:14px 14px 4px 4px;padding:16px;display:flex;flex-direction:column;gap:4px;transform-origin:50% 100%;transition:transform 1.1s var(--ease) var(--d,0s)}
.degrau .mono{font-size:10px;color:var(--mute)}
.degrau b{font-size:clamp(20px,2vw,27px);letter-spacing:-.035em;font-weight:600}
.degrau small{font-size:13.5px;color:var(--ink-2);line-height:1.35}
.degrau.forte{background:var(--wine);border-color:var(--wine);color:#F6F1EA}
.degrau.forte .mono,.degrau.forte small{color:rgba(246,241,234,.75)}
.curva:not(.on) .degrau{transform:scaleY(.08)}
@media (max-width:860px){.expec,.curva{grid-template-columns:1fr}}
@media (max-width:480px){.degrau small{display:none}.ex-col .carimbo{position:static;margin-top:16px}}

/* ============ 04 CRONOGRAMA (ajustes sobre os 90 dias) ============ */
.sem.aqui{outline:2px solid var(--wine);outline-offset:3px}
.sem.aqui::after{content:"hoje";position:absolute;left:50%;bottom:calc(100% + 8px);transform:translateX(-50%);font:600 19px/1 var(--hand);color:var(--wine);letter-spacing:0;text-transform:none}
.semanas{margin-top:clamp(44px,5vw,60px)}
.fase .entregas{display:flex;flex-wrap:wrap;gap:6px;margin-top:16px}
.fase .entregas li{font:500 10px/1 var(--mono);letter-spacing:.08em;text-transform:uppercase;color:var(--ink-2);border:1px solid var(--rule);border-radius:999px;padding:7px 10px 6px;background:var(--card)}
.fase .marco{display:inline-flex;gap:9px;align-items:center;margin-top:16px;font-size:15.5px;font-weight:600;color:var(--wine);max-width:none}
.fase .marco::before{content:"";width:13px;height:13px;flex:none;background:currentColor;-webkit-mask:var(--estrela) center/contain no-repeat;mask:var(--estrela) center/contain no-repeat}

/* ============ 05 PITCH DE ELEVADOR ============ */
.pitch{display:grid;grid-template-columns:1fr minmax(300px,.85fr);gap:clamp(36px,6vw,96px);align-items:center}
.pitch .lead{margin-top:22px}
.pitch-qs{margin-top:30px;border-top:1px solid var(--rule-dark)}
.pitch-qs li{display:flex;gap:16px;padding:15px 0;border-bottom:1px solid var(--rule-dark);font-size:clamp(18px,1.6vw,22px);letter-spacing:-.02em;font-weight:500}
.pitch-qs span{font:500 11px var(--mono);color:var(--wine-lt);padding-top:7px;letter-spacing:.1em}
.pitch-hand{margin-top:26px;max-width:28ch}
.elev{position:relative;background:var(--brown-2);border:1px solid var(--rule-dark);border-radius:22px;padding:clamp(18px,2.4vw,28px);display:grid;grid-template-columns:1fr 54px;gap:18px;box-shadow:0 40px 80px -40px rgba(0,0,0,.6)}
.visor{background:#150A09;border:1px solid rgba(0,0,0,.45);border-radius:14px;padding:18px 20px 16px;display:flex;flex-direction:column;gap:10px}
.visor-top,.visor-pe{display:flex;justify-content:space-between;align-items:center;font-size:10px;color:var(--on-dark-mute)}
.visor-andar{display:flex;align-items:center;gap:.12em;font:600 clamp(92px,11vw,150px)/.9 var(--mono);color:var(--wine-lt);letter-spacing:-.05em;text-shadow:0 0 26px rgba(201,87,94,.55);min-height:1em}
.visor-andar svg{width:.3em;height:.3em;fill:currentColor;opacity:.2;transition:opacity .3s}
.elev.subindo .visor-andar svg{opacity:1;animation:pisca 1s ease-in-out infinite}
.elev.chegou .visor-andar b{animation:pisca .45s ease-in-out 5}
.visor-pe b{font:500 24px var(--mono);color:var(--on-dark);letter-spacing:.02em}
.poco{position:relative;display:flex;flex-direction:column-reverse;justify-content:space-between;padding:2px 0 2px 16px;border-left:1px dashed var(--rule-dark);font:500 9.5px/1 var(--mono);color:rgba(163,145,136,.55)}
.poco span{transition:color .3s}
.poco span.on{color:var(--wine-lt)}
.cabine{position:absolute;left:-6px;bottom:calc(var(--p,0) * (100% - 11px));width:11px;height:11px;border-radius:3px;background:var(--wine-lt);box-shadow:0 0 14px rgba(201,87,94,.9)}
.elev-btns{grid-column:1/-1;display:flex;gap:8px;flex-wrap:wrap}
.elev-btns button{border:1px solid var(--rule-dark);background:transparent;color:var(--on-dark);border-radius:999px;padding:13px 18px 12px;font:500 11px/1 var(--mono);letter-spacing:.12em;text-transform:uppercase;cursor:pointer;transition:background .2s,opacity .2s}
.elev-btns button:hover{background:rgba(255,255,255,.07)}
.elev-btns .pri{background:var(--wine);border-color:var(--wine)}
.elev-btns .pri:hover{background:var(--wine-h)}
.elev-btns button:disabled{opacity:.4;cursor:default}
.ding{position:absolute;right:-8px;top:-22px;font-size:30px;transform:rotate(-6deg);background:var(--note);color:var(--ink)!important;padding:8px 14px 6px;box-shadow:0 14px 26px -16px rgba(0,0,0,.6)}
@media (max-width:860px){.pitch{grid-template-columns:1fr}.ding{right:8px}}

/* ============ Cadernos (perguntas que vão sendo marcadas ao vivo) ============ */
.caderno{position:relative;background:var(--sheet);border:1px solid var(--rule);border-radius:4px;box-shadow:0 24px 50px -30px rgba(42,21,18,.45)}
.caderno::before{content:"";position:absolute;top:0;bottom:0;left:clamp(40px,4.4vw,58px);width:1.5px;background:rgba(201,87,94,.32);pointer-events:none}
.cad-top{display:flex;justify-content:space-between;gap:12px;flex-wrap:wrap;padding:16px 22px 15px clamp(56px,6vw,76px);border-bottom:1px solid var(--rule);font-size:10.5px;color:var(--ink-2)}
.cad-top b{color:var(--wine);font-weight:600}
.cad-lista{display:grid;grid-template-columns:1fr 1fr;column-gap:30px;padding:4px 22px 6px clamp(56px,6vw,76px)}
.caderno.uma .cad-lista{grid-template-columns:1fr}
.cad-item{all:unset;box-sizing:border-box;cursor:pointer;width:100%;display:grid;grid-template-columns:30px minmax(0,1fr) 28px;gap:10px;align-items:start;padding:16px 0;border-bottom:1px dashed var(--rule)}
.cad-item:focus-visible{outline:2px solid var(--wine);outline-offset:2px;border-radius:4px}
.cad-n{font:500 11px/1.9 var(--mono);color:var(--mute)}
.cad-q b{display:block;font-size:17px;font-weight:600;letter-spacing:-.02em;line-height:1.25}
.cad-q span{display:block;color:var(--ink-2);font-size:14.5px;line-height:1.42;margin-top:3px}
.cad-ok{position:relative;width:24px;height:24px;margin-top:2px;border:1.5px solid var(--rule);border-radius:50%;transition:border-color .3s}
.cad-ok svg{position:absolute;left:-3px;top:-6px;width:32px;height:32px;fill:none;stroke:var(--wine);stroke-width:3;stroke-linecap:round;stroke-linejoin:round;overflow:visible}
.cad-ok path{stroke-dasharray:1 2;stroke-dashoffset:1.02;transition:stroke-dashoffset .45s var(--ease)}
.ok .cad-ok{border-color:var(--wine)}
.ok .cad-ok path{stroke-dashoffset:0}
.ok .cad-q{opacity:.55}
.cad-item:hover .cad-ok{border-color:var(--wine)}
.cad-pe{padding:12px 22px 18px clamp(56px,6vw,76px);font-size:10px;color:var(--mute)}
@media (max-width:760px){.cad-lista{grid-template-columns:1fr}}

/* ============ 07 OS NÚMEROS ============ */
.calc{display:grid;grid-template-columns:minmax(0,.95fr) minmax(0,1.05fr);gap:14px}
.calc-in{background:var(--card);border:1px solid var(--rule);border-radius:20px;padding:clamp(22px,2.6vw,34px)}
.calc-in>.mono,.calc-out>.mono{font-size:10.5px;color:var(--wine)}
.calc-out>.mono{color:var(--wine-lt)}
.campo{display:grid;grid-template-columns:minmax(0,1fr) auto;gap:6px 16px;align-items:center;padding:15px 0;border-bottom:1px dashed var(--rule)}
.campo:last-child{border-bottom:0}
.campo label{font-size:16px;font-weight:500;letter-spacing:-.01em}
.campo small{grid-column:1/-1;color:var(--mute);font-size:13px;line-height:1.35}
.ent{display:flex;align-items:center;gap:6px;border:1px solid var(--rule);background:var(--sheet);border-radius:10px;padding:0 12px;font:500 13px var(--mono);color:var(--mute);transition:border-color .2s,box-shadow .2s}
.ent:focus-within{border-color:var(--wine);box-shadow:0 0 0 3px var(--wine-tint)}
.ent i{font-style:normal}
.ent input{all:unset;width:7.5ch;text-align:right;padding:11px 0;font:600 17px var(--mono);color:var(--ink)}
.calc-out{position:relative;background:var(--brown);color:var(--on-dark);border-radius:20px;padding:clamp(22px,2.6vw,34px);display:flex;flex-direction:column}
.funil{display:flex;flex-direction:column;gap:7px;margin:18px 0 10px}
.funil li{width:var(--w);margin:0 auto;background:var(--c);border-radius:10px;padding:13px 18px;display:flex;justify-content:space-between;align-items:baseline;gap:12px}
.funil span{font:500 10.5px var(--mono);letter-spacing:.1em;text-transform:uppercase;color:rgba(246,241,234,.72)}
.funil b{font-size:clamp(22px,2.2vw,30px);letter-spacing:-.04em;font-weight:700;color:#F6F1EA;font-variant-numeric:tabular-nums}
.calc-hand{align-self:center;font-size:24px;color:var(--wine-lt)!important}
.verba-out{margin-top:auto;border-top:1px solid var(--rule-dark);padding-top:18px;display:grid;gap:8px}
.verba-out .mono{font-size:10.5px;color:var(--on-dark-mute)}
.verba-out b{display:block;font-size:clamp(40px,4.6vw,62px);letter-spacing:-.05em;font-weight:700;line-height:.92;font-variant-numeric:tabular-nums}
.verba-out p{color:var(--on-dark-mute);font-size:15px;line-height:1.45;max-width:46ch}
.calc-out .carimbo{position:absolute;top:22px;right:22px;color:var(--wine-lt)}
.num-pede{display:grid;grid-template-columns:minmax(0,.8fr) minmax(0,1.2fr);gap:clamp(28px,5vw,64px);align-items:start;margin-top:clamp(56px,7vw,96px)}
.num-pede .lead{margin-top:16px}
@media (max-width:900px){.calc,.num-pede{grid-template-columns:1fr}}
@media (max-width:420px){.funil li{width:100%!important}}

/* ============ 08 COMERCIAL ============ */
.escada{display:grid;grid-template-columns:repeat(4,1fr);border:1px solid var(--rule);border-radius:20px;background:var(--card)}
.degr{position:relative;padding:26px clamp(18px,2vw,28px) 30px;display:flex;flex-direction:column;gap:10px;min-height:230px}
.degr+.degr{border-left:1px solid var(--rule)}
.degr+.degr::before{content:"";position:absolute;z-index:1;left:-9px;top:36px;width:16px;height:16px;background:var(--card);border-top:1px solid var(--rule);border-right:1px solid var(--rule);transform:rotate(45deg)}
.degr:first-child{border-radius:20px 0 0 20px}
.degr.venda{background:var(--wine);color:#F6F1EA;border-radius:0 20px 20px 0}
.degr .mono{font-size:10.5px;color:var(--mute)}
.degr h3{font-size:clamp(32px,3.2vw,46px);letter-spacing:-.05em;font-weight:700;line-height:1}
.degr p{color:var(--ink-2);font-size:15.5px;line-height:1.45}
.degr.venda .mono,.degr.venda p{color:rgba(246,241,234,.78)}
.escada.rv .degr{transition:opacity .7s var(--ease),transform .7s var(--ease)}
.escada.rv:not(.on) .degr{opacity:0;transform:translateY(18px)}
.escada.rv .degr:nth-child(2){transition-delay:.12s}.escada.rv .degr:nth-child(3){transition-delay:.24s}.escada.rv .degr:nth-child(4){transition-delay:.36s}
.escada-hand{display:flex;align-items:flex-start;gap:10px;margin:22px 0 0 clamp(0px,4vw,60px);max-width:44ch}
.escada-hand svg{width:54px;height:44px;flex:none;transform:rotate(180deg) scaleX(-1)}
.com-grid{display:grid;grid-template-columns:minmax(0,1.35fr) minmax(0,1fr);gap:clamp(28px,4vw,56px);align-items:start;margin-top:clamp(48px,6vw,80px)}
.notas{display:flex;flex-direction:column;gap:26px;padding-top:12px}
.nota{position:relative;background:var(--note);padding:28px 24px 22px;box-shadow:0 16px 30px -20px rgba(42,21,18,.55);transform:rotate(var(--r,0deg))}
.nota.rv{transform:translateY(30px) rotate(calc(var(--r,0deg) * 3))}
.nota.rv.on{transform:rotate(var(--r,0deg))}
.nota .mono{font-size:10.5px;color:var(--wine);display:block;margin-bottom:8px}
.nota .hand{font-size:clamp(23px,2vw,27px);line-height:1.08}
@media (max-width:900px){.escada{grid-template-columns:1fr 1fr}.degr:nth-child(3){border-left:0}.degr:nth-child(n+3){border-top:1px solid var(--rule)}.degr:nth-child(3)::before{display:none}.degr:first-child{border-radius:20px 0 0 0}.degr.venda{border-radius:0 0 20px 0}.com-grid{grid-template-columns:1fr}}
@media (max-width:560px){.escada{grid-template-columns:1fr}.degr+.degr{border-left:0;border-top:1px solid var(--rule)}.degr+.degr::before{display:none}.degr{min-height:0}.degr:first-child{border-radius:20px 20px 0 0}.degr.venda{border-radius:0 0 20px 20px}}

/* ============ 09 PÚBLICO ============ */
.pub{display:grid;grid-template-columns:minmax(0,.78fr) minmax(0,1.22fr);gap:clamp(28px,4vw,56px);align-items:start}
.persona{position:relative;background:var(--sheet);border:1px solid var(--rule);border-radius:14px;padding:26px 22px 30px;box-shadow:0 26px 50px -30px rgba(42,21,18,.5);transform:rotate(var(--r,0deg))}
.persona.rv{transform:translateY(40px) rotate(calc(var(--r,0deg) * 2.5))}
.persona.rv.on{transform:rotate(var(--r,0deg))}
.persona-top{display:flex;gap:16px;align-items:center;padding-bottom:18px;border-bottom:1px solid var(--rule)}
.avatar{width:78px;height:78px;border-radius:50%;background:var(--paper-2);border:1.5px dashed var(--mute);display:grid;place-items:center;flex:none;overflow:hidden}
.avatar svg{width:52px;height:52px;fill:var(--mute);margin-top:14px}
.persona-top .mono{font-size:10.5px;color:var(--wine)}
.persona-top .hand{font-size:28px;color:var(--ink-2)}
.persona dl>div{display:grid;grid-template-columns:104px 1fr;gap:12px;padding:13px 0 9px;border-bottom:1px dashed var(--rule);align-items:end}
.persona dt{font:500 10px/1.3 var(--mono);letter-spacing:.12em;text-transform:uppercase;color:var(--mute)}
.persona dd{height:20px;border-bottom:1.5px dotted rgba(30,20,18,.28)}
.persona .carimbo{position:absolute;right:18px;bottom:-18px;background:var(--sheet)}
@media (max-width:900px){.pub{grid-template-columns:1fr}.persona{max-width:460px}}
@media (max-width:560px){.persona{--r:-.6deg!important;margin:0 6px}.persona .carimbo{right:26px}}

/* ============ 10 CONCORRÊNCIA ============ */
.conc{display:grid;grid-template-columns:1fr 1fr;gap:clamp(28px,5vw,72px);align-items:start}
.bench li{display:grid;grid-template-columns:58px 1fr;gap:12px;padding:22px 0;border-top:1px solid var(--rule)}
.bench li:last-child{border-bottom:1px solid var(--rule)}
.bench .n{font-weight:700;font-size:30px;line-height:1;letter-spacing:-.05em;color:var(--wine)}
.bench p{font-size:clamp(19px,1.75vw,24px);letter-spacing:-.025em;line-height:1.28;font-weight:500}
.swot-box>.eyebrow{margin-bottom:16px}
.swot{display:grid;grid-template-columns:1fr 1fr;gap:10px}
.sw{border-radius:18px;padding:20px 20px 22px;min-height:clamp(170px,16vw,210px);display:flex;flex-direction:column;gap:6px;background:var(--card);border:1px solid var(--rule)}
.sw .letra{font-weight:800;font-size:clamp(52px,5vw,70px);line-height:.85;letter-spacing:-.05em;color:var(--wine)}
.sw h3{font-size:19px;font-weight:600;letter-spacing:-.02em;margin-top:auto}
.sw p{font-size:14.5px;color:var(--ink-2);line-height:1.42}
.sw.esc{background:var(--brown);border-color:var(--brown);color:var(--on-dark)}
.sw.esc .letra{color:var(--wine-lt)}
.sw.esc p{color:var(--on-dark-mute)}
.swot.rv .sw{transition:transform .8s var(--ease),opacity .8s}
.swot.rv:not(.on) .sw{opacity:0;transform:scale(.92)}
.swot.rv .sw:nth-child(2){transition-delay:.1s}.swot.rv .sw:nth-child(3){transition-delay:.2s}.swot.rv .sw:nth-child(4){transition-delay:.3s}
.swot-pe{display:flex;justify-content:space-between;gap:12px;flex-wrap:wrap;margin-top:12px;font-size:10px;color:var(--mute)}
.conc-hand{display:flex;align-items:flex-start;gap:10px;margin-top:26px}
.conc-hand svg{width:54px;height:44px;flex:none;transform:rotate(200deg)}
@media (max-width:900px){.conc{grid-template-columns:1fr}}

/* ============ 11 MARCA E MATERIAIS ============ */
.marca-grid{display:grid;grid-template-columns:minmax(0,1fr) minmax(0,1.1fr);gap:clamp(36px,6vw,96px);align-items:center}
.marca-grid .lead{margin-top:20px}
.marca-hand{display:flex;align-items:flex-end;gap:10px;margin-top:30px}
.marca-hand svg{width:60px;height:40px;flex:none}
.pasta-aba{display:inline-flex;align-items:center;gap:10px;background:#D8C7A4;border-radius:12px 12px 0 0;padding:13px 18px 10px;font:500 10.5px/1 var(--mono);letter-spacing:.12em;text-transform:uppercase;color:var(--brown)}
.pasta-aba .estrela-i{color:var(--wine)}
.pasta-corpo{background:#E2D3B3;border-radius:0 18px 18px 18px;padding:12px;box-shadow:0 30px 60px -34px rgba(42,21,18,.6)}
.arq{display:grid;grid-template-columns:30px minmax(0,1fr) auto;gap:14px;align-items:center;background:var(--sheet);border-radius:10px;padding:13px 16px;border:1px solid rgba(42,21,18,.07)}
.arq+.arq{margin-top:6px}
.arq svg{width:24px;height:30px}
.arq b{font-size:16px;font-weight:600;letter-spacing:-.02em;display:block}
.arq small{display:block;color:var(--ink-2);font-size:13.5px;line-height:1.35;margin-top:1px}
.arq .ext{font:500 9.5px/1 var(--mono);letter-spacing:.06em;color:var(--wine);border:1px solid currentColor;border-radius:4px;padding:5px 6px 4px;white-space:nowrap}
.arq.rv{transform:translateX(26px)}
.arq.rv.on{transform:none}
@media (max-width:900px){.marca-grid{grid-template-columns:1fr}}
@media (max-width:420px){.arq .ext{display:none}.arq{grid-template-columns:30px 1fr}}

/* ============ 12 ACESSOS ============ */
.ac-topo{position:relative;display:grid;grid-template-columns:auto 1fr auto;gap:clamp(18px,3vw,40px);align-items:center;background:var(--card);border:1px solid var(--rule);border-radius:20px;padding:clamp(18px,2.4vw,28px) clamp(20px,2.6vw,34px);margin-bottom:14px}
.anel{position:relative;width:104px;height:104px}
.anel svg{width:100%;height:100%;transform:rotate(-90deg)}
.anel circle{fill:none;stroke-width:8}
.anel .base{stroke:var(--rule-2)}
.anel .val{stroke:var(--wine);stroke-linecap:round;stroke-dasharray:1 1;stroke-dashoffset:1;transition:stroke-dashoffset .7s var(--ease)}
.anel b{position:absolute;inset:0;display:grid;place-items:center;font-weight:700;font-size:23px;letter-spacing:-.04em;font-variant-numeric:tabular-nums}
.ac-email{display:flex;flex-direction:column;align-items:flex-start;gap:8px;min-width:0}
.ac-email>.mono{font-size:10.5px;color:var(--ink-2)}
.ac-email small{color:var(--ink-2);font-size:14px}
.copiar{display:inline-flex;align-items:center;gap:14px;max-width:100%;border:1.5px dashed var(--wine);border-radius:10px;padding:11px 14px;background:var(--sheet);cursor:pointer;font:600 clamp(14px,1.4vw,17px) var(--mono);color:var(--ink);text-align:left}
.copiar>span:first-child{overflow-wrap:anywhere}
.copiar .mono{font-size:10px;color:var(--wine);white-space:nowrap}
.copiar:hover{background:var(--wine-tint)}
.ac-topo .carimbo{opacity:0;transform:rotate(-16deg) scale(1.7);transition:transform .55s cubic-bezier(.5,1.8,.5,1),opacity .3s}
.ac-topo.tudo .carimbo{opacity:.9;transform:rotate(-7deg)}
.ac-grupos{display:grid;grid-template-columns:repeat(3,1fr);gap:14px;align-items:start}
.ac-grupo{background:var(--sheet);border:1px solid var(--rule);border-radius:20px;padding:6px 20px 8px}
.ac-grupo>.mono{display:block;padding:16px 0 12px;font-size:10.5px;color:var(--wine);border-bottom:1px solid var(--rule)}
.ac-item+.ac-item{border-top:1px dashed var(--rule)}
.ac-linha{display:grid;grid-template-columns:26px 1fr;gap:12px;align-items:start;padding:15px 0 6px}
.ac-chk{all:unset;box-sizing:border-box;cursor:pointer;width:24px;height:24px;border:1.5px solid var(--mute);border-radius:7px;display:grid;place-items:center;transition:background .2s,border-color .2s}
.ac-chk:hover{border-color:var(--wine)}
.ac-chk:focus-visible{outline:2px solid var(--wine);outline-offset:2px}
.ac-chk svg{width:15px;height:15px;fill:none;stroke:#F6F1EA;stroke-width:2.6;stroke-linecap:round;stroke-linejoin:round;opacity:0;transform:scale(.5);transition:all .25s var(--ease)}
.ac-item.ok .ac-chk{background:var(--wine);border-color:var(--wine)}
.ac-item.ok .ac-chk svg{opacity:1;transform:none}
.ac-linha b{font-size:16px;font-weight:600;letter-spacing:-.015em;line-height:1.3;padding-top:2px}
.ac-item.ok .ac-linha b{color:var(--ink-2)}
.ac-item details{padding:0 0 13px 38px}
.ac-item summary{cursor:pointer;display:inline-block;font:500 10px var(--mono);letter-spacing:.12em;text-transform:uppercase;color:var(--mute);list-style:none}
.ac-item summary::-webkit-details-marker{display:none}
.ac-item summary::after{content:" +"}
.ac-item details[open] summary::after{content:" ×"}
.ac-item summary:hover{color:var(--wine)}
.ac-item details p{font-size:14px;color:var(--ink-2);line-height:1.5;margin-top:8px}
.ac-pe{margin-top:16px;font-size:10px;color:var(--mute);text-align:center}
@media (max-width:1040px){.ac-grupos{grid-template-columns:1fr 1fr}}
@media (max-width:680px){.ac-grupos{grid-template-columns:1fr}.ac-topo{grid-template-columns:auto 1fr}.ac-topo .carimbo{position:absolute;right:14px;top:-14px;background:var(--card)}.anel{width:84px;height:84px}}

/* ============ 13 O RITMO ============ */
.ritmo-grid{display:grid;grid-template-columns:minmax(0,1.1fr) minmax(0,.9fr);gap:clamp(28px,5vw,64px);align-items:start}
.rituais li{display:grid;grid-template-columns:150px 1fr;gap:18px;padding:19px 12px;border-top:1px solid var(--rule);transition:background .2s;outline:0}
.rituais li:last-child{border-bottom:1px solid var(--rule)}
.rituais li.ativo{background:var(--wine-tint)}
.rituais .freq{display:flex;gap:9px;align-items:flex-start;font:500 10.5px/1.5 var(--mono);letter-spacing:.12em;text-transform:uppercase;color:var(--wine)}
.rituais .freq i{width:10px;height:10px;border-radius:3px;background:var(--c);flex:none;margin-top:3px}
.rituais b{display:block;font-size:19px;font-weight:600;letter-spacing:-.025em}
.rituais p{color:var(--ink-2);font-size:15px;line-height:1.45;margin-top:2px}
.cal{position:sticky;top:calc(var(--hdr) + 32px);background:var(--sheet);border:1px solid var(--rule);border-radius:20px;padding:18px 18px 16px;box-shadow:0 24px 50px -34px rgba(42,21,18,.45)}
.cal-top{display:flex;justify-content:space-between;gap:10px;font-size:10px;color:var(--ink-2);padding:0 2px 14px}
.cal-top b{color:var(--wine);font-weight:600}
.cal-grade{display:grid;grid-template-columns:repeat(5,1fr);gap:6px}
.cal-dia{font:500 10px var(--mono);letter-spacing:.1em;text-transform:uppercase;color:var(--mute);text-align:center;padding-bottom:4px}
.cal-cel{aspect-ratio:1/1;border:1px solid var(--rule-2);border-radius:9px;padding:7px;display:flex;flex-direction:column;justify-content:space-between;font:500 10px var(--mono);color:var(--mute);background:var(--paper)}
.cal-cel .pts{display:flex;gap:4px;flex-wrap:wrap}
.cal-cel .pts i{width:9px;height:9px;border-radius:3px;background:var(--c);transition:transform .25s,opacity .25s}
.cal.foco .pts i{opacity:.14}
.cal.foco .pts i.on{opacity:1;transform:scale(1.4)}
.cal-pe{margin-top:14px;font-size:10px;color:var(--ink-2);display:flex;align-items:center;gap:8px}
.cal-pe::before{content:"";width:11px;height:11px;background:var(--wine);-webkit-mask:var(--estrela) center/contain no-repeat;mask:var(--estrela) center/contain no-repeat}
@media (max-width:900px){.ritmo-grid{grid-template-columns:1fr}.cal{position:static;max-width:440px}}
@media (max-width:480px){.rituais li{grid-template-columns:1fr;gap:6px}}

/* ============ 14 PRÓXIMOS PASSOS (ajustes) ============ */
.passo.feito{background:var(--wine);border-color:var(--wine);color:#F6F1EA}
.passo.feito .mono,.passo.feito p{color:rgba(246,241,234,.78)}
.passo.feito b::after{content:" ✓"}

</style>
</head>
<body>

<!-- Estrela da marca (o "detalhezinho"), reutilizada com <use> -->
<svg width="0" height="0" style="position:absolute" aria-hidden="true">
  <symbol id="estrela" viewBox="0 0 35 35"><path d="M17.4999 17.5L14.5927 31.432C14.2057 33.2727 15.6121 35 17.4999 35C19.3783 35 20.7847 33.2727 20.4072 31.432L17.4999 17.5Z"/><path d="M17.5 17.5L25.2967 29.4026C26.3255 30.979 28.5437 31.2055 29.8746 29.8746C31.2055 28.5437 30.979 26.3255 29.4026 25.2967L17.5 17.5Z"/><path d="M17.5 17.501L31.432 20.4083C33.2727 20.7953 35 19.3888 35 17.501C35 15.6227 33.2727 14.2162 31.432 14.5938L17.5 17.501Z"/><path d="M17.5 17.4995L29.4026 9.70287C30.979 8.67401 31.2055 6.45583 29.8746 5.12493C28.5437 3.79402 26.3255 4.02056 25.2967 5.59688L17.5 17.4995Z"/><path d="M17.5001 17.5L20.4073 3.56796C20.7943 1.72735 19.3879 0 17.5001 0C15.6217 0 14.2153 1.72735 14.5928 3.56796L17.5001 17.5Z"/><path d="M17.4999 17.4995L9.70323 5.59688C8.67438 4.02056 6.4562 3.79402 5.12529 5.12493C3.79439 6.45583 4.02092 8.67401 5.59725 9.70287L17.4999 17.4995Z"/><path d="M17.5 17.5004L3.56796 14.5932C1.72735 14.2062 0 15.6126 0 17.5004C0 19.3788 1.72735 20.7852 3.56796 20.4077L17.5 17.5004Z"/><path d="M17.4999 17.5L5.59725 25.2967C4.02092 26.3255 3.79439 28.5437 5.12529 29.8746C6.4562 31.2055 8.67438 30.979 9.70323 29.4026L17.4999 17.5Z"/></symbol>
</svg>

<header class="hdr">
  <div class="wrap">
    <a class="hdr-logo" href="#inicio" aria-label="J.P.Growth, voltar ao início"><svg class="lg-icone" viewBox="0 0 159 154" aria-hidden="true"><g>
<path d="M36.79 85.07C35.15 81.62 31.53 79.82 27.92 79.82C26.11 79.82 24.47 80.14 22.83 81.13L21.84 79.82C23.65 75.38 28.74 72.1 33.17 72.1C34.49 72.1 35.8 72.43 36.79 73.08V69.31C35.31 66.02 31.2 64.05 26.93 64.05C22.66 64.05 18.72 65.86 16.92 69.96L15.93 68.65C17.08 57.97 25.46 52.06 33.01 52.06C34.32 52.06 35.64 52.23 36.79 52.55V24.96L32.52 27.59L31.2 25.62C43.69 18.07 56.33 10.02 68.65 0L70.46 2.13C65.53 6.41 64.05 13.63 64.05 21.02V110.36C64.05 117.1 58.79 122.52 53.54 126.13L37.61 137.13C35.97 138.28 34.82 139.43 31.7 141.24C24.8 139.6 17.08 131.71 10.84 131.71C7.06 131.71 3.28 134.18 3.28 138.45C3.28 141.73 5.91 143.87 9.2 143.87C11.5 143.87 13.63 142.22 14.94 139.92L17.24 142.06C15.44 144.69 12.15 147.15 8.54 147.15C4.11 147.15 0 143.04 0 138.28C0 133.52 3.61 130.4 6.08 128.1L10.51 124.16C12.48 122.35 17.74 118.25 25.95 118.25C29.4 118.25 33.17 119.07 36.79 120.54V85.07ZM36.95 14.45C35.31 15.6 33.17 16.42 31.37 17.08C26.44 16.59 21.68 14.45 16.59 14.45C13.3 14.45 8.21 17.08 8.21 21.19C8.21 23.81 10.18 26.28 13.3 26.28C15.44 26.28 17.08 24.96 17.9 22.83L20.36 24.47C19.05 27.1 16.26 29.23 12.97 29.23C9.03 29.23 5.09 25.95 5.09 21.68C5.09 17.41 8.87 14.29 12.15 11.17L18.23 5.42C21.51 2.3 25.78 0 30.87 0C36.29 0 41.22 3.12 46.81 3.12C48.45 3.12 50.91 2.46 52.06 1.81L53.21 0.99L54.52 3.29L36.95 14.45ZM46.81 29.89C46.81 24.47 49.1 19.38 52.39 14.78C48.12 18.07 43.69 20.86 39.42 23.49V121.7C42.37 123.17 45 124.98 46.81 127.28V29.89Z" fill="currentColor"/>
<path d="M75.38 25.95C75.38 18.72 72.09 14.95 67 14.95C64.05 14.95 60.6 16.26 57.15 18.89L55.51 16.75C62.4 9.03 71.11 3.94 79.48 3.94C86.71 3.94 92.46 8.21 92.46 18.89V24.96L122.02 0C131.22 5.09 157.99 11.83 158.81 52.55C158.81 95.42 125.63 107.08 107.57 119.07C104.12 113.81 98.7 110.2 92.62 109.05V123.17C92.62 126.79 92.95 130.73 95.42 135.33L94.59 136.48C86.55 140.25 80.14 145.67 74.56 153.72L72.75 153.23C74.72 146.17 75.38 137.95 75.38 129.74V107.24C69.96 107.24 64.05 110.69 60.93 117.26L59.45 116.11C60.76 107.24 66.84 99.69 75.38 96.4V73.25C73.74 69.8 70.12 67.99 66.67 67.99C64.87 67.99 63.06 68.32 61.58 69.31L60.43 67.99C62.24 63.56 67.33 60.27 71.77 60.27C73.08 60.27 74.39 60.6 75.38 61.26V57.48C74.06 54.52 70.94 53.21 67.33 53.21C63.23 53.21 58.63 55.02 55.67 58.14L54.52 56.82C57.31 48.28 64.38 43.19 71.27 43.19C72.75 43.19 74.06 43.36 75.38 43.69V25.95ZM92.62 28.9V95.42C95.42 95.42 98.04 95.75 100.83 96.4V21.68L92.62 28.9ZM103.46 56.99C111.34 50.42 127.44 43.03 138.61 38.92C132.04 20.69 117.09 16.59 108.55 15.6L103.46 20.04V56.99ZM139.43 41.55C128.26 45.49 111.18 53.54 103.46 59.78V73.25C113.81 66.84 130.72 60.77 141.73 57.97C141.56 51.57 140.74 46.15 139.43 41.55ZM141.73 61.09C130.56 63.56 113.64 69.63 103.46 76.2V96.9C109.7 98.37 113.97 101.82 119.72 107.24C134.34 97.55 141.4 82.12 141.73 61.09Z" fill="currentColor"/>
</g></svg><svg class="lg-texto" viewBox="0 0 358 66" aria-hidden="true"><g>
<path d="M8.93 65.05C6.20333 65.05 4.03333 64.3033 2.42 62.81C0.806667 61.3167 0 59.5067 0 57.38C0 55.5467 0.52 54.1567 1.56 53.21C2.60667 52.27 3.77333 51.8 5.06 51.8C6.4 51.8 7.51667 52.26 8.41 53.18C9.30333 54.0933 9.75 55.1967 9.75 56.49C9.75 57.53 9.52667 58.3867 9.08 59.06C8.63333 59.7267 8.41 60.4067 8.41 61.1C8.41 61.6 8.58333 61.9733 8.93 62.22C9.28 62.47 9.7 62.59 10.2 62.59C11.0933 62.59 11.9233 62.17 12.69 61.33C13.4567 60.4834 14.0767 58.98 14.55 56.82C15.0233 54.6667 15.26 51.63 15.26 47.71V0.890015H25.23V47.71C25.23 50.0433 24.7833 52.25 23.89 54.33C22.9967 56.4167 21.78 58.2633 20.24 59.87C18.7067 61.4833 16.96 62.75 15 63.67C13.04 64.59 11.0167 65.05 8.93 65.05ZM5.58 2.75001V0.890015H31.93V2.75001H5.58Z" fill="currentColor"/>
<path d="M40.6502 57.9C39.1635 57.9 37.8869 57.3667 36.8202 56.3C35.7535 55.2334 35.2202 53.9567 35.2202 52.47C35.2202 50.9834 35.7535 49.7067 36.8202 48.64C37.8869 47.5734 39.1635 47.04 40.6502 47.04C42.1369 47.04 43.4135 47.5734 44.4802 48.64C45.5469 49.7067 46.0835 50.9834 46.0902 52.47C46.0969 53.9567 45.5602 55.2334 44.4802 56.3C43.4002 57.3667 42.1235 57.9 40.6502 57.9Z" fill="currentColor"/>
<path d="M70.9799 31.56V29.32H77.1599C80.5332 29.32 83.2599 28.96 85.3399 28.24C87.4199 27.52 88.9332 26.1567 89.8799 24.15C90.8265 22.1433 91.2999 19.2533 91.2999 15.48C91.2999 11.96 90.9132 9.28001 90.1399 7.44001C89.3732 5.60668 88.2199 4.36668 86.6799 3.72001C85.1465 3.07335 83.2132 2.75001 80.8799 2.75001H55.1299V0.890015H83.8599C87.4265 0.890015 90.6365 1.53668 93.4899 2.83001C96.3432 4.11668 98.6132 5.89001 100.3 8.15001C101.987 10.41 102.83 13.0033 102.83 15.93C102.83 19.0033 101.803 21.72 99.7499 24.08C97.6899 26.4333 94.7499 28.2667 90.9299 29.58C87.1032 30.9 82.5132 31.56 77.1599 31.56H70.9799ZM55.1299 57.01V55.15H82.9599V57.01H55.1299ZM63.3099 55.89V0.890015H73.2899V55.89H63.3099Z" fill="currentColor"/>
<path d="M98.44 57.9C96.9533 57.9 95.6733 57.3667 94.6 56.3C93.5267 55.2334 92.9967 53.9567 93.01 52.47C93.0233 50.9834 93.5533 49.7067 94.6 48.64C95.6467 47.5734 96.9267 47.04 98.44 47.04C99.9533 47.04 101.23 47.5734 102.27 48.64C103.31 49.7067 103.843 50.9834 103.87 52.47C103.897 53.9567 103.363 55.2334 102.27 56.3C101.177 57.3667 99.9 57.9 98.44 57.9Z" fill="currentColor"/>
<g>
<path d="M137.65 57.9C133.784 57.9 130.31 57.1067 127.23 55.52C124.15 53.9333 121.534 51.7867 119.38 49.08C117.227 46.3733 115.564 43.3233 114.39 39.93C113.217 36.5367 112.634 33.05 112.64 29.47C112.64 25.6033 113.3 21.8967 114.62 18.35C115.934 14.8033 117.757 11.65 120.09 8.89C122.417 6.13667 125.157 3.96667 128.31 2.38C131.464 0.793333 134.9 0 138.62 0C140.954 0 143.11 0.373333 145.09 1.12C147.077 1.86 148.987 3.02333 150.82 4.61L154.1 0.89H155.96V17.71H154.1C153.554 14.9367 152.684 12.37 151.49 10.01C150.304 7.65667 148.68 5.77 146.62 4.35C144.56 2.93667 141.894 2.23 138.62 2.23C136.534 2.23 134.637 2.62667 132.93 3.42C131.217 4.21333 129.727 5.61667 128.46 7.63C127.194 9.63667 126.227 12.44 125.56 16.04C124.887 19.64 124.55 24.24 124.55 29.84C124.55 35.0067 124.847 39.2633 125.44 42.61C126.04 45.9567 126.887 48.5733 127.98 50.46C129.067 52.3467 130.417 53.66 132.03 54.4C133.644 55.1467 135.444 55.52 137.43 55.52C140.65 55.52 143.167 54.74 144.98 53.18C146.794 51.6133 147.7 49.4167 147.7 46.59V35.95H158.79V37.73C158.79 41.95 157.81 45.56 155.85 48.56C153.89 51.5667 151.31 53.8733 148.11 55.48C144.91 57.0933 141.424 57.9 137.65 57.9ZM138.54 37.06V35.2H163.1V37.06H138.54Z" fill="currentColor"/>
<path d="M166.23 57.01V55.15H172.11V25.38H166.23V23.52H180.3V29.4H180.59C181.83 26.72 183.257 24.92 184.87 24C186.483 23.08 187.987 22.62 189.38 22.62C190.967 22.62 192.217 23.08 193.13 24C194.05 24.92 194.51 26.2233 194.51 27.91C194.51 29.45 194.05 30.58 193.13 31.3C192.217 32.0133 191.19 32.37 190.05 32.37C189.103 32.37 188.247 32.11 187.48 31.59C186.707 31.07 186.32 30.34 186.32 29.4C186.32 29.1 186.36 28.84 186.44 28.62C186.51 28.39 186.55 28.16 186.55 27.91C186.55 27.66 186.47 27.44 186.32 27.24C186.18 27.04 185.85 26.94 185.36 26.94C184.713 26.94 183.993 27.45 183.2 28.47C182.407 29.4833 181.723 30.8467 181.15 32.56C180.577 34.2733 180.293 36.17 180.3 38.25V55.15H186.99V57.01H166.23Z" fill="currentColor"/>
<path d="M216.32 57.9C213.887 57.9 211.617 57.4033 209.51 56.41C207.403 55.4167 205.543 54.09 203.93 52.43C202.317 50.77 201.063 48.8867 200.17 46.78C199.277 44.6733 198.83 42.5 198.83 40.26C198.83 38.02 199.277 35.85 200.17 33.75C201.063 31.65 202.317 29.7667 203.93 28.1C205.543 26.4333 207.403 25.1033 209.51 24.11C211.617 23.1167 213.887 22.62 216.32 22.62C218.753 22.62 221.023 23.1167 223.13 24.11C225.237 25.1033 227.097 26.4333 228.71 28.1C230.323 29.7667 231.577 31.65 232.47 33.75C233.363 35.85 233.81 38.02 233.81 40.26C233.81 42.5 233.363 44.6733 232.47 46.78C231.577 48.8867 230.323 50.77 228.71 52.43C227.097 54.09 225.237 55.4167 223.13 56.41C221.023 57.4033 218.753 57.9 216.32 57.9ZM216.32 55.67C218.2 55.67 219.713 55.2467 220.86 54.4C222 53.56 222.83 52.0367 223.35 49.83C223.87 47.6233 224.13 44.4333 224.13 40.26C224.13 36.0933 223.87 32.8933 223.35 30.66C222.83 28.4267 222 26.9033 220.86 26.09C219.713 25.27 218.2 24.86 216.32 24.86C214.433 24.86 212.92 25.27 211.78 26.09C210.633 26.9033 209.8 28.4267 209.28 30.66C208.76 32.8933 208.5 36.0933 208.5 40.26C208.5 44.4333 208.76 47.6233 209.28 49.83C209.8 52.0367 210.633 53.56 211.78 54.4C212.92 55.2467 214.433 55.67 216.32 55.67Z" fill="currentColor"/>
<path d="M251.22 57.9L239.76 25.38H235.15V23.52H253.16V25.38H248.92L255.46 45.4H255.76L263.5 23.52H266.33L274.22 45.4H274.52L281.14 25.38H275.63V23.52H289.1V25.38H283.75L272.51 57.9H270.35L262.24 35.05H261.94L253.38 57.9H251.22Z" fill="currentColor"/>
<path d="M301.68 57.98C299.1 57.98 297.177 57.4566 295.91 56.41C294.644 55.3633 294.01 53.8 294.01 51.72V25.45H287.99V23.59C289.724 23.4433 291.347 22.7633 292.86 21.55C294.374 20.33 295.764 18.7766 297.03 16.89C298.297 15.01 299.327 12.9533 300.12 10.72H302.2V23.59H310.76V25.45H302.2V51.2C302.2 53.4333 303.12 54.55 304.96 54.55C306 54.55 306.954 54.19 307.82 53.47C308.687 52.7566 309.594 51.5533 310.54 49.86L312.03 50.68C310.79 53.4133 309.374 55.3133 307.78 56.38C306.194 57.4466 304.16 57.98 301.68 57.98Z" fill="currentColor"/>
<path d="M315.82 2.75001V0.890015H329.89V2.75001H315.82ZM315.82 57.01V55.15H334.72V57.01H315.82ZM321.7 55.89V2.08001H329.89V55.89H321.7ZM343.8 55.89V30.74C343.8 28.8533 343.394 27.45 342.58 26.53C341.767 25.61 340.61 25.1533 339.11 25.16C337.424 25.16 335.874 25.8267 334.46 27.16C333.047 28.5 331.93 30.3233 331.11 32.63C330.297 34.9433 329.89 37.5634 329.89 40.49L328.4 29.7H330.18C331.274 27.66 332.737 25.97 334.57 24.63C336.41 23.29 338.794 22.62 341.72 22.62C344.747 22.62 347.214 23.4033 349.12 24.97C351.034 26.53 351.99 28.4533 351.99 30.74V55.89H343.8ZM338.15 57.01V55.15H357.05V57.01H338.15Z" fill="currentColor"/>
</g>
</g></svg></a>
    <div class="hdr-meta mono"><span>Onboarding · Reunião de início</span><span>Operação <b data-campo="empresa"></b></span></div>
    <nav class="hdr-nav" aria-label="Seções">
      <a href="#pauta">Pauta</a><a href="#cronograma">Cronograma</a><a href="#empresa">Empresa</a><a href="#comercial">Comercial</a><a href="#acessos">Acessos</a>
    </nav>
    <div class="hdr-conta mono"><b id="secNum">00</b><span id="secNome">Capa</span></div>
  </div>
  <div class="hdr-prog"><i id="prog"></i></div>
</header>

<main>

<!-- 00 · CAPA -->
<section class="sec hero" id="inicio" data-nome="Capa">
  <div class="wrap">
    <h1 class="sr">Onboarding: o dia 1 da operação</h1>
    <div class="hero-l1">
      <p class="eyebrow">Onboarding · <span data-campo="empresa"></span></p>
      <div class="display hero-h1" aria-hidden="true">Dia <span class="um">1<svg viewBox="0 0 100 100" preserveAspectRatio="none"><path pathLength="1" d="M62 6 C 26 0, 2 26, 6 56 C 10 88, 58 100, 84 82 C 104 66, 100 22, 70 8 C 58 3, 44 5, 34 11"/></svg></span></div>
    </div>
    <div class="hero-meio">
      <div class="hero-col esq">
        <p class="hero-lema">Hoje o sistema<br>começa a ser montado.</p>
        <i class="traco"></i>
        <p class="mono mini">Alinhar expectativas<br>Combinar o cronograma<br>Mergulhar no negócio</p>
        <svg class="selo-giro" viewBox="0 0 200 200" aria-hidden="true"><defs><path id="cg1" d="M100,100 m-76,0 a76,76 0 1,1 152,0 a76,76 0 1,1 -152,0"/></defs><text><textPath href="#cg1" textLength="474" lengthAdjust="spacing">ONBOARDING ✦ DIA 1 ✦ J.P.GROWTH ✦</textPath></text><use class="miolo" href="#estrela" x="80" y="80" width="40" height="40"/></svg>
      </div>
      <div class="hero-estrela" aria-hidden="true">
        <svg class="mira" viewBox="0 0 400 400" preserveAspectRatio="xMidYMid meet"><circle cx="200" cy="200" r="186" class="tr"/><circle cx="200" cy="200" r="138"/><circle cx="200" cy="200" r="70" class="tr"/><path d="M200 0V400M0 200H400" class="tr"/><path d="M200 8v14M200 378v14M8 200h14M378 200h14"/></svg>
        <div class="estrela-hero" id="estrelaHero"><svg viewBox="0 0 35 35"><use href="#estrela"/></svg></div>
      </div>
      <div class="hero-col dir">
        <p>Reunião de início da operação de marketing da <b data-campo="empresa"></b>.</p>
        <i class="traco"></i>
        <p class="mono mini">Com João Paulo B. Ferreira<br>e Pedro Selestrim</p>
      </div>
      <div class="nota-colada"><i class="fita"></i><p class="hand tinta">bem-vindos ao time, <span data-campo="empresa"></span> ✓</p></div>
    </div>
    <div class="hero-l3" aria-hidden="true">
      <div class="display h-pesado">Começa</div>
      <div class="serif h-italico">a operação.</div>
      <div class="mono hero-acoes">Pauta<br>Cronograma<br>Imersão<br>Acessos</div>
    </div>
    <div class="hero-rod mono">
      <span>Para <b data-campo="nome"></b> · <b data-campo="empresa"></b></span>
      <span data-campo="data"></span>
      <span>Reunião de início · cerca de <span class="pauta-dur">1h45</span></span>
      <span class="rolar"><i></i>Apresentação ao vivo</span>
    </div>
  </div>
</section>

<!-- 01 · A PAUTA DE HOJE -->
<section class="sec" id="pauta" data-nome="A pauta de hoje">
  <div class="wrap pad">
    <div class="cab">
      <div>
        <p class="eyebrow">A pauta de hoje</p>
        <h2 class="h2"><span class="pauta-dur">1h45</span> para conhecer <em>o negócio de vocês por dentro.</em></h2>
      </div>
      <p class="lead">A reunião de início é a mais importante do projeto. Tudo que sair daqui vira estratégia, campanha, criativo e página. Quanto mais sincera a conversa, melhor o plano.</p>
    </div>
    <div class="regua-box rv">
      <div class="regua" id="regua"></div>
      <div class="regua-esc mono"><span>Início</span><span>Fim · <span class="pauta-dur">1h45</span></span></div>
    </div>
    <ol class="pauta" id="pauta-lista"></ol>
    <p class="hand pauta-hand rv"><svg class="seta" viewBox="0 0 90 70" aria-hidden="true"><path pathLength="1" d="M84 62 C 60 64, 30 52, 14 14"/><path pathLength="1" d="M14 14 L 10 30 M14 14 L 27 23"/></svg>o relógio é com a gente. vocês só precisam falar</p>
  </div>
</section>

<!-- 02 · QUEM ESTÁ NA MESA -->
<section class="sec" id="quem" data-nome="Quem está na mesa">
  <div class="wrap pad">
    <div class="cab">
      <div>
        <p class="eyebrow">Apresentações · 5 min</p>
        <h2 class="h2">Quem está <em>na mesa.</em></h2>
      </div>
      <p class="lead">Uma operação de marketing anda na velocidade das decisões. Por isso cada função sai daqui hoje com um nome.</p>
    </div>
    <div class="mesa">
      <article class="mesa-card rv">
        <p class="mono">J.P.Growth</p>
        <h3 class="h3">Os sócios <em>dentro da operação.</em></h3>
        <div class="duo">
          <figure class="polaroid" style="--r:-2.5deg"><i class="fita"></i><img src="../fotos/socio-01.webp" alt="João Paulo B. Ferreira" loading="lazy" width="1086" height="1448"><figcaption class="hand tinta">João Paulo<small>estratégia &amp; números</small></figcaption></figure>
          <figure class="polaroid" style="--r:2deg"><i class="fita"></i><img src="../fotos/socio-02.webp" alt="Pedro Selestrim" loading="lazy" width="1086" height="1448"><figcaption class="hand tinta">Pedro<small>marca &amp; criativos</small></figcaption></figure>
        </div>
        <ul class="nossos">
          <li><b>João Paulo</b>plano, campanhas, verba e relatório.</li>
          <li><b>Pedro</b>marca, copy, criativos e páginas.</li>
        </ul>
      </article>
      <article class="mesa-card cli rv" style="--d:.12s">
        <p class="mono">Do lado da <span data-campo="empresa"></span></p>
        <h3 class="h3">Uma pessoa <em>por função.</em></h3>
        <dl class="papeis" id="papeis">
          <div data-papel="decisor"><dt><b>Decisor</b><span>Aprova estratégia, oferta e verba.</span></dt><dd></dd></div>
          <div data-papel="ponto_focal"><dt><b>Ponto focal</b><span>Fala com a gente no dia a dia.</span></dt><dd></dd></div>
          <div data-papel="aprova_criativos"><dt><b>Aprova os criativos</b><span>Dá o ok nas peças em até 48 horas.</span></dt><dd></dd></div>
          <div data-papel="atende_leads"><dt><b>Atende os contatos</b><span>Responde quem chega pelos anúncios.</span></dt><dd></dd></div>
          <div data-papel="financeiro"><dt><b>Financeiro</b><span>Paga a verba direto às plataformas.</span></dt><dd></dd></div>
        </dl>
        <p class="hand mesa-hand">pode ser a mesma pessoa em mais de uma função. só não pode ficar vazio</p>
      </article>
    </div>
  </div>
</section>

<!-- 03 · EXPECTATIVAS -->
<section class="sec" id="expectativas" data-nome="Expectativas">
  <div class="wrap pad">
    <div class="cab">
      <div>
        <p class="eyebrow">Alinhamento de expectativas · 10 min</p>
        <h2 class="h2">Combinado <em>não sai caro.</em></h2>
      </div>
      <p class="lead">A maioria das parcerias com agência acaba por expectativa desalinhada, não por falta de resultado. Então vamos deixar tudo escrito desde o primeiro dia.</p>
    </div>
    <div class="expec">
      <div class="ex-col sim rv">
        <p class="mono">Pode esperar</p>
        <h3>O que a gente garante</h3>
        <ul>
          <li><svg viewBox="0 0 20 20"><path d="M3 10.5 L8 15.5 L17 4.5"/></svg><div>Um plano escrito antes de qualquer anúncio.<small>Na semana 2 vocês recebem o diagnóstico e o plano de ação.</small></div></li>
          <li><svg viewBox="0 0 20 20"><path d="M3 10.5 L8 15.5 L17 4.5"/></svg><div>Número de verdade toda segunda.<small>Inclusive quando o número for ruim. Principalmente quando for ruim.</small></div></li>
          <li><svg viewBox="0 0 20 20"><path d="M3 10.5 L8 15.5 L17 4.5"/></svg><div>Teste com método.<small>Nem todo criativo vai funcionar. É testando que a gente descobre o que vende.</small></div></li>
          <li><svg viewBox="0 0 20 20"><path d="M3 10.5 L8 15.5 L17 4.5"/></svg><div>Os sócios na operação.<small>Resposta no mesmo dia útil, sem intermediário.</small></div></li>
          <li><svg viewBox="0 0 20 20"><path d="M3 10.5 L8 15.5 L17 4.5"/></svg><div>Decisão por venda, não por curtida.<small>O número que manda é o custo por venda.</small></div></li>
        </ul>
        <span class="carimbo">Combinado</span>
      </div>
      <div class="ex-col nao rv" style="--d:.12s">
        <p class="mono">Não esperem</p>
        <h3>O que a gente não promete</h3>
        <ul>
          <li><svg viewBox="0 0 20 20"><path d="M5 5 L15 15 M15 5 L5 15"/></svg><div>Escala na primeira semana.<small>As primeiras semanas são de diagnóstico, rastreamento e teste.</small></div></li>
          <li><svg viewBox="0 0 20 20"><path d="M5 5 L15 15 M15 5 L5 15"/></svg><div>Lead barato a qualquer custo.<small>Lead barato que não compra sai caro.</small></div></li>
          <li><svg viewBox="0 0 20 20"><path d="M5 5 L15 15 M15 5 L5 15"/></svg><div>Resultado sem verba constante.<small>Campanha que liga e desliga não aprende.</small></div></li>
          <li><svg viewBox="0 0 20 20"><path d="M5 5 L15 15 M15 5 L5 15"/></svg><div>Venda sem atendimento rápido.<small>O anúncio traz o contato. Quem fecha é o comercial.</small></div></li>
          <li><svg viewBox="0 0 20 20"><path d="M5 5 L15 15 M15 5 L5 15"/></svg><div>Viral.<small>Viral é sorte. A gente trabalha com sistema.</small></div></li>
        </ul>
        <span class="carimbo">Sem promessa</span>
      </div>
    </div>
    <div class="curva rv">
      <div>
        <h3 class="h3">Resultado é curva, <em>não interruptor.</em></h3>
        <p class="lead">A cada mês a operação sabe mais sobre o cliente de vocês do que no mês anterior. É isso que faz o custo cair e a venda subir.</p>
      </div>
      <div class="degraus">
        <div class="degrau" style="--h:40%"><span class="mono">Mês 1</span><b>Aprender</b><small>Rastrear, testar, descobrir.</small></div>
        <div class="degrau" style="--h:66%;--d:.15s"><span class="mono">Mês 2</span><b>Ajustar</b><small>Cortar o que não vende.</small></div>
        <div class="degrau forte" style="--h:100%;--d:.3s"><span class="mono">Mês 3</span><b>Acelerar</b><small>Mais verba no que funciona.</small></div>
      </div>
    </div>
  </div>
</section>

<!-- 04 · CRONOGRAMA -->
<section class="sec" id="cronograma" data-nome="Cronograma">
  <div class="wrap pad noventa">
    <div class="noventa-esq">
      <p class="eyebrow">Cronograma · 90 dias</p>
      <h2 class="h2">Do dia 1 <em>à operação acelerando.</em></h2>
      <div class="semanas" id="semanas" aria-hidden="true"></div>
      <div class="legenda mono"><span style="--c:var(--brown-3)">Diagnóstico</span><span style="--c:#6B4A3F">Fundação</span><span style="--c:#9A4A4F">Testes</span><span style="--c:var(--wine)">Escala</span><span class="rel">Relatório de segunda</span></div>
      <p class="hand noventa-hand rv"><svg class="seta" viewBox="0 0 90 70" aria-hidden="true"><path pathLength="1" d="M84 8 C 62 6, 30 16, 14 56"/><path pathLength="1" d="M14 56 L 10 40 M14 56 L 28 48"/></svg>cada etapa termina com uma entrega que vocês conseguem ver</p>
    </div>
    <ol class="fases" id="fases">
      <i class="fases-linha"><b id="fasesLinha"></b></i>
      <li class="fase" data-de="0" data-parada>
        <p class="mono">Semanas 1 e 2</p><h3>Diagnóstico</h3>
        <p>Entender antes de anunciar. A gente estuda o negócio, os números, as contas de anúncio, os concorrentes e o atendimento.</p>
        <ul class="entregas"><li>Reunião de início</li><li>Auditoria das contas</li><li>Pesquisa de mercado</li><li>Concorrentes</li><li>Cliente oculto</li></ul>
        <p class="marco">Entrega: diagnóstico e plano de ação</p>
      </li>
      <li class="fase" data-de="2" data-parada>
        <p class="mono">Semanas 3 e 4</p><h3>Fundação</h3>
        <p>Montar a base que mede tudo. Sem rastreamento, campanha nenhuma aprende.</p>
        <ul class="entregas"><li>Pixel e API de conversões</li><li>Landing page</li><li>Primeiros criativos</li><li>Plano de mídia</li><li>Funil com o comercial</li></ul>
        <p class="marco">Entrega: campanhas no ar</p>
      </li>
      <li class="fase" data-de="4" data-parada>
        <p class="mono">Semanas 5 a 8</p><h3>Testes</h3>
        <p>Público, oferta e criativo. O que não vende sai, o que vende fica.</p>
        <ul class="entregas"><li>Rodadas de criativo</li><li>Testes de público</li><li>Ajuste de oferta</li><li>Retorno do comercial</li></ul>
        <p class="marco">Entrega: primeira reunião de resultado</p>
      </li>
      <li class="fase" data-de="8" data-parada>
        <p class="mono">Semanas 9 a 12</p><h3>Escala</h3>
        <p>Mais força no que já provou que vende.</p>
        <ul class="entregas"><li>Mais verba no que funciona</li><li>Remarketing</li><li>Novos canais, se fizer sentido</li></ul>
        <p class="marco">Entrega: revisão do trimestre</p>
      </li>
      <li class="fase seg" data-de="12"><p class="mono">Toda segunda</p><h3>Relatório</h3><p>Número e próximo passo, sem enrolação.</p></li>
    </ol>
  </div>
</section>

<!-- 05 · PITCH DE ELEVADOR -->
<section class="sec dark" id="pitch" data-nome="Pitch de elevador">
  <div class="wrap pad pitch">
    <div>
      <p class="eyebrow">Pitch de elevador · 3 min</p>
      <h2 class="h2">Até o 15º andar, <em>vendam a empresa pra gente.</em></h2>
      <p class="lead">Estamos num elevador. Sem slide e sem roteiro: do jeito que vocês venderiam para um cliente que acabou de conhecer.</p>
      <ol class="pitch-qs">
        <li><span>01</span>O que vocês vendem?</li>
        <li><span>02</span>Para quem?</li>
        <li><span>03</span>Por que escolher vocês e não o concorrente?</li>
      </ol>
      <p class="hand pitch-hand">a gente anota as palavras que vocês usam. muitas viram anúncio</p>
    </div>
    <div class="elev" id="elev">
      <div class="visor">
        <div class="visor-top mono"><span>Andar</span><span id="elevStatus">Parado</span></div>
        <div class="visor-andar" aria-live="polite"><svg viewBox="0 0 10 10" aria-hidden="true"><path d="M5 1 L9.5 8.5 H0.5 Z"/></svg><b id="andar">T</b></div>
        <div class="visor-pe"><span class="mono">Tempo</span><b id="tempo">3:00</b></div>
      </div>
      <div class="poco" id="poco" aria-hidden="true"><i class="cabine" id="cabine"></i></div>
      <div class="elev-btns"><button type="button" class="pri" id="elevIr">Apertar o 15</button><button type="button" id="elevZera">Voltar ao térreo</button></div>
      <p class="hand ding" id="ding" hidden>ding! 15º andar</p>
    </div>
  </div>
</section>

<!-- 06 · SOBRE A EMPRESA -->
<section class="sec" id="empresa" data-nome="Sobre a empresa">
  <div class="wrap pad">
    <div class="cab">
      <div>
        <p class="eyebrow">Sobre a empresa · 25 min</p>
        <h2 class="h2">Contem pra gente <em>a história toda.</em></h2>
      </div>
      <p class="lead">Do começo até hoje. O que deu certo, o que não deu e aonde vocês querem chegar. Não existe resposta errada aqui: existe resposta que a gente ainda não sabe.</p>
    </div>
    <div class="caderno rv" data-caderno="empresa" data-titulo="Caderno · Sobre a empresa"></div>
  </div>
</section>

<!-- 07 · OS NÚMEROS -->
<section class="sec" id="numeros" data-nome="Os números">
  <div class="wrap pad">
    <div class="cab">
      <div>
        <p class="eyebrow">Os números · 15 min</p>
        <h2 class="h2">A conta de trás <em>pra frente.</em></h2>
      </div>
      <p class="lead">Antes de falar em verba, a gente parte da meta: quantas vendas ela exige, quantos contatos essas vendas exigem e quanto custa trazer esses contatos.</p>
    </div>
    <div class="calc rv">
      <div class="calc-in">
        <p class="mono">Preencham com os números de vocês</p>
        <div class="campo"><label for="cMeta">Meta de faturamento novo por mês</label><span class="ent"><i>R$</i><input id="cMeta" inputmode="decimal" autocomplete="off" data-k="meta"></span></div>
        <div class="campo"><label for="cTicket">Ticket médio</label><span class="ent"><i>R$</i><input id="cTicket" inputmode="decimal" autocomplete="off" data-k="ticket"></span></div>
        <div class="campo"><label for="cFech">Fechamento do comercial</label><span class="ent"><input id="cFech" inputmode="decimal" autocomplete="off" data-k="fechamento"><i>%</i></span><small>De cada 100 contatos com perfil, quantos compram.</small></div>
        <div class="campo"><label for="cQual">Contatos com perfil</label><span class="ent"><input id="cQual" inputmode="decimal" autocomplete="off" data-k="qualificacao"><i>%</i></span><small>De cada 100 contatos que chegam, quantos têm o perfil de cliente.</small></div>
        <div class="campo"><label for="cCpl">Custo por contato</label><span class="ent"><i>R$</i><input id="cCpl" inputmode="decimal" autocomplete="off" data-k="cpl"></span><small>Estimativa de mercado. Fica mais precisa depois do diagnóstico.</small></div>
      </div>
      <div class="calc-out">
        <p class="mono">O que essa meta exige por mês</p>
        <ol class="funil">
          <li style="--w:100%;--c:var(--brown-3)"><span>Contatos</span><b id="oLeads">0</b></li>
          <li style="--w:87%;--c:#6B4A3F"><span>Com perfil</span><b id="oQual">0</b></li>
          <li style="--w:74%;--c:#9A4A4F"><span>Vendas</span><b id="oVendas">0</b></li>
          <li style="--w:61%;--c:var(--wine)"><span>Faturamento</span><b id="oFat">R$ 0</b></li>
        </ol>
        <p class="hand calc-hand">↑ a conta começa por baixo</p>
        <div class="verba-out">
          <span class="mono">Verba de anúncios estimada</span>
          <b id="oVerba">R$ 0</b>
          <p id="oRet"></p>
        </div>
        <span class="carimbo">Simulação</span>
      </div>
    </div>
    <div class="num-pede">
      <div>
        <p class="eyebrow">O que vamos pedir</p>
        <h3 class="h3">Os números <em>que mudam a estratégia.</em></h3>
        <p class="lead">Se não tiverem tudo hoje, sem problema. Mandem até a apresentação do diagnóstico.</p>
      </div>
      <div class="caderno uma rv" data-caderno="numeros" data-titulo="Caderno · Números"></div>
    </div>
  </div>
</section>

<!-- 08 · COMERCIAL -->
<section class="sec" id="comercial" data-nome="Comercial">
  <div class="wrap pad">
    <div class="cab">
      <div>
        <p class="eyebrow">Comercial · 15 min</p>
        <h2 class="h2">Onde o contato <em>vira cliente.</em></h2>
      </div>
      <p class="lead">O anúncio traz o contato. Quem fecha a venda é o time de vocês. Por isso essa parte da conversa é com quem atende.</p>
    </div>
    <ol class="escada rv">
      <li class="degr"><span class="mono">Etapa 01</span><h3>Lead</h3><p>Chegou pelo anúncio: preencheu o formulário ou chamou no WhatsApp.</p></li>
      <li class="degr"><span class="mono">Etapa 02</span><h3>MQL</h3><p>Tem o perfil: precisa do que vocês vendem, está na região atendida e pode pagar.</p></li>
      <li class="degr"><span class="mono">Etapa 03</span><h3>SQL</h3><p>Conversou com o comercial e pediu orçamento, proposta ou horário.</p></li>
      <li class="degr venda"><span class="mono">Etapa 04</span><h3>Venda</h3><p>Pagou. Com valor e data registrados.</p></li>
    </ol>
    <p class="hand escada-hand rv"><svg class="seta" viewBox="0 0 90 70" aria-hidden="true"><path pathLength="1" d="M84 62 C 60 64, 30 52, 14 14"/><path pathLength="1" d="M14 14 L 10 30 M14 14 L 27 23"/></svg>essas definições a gente fecha hoje, juntos. elas mudam o que a campanha aprende a buscar</p>
    <div class="com-grid">
      <div class="caderno uma rv" data-caderno="comercial" data-titulo="Caderno · Comercial"></div>
      <div class="notas">
        <div class="nota rv" style="--r:-1.4deg"><i class="fita"></i><span class="mono">Semana 1 · Cliente oculto</span><p class="hand tinta">alguém da equipe entra em contato como cliente. não é pra pegar ninguém no erro: é pra ver o atendimento como o cliente vê</p></div>
        <div class="nota rv" style="--r:1.2deg;--d:.12s"><i class="fita"></i><span class="mono">Toda semana · Retorno</span><p class="hand tinta">uma lista simples: quais contatos viraram venda e de quanto. é isso que ensina a campanha a buscar mais gente parecida</p></div>
      </div>
    </div>
  </div>
</section>

<!-- 09 · PÚBLICO -->
<section class="sec" id="publico" data-nome="Público">
  <div class="wrap pad">
    <div class="cab">
      <div>
        <p class="eyebrow">Público · 12 min</p>
        <h2 class="h2">Quem compra <em>de vocês?</em></h2>
      </div>
      <p class="lead">Não o público que vocês gostariam de ter. O que realmente compra, volta e indica.</p>
    </div>
    <div class="pub">
      <div class="persona rv" style="--r:-1.5deg">
        <i class="fita"></i>
        <div class="persona-top">
          <div class="avatar"><svg viewBox="0 0 40 40" aria-hidden="true"><circle cx="20" cy="13" r="8"/><path d="M3 40 C 3 28, 11 23, 20 23 C 29 23, 37 28, 37 40 Z"/></svg></div>
          <div><span class="mono">Cliente ideal</span><p class="hand">quem é essa pessoa?</p></div>
        </div>
        <dl>
          <div><dt>Nome fictício</dt><dd></dd></div>
          <div><dt>Idade</dt><dd></dd></div>
          <div><dt>Onde mora</dt><dd></dd></div>
          <div><dt>Renda</dt><dd></dd></div>
          <div><dt>Profissão</dt><dd></dd></div>
          <div><dt>Quem decide</dt><dd></dd></div>
          <div><dt>Maior desejo</dt><dd></dd></div>
          <div><dt>Maior medo</dt><dd></dd></div>
        </dl>
        <span class="carimbo">Rascunho</span>
      </div>
      <div class="caderno uma rv" data-caderno="publico" data-titulo="Caderno · Público"></div>
    </div>
  </div>
</section>

<!-- 10 · CONCORRÊNCIA -->
<section class="sec" id="concorrencia" data-nome="Concorrência">
  <div class="wrap pad">
    <div class="cab">
      <div>
        <p class="eyebrow">Concorrência e referências · 10 min</p>
        <h2 class="h2">Quem disputa <em>o mesmo cliente.</em></h2>
      </div>
      <p class="lead">Vocês conhecem o mercado por dentro. A gente complementa com pesquisa na semana 1: anúncios, páginas, ofertas e posicionamento de cada concorrente.</p>
    </div>
    <div class="conc">
      <div>
        <ol class="bench">
          <li class="rv"><span class="n">01</span><p>Quem são os principais concorrentes?</p></li>
          <li class="rv" style="--d:.06s"><span class="n">02</span><p>Quem do mercado não compete com vocês, mas faz um bom trabalho?</p></li>
          <li class="rv" style="--d:.12s"><span class="n">03</span><p>Quais empresas, de qualquer área, inspiram vocês?</p></li>
          <li class="rv" style="--d:.18s"><span class="n">04</span><p>Que comunicação de concorrente vocês não fariam de jeito nenhum? Por quê?</p></li>
        </ol>
        <p class="hand conc-hand rv"><svg class="seta" viewBox="0 0 90 70" aria-hidden="true"><path pathLength="1" d="M84 8 C 62 6, 30 16, 14 56"/><path pathLength="1" d="M14 56 L 10 40 M14 56 L 28 48"/></svg>e o que vocês não querem parecer também vale ouro</p>
      </div>
      <div class="swot-box">
        <p class="eyebrow">Análise SWOT</p>
        <div class="swot rv">
          <div class="sw"><span class="letra">S</span><h3>Forças</h3><p>O que vocês fazem melhor que todo mundo.</p></div>
          <div class="sw esc"><span class="letra">W</span><h3>Fraquezas</h3><p>Onde vocês perdem para os concorrentes.</p></div>
          <div class="sw"><span class="letra">O</span><h3>Oportunidades</h3><p>O que acontece lá fora a favor de vocês.</p></div>
          <div class="sw esc"><span class="letra">T</span><h3>Ameaças</h3><p>O que acontece lá fora e pode atrapalhar.</p></div>
        </div>
        <p class="mono swot-pe"><span>Em cima: dentro da empresa</span><span>Embaixo: fora dela</span></p>
      </div>
    </div>
  </div>
</section>

<!-- 11 · MARCA E MATERIAIS -->
<section class="sec" id="marca" data-nome="Marca e materiais">
  <div class="wrap pad marca-grid">
    <div>
      <p class="eyebrow">Marca e materiais · 5 min</p>
      <h2 class="h2">O que já existe, <em>a gente aproveita.</em></h2>
      <p class="lead">Tudo que ajuda a mostrar o valor da empresa: marca, fotos, vídeos e provas. Mandem numa pasta só, do jeito que estiver. A organização é com a gente.</p>
      <p class="hand marca-hand rv"><svg class="seta" viewBox="0 0 60 40" aria-hidden="true"><path pathLength="1" d="M4 24 C 18 8, 38 30, 54 16"/><path pathLength="1" d="M54 16 L 42 14 M54 16 L 49 27"/></svg>do jeito que estiver. sério</p>
    </div>
    <div class="pasta">
      <span class="pasta-aba"><i class="estrela-i"></i>Materiais · <span data-campo="empresa"></span></span>
      <ul class="pasta-corpo">
        <li class="arq rv"><svg viewBox="0 0 24 30" aria-hidden="true"><path d="M3 1.5h12l7.5 7.5v18a1.5 1.5 0 0 1-1.5 1.5H3A1.5 1.5 0 0 1 1.5 27V3A1.5 1.5 0 0 1 3 1.5z" fill="#F1E9DC" stroke="#7A2E33" stroke-width="1.4"/><path d="M15 1.5V9h7.5" fill="none" stroke="#7A2E33" stroke-width="1.4"/></svg><div><b>Logo em vetor</b><small>O arquivo original, não um print.</small></div><span class="ext">AI · SVG · PDF</span></li>
        <li class="arq rv" style="--d:.06s"><svg viewBox="0 0 24 30" aria-hidden="true"><path d="M3 1.5h12l7.5 7.5v18a1.5 1.5 0 0 1-1.5 1.5H3A1.5 1.5 0 0 1 1.5 27V3A1.5 1.5 0 0 1 3 1.5z" fill="#F1E9DC" stroke="#7A2E33" stroke-width="1.4"/><path d="M15 1.5V9h7.5" fill="none" stroke="#7A2E33" stroke-width="1.4"/></svg><div><b>Manual de marca</b><small>Cores, fontes e regras, se existir.</small></div><span class="ext">PDF</span></li>
        <li class="arq rv" style="--d:.12s"><svg viewBox="0 0 24 30" aria-hidden="true"><path d="M3 1.5h12l7.5 7.5v18a1.5 1.5 0 0 1-1.5 1.5H3A1.5 1.5 0 0 1 1.5 27V3A1.5 1.5 0 0 1 3 1.5z" fill="#F1E9DC" stroke="#7A2E33" stroke-width="1.4"/><path d="M15 1.5V9h7.5" fill="none" stroke="#7A2E33" stroke-width="1.4"/></svg><div><b>Fotos e vídeos</b><small>Equipe, estrutura, produto e bastidores.</small></div><span class="ext">JPG · MP4</span></li>
        <li class="arq rv" style="--d:.18s"><svg viewBox="0 0 24 30" aria-hidden="true"><path d="M3 1.5h12l7.5 7.5v18a1.5 1.5 0 0 1-1.5 1.5H3A1.5 1.5 0 0 1 1.5 27V3A1.5 1.5 0 0 1 3 1.5z" fill="#F1E9DC" stroke="#7A2E33" stroke-width="1.4"/><path d="M15 1.5V9h7.5" fill="none" stroke="#7A2E33" stroke-width="1.4"/></svg><div><b>Depoimentos e avaliações</b><small>Prints do Google, do WhatsApp e das redes.</small></div><span class="ext">PNG</span></li>
        <li class="arq rv" style="--d:.24s"><svg viewBox="0 0 24 30" aria-hidden="true"><path d="M3 1.5h12l7.5 7.5v18a1.5 1.5 0 0 1-1.5 1.5H3A1.5 1.5 0 0 1 1.5 27V3A1.5 1.5 0 0 1 3 1.5z" fill="#F1E9DC" stroke="#7A2E33" stroke-width="1.4"/><path d="M15 1.5V9h7.5" fill="none" stroke="#7A2E33" stroke-width="1.4"/></svg><div><b>Cases e resultados</b><small>Antes e depois, números, histórias de clientes.</small></div><span class="ext">Qualquer</span></li>
        <li class="arq rv" style="--d:.3s"><svg viewBox="0 0 24 30" aria-hidden="true"><path d="M3 1.5h12l7.5 7.5v18a1.5 1.5 0 0 1-1.5 1.5H3A1.5 1.5 0 0 1 1.5 27V3A1.5 1.5 0 0 1 3 1.5z" fill="#F1E9DC" stroke="#7A2E33" stroke-width="1.4"/><path d="M15 1.5V9h7.5" fill="none" stroke="#7A2E33" stroke-width="1.4"/></svg><div><b>Materiais de venda</b><small>Apresentação, catálogo, tabela de preços.</small></div><span class="ext">PDF</span></li>
        <li class="arq rv" style="--d:.36s"><svg viewBox="0 0 24 30" aria-hidden="true"><path d="M3 1.5h12l7.5 7.5v18a1.5 1.5 0 0 1-1.5 1.5H3A1.5 1.5 0 0 1 1.5 27V3A1.5 1.5 0 0 1 3 1.5z" fill="#F1E9DC" stroke="#7A2E33" stroke-width="1.4"/><path d="M15 1.5V9h7.5" fill="none" stroke="#7A2E33" stroke-width="1.4"/></svg><div><b>Referências</b><small>O que vocês gostam e o que não querem ver.</small></div><span class="ext">Links</span></li>
      </ul>
    </div>
  </div>
</section>

<!-- 12 · ACESSOS -->
<section class="sec" id="acessos" data-nome="Acessos">
  <div class="wrap pad">
    <div class="cab">
      <div>
        <p class="eyebrow">Acessos · em até <span data-campo="prazo_acessos"></span></p>
        <h2 class="h2">Sem acesso, <em>a operação não sai do lugar.</em></h2>
      </div>
      <p class="lead">Tudo é liberado como parceiro ou usuário, sem passar senha. As contas continuam sendo de vocês: se um dia a parceria acabar, basta remover o acesso.</p>
    </div>
    <div class="ac-topo rv" id="acTopo">
      <div class="anel"><svg viewBox="0 0 100 100" aria-hidden="true"><circle class="base" cx="50" cy="50" r="42"/><circle class="val" id="acAnel" cx="50" cy="50" r="42" pathLength="1"/></svg><b id="acNum">0/0</b></div>
      <div class="ac-email">
        <span class="mono">Liberem tudo para este e-mail</span>
        <button type="button" class="copiar" id="copiar"><span id="acEmail"></span><span class="mono" id="copiarTxt">Copiar</span></button>
        <small id="acBm"></small>
      </div>
      <span class="carimbo">Tudo liberado</span>
    </div>
    <div class="ac-grupos" id="acGrupos"></div>
    <p class="mono ac-pe">Marquem aqui conforme forem liberando. <span id="salvo" role="status">A lista fica salva neste navegador.</span></p>
  </div>
</section>

<!-- 13 · O RITMO DA OPERAÇÃO -->
<section class="sec" id="ritmo" data-nome="O ritmo da operação">
  <div class="wrap pad">
    <div class="cab">
      <div>
        <p class="eyebrow">Como vamos trabalhar</p>
        <h2 class="h2">O ritmo <em>da operação.</em></h2>
      </div>
      <p class="lead">Ritmo combinado é ritmo cumprido. Dos dois lados da mesa.</p>
    </div>
    <div class="ritmo-grid">
      <ol class="rituais" id="rituais"></ol>
      <div class="cal rv" id="cal">
        <div class="cal-top mono"><span><b>Um mês</b> de operação</span><span>Passem o mouse num ritual</span></div>
        <div class="cal-grade" id="calGrade"></div>
        <p class="cal-pe mono">E a cada 3 meses, a revisão do plano</p>
      </div>
    </div>
  </div>
</section>

<!-- 14 · PRÓXIMOS PASSOS -->
<section class="sec" id="passos" data-nome="Próximos passos">
  <div class="wrap pad">
    <p class="eyebrow">Próximos passos</p>
    <h2 class="h2">Depois de hoje, <em>o que acontece.</em></h2>
    <ol class="passos rv">
      <li class="passo feito"><span class="mono">Hoje</span><b>Reunião de início</b><p>A gente sai daqui com o que precisa para começar.</p></li>
      <li class="passo-seta" aria-hidden="true"><svg class="seta" viewBox="0 0 60 40" style="--d:.2s"><path pathLength="1" d="M4 24 C 18 8, 38 30, 54 16"/><path pathLength="1" d="M54 16 L 42 14 M54 16 L 49 27"/></svg></li>
      <li class="passo"><span class="mono">Em até <span data-campo="prazo_acessos"></span></span><b>Acessos e materiais</b><p>A lista de acessos toda marcada e a pasta enviada.</p></li>
      <li class="passo-seta" aria-hidden="true"><svg class="seta" viewBox="0 0 60 40" style="--d:.5s"><path pathLength="1" d="M4 24 C 18 8, 38 30, 54 16"/><path pathLength="1" d="M54 16 L 42 14 M54 16 L 49 27"/></svg></li>
      <li class="passo"><span class="mono">Semana 1</span><b>Mergulho</b><p>Auditoria das contas, mercado, concorrentes e cliente oculto.</p></li>
      <li class="passo-seta" aria-hidden="true"><svg class="seta" viewBox="0 0 60 40" style="--d:.8s"><path pathLength="1" d="M4 24 C 18 8, 38 30, 54 16"/><path pathLength="1" d="M54 16 L 42 14 M54 16 L 49 27"/></svg></li>
      <li class="passo"><span class="mono" data-campo="data_diagnostico">Semana 2</span><b>Diagnóstico e plano</b><p>Apresentação do plano de ação, em 1 hora, com os sócios.</p></li>
    </ol>
    <div class="final">
      <h2 class="final-t"><span class="display">Obrigado por</span> <span class="serif">abrir as portas.</span></h2>
      <div class="final-acao rv">
        <svg class="selo-giro" viewBox="0 0 200 200" aria-hidden="true"><defs><path id="cg2" d="M100,100 m-76,0 a76,76 0 1,1 152,0 a76,76 0 1,1 -152,0"/></defs><text><textPath href="#cg2" textLength="474" lengthAdjust="spacing">VENDER MAIS HOJE ✦ VALER MAIS AMANHÃ ✦</textPath></text><use class="miolo" href="#estrela" x="80" y="80" width="40" height="40"/></svg>
        <p class="hand final-fala">a partir de hoje, a gente faz parte do time de vocês</p>
      </div>
    </div>
  </div>
</section>

<!-- 15 · ENCERRAMENTO -->
<section class="sec dark fim" id="fim" data-nome="Encerramento">
  <div class="wrap pad">
    <svg class="selo-giro" viewBox="0 0 200 200" aria-hidden="true"><defs><path id="cg3" d="M100,100 m-76,0 a76,76 0 1,1 152,0 a76,76 0 1,1 -152,0"/></defs><text><textPath href="#cg3" textLength="474" lengthAdjust="spacing">J.P.GROWTH ✦ ASSESSORIA COMPLETA ✦</textPath></text><use class="miolo" href="#estrela" x="80" y="80" width="40" height="40"/></svg>
    <p class="lema-fim"><span class="display">Vender mais hoje.</span><span class="serif">Valer mais amanhã.</span></p>
  </div>
  <div class="wrap rodape mono">
    <span class="lg"><svg class="lg-icone" viewBox="0 0 159 154" aria-hidden="true"><g>
<path d="M36.79 85.07C35.15 81.62 31.53 79.82 27.92 79.82C26.11 79.82 24.47 80.14 22.83 81.13L21.84 79.82C23.65 75.38 28.74 72.1 33.17 72.1C34.49 72.1 35.8 72.43 36.79 73.08V69.31C35.31 66.02 31.2 64.05 26.93 64.05C22.66 64.05 18.72 65.86 16.92 69.96L15.93 68.65C17.08 57.97 25.46 52.06 33.01 52.06C34.32 52.06 35.64 52.23 36.79 52.55V24.96L32.52 27.59L31.2 25.62C43.69 18.07 56.33 10.02 68.65 0L70.46 2.13C65.53 6.41 64.05 13.63 64.05 21.02V110.36C64.05 117.1 58.79 122.52 53.54 126.13L37.61 137.13C35.97 138.28 34.82 139.43 31.7 141.24C24.8 139.6 17.08 131.71 10.84 131.71C7.06 131.71 3.28 134.18 3.28 138.45C3.28 141.73 5.91 143.87 9.2 143.87C11.5 143.87 13.63 142.22 14.94 139.92L17.24 142.06C15.44 144.69 12.15 147.15 8.54 147.15C4.11 147.15 0 143.04 0 138.28C0 133.52 3.61 130.4 6.08 128.1L10.51 124.16C12.48 122.35 17.74 118.25 25.95 118.25C29.4 118.25 33.17 119.07 36.79 120.54V85.07ZM36.95 14.45C35.31 15.6 33.17 16.42 31.37 17.08C26.44 16.59 21.68 14.45 16.59 14.45C13.3 14.45 8.21 17.08 8.21 21.19C8.21 23.81 10.18 26.28 13.3 26.28C15.44 26.28 17.08 24.96 17.9 22.83L20.36 24.47C19.05 27.1 16.26 29.23 12.97 29.23C9.03 29.23 5.09 25.95 5.09 21.68C5.09 17.41 8.87 14.29 12.15 11.17L18.23 5.42C21.51 2.3 25.78 0 30.87 0C36.29 0 41.22 3.12 46.81 3.12C48.45 3.12 50.91 2.46 52.06 1.81L53.21 0.99L54.52 3.29L36.95 14.45ZM46.81 29.89C46.81 24.47 49.1 19.38 52.39 14.78C48.12 18.07 43.69 20.86 39.42 23.49V121.7C42.37 123.17 45 124.98 46.81 127.28V29.89Z" fill="currentColor"/>
<path d="M75.38 25.95C75.38 18.72 72.09 14.95 67 14.95C64.05 14.95 60.6 16.26 57.15 18.89L55.51 16.75C62.4 9.03 71.11 3.94 79.48 3.94C86.71 3.94 92.46 8.21 92.46 18.89V24.96L122.02 0C131.22 5.09 157.99 11.83 158.81 52.55C158.81 95.42 125.63 107.08 107.57 119.07C104.12 113.81 98.7 110.2 92.62 109.05V123.17C92.62 126.79 92.95 130.73 95.42 135.33L94.59 136.48C86.55 140.25 80.14 145.67 74.56 153.72L72.75 153.23C74.72 146.17 75.38 137.95 75.38 129.74V107.24C69.96 107.24 64.05 110.69 60.93 117.26L59.45 116.11C60.76 107.24 66.84 99.69 75.38 96.4V73.25C73.74 69.8 70.12 67.99 66.67 67.99C64.87 67.99 63.06 68.32 61.58 69.31L60.43 67.99C62.24 63.56 67.33 60.27 71.77 60.27C73.08 60.27 74.39 60.6 75.38 61.26V57.48C74.06 54.52 70.94 53.21 67.33 53.21C63.23 53.21 58.63 55.02 55.67 58.14L54.52 56.82C57.31 48.28 64.38 43.19 71.27 43.19C72.75 43.19 74.06 43.36 75.38 43.69V25.95ZM92.62 28.9V95.42C95.42 95.42 98.04 95.75 100.83 96.4V21.68L92.62 28.9ZM103.46 56.99C111.34 50.42 127.44 43.03 138.61 38.92C132.04 20.69 117.09 16.59 108.55 15.6L103.46 20.04V56.99ZM139.43 41.55C128.26 45.49 111.18 53.54 103.46 59.78V73.25C113.81 66.84 130.72 60.77 141.73 57.97C141.56 51.57 140.74 46.15 139.43 41.55ZM141.73 61.09C130.56 63.56 113.64 69.63 103.46 76.2V96.9C109.7 98.37 113.97 101.82 119.72 107.24C134.34 97.55 141.4 82.12 141.73 61.09Z" fill="currentColor"/>
</g></svg><svg class="lg-texto" viewBox="0 0 358 66" aria-hidden="true"><g>
<path d="M8.93 65.05C6.20333 65.05 4.03333 64.3033 2.42 62.81C0.806667 61.3167 0 59.5067 0 57.38C0 55.5467 0.52 54.1567 1.56 53.21C2.60667 52.27 3.77333 51.8 5.06 51.8C6.4 51.8 7.51667 52.26 8.41 53.18C9.30333 54.0933 9.75 55.1967 9.75 56.49C9.75 57.53 9.52667 58.3867 9.08 59.06C8.63333 59.7267 8.41 60.4067 8.41 61.1C8.41 61.6 8.58333 61.9733 8.93 62.22C9.28 62.47 9.7 62.59 10.2 62.59C11.0933 62.59 11.9233 62.17 12.69 61.33C13.4567 60.4834 14.0767 58.98 14.55 56.82C15.0233 54.6667 15.26 51.63 15.26 47.71V0.890015H25.23V47.71C25.23 50.0433 24.7833 52.25 23.89 54.33C22.9967 56.4167 21.78 58.2633 20.24 59.87C18.7067 61.4833 16.96 62.75 15 63.67C13.04 64.59 11.0167 65.05 8.93 65.05ZM5.58 2.75001V0.890015H31.93V2.75001H5.58Z" fill="currentColor"/>
<path d="M40.6502 57.9C39.1635 57.9 37.8869 57.3667 36.8202 56.3C35.7535 55.2334 35.2202 53.9567 35.2202 52.47C35.2202 50.9834 35.7535 49.7067 36.8202 48.64C37.8869 47.5734 39.1635 47.04 40.6502 47.04C42.1369 47.04 43.4135 47.5734 44.4802 48.64C45.5469 49.7067 46.0835 50.9834 46.0902 52.47C46.0969 53.9567 45.5602 55.2334 44.4802 56.3C43.4002 57.3667 42.1235 57.9 40.6502 57.9Z" fill="currentColor"/>
<path d="M70.9799 31.56V29.32H77.1599C80.5332 29.32 83.2599 28.96 85.3399 28.24C87.4199 27.52 88.9332 26.1567 89.8799 24.15C90.8265 22.1433 91.2999 19.2533 91.2999 15.48C91.2999 11.96 90.9132 9.28001 90.1399 7.44001C89.3732 5.60668 88.2199 4.36668 86.6799 3.72001C85.1465 3.07335 83.2132 2.75001 80.8799 2.75001H55.1299V0.890015H83.8599C87.4265 0.890015 90.6365 1.53668 93.4899 2.83001C96.3432 4.11668 98.6132 5.89001 100.3 8.15001C101.987 10.41 102.83 13.0033 102.83 15.93C102.83 19.0033 101.803 21.72 99.7499 24.08C97.6899 26.4333 94.7499 28.2667 90.9299 29.58C87.1032 30.9 82.5132 31.56 77.1599 31.56H70.9799ZM55.1299 57.01V55.15H82.9599V57.01H55.1299ZM63.3099 55.89V0.890015H73.2899V55.89H63.3099Z" fill="currentColor"/>
<path d="M98.44 57.9C96.9533 57.9 95.6733 57.3667 94.6 56.3C93.5267 55.2334 92.9967 53.9567 93.01 52.47C93.0233 50.9834 93.5533 49.7067 94.6 48.64C95.6467 47.5734 96.9267 47.04 98.44 47.04C99.9533 47.04 101.23 47.5734 102.27 48.64C103.31 49.7067 103.843 50.9834 103.87 52.47C103.897 53.9567 103.363 55.2334 102.27 56.3C101.177 57.3667 99.9 57.9 98.44 57.9Z" fill="currentColor"/>
<g>
<path d="M137.65 57.9C133.784 57.9 130.31 57.1067 127.23 55.52C124.15 53.9333 121.534 51.7867 119.38 49.08C117.227 46.3733 115.564 43.3233 114.39 39.93C113.217 36.5367 112.634 33.05 112.64 29.47C112.64 25.6033 113.3 21.8967 114.62 18.35C115.934 14.8033 117.757 11.65 120.09 8.89C122.417 6.13667 125.157 3.96667 128.31 2.38C131.464 0.793333 134.9 0 138.62 0C140.954 0 143.11 0.373333 145.09 1.12C147.077 1.86 148.987 3.02333 150.82 4.61L154.1 0.89H155.96V17.71H154.1C153.554 14.9367 152.684 12.37 151.49 10.01C150.304 7.65667 148.68 5.77 146.62 4.35C144.56 2.93667 141.894 2.23 138.62 2.23C136.534 2.23 134.637 2.62667 132.93 3.42C131.217 4.21333 129.727 5.61667 128.46 7.63C127.194 9.63667 126.227 12.44 125.56 16.04C124.887 19.64 124.55 24.24 124.55 29.84C124.55 35.0067 124.847 39.2633 125.44 42.61C126.04 45.9567 126.887 48.5733 127.98 50.46C129.067 52.3467 130.417 53.66 132.03 54.4C133.644 55.1467 135.444 55.52 137.43 55.52C140.65 55.52 143.167 54.74 144.98 53.18C146.794 51.6133 147.7 49.4167 147.7 46.59V35.95H158.79V37.73C158.79 41.95 157.81 45.56 155.85 48.56C153.89 51.5667 151.31 53.8733 148.11 55.48C144.91 57.0933 141.424 57.9 137.65 57.9ZM138.54 37.06V35.2H163.1V37.06H138.54Z" fill="currentColor"/>
<path d="M166.23 57.01V55.15H172.11V25.38H166.23V23.52H180.3V29.4H180.59C181.83 26.72 183.257 24.92 184.87 24C186.483 23.08 187.987 22.62 189.38 22.62C190.967 22.62 192.217 23.08 193.13 24C194.05 24.92 194.51 26.2233 194.51 27.91C194.51 29.45 194.05 30.58 193.13 31.3C192.217 32.0133 191.19 32.37 190.05 32.37C189.103 32.37 188.247 32.11 187.48 31.59C186.707 31.07 186.32 30.34 186.32 29.4C186.32 29.1 186.36 28.84 186.44 28.62C186.51 28.39 186.55 28.16 186.55 27.91C186.55 27.66 186.47 27.44 186.32 27.24C186.18 27.04 185.85 26.94 185.36 26.94C184.713 26.94 183.993 27.45 183.2 28.47C182.407 29.4833 181.723 30.8467 181.15 32.56C180.577 34.2733 180.293 36.17 180.3 38.25V55.15H186.99V57.01H166.23Z" fill="currentColor"/>
<path d="M216.32 57.9C213.887 57.9 211.617 57.4033 209.51 56.41C207.403 55.4167 205.543 54.09 203.93 52.43C202.317 50.77 201.063 48.8867 200.17 46.78C199.277 44.6733 198.83 42.5 198.83 40.26C198.83 38.02 199.277 35.85 200.17 33.75C201.063 31.65 202.317 29.7667 203.93 28.1C205.543 26.4333 207.403 25.1033 209.51 24.11C211.617 23.1167 213.887 22.62 216.32 22.62C218.753 22.62 221.023 23.1167 223.13 24.11C225.237 25.1033 227.097 26.4333 228.71 28.1C230.323 29.7667 231.577 31.65 232.47 33.75C233.363 35.85 233.81 38.02 233.81 40.26C233.81 42.5 233.363 44.6733 232.47 46.78C231.577 48.8867 230.323 50.77 228.71 52.43C227.097 54.09 225.237 55.4167 223.13 56.41C221.023 57.4033 218.753 57.9 216.32 57.9ZM216.32 55.67C218.2 55.67 219.713 55.2467 220.86 54.4C222 53.56 222.83 52.0367 223.35 49.83C223.87 47.6233 224.13 44.4333 224.13 40.26C224.13 36.0933 223.87 32.8933 223.35 30.66C222.83 28.4267 222 26.9033 220.86 26.09C219.713 25.27 218.2 24.86 216.32 24.86C214.433 24.86 212.92 25.27 211.78 26.09C210.633 26.9033 209.8 28.4267 209.28 30.66C208.76 32.8933 208.5 36.0933 208.5 40.26C208.5 44.4333 208.76 47.6233 209.28 49.83C209.8 52.0367 210.633 53.56 211.78 54.4C212.92 55.2467 214.433 55.67 216.32 55.67Z" fill="currentColor"/>
<path d="M251.22 57.9L239.76 25.38H235.15V23.52H253.16V25.38H248.92L255.46 45.4H255.76L263.5 23.52H266.33L274.22 45.4H274.52L281.14 25.38H275.63V23.52H289.1V25.38H283.75L272.51 57.9H270.35L262.24 35.05H261.94L253.38 57.9H251.22Z" fill="currentColor"/>
<path d="M301.68 57.98C299.1 57.98 297.177 57.4566 295.91 56.41C294.644 55.3633 294.01 53.8 294.01 51.72V25.45H287.99V23.59C289.724 23.4433 291.347 22.7633 292.86 21.55C294.374 20.33 295.764 18.7766 297.03 16.89C298.297 15.01 299.327 12.9533 300.12 10.72H302.2V23.59H310.76V25.45H302.2V51.2C302.2 53.4333 303.12 54.55 304.96 54.55C306 54.55 306.954 54.19 307.82 53.47C308.687 52.7566 309.594 51.5533 310.54 49.86L312.03 50.68C310.79 53.4133 309.374 55.3133 307.78 56.38C306.194 57.4466 304.16 57.98 301.68 57.98Z" fill="currentColor"/>
<path d="M315.82 2.75001V0.890015H329.89V2.75001H315.82ZM315.82 57.01V55.15H334.72V57.01H315.82ZM321.7 55.89V2.08001H329.89V55.89H321.7ZM343.8 55.89V30.74C343.8 28.8533 343.394 27.45 342.58 26.53C341.767 25.61 340.61 25.1533 339.11 25.16C337.424 25.16 335.874 25.8267 334.46 27.16C333.047 28.5 331.93 30.3233 331.11 32.63C330.297 34.9433 329.89 37.5634 329.89 40.49L328.4 29.7H330.18C331.274 27.66 332.737 25.97 334.57 24.63C336.41 23.29 338.794 22.62 341.72 22.62C344.747 22.62 347.214 23.4033 349.12 24.97C351.034 26.53 351.99 28.4533 351.99 30.74V55.89H343.8ZM338.15 57.01V55.15H357.05V57.01H338.15Z" fill="currentColor"/>
</g>
</g></svg></span>
    <span>© 2026 J.P.Growth · CNPJ 61.512.589/0001-00</span>
    <a href="mailto:contato@pedroselestrim.com">contato@pedroselestrim.com</a>
    <a href="https://pedroselestrim.com/jp/">pedroselestrim.com/jp</a>
  </div>
</section>

</main>

<div class="ctl" aria-label="Navegação da apresentação">
  <button type="button" id="ctlAnt" aria-label="Voltar uma etapa"><svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M8 13V3M4 7l4-4 4 4"/></svg></button>
  <span class="mono">↑ ↓</span>
  <button type="button" id="ctlProx" aria-label="Avançar uma etapa"><svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M8 3v10M4 9l4 4 4-4"/></svg></button>
</div>
<p class="aviso-exemplo mono">Dados de exemplo</p>

<script nonce="<?= h($nonce) ?>">
/* Dados do cliente, gerados pelo CRM (inc/onboarding.php). Campo vazio = a página
   mostra o texto padrão ou "definir hoje". */
const ONBOARDING = <?= $onboardingJson ?>;

/* Pauta da reunião: [tema, o que é, quem participa, minutos, seção] */
const PAUTA = [
  ['Apresentações', 'Quem é quem dos dois lados da mesa.', 'Todos', 5, '#quem'],
  ['Expectativas', 'O que esperar, o que não esperar e o cronograma.', 'Todos', 10, '#expectativas'],
  ['Pitch de elevador', 'Vocês vendem a empresa pra gente em 3 minutos.', 'Sócios', 3, '#pitch'],
  ['Sobre a empresa', 'História, momento atual, objetivos e o que já foi tentado.', 'Decisores', 25, '#empresa'],
  ['Os números', 'Meta, ticket, margem e a conta de trás pra frente.', 'Decisores', 15, '#numeros'],
  ['Comercial', 'Como o contato é atendido e quando vira venda.', 'Quem atende', 15, '#comercial'],
  ['Público', 'Quem compra, por que compra e o que trava a compra.', 'Todos', 12, '#publico'],
  ['Concorrência', 'Quem disputa o mesmo cliente e quem inspira vocês.', 'Todos', 10, '#concorrencia'],
  ['Marca e materiais', 'O que já existe e pode ser aproveitado.', 'Marketing', 5, '#marca'],
  ['Acessos e próximos passos', 'O que liberar e o que acontece depois de hoje.', 'Todos', 5, '#acessos']
];

/* Perguntas dos cadernos: [tema, pergunta] */
const CADERNOS = {
  empresa: [
    ['Histórico', 'Como a empresa começou e o que mudou de lá pra cá?'],
    ['Momento atual', 'O que está indo bem e o que está travando hoje?'],
    ['Objetivos', 'Onde vocês querem estar daqui a 3, 6 e 12 meses?'],
    ['Produtos e serviços', 'O que vocês vendem e o que querem vender mais?'],
    ['Ofertas', 'Preços, condições, bônus e garantias que usam hoje.'],
    ['Canais', 'De onde vêm os clientes hoje? Indicação, Instagram, Google, parcerias?'],
    ['O que já funcionou', 'Alguma campanha, oferta ou ação que trouxe resultado de verdade?'],
    ['O que não funcionou', 'E por que vocês acham que não funcionou?'],
    ['Sazonalidade', 'Quais são os meses fortes e os meses fracos do ano?'],
    ['Agências anteriores', 'O que foi bom e o que vocês não querem repetir?']
  ],
  numeros: [
    ['Ticket médio', 'Quanto um cliente gasta, em média, por compra.'],
    ['Margem', 'Quanto sobra de cada venda depois dos custos diretos.'],
    ['Curva ABC', 'O que mais vende e o que mais dá lucro. Nem sempre é a mesma coisa.'],
    ['Recompra', 'Quantas vezes o cliente volta e quanto deixa ao longo do tempo.'],
    ['Custo por cliente', 'Quanto vocês aceitam investir para conquistar um cliente novo.'],
    ['Histórico', 'Faturamento e investimento em anúncios dos últimos 12 meses.']
  ],
  comercial: [
    ['Quem atende', 'Nome, horário e quantas pessoas.'],
    ['Tempo de resposta', 'Quanto tempo o contato espera até a primeira resposta?'],
    ['Canal', 'WhatsApp, telefone, direct, presencial?'],
    ['Registro', 'Onde os contatos ficam anotados: CRM, planilha ou em lugar nenhum?'],
    ['Roteiro', 'Existe um roteiro de atendimento? Quem fez?'],
    ['Insistência', 'Quantas tentativas antes de desistir de um contato?'],
    ['Objeções', 'O que o cliente mais fala antes de dizer não?'],
    ['Perdas', 'Por que os clientes que não fecham, não fecham?']
  ],
  publico: [
    ['Perfil', 'Idade, gênero, cidade, renda e profissão.'],
    ['Rotina', 'Como é o dia a dia dessa pessoa? Onde ela passa o tempo?'],
    ['Desejo', 'O que ela quer conquistar com o que vocês vendem?'],
    ['Medo', 'O que ela tem receio de que dê errado?'],
    ['Objeções', 'O que faz ela adiar ou desistir da compra?'],
    ['Jornada', 'O que pesquisa e com quem fala antes de comprar?'],
    ['Por que vocês', 'O que faz ela escolher vocês e não o concorrente?'],
    ['Melhor e pior cliente', 'Quem foi o melhor cliente que vocês já tiveram? E o pior?']
  ]
};

/* Acessos: [grupo, [[id, nome, como liberar]]] */
const ACESSOS = [
  ['Anúncios', [
    ['meta_ads', 'Meta: conta de anúncios', 'No Gerenciador de Negócios: Configurações do negócio → Parceiros → Adicionar → Dar a um parceiro acesso aos seus ativos. Usem o ID do nosso Business e marquem controle total da conta de anúncios.'],
    ['meta_pagina', 'Meta: página e Instagram', 'No mesmo caminho de parceiros, incluam a página do Facebook e a conta do Instagram, com acesso total.'],
    ['meta_pixel', 'Meta: pixel (conjunto de dados)', 'Ainda em parceiros, incluam o conjunto de dados. Se ainda não existir um pixel, a gente cria na fundação.'],
    ['google_ads', 'Google Ads', 'Administrador → Acesso e segurança → botão + → nosso e-mail, com acesso de administrador.']
  ]],
  ['Dados e site', [
    ['ga4', 'Google Analytics 4', 'Administrador → Gerenciamento de acesso da propriedade → + → Adicionar usuários, com a função Administrador.'],
    ['gtm', 'Google Tag Manager', 'Administrador → Gerenciamento de usuários do contêiner → + → nosso e-mail, com permissão para publicar.'],
    ['search_console', 'Search Console', 'Configurações → Usuários e permissões → Adicionar usuário, com permissão total.'],
    ['site', 'Site ou hospedagem', 'Um usuário administrador no site (WordPress, Wix e afins) ou o acesso à hospedagem, para instalar o rastreamento e publicar páginas.'],
    ['perfil_google', 'Perfil da Empresa no Google', 'No perfil, pelo menu de três pontos: Configurações do perfil → Pessoas e acesso → Adicionar, com a função Gerente.']
  ]],
  ['Comercial e materiais', [
    ['crm', 'CRM ou planilha de vendas', 'Um usuário no CRM ou uma planilha compartilhada com cada contato e o status dele. É dela que sai o retorno semanal.'],
    ['whatsapp', 'Grupo no WhatsApp', 'Com os sócios da J.P.Growth, o ponto focal e quem atende os contatos.'],
    ['drive', 'Pasta de materiais', 'Uma pasta no Google Drive compartilhada com o nosso e-mail. Pode colocar tudo lá dentro, do jeito que estiver.']
  ]]
];

/* Rituais: [id, frequência, nome, descrição, cor, em quais dias do mês aparece (semana 0 a 3, dia 0 = segunda)] */
const RITUAIS = [
  ['wa', 'Todo dia útil', 'Grupo no WhatsApp', 'Canal direto com os sócios. Resposta no mesmo dia útil.', '#B9AEA4', () => true],
  ['rel', 'Toda segunda', 'Relatório', 'Quanto foi investido, o que voltou e o próximo passo. Cabe em 5 minutos de leitura.', '#7A2E33', (s, d) => d === 0],
  ['com', 'Toda semana', 'Retorno do comercial', 'Quais contatos viraram venda. Uma planilha atualizada ou 15 minutos de conversa.', '#9A4A4F', (s, d) => d === 3],
  ['cri', 'A cada 15 dias', 'Rodada de criativos', 'Peças novas para aprovar. Ok ou pedido de ajuste em até 48 horas.', '#6B4A3F', (s, d) => d === 1 && (s === 0 || s === 2)],
  ['mes', 'Todo mês', 'Reunião de resultado', '1 hora com os sócios: números do mês, aprendizados e o plano do próximo.', '#2A1512', (s, d) => s === 3 && d === 2],
  ['tri', 'A cada 3 meses', 'Revisão do plano', 'Olhar o trimestre inteiro e decidir onde acelerar.', '#48302B', () => false]
];

(() => {
  'use strict';
  const $ = (s, c = document) => c.querySelector(s);
  const $$ = (s, c = document) => [...c.querySelectorAll(s)];
  const reduz = matchMedia('(prefers-reduced-motion: reduce)').matches;
  const clamp = (v, a = 0, b = 1) => Math.min(b, Math.max(a, v));
  const reais = n => 'R$ ' + Math.round(n).toLocaleString('pt-BR');
  const el = (tag, cls, txt) => { const e = document.createElement(tag); if (cls) e.className = cls; if (txt != null) e.textContent = txt; return e; };
  const D = ONBOARDING;

  /* ---------- 1. Dados do cliente (sempre como texto) ---------- */
  if (!D.data) D.data = new Date().toLocaleDateString('pt-BR', { day: 'numeric', month: 'long', year: 'numeric' });
  if (D.exemplo) document.body.classList.add('is-exemplo');
  $$('[data-campo]').forEach(n => { const v = D[n.dataset.campo]; if (v != null && v !== '') n.textContent = v; });
  $$('#papeis [data-papel]').forEach(r => {
    const v = (D.pessoas || {})[r.dataset.papel], dd = $('dd', r);
    if (v) dd.textContent = v; else { dd.className = 'vazio'; dd.textContent = 'definir hoje'; }
  });

  /* O que é marcado ao vivo (cadernos, acessos, números) vai para a ficha no CRM.
     Só as mudanças são enviadas, para duas pessoas poderem marcar ao mesmo tempo.
     Sem internet, ficam na fila e são reenviadas. No modelo de exemplo nada é salvo. */
  const S = D.servidor || null;
  const mem = Object.assign({ ac: {}, cad: {}, numeros: {} }, D.marcas || {});
  const aviso = $('#salvo'), fila = new Map();
  let relogio = 0, enviando = false, parou = false;
  const diz = t => { aviso.textContent = t; };
  diz(S ? 'Tudo fica salvo, e a J.P.Growth acompanha por aqui.' : 'Modelo de exemplo: nada é salvo.');
  async function envia() {
    clearTimeout(relogio); relogio = 0;
    if (enviando || parou || !fila.size) return;
    enviando = true;
    const lote = [...fila.entries()].slice(0, 50);
    let espera = 0;
    try {
      const r = await fetch(S.url, { method: 'POST', keepalive: true, headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ t: S.t, ev: 'marcou', marcas: lote.map(([, m]) => m) }) });
      if (r.ok) {
        lote.forEach(([k, m]) => { if (fila.get(k) === m) fila.delete(k); });
        if (!fila.size) diz('Salvo ✓');
      } else if (r.status === 404) { parou = true; diz('Este link não está mais ativo: as marcações não estão sendo salvas.'); }
      else { espera = r.status === 429 ? 60000 : 5000; diz('Ainda não salvou. Tentando de novo.'); }
    } catch (e) { espera = 5000; diz('Sem conexão: vamos salvar assim que a internet voltar.'); }
    enviando = false;
    if (fila.size && !parou) relogio = setTimeout(envia, espera);
  }
  const salva = (tipo, id, valor) => {
    if (!S || parou) return;
    fila.set(tipo + '/' + id, [tipo, id, valor]);
    if (!enviando) { clearTimeout(relogio); relogio = setTimeout(envia, 500); }
  };
  if (S) {
    addEventListener('online', envia);
    addEventListener('pagehide', envia);
    addEventListener('beforeunload', e => { if (fila.size && !parou) { envia(); e.preventDefault(); } });
  }

  /* ---------- 2. A pauta: régua do tempo + lista ---------- */
  (() => {
    const regua = $('#regua'), lista = $('#pauta-lista'); if (!regua) return;
    const cores = ['#48302B', '#6B4A3F', '#9A4A4F', '#7A2E33'];
    const dur = m => (m >= 60 ? Math.floor(m / 60) + 'h' + String(m % 60).padStart(2, '0') : m + ' min');
    let total = 0;
    PAUTA.forEach(([tema, desc, quem, min, alvo], i) => {
      total += min;
      const c = cores[i % cores.length];
      const a = el('a', null, min >= 10 ? min + "'" : '');
      a.href = alvo; a.title = tema + ' · ' + min + ' min';
      a.style.setProperty('--m', min); a.style.setProperty('--c', c); a.style.setProperty('--d', (i * .05) + 's');
      regua.appendChild(a);
      const li = el('li'), l = el('a'), b = el('b');
      l.href = alvo; l.style.setProperty('--c', c);
      b.append(el('i'), document.createTextNode(tema));
      l.append(el('span', 'n', String(i + 1).padStart(2, '0')), b, el('span', 'desc', desc), el('span', 'pill', quem), el('span', 'min', min + ' min'));
      li.appendChild(l); lista.appendChild(li);
    });
    const fim = el('li', 'total'); fim.append(el('span', 'mono', 'Estimativa da reunião'), el('b', null, dur(total)));
    lista.appendChild(fim);
    $$('.pauta-dur').forEach(n => { n.textContent = dur(total); });
  })();

  /* ---------- 3. Cadernos: cada tema é marcado quando for conversado ---------- */
  $$('[data-caderno]').forEach(box => {
    const nome = box.dataset.caderno, itens = CADERNOS[nome] || [];
    const feitos = new Set(mem.cad[nome] || []);
    const top = el('div', 'cad-top mono'), cont = el('span');
    top.append(el('span', null, box.dataset.titulo || 'Caderno'), cont);
    const atualiza = () => { cont.replaceChildren(el('b', null, String(feitos.size)), document.createTextNode(' de ' + itens.length + ' conversados')); };
    const ol = el('ol', 'cad-lista');
    itens.forEach(([tema, pergunta], i) => {
      const li = el('li'), bt = el('button', 'cad-item'), q = el('span', 'cad-q'), ok = el('i', 'cad-ok');
      bt.type = 'button';
      q.append(el('b', null, tema), el('span', null, pergunta));
      ok.innerHTML = '<svg viewBox="0 0 32 32" aria-hidden="true"><path pathLength="1" d="M8 17 L14 23 L27 8"/></svg>';
      bt.append(el('span', 'cad-n', String(i + 1).padStart(2, '0')), q, ok);
      const marca = () => { li.classList.toggle('ok', feitos.has(i)); bt.setAttribute('aria-pressed', feitos.has(i) ? 'true' : 'false'); };
      bt.addEventListener('click', () => {
        if (feitos.has(i)) feitos.delete(i); else feitos.add(i);
        marca(); atualiza(); salva('cad', nome + ':' + i, feitos.has(i));
      });
      marca(); li.appendChild(bt); ol.appendChild(li);
    });
    box.append(top, ol, el('p', 'cad-pe mono', 'Toquem em cada tema quando ele for conversado'));
    atualiza();
  });

  /* ---------- 4. Os números: a conta de trás pra frente ---------- */
  (() => {
    const ins = $$('.calc input'); if (!ins.length) return;
    const v = Object.assign({ meta: 60000, ticket: 1500, fechamento: 25, qualificacao: 50, cpl: 25 }, D.numeros || {}, mem.numeros || {});
    const lerN = s => { const n = parseFloat(String(s).replace(/\./g, '').replace(',', '.').replace(/[^\d.]/g, '')); return isFinite(n) ? n : 0; };
    const fmt = n => n.toLocaleString('pt-BR', { maximumFractionDigits: 1 });
    ins.forEach(i => { i.value = fmt(v[i.dataset.k]); });
    const calcula = () => {
      const f = clamp(v.fechamento / 100, .001, 1), q = clamp(v.qualificacao / 100, .001, 1);
      const vendas = v.ticket > 0 ? Math.ceil(v.meta / v.ticket) : 0;
      const qual = Math.ceil(vendas / f), leads = Math.ceil(qual / q), verba = leads * v.cpl;
      $('#oLeads').textContent = leads.toLocaleString('pt-BR');
      $('#oQual').textContent = qual.toLocaleString('pt-BR');
      $('#oVendas').textContent = vendas.toLocaleString('pt-BR');
      $('#oFat').textContent = reais(v.meta);
      $('#oVerba').textContent = reais(verba) + '/mês';
      $('#oRet').textContent = verba > 0 && vendas > 0
        ? 'Custo por venda de ' + reais(verba / vendas) + '. Cada R$ 1 em anúncio precisa voltar R$ ' + (v.meta / verba).toLocaleString('pt-BR', { minimumFractionDigits: 2, maximumFractionDigits: 2 }) + ' em vendas.'
        : 'Preencham os campos para ver a conta.';
    };
    ins.forEach(i => {
      i.addEventListener('input', () => {
        v[i.dataset.k] = lerN(i.value);
        salva('numeros', i.dataset.k, v[i.dataset.k]);
        calcula();
      });
      i.addEventListener('focus', () => i.select());
      i.addEventListener('blur', () => { i.value = fmt(v[i.dataset.k]); });
    });
    calcula();
  })();

  /* ---------- 5. Acessos: lista que vai sendo marcada ---------- */
  (() => {
    const box = $('#acGrupos'); if (!box) return;
    const ids = [];
    const anel = $('#acAnel'), num = $('#acNum'), topo = $('#acTopo');
    const atualiza = () => {
      const n = ids.filter(id => mem.ac[id]).length;
      num.textContent = n + '/' + ids.length;
      anel.style.strokeDashoffset = 1 - n / ids.length;
      topo.classList.toggle('tudo', n === ids.length);
    };
    ACESSOS.forEach(([grupo, itens], g) => {
      const card = el('div', 'ac-grupo rv'), ul = el('ul');
      card.style.setProperty('--d', (g * .1) + 's');
      card.appendChild(el('span', 'mono', grupo));
      itens.forEach(([id, nome, como]) => {
        ids.push(id);
        const li = el('li', 'ac-item'), linha = el('div', 'ac-linha'), bt = el('button', 'ac-chk'), det = el('details');
        bt.type = 'button';
        bt.setAttribute('aria-label', nome + ': liberado');
        bt.innerHTML = '<svg viewBox="0 0 16 16" aria-hidden="true"><path d="M3 8.5 L6.5 12 L13 4.5"/></svg>';
        linha.append(bt, el('b', null, nome));
        det.append(el('summary', null, 'Como liberar'), el('p', null, como));
        const marca = () => { li.classList.toggle('ok', !!mem.ac[id]); bt.setAttribute('aria-pressed', mem.ac[id] ? 'true' : 'false'); };
        bt.addEventListener('click', () => { mem.ac[id] = !mem.ac[id]; marca(); atualiza(); salva('ac', id, mem.ac[id]); });
        marca(); li.append(linha, det); ul.appendChild(li);
      });
      card.appendChild(ul); box.appendChild(card);
    });
    atualiza();
    const email = D.email_acessos || 'contato@pedroselestrim.com';
    $('#acEmail').textContent = email;
    $('#acBm').textContent = D.meta_bm_id ? 'ID do nosso Business na Meta: ' + D.meta_bm_id : 'O ID do nosso Business na Meta vai no grupo do WhatsApp.';
    const txt = $('#copiarTxt');
    $('#copiar').addEventListener('click', async () => {
      try { await navigator.clipboard.writeText(email); txt.textContent = 'Copiado ✓'; }
      catch (e) { txt.textContent = 'Selecione e copie'; }
      setTimeout(() => { txt.textContent = 'Copiar'; }, 1800);
    });
  })();

  /* ---------- 6. Pitch de elevador: 3 minutos do térreo ao 15º ---------- */
  (() => {
    const elev = $('#elev'); if (!elev) return;
    const DUR = 180, ANDARES = 15;
    const poco = $('#poco'), cab = $('#cabine'), andar = $('#andar'), tempo = $('#tempo');
    const st = $('#elevStatus'), ir = $('#elevIr'), zera = $('#elevZera'), ding = $('#ding');
    const marcas = [];
    for (let k = 0; k <= ANDARES; k++) { const s = el('span', null, k ? String(k) : 'T'); poco.appendChild(s); marcas.push(s); }
    let gasto = 0, inicio = 0, rodando = false, raf = 0;
    const agora = () => (rodando ? gasto + (performance.now() - inicio) / 1000 : gasto);
    function desenha() {
      const t = agora(), p = clamp(t / DUR), a = Math.min(ANDARES, Math.floor(p * ANDARES + 1e-9));
      andar.textContent = a ? String(a) : 'T';
      const r = Math.max(0, Math.ceil(DUR - t));
      tempo.textContent = Math.floor(r / 60) + ':' + String(r % 60).padStart(2, '0');
      cab.style.setProperty('--p', p);
      marcas.forEach((m, k) => m.classList.toggle('on', k <= a));
      if (rodando && p >= 1) {
        rodando = false; gasto = DUR;
        elev.classList.remove('subindo'); elev.classList.add('chegou');
        st.textContent = 'Chegou'; ir.textContent = 'Apertar o 15'; ir.disabled = true; ding.hidden = false;
        return;
      }
      if (rodando) raf = requestAnimationFrame(desenha);
    }
    ir.addEventListener('click', () => {
      if (rodando) {
        gasto = agora(); rodando = false; cancelAnimationFrame(raf);
        elev.classList.remove('subindo'); st.textContent = 'Pausado'; ir.textContent = 'Continuar';
        desenha(); return;
      }
      rodando = true; inicio = performance.now();
      elev.classList.add('subindo'); st.textContent = 'Subindo'; ir.textContent = 'Pausar';
      desenha();
    });
    zera.addEventListener('click', () => {
      rodando = false; cancelAnimationFrame(raf); gasto = 0;
      elev.classList.remove('subindo', 'chegou'); st.textContent = 'Parado';
      ir.textContent = 'Apertar o 15'; ir.disabled = false; ding.hidden = true;
      desenha();
    });
    desenha();
  })();

  /* ---------- 7. O ritmo: rituais acendem os dias no calendário ---------- */
  (() => {
    const ol = $('#rituais'), grade = $('#calGrade'), cal = $('#cal'); if (!ol) return;
    ['Seg', 'Ter', 'Qua', 'Qui', 'Sex'].forEach(d => grade.appendChild(el('span', 'cal-dia', d)));
    const cels = Array.from({ length: 20 }, (_, i) => {
      const c = el('div', 'cal-cel'); c.append(el('span', null, i % 5 === 0 ? 'S' + (i / 5 + 1) : ''), el('span', 'pts'));
      grade.appendChild(c); return c;
    });
    RITUAIS.forEach(([id, freq, nome, desc, cor, quando], k) => {
      const li = el('li', 'rv'), f = el('span', 'freq'), t = el('div');
      li.tabIndex = 0; li.style.setProperty('--c', cor); li.style.setProperty('--d', (k * .06) + 's');
      f.append(el('i'), document.createTextNode(freq));
      t.append(el('b', null, nome), el('p', null, desc));
      li.append(f, t); ol.appendChild(li);
      cels.forEach((c, i) => { if (quando(Math.floor(i / 5), i % 5)) { const p = el('i'); p.dataset.r = id; p.style.setProperty('--c', cor); $('.pts', c).appendChild(p); } });
      const liga = on => { cal.classList.toggle('foco', on); li.classList.toggle('ativo', on); $$('.pts i', cal).forEach(p => p.classList.toggle('on', on && p.dataset.r === id)); };
      li.addEventListener('mouseenter', () => liga(true));
      li.addEventListener('mouseleave', () => liga(false));
      li.addEventListener('focus', () => liga(true));
      li.addEventListener('blur', () => liga(false));
    });
  })();

  /* ---------- 8. Revelação no scroll ---------- */
  const io = new IntersectionObserver(es => es.forEach(e => {
    if (e.isIntersecting) { e.target.classList.add('on'); io.unobserve(e.target); }
  }), { rootMargin: '0px 0px -12% 0px' });
  $$('.rv').forEach(n => (reduz ? n.classList.add('on') : io.observe(n)));

  /* ---------- 9. Cenas ligadas ao scroll ---------- */
  const cenas = [];
  const progresso = alvo => { const r = alvo.getBoundingClientRect(); return clamp((innerHeight * .58 - r.top) / Math.max(1, r.height)); };
  const estrelaHero = $('#estrelaHero');

  /* Cronograma: 12 semanas, com a semana 1 marcada como "hoje" */
  (() => {
    const fases = $('#fases'), grade = $('#semanas'); if (!fases) return;
    const fase = s => (s <= 2 ? 1 : s <= 4 ? 2 : s <= 8 ? 3 : 4);
    const sems = Array.from({ length: 12 }, (_, k) => {
      const s = el('span', 'sem'); s.dataset.f = fase(k + 1); s.append(el('span', null, 'S' + (k + 1)), el('i'));
      grade.appendChild(s); return s;
    });
    sems[0].classList.add('aqui');
    const itens = $$('.fase', fases), barra = $('#fasesLinha');
    cenas.push({ alvo: fases, fn: p => {
      barra.style.transform = `scaleY(${p})`;
      const sem = Math.floor(clamp(p * 1.06) * 12.001);
      sems.forEach((s, k) => s.classList.toggle('on', k < sem));
      itens.forEach(it => it.classList.toggle('on', sem > +it.dataset.de || (sem >= 12 && +it.dataset.de === 12) || (+it.dataset.de === 0 && p > .01)));
    } });
  })();

  /* ---------- 10. Laço principal: cenas, barra de progresso, seção atual ---------- */
  const secoes = $$('main [data-nome]'), prog = $('#prog'), sN = $('#secNum'), sNome = $('#secNome');
  const links = $$('.hdr-nav a');
  let pedido = false, secAtual = -1, secMax = 0;
  function tick() {
    pedido = false;
    const y = scrollY, vh = innerHeight, H = document.documentElement.scrollHeight - vh;
    prog.style.transform = `scaleX(${H > 0 ? y / H : 0})`;
    if (estrelaHero && !reduz) estrelaHero.style.transform = `rotate(${y * .07}deg)`;
    cenas.forEach(c => c.fn(reduz ? 1 : progresso(c.alvo)));
    let i = 0; secoes.forEach((s, k) => { if (s.getBoundingClientRect().top <= vh * .4) i = k; });
    if (i !== secAtual) {
      secAtual = i; secMax = Math.max(secMax, i); sN.textContent = String(i).padStart(2, '0'); sNome.textContent = secoes[i].dataset.nome;
      links.forEach(a => a.classList.toggle('ativo', a.getAttribute('href') === '#' + secoes[i].id));
    }
  }
  const pede = () => { if (!pedido) { pedido = true; requestAnimationFrame(tick); } };
  addEventListener('scroll', pede, { passive: true });
  addEventListener('resize', pede);
  tick();

  /* ---------- 11. Modo apresentação: ↑ ↓ pulam de etapa em etapa ---------- */
  const hdrH = () => $('.hdr').offsetHeight;
  function paradas() {
    const ys = [], vh = innerHeight, h0 = hdrH();
    secoes.forEach(s => {
      const topo = s.getBoundingClientRect().top + scrollY, alt = s.offsetHeight;
      ys.push(Math.max(0, topo - h0));
      // seções mais altas que a tela ganham paradas intermediárias (uma "tela" por vez)
      if (alt > vh * 1.15 && !s.querySelector('[data-parada]')) for (let y = topo - h0 + vh * .8; y < topo + alt - vh * .6; y += vh * .8) ys.push(y);
    });
    $$('[data-parada]').forEach(n => { const r = n.getBoundingClientRect(); ys.push(r.top + scrollY + r.height / 2 - vh * .55); });
    const ord = ys.map(Math.round).sort((a, b) => a - b), fim = [];
    ord.forEach(v => { if (!fim.length || v - fim[fim.length - 1] > 120) fim.push(v); });
    return fim;
  }
  function vai(dir) {
    const ys = paradas(), y = scrollY;
    const alvo = dir > 0 ? ys.find(v => v > y + 6) : [...ys].reverse().find(v => v < y - 6);
    if (alvo != null) scrollTo({ top: alvo, behavior: reduz ? 'auto' : 'smooth' });
  }
  addEventListener('keydown', e => {
    if (e.metaKey || e.ctrlKey || e.altKey) return;
    const t = e.target;
    if (t && t.closest && t.closest('input,textarea,select,[contenteditable],summary')) return;
    if (t && t.closest && t.closest('button') && (e.key === ' ' || e.key === 'Enter')) return;
    const prox = ['ArrowDown', 'ArrowRight', 'PageDown'].includes(e.key) || (e.key === ' ' && !e.shiftKey);
    const ant = ['ArrowUp', 'ArrowLeft', 'PageUp'].includes(e.key) || (e.key === ' ' && e.shiftKey);
    if (prox || ant) { e.preventDefault(); vai(prox ? 1 : -1); }
  });
  $('#ctlProx').addEventListener('click', () => vai(1));
  $('#ctlAnt').addEventListener('click', () => vai(-1));

  /* ---------- 12. Leitura: avisa o CRM quando o cliente abre, até onde foi e quanto
     tempo ficou. "Abrir para apresentar" não conta. ---------- */
  (() => {
    if (!S || !S.conta) return;
    let desde = document.visibilityState === 'visible' ? Date.now() : 0, soma = 0, abriu = false;
    const avisa = ev => {
      if (desde) { soma += Date.now() - desde; desde = document.visibilityState === 'visible' ? Date.now() : 0; }
      const corpo = JSON.stringify({ t: S.t, ev, secao: secoes[secMax].id, seg: Math.round(soma / 1000) });
      soma = 0;
      fetch(S.url, { method: 'POST', keepalive: true, headers: { 'Content-Type': 'application/json' }, body: corpo }).catch(() => {});
    };
    const abre = () => {
      if (abriu || document.visibilityState !== 'visible') return;
      abriu = true;
      let ja = false;
      try { const k = 'jp-onb-' + S.t; ja = sessionStorage.getItem(k) === '1'; sessionStorage.setItem(k, '1'); } catch (e) { /* aba anônima */ }
      if (!ja) avisa('abriu');
    };
    setTimeout(abre, 1200);
    document.addEventListener('visibilitychange', () => {
      if (document.visibilityState === 'visible') { if (!desde) desde = Date.now(); abre(); }
      else if (abriu) avisa('leu');
    });
  })();
})();
</script>
</body>
</html>
