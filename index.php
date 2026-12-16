<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Released APIs by SAP module – SAP Community Insights</title>
<meta name="description" content="Statistical overview of SAP's released ABAP Cloud APIs (Cloudification Repository), grouped by SAP module.">
<link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 64 64'%3E%3Cdefs%3E%3ClinearGradient id='g' x1='0' y1='0' x2='1' y2='1'%3E%3Cstop offset='0' stop-color='%231F4E79'/%3E%3Cstop offset='1' stop-color='%230B1E38'/%3E%3C/linearGradient%3E%3C/defs%3E%3Crect width='64' height='64' rx='14' fill='url%28%23g%29'/%3E%3Cpath d='M33.66 13.07A19 19 0 1 1 27.08 50.35' stroke='%23ffffff' stroke-width='6.5' fill='none' stroke-linecap='round'/%3E%3Cpath d='M23.97 49.22A19 19 0 0 1 14.15 25.50' stroke='%233fb8ae' stroke-width='6.5' fill='none' stroke-linecap='round'/%3E%3Cpath d='M15.55 22.50A19 19 0 0 1 30.34 13.07' stroke='%23e3b04b' stroke-width='6.5' fill='none' stroke-linecap='round'/%3E%3Crect x='24' y='33' width='4.4' height='8' rx='1.2' fill='%23fff' opacity='.75'/%3E%3Crect x='29.8' y='28' width='4.4' height='13' rx='1.2' fill='%23fff' opacity='.9'/%3E%3Crect x='35.6' y='23' width='4.4' height='18' rx='1.2' fill='%23e3b04b'/%3E%3C/svg%3E">
<link rel="apple-touch-icon" href="https://kalpabehera.in/wp-content/uploads/2026/12/sap-community-insights-icon.png">
<script src="https://cdn.jsdelivr.net/npm/d3@7"></script>
<style>
:root{--navy:#0f2747;--blue:#0070f2;--steel:#89d1ff;--light:#e8edf3;--line:#d9dee5;--bg:#f4f6f8;--card:#fff;--ink:#1b2430;--muted:#5f6b7a;--teal:#049f9a;--gold:#c87b00;--burg:#df1278;--forest:#75980b;--plum:#8b47d7;--terra:#da6c6c;--ocean:#168eff;--slate:#798c77;
--sans:-apple-system,BlinkMacSystemFont,"Segoe UI",Roboto,"Helvetica Neue",Arial,sans-serif}
*{box-sizing:border-box}
html,body{margin:0;background:var(--bg);color:var(--ink);font-family:var(--sans);font-size:15px;line-height:1.5;-webkit-font-smoothing:antialiased}
a{color:var(--blue)}
button{font:inherit}
.wrap{max-width:1240px;margin:0 auto;padding:20px}
/* site navigation */
.sitenav{position:sticky;top:0;z-index:100;background:#fff;border-bottom:1px solid var(--line)}
.sitenav .sn-in{max-width:1240px;margin:0 auto;padding:10px 20px;display:flex;align-items:center;gap:16px}
.sitenav .sn-brand{display:inline-flex;align-items:center;gap:10px;font-weight:600;font-size:17px;color:var(--navy);text-decoration:none;white-space:nowrap}
.sitenav .sn-brand svg{border-radius:6px}
.sitenav .sn-links{margin-left:auto;display:flex;gap:4px;overflow-x:auto;scrollbar-width:none}
.sitenav .sn-links::-webkit-scrollbar{display:none}
.sitenav .sn-links a{font-size:15px;font-weight:500;color:#3d4a5c;text-decoration:none;padding:7px 12px;border-radius:4px;white-space:nowrap}
.sitenav .sn-links a:hover,.sitenav .sn-links a.on{background:var(--light);color:var(--navy)}
.sitenav .sn-links a.on{font-weight:600;box-shadow:inset 0 -2px 0 var(--gold)}
@media (max-width:560px){.sitenav .sn-brand span{display:none}.sitenav .sn-links a{padding:6px 9px;font-size:14px}}
/* hero */
.hero{background:var(--navy);color:#fff;border-radius:6px;border-left:6px solid var(--gold);padding:34px 40px;margin:8px 0 18px}
.hero .kick{font-size:12px;font-weight:600;letter-spacing:.16em;text-transform:uppercase;color:#e3c27f;margin:0 0 10px}
.hero h1{font-size:clamp(28px,4vw,40px);line-height:1.12;font-weight:600;margin:0 0 10px;letter-spacing:-.01em}
.hero .intro{font-size:17px;color:#d5deea;max-width:860px;margin:0 0 10px}
.hero .lede{font-size:15px;color:#b8c7d9;margin:0}
.hero .lede b{color:#fff}
.edsw{display:inline-flex;background:rgba(255,255,255,.08);border:1px solid rgba(255,255,255,.25);border-radius:6px;padding:3px;margin:4px 0 14px;gap:3px}
.edsw a{color:#d5deea;text-decoration:none;font-size:14px;font-weight:600;padding:7px 16px;border-radius:4px}
.edsw a:hover{background:rgba(255,255,255,.12);color:#fff}
.edsw a.on{background:#fff;color:var(--navy)}
.src{display:inline-block;font-size:11.5px;font-weight:600;border-radius:3px;padding:1px 7px;white-space:nowrap}
.s0{background:#e3ebf4;color:#14325c}.s1{background:#e0f0ee;color:#047b77}.s2{background:#efe9f6;color:#4b3470}.s3{background:#f6ecd9;color:#7a5413}
.p3{background:#e8ebef;color:#3d4a5c}
.loading{padding:60px 20px;text-align:center;color:var(--muted);font-size:15px}
/* cards */
.card{background:var(--card);border:1px solid var(--line);border-radius:6px;padding:22px 24px;margin:0 0 18px;position:relative}
.h2{font-size:19px;font-weight:600;color:var(--navy);margin:0 0 4px;display:flex;align-items:center;gap:10px}
.h2::before{content:"";width:4px;height:18px;background:var(--mk,var(--blue));flex:none}
.note{font-size:13.5px;color:var(--muted);margin:0 0 14px}
.grid2{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:18px}
.grid2>.card{margin:0}
.grid2+.card,.grid2+.grid2{margin-top:18px}
@media (max-width:900px){.grid2{grid-template-columns:1fr}}
/* KPIs */
.kpis{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:14px;margin:0 0 18px}
@media (max-width:1050px){.kpis{grid-template-columns:repeat(2,minmax(0,1fr))}}
@media (max-width:560px){.kpis{grid-template-columns:repeat(2,minmax(0,1fr))}}
.kpi{background:#fff;border:1px solid var(--line);border-radius:6px;padding:16px 16px 14px;position:relative;cursor:pointer;text-align:left;color:inherit;overflow:hidden}
.kpi::before{content:"";position:absolute;left:0;right:0;top:0;height:3px;background:var(--k)}
.kpi:hover,.kpi:focus-visible{box-shadow:0 0 0 1px var(--k);outline:none}
.kpi .l{font-size:12.5px;color:var(--muted);font-weight:500}
.kpi .v{font-size:28px;font-weight:600;color:var(--k);line-height:1.15;margin:4px 0 2px;font-variant-numeric:tabular-nums}
.kpi .s{font-size:12px;color:var(--muted)}
.kpi .go{display:block;font-size:12px;color:var(--blue);margin-top:6px;font-weight:500}
/* filters */
.filters{display:flex;flex-wrap:wrap;gap:12px;align-items:flex-end}
.field{min-width:0;display:flex;flex-direction:column;gap:4px;font-size:12.5px;color:var(--muted);font-weight:500;flex:1 1 11rem}
.field.q{flex:2 1 16rem}
.field select,.field input{font:inherit;font-size:14px;color:var(--ink);background:#fff;border:1px solid var(--line);border-radius:4px;padding:8px 10px;min-width:0}
.field select:focus,.field input:focus{outline:none;border-color:var(--blue);box-shadow:0 0 0 3px rgba(31,78,121,.15)}
.btn{background:var(--navy);color:#fff;border:0;border-radius:4px;padding:9px 16px;cursor:pointer;font-weight:500;font-size:14px}
.btn:hover{background:var(--blue)}
/* module groups */
.groups{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:14px}
@media (max-width:900px){.groups{grid-template-columns:1fr}}
.grp{border:1px solid var(--line);border-radius:6px;padding:14px 16px;border-top:3px solid var(--gc)}
.grp-h{display:flex;align-items:baseline;justify-content:space-between;gap:10px;margin:0 0 8px;cursor:pointer}
.grp-h b{font-size:15px;color:var(--navy)}
.grp-h span{font-size:13px;color:var(--muted);font-variant-numeric:tabular-nums}
.grp-h:hover b{color:var(--blue);text-decoration:underline}
.grp.sel{background:#f7f9fb;box-shadow:0 0 0 1px var(--gc)}
.mods{display:flex;flex-wrap:wrap;gap:6px}
.mod{display:inline-flex;align-items:center;gap:6px;border:1px solid var(--line);background:#fff;border-radius:4px;padding:4px 8px;font-size:13px;cursor:pointer;color:var(--ink)}
.mod code{font-family:ui-monospace,SFMono-Regular,Menlo,Consolas,monospace;font-size:12px;font-weight:700;color:#fff;background:var(--gc);border-radius:3px;padding:1px 5px}
.mod em{font-style:normal;color:var(--muted);font-variant-numeric:tabular-nums}
.mod:hover{border-color:var(--gc)}
.mod.sel{background:var(--light);border-color:var(--gc);box-shadow:inset 0 0 0 1px var(--gc)}
.mod.zero{opacity:.45}
/* horizontal bars */
.hb{display:flex;flex-direction:column;gap:3px}
.hrow{display:grid;grid-template-columns:minmax(8rem,38%) 1fr auto;gap:10px;align-items:center;padding:3px 6px;border-radius:4px;cursor:pointer;border:0;background:none;text-align:left;color:inherit;width:100%}
.hrow:hover{background:#f0f3f7}
.hrow.sel{background:var(--light);outline:1px solid #b8c6d6}
.hrow .lab{font-size:13px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;display:flex;align-items:center;gap:6px}
.hrow .lab code{font-family:ui-monospace,SFMono-Regular,Menlo,Consolas,monospace;font-size:11.5px;font-weight:700;color:var(--navy);background:var(--light);border-radius:3px;padding:0 4px;flex:none}
.hrow .track{height:14px;background:#eef1f5;border-radius:2px;display:flex;overflow:hidden}
.hrow .seg{height:100%}
.hrow .val{font-size:12.5px;font-variant-numeric:tabular-nums;white-space:nowrap}
.hrow .val b{font-weight:600}
.hrow .val i{font-style:normal;color:var(--muted)}
.legend{display:flex;flex-wrap:wrap;gap:6px 14px;font-size:12.5px;color:var(--muted);margin:0 0 10px}
.legend button{display:inline-flex;align-items:center;gap:6px;border:0;background:none;padding:2px 4px;border-radius:4px;cursor:pointer;color:inherit;font-size:12.5px}
.legend button:hover{background:#f0f3f7}
.legend button.sel{background:var(--light);color:var(--navy);font-weight:600}
.legend i{width:10px;height:10px;border-radius:2px;display:inline-block}
.more{margin-top:8px;font-size:13px;background:none;border:1px solid var(--line);border-radius:4px;padding:5px 10px;cursor:pointer;color:var(--navy)}
/* donut */
.donut-wrap{display:flex;gap:22px;align-items:center;flex-wrap:wrap}
.donut-wrap svg{flex:none}
.donut-wrap path{cursor:pointer}
.dleg{display:flex;flex-direction:column;gap:8px;flex:1 1 12rem}
.dleg button{display:grid;grid-template-columns:12px 1fr auto;gap:10px;align-items:center;border:1px solid var(--line);background:#fff;border-radius:4px;padding:8px 10px;cursor:pointer;text-align:left;color:inherit;font-size:13.5px}
.dleg button:hover{border-color:var(--blue)}
.dleg button.sel{background:var(--light);box-shadow:inset 0 0 0 1px var(--blue)}
.dleg i{width:12px;height:12px;border-radius:2px}
.dleg b{font-variant-numeric:tabular-nums}
.dleg small{display:block;color:var(--muted);font-size:12px}
/* heatmap */
.heat{overflow-x:auto}
.heat table{border-collapse:separate;border-spacing:3px;width:100%;min-width:640px;font-size:12.5px}
.heat th{font-weight:600;color:#3d4a5c;padding:4px 6px;text-align:center;white-space:nowrap;background:none!important}
.heat th.r{text-align:left;cursor:pointer}
.heat th.r:hover{color:var(--blue);text-decoration:underline}
.heat th.c{cursor:pointer;font-size:12px}
.heat th.c:hover{color:var(--blue);text-decoration:underline}
.heat td{text-align:center;border-radius:3px;padding:7px 4px;cursor:pointer;font-variant-numeric:tabular-nums;min-width:58px}
.heat td:hover{outline:2px solid var(--navy)}
.heat td.z{cursor:default;color:#b5bfcc}
.heat td.z:hover{outline:none}
.heat td.sel{outline:2px solid var(--gold)}
/* list */
.lf{display:flex;flex-wrap:wrap;gap:6px;align-items:center;margin:0 0 12px;font-size:13px;color:var(--muted)}
.lchip{display:inline-flex;align-items:center;gap:6px;background:var(--light);border:1px solid #cfd8e3;color:var(--ink);border-radius:4px;padding:3px 8px;cursor:pointer;font-size:13px}
.lchip:hover{background:#dde5ee}
.lall{background:#fff;border:1px solid #cfd8e3;color:var(--navy);border-radius:4px;padding:3px 8px;cursor:pointer;font-size:13px}
.tw{overflow-x:auto;border:1px solid var(--line);border-radius:4px}
table.list{border-collapse:collapse;width:100%;font-size:13px}
table.list th{background:#eef1f5;color:#3d4a5c;text-align:left;font-weight:600;padding:0;white-space:nowrap;position:sticky;top:0}
table.list th button{all:unset;cursor:pointer;display:block;padding:9px 10px}
table.list th button:hover{color:var(--navy);text-decoration:underline}
table.list th[aria-sort] button::after{content:" ▾";color:var(--blue)}
table.list th[aria-sort="ascending"] button::after{content:" ▴"}
table.list td{padding:7px 10px;border-top:1px solid #edf0f3;vertical-align:top}
table.list tbody tr:nth-child(even) td{background:#fafbfc}
table.list tbody tr:hover td{background:#eef3f8}
td.nm{font-family:ui-monospace,SFMono-Regular,Menlo,Consolas,monospace;font-size:12.5px;font-weight:600;color:var(--navy);word-break:break-all;min-width:260px}
td.nm .ds{display:block;font-family:var(--sans);font-weight:400;font-size:12.5px;color:var(--muted);word-break:normal;margin-top:2px;line-height:1.35}
td .lnk{all:unset;cursor:pointer;color:var(--blue)}
td .lnk:hover{text-decoration:underline}
td.sc{font-family:ui-monospace,SFMono-Regular,Menlo,Consolas,monospace;font-size:12px;color:var(--muted)}
td.su{font-family:ui-monospace,SFMono-Regular,Menlo,Consolas,monospace;font-size:12px;color:var(--muted);max-width:260px;word-break:break-word}
.pill{display:inline-block;font-size:11.5px;font-weight:600;border-radius:3px;padding:1px 7px;white-space:nowrap}
.p0{background:#e0f0ee;color:#047b77}.p1{background:#f6ecd9;color:#7a5413}.p2{background:#f3e3e5;color:#6e2430}
.pager{display:flex;align-items:center;gap:10px;justify-content:flex-end;margin-top:10px;font-size:13px;color:var(--muted)}
.pager button{background:#fff;border:1px solid #cfd8e3;border-radius:4px;padding:5px 12px;cursor:pointer;color:var(--navy)}
.pager button:disabled{opacity:.4;cursor:default}
.empty{padding:26px;text-align:center;color:var(--muted)}
details.method{background:#fff;border:1px solid var(--line);border-radius:6px;padding:14px 20px;margin:0 0 18px;font-size:14px;color:#3d4a5c}
details.method summary{cursor:pointer;font-weight:600;color:var(--navy)}
details.method li{margin:4px 0}
.foot{font-size:12.5px;color:var(--muted);border-top:1px solid var(--line);padding:16px 0 4px;margin-top:8px}
.tip{position:fixed;z-index:200;pointer-events:none;background:#fff;border:1px solid var(--line);border-radius:4px;box-shadow:0 6px 18px rgba(15,39,71,.15);padding:8px 10px;font-size:12.5px;max-width:300px;display:none}
.tip b{display:block;color:var(--navy);margin-bottom:2px}
.flash{animation:fl 1.2s ease-out}
@keyframes fl{0%{box-shadow:0 0 0 3px rgba(192,138,43,.6)}100%{box-shadow:0 0 0 0 rgba(192,138,43,0)}}

td.nm[data-i]{cursor:pointer}
td.nm[data-i]:hover,td.nm[data-i]:focus-visible{color:var(--blue);outline:none}
td.nm[data-i]:hover .ds{color:var(--ink)}
tr.open td{background:var(--light)!important}
tr.open td.nm{box-shadow:inset 3px 0 0 var(--teal)}
tr.code td{background:#f7f9fb!important;padding:0 10px 12px}
.codebox{border:1px solid var(--line);border-left:4px solid var(--teal);border-radius:4px;background:#0f2747;overflow:hidden}
.codehead{display:flex;justify-content:space-between;align-items:center;gap:10px;padding:7px 12px;background:#14325c;color:#d5deea;font-size:12.5px;font-weight:500}
.codehead .copy{background:#fff;color:var(--navy);border:0;border-radius:3px;padding:3px 10px;font-size:12px;font-weight:600;cursor:pointer}
.codebox pre{margin:0;padding:12px 14px;overflow-x:auto;font-family:ui-monospace,SFMono-Regular,Menlo,Consolas,monospace;font-size:12.5px;line-height:1.55;color:#e8edf3;white-space:pre}
.codebox .k{color:#8ec5ff;font-weight:600}.codebox .s{color:#e3c27f}.codebox .c{color:#8ea3ba;font-style:italic}
.codenote{margin:0;padding:6px 12px 8px;background:#14325c;color:#9fb1c6;font-size:11.5px}
@media (max-width:640px){.field,.field.q{flex:1 1 100%;min-width:0}.filters .btn{width:100%}.hero{padding:26px 22px}.card{padding:18px 16px}.hrow{grid-template-columns:minmax(6rem,42%) 1fr auto}}
@media print{.sitenav,.filters{display:none}}
</style>
<style id="xl-css">
.xl-btn{float:right;display:inline-flex;align-items:center;gap:6px;margin:0 0 8px 12px;background:#1d6f42;color:#fff!important;border:1px solid #1d6f42;border-radius:4px;padding:6px 12px;font:600 14px -apple-system,BlinkMacSystemFont,"Segoe UI",Roboto,Arial,sans-serif;cursor:pointer;line-height:1.2}
.xl-btn:hover{background:#185c37}.xl-btn[disabled]{opacity:.7;cursor:progress}
.xl-btn svg{flex:none}
@media(prefers-color-scheme:dark){.xl-btn{background:#21a366;border-color:#21a366}}
.xl-btn{width:34px;height:32px;justify-content:center;padding:0!important;gap:0}.xl-btn span{display:none}.xl-btn[disabled]{width:auto;padding:6px 12px!important;gap:6px}.xl-btn[disabled] span{display:inline}
@media print{.xl-btn{display:none}}
</style>
</head>
<body>
<header class="fx-shell" id="sitenav"><div class="fx-shell-in"><a class="fx-brand" href="/" aria-label="SAP Community Insights home"><svg width="28" height="28" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 64 64"><defs><linearGradient id="sng" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#1F4E79"/><stop offset="1" stop-color="#0B1E38"/></linearGradient></defs><rect width="64" height="64" rx="14" fill="url(#sng)"/><path d="M33.66 13.07A19 19 0 1 1 27.08 50.35" stroke="#ffffff" stroke-width="6.5" fill="none" stroke-linecap="round"/><path d="M23.97 49.22A19 19 0 0 1 14.15 25.50" stroke="#3fb8ae" stroke-width="6.5" fill="none" stroke-linecap="round"/><path d="M15.55 22.50A19 19 0 0 1 30.34 13.07" stroke="#e3b04b" stroke-width="6.5" fill="none" stroke-linecap="round"/><rect x="24" y="33" width="4.4" height="8" rx="1.2" fill="#fff" opacity=".75"/><rect x="29.8" y="28" width="4.4" height="13" rx="1.2" fill="#fff" opacity=".9"/><rect x="35.6" y="23" width="4.4" height="18" rx="1.2" fill="#e3b04b"/></svg><span>SAP Community Insights</span></a><span class="fx-sep" aria-hidden="true"></span><span class="fx-app">Released APIs</span><nav class="fx-nav" aria-label="Site"><a href="/">Home</a><a href="/rap-dashboard/">RAP</a><a href="/cap-dashboard/">CAP</a><a href="/ai-dashboard/">AI</a><a href="/integration-dashboard/">Integration</a><a href="/abap-keyword/">ABAP Keywords</a><a href="/released-apis-dashboard/" class="on" aria-current="page">Released APIs</a></nav><details class="fx-menu"><summary aria-label="Open site menu"><svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M4 7h16M4 12h16M4 17h16"/></svg></summary><nav aria-label="Site menu"><a href="/">Home</a><a href="/rap-dashboard/">RAP</a><a href="/cap-dashboard/">CAP</a><a href="/ai-dashboard/">AI</a><a href="/integration-dashboard/">Integration</a><a href="/abap-keyword/">ABAP Keywords</a><a href="/released-apis-dashboard/" class="on" aria-current="page">Released APIs</a></nav></details></div></header>
<script>try{if(window.self!==window.top){var n=document.getElementById("sitenav");n.parentNode.removeChild(n);}}catch(e){}</script>

<main class="wrap">
  <header class="hero">
    <p class="kick" id="kick">SAP S/4HANA Cloud · ABAP Cloud, remote APIs and events</p>
    <h1>Released APIs Dashboard</h1>
    <div class="edsw" id="edsw" aria-label="Edition"><a href="?edition=public" data-ed="public">Public Edition</a><a href="?edition=private" data-ed="private">Private Edition</a></div>
    <p class="intro" id="intro">Loading data…</p>
    <p class="lede" id="lede"></p>
  </header>

  <section class="kpis" id="kpis"></section>

  <section class="card" id="filters-card">
    <div class="filters">
      <label class="field">Module area<select id="f-group"></select></label>
      <label class="field">SAP module<select id="f-module"></select></label>
      <label class="field">Object type<select id="f-type"></select></label>
      <label class="field">Source<select id="f-source"></select></label>
      <label class="field">Release state<select id="f-state"></select></label>
      <label class="field q">Search names, descriptions or components<input id="f-q" type="search" placeholder="e.g. sales order, I_SALESORDER, SD-SLS" autocomplete="off"></label>
      <button class="btn" id="f-clear" type="button">Clear filters</button>
    </div>
  </section>

  <section class="card" id="groups-card" style="--mk:var(--gold)">
    <h2 class="h2">SAP modules at a glance</h2>
    <p class="note">Objects grouped into module areas. Select an area or a module to filter the dashboard and list its objects.</p>
    <div class="groups" id="groups"></div>
  </section>

  <div class="grid2">
    <section class="card" id="module-card" style="--mk:var(--blue)">
      <h2 class="h2">Objects by SAP module</h2>
      <p class="note">Number of objects per module, divided by release state. Select a module to list its objects.</p>
      <div class="legend" id="module-legend"></div>
      <div class="hb" id="module-chart"></div>
    </section>
    <section class="card" id="type-card" style="--mk:var(--teal)">
      <h2 class="h2">Objects by type</h2>
      <p class="note">Number of objects per ABAP object type, with the share of the current view. Select a type to list its objects.</p>
      <div class="hb" id="type-chart"></div>
    </section>
  </div>

  <div class="grid2">
    <section class="card" id="source-card" style="--mk:var(--plum)">
      <h2 class="h2">Objects by source</h2>
      <p class="note">Released for ABAP Cloud (SAP's Cloudification Repository), remote APIs and business events (SAP Business Accelerator Hub), and CDS views, BAdIs and business object interfaces that the Hub lists for key users and analytics but that are not released for ABAP Cloud. Select a source to list its objects.</p>
      <div class="hb" id="source-chart"></div>
    </section>
    <section class="card" id="state-card" style="--mk:var(--burg)">
      <h2 class="h2">Release state</h2>
      <p class="note">Share of objects that are released, deprecated (with a named successor where available) or not to be released. Select a segment to list those objects.</p>
      <div class="donut-wrap" id="state-chart"></div>
    </section>
  </div>

  <section class="card" id="comp-card" style="--mk:var(--teal);margin-top:18px">
      <h2 class="h2" id="comp-title">Leading application components</h2>
      <p class="note" id="comp-note">The application components with the most objects. Select a component to list its objects.</p>
      <div class="hb" id="comp-chart"></div>
    </section>

  <section class="card" id="heat-card" style="--mk:var(--ocean);margin-top:18px">
    <h2 class="h2">Object types by module</h2>
    <p class="note">The largest modules in the current view against the most common object types. Darker cells indicate more objects. Select a cell to list those objects, or a module or type heading to filter by it.</p>
    <div class="heat" id="heat"></div>
  </section>

  <section class="card" id="list-card" style="--mk:var(--forest)">
    <button type="button" class="xl-btn" id="xl-apis" title="Export to Excel" aria-label="Export to Excel"><svg aria-hidden="true" viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 3H6a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V9z"/><path d="M14 3v6h6M8 13l4 5M12 13l-4 5"/></svg><span>Excel</span></button><h2 class="h2">All objects in the current view</h2>
    <p class="note" id="list-note"></p>
    <div class="lf" id="list-filters"></div>
    <div class="tw"><table class="list">
      <thead><tr>
        <th data-k="name"><button type="button">Object</button></th>
        <th data-k="type"><button type="button">Type</button></th>
        <th data-k="module"><button type="button">Module</button></th>
        <th data-k="comp"><button type="button">Application component</button></th>
        <th data-k="src"><button type="button">Source</button></th>
        <th data-k="state"><button type="button">State</button></th>
        <th data-k="succ"><button type="button">Successor</button></th>
      </tr></thead>
      <tbody id="list"></tbody>
    </table></div>
    <div class="pager" id="pager"></div>
  </section>

  <details class="method">
    <summary>Methodology</summary>
    <ul>
      <li><b>Released for ABAP Cloud</b>: SAP's Cloudification Repository (<a href="https://github.com/SAP/abap-atc-cr-cv-s4hc" target="_blank" rel="noopener">SAP/abap-atc-cr-cv-s4hc</a> on GitHub), files <code>objectReleaseInfoLatest.json</code> (Public Edition) and <code>objectReleaseInfo_PCELatest.json</code> (Private Edition), as published on <span id="asof"></span>. It lists ABAP objects released for ABAP Cloud development (C1 contract) with their release state. In Private Edition, "Not to be released (stable)" marks classic APIs that SAP keeps stable for classic ABAP extensions.</li>
      <li><b>Remote APIs, business events and key-user content</b>: SAP Business Accelerator Hub public catalogue (<a href="https://api.sap.com" target="_blank" rel="noopener">api.sap.com</a>), retrieved on <span id="hubasof"></span>. Public Edition uses the SAP S/4HANA Cloud Public Edition packages; Private Edition uses the SAP S/4HANA (on-premise) API and event packages, which apply to Private Edition, plus the Private Edition CDS view, BAdI and business object interface packages. CDS views, BAdIs and business object interfaces already in the released list are not repeated; the remainder are shown as "Key user and analytics".</li>
      <li>For released objects, the SAP module is the first segment of the application component (for example, <code>SD</code> in <code>SD-SLS-SO</code>). Hub items carry no application component: CDS views take the module of their Hub package, and remote APIs, events and BAdIs are assigned by keywords in their title or name; items that cannot be assigned reliably are shown as "Not assigned". Module names and the module areas are an editorial grouping.</li>
      <li>Descriptions: where SAP's Hub publishes a title for an object, that title is shown. Otherwise the line is derived from SAP naming conventions (object type, prefixes and suffixes such as <code>I_</code>, <code>C_</code>, <code>TP</code>, <code>VH</code>, and the words in the name, expanded using SAP's standard abbreviations); where a name cannot be read reliably, only the kind of object is stated. Remote APIs and events show SAP's title and description.</li>
      <li>Code examples are generated from the object's type and name to show its typical use (ABAP SQL, EML, typing, BAdI implementation, OData or SOAP calls, event subscriptions). They are illustrative: entity sets, fields, aliases, service bindings and topics are shown as placeholders in angle brackets.</li>
    </ul>
  </details>

  <p class="foot">SAP Community Insights · Independent project, not affiliated with SAP SE. SAP, ABAP and SAP S/4HANA are trademarks or registered trademarks of SAP SE in Germany and other countries.</p>
</main>
<div class="tip" id="tip"></div>

<script>
function run(D) {
  const fmt = d3.format(','), pct = (a, b) => b ? Math.round(a / b * 1000) / 10 : 0;
  const STATE_COL = ['#049f9a', '#c87b00', '#df1278', '#798c77'];
  const SRC_COL = ['#0070f2', '#049f9a', '#8b47d7', '#c87b00'];
  const EDN = D.edition === 'private' ? 'Private Edition' : 'Public Edition';
  const GROUP_COL = {'Finance': '#0070f2', 'Logistics and Supply Chain': '#049f9a', 'Cross-Application and Technology': '#8b47d7', 'Industry and Line-of-Business': '#da6c6c', 'Not assigned': '#798c77'};
  const PAL = ['#0070f2', '#049f9a', '#c87b00', '#df1278', '#75980b', '#8b47d7', '#da6c6c', '#168eff', '#798c77', '#047b77', '#a5741f', '#6e2430', '#5e9a6e', '#8b6fb3', '#d07a52'];
  const compMod = D.comps.map(c => c.split('-')[0]);
  const compSub = D.comps.map(c => c.split('-').slice(0, 2).join('-'));
  const HINT = {
    'Interface view': 'reusable CDS view of the virtual data model', 'Consumption view': 'CDS view built for a specific app or service',
    'Remote API view': 'CDS view exposed for remote APIs', 'Abstract entity': 'CDS structure for action parameters or business events',
    'Extension include': 'CDS include for adding custom fields', 'Reuse view': 'restricted CDS reuse view', 'Private view': 'internal helper CDS view',
    'Custom entity': 'CDS entity with ABAP-implemented query', 'Text view': 'language-dependent texts', 'Value help': 'CDS value help',
    'Transactional (RAP) interface view': 'CDS view of a RAP business object', 'Analytical cube': 'CDS cube for analytics',
    'Analytical query': 'CDS query for analytics', 'Data extraction view': 'CDS view for data extraction', 'CDS entity': 'CDS entity',
    'RAP behaviour definition': 'behaviour of a RAP business object, usable with EML', 'RAP behaviour definition (abstract entity)': 'typed structure for RAP action parameters or events',
    'Class': 'ABAP class', 'Exception class': 'ABAP exception class', 'Interface': 'ABAP interface', 'BAdI interface': 'interface for implementing a BAdI',
    'BAdI definition': 'extension point for custom logic', 'Structure or table': 'ABAP Dictionary structure or table', 'Table type': 'ABAP Dictionary table type',
    'Data element': 'ABAP Dictionary field type', 'Domain': 'value range of a field', 'Function module': 'remote or local function module',
    'Authorisation object': 'authorisation check object', 'ATC check': 'ABAP Test Cockpit check', 'ATC check category': 'ABAP Test Cockpit check category',
    'ATC check variant': 'ABAP Test Cockpit check variant', 'Email template': 'template for outgoing emails', 'Message class': 'collection of system messages', 'Transformation': 'XSLT or simple transformation'};
  function oneLiner(t, role, ph) {
    const r = role || D.typeLabels[D.types[t]].replace(/s$/, '');
    if (ph) return role ? r + ': ' + ph : ph;
    return r + ' – ' + (HINT[role] || 'released ABAP object');
  }
  const rows = D.rows.map(r => { const d = oneLiner(r[1], D.roles[r[6]], r[7]); return {n: r[0], t: r[1], c: r[2], s: r[3], st: r[4], su: r[5] || '', d, src: r[8] || 0, role: D.roles[r[6]] || '', m: compMod[r[2]], sub: compSub[r[2]], lc: (r[0] + ' ' + D.comps[r[2]] + ' ' + (r[7] || '')).toLowerCase()}; });
  const F = {group: '', module: '', comp: '', type: '', source: '', state: '', q: ''};
  const LABEL = {group: 'Module area', module: 'Module', comp: 'Component', type: 'Type', source: 'Source', state: 'State', q: 'Search'};
  const ui = {sort: 'name', dir: 1, page: 0, per: 50, modulesAll: false, typesAll: false};
  const esc = s => String(s).replace(/[&<>"']/g, c => ({'&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;'}[c]));
  const tLabel = i => D.typeLabels[D.types[i]];
  const mName = m => D.modules[m] || m;
  document.getElementById('asof').textContent = new Date(D.asOf + 'T00:00:00Z').toLocaleDateString('en-GB', {day: 'numeric', month: 'long', year: 'numeric'});

  function match(r, skip) {
    if (skip !== 'group' && F.group && D.groupOf[r.m] !== F.group) return false;
    if (skip !== 'module' && F.module && r.m !== F.module) return false;
    if (skip !== 'comp' && F.comp && r.sub !== F.comp) return false;
    if (skip !== 'type' && F.type && D.types[r.t] !== F.type) return false;
    if (skip !== 'state' && F.state !== '' && r.st !== +F.state) return false;
    if (skip !== 'source' && F.source !== '' && r.src !== +F.source) return false;
    if (skip !== 'q' && F.q && !r.lc.includes(F.q)) return false;
    return true;
  }
  const filtered = skip => rows.filter(r => match(r, skip));
  function count(list, key) { const m = new Map(); list.forEach(r => { const k = key(r); m.set(k, (m.get(k) || 0) + 1); }); return m; }

  function set(key, val, scroll) {
    const same = F[key] === val;
    F[key] = same ? '' : val;
    if (key === 'group' && F.group && F.module && D.groupOf[F.module] !== F.group) { F.module = ''; F.comp = ''; }
    if (key === 'module' && F.module) { if (F.group && D.groupOf[F.module] !== F.group) F.group = ''; if (F.comp && F.comp.split('-')[0] !== F.module) F.comp = ''; }
    if (key === 'comp' && F.comp && F.module && F.comp.split('-')[0] !== F.module) F.module = '';
    ui.page = 0; render();
    if (scroll !== false && !same) go('list-card');
  }
  function setMany(obj) { Object.assign(F, obj); ui.page = 0; render(); go('list-card'); }
  function go(id) { const el = document.getElementById(id); el.scrollIntoView({behavior: 'smooth', block: 'start'}); el.classList.remove('flash'); void el.offsetWidth; el.classList.add('flash'); }

  // tooltip
  const tip = document.getElementById('tip');
  document.addEventListener('pointermove', e => {
    const t = e.target.closest('[data-tip]');
    if (!t) { tip.style.display = 'none'; return; }
    tip.innerHTML = t.getAttribute('data-tip');
    tip.style.display = 'block';
    const w = tip.offsetWidth, h = tip.offsetHeight;
    tip.style.left = Math.min(window.innerWidth - w - 8, e.clientX + 14) + 'px';
    tip.style.top = Math.max(8, e.clientY - h - 12) + 'px';
  });

  // ---------- filters ----------
  const selG = document.getElementById('f-group'), selM = document.getElementById('f-module'), selT = document.getElementById('f-type'), selS = document.getElementById('f-state'), selSrc = document.getElementById('f-source'), inQ = document.getElementById('f-q');
  function fillSelects() {
    selG.innerHTML = '<option value="">All module areas</option>' + Object.keys(D.groups).map(g => `<option value="${esc(g)}">${esc(g)}</option>`).join('');
    const mc = count(rows, r => r.m);
    selM.innerHTML = '<option value="">All modules</option>' + Object.keys(D.modules).filter(m => mc.get(m)).sort().map(m => `<option value="${m}">${m} – ${esc(mName(m))}</option>`).join('');
    const tc = count(rows, r => D.types[r.t]);
    selT.innerHTML = '<option value="">All object types</option>' + [...tc].sort((a, b) => b[1] - a[1]).map(([t]) => `<option value="${t}">${esc(D.typeLabels[t])} (${t})</option>`).join('');
    const stc = count(rows, r => r.st);
    selS.innerHTML = '<option value="">All states</option>' + D.states.map((s, i) => stc.get(i) ? `<option value="${i}">${s}</option>` : '').join('');
    selSrc.innerHTML = '<option value="">All sources</option>' + D.sources.map((s, i) => `<option value="${i}">${s}</option>`).join('');
  }
  fillSelects();
  selG.onchange = () => { F.group = selG.value; if (F.group && F.module && D.groupOf[F.module] !== F.group) { F.module = ''; F.comp = ''; } ui.page = 0; render(); };
  selM.onchange = () => { F.module = selM.value; F.comp = ''; if (F.module && F.group && D.groupOf[F.module] !== F.group) F.group = ''; ui.page = 0; render(); };
  selT.onchange = () => { F.type = selT.value; ui.page = 0; render(); };
  selS.onchange = () => { F.state = selS.value; ui.page = 0; render(); };
  selSrc.onchange = () => { F.source = selSrc.value; ui.page = 0; render(); };
  let qt; inQ.oninput = () => { clearTimeout(qt); qt = setTimeout(() => { F.q = inQ.value.trim().toLowerCase(); ui.page = 0; render(); }, 200); };
  document.getElementById('f-clear').onclick = () => { Object.keys(F).forEach(k => F[k] = ''); inQ.value = ''; ui.page = 0; render(); };

  // ---------- KPIs ----------
  function kpis(cur) {
    const st = count(cur, r => r.st), tc = count(cur, r => D.types[r.t]);
    const rel = st.get(0) || 0, dep = st.get(1) || 0;
    const relOf = t => cur.filter(r => D.types[r.t] === t && r.st === 0 && r.src === 0).length;
    const srcN = i => cur.filter(r => r.src === i).length;
    const apiN = cur.filter(r => r.src === 1);
    const tiles = [
      ['Objects in view', fmt(cur.length), 'Across ' + new Set(cur.map(r => r.m)).size + ' modules', 'List all objects', '#0070f2', () => go('list-card')],
      ['Released for ABAP Cloud', fmt(cur.filter(r => r.src === 0 && r.st === 0).length), 'Objects for code inside the system', 'List released objects', '#049f9a', () => setMany({source: '0', state: '0'})],
      ['Remote APIs', fmt(apiN.length), ['API_ODATAV4', 'API_ODATA', 'API_SOAP', 'API_REST'].map(t => fmt(apiN.filter(r => D.types[r.t] === t).length) + ' ' + ({API_ODATAV4: 'OData V4', API_ODATA: 'OData V2', API_SOAP: 'SOAP', API_REST: 'REST'})[t]).filter(x => !x.startsWith('0 ')).join(' · '), 'List remote APIs', '#168eff', () => set('source', '1')],
      ['Business events', fmt(srcN(2)), 'Event groups for remote systems', 'List business events', '#8b47d7', () => set('source', '2')],
      ['Key user and analytics', fmt(srcN(3)), 'CDS views and BAdIs not released for ABAP Cloud', 'List these objects', '#c87b00', () => set('source', '3')],
      ['Deprecated', fmt(dep), fmt(cur.filter(r => r.st === 1 && r.su).length) + ' with a named successor', 'List deprecated objects', '#df1278', () => set('state', '1')],
      ['Released CDS entities', fmt(relOf('CDS_STOB')), 'The virtual data model', 'List CDS entities', '#75980b', () => setMany({type: 'CDS_STOB', state: '0', source: '0'})],
      ['Released RAP business objects', fmt(relOf('BDEF')), 'Behaviour definitions for EML', 'List behaviour definitions', '#da6c6c', () => setMany({type: 'BDEF', state: '0', source: '0'})],
    ];
    const box = document.getElementById('kpis'); box.innerHTML = '';
    tiles.forEach(([l, v, s, g, c, fn]) => {
      const b = document.createElement('button'); b.type = 'button'; b.className = 'kpi'; b.style.setProperty('--k', c);
      b.innerHTML = `<span class="l">${l}</span><div class="v">${v}</div><span class="s">${s}</span><span class="go">${g} →</span>`;
      b.onclick = fn; box.append(b);
    });
  }

  // ---------- module areas ----------
  function groups() {
    const cur = filtered('module').filter(r => match(r, 'group') || true);
    const base = rows.filter(r => match(r, 'group') && match(r, 'module'));
    const mc = count(rows.filter(r => match(r, 'module') && match(r, 'group')), r => r.m);
    const box = document.getElementById('groups'); box.innerHTML = '';
    Object.entries(D.groups).forEach(([g, mods]) => {
      const c = GROUP_COL[g];
      const tot = mods.reduce((a, m) => a + (mc.get(m) || 0), 0);
      const div = document.createElement('div'); div.className = 'grp' + (F.group === g ? ' sel' : ''); div.style.setProperty('--gc', c);
      const h = document.createElement('div'); h.className = 'grp-h'; h.innerHTML = `<b>${esc(g)}</b><span>${fmt(tot)} objects</span>`;
      h.onclick = () => set('group', g); h.setAttribute('data-tip', `<b>${esc(g)}</b>${fmt(tot)} objects in ${mods.filter(m => mc.get(m)).length} modules<br>Select to filter by this area`);
      const ms = document.createElement('div'); ms.className = 'mods';
      mods.filter(m => D.modules[m]).sort((a, b) => (mc.get(b) || 0) - (mc.get(a) || 0)).forEach(m => {
        const n = mc.get(m) || 0;
        if (!n && !rows.some(r => r.m === m)) return;
        const b = document.createElement('button'); b.type = 'button'; b.className = 'mod' + (F.module === m ? ' sel' : '') + (n ? '' : ' zero');
        b.innerHTML = `<code>${m}</code>${esc(mName(m))} <em>${fmt(n)}</em>`;
        b.setAttribute('data-tip', `<b>${m} – ${esc(mName(m))}</b>${fmt(n)} objects in the current view`);
        b.onclick = () => set('module', m);
        ms.append(b);
      });
      div.append(h, ms); box.append(div);
    });
  }

  // ---------- module chart (stacked by state) ----------
  function moduleChart() {
    const cur = filtered('module');
    const by = new Map();
    cur.forEach(r => { const a = by.get(r.m) || [0, 0, 0, 0]; a[r.st]++; by.set(r.m, a); });
    let list = [...by].map(([m, a]) => ({m, a, t: a[0] + a[1] + a[2] + a[3]})).sort((x, y) => y.t - x.t);
    const total = list.length, max = list.length ? list[0].t : 1;
    if (!ui.modulesAll) list = list.slice(0, 15);
    if (F.module && !list.some(x => x.m === F.module) && by.get(F.module)) { const a = by.get(F.module); list.push({m: F.module, a, t: a[0] + a[1] + a[2] + a[3]}); }
    const leg = document.getElementById('module-legend');
    leg.innerHTML = D.states.map((s, i) => !rows.some(r => r.st === i) ? '' : `<button type="button" data-st="${i}" class="${F.state === String(i) ? 'sel' : ''}"><i style="background:${STATE_COL[i]}"></i>${s}</button>`).join('');
    leg.querySelectorAll('button').forEach(b => b.onclick = () => set('state', b.dataset.st));
    const box = document.getElementById('module-chart'); box.innerHTML = '';
    if (!list.length) { box.innerHTML = '<div class="empty">No objects match the current filters.</div>'; return; }
    list.forEach(x => {
      const b = document.createElement('button'); b.type = 'button'; b.className = 'hrow' + (F.module === x.m ? ' sel' : '');
      const segs = x.a.map((v, i) => v ? `<span class="seg" style="width:${v / max * 100}%;background:${STATE_COL[i]}"></span>` : '').join('');
      b.innerHTML = `<span class="lab"><code>${x.m}</code>${esc(mName(x.m))}</span><span class="track">${segs}</span><span class="val"><b>${fmt(x.t)}</b></span>`;
      b.setAttribute('data-tip', `<b>${x.m} – ${esc(mName(x.m))}</b>${fmt(x.a[0])} released · ${fmt(x.a[1])} deprecated · ${fmt(x.a[2])} not to be released${x.a[3] ? ' · ' + fmt(x.a[3]) + ' not to be released (stable)' : ''}<br>Select to list these objects`);
      b.onclick = () => set('module', x.m); box.append(b);
    });
    if (total > 15) { const m = document.createElement('button'); m.type = 'button'; m.className = 'more'; m.textContent = ui.modulesAll ? 'Show the 15 largest modules' : `Show all ${total} modules`; m.onclick = () => { ui.modulesAll = !ui.modulesAll; moduleChart(); }; box.append(m); }
  }

  // ---------- generic horizontal bars ----------
  function bars(boxId, items, opts) {
    const box = document.getElementById(boxId); box.innerHTML = '';
    if (!items.length) { box.innerHTML = '<div class="empty">No objects match the current filters.</div>'; return; }
    const max = items[0].v || 1;
    items.forEach((x, i) => {
      const b = document.createElement('button'); b.type = 'button'; b.className = 'hrow' + (opts.sel === x.k ? ' sel' : '');
      const c = PAL[i % PAL.length];
      b.innerHTML = `<span class="lab">${x.code ? `<code>${esc(x.code)}</code>` : ''}${esc(x.label)}</span><span class="track"><span class="seg" style="width:${x.v / max * 100}%;background:linear-gradient(90deg,${c},${c}b3)"></span></span><span class="val"><b>${fmt(x.v)}</b>${x.extra ? ' <i>· ' + x.extra + '</i>' : ''}</span>`;
      b.setAttribute('data-tip', `<b>${esc(x.tipTitle || x.label)}</b>${fmt(x.v)} objects${x.tip ? '<br>' + x.tip : ''}<br>Select to list these objects`);
      b.onclick = () => opts.click(x); box.append(b);
    });
    if (opts.more) box.append(opts.more);
  }
  function typeChart() {
    const cur = filtered('type'), n = cur.length;
    let list = [...count(cur, r => D.types[r.t])].sort((a, b) => b[1] - a[1]);
    const total = list.length;
    if (!ui.typesAll) list = list.slice(0, 12);
    let more = null;
    if (total > 12) { more = document.createElement('button'); more.type = 'button'; more.className = 'more'; more.textContent = ui.typesAll ? 'Show the 12 most common types' : `Show all ${total} types`; more.onclick = () => { ui.typesAll = !ui.typesAll; typeChart(); }; }
    bars('type-chart', list.map(([t, v]) => ({k: t, code: t, label: D.typeLabels[t], v, extra: pct(v, n) + '%', tipTitle: D.typeLabels[t] + ' (' + t + ')'})), {sel: F.type, click: x => set('type', x.k), more});
  }
  function compChart() {
    const cur = filtered('comp');
    const list = [...count(cur, r => r.sub)].sort((a, b) => b[1] - a[1]).slice(0, 12);
    document.getElementById('comp-title').textContent = F.module ? `Application components in ${F.module}` : 'Leading application components';
    document.getElementById('comp-note').textContent = F.module ? `The components of ${mName(F.module)} with the most objects in the current view. Select a component to list its objects.` : 'The application components with the most objects in the current view. Select a component to list its objects; select a module elsewhere to see its components.';
    bars('comp-chart', list.map(([c, v]) => ({k: c, code: c, label: mName(c.split('-')[0]), v, tipTitle: c + ' (' + mName(c.split('-')[0]) + ')'})), {sel: F.comp, click: x => set('comp', x.k)});
  }

  function sourceChart() {
    const cur = filtered('source'), n = cur.length, c = count(cur, r => r.src);
    const items = D.sources.map((s, i) => ({k: String(i), label: s, v: c.get(i) || 0, extra: pct(c.get(i) || 0, n) + '%'})).filter(x => x.v).sort((a, b) => b.v - a.v);
    bars('source-chart', items, {sel: F.source, click: x => set('source', x.k)});
  }

  // ---------- state donut ----------
  function stateChart() {
    const cur = filtered('state'), st = count(cur, r => r.st), n = cur.length;
    const data = D.states.map((s, i) => ({i, s, v: st.get(i) || 0}));
    const box = document.getElementById('state-chart'); box.innerHTML = '';
    const size = 190, r = size / 2;
    const svg = d3.select(box).append('svg').attr('width', size).attr('height', size).attr('role', 'img').attr('aria-label', 'Release state of objects');
    const g = svg.append('g').attr('transform', `translate(${r},${r})`);
    const arc = d3.arc().innerRadius(r * .6).outerRadius(r - 2), arcH = d3.arc().innerRadius(r * .6).outerRadius(r);
    const pie = d3.pie().value(d => d.v).sort(null).padAngle(.012);
    g.selectAll('path').data(pie(data.filter(d => d.v))).join('path').attr('d', d => (F.state === String(d.data.i) ? arcH : arc)(d))
      .attr('fill', d => STATE_COL[d.data.i]).attr('opacity', d => F.state === '' || F.state === String(d.data.i) ? 1 : .35)
      .attr('data-tip', d => `<b>${d.data.s}</b>${fmt(d.data.v)} objects (${pct(d.data.v, n)}%)<br>Select to list these objects`)
      .on('click', (e, d) => set('state', String(d.data.i)));
    g.append('text').attr('text-anchor', 'middle').attr('dy', '-0.1em').style('font-size', '24px').style('font-weight', 600).style('fill', '#0f2747').text(pct(st.get(0) || 0, n) + '%');
    g.append('text').attr('text-anchor', 'middle').attr('dy', '1.4em').style('font-size', '12px').style('fill', '#5f6b7a').text('released');
    const leg = document.createElement('div'); leg.className = 'dleg';
    data.forEach(d => {
      if (!rows.some(r => r.st === d.i)) return;
      const b = document.createElement('button'); b.type = 'button'; b.className = F.state === String(d.i) ? 'sel' : '';
      const note = d.i === 1 ? `${fmt(cur.filter(x => x.st === 1 && x.su).length)} with a named successor` : d.i === 0 ? 'Released, or active on the Hub' : d.i === 3 ? 'Classic API kept stable for classic ABAP' : 'Explicitly excluded from release';
      b.innerHTML = `<i style="background:${STATE_COL[d.i]}"></i><span>${d.s}<small>${note}</small></span><b>${fmt(d.v)}</b>`;
      b.onclick = () => set('state', String(d.i)); leg.append(b);
    });
    box.append(leg);
  }

  // ---------- heatmap ----------
  function heat() {
    const cur = filtered('heat');
    const mods = [...count(cur, r => r.m)].sort((a, b) => b[1] - a[1]).slice(0, 12).map(x => x[0]);
    const types = [...count(cur, r => D.types[r.t])].sort((a, b) => b[1] - a[1]).slice(0, 8).map(x => x[0]);
    const cell = new Map(); cur.forEach(r => { const k = r.m + '|' + D.types[r.t]; cell.set(k, (cell.get(k) || 0) + 1); });
    const max = Math.max(1, ...mods.flatMap(m => types.map(t => cell.get(m + '|' + t) || 0)));
    const col = d3.scaleSequential(t => d3.interpolateRgb('#eef3f8', '#0070f2')(Math.sqrt(t))).domain([0, max]);
    const box = document.getElementById('heat');
    if (!mods.length) { box.innerHTML = '<div class="empty">No objects match the current filters.</div>'; return; }
    let h = '<table><thead><tr><th></th>' + types.map(t => `<th class="c" data-t="${t}" data-tip="<b>${esc(D.typeLabels[t])}</b>Select to filter by this type">${esc(D.typeLabels[t])}</th>`).join('') + '</tr></thead><tbody>';
    mods.forEach(m => {
      h += `<tr><th class="r" data-m="${m}" data-tip="<b>${m} – ${esc(mName(m))}</b>Select to filter by this module"><code>${m}</code> ${esc(mName(m))}</th>`;
      types.forEach(t => {
        const v = cell.get(m + '|' + t) || 0;
        const bg = v ? col(v) : '#f7f8fa', fg = v / max > .35 ? '#fff' : '#1b2430';
        const sel = F.module === m && F.type === t ? ' sel' : '';
        h += v ? `<td class="${sel}" style="background:${bg};color:${fg}" data-m="${m}" data-t="${t}" data-tip="<b>${m} · ${esc(D.typeLabels[t])}</b>${fmt(v)} objects<br>Select to list these objects">${fmt(v)}</td>` : '<td class="z">–</td>';
      });
      h += '</tr>';
    });
    box.innerHTML = h + '</tbody></table>';
    box.querySelectorAll('td[data-m]').forEach(td => td.onclick = () => { const same = F.module === td.dataset.m && F.type === td.dataset.t; setMany(same ? {module: '', type: ''} : {module: td.dataset.m, type: td.dataset.t, comp: F.comp && F.comp.split('-')[0] === td.dataset.m ? F.comp : '', group: ''}); });
    box.querySelectorAll('th[data-m]').forEach(th => th.onclick = () => set('module', th.dataset.m));
    box.querySelectorAll('th[data-t]').forEach(th => th.onclick = () => set('type', th.dataset.t));
  }


  // ---------- illustrative code example per object ----------
  function codeExample(r) {
    const N = r.n, n = r.n.toLowerCase(), T = D.types[r.t], role = r.role;
    const dep = r.st === 1 ? `" Note: ${N} is deprecated${r.su ? '; use ' + r.su.split(',')[0].replace(/^Concept: /, '') + ' instead' : ''}.\n` :
                r.st === 2 ? `" Note: ${N} is not to be released; do not use it in ABAP Cloud code.\n` : '';
    const cls = (body) => `CLASS zcl_demo DEFINITION PUBLIC FINAL CREATE PUBLIC.\n  PUBLIC SECTION.\n    INTERFACES if_oo_adt_classrun.\nENDCLASS.\n\nCLASS zcl_demo IMPLEMENTATION.\n  METHOD if_oo_adt_classrun~main.\n${body.split('\n').map(l => '    ' + l).join('\n')}\n  ENDMETHOD.\nENDCLASS.`;
    let c;
    const host = D.edition === 'private' ? 'https://<s4-host>:<port>' : 'https://<my-tenant>-api.s4hana.cloud.sap';
    if (r.src === 3 && T === 'CDS_STOB') {
      return dep + `" ${N} is listed on the SAP Business Accelerator Hub for key users and analytics;\n" it is not in SAP's released-objects list for ABAP Cloud in this edition.\n" Key user: use it as the primary data source in the Custom CDS Views app, e.g.\n@EndUserText.label: 'Custom view on ${N}'\ndefine view entity YY1_Custom_View as select from ${N}\n{\n  key <key_field>,\n      <field>\n}\n" Analytical queries (C_...Q) can also be consumed directly in SAP Analytics Cloud\n" or the analytical SAP Fiori apps.`;
    }
    if (r.src === 3 && T === 'BADI_DEF') {
      return dep + `" ${N} is listed on the SAP Business Accelerator Hub as an extension point for key users;\n" it is not in SAP's released-objects list for ABAP Cloud in this edition.\n" Key user: open the Custom Logic app, create an implementation for ${N}\n" and write the method body, for example:\nIF <importing_parameter>-<field> IS INITIAL.\n  <changing_parameter>-<field> = '<value>'.\nENDIF.`;
    }
    switch (T) {
      case 'API_ODATA':
        c = `" OData V2 API ${N}\n" 1. HTTP call with a communication user from the communication arrangement:\n" GET ${host}/sap/opu/odata/sap/${N}/<EntitySet>?$top=10&$format=json\n" 2. ABAP Cloud: download the EDMX file from the SAP Business Accelerator Hub,\n"    create a Service Consumption Model (OData) from it, then:\nDATA(lo_dest) = cl_http_destination_provider=>create_by_comm_arrangement(\n                  comm_scenario = '<communication_scenario>'\n                  service_id    = '<outbound_service>' ).\nDATA(lo_http) = cl_web_http_client_manager=>create_by_http_destination( lo_dest ).\nDATA(lo_proxy) = /iwbep/cl_cp_factory_remote=>create_v2_remote_proxy(\n  is_proxy_model_key       = VALUE #( repository_id       = 'DEFAULT'\n                                      proxy_model_id      = '<consumption_model>'\n                                      proxy_model_version = '0001' )\n  io_http_client           = lo_http\n  iv_relative_service_root = '/sap/opu/odata/sap/${N}/' ).`;
        break;
      case 'API_ODATAV4': {
        const m = N.match(/^(?:CE_)?(.+?)_(\d{4})$/);
        const path = m ? `/sap/opu/odata4/sap/<service_binding>/srvd_a2x/sap/${m[1].toLowerCase()}/${m[2]}/` : `/sap/opu/odata4/sap/<service_binding>/srvd_a2x/sap/<service>/0001/`;
        c = `" OData V4 API ${N}\n" 1. HTTP call with a communication user from the communication arrangement:\n" GET ${host}${path}<EntitySet>?$top=10\n" 2. ABAP Cloud: download the EDMX file from the SAP Business Accelerator Hub,\n"    create a Service Consumption Model (OData V4) from it, then:\nDATA(lo_dest) = cl_http_destination_provider=>create_by_comm_arrangement(\n                  comm_scenario = '<communication_scenario>'\n                  service_id    = '<outbound_service>' ).\nDATA(lo_http) = cl_web_http_client_manager=>create_by_http_destination( lo_dest ).\nDATA(lo_proxy) = /iwbep/cl_cp_factory_remote=>create_v4_remote_proxy(\n  is_proxy_model_key       = VALUE #( repository_id       = 'DEFAULT'\n                                      proxy_model_id      = '<consumption_model>'\n                                      proxy_model_version = '0001' )\n  io_http_client           = lo_http\n  iv_relative_service_root = '${path}' ).`;
        break;
      }
      case 'API_SOAP':
        c = `" SOAP API ${N}\n" Download the WSDL from the SAP Business Accelerator Hub.\n" ABAP Cloud: create a Service Consumption Model (Web Service) from the WSDL,\n" then call the generated proxy class:\nDATA(lo_dest) = cl_soap_destination_provider=>create_by_comm_arrangement(\n                  comm_scenario = '<communication_scenario>' ).\nDATA(lo_proxy) = NEW <generated_proxy_class>( destination = lo_dest ).\nlo_proxy-><operation>(\n  EXPORTING input  = <request>\n  IMPORTING output = DATA(ls_response) ).\n" Asynchronous (outbound) services are configured in a communication arrangement\n" and received by the target system, e.g. through SAP Integration Suite.`;
        break;
      case 'API_REST':
        c = `" REST API ${N}\n" See the API reference on the SAP Business Accelerator Hub for paths and payloads.\n" GET ${host}/<path>\n" Authorization: Bearer <token>\nDATA(lo_dest) = cl_http_destination_provider=>create_by_comm_arrangement(\n                  comm_scenario = '<communication_scenario>' ).\nDATA(lo_http) = cl_web_http_client_manager=>create_by_http_destination( lo_dest ).\nDATA(lo_resp) = lo_http->execute( if_web_http_client=>get ).`;
        break;
      case 'EVENT': {
        const obj = N.replace(/^(?:CE_|OP_)?/, '').replace(/_?EVENTS?$/, '').toLowerCase();
        c = `" Business events: ${N}\n" Enable the events in the Enterprise Event Enablement app (channel to SAP Event Mesh\n" or SAP Integration Suite, advanced event mesh), then subscribe to a topic such as:\n"   sap/s4/beh/${obj}/v1/<Object>/<Created|Changed>/v1\n" Example payload (CloudEvents format):\n{\n  "type": "sap.s4.beh.${obj}.v1.<Object>.<Created>.v1",\n  "source": "/default/sap.s4.beh/<system_id>",\n  "id": "<uuid>",\n  "data": { "<KeyField>": "<value>" }\n}`;
        break;
      }
      case 'CDS_STOB':
        if (role === 'Value help') c = `" Use ${N} as a value help in your own CDS view entity\ndefine view entity ZI_Demo as select from <your_source>\n{\n  @Consumption.valueHelpDefinition: [{ entity: { name: '${N}', element: '<key_field>' } }]\n  key <your_field> as <alias>\n}`;
        else if (role === 'Extension include') c = `" Add a custom field through the released extension include\nextend view entity ${N} with\n{\n  <persistence>.zz_custom_field as ZZCustomField\n}`;
        else if (role === 'Abstract entity') c = `" Use ${N} as a typed structure, e.g. for an action parameter or event payload\nDATA ls_data TYPE ${n}.\n\n" In a behaviour definition:\n" action myAction parameter ${N};`;
        else if (role === 'Analytical query' || role === 'Analytical cube') c = `" Analytical ${role === 'Analytical query' ? 'queries' : 'cubes'} are consumed through the analytical engine,\n" e.g. by exposing ${N} in a service definition for an analytical UI:\ndefine service ZUI_Demo_Analytics {\n  expose ${N};\n}`;
        else if (role === 'Custom entity') c = `" Custom entities are read through a RAP service, not ABAP SQL\ndefine service ZUI_Demo {\n  expose ${N};\n}`;
        else c = cls(`" Read data through the released CDS view\n" (if the view has parameters, pass them: FROM ${n}( p_<name> = <value> ))\nSELECT * FROM ${n}\n  INTO TABLE @DATA(lt_result)\n  UP TO 10 ROWS.\n\nout->write( lt_result ).`);
        break;
      case 'BDEF':
        if (role.includes('abstract')) c = `" ${N} types the parameter or result of a RAP action or event\nDATA ls_param TYPE ${n}.\n\n" In a behaviour definition:\n" action myAction parameter ${N};`;
        else c = cls(`" Read instances of the RAP business object with EML\nREAD ENTITIES OF ${n}\n  ENTITY <root_entity_alias>\n  ALL FIELDS WITH VALUE #( ( %key-<key_field> = '<key_value>' ) )\n  RESULT DATA(lt_result)\n  FAILED DATA(ls_failed)\n  REPORTED DATA(ls_reported).\n\nout->write( lt_result ).`);
        break;
      case 'CLAS':
        if (role === 'Exception class') c = cls(`TRY.\n    " call an API that raises ${N}\n  CATCH ${n} INTO DATA(lx_error).\n    out->write( lx_error->get_text( ) ).\nENDTRY.`);
        else c = cls(`" Typing a reference to the released class\nDATA lo_object TYPE REF TO ${n}.\n\n" Obtain the instance as documented for ${N}\n" (constructor, factory method or static method), e.g.:\n" lo_object = ${n}=>get_instance( ).`);
        break;
      case 'INTF':
        if (role === 'BAdI interface' || /BADI/.test(N)) c = `" Implement ${N} in a BAdI implementation class\nCLASS zcl_demo_badi_impl DEFINITION PUBLIC FINAL CREATE PUBLIC.\n  PUBLIC SECTION.\n    INTERFACES if_badi_interface.\n    INTERFACES ${n}.\nENDCLASS.\n\nCLASS zcl_demo_badi_impl IMPLEMENTATION.\n  " implement the methods of ${n} here\nENDCLASS.`;
        else c = cls(`" Program against the released interface\nDATA lo_ref TYPE REF TO ${n}.\n\n" Obtain an implementation as documented for ${N}, then call its methods:\n" lo_ref->method( ... ).`);
        break;
      case 'BADI_DEF':
        c = `" ${N} is an extension point. In ADT:\n" 1. Create an enhancement implementation (New > Other > BAdI Enhancement Implementation)\n" 2. Add a BAdI implementation for definition ${N}\n" 3. Implement the generated class:\nCLASS zcl_demo_badi DEFINITION PUBLIC FINAL CREATE PUBLIC.\n  PUBLIC SECTION.\n    INTERFACES if_badi_interface.\n    INTERFACES <badi_interface_of_${n}>.\nENDCLASS.`;
        break;
      case 'TABL': c = cls(`" Typing a variable with the released structure or table type\nDATA ls_data TYPE ${n}.\nDATA lt_data TYPE STANDARD TABLE OF ${n} WITH EMPTY KEY.\n\nout->write( ls_data ).`); break;
      case 'TTYP': c = cls(`DATA lt_data TYPE ${n}.\n\nout->write( |Rows: { lines( lt_data ) }| ).`); break;
      case 'DTEL': c = cls(`DATA lv_value TYPE ${n}.\n\nout->write( lv_value ).`); break;
      case 'DOMA': c = `" Domains are not used directly in ABAP code.\n" Reference ${N} in a custom data element (ADT: New > Data Element),\n" or use a released data element that is based on it:\n" DATA lv_value TYPE <data_element_using_${n}>.`; break;
      case 'FUNC': c = cls(`CALL FUNCTION '${N}'\n  EXPORTING\n    <parameter> = <value>\n  IMPORTING\n    <parameter> = <result>\n  EXCEPTIONS\n    OTHERS      = 1.\nIF sy-subrc <> 0.\n  out->write( 'Call failed' ).\nENDIF.`); break;
      case 'SUSO': c = `AUTHORITY-CHECK OBJECT '${N}'\n  ID '<auth_field>' FIELD <value>\n  ID 'ACTVT'        FIELD '03'.   " 03 = display; check the object's fields\nIF sy-subrc <> 0.\n  " not authorised\nENDIF.`; break;
      case 'MSAG': c = `MESSAGE ID '${N}' TYPE 'E' NUMBER '<number>' INTO DATA(lv_text).`; break;
      case 'XSLT': c = `CALL TRANSFORMATION ${n}\n  SOURCE <source> = <data>\n  RESULT XML DATA(lv_xml).`; break;
      case 'CHKO': case 'CHKC': case 'CHKV':
        c = `" ${N} is used in ABAP Test Cockpit configuration, not in code.\n" ADT: Run As > ABAP Test Cockpit With... and select the check variant,\n" or reference it in your ATC configuration${T === 'CHKV' ? ' as the global check variant' : ''}.`; break;
      default:
        c = `" ${N} (${T}) is a released repository object of type "${D.typeLabels[T]}".\n" Reference it from your ABAP Cloud development objects as documented by SAP.`;
    }
    return dep + c;
  }


  const KW = /\b(CLASS|DEFINITION|PUBLIC|FINAL|CREATE|SECTION|INTERFACES|ENDCLASS|IMPLEMENTATION|METHOD|ENDMETHOD|DATA|TYPE|REF|TO|STANDARD|TABLE|OF|WITH|EMPTY|KEY|SELECT|FROM|INTO|UP|ROWS|TRY|CATCH|ENDTRY|READ|ENTITIES|ENTITY|ALL|FIELDS|VALUE|RESULT|FAILED|REPORTED|CALL|FUNCTION|EXPORTING|IMPORTING|EXCEPTIONS|OTHERS|IF|ENDIF|AUTHORITY-CHECK|OBJECT|ID|FIELD|MESSAGE|NUMBER|TRANSFORMATION|SOURCE|XML|define|view|entity|as|select|from|key|extend|with|service|expose|action|parameter)\b/g;
  function hl(code) {
    return code.split('\n').map(line => {
      const ci = line.indexOf('"');
      const head = ci >= 0 ? line.slice(0, ci) : line, tail = ci >= 0 ? line.slice(ci) : '';
      let h = esc(head).replace(/('[^']*'|\|[^|]*\|)/g, '<span class="s">$1</span>').replace(KW, '<span class="k">$1</span>');
      return h + (tail ? '<span class="c">' + esc(tail) + '</span>' : '');
    }).join('\n');
  }

  // ---------- list ----------
  const SORT = {
    name: r => r.n, type: r => tLabel(r.t), module: r => r.m, comp: r => D.comps[r.c], src: r => r.src, state: r => r.st, succ: r => r.su || '￿'
  };
  document.querySelectorAll('table.list th').forEach(th => th.querySelector('button').onclick = () => {
    const k = th.dataset.k; ui.dir = ui.sort === k ? -ui.dir : 1; ui.sort = k; ui.page = 0; list();
  });
  function listFilters() {
    const box = document.getElementById('list-filters'); box.innerHTML = '';
    const act = Object.keys(F).filter(k => F[k] !== '');
    if (!act.length) { box.textContent = 'No filters applied; all objects are shown.'; return; }
    box.append(document.createTextNode('Filtered by'));
    act.forEach(k => {
      let v = F[k];
      if (k === 'state') v = D.states[+v]; else if (k === 'source') v = D.sources[+v]; else if (k === 'type') v = D.typeLabels[v]; else if (k === 'module') v = v + ' – ' + mName(v); else if (k === 'q') v = inQ.value.trim();
      const b = document.createElement('button'); b.type = 'button'; b.className = 'lchip'; b.innerHTML = `${LABEL[k]}: ${esc(v)} <span aria-hidden="true">✕</span>`;
      b.title = 'Remove this filter'; b.onclick = () => { F[k] = ''; if (k === 'q') inQ.value = ''; ui.page = 0; render(); };
      box.append(b);
    });
    if (act.length > 1) { const c = document.createElement('button'); c.type = 'button'; c.className = 'lall'; c.textContent = 'Clear all'; c.onclick = () => document.getElementById('f-clear').click(); box.append(c); }
  }
  function list() {
    const cur = filtered().slice();
    const key = SORT[ui.sort];
    cur.sort((a, b) => { const x = key(a), y = key(b); return (x < y ? -1 : x > y ? 1 : a.n < b.n ? -1 : 1) * ui.dir; });
    window.apiExportRows = () => cur.map(r => ({'Object': r.n, 'Description': r.d, 'Type': tLabel(r.t), 'Type code': D.types[r.t], 'Module': r.m, 'Module name': mName(r.m), 'Application component': D.comps[r.c], 'Software component': D.swcs[r.s], 'Source': D.sources[r.src], 'State': D.states[r.st], 'Successor': r.su || '', 'Code example': codeExample(r)}));
    document.querySelectorAll('table.list th').forEach(th => { if (th.dataset.k === ui.sort) th.setAttribute('aria-sort', ui.dir > 0 ? 'ascending' : 'descending'); else th.removeAttribute('aria-sort'); });
    const pages = Math.max(1, Math.ceil(cur.length / ui.per)); ui.page = Math.min(ui.page, pages - 1);
    const slice = cur.slice(ui.page * ui.per, ui.page * ui.per + ui.per);
    document.getElementById('list-note').textContent = `${fmt(cur.length)} objects match the current view. Each object shows SAP's title or a one-line description derived from its name; select an object to see an illustrative code example. Select a column heading to sort, or a type, module or component to filter by it.`;
    const tb = document.getElementById('list');
    tb.innerHTML = slice.length ? slice.map((r, i) => `<tr><td class="nm" data-i="${i}" tabindex="0" role="button" aria-expanded="false" title="Show code example">${esc(r.n)}<span class="ds">${esc(r.d)}</span></td><td><button class="lnk" data-k="type" data-v="${D.types[r.t]}">${esc(tLabel(r.t))}</button></td><td><button class="lnk" data-k="module" data-v="${r.m}" title="${esc(mName(r.m))}">${r.m}</button></td><td class="sc"><button class="lnk" data-k="comp" data-v="${r.sub}">${esc(D.comps[r.c])}</button></td><td><button class="lnk src s${r.src}" data-k="source" data-v="${r.src}" title="${esc(D.swcs[r.s])}">${esc(D.sources[r.src])}</button></td><td><span class="pill p${r.st}">${D.states[r.st]}</span></td><td class="su">${esc(r.su || '')}</td></tr>`).join('') : '<tr><td colspan="7" class="empty">No objects match the current filters.</td></tr>';
    tb.querySelectorAll('.lnk').forEach(b => b.onclick = () => { if (F[b.dataset.k] !== b.dataset.v) set(b.dataset.k, b.dataset.v, false); });
    const toggleCode = (b) => {
      const tr = b.closest('tr'), open = tr.nextElementSibling && tr.nextElementSibling.classList.contains('code');
      if (open) { tr.nextElementSibling.remove(); tr.classList.remove('open'); b.setAttribute('aria-expanded', 'false'); b.title = 'Show code example'; return; }
      const r = slice[+b.dataset.i], code = codeExample(r);
      const row = document.createElement('tr'); row.className = 'code';
      row.innerHTML = `<td colspan="7"><div class="codebox"><div class="codehead"><span>Example: using ${esc(r.n)}</span><button type="button" class="copy">Copy</button></div><pre><code>${hl(code)}</code></pre><p class="codenote">Illustrative example. Names in angle brackets are placeholders; check the object's details in ADT or on the SAP Business Accelerator Hub.</p></div></td>`;
      row.querySelector('.copy').onclick = (e) => { navigator.clipboard && navigator.clipboard.writeText(code).then(() => { e.target.textContent = 'Copied'; setTimeout(() => e.target.textContent = 'Copy', 1500); }); };
      tr.after(row); tr.classList.add('open'); b.setAttribute('aria-expanded', 'true'); b.title = 'Hide code example';
    };
    tb.querySelectorAll('td.nm[data-i]').forEach(b => {
      b.onclick = () => toggleCode(b);
      b.onkeydown = (e) => { if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); toggleCode(b); } };
    });
    const pg = document.getElementById('pager');
    pg.innerHTML = `<button type="button" ${ui.page ? '' : 'disabled'}>Previous</button><span>Page ${ui.page + 1} of ${fmt(pages)}</span><button type="button" ${ui.page < pages - 1 ? '' : 'disabled'}>Next</button>`;
    const [prev, , next] = pg.children;
    prev.onclick = () => { ui.page--; list(); };
    next.onclick = () => { ui.page++; list(); };
  }

  const totSrc = count(rows, r => r.src);
  document.getElementById('kick').textContent = 'SAP S/4HANA Cloud ' + EDN + ' · ABAP Cloud, remote APIs and events';
  document.getElementById('intro').textContent = `Statistical overview of ${fmt(rows.length)} SAP interfaces for SAP S/4HANA Cloud ${EDN}: ${fmt(totSrc.get(0) || 0)} objects in SAP's released-objects list for ABAP Cloud, ${fmt(totSrc.get(1) || 0)} remote APIs, ${fmt(totSrc.get(2) || 0)} business event groups and ${fmt(totSrc.get(3) || 0)} further CDS views, BAdIs and business object interfaces for key users and analytics, grouped by SAP module. Select any chart, module, type or source to filter the results.`;
  document.getElementById('hubasof').textContent = new Date(D.hubAsOf + 'T00:00:00Z').toLocaleDateString('en-GB', {day: 'numeric', month: 'long', year: 'numeric'});
  document.title = 'Released APIs (' + EDN + ') – SAP Community Insights';
  function render() {
    selG.value = F.group; selM.value = F.module; selT.value = F.type; selS.value = F.state; selSrc.value = F.source;
    const cur = filtered();
    const rel = cur.filter(r => r.st === 0).length;
    document.getElementById('lede').innerHTML = Object.values(F).some(v => v !== '') ?
      `<b>${fmt(cur.length)}</b> objects match the current view, of which <b>${fmt(rel)}</b> are released or active.` :
      `Released-objects list as published by SAP on ${document.getElementById('asof').textContent}; Hub catalogue retrieved on ${document.getElementById('hubasof').textContent}. <b>${fmt(new Set(rows.map(r => r.m)).size)}</b> SAP modules, <b>${fmt(D.comps.length)}</b> application components and <b>${fmt(D.types.length)}</b> object types.`;
    kpis(cur); groups(); moduleChart(); typeChart(); sourceChart(); compChart(); stateChart(); heat(); listFilters(); list();
  }
  render();
}
(async function boot() {
  const ed = new URLSearchParams(location.search).get('edition') === 'private' ? 'private' : 'public';
  document.querySelectorAll('#edsw a').forEach(a => { if (a.dataset.ed === ed) { a.classList.add('on'); a.setAttribute('aria-current', 'page'); } });
  try {
    const r = await fetch('data-' + ed + '.json?v=1797398668');
    run(await r.json());
  } catch (e) {
    document.getElementById('intro').textContent = 'The data could not be loaded. Please refresh the page.';
  }
})();
</script>
<script>
window.xlExport=function(btn,getRows,cols,widths,name){
  var label=btn.querySelector('span'),orig=label.textContent;
  function load(){return new Promise(function(ok,fail){if(window.XLSX)return ok();var s=document.createElement('script');s.src='xlsx.mini.min.js';s.onload=function(){ok();};s.onerror=fail;document.head.appendChild(s);});}
  btn.disabled=true;label.textContent='Preparing…';
  load().then(function(){
    var rows=getRows();
    var ws=XLSX.utils.json_to_sheet(rows,{header:cols});
    ws['!cols']=widths.map(function(w){return {wch:w};});
    ws['!autofilter']={ref:'A1:'+XLSX.utils.encode_col(cols.length-1)+(rows.length+1)};
    var wb=XLSX.utils.book_new();XLSX.utils.book_append_sheet(wb,ws,'List');
    XLSX.writeFile(wb,name.replace(/[\\\/:*?"<>|&#']/g,' ').replace(/\s+/g,' ').trim().slice(0,120)+'.xlsx',{compression:true});
  }).catch(function(){alert('The download could not be prepared. Please try again.');})
  .then(function(){btn.disabled=false;label.textContent=orig;});
};
window.xlSuffix=function(obj){var v=[];for(var k in obj){if(obj[k])v.push(String(obj[k]));}return v.length?' - '+v.join(' - '):'';};
</script>
<script>
(function(){var b=document.getElementById('xl-apis');if(!b)return;b.addEventListener('click',function(){
  var cols=['Object','Description','Type','Type code','Module','Module name','Application component','Software component','Source','State','Successor','Code example'];
  xlExport(b,function(){return window.apiExportRows?window.apiExportRows():[];},cols,[36,60,26,14,8,30,22,22,24,16,30,70],
    document.title.replace(/\s*–.*$/,''));
});})();
</script>
<style id="fx-dash">
:root{--fx-font:"72","72full","Segoe UI",Arial,Helvetica,sans-serif;--sapBg:#f5f6f7;--sapShell:#fff;--sapBrand:#0070f2;--sapLink:#0064d9;--sapText:#1d2d3e;--sapLabel:#556b82;--sapLine:#e5e5e5;--sapField:#556b81;--sapTile:#fff;--sapHover:#eaecee;--sapSel:#ebf8ff;--sapInfoBg:#e1f4ff;
--sapShadow:0 0 .125rem 0 rgba(34,53,72,.15),0 .125rem .5rem 0 rgba(34,53,72,.15);--sapShadowHi:0 0 .125rem 0 rgba(34,53,72,.15),0 .25rem 1rem 0 rgba(34,53,72,.2)}
html,body{background:var(--sapBg)!important}
body,body *:not(code):not(pre):not(.mono):not(svg):not(svg *){font-family:var(--fx-font)!important}
body{color:var(--sapText)!important;font-size:14px}
a{color:var(--sapLink)}
:focus-visible{outline:.125rem solid #0032a5!important;outline-offset:.0625rem}
/* shell bar */
.fx-shell{position:sticky;top:0;z-index:100;background:var(--sapShell);box-shadow:0 0 .125rem 0 rgba(34,53,72,.2),0 .125rem .25rem 0 rgba(34,53,72,.2)}
.fx-shell-in{max-width:1360px;margin:0 auto;height:3.25rem;padding:0 1rem 0 2rem;display:flex;align-items:center;gap:.75rem;box-sizing:border-box}
.fx-brand{display:inline-flex;align-items:center;gap:.5rem;text-decoration:none;color:var(--sapText)!important;font-weight:700;font-size:1rem;white-space:nowrap}
.fx-brand svg{width:2rem;height:2rem;border-radius:.375rem}
.fx-sep{width:1px;height:1.5rem;background:#d9d9d9}.fx-app{font-size:1rem;color:var(--sapText);white-space:nowrap}
.fx-nav{margin-left:auto;display:flex;gap:.125rem}
.fx-nav a,.fx-menu nav a{color:var(--sapText)!important;text-decoration:none;font-size:.875rem;padding:.5rem .75rem;border-radius:.5rem;white-space:nowrap}
.fx-nav a:hover,.fx-menu nav a:hover{background:var(--sapHover)}
.fx-nav a.on{color:var(--sapLink)!important;font-weight:700;box-shadow:inset 0 -.1875rem 0 var(--sapBrand);border-radius:.5rem .5rem 0 0}
.fx-menu{display:none;margin-left:auto;position:relative}
.fx-menu summary{list-style:none;cursor:pointer;padding:.5rem;border-radius:.5rem;color:var(--sapText)!important;display:flex}
.fx-menu summary::-webkit-details-marker{display:none}
.fx-menu nav{position:absolute;right:0;top:2.75rem;background:#fff;border-radius:.5rem;box-shadow:var(--sapShadowHi);padding:.25rem;display:flex;flex-direction:column;min-width:12rem;z-index:5}
@media(max-width:1000px){.fx-nav{display:none}.fx-menu{display:block}}
@media(max-width:640px){.fx-brand span,.fx-sep{display:none}.fx-shell-in{padding:0 .75rem}}
/* object page header */
#intro,.hero{background:var(--sapTile)!important;color:var(--sapText)!important;border:0!important;border-left:0!important;border-radius:1rem!important;box-shadow:var(--sapShadow)!important;padding:1.5rem 1.75rem!important}
#intro::before,.badge,.hero .kick{display:inline-block!important;color:var(--sapLabel)!important;font-size:.875rem!important;font-weight:400!important;letter-spacing:0!important;text-transform:none!important;background:none!important;padding:0!important;margin-bottom:.375rem!important}
#intro .rb-title,.hero h1{color:var(--sapText)!important;font-size:1.5rem!important;font-weight:700!important;letter-spacing:0!important;line-height:1.25!important;margin:0 0 .5rem!important}
#intro .rb-intro,#intro .rb-lede,.hero p,.hero .intro,.hero .lede{color:var(--sapLabel)!important;font-size:.875rem!important;line-height:1.5!important}
#intro .rb-lede b,.hero b{color:var(--sapText)!important;font-weight:700}
#intro a,.hero a:not(.on){color:var(--sapLink)!important}
.rb-tabs,.tabs,.edsw{display:inline-flex!important;gap:0!important;border:1px solid #bcc3ca;border-radius:.5rem;overflow:hidden;margin-top:.75rem}
.rb-tabs a,.tabs a,.edsw a{border:0!important;border-right:1px solid #bcc3ca!important;border-radius:0!important;background:#fff!important;color:var(--sapLink)!important;font-weight:700!important;font-size:.875rem!important;padding:.5rem 1rem!important;margin:0!important;text-decoration:none!important}
.rb-tabs a:last-child,.tabs a:last-child,.edsw a:last-child{border-right:0!important}
.rb-tabs a.on,.tabs a.on,.edsw a.on,.edsw a[aria-current]{background:var(--sapSel)!important;color:var(--sapLink)!important;box-shadow:inset 0 -.125rem 0 var(--sapBrand)}
p#intro{background:none!important;box-shadow:none!important;padding:0!important;border-radius:0!important;margin:.75rem 0 .25rem!important}
/* no header details */
#intro>p,.hero>p,.hero>.badge,#intro::before{display:none!important}
#intro .rb-title,.hero h1{margin:0!important}
/* cards = Fiori cards */
.rb-card,.card,details#method,#method{background:var(--sapTile)!important;border:0!important;border-radius:1rem!important;box-shadow:var(--sapShadow)!important}
.rb-h2,.h2{color:var(--sapText)!important;font-size:1rem!important;font-weight:700!important;padding-left:0!important}
.rb-h2::before,.h2::before{display:none!important}
.rb-note,.note{color:var(--sapLabel)!important;font-size:.875rem!important}
/* KPI tiles */
.rb-kpis .rb-card,.kpi{border-radius:1rem!important;box-shadow:var(--sapShadow)!important;padding:1rem!important}
.rb-kpis .rb-card::before,.kpi::before{display:none!important}
.rb-kpis .rb-card:hover,.kpi:hover{box-shadow:var(--sapShadowHi)!important}
.rb-kpi-label,.kpi .l,.kpi .lab,.kpi h3,.kpi>span:first-child{color:var(--sapText)!important;font-size:1rem!important;font-weight:700!important}
.rb-kpis .rb-card .rb-kpi-val,.kpi .v{font-size:2.25rem!important;font-weight:300!important;line-height:1.15!important;color:var(--fxk,var(--sapText))!important;filter:none!important}
.rb-kpi-sub,.kpi .s,.kpi small{color:var(--sapLabel)!important;font-size:.875rem!important}
.rb .rb-kpi-go,.kpi .go,.kpi button,.kpi a{color:var(--sapLink)!important;font-weight:700}
/* filter bar */
#filters{background:var(--sapTile)!important}
.rb-filters,.filters{gap:.75rem!important}
.rb-field,.field,.field label{color:var(--sapLabel)!important;font-size:.875rem!important;font-weight:400!important}
.dash-select,.rb-search,.field select,.field input,select,input[type=search],input[type=text]{height:2.25rem!important;box-sizing:border-box;border:1px solid var(--sapField)!important;border-radius:.25rem!important;background-color:#fff!important;color:var(--sapText)!important;font-size:.875rem!important;box-shadow:none!important}
.dash-select:hover,.rb-search:hover,.field select:hover,.field input:hover{background-color:#e3f0ff!important;border-color:var(--sapLink)!important}
.dash-select:focus,.rb-search:focus,.field select:focus,.field input:focus{outline:.125rem solid #0032a5!important;outline-offset:-.0625rem;box-shadow:none!important}
#rb-clear,.btn,#f-clear{height:2.25rem;background:var(--sapBrand)!important;border:1px solid var(--sapBrand)!important;color:#fff!important;border-radius:.5rem!important;font-weight:700!important;padding:0 .9375rem!important;box-shadow:none!important}
#rb-clear:hover,.btn:hover{background:#0064d9!important}
.rb-chip,.chip,.rb-lf-chip,.lchip{background:#f5f6f7!important;border:1px solid #bcc3ca!important;color:var(--sapText)!important;border-radius:.375rem!important;font-size:.8125rem!important}
.rb-lf-all,.lall{background:#fff!important;border:1px solid #bcc3ca!important;color:var(--sapLink)!important;border-radius:.5rem!important;font-weight:700}
.rb-lf-all:hover,.lall:hover,.rb-lf-chip:hover,.lchip:hover{background:var(--sapHover)!important}
/* bar lists */
.rb-hrow:hover,.hrow:hover{background:var(--sapHover)!important}
.rb-hrow.sel,.hrow.sel{background:var(--sapSel)!important;outline:1px solid var(--sapBrand)!important}
.rb-hrow .track,.hrow .track{background:#eaecee!important;border-radius:.25rem!important}
.rb-hrow .bar,.hrow .bar{border-radius:.25rem!important}
.rb-hrow .lab:hover{color:var(--sapLink)!important}
.more{border-radius:.5rem!important;border:1px solid #bcc3ca!important;color:var(--sapLink)!important;font-weight:700}
/* Fiori responsive table */
.rb-table thead th,th{background:var(--sapTile)!important;color:var(--sapLabel)!important;font-weight:700!important;font-size:.875rem!important;border-bottom:1px solid #d9d9d9!important}
.rb-table th button,th button{color:var(--sapLabel)!important;font-weight:700!important}
.rb-table tbody tr:nth-child(even) td{background:transparent!important}
.rb-table td,td{border-bottom:1px solid var(--sapLine)!important}
.rb-table tbody tr:hover td,tbody tr:hover td{background:var(--sapHover)!important}
.rb-table td.t a,td a{color:var(--sapLink)!important}
.rb-table td.t a:hover{text-decoration:underline}
.p-ok,.pill.p0{background:#f5fae5!important;color:#256f3a!important;border-radius:.25rem!important}
.p-mid,.pill.p1{background:#fff3b8!important;color:#a93e00!important;border-radius:.25rem!important}
.p-bad,.pill.p2,.pill.p3{background:#ffeaf4!important;color:#aa0808!important;border-radius:.25rem!important}
.rb-pager .rb-btn,.pager button,.rb-btn{height:2.25rem;background:#fff!important;border:1px solid #bcc3ca!important;color:var(--sapLink)!important;border-radius:.5rem!important;font-weight:700!important}
.rb-pager .rb-btn:not(:disabled):hover,.pager button:not(:disabled):hover{background:var(--sapHover)!important}
#top-authors .rb-linkbtn{background:var(--sapInfoBg)!important;color:#0040b0!important;border-radius:.25rem!important}
.rb-tip,.tip{border-radius:.5rem!important;box-shadow:var(--sapShadowHi)!important;border:0!important}
details#method summary,details summary{color:var(--sapLink)!important;font-weight:700}
.rb-foot,.foot{border-top:1px solid #d9d9d9!important;color:var(--sapLabel)!important;border-image:none!important}
.insights b{color:var(--sapText)!important}
#intro .rb-linkbtn,#intro button,.hero button{color:var(--sapLink)!important;font-weight:700!important;background:none!important}
/* Excel export: Fiori icon button */
.xl-btn{background:#fff!important;border:1px solid #bcc3ca!important;border-radius:.5rem!important;width:2.25rem!important;height:2.25rem!important;color:#1d6f42!important}
.xl-btn:hover{background:var(--sapHover)!important}
.xl-btn[disabled]{width:auto!important;color:var(--sapLink)!important}
/* code boxes (Released APIs) */
.codebox{border-radius:.5rem!important}
@media(prefers-color-scheme:dark){
 :root{--sapBg:#12171c;--sapShell:#1d232a;--sapBrand:#4db1ff;--sapLink:#4db1ff;--sapText:#eaecee;--sapLabel:#a9b4be;--sapLine:#2e3843;--sapTile:#1d232a;--sapHover:#2a323b;--sapSel:#1c3a55;--sapInfoBg:#163651;--sapShadow:0 0 0 1px #2e3843;--sapShadowHi:0 0 0 1px #3d4955}
 .fx-menu nav,.dash-select,.rb-search,.field select,.field input,select,input,.rb-tabs a,.tabs a,.edsw a,.rb-lf-all,.lall,.rb-pager .rb-btn,.pager button,.rb-btn,.xl-btn,.more{background-color:#1d232a!important;border-color:#3d4955!important}
 .rb-chip,.chip,.rb-lf-chip,.lchip{background:#242c35!important;border-color:#3d4955!important}
 #rb-clear,.btn,#f-clear{color:#12171c!important}
 .rb-tabs a.on,.tabs a.on,.edsw a.on{background:#1c3a55!important}
 .fx-sep{background:#3d4955}
}
@media print{.fx-shell{display:none}}
</style>
</body>
</html>
