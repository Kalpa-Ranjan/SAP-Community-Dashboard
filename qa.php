<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 64 64'%3E%3Cdefs%3E%3ClinearGradient id='g' x1='0' y1='0' x2='1' y2='1'%3E%3Cstop offset='0' stop-color='%231F4E79'/%3E%3Cstop offset='1' stop-color='%230B1E38'/%3E%3C/linearGradient%3E%3C/defs%3E%3Crect width='64' height='64' rx='14' fill='url%28%23g%29'/%3E%3Cpath d='M33.66 13.07A19 19 0 1 1 27.08 50.35' stroke='%23ffffff' stroke-width='6.5' fill='none' stroke-linecap='round'/%3E%3Cpath d='M23.97 49.22A19 19 0 0 1 14.15 25.50' stroke='%233fb8ae' stroke-width='6.5' fill='none' stroke-linecap='round'/%3E%3Cpath d='M15.55 22.50A19 19 0 0 1 30.34 13.07' stroke='%23e3b04b' stroke-width='6.5' fill='none' stroke-linecap='round'/%3E%3Crect x='24' y='33' width='4.4' height='8' rx='1.2' fill='%23fff' opacity='.75'/%3E%3Crect x='29.8' y='28' width='4.4' height='13' rx='1.2' fill='%23fff' opacity='.9'/%3E%3Crect x='35.6' y='23' width='4.4' height='18' rx='1.2' fill='%23e3b04b'/%3E%3C/svg%3E">
<link rel="apple-touch-icon" href="https://kalpabehera.in/wp-content/uploads/2026/12/sap-community-insights-icon.png">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Integration Forum on SAP Community – analysis</title>
<script src="https://cdn.jsdelivr.net/npm/d3@7"></script>
<style>
:root{--ink:#0f172a;--muted:#64748b;--line:#e6e8f0;--panel:#fff;--bg:#f6f7fb;--accent:#0070f2;--accent2:#89d1ff;
--ok:#049f9a;--mid:#89d1ff;--bad:#c87b00;--font:-apple-system,BlinkMacSystemFont,"Segoe UI",Roboto,"Helvetica Neue",Arial,sans-serif;--serif:Georgia,"Times New Roman",serif}
@media (prefers-color-scheme:dark){:root{--ink:#e5e7eb;--muted:#9ca3af;--line:#2e2b45;--panel:#1b1a2b;--bg:#12111c}}
*{box-sizing:border-box}
html,body{margin:0;background:var(--bg);color:var(--ink);font-family:var(--font);-webkit-font-smoothing:antialiased}
.qa{max-width:1240px;margin:0 auto;padding:24px 20px 40px;display:flex;flex-direction:column;gap:22px}
a{color:inherit;text-decoration:underline;text-decoration-color:rgba(100,116,139,.4);text-underline-offset:3px}
a:hover{text-decoration-color:currentColor}
.hero{position:relative;overflow:hidden;background:linear-gradient(120deg, #0c1e47 0%, #1d4ed8 45%, #0891b2 80%, #10b981 100%);color:#fff;border-radius:20px;padding:30px 30px 28px;box-shadow:0 14px 40px rgba(15,23,42,.25)}
.hero::after{content:"";position:absolute;right:-90px;top:-90px;width:300px;height:300px;border-radius:50%;background:radial-gradient(circle,rgba(255,255,255,.2),transparent 70%)}
.badge{display:inline-block;font-size:12px;letter-spacing:.08em;text-transform:uppercase;background:rgba(255,255,255,.16);border:1px solid rgba(255,255,255,.3);padding:4px 10px;border-radius:999px;margin-bottom:12px}
.hero h1{font-family:var(--serif);font-weight:400;font-size:clamp(26px,3.4vw,38px);margin:0 0 10px;line-height:1.15}
.hero p{margin:0;max-width:62rem;line-height:1.6;color:rgba(255,255,255,.92)}
.hero b{color:#a7f3d0}
.hero a{color:#fff}
.tabs{display:flex;gap:8px;margin-top:16px;flex-wrap:wrap}
.tabs a{text-decoration:none;font-size:13px;font-weight:600;padding:6px 14px;border-radius:999px;border:1px solid rgba(255,255,255,.4);color:#fff}
.tabs a.on{background:#fff;color:var(--ink)}
.card{background:var(--panel);border:1px solid var(--line);border-radius:16px;padding:18px;box-shadow:0 1px 2px rgba(16,24,40,.04),0 8px 24px rgba(15,23,42,.05);min-width:0}
.h2{display:flex;align-items:center;gap:10px;font-size:17px;font-weight:650;margin:0 0 4px}
.h2::before{content:"";width:8px;height:20px;border-radius:4px;background:linear-gradient(180deg,var(--accent2),var(--accent))}
.note{font-size:13px;color:var(--muted);margin:0 0 12px;line-height:1.45}
.filters{display:flex;flex-wrap:wrap;gap:10px;align-items:end}
.field{display:flex;flex-direction:column;gap:4px;font-size:12px;font-weight:600;color:var(--muted);flex:1 1 9rem;min-width:8.5rem}
.field select,.field input{font:inherit;font-size:14px;font-weight:400;color:var(--ink);background:var(--panel);border:1px solid var(--line);border-radius:10px;padding:7px 10px;width:100%}
.btn{font:inherit;font-size:13px;font-weight:600;border:0;border-radius:10px;padding:9px 14px;cursor:pointer;color:#fff;background:linear-gradient(135deg,var(--accent),var(--accent2))}
.chips{display:flex;flex-wrap:wrap;gap:6px;align-items:center;margin-top:10px;font-size:12px;color:var(--muted);min-height:24px}
.chip{display:inline-flex;align-items:center;gap:6px;background:color-mix(in srgb,var(--accent) 12%,transparent);color:var(--ink);border-radius:999px;padding:3px 4px 3px 10px;font-weight:600}
.chip button{border:0;background:none;cursor:pointer;color:var(--muted);font:inherit;padding:0 6px}
.kpis{display:grid;grid-template-columns:repeat(auto-fit,minmax(10rem,1fr));gap:12px}
.kpi{position:relative;overflow:hidden}
.kpi::before{content:"";position:absolute;inset:0 0 auto 0;height:4px;background:var(--k)}
.kpi .l{font-size:12px;font-weight:600;color:var(--muted);margin:0 0 6px}
.kpi .v{font-family:var(--serif);font-size:32px;line-height:1.1;color:var(--k);margin:0;font-variant-numeric:tabular-nums}
.kpi .s{font-size:12px;color:var(--muted);margin:6px 0 0}
.insights{margin:0;padding-left:18px;line-height:1.7;font-size:14px}
.insights b{color:var(--accent)}
.grid2{display:grid;grid-template-columns:repeat(auto-fit,minmax(min(100%,30rem),1fr));gap:16px}
.chart{position:relative;min-height:240px}
.chart svg{display:block;width:100%;overflow:visible}
.chart text{font-family:var(--font);font-size:11px;fill:var(--muted)}
.chart .domain{stroke:#cbd5e1}.chart .tick line{stroke:#eef0f6}
@media (prefers-color-scheme:dark){.chart .domain{stroke:#3b3758}.chart .tick line{stroke:#26243a}}
.legend{display:flex;flex-wrap:wrap;gap:12px;font-size:12px;color:var(--muted);margin:2px 0 8px}
.legend span{display:inline-flex;align-items:center;gap:6px}
.legend i{width:10px;height:10px;border-radius:3px;display:inline-block}
.tip{position:absolute;pointer-events:none;background:var(--panel);border:1px solid var(--line);box-shadow:0 10px 30px rgba(15,23,42,.18);border-radius:10px;padding:7px 10px;font-size:12px;white-space:nowrap;z-index:5;display:none}
.tip b{display:block;margin-bottom:2px}
.hrow{display:grid;grid-template-columns:minmax(8rem,38%) 1fr 9.5rem;align-items:center;gap:10px;font-size:13px;padding:4px 6px;border-radius:8px;cursor:pointer}
.hrow:hover{background:color-mix(in srgb,var(--accent) 8%,transparent)}
.hrow.sel{background:color-mix(in srgb,var(--accent) 16%,transparent)}
.hrow .lab{overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
.hrow .track{height:16px;border-radius:999px;background:#f1f5f9;overflow:hidden;display:flex}
@media (prefers-color-scheme:dark){.hrow .track{background:#26243a}}
.hrow .seg{height:100%}
.hrow .val{font-variant-numeric:tabular-nums;text-align:right;color:var(--muted);font-size:12px}
.hrow .val b{color:var(--ink)}
.tablewrap{overflow-x:auto}
table{width:100%;border-collapse:separate;border-spacing:0;font-size:13px}
th{text-align:left;font-weight:600;color:var(--muted);background:color-mix(in srgb,var(--accent) 6%,var(--panel));padding:8px;border-bottom:1px solid var(--line);white-space:nowrap}
th button{font:inherit;color:inherit;background:none;border:0;padding:0;cursor:pointer}
th[aria-sort=ascending] button::after{content:" ▲"}th[aria-sort=descending] button::after{content:" ▼"}
td{padding:8px;border-bottom:1px solid var(--line);vertical-align:top}
tbody tr:hover td{background:color-mix(in srgb,var(--accent) 5%,transparent)}
td.num,th.num{text-align:right;font-variant-numeric:tabular-nums;white-space:nowrap}
td.t{min-width:18rem}td.t a{font-weight:600;color:var(--ink)}
td.nw{white-space:nowrap}
.pill{display:inline-block;font-size:11px;font-weight:700;padding:2px 8px;border-radius:999px;white-space:nowrap}
.p-ok{background:#d1fae5;color:#065f46}.p-mid{background:#fef3c7;color:#92400e}.p-bad{background:#fee2e2;color:#991b1b}
.pager{display:flex;justify-content:flex-end;align-items:center;gap:8px;margin-top:10px;font-size:13px;color:var(--muted)}
.pager button{font:inherit;font-size:13px;border:1px solid var(--line);background:var(--panel);color:var(--ink);border-radius:999px;padding:6px 14px;cursor:pointer}
.pager button:disabled{opacity:.4;cursor:default}
.av{display:inline-flex;width:24px;height:24px;border-radius:50%;color:#fff;font-size:10px;font-weight:700;align-items:center;justify-content:center;margin-right:8px;vertical-align:middle}
.foot{text-align:center;font-size:12px;color:var(--muted);padding-top:8px}
details{font-size:13px;color:var(--muted)}details p{line-height:1.55;max-width:62rem}
.clk{cursor:pointer}
.kpi.clk{transition:transform .15s ease,box-shadow .15s ease;outline:2px solid transparent;outline-offset:2px}
.kpi.clk:hover{transform:translateY(-2px);box-shadow:0 14px 30px rgba(15,23,42,.12)}
.kpi.clk:focus-visible,.kpi.on{outline-color:var(--k)}
.kpi .go{font-size:12px;font-weight:600;color:var(--k);margin:8px 0 0;opacity:.85}
.legend .clk:hover{color:var(--ink)}
tr.clk:hover td{background:color-mix(in srgb,var(--accent) 9%,transparent)}
tr.on td{background:color-mix(in srgb,var(--accent) 14%,transparent)}
.ins{font:inherit;font-weight:700;color:var(--accent);background:none;border:0;padding:0;cursor:pointer;text-decoration:underline dotted;text-underline-offset:3px}
.ins:hover{text-decoration-style:solid}
.chart rect,.chart circle{transition:opacity .15s}
@keyframes flash{0%{box-shadow:0 0 0 0 color-mix(in srgb,var(--accent) 55%,transparent)}100%{box-shadow:0 0 0 14px transparent}}
.flash{animation:flash 1.1s ease-out 1}
.list-chips{display:flex;flex-wrap:wrap;align-items:center;gap:6px;margin:-4px 0 12px;font-size:12px;color:var(--muted)}.list-chips[hidden]{display:none}
.lchip{font:inherit;font-size:12px;font-weight:600;color:var(--ink);background:color-mix(in srgb,var(--accent) 12%,transparent);border:1px solid color-mix(in srgb,var(--accent) 30%,transparent);border-radius:999px;padding:3px 10px;cursor:pointer;white-space:pre}
.lchip:hover{background:color-mix(in srgb,var(--accent) 20%,transparent)}
.lall{font:inherit;font-size:12px;font-weight:600;color:#b91c1c;background:#fee2e2;border:0;border-radius:999px;padding:4px 12px;cursor:pointer}.lall:hover{background:#fecaca}
</style>

<style>
.sitenav{position:sticky;top:0;z-index:100;background:rgba(255,255,255,.9);-webkit-backdrop-filter:saturate(180%) blur(12px);backdrop-filter:saturate(180%) blur(12px);border-bottom:1px solid #e2e8f0;font-family:-apple-system,BlinkMacSystemFont,"Segoe UI",Roboto,"Helvetica Neue",Arial,sans-serif}
.sitenav .sn-in{max-width:1240px;margin:0 auto;padding:10px 20px;display:flex;align-items:center;gap:16px;box-sizing:border-box}
.sitenav .sn-brand{display:inline-flex;align-items:center;gap:10px;font-weight:700;font-size:17px;color:#0f172a;text-decoration:none;white-space:nowrap}
.sitenav .sn-brand svg{border-radius:8px;box-shadow:0 4px 12px rgba(79,70,229,.3)}
.sitenav .sn-links{margin-left:auto;display:flex;gap:4px;overflow-x:auto;scrollbar-width:none}
.sitenav .sn-links::-webkit-scrollbar{display:none}
.sitenav .sn-links a{font-size:15px;font-weight:500;color:#334155;text-decoration:none;padding:7px 14px;border-radius:999px;white-space:nowrap;transition:background .15s,color .15s}
.sitenav .sn-links a:hover,.sitenav .sn-links a.on{background:#eef2ff;color:#4f46e5}
.sitenav .sn-links a.on{font-weight:600}
@media (max-width:560px){.sitenav .sn-brand span{display:none}.sitenav .sn-links a{padding:6px 10px;font-size:14px}}
@media (prefers-color-scheme:dark){.sitenav{background:rgba(18,17,28,.88);border-bottom-color:#2e2b45}.sitenav .sn-brand{color:#f1f5f9}.sitenav .sn-links a{color:#cbd5e1}.sitenav .sn-links a:hover,.sitenav .sn-links a.on{background:#2a2544;color:#c7d2fe}}
@media print{.sitenav{display:none}}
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
<header class="fx-shell" id="sitenav"><div class="fx-shell-in"><a class="fx-brand" href="/" aria-label="SAP Community Insights home"><svg width="28" height="28" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 64 64"><defs><linearGradient id="sng" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#1F4E79"/><stop offset="1" stop-color="#0B1E38"/></linearGradient></defs><rect width="64" height="64" rx="14" fill="url(#sng)"/><path d="M33.66 13.07A19 19 0 1 1 27.08 50.35" stroke="#ffffff" stroke-width="6.5" fill="none" stroke-linecap="round"/><path d="M23.97 49.22A19 19 0 0 1 14.15 25.50" stroke="#3fb8ae" stroke-width="6.5" fill="none" stroke-linecap="round"/><path d="M15.55 22.50A19 19 0 0 1 30.34 13.07" stroke="#e3b04b" stroke-width="6.5" fill="none" stroke-linecap="round"/><rect x="24" y="33" width="4.4" height="8" rx="1.2" fill="#fff" opacity=".75"/><rect x="29.8" y="28" width="4.4" height="13" rx="1.2" fill="#fff" opacity=".9"/><rect x="35.6" y="23" width="4.4" height="18" rx="1.2" fill="#e3b04b"/></svg><span>SAP Community Insights</span></a><span class="fx-sep" aria-hidden="true"></span><span class="fx-app">Integration Q&A</span><nav class="fx-nav" aria-label="Site"><a href="/">Home</a><a href="/rap-dashboard/">RAP</a><a href="/cap-dashboard/">CAP</a><a href="/ai-dashboard/">AI</a><a href="/integration-dashboard/" class="on" aria-current="page">Integration</a><a href="/abap-keyword/">ABAP Keywords</a><a href="/released-apis-dashboard/">Released APIs</a></nav><details class="fx-menu"><summary aria-label="Open site menu"><svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M4 7h16M4 12h16M4 17h16"/></svg></summary><nav aria-label="Site menu"><a href="/">Home</a><a href="/rap-dashboard/">RAP</a><a href="/cap-dashboard/">CAP</a><a href="/ai-dashboard/">AI</a><a href="/integration-dashboard/" class="on" aria-current="page">Integration</a><a href="/abap-keyword/">ABAP Keywords</a><a href="/released-apis-dashboard/">Released APIs</a></nav></details></div></header>
<script>try{if(window.self!==window.top){var n=document.getElementById("sitenav");n.parentNode.removeChild(n);}}catch(e){}</script>

<div class="qa">
  <header class="hero" id="intro">
    <span class="badge">SAP Community · Integration · Forum</span>
    <h1>Integration questions on SAP Community</h1>
    <p id="lede">Loading…</p>
    <nav class="tabs"><a href="./" target="_top">Blog posts</a><a class="on" href="#">Forum</a><a href="https://community.sap.com/t5/integration-forum/bd-p/integrationforum-board" target="_blank" rel="noopener">Post a question on SAP Community ↗</a></nav>
  </header>

  <section class="card" id="filters">
    <div class="filters">
      <label class="field">Year<select id="f-year"></select></label>
      <label class="field">Topic<select id="f-topic"></select></label>
      <label class="field">Status<select id="f-status">
        <option value="">All statuses</option><option value="answered">Received a reply</option><option value="solved">Accepted solution</option>
        <option value="replied">Replied, no accepted solution</option><option value="none">No reply</option></select></label>
      <label class="field" style="flex:2 1 14rem">Search titles or authors<input id="f-q" type="search" placeholder="e.g. iFlow, groovy, API Management" autocomplete="off"></label>
      <button class="btn" id="clear" type="button">Clear filters</button>
    </div>
    <div class="chips" id="chips"></div>
  </section>

  <section class="kpis" id="kpis"></section>

  <section class="card" id="insights-card">
    <h2 class="h2">Key findings</h2>
    <p class="note">Derived from the questions in the current view.</p>
    <ul class="insights" id="insights"></ul>
  </section>

  <section class="grid2">
    <div class="card" id="year-card"><h2 class="h2">Questions per year, by outcome</h2>
      <p class="note">Select a bar to list the questions for that year. The current year is incomplete.</p>
      <div class="legend" id="lg-status"></div><div class="chart" id="ch-year"></div></div>
    <div class="card" id="rate-card"><h2 class="h2">Solution rate by year</h2>
      <p class="note">Share of each year's questions that received a reply, and that received an accepted solution.</p>
      <div class="legend"><span><i style="background:var(--accent2)"></i>Received a reply</span><span><i style="background:var(--ok)"></i>Accepted solution</span></div>
      <div class="chart" id="ch-rate"></div></div>
  </section>

  <section class="grid2">
    <div class="card" id="month-card"><h2 class="h2">Questions per month, last 24 months</h2>
      <p class="note">Stacked by outcome; select a bar to list that month's questions. Recent questions have had less time to receive answers.</p>
      <div class="chart" id="ch-month"></div></div>
    <div class="card" id="ttr-card"><h2 class="h2">Time to an accepted solution</h2>
      <p class="note">From the question being posted to the reply that was marked as the solution.</p>
      <div class="chart" id="ch-ttr"></div></div>
  </section>

  <section class="grid2">
    <div class="card" id="topic-card"><h2 class="h2">Topics and how well they get solved</h2>
      <p class="note">Bar length shows the number of questions, divided by outcome. Select a topic to list its questions. A question may be assigned to several topics.</p>
      <div class="legend" id="lg-status2"></div><div id="ch-topic"></div></div>
    <div class="card" id="boards-card"><h2 class="h2">Where questions are asked</h2>
      <p class="note">Questions per SAP Community board, divided by outcome. Select a board to list its questions, or ↗ to open the board on SAP Community.</p>
      <div class="legend" id="lg-status3"></div><div id="ch-board"></div></div>
  </section>

  <section class="card" id="heat-card"><h2 class="h2">When questions are asked</h2>
    <p class="note">Questions by weekday and hour, India Standard Time (IST). Darker cells indicate more questions. Select a cell to list the questions asked in that hour, or a weekday to list that day.</p>
    <div class="chart" id="ch-heat"></div>
  </section>

  <section class="grid2">
    <div class="card" id="solver-card"><h2 class="h2">Top solution providers</h2>
      <p class="note">Members whose replies were most often marked as the accepted solution. Names open their SAP Community profile.</p>
      <div class="tablewrap"><table><thead><tr><th>Member</th><th class="num">Accepted solutions</th><th class="num">Median time</th></tr></thead><tbody id="tb-solvers"></tbody></table></div></div>
    <div class="card"><h2 class="h2">Most-viewed open questions</h2>
      <p class="note">Questions that have been viewed frequently that do not yet have an accepted solution.</p>
      <div class="tablewrap"><table><thead><tr><th>Question</th><th class="num">Views</th><th class="num">Replies</th></tr></thead><tbody id="tb-open"></tbody></table></div></div>
  </section>

  <section class="card" id="all">
    <button type="button" class="xl-btn" id="xl-questions" title="Export to Excel" aria-label="Export to Excel"><svg aria-hidden="true" viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 3H6a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V9z"/><path d="M14 3v6h6M8 13l4 5M12 13l-4 5"/></svg><span>Excel</span></button><h2 class="h2">All questions in the current view</h2>
    <p class="note">Select a column heading to sort. Titles open the question on SAP Community, names open the asker's profile.</p>
    <div class="list-chips" id="list-chips" hidden></div>
    <div class="tablewrap"><table id="tb-all-t"><thead><tr>
      <th data-sort="title"><button type="button">Question</button></th>
      <th data-sort="author"><button type="button">Asked by</button></th>
      <th data-sort="date" aria-sort="descending"><button type="button">Asked</button></th>
      <th data-sort="status"><button type="button">Status</button></th>
      <th class="num" data-sort="replies"><button type="button">Replies</button></th>
      <th class="num" data-sort="views"><button type="button">Views</button></th>
      <th class="num" data-sort="hours"><button type="button">Time to solution</button></th>
    </tr></thead><tbody id="tb-all"></tbody></table></div>
    <div class="pager"><button id="prev" type="button">← Previous</button><span id="pg"></span><button id="next" type="button">Next →</button></div>
  </section>

  <details><summary>Methodology</summary>
    <p>Snapshot of <span id="snap"></span> from SAP Community's public search API (LiQL): every top-level thread on the Integration group's Forum board, with its reply count, views and whether it is marked solved. For solved questions, the time to solution is measured from the question to the earliest reply marked as the accepted solution, and that reply's author is the solution provider. “No reply” means the reply count was zero at the snapshot. Weekday and hour are converted to India Standard Time. Topics come from keywords in the question title.</p>
  </details>
  <p class="foot">Data: SAP Community public search API · Independent analysis, not affiliated with SAP SE.</p>
</div>
<script>window.QA = {"rows":[["14528482","Not able to activate Cloud integration capability. Getting Error TLD001","2026-11-24",1,11,0,0,355,1,4,0,null,null,"integration-forum/not-able-to-activate-cloud-integration-capability-getting-error-tld001/td-p/14528482"],["14528218","SAP Integration Suite Trial: API Management Proxy returns 404 and no transaction appears in Debug","2026-11-23",0,22,0,1,320,0,4,0,null,null,"integration-forum/sap-integration-suite-trial-api-management-proxy-returns-404-and-no/td-p/14528218"],["14521033","Best Practices for Idempotency, Duplicate Payment Prevention and Transaction Persistence","2026-11-12",3,12,0,2,227,0,0,0,null,null,"integration-forum/best-practices-for-idempotency-duplicate-payment-prevention-and-transaction/td-p/14521033"],["14515732","Thanks for the creators of the new 4.0 version of CPI Helper extension!!!","2026-11-03",1,21,0,3,200,0,0,0,null,null,"integration-forum/thanks-for-the-creators-of-the-new-4-0-version-of-cpi-helper-extension/td-p/14515732"],["14514707","SAP Integration Suite Trial subscription failing – Decommissioning in progress / Error 400","2026-11-02",0,14,0,4,473,0,3,0,null,null,"integration-forum/sap-integration-suite-trial-subscription-failing-decommissioning-in/td-p/14514707"],["14514291","XSLT Filtering CPI Payload","2026-11-01",6,1,0,5,123,0,0,0,null,null,"integration-forum/xslt-filtering-cpi-payload/td-p/14514291"],["14509510","Change Encoding type for UTF-8 to ISO-8859-1 in Integration Suite","2026-10-22",3,23,0,5,442,0,3,1,18.0,6,"integration-forum/change-encoding-type-for-utf-8-to-iso-8859-1-in-integration-suite/td-p/14509510"],["14505704","SAP Sales  Service Cloud Version 2 - Using external hook communicating with Mendix","2026-10-16",4,19,0,7,398,0,4,0,null,null,"integration-forum/sap-sales-service-cloud-version-2-using-external-hook-communicating-with/td-p/14505704"],["14505518","SAP Document and Reporting Compliance Greece","2026-10-16",4,16,0,8,391,0,1,0,null,null,"integration-forum/sap-document-and-reporting-compliance-greece/td-p/14505518"],["14497739","SAP BUILD PROCESS AUTOMATION HEADER OVERFLOW","2026-10-06",1,7,0,9,219,0,0,0,null,null,"integration-forum/sap-build-process-automation-header-overflow/td-p/14497739"],["14496256","AIF Configurations in /AIF/CUST Tcode. Multiple versions of Interface for same API.","2026-10-02",4,18,0,10,373,0,2,1,259.2,10,"integration-forum/aif-configurations-in-aif-cust-tcode-multiple-versions-of-interface-for/td-p/14496256"],["14495388","Observing an issue with parallel multicast in SAP Integration Suite","2026-10-01",3,13,0,11,468,0,2,0,null,null,"integration-forum/observing-an-issue-with-parallel-multicast-in-sap-integration-suite/td-p/14495388"],["14491408","Generating APIM proxy of type soap with CPI as the backend, using soap sender.","2026-09-24",3,18,0,12,247,0,0,0,null,null,"integration-forum/generating-apim-proxy-of-type-soap-with-cpi-as-the-backend-using-soap/td-p/14491408"],["14481842","Where can I find the official WSDL/XSD files for the Mapping Context exercise?","2026-09-09",2,0,0,13,719,0,1,0,null,null,"integration-forum/where-can-i-find-the-official-wsdl-xsd-files-for-the-mapping-context/td-p/14481842"],["14477634","SAP CPI Certification issues with scoring","2026-09-02",2,0,0,14,374,0,0,0,null,null,"integration-forum/sap-cpi-certification-issues-with-scoring/td-p/14477634"],["14477219","Is FIDCC2 idoc ALE distribution supported in S4 Hana, private cloud installation?","2026-09-01",1,13,0,15,279,0,0,0,null,null,"integration-forum/is-fidcc2-idoc-ale-distribution-supported-in-s4-hana-private-cloud/td-p/14477219"],["14467767","Kafka Consumer Duplicate Processing in SAP Integration Suite","2026-08-19",2,22,0,16,307,0,0,0,null,null,"integration-forum/kafka-consumer-duplicate-processing-in-sap-integration-suite/td-p/14467767"],["14453104","SAP C4C V1 to SAP S4HANA 2023 - Service Process integration - create, update the Service tickets","2026-07-31",4,14,0,17,251,0,0,0,null,null,"integration-forum/sap-c4c-v1-to-sap-s4hana-2023-service-process-integration-create-update-the/td-p/14453104"],["14449180","Service Contract V4 API: Manually Changed indicator missing for multiple PSI1 price elements","2026-07-27",0,11,0,18,259,0,0,0,null,null,"integration-forum/service-contract-v4-api-manually-changed-indicator-missing-for-multiple/td-p/14449180"],["14447161","Error while deploying Iflow with AMQP adapter( Event mesh scenario)","2026-07-23",3,15,0,19,274,0,0,0,null,null,"integration-forum/error-while-deploying-iflow-with-amqp-adapter-event-mesh-scenario/td-p/14447161"],["14437750","Connecting SAP Integration Suite to Azure Blob Storage / Azure File Share via Cloud Connector","2026-07-10",4,14,0,20,751,1,2,0,null,null,"integration-forum/connecting-sap-integration-suite-to-azure-blob-storage-azure-file-share-via/td-p/14437750"],["14426541","Third Party integration","2026-06-24",2,18,0,21,473,0,0,0,null,null,"integration-forum/third-party-integration/td-p/14426541"],["14422804","RFC adapter in Integration Suite receives data from SAP backend but drops payload","2026-06-18",3,23,0,22,698,0,1,1,623.7,22,"integration-forum/rfc-adapter-in-integration-suite-receives-data-from-sap-backend-but-drops/td-p/14422804"],["14410616","BDC <-> S4/HANA Integration","2026-06-03",2,19,0,23,576,0,0,0,null,null,"integration-forum/bdc-lt-gt-s4-hana-integration/td-p/14410616"],["14410332","PMGM - Display Overall Rating from Previous Performance Forms","2026-06-03",2,14,0,24,681,0,2,0,null,null,"integration-forum/pmgm-display-overall-rating-from-previous-performance-forms/td-p/14410332"],["14403307","May Developer Challenge - Week 4: Storing vectors and enabling RAG","2026-05-25",0,18,0,25,2441,4,8,0,null,null,"integration-forum/may-developer-challenge-week-4-storing-vectors-and-enabling-rag/td-p/14403307"],["14398231","May Developer Challenge - Week 3: Vectorizing the event payload","2026-05-18",0,16,0,25,1970,3,8,0,null,null,"integration-forum/may-developer-challenge-week-3-vectorizing-the-event-payload/td-p/14398231"],["14393397","Download BTP Subaccount Audit log recods into CSV File daily","2026-05-11",0,14,0,26,434,0,0,0,null,null,"integration-forum/download-btp-subaccount-audit-log-recods-into-csv-file-daily/td-p/14393397"],["14393295","May 2026 Developer Challenge - Week 2: Connecting to the broker and consuming events","2026-05-11",0,13,0,25,3890,3,16,0,null,null,"integration-forum/may-2026-developer-challenge-week-2-connecting-to-the-broker-and-consuming/td-p/14393295"],["14388480","May 2026 Developer Challenge - Week 1: Getting familiar with the events","2026-05-04",0,14,0,25,8852,9,22,0,null,null,"integration-forum/may-2026-developer-challenge-week-1-getting-familiar-with-the-events/td-p/14388480"],["14384907","CPI Package Design – How do you structure packages for cross-domain integrations?","2026-04-28",1,15,0,2,913,2,1,1,0.3,27,"integration-forum/cpi-package-design-how-do-you-structure-packages-for-cross-domain/td-p/14384907"],["14377262","Split IDoc for Each Line item and convert to EDI using TPM","2026-04-18",5,18,0,28,526,0,0,0,null,null,"integration-forum/split-idoc-for-each-line-item-and-convert-to-edi-using-tpm/td-p/14377262"],["14375353","Integration between the S/4HANA on-prem and CDP through CPI (invoice & outbound delivery replicate)","2026-04-15",2,23,0,29,797,0,1,0,null,null,"integration-forum/integration-between-the-s-4hana-on-prem-and-cdp-through-cpi-invoice-amp/td-p/14375353"],["14371343","Trading Partner Management - idoc Idempotence","2026-04-11",5,15,0,30,427,0,0,0,null,null,"integration-forum/trading-partner-management-idoc-idempotence/td-p/14371343"],["14362730","SAP Integration Suite License - API Managenent - Message Count","2026-03-31",1,16,0,31,1454,0,2,0,null,null,"integration-forum/sap-integration-suite-license-api-managenent-message-count/td-p/14362730"],["14356573","Step-by-step implementation guide for SAP S/4HANA Event Mesh (S4 as Producer, CPI as Consumer)","2026-03-24",1,9,0,2,1586,0,1,0,null,null,"integration-forum/step-by-step-implementation-guide-for-sap-s-4hana-event-mesh-s4-as-producer/td-p/14356573"],["14348103","SAP S/4HANA Public Cloud API_SUPPLIERINVOICE_PROCESS_SRVHello,  I am integrating Supplier Invoice da","2026-03-13",4,15,0,32,1685,0,1,0,null,null,"integration-forum/sap-s-4hana-public-cloud-api-supplierinvoice-process-srvhello-i-am/td-p/14348103"],["14342630","WSSE error \"The security token could not be authenticated or authorized\" in Cloud Integration","2026-03-05",3,20,0,33,1262,0,0,0,null,null,"integration-forum/wsse-error-quot-the-security-token-could-not-be-authenticated-or-authorized/td-p/14342630"],["14340963","Event Mesh HTTP issue","2026-03-04",2,3,0,34,885,0,1,0,null,null,"integration-forum/event-mesh-http-issue/td-p/14340963"],["14326410","How to append timestamp to filename in yyyyMMddHHmmss format in PO7.5 SFTP Receiver adapter","2026-02-11",2,18,0,33,606,0,0,0,null,null,"integration-forum/how-to-append-timestamp-to-filename-in-yyyymmddhhmmss-format-in-po7-5-sftp/td-p/14326410"],["14325946","How to transfer BTP IS headers to SAP PO 7.5","2026-02-11",2,9,0,33,1115,0,3,0,null,null,"integration-forum/how-to-transfer-btp-is-headers-to-sap-po-7-5/td-p/14325946"],["14325799","SAP Service Not Sending Response to External System","2026-02-11",2,2,0,35,712,0,1,0,null,null,"integration-forum/sap-service-not-sending-response-to-external-system/td-p/14325799"],["14323224","How to deploy a partner created integration package into SAP Integration Suite Prepackaged content","2026-02-06",4,22,0,36,650,0,0,0,null,null,"integration-forum/how-to-deploy-a-partner-created-integration-package-into-sap-integration/td-p/14323224"],["14322615","SAP Event Mesh (EMIS): When to Use AMQP vs MQTT vs REST for S/4HANA Eventing","2026-02-06",4,8,0,2,2550,0,4,1,5.7,37,"integration-forum/sap-event-mesh-emis-when-to-use-amqp-vs-mqtt-vs-rest-for-s-4hana-eventing/td-p/14322615"],["14320899","Can AS2 Sender iFlow be exposed with Basic Authentication via API Management?","2026-02-03",1,22,0,33,1542,0,4,0,null,null,"integration-forum/can-as2-sender-iflow-be-exposed-with-basic-authentication-via-api/td-p/14320899"],["14319785","Getting started with SAP Ariba Contract (CLM) integration","2026-02-02",0,16,0,38,870,0,0,0,null,null,"integration-forum/getting-started-with-sap-ariba-contract-clm-integration/td-p/14319785"],["14318696","Unable to activate API Management","2026-01-30",4,20,0,39,552,0,0,0,null,null,"integration-forum/unable-to-activate-api-management/td-p/14318696"],["14317619","Testing Cloud Integration Groovy 4","2026-01-29",3,16,0,31,2032,0,2,1,483.3,40,"integration-forum/testing-cloud-integration-groovy-4/td-p/14317619"],["14316197","Integrating IRIS","2026-01-28",2,2,0,41,1248,0,3,0,null,null,"integration-forum/integrating-iris/td-p/14316197"],["14311800","Exposing application service running in Kyma cluster using APIRule","2026-01-21",2,16,0,42,1783,0,6,0,null,null,"integration-forum/exposing-application-service-running-in-kyma-cluster-using-apirule/td-p/14311800"],["14308135","SAP Process Integration Runtime Creation Failed","2026-01-15",3,20,0,43,1167,1,1,0,null,null,"integration-forum/sap-process-integration-runtime-creation-failed/td-p/14308135"],["14305784","Event mesh design","2026-01-12",0,19,0,42,1567,1,2,1,18.9,44,"integration-forum/event-mesh-design/td-p/14305784"],["14305063","TPM SFTP Adapter fails with error : Secure storage service returns no credentials for alias","2026-01-11",6,9,0,33,1815,0,4,0,null,null,"integration-forum/tpm-sftp-adapter-fails-with-error-secure-storage-service-returns-no/td-p/14305063"],["14300152","AIF in S/4HANA - what standard interfaces are supported by AIF (without separate licence)","2026-01-01",3,15,0,45,4646,1,12,0,null,null,"integration-forum/aif-in-s-4hana-what-standard-interfaces-are-supported-by-aif-without/td-p/14300152"],["14294801","How to configure strictly \"monitoring-only\" access for specific SAP CPI integration flows","2025-12-21",6,14,0,2,2242,1,3,1,73.0,45,"integration-forum/how-to-configure-strictly-quot-monitoring-only-quot-access-for-specific-sap/td-p/14294801"],["14293079","Resolving IllegalInstanceException in SAP Integration Suite Message Mapping for Mandatory Fields","2025-12-18",3,13,0,46,1539,0,1,0,null,null,"integration-forum/resolving-illegalinstanceexception-in-sap-integration-suite-message-mapping/td-p/14293079"],["14292043","How to check authroization header in iFlow","2025-12-17",2,10,0,2,1430,0,3,1,2.7,45,"integration-forum/how-to-check-authroization-header-in-iflow/td-p/14292043"],["14291390","Using Third-Party Credentials to Push Data into SAP Integration Suite (CPI)","2025-12-16",1,15,0,12,532,0,0,0,null,null,"integration-forum/using-third-party-credentials-to-push-data-into-sap-integration-suite-cpi/td-p/14291390"],["14288665","Integration Assessment","2025-12-11",3,15,0,47,970,0,1,0,null,null,"integration-forum/integration-assessment/td-p/14288665"],["14278357","How to access SAP S/4HANA Cloud/Desktop data using Python","2025-11-26",2,23,0,48,879,0,0,0,null,null,"integration-forum/how-to-access-sap-s-4hana-cloud-desktop-data-using-python/td-p/14278357"],["14273389","Using an mqtt client with event mesh (python)","2025-11-20",3,13,0,49,758,0,0,0,null,null,"integration-forum/using-an-mqtt-client-with-event-mesh-python/td-p/14273389"],["14261244","SAP CPI SOAP adapter fails on ~10 MB messages. org.apache.camel.InvalidPayloadException:","2025-11-05",2,17,0,50,2208,0,3,1,715.4,45,"integration-forum/sap-cpi-soap-adapter-fails-on-10-mb-messages-org-apache-camel/td-p/14261244"],["14261183","Getting Error - org.apache.camel.CamelException: while performing Salesforce upsert","2025-11-05",2,16,0,33,1118,0,1,0,null,null,"integration-forum/getting-error-org-apache-camel-camelexception-while-performing-salesforce/td-p/14261183"],["14259684","How to integrate a middleware program into SAP or is it possible to upload the middleware to SAP","2025-11-04",1,3,0,52,1647,0,2,1,6.1,51,"integration-forum/how-to-integrate-a-middleware-program-into-sap-or-is-it-possible-to-upload/td-p/14259684"],["14258358","Unable to Subscribe to SAP Build Process Automation on SAP BTP Trial – Subscription Failed","2025-11-02",6,0,0,53,879,0,1,0,null,null,"integration-forum/unable-to-subscribe-to-sap-build-process-automation-on-sap-btp-trial/td-p/14258358"],["14258151","Value is shown in one line of the mapping but not  in the next lines","2025-10-31",4,23,0,54,2021,0,5,0,null,null,"integration-forum/value-is-shown-in-one-line-of-the-mapping-but-not-in-the-next-lines/td-p/14258151"],["14245388","Unable to Connect to success factor from Local CAP App Environment.","2025-10-16",3,11,0,55,673,0,0,0,null,null,"integration-forum/unable-to-connect-to-success-factor-from-local-cap-app-environment/td-p/14245388"],["14243226","Changing Source System from ECC to S/4HANA in CI_DS","2025-10-14",1,14,0,56,1000,0,1,0,null,null,"integration-forum/changing-source-system-from-ecc-to-s-4hana-in-ci-ds/td-p/14243226"],["14242656","Connecting to API via Public IP – Disabling SSL Validation in CPI","2025-10-13",0,21,0,12,1486,0,1,0,null,null,"integration-forum/connecting-to-api-via-public-ip-disabling-ssl-validation-in-cpi/td-p/14242656"],["14241908","How do I create a JDBC data source for an on-premises AS400 (DB2) and which database type Can I use?","2025-10-13",0,12,0,57,999,0,2,0,null,null,"integration-forum/how-do-i-create-a-jdbc-data-source-for-an-on-premises-as400-db2-and-which/td-p/14241908"],["14239062","Creation of Business Partner / Customer via OData not possible","2025-10-09",3,13,0,58,1062,0,1,0,null,null,"integration-forum/creation-of-business-partner-customer-via-odata-not-possible/td-p/14239062"],["14235982","SFTP Sender Adapter – How to send multiple picked files as single email with all attachments","2025-10-06",0,21,0,2,3111,1,9,0,null,null,"integration-forum/sftp-sender-adapter-how-to-send-multiple-picked-files-as-single-email-with/td-p/14235982"],["14234618","SAP Build Apps Booster Fails at \"Checking Custom Identity Provider\" with Unexpected Internal Error","2025-10-04",5,1,0,53,4667,1,9,1,148.2,53,"integration-forum/sap-build-apps-booster-fails-at-quot-checking-custom-identity-provider-quot/td-p/14234618"],["14233563","Problem using the endpoint InventoryGenEntries","2025-10-02",3,20,0,59,532,0,0,0,null,null,"integration-forum/problem-using-the-endpoint-inventorygenentries/td-p/14233563"],["14231776","Adding Third-Party Vendor as a Background Check Provider – Missing Provisioning Setting","2025-09-30",1,19,0,60,1179,0,1,0,null,null,"integration-forum/adding-third-party-vendor-as-a-background-check-provider-missing/td-p/14231776"],["14231247","Download iFlow with integration content API without merging configured values with defaults","2025-09-30",1,11,0,61,1724,1,2,0,null,null,"integration-forum/download-iflow-with-integration-content-api-without-merging-configured/td-p/14231247"],["14215653","ASAPIO integration using solace in SAP system duplicate payloads is ge Quality System.","2025-09-12",4,17,0,62,4077,0,0,0,null,null,"integration-forum/asapio-integration-using-solace-in-sap-system-duplicate-payloads-is-ge/td-p/14215653"],["14212455","How to enable the Event Mesh from the BTP Integration Suite with S/4 Hana Public Cloud","2025-09-09",1,23,0,63,10367,0,7,0,null,null,"integration-forum/how-to-enable-the-event-mesh-from-the-btp-integration-suite-with-s-4-hana/td-p/14212455"],["14186125","how can we partial post good issue outbound delivery using Odata","2025-08-21",3,14,0,64,3572,0,0,0,null,null,"integration-forum/how-can-we-partial-post-good-issue-outbound-delivery-using-odata/td-p/14186125"],["14177563","Logging of Payload using exception subprocess when the receiver IDOC channel is in error","2025-08-11",0,18,0,65,1754,0,2,0,null,null,"integration-forum/logging-of-payload-using-exception-subprocess-when-the-receiver-idoc/td-p/14177563"],["14174987","How to implement Msecs to wait before modification check in CPI","2025-08-07",3,20,0,33,1806,0,2,1,0.6,6,"integration-forum/how-to-implement-msecs-to-wait-before-modification-check-in-cpi/td-p/14174987"],["14171897","Saudi Arabia E-Invoice","2025-08-05",1,14,0,66,1973,0,4,0,null,null,"integration-forum/saudi-arabia-e-invoice/td-p/14171897"],["14169136","CPI SFTP Sender Filename expression to poll three specific files","2025-08-01",4,14,0,33,3089,0,5,1,5.0,67,"integration-forum/cpi-sftp-sender-filename-expression-to-poll-three-specific-files/td-p/14169136"],["14165325","IP Whitelisting Challenge for CPI Tenant","2025-07-29",1,12,0,12,11593,0,14,0,null,null,"integration-forum/ip-whitelisting-challenge-for-cpi-tenant/td-p/14165325"],["14163260","Require XSD for a SAP namespace","2025-07-26",5,22,0,68,955,0,0,0,null,null,"integration-forum/require-xsd-for-a-sap-namespace/td-p/14163260"],["14156929","Filename header to be transported to step 7 of pipeline concept","2025-07-19",5,14,0,33,1782,0,3,0,null,null,"integration-forum/filename-header-to-be-transported-to-step-7-of-pipeline-concept/td-p/14156929"],["14143768","Remove authorization to manually import packages in production","2025-07-03",3,18,0,69,1282,0,1,0,null,null,"integration-forum/remove-authorization-to-manually-import-packages-in-production/td-p/14143768"],["14122532","Is there any API that can list all versions of an Artifact?","2025-06-09",0,12,0,70,815,0,0,0,null,null,"integration-forum/is-there-any-api-that-can-list-all-versions-of-an-artifact/td-p/14122532"],["14121970","unble to open IFlow in any artifact getting below error","2025-06-08",6,8,0,71,2006,4,3,0,null,null,"integration-forum/unble-to-open-iflow-in-any-artifact-getting-below-error/td-p/14121970"],["14119320","Confirm alerts in SAP Cloud ALM using SAP Build Process Automation","2025-06-04",2,20,0,44,1878,3,0,0,null,null,"integration-forum/confirm-alerts-in-sap-cloud-alm-using-sap-build-process-automation/td-p/14119320"],["14097178","Can't use created Integration Suite capabilities","2025-05-09",4,15,0,72,2831,0,3,0,null,null,"integration-forum/can-t-use-created-integration-suite-capabilities/td-p/14097178"],["14090038","Active Directory Plus On Prem - Integration","2025-04-30",2,8,0,73,1966,0,2,0,null,null,"integration-forum/active-directory-plus-on-prem-integration/td-p/14090038"],["14085661","Extract configuration from Integration Design artifacts via API","2025-04-24",3,20,0,44,6442,1,9,0,null,null,"integration-forum/extract-configuration-from-integration-design-artifacts-via-api/td-p/14085661"],["14083289","Integration Suite - iSeries (AS400) DB2 JDBC connection","2025-04-22",1,15,0,30,3115,0,5,0,null,null,"integration-forum/integration-suite-iseries-as400-db2-jdbc-connection/td-p/14083289"],["14071193","CPI to CPI Connection and both tenants will be on different subaccounts at different regions.","2025-04-09",2,18,0,74,2559,0,5,0,null,null,"integration-forum/cpi-to-cpi-connection-and-both-tenants-will-be-on-different-subaccounts-at/td-p/14071193"],["14066302","API Provider - Authentication type - Only two options","2025-04-04",4,14,0,75,1232,0,1,0,null,null,"integration-forum/api-provider-authentication-type-only-two-options/td-p/14066302"],["14048564","Calling SAP Data Professionals!","2025-03-18",1,19,0,76,1292,2,1,0,null,null,"integration-forum/calling-sap-data-professionals/td-p/14048564"],["14029412","Ability to read xlsx file in SAP CI or to send xlsx file from SAP CI to S4HANA and read the excel","2025-02-27",3,17,0,77,1484,0,1,0,null,null,"integration-forum/ability-to-read-xlsx-file-in-sap-ci-or-to-send-xlsx-file-from-sap-ci-to/td-p/14029412"],["14009980","SCIM Connector on CIS in BTP trial version","2025-02-07",4,11,0,78,2547,0,5,0,null,null,"integration-forum/scim-connector-on-cis-in-btp-trial-version/td-p/14009980"],["14009205","Magento 2.7 to SAP Integration","2025-02-06",3,19,0,79,773,0,0,0,null,null,"integration-forum/magento-2-7-to-sap-integration/td-p/14009205"],["14008440","API calls count not matching with IFLOW messages in Intergration suite","2025-02-05",2,23,0,80,1542,0,2,0,null,null,"integration-forum/api-calls-count-not-matching-with-iflow-messages-in-intergration-suite/td-p/14008440"],["13999700","SAP Integration Email Attachment Mail Adapter","2025-01-29",2,1,0,81,3630,0,4,0,null,null,"integration-forum/sap-integration-email-attachment-mail-adapter/td-p/13999700"],["13999560","Create a report with the result of the transports imported using SAP CTMS","2025-01-28",1,21,0,44,3247,5,4,0,null,null,"integration-forum/create-a-report-with-the-result-of-the-transports-imported-using-sap-ctms/td-p/13999560"],["13878962","Discussion forum closes soon!","2024-09-26",3,19,0,82,805,0,0,0,null,null,"integration-forum/discussion-forum-closes-soon/td-p/13878962"]],"authors":[["Shraddha_12-","2356923"],["alexisraj","2280612"],["AGA82","6943"],["RubikWal","1580127"],["chonavin","674984"],["JohnColtrane","79254"],["Ryan-Crosby","13126"],["AdnanSap","1865726"],["dimtriant","2207134"],["Rawel","2116850"],["Jayakrishna_Ponnuru","2188689"],["S0016728925","12382"],["KanishkaDeshak","1385177"],["benchimol7","2268526"],["Aanand_Arun","2272004"],["imonus","1071224"],["Marielo","1469879"],["dnyaneshj","893454"],["LamiyaTahsin_Orpa","2172870"],["Vivek4821","2137949"],["MSoqol","144630"],["LJT_UHN","1678793"],["Erick_Grilo23","2220441"],["85723057325","2154745"],["Adele_Beets","1392623"],["ajmaradiaga","107"],["Puli_Bhuvaneswari","1635505"],["RACHID_AITBOUALE","2203644"],["ranjan-gore-2026","2275918"],["ismail_waked","2224656"],["Benko","1414580"],["MMZ","1431637"],["ivoferreira98","2287523"],["aditya_20","876377"],["eskishore","766351"],["ronaldo_aparecido","202053"],["S0024593235","142553"],["marcomar","315940"],["Soban_Momin","2278321"],["ravkish","2277225"],["manish_kn","256185"],["Zachary_Carrier96","1956530"],["mbeljic","2270881"],["prabhakar_suram67","2274600"],["fjaviergar07","469213"],["MateuszPiotrowski","1161523"],["ankit_kanungo431","2267765"],["andreea_mogos","786989"],["errors","2267886"],["schmeli","2254068"],["ysimalatsar","890120"],["Julien-Gagnier","435263"],["mustafabicer","2263237"],["saikalyanx","1845622"],["rdebie","728922"],["chaitanyadakhale","2259779"],["sunkardutt","826019"],["BabuGunturu","1405011"],["fabianrenneberg","885279"],["juanpmg2","1486805"],["majmal17","2257207"],["FFeil","1499237"],["sivayarabothula","1303121"],["Hanumath","133224"],["Mohamed-Ali-ameen","1659781"],["radhika_dev","1602862"],["Kushala","1575740"],["PriyankaChak","3763"],["anil_sumanth_y","142352"],["JMorozowski","171914"],["dougliu","1437269"],["RaghunathJyesta","2150263"],["kabelomok","128899"],["KathleenThorn52","102679"],["Yogita1","1542143"],["Jerome87","1810966"],["LeanidG","1992952"],["ShivaPalapudi","1514732"],["VedettevanKleef","1412368"],["Jwan_24","175626"],["prasanthi_chavala","183839"],["Supreet_Sekhon","1546989"],["JayanthiPrabhala","1810"]],"boards":[["integrationforum-board","Integration forum","https://community.sap.com/t5/integration-forum/bd-p/integrationforum-board"]],"topics":[["Cloud Integration & iFlows","cloud integration|\\bcpi\\b|iflow|integration flow|\\bci\\b"],["API Management","api management|\\bapim\\b|api proxy|api portal|policy|policies|developer hub|graph"],["Event Mesh & events","event mesh|advanced event mesh|\\baem\\b|event-driven|\\bevents?\\b|kafka|solace|queue"],["Adapters & protocols","adapter|sftp|\\bsoap\\b|odata|\\bhttps?\\b|\\brest\\b|\\bas2\\b|idoc|jdbc|amqp|\\bmail\\b|\\brfc\\b|\\bxi\\b"],["Groovy, mapping & XSLT","groovy|script|mapping|xslt|xpath|message mapping|json|xml"],["PI/PO migration","\\bpi\\b|\\bpo\\b|pi/po|process orchestration|migration|migrate"],["Security & certificates","certificate|oauth|security|keystore|\\bpgp\\b|encrypt|\\bsign(ing|ature)?\\b|authenti|\\bssl\\b|\\btls\\b|mtls"],["B2B, EDI & Integration Advisor","b2b|edi|trading partner|\\btpm\\b|integration advisor|x12|edifact"],["Edge Integration Cell","edge integration cell|\\beic\\b|hybrid"],["Monitoring & operations","monitor|alert|\\blogs?\\b|logging|trace|error|exception|retry|operations|transport|\\bcts\\b"],["S/4HANA, SuccessFactors & Ariba","s/4|s4hana|successfactors|\\bsf\\b|ariba|concur|ecc|fieldglass"],["AI & generative integration","\\bai\\b|genai|generative|joule|copilot|agent|\\bmcp\\b"]],"snapshot":"8 December 2026"};</script>
<script>
(function () {
  const D = window.QA;
  const COL = {solved: 'var(--ok)', replied: 'var(--mid)', none: 'var(--bad)'};
  const LAB = {solved: 'Accepted solution', replied: 'Replied, no accepted solution', none: 'No reply'};
  const ORDER = ['solved', 'replied', 'none'];
  const PAL = ['#0070f2', '#049f9a', '#c87b00', '#df1278', '#75980b', '#8b47d7', '#da6c6c', '#168eff', '#798c77', '#047b77', '#a5741f', '#6e2430', '#5e9a6e', '#8b6fb3', '#d07a52'];
  const fmt = d3.format(','), pct = (a, b) => b ? Math.round(a / b * 100) : 0;
  const fdate = s => d3.utcFormat('%-d %b %Y')(new Date(s + 'T00:00:00Z'));
  const fdur = h => h == null ? '—' : h < 1 ? Math.max(1, Math.round(h * 60)) + ' min' : h < 48 ? (h < 10 ? h.toFixed(1) : Math.round(h)) + ' h' : Math.round(h / 24) + ' days';
  const res = D.topics.map(([n, r]) => [n, new RegExp(r, 'i')]);
  const Q = D.rows.map(r => {
    const [id, title, date, wd, hr, b, a, views, likes, replies, solved, hours, solver, path] = r;
    const status = solved ? 'solved' : replies > 0 ? 'replied' : 'none';
    const au = D.authors[a] || ['?', ''];
    const bd = D.boards[b] || ['', '', ''];
    return {id, title, date, year: date.slice(0, 4), month: date.slice(0, 7), wd, hr, board: bd[1], board_url: bd[2], author: au[0],
      author_url: au[1] ? 'https://community.sap.com/t5/user/viewprofilepage/user-id/' + au[1] : '', views, likes, replies, status, hours,
      solver: solver == null ? null : D.authors[solver], url: path ? 'https://community.sap.com/t5/' + path : '',
      topics: res.filter(([, re]) => re.test(title)).map(([n]) => n)};
  });
  document.getElementById('snap').textContent = D.snapshot;
  const F = {year: '', month: '', topic: '', board: '', status: '', ttr: '', slot: '', solver: '', q: ''};
  const BUCKETS = [['< 1 hour', 1], ['1–6 hours', 6], ['6–24 hours', 24], ['1–3 days', 72], ['3–7 days', 168], ['1–4 weeks', 672], ['> 4 weeks', Infinity]];
  const bucketOf = h => { if (h == null) return ''; for (let i = 0; i < BUCKETS.length; i++) if (h < BUCKETS[i][1]) return BUCKETS[i][0]; return ''; };
  const DAYS = ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'];
  const slotLabel = v => v.startsWith('d') ? DAYS[+v.slice(1)] + ' (all day)' : DAYS[+v.split('-')[0]] + ' ' + String(v.split('-')[1]).padStart(2, '0') + ':00 IST';
  try { const h = new URLSearchParams(location.hash.slice(1)); Object.keys(F).forEach(k => { if (h.get(k)) F[k] = h.get(k); }); } catch (e) {}
  const UI = {sort: {key: 'date', dir: -1}, page: 0, size: 20};
  const match = (q, skip) => { const sk = [].concat(skip || []);
    return (sk.includes('year') || !F.year || q.year === F.year) && (sk.includes('month') || !F.month || q.month === F.month) &&
      (sk.includes('topic') || !F.topic || q.topics.includes(F.topic)) && (sk.includes('board') || !F.board || q.board === F.board) &&
      (sk.includes('status') || !F.status || (F.status === 'answered' ? q.replies > 0 : q.status === F.status)) &&
      (sk.includes('ttr') || !F.ttr || (q.status === 'solved' && bucketOf(q.hours) === F.ttr)) &&
      (sk.includes('slot') || !F.slot || (F.slot.startsWith('d') ? 'd' + q.wd === F.slot : q.wd + '-' + q.hr === F.slot)) &&
      (sk.includes('solver') || !F.solver || (q.solver && q.solver[0] === F.solver)) &&
      (!F.q || (q.title + ' ' + q.author).toLowerCase().includes(F.q.toLowerCase())); };
  const go = id => { const t = el(id); if (!t) return; t.scrollIntoView({behavior: 'smooth', block: 'start'}); t.classList.remove('flash'); void t.offsetWidth; t.classList.add('flash'); };
  const toggle = (k, v, extra) => { const on = F[k] !== v; setF(Object.assign({[k]: on ? v : ''}, on ? (extra || {}) : {})); if (on) setTimeout(() => go('all'), 60); };
  const sortAll = (key, dir) => { UI.sort = {key, dir}; UI.page = 0; document.querySelectorAll('#tb-all-t th[data-sort]').forEach(h => { h.removeAttribute('aria-sort'); if (h.dataset.sort === key) h.setAttribute('aria-sort', dir === 1 ? 'ascending' : 'descending'); }); drawAll(cur); };
  function setF(o) { Object.assign(F, o); UI.page = 0; const h = new URLSearchParams(); Object.keys(F).forEach(k => F[k] && h.set(k, F[k])); try { history.replaceState(null, '', h.toString() ? '#' + h : location.pathname + location.search); } catch (e) {} render(); }
  const el = id => document.getElementById(id);
  const link = (text, url, cls) => { if (url && /^https?:\/\//.test(url)) { const a = document.createElement('a'); a.href = url; a.target = '_blank'; a.rel = 'noopener'; a.textContent = text; if (cls) a.className = cls; return a; } const s = document.createElement('span'); s.textContent = text; return s; };
  const median = arr => { if (!arr.length) return null; const s = arr.slice().sort((a, b) => a - b), m = s.length >> 1; return s.length % 2 ? s[m] : (s[m - 1] + s[m]) / 2; };
  const tipBox = (host) => { let t = host.querySelector('.tip'); if (!t) { t = document.createElement('div'); t.className = 'tip'; host.appendChild(t); } return t; };
  function showTip(host, ev, title, lines) { const t = tipBox(host); t.replaceChildren(); const b = document.createElement('b'); b.textContent = title; t.append(b); lines.forEach(l => { const d = document.createElement('div'); d.textContent = l; t.append(d); }); t.style.display = 'block'; const [x, y] = d3.pointer(ev, host); const w = t.offsetWidth; t.style.left = Math.min(Math.max(0, x - w / 2), host.clientWidth - w) + 'px'; t.style.top = Math.max(0, y - t.offsetHeight - 12) + 'px'; }
  const hideTip = host => { const t = host.querySelector('.tip'); if (t) t.style.display = 'none'; };

  ['lg-status', 'lg-status2', 'lg-status3'].forEach(id => { const L = el(id); ORDER.forEach(s => { const sp = document.createElement('span'); const i = document.createElement('i'); i.style.background = COL[s]; sp.append(i, document.createTextNode(LAB[s])); sp.className = 'clk'; sp.title = 'Show only: ' + LAB[s]; sp.onclick = () => toggle('status', s); L.append(sp); }); });
  const years = [...new Set(Q.map(q => q.year))].sort().reverse();
  el('f-year').replaceChildren(new Option('All years', ''), ...years.map(y => new Option(y, y)));
  el('f-topic').replaceChildren(new Option('All topics', ''), ...D.topics.map(([n]) => new Option(n, n)));
  el('f-year').onchange = e => setF({year: e.target.value});
  el('f-topic').onchange = e => setF({topic: e.target.value});
  el('f-status').onchange = e => setF({status: e.target.value});
  let qt; el('f-q').addEventListener('input', e => { clearTimeout(qt); qt = setTimeout(() => setF({q: e.target.value.trim()}), 250); });
  el('clear').onclick = () => { el('f-q').value = ''; setF(Object.fromEntries(Object.keys(F).map(k => [k, '']))); };
  el('prev').onclick = () => { UI.page = Math.max(0, UI.page - 1); drawAll(cur); };
  el('next').onclick = () => { UI.page++; drawAll(cur); };
  document.querySelectorAll('#tb-all-t th[data-sort]').forEach(th => th.querySelector('button').onclick = () => {
    const k = th.dataset.sort; UI.sort = UI.sort.key === k ? {key: k, dir: -UI.sort.dir} : {key: k, dir: ['title', 'author', 'status'].includes(k) ? 1 : -1}; UI.page = 0;
    document.querySelectorAll('#tb-all-t th[data-sort]').forEach(h => h.removeAttribute('aria-sort')); th.setAttribute('aria-sort', UI.sort.dir === 1 ? 'ascending' : 'descending'); drawAll(cur); });

  let cur = [];
  function render() {
    el('f-year').value = F.year; el('f-topic').value = F.topic; el('f-status').value = F.status; if (document.activeElement !== el('f-q')) el('f-q').value = F.q;
    cur = Q.filter(q => match(q));
    drawChips(); drawKpis(cur); drawInsights(cur); drawYear(); drawRate(); drawMonth(); drawTTR(); drawTopics(); drawBoards(); drawHeat(); drawSolvers(); drawOpen(cur); drawAll(cur);
  }

  function drawListChips(act, names, label) {
    const c = el('list-chips'); c.replaceChildren(); c.hidden = !act.length; if (!act.length) return;
    c.append('Filtered by');
    act.forEach(k => { const b = document.createElement('button'); b.type = 'button'; b.className = 'lchip'; b.textContent = names[k] + ': ' + label(k) + '  ✕'; b.title = 'Remove this filter'; b.onclick = () => { if (k === 'q') el('f-q').value = ''; setF({[k]: ''}); }; c.append(b); });
    const all = document.createElement('button'); all.type = 'button'; all.className = 'lall'; all.textContent = 'Clear all'; all.onclick = () => { el('f-q').value = ''; setF(Object.fromEntries(Object.keys(F).map(k => [k, '']))); }; c.append(all);
  }
  function drawChips() {
    const c = el('chips'); c.replaceChildren();
    const names = {year: 'Year', month: 'Month', topic: 'Topic', board: 'Board', status: 'Status', ttr: 'Time to solution', slot: 'Asked', solver: 'Solved by', q: 'Search'};
    const act = Object.keys(names).filter(k => F[k]);
    const label = k => k === 'status' ? (F[k] === 'answered' ? 'Received a reply' : LAB[F[k]]) : k === 'month' ? d3.utcFormat('%B %Y')(new Date(F[k] + '-01T00:00:00Z')) : k === 'slot' ? slotLabel(F[k]) : F[k];
    drawListChips(act, names, label);
    if (!act.length) { c.textContent = 'No filters applied; all Integration questions are shown.'; return; }
    c.append('Filtered by');
    act.forEach(k => { const s = document.createElement('span'); s.className = 'chip'; s.append(names[k] + ': ' + (k === 'status' ? (F[k] === 'answered' ? 'Received a reply' : LAB[F[k]]) : k === 'month' ? d3.utcFormat('%B %Y')(new Date(F[k] + '-01T00:00:00Z')) : k === 'slot' ? slotLabel(F[k]) : F[k])); const x = document.createElement('button'); x.type = 'button'; x.textContent = '×'; x.setAttribute('aria-label', 'Remove ' + names[k] + ' filter'); x.onclick = () => { if (k === 'q') el('f-q').value = ''; setF({[k]: ''}); }; s.append(x); c.append(s); });
  }

  function drawKpis(R) {
    const n = R.length, solved = R.filter(q => q.status === 'solved'), replied = R.filter(q => q.replies > 0), none = n - replied.length;
    const mt = median(solved.map(q => q.hours).filter(h => h != null)), mv = median(R.map(q => q.views));
    const K = [
      ['Questions', fmt(n), 'In the current view', '#0f2747', 'View all questions', () => { sortAll('date', -1); go('all'); }],
      ['Received a reply', pct(replied.length, n) + '%', fmt(replied.length) + ' questions', '#0f2747', F.status === 'answered' ? 'Clear this filter' : 'Show these only', () => toggle('status', 'answered')],
      ['Accepted solution', pct(solved.length, n) + '%', fmt(solved.length) + ' solved', '#0f2747', F.status === 'solved' ? 'Clear this filter' : 'Show these only', () => toggle('status', 'solved')],
      ['Median time to solution', fdur(mt), 'For solved questions', '#0f2747', 'View the time breakdown', () => go('ttr-card')],
      ['No reply', fmt(none), pct(none, n) + '% of questions', '#0f2747', F.status === 'none' ? 'Clear this filter' : 'Show these only', () => toggle('status', 'none')],
      ['Median views', mv == null ? '—' : fmt(Math.round(mv)), 'Per question', '#0f2747', 'Sort questions by views', () => { sortAll('views', -1); go('all'); }]];
    const stMap = {'Received a reply': 'answered', 'Accepted solution': 'solved', 'No reply': 'none'};
    el('kpis').replaceChildren(...K.map(([l, v, s, c, hint, fn]) => { const d = document.createElement('div'); d.className = 'card kpi clk' + (stMap[l] && F.status === stMap[l] ? ' on' : ''); d.style.setProperty('--k', c);
      d.setAttribute('role', 'button'); d.tabIndex = 0; d.setAttribute('aria-label', l + ': ' + hint);
      const a = document.createElement('p'); a.className = 'l'; a.textContent = l; const b = document.createElement('p'); b.className = 'v'; b.textContent = v; const e = document.createElement('p'); e.className = 's'; e.textContent = s;
      const g = document.createElement('p'); g.className = 'go'; g.textContent = hint + ' →'; d.append(a, b, e, g);
      d.onclick = fn; d.onkeydown = ev => { if (ev.key === 'Enter' || ev.key === ' ') { ev.preventDefault(); fn(); } }; return d; }));
    const lede = el('lede'); lede.replaceChildren();
    const B = t => { const b = document.createElement('b'); b.textContent = t; return b; };
    lede.append(B(fmt(n)), ' questions in the ', link('Integration group forum', 'https://community.sap.com/t5/integration-forum/bd-p/integrationforum-board'), ' match this view. ', B(pct(replied.length, n) + '%'), ' received at least one reply and ', B(pct(solved.length, n) + '%'), ' have an accepted solution', mt != null ? ', with a median time to solution of ' : '.', ...(mt != null ? [B(fdur(mt)), '.'] : []));
  }

  function drawInsights(R) {
    const ul = el('insights'); ul.replaceChildren();
    const add = parts => { const li = document.createElement('li'); parts.forEach(p => li.append(typeof p === 'string' ? p : (() => { if (p.f) { const bt = document.createElement('button'); bt.type = 'button'; bt.className = 'ins'; bt.textContent = p.b; bt.title = 'Filter to this'; bt.onclick = () => { setF(p.f); if (p.go) go(p.go); }; return bt; } const b = document.createElement('b'); b.textContent = p.b; return b; })())); ul.append(li); };
    if (!R.length) { add(['No questions match the current filters.']); return; }
    const solvedH = R.filter(q => q.status === 'solved' && q.hours != null).map(q => q.hours);
    if (solvedH.length >= 5) { const day = solvedH.filter(h => h <= 24).length; add(['Of the questions that were solved, ', {b: pct(day, solvedH.length) + '%'}, ' received their accepted solution within 24 hours, and ', {b: pct(solvedH.filter(h => h > 24 * 7).length, solvedH.length) + '%'}, ' took longer than a week.']); }
    const byY = d3.rollups(R, v => v.length, q => q.year).sort((a, b) => b[1] - a[1]);
    if (byY.length > 1) add(['The busiest year was ', {b: byY[0][0], f: {year: byY[0][0], month: ''}}, ' with ', {b: fmt(byY[0][1])}, ' questions.']);
    const T = D.topics.map(([n]) => { const t = R.filter(q => q.topics.includes(n)); return {n, c: t.length, r: pct(t.filter(q => q.status === 'solved').length, t.length)}; }).filter(t => t.c >= 15);
    if (T.length > 2) { const most = T.slice().sort((a, b) => b.c - a.c)[0], best = T.slice().sort((a, b) => b.r - a.r)[0], worst = T.slice().sort((a, b) => a.r - b.r)[0];
      add(['The most frequently raised topic is ', {b: most.n, f: {topic: most.n}}, ' (' + fmt(most.c) + ' questions). ', {b: best.n, f: {topic: best.n}}, ' questions are solved most often (' + best.r + '%), ', {b: worst.n, f: {topic: worst.n}}, ' least often (' + worst.r + '%).']); }
    const cells = d3.rollups(R, v => v.length, q => q.wd, q => q.hr); let top = null; cells.forEach(([w, hs]) => hs.forEach(([h, c]) => { if (!top || c > top[2]) top = [w, h, c]; }));
    if (top) add(['Questions peak on ', {b: ['Mondays', 'Tuesdays', 'Wednesdays', 'Thursdays', 'Fridays', 'Saturdays', 'Sundays'][top[0]] + ' around ' + String(top[1]).padStart(2, '0') + ':00 IST', f: {slot: top[0] + '-' + top[1]}, go: 'all'}, '. Weekends account for ', {b: pct(R.filter(q => q.wd >= 5).length, R.length) + '%'}, ' of all questions.']);
    const open = R.filter(q => q.status === 'none'); if (open.length) add([{b: fmt(open.length), f: {status: 'none'}, go: 'all'}, ' questions have received no reply; together they have been viewed ', {b: fmt(d3.sum(open, q => q.views))}, ' times.']);
    const sv = d3.rollups(R.filter(q => q.solver), v => v.length, q => q.solver[0]).sort((a, b) => b[1] - a[1]);
    if (sv.length) add(['The top solution provider is ', {b: sv[0][0], f: {solver: sv[0][0]}, go: 'all'}, ' with ', {b: fmt(sv[0][1])}, ' accepted solutions; the top 10 members provided ', {b: pct(d3.sum(sv.slice(0, 10), s => s[1]), d3.sum(sv, s => s[1])) + '%'}, ' of all accepted solutions.']);
  }

  function axisStyle(g) { g.selectAll('.domain').attr('stroke', null); }
  function stacked(id, rows, xKey, tickFmt, onClick, isSel) {
    const host = el(id); host.replaceChildren(); if (!rows.length) { host.textContent = 'No questions match the current filters.'; return; }
    const W = Math.max(host.clientWidth, 280), H = 250, m = {t: 18, r: 6, b: 26, l: 46};
    const svg = d3.select(host).append('svg').attr('width', W).attr('height', H).attr('role', 'img').attr('aria-label', 'Stacked bar chart of questions by outcome');
    const x = d3.scaleBand().domain(rows.map(r => r[xKey])).range([m.l, W - m.r]).padding(.22);
    const y = d3.scaleLinear().domain([0, d3.max(rows, r => r.solved + r.replied + r.none) || 1]).nice().range([H - m.b, m.t]);
    svg.append('g').attr('transform', `translate(${m.l},0)`).call(d3.axisLeft(y).ticks(4).tickSize(-(W - m.l - m.r)).tickFormat(d3.format('~s'))).call(g => g.select('.domain').remove());
    const every = Math.ceil(rows.length / Math.max(1, Math.floor((W - m.l) / 48)));
    svg.append('g').attr('transform', `translate(0,${H - m.b})`).call(d3.axisBottom(x).tickSizeOuter(0).tickFormat((d, i) => i % every ? '' : tickFmt(d))).call(axisStyle);
    const series = d3.stack().keys(ORDER)(rows);
    svg.append('g').selectAll('g').data(series).join('g').style('fill', s => COL[s.key]).selectAll('rect').data(s => s).join('rect')
      .attr('x', d => x(d.data[xKey])).attr('width', x.bandwidth()).attr('y', d => y(d[1])).attr('height', d => Math.max(0, y(d[0]) - y(d[1])))
      .style('opacity', d => isSel && isSel() && !isSel(d.data) ? .3 : 1).style('cursor', onClick ? 'pointer' : null)
      .on('pointermove', (ev, d) => { const r = d.data, t = r.solved + r.replied + r.none; showTip(host, ev, tickFmt(r[xKey], true), [fmt(t) + ' questions', pct(r.solved, t) + '% accepted solution', pct(r.replied, t) + '% replied, not accepted', pct(r.none, t) + '% no reply', ...(onClick ? [isSel && isSel() && isSel(r) ? 'Select to clear' : 'Select to list these questions'] : [])]); })
      .on('pointerleave', () => hideTip(host)).on('click', (ev, d) => onClick && onClick(d.data));
    if (x.bandwidth() >= 26) svg.append('g').selectAll('text').data(rows).join('text').attr('x', r => x(r[xKey]) + x.bandwidth() / 2).attr('y', r => y(r.solved + r.replied + r.none) - 4).attr('text-anchor', 'middle').text(r => fmt(r.solved + r.replied + r.none));
  }
  const tally = (R, key) => { const m = new Map(); R.forEach(q => { const k = q[key]; if (!m.has(k)) m.set(k, {[key]: k, solved: 0, replied: 0, none: 0}); m.get(k)[q.status]++; }); return m; };
  function drawYear() {
    const R = Q.filter(q => match(q, ['year', 'month'])); const rows = [...tally(R, 'year').values()].sort((a, b) => a.year.localeCompare(b.year));
    stacked('ch-year', rows, 'year', d => d, r => toggle('year', r.year, {month: ''}), () => F.year ? (r => r.year === F.year) : F.month ? (r => r.year === F.month.slice(0, 4)) : null);
  }
  function drawMonth() {
    const R = Q.filter(q => match(q, ['year', 'month'])); if (!Q.length) return;
    const last = Q.map(q => q.month).sort().pop(); let [y, m] = last.split('-').map(Number); const months = [];
    for (let i = 0; i < 24; i++) { months.unshift(y + '-' + String(m).padStart(2, '0')); if (--m === 0) { m = 12; y--; } }
    const t = tally(R, 'month'); const rows = months.map(mo => t.get(mo) || {month: mo, solved: 0, replied: 0, none: 0});
    stacked('ch-month', rows, 'month', (d, long) => d3.utcFormat(long ? '%B %Y' : '%b %y')(new Date(d + '-01T00:00:00Z')), r => toggle('month', r.month, {year: ''}), () => F.month ? (r => r.month === F.month) : F.year ? (r => r.month.startsWith(F.year)) : null);
  }
  function drawRate() {
    const host = el('ch-rate'); host.replaceChildren();
    const R = Q.filter(q => match(q, ['year', 'month'])); const rows = d3.rollups(R, v => ({n: v.length, rep: pct(v.filter(q => q.replies > 0).length, v.length), sol: pct(v.filter(q => q.status === 'solved').length, v.length)}), q => q.year).sort((a, b) => a[0].localeCompare(b[0])).filter(r => r[1].n >= 5);
    if (!rows.length) { host.textContent = 'Not enough questions in the current view.'; return; }
    const W = Math.max(host.clientWidth, 280), H = 250, m = {t: 18, r: 14, b: 26, l: 46};
    const svg = d3.select(host).append('svg').attr('width', W).attr('height', H).attr('role', 'img').attr('aria-label', 'Line chart of reply and solution rates by year');
    const x = d3.scalePoint().domain(rows.map(r => r[0])).range([m.l + 10, W - m.r - 10]); const y = d3.scaleLinear().domain([0, 100]).range([H - m.b, m.t]);
    svg.append('g').attr('transform', `translate(${m.l},0)`).call(d3.axisLeft(y).ticks(5).tickSize(-(W - m.l - m.r)).tickFormat(d => d + '%')).call(g => g.select('.domain').remove());
    svg.append('g').attr('transform', `translate(0,${H - m.b})`).call(d3.axisBottom(x).tickSizeOuter(0)).call(axisStyle);
    [['rep', 'var(--accent2)'], ['sol', 'var(--ok)']].forEach(([k, c]) => {
      svg.append('path').datum(rows).attr('fill', 'none').style('stroke', c).attr('stroke-width', 2.5).attr('d', d3.line().x(r => x(r[0])).y(r => y(r[1][k])));
      svg.append('g').selectAll('circle').data(rows).join('circle').attr('cx', r => x(r[0])).attr('cy', r => y(r[1][k])).attr('r', r => F.year === r[0] ? 7 : 5).style('fill', c).style('stroke', 'var(--panel)').attr('stroke-width', 2).style('cursor', 'pointer').style('opacity', r => F.year && F.year !== r[0] ? .35 : 1)
        .on('pointermove', (ev, r) => showTip(host, ev, r[0], [fmt(r[1].n) + ' questions', r[1].rep + '% received a reply', r[1].sol + '% accepted solution', F.year === r[0] ? 'Select to clear' : 'Select to filter'])).on('pointerleave', () => hideTip(host))
        .on('click', (ev, r) => toggle('year', r[0], {month: ''}));
    });
    const lastR = rows[rows.length - 1]; svg.append('text').attr('x', x(lastR[0])).attr('y', y(lastR[1].sol) + 18).attr('text-anchor', 'end').style('fill', 'var(--ok)').style('font-weight', 700).text(lastR[1].sol + '%');
  }
  function drawTTR() {
    const host = el('ch-ttr'); host.replaceChildren(); const R = Q.filter(q => match(q, 'ttr'));
    const H0 = R.filter(q => q.status === 'solved' && q.hours != null).map(q => q.hours);
    if (!H0.length) { host.textContent = 'No solved questions in the current view.'; return; }
    const B = BUCKETS;
    const counts = B.map(([l, hi], i) => ({l, c: H0.filter(h => h >= (i ? B[i - 1][1] : 0) && h < hi).length}));
    const W = Math.max(host.clientWidth, 280), H = 250, m = {t: 22, r: 6, b: 26, l: 46};
    const svg = d3.select(host).append('svg').attr('width', W).attr('height', H).attr('role', 'img').attr('aria-label', 'Histogram of time to accepted solution');
    const x = d3.scaleBand().domain(counts.map(c => c.l)).range([m.l, W - m.r]).padding(.18); const y = d3.scaleLinear().domain([0, d3.max(counts, c => c.c) || 1]).nice().range([H - m.b, m.t]);
    svg.append('g').attr('transform', `translate(${m.l},0)`).call(d3.axisLeft(y).ticks(4).tickSize(-(W - m.l - m.r)).tickFormat(d3.format('~s'))).call(g => g.select('.domain').remove());
    svg.append('g').attr('transform', `translate(0,${H - m.b})`).call(d3.axisBottom(x).tickSizeOuter(0)).call(axisStyle);
    const cs = d3.scaleLinear().domain([0, counts.length - 1]).range(['#049f9a', '#df1278']);
    svg.append('g').selectAll('rect').data(counts).join('rect').attr('x', c => x(c.l)).attr('width', x.bandwidth()).attr('y', c => y(c.c)).attr('height', c => y(0) - y(c.c)).attr('rx', 5).style('fill', (c, i) => cs(i)).style('cursor', 'pointer').style('opacity', c => F.ttr && F.ttr !== c.l ? .3 : 1)
      .on('pointermove', (ev, c) => showTip(host, ev, c.l, [fmt(c.c) + ' questions', pct(c.c, H0.length) + '% of solved questions', F.ttr === c.l ? 'Select to clear' : 'Select to list them'])).on('pointerleave', () => hideTip(host))
      .on('click', (ev, c) => { toggle('ttr', c.l); if (F.ttr) go('all'); });
    svg.append('g').selectAll('text').data(counts).join('text').attr('x', c => x(c.l) + x.bandwidth() / 2).attr('y', c => y(c.c) - 5).attr('text-anchor', 'middle').text(c => pct(c.c, H0.length) + '%');
  }
  function drawTopics() {
    const host = el('ch-topic'); host.replaceChildren();
    const R = Q.filter(q => match(q, 'topic'));
    const rows = D.topics.map(([n]) => { const t = R.filter(q => q.topics.includes(n)); const o = {n, total: t.length}; ORDER.forEach(s => o[s] = t.filter(q => q.status === s).length); return o; }).filter(r => r.total).sort((a, b) => b.total - a.total);
    if (!rows.length) { host.textContent = 'No questions match the current filters.'; return; }
    const max = d3.max(rows, r => r.total);
    rows.forEach(r => { const row = document.createElement('div'); row.className = 'hrow' + (F.topic === r.n ? ' sel' : ''); row.title = F.topic === r.n ? 'Clear this filter' : 'See the questions about ' + r.n;
      const lab = document.createElement('span'); lab.className = 'lab'; lab.textContent = r.n;
      const tr = document.createElement('span'); tr.className = 'track'; tr.style.width = (r.total / max * 100) + '%';
      ORDER.forEach(s => { const sg = document.createElement('span'); sg.className = 'seg'; sg.style.width = (r[s] / r.total * 100) + '%'; sg.style.background = COL[s]; tr.append(sg); });
      const wrap = document.createElement('span'); wrap.append(tr);
      const v = document.createElement('span'); v.className = 'val'; const b = document.createElement('b'); b.textContent = fmt(r.total); v.append(b, ' · ' + pct(r.solved, r.total) + '% solved');
      row.append(lab, wrap, v); row.onclick = () => toggle('topic', r.n); host.append(row); });
  }
  function drawBoards() {
    const host = el('ch-board'); host.replaceChildren();
    const R = Q.filter(q => match(q, 'board'));
    const g = d3.rollups(R, v => { const o = {total: v.length, url: v[0].board_url}; ORDER.forEach(s => o[s] = v.filter(q => q.status === s).length); return o; }, q => q.board).sort((a, b) => b[1].total - a[1].total);
    if (!g.length) { host.textContent = 'No questions match the current filters.'; return; }
    const max = d3.max(g, r => r[1].total);
    g.forEach(([n, r]) => { const row = document.createElement('div'); row.className = 'hrow' + (F.board === n ? ' sel' : ''); row.title = F.board === n ? 'Clear this filter' : 'See the questions on ' + n;
      const lab = document.createElement('span'); lab.className = 'lab'; lab.textContent = n;
      const tr = document.createElement('span'); tr.className = 'track'; tr.style.width = Math.max(2, r.total / max * 100) + '%';
      ORDER.forEach(s => { const sg = document.createElement('span'); sg.className = 'seg'; sg.style.width = (r[s] / r.total * 100) + '%'; sg.style.background = COL[s]; tr.append(sg); });
      const wrap = document.createElement('span'); wrap.append(tr);
      const v = document.createElement('span'); v.className = 'val'; const b = document.createElement('b'); b.textContent = fmt(r.total); v.append(b, ' · ' + pct(r.solved, r.total) + '% solved');
      if (r.url && /^https:\/\//.test(r.url)) { const a = link(' ↗', r.url); a.title = 'Open ' + n + ' on SAP Community'; a.style.textDecoration = 'none'; a.onclick = e => e.stopPropagation(); v.append(a); }
      row.append(lab, wrap, v); row.onclick = () => toggle('board', n); host.append(row); });
  }
  function drawHeat() {
    const R = Q.filter(q => match(q, 'slot'));
    const host = el('ch-heat'); host.replaceChildren(); if (!R.length) { host.textContent = 'No questions match the current filters.'; return; }
    const days = ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'];
    const grid = days.map(() => Array(24).fill(0)); R.forEach(q => grid[q.wd][q.hr]++);
    const W = Math.max(host.clientWidth, 300), m = {t: 6, r: 4, b: 22, l: 34}; const cw = (W - m.l - m.r) / 24, ch = Math.min(28, Math.max(18, cw * 1.1)); const H = m.t + m.b + ch * 7;
    const svg = d3.select(host).append('svg').attr('width', W).attr('height', H).attr('role', 'img').attr('aria-label', 'Heatmap of questions by weekday and hour in IST');
    const max = d3.max(grid.flat()) || 1; const col = d3.scaleSequential(d3.interpolateRgb('#eef2f7', getComputedStyle(document.documentElement).getPropertyValue('--accent').trim() || '#4f46e5')).domain([0, max]);
    const cells = []; grid.forEach((r, d) => r.forEach((c, h) => cells.push({d, h, c})));
    svg.append('g').selectAll('rect').data(cells).join('rect').attr('x', c => m.l + c.h * cw + 1).attr('y', c => m.t + c.d * ch + 1).attr('width', Math.max(1, cw - 2)).attr('height', ch - 2).attr('rx', 3).style('fill', c => c.c ? col(c.c) : '#f8fafc').style('cursor', 'pointer')
      .style('opacity', c => !F.slot ? 1 : (F.slot.startsWith('d') ? 'd' + c.d === F.slot : c.d + '-' + c.h === F.slot) ? 1 : .25)
      .attr('stroke', c => F.slot === c.d + '-' + c.h ? 'var(--ink)' : null).attr('stroke-width', 1.5)
      .on('pointermove', (ev, c) => showTip(host, ev, days[c.d] + ' ' + String(c.h).padStart(2, '0') + ':00–' + String(c.h).padStart(2, '0') + ':59 IST', [fmt(c.c) + ' questions', F.slot === c.d + '-' + c.h ? 'Select to clear' : 'Select to list them'])).on('pointerleave', () => hideTip(host))
      .on('click', (ev, c) => { toggle('slot', c.d + '-' + c.h); if (F.slot) go('all'); });
    svg.append('g').selectAll('text').data(days).join('text').attr('x', m.l - 6).attr('y', (d, i) => m.t + i * ch + ch / 2 + 4).attr('text-anchor', 'end').text(d => d)
      .style('cursor', 'pointer').style('font-weight', (d, i) => F.slot === 'd' + i ? 700 : null).on('click', (ev, d) => toggle('slot', 'd' + days.indexOf(d)))
      .append('title').text(d => 'Show questions asked on ' + d);
    svg.append('g').selectAll('text').data(d3.range(0, 24, cw < 18 ? 3 : 2)).join('text').attr('x', h => m.l + h * cw + cw / 2).attr('y', H - 6).attr('text-anchor', 'middle').text(h => String(h).padStart(2, '0'));
  }
  const avatar = name => { const s = document.createElement('span'); s.className = 'av'; let h = 0; for (const ch of name) h = (h * 31 + ch.charCodeAt(0)) >>> 0; s.style.background = `linear-gradient(135deg,${PAL[h % PAL.length]},${PAL[(h >>> 4) % PAL.length]})`; s.textContent = name.replace(/[^A-Za-z]/g, '').slice(0, 2).toUpperCase() || '?'; return s; };
  const tdNode = (node, cls) => { const td = document.createElement('td'); if (cls) td.className = cls; if (typeof node === 'string') td.textContent = node; else td.append(node); return td; };
  const empty = (tb, n, msg) => { const tr = document.createElement('tr'); const td = tdNode(msg); td.colSpan = n; tr.append(td); tb.replaceChildren(tr); };
  function drawSolvers() {
    const R = Q.filter(q => match(q, 'solver'));
    const tb = el('tb-solvers'); const g = d3.rollups(R.filter(q => q.solver), v => ({n: v.length, t: median(v.map(q => q.hours).filter(h => h != null)), uid: v[0].solver[1]}), q => q.solver[0]).sort((a, b) => b[1].n - a[1].n).slice(0, 10);
    if (!g.length) return empty(tb, 3, 'No accepted solutions in the current view.');
    tb.replaceChildren(...g.map(([name, v]) => { const tr = document.createElement('tr'); const who = document.createElement('span'); who.append(avatar(name), link(name, v.uid ? 'https://community.sap.com/t5/user/viewprofilepage/user-id/' + v.uid : '')); tr.append(tdNode(who, 'nw'), tdNode(fmt(v.n), 'num'), tdNode(fdur(v.t), 'num')); tr.className = 'clk' + (F.solver === name ? ' on' : ''); tr.title = F.solver === name ? 'Clear this filter' : 'Show the questions ' + name + ' solved'; tr.onclick = e => { if (e.target.closest('a')) return; toggle('solver', name); if (F.solver) go('all'); }; return tr; }));
  }
  function drawOpen(R) {
    const tb = el('tb-open'); const rows = R.filter(q => q.status !== 'solved').sort((a, b) => b.views - a.views).slice(0, 10);
    if (!rows.length) return empty(tb, 3, 'All questions in the current view has an accepted solution.');
    tb.replaceChildren(...rows.map(q => { const tr = document.createElement('tr'); tr.append(tdNode(link(q.title, q.url), 't'), tdNode(fmt(q.views), 'num'), tdNode(fmt(q.replies), 'num')); tr.className = 'clk'; tr.onclick = e => { if (!e.target.closest('a') && q.url) window.open(q.url, '_blank', 'noopener'); }; return tr; }));
  }
  function drawAll(R) {
    const tb = el('tb-all'); const {key, dir} = UI.sort; const sk = {status: q => ORDER.indexOf(q.status), hours: q => q.hours == null ? Infinity * dir : q.hours};
    const rows = R.slice().sort((a, b) => { const x = sk[key] ? sk[key](a) : a[key], y = sk[key] ? sk[key](b) : b[key]; return (typeof x === 'number' ? x - y : String(x).localeCompare(String(y))) * dir; });
    window.qaExportRows = rows; const pages = Math.max(1, Math.ceil(rows.length / UI.size)); UI.page = Math.min(UI.page, pages - 1);
    el('prev').disabled = UI.page <= 0; el('next').disabled = UI.page >= pages - 1;
    el('pg').textContent = rows.length ? 'Questions ' + fmt(UI.page * UI.size + 1) + '–' + fmt(Math.min(rows.length, (UI.page + 1) * UI.size)) + ' of ' + fmt(rows.length) : '—';
    if (!rows.length) return empty(tb, 7, 'No questions match the current filters.');
    const pill = s => { const p = document.createElement('span'); p.className = 'pill ' + {solved: 'p-ok', replied: 'p-mid', none: 'p-bad'}[s]; p.textContent = {solved: 'Solved', replied: 'Replied', none: 'No reply'}[s]; return p; };
    tb.replaceChildren(...rows.slice(UI.page * UI.size, (UI.page + 1) * UI.size).map(q => { const tr = document.createElement('tr');
      tr.append(tdNode(link(q.title, q.url), 't'), tdNode(link(q.author, q.author_url), 'nw'), tdNode(fdate(q.date), 'nw'), tdNode(pill(q.status)), tdNode(fmt(q.replies), 'num'), tdNode(fmt(q.views), 'num'), tdNode(q.status === 'solved' ? fdur(q.hours) : '—', 'num')); tr.className = 'clk'; tr.onclick = e => { if (!e.target.closest('a') && q.url) window.open(q.url, '_blank', 'noopener'); }; return tr; }));
  }
  let rt; window.addEventListener('resize', () => { clearTimeout(rt); rt = setTimeout(render, 150); });
  render();
})();
</script>

<style id="formal-theme">
/* Formal theme: navy and slate, flat surfaces */
:root{--fx-navy:#0f2747;--fx-blue:#0070f2;--fx-steel:#89d1ff;--fx-light:#e8edf3;--fx-line:#d9dee5;--fx-bg:#f4f6f8;--fx-ink:#1b2430;--fx-muted:#5f6b7a;--fx-sans:-apple-system,BlinkMacSystemFont,"Segoe UI",Roboto,"Helvetica Neue",Arial,sans-serif}
html,body{background:var(--fx-bg)!important}
body{color:var(--fx-ink)}
#intro,.hero{background:var(--fx-navy)!important;border-radius:6px!important;box-shadow:none!important;border-left:6px solid var(--fx-steel)}
#intro::after,.hero::after{display:none!important}
#intro::before,.badge{background:none!important;border:0!important;padding:0!important;border-radius:0!important;letter-spacing:.16em!important;color:#b8c7d9!important;font-size:12px!important;font-weight:600}
#intro .rb-title,.hero h1{font-family:var(--fx-sans)!important;font-weight:600!important;letter-spacing:-.01em;color:#fff!important}
#intro .rb-intro,#intro .rb-lede,.hero p{color:#d5deea!important}
#intro .rb-lede b,.hero b{color:#fff!important}
.rb-tabs a,.tabs a{border-radius:4px!important;border-color:rgba(255,255,255,.35)!important}
.rb-tabs a.on,.tabs a.on{background:#fff!important;color:var(--fx-navy)!important}
.rb-card,.card,details#method{border-radius:6px!important;box-shadow:none!important;border:1px solid var(--fx-line)!important;background:#fff}
#filters{background:#fff!important}
.rb-field,.field{color:var(--fx-muted)!important}
.dash-select,.rb-search,.field select,.field input{border-radius:4px!important;border-color:var(--fx-line)!important}
.dash-select:focus,.rb-search:focus,.field select:focus,.field input:focus{outline:none;border-color:var(--fx-blue)!important;box-shadow:0 0 0 3px rgba(31,78,121,.15)!important}
#rb-clear,.btn{background:var(--fx-navy)!important;color:#fff!important;border-radius:4px!important;box-shadow:none!important}
.rb-chip,.chip,.rb-lf-chip,.lchip{background:var(--fx-light)!important;border:1px solid #cfd8e3!important;color:var(--fx-ink)!important;border-radius:4px!important}
.rb-lf-all,.lall{background:#fff!important;border:1px solid #cfd8e3!important;color:var(--fx-navy)!important;border-radius:4px!important}
.rb-lf-all:hover,.lall:hover,.rb-lf-chip:hover,.lchip:hover{background:#dde5ee!important}
.rb-kpis .rb-card,.kpi{background:#fff!important;--k:var(--fx-navy)!important}
.rb-kpis .rb-card::before,.kpi::before{height:3px!important;background:var(--fx-blue)!important}
.rb-kpis .rb-card .rb-kpi-val,.kpi .v{color:var(--fx-navy)!important;font-family:var(--fx-sans)!important;font-weight:600}
.rb .rb-kpi-go,.kpi .go,.kpi button,.kpi a{color:var(--fx-blue)!important}
.rb-kpis .rb-card:hover,.rb .rb-click:hover{transform:none!important;box-shadow:0 0 0 1px var(--fx-blue)!important}
.rb-h2::before,.h2::before{width:4px!important;height:18px!important;border-radius:0!important;background:var(--fx-blue)!important}
.rb-h2,.h2{color:var(--fx-navy)}
.insights b{color:var(--fx-navy)!important}
.rb-hrow:hover,.hrow:hover{background:#f0f3f7!important}
.rb-hrow.sel,.hrow.sel{background:var(--fx-light)!important;outline:1px solid #b8c6d6!important}
.rb-hrow .lab:hover{color:var(--fx-blue)!important}
.rb-hrow .ext{color:var(--fx-blue)!important}
.rb-hrow .track,.hrow .track{border-radius:2px!important}
.rb-hrow .bar{border-radius:2px!important}
.rb-table thead th,th{background:#eef1f5!important;color:#3d4a5c!important}
.rb-table tbody tr:nth-child(even) td{background:#fafbfc!important}
.rb-table tbody tr:hover td,tbody tr:hover td{background:#eef3f8!important}
.rb-table td.t a,.rb-table th button:hover{color:var(--fx-navy)!important}
.rb-table td.t a:hover,.rb-table td.b a{color:var(--fx-blue)!important}
#top-viewed td.num,#top-liked td.num:nth-child(3){color:var(--fx-blue)!important}
#top-authors .rb-linkbtn{background:var(--fx-light)!important;color:var(--fx-navy)!important;border-radius:4px!important}
.rb-pager .rb-btn,.pager button,.rb-btn{border-radius:4px!important;border-color:#cfd8e3!important;color:var(--fx-navy)!important}
.rb-tip,.tip{border-radius:4px!important}
.rb-tip div{color:var(--fx-navy)!important}
details#method summary,details summary{color:var(--fx-navy)!important}
.rb-foot{border-image:none!important;border-top:1px solid var(--fx-line)!important}
.p-ok{background:#e3ebf4!important;color:#14325c!important}.p-mid{background:#eef1f5!important;color:#3d4a5c!important}.p-bad{background:#f3eee4!important;color:#6b5428!important}
.sitenav{background:#fff!important;border-bottom:1px solid var(--fx-line)!important;-webkit-backdrop-filter:none!important;backdrop-filter:none!important}
.sitenav .sn-brand{color:var(--fx-navy)!important;font-weight:600!important}
.sitenav .sn-brand svg{box-shadow:none!important;border-radius:6px!important}
.sitenav .sn-links a{border-radius:4px!important;color:#3d4a5c!important}
.sitenav .sn-links a:hover,.sitenav .sn-links a.on{background:var(--fx-light)!important;color:var(--fx-navy)!important}
@media (prefers-color-scheme:dark){
 :root{--fx-line:#24344a;--fx-bg:#0d1520;--fx-ink:#e2e8f0;--fx-muted:#9aa8b8;--fx-light:#1a2a3f}
 .rb-card,.card,details#method,#filters,.rb-kpis .rb-card,.kpi,.sitenav{background:#121e2d!important}
 .rb-kpis .rb-card .rb-kpi-val,.kpi .v,.rb-h2,.h2,.insights b,.sitenav .sn-brand,.rb-table td.t a{color:#e2e8f0!important}
 .rb-table thead th,th{background:#17263a!important;color:#b8c4d2!important}
 .rb-table tbody tr:nth-child(even) td{background:#101b29!important}
 .rb-table tbody tr:hover td,tbody tr:hover td,.rb-hrow:hover,.hrow:hover{background:#1a2a3f!important}
 .rb-chip,.chip,.rb-lf-chip,.lchip,.rb-lf-all,.lall,#top-authors .rb-linkbtn,.rb-pager .rb-btn,.rb-btn{background:#1a2a3f!important;border-color:#2c405a!important;color:#e2e8f0!important}
 .sitenav .sn-links a{color:#b8c4d2!important}.sitenav .sn-links a:hover,.sitenav .sn-links a.on{background:#1a2a3f!important;color:#fff!important}
 .rb-table td.t a:hover,.rb-table td.b a,.rb .rb-kpi-go,.rb-hrow .ext,#top-viewed td.num,#top-liked td.num:nth-child(3){color:#9cc0e6!important}
}

/* accent colours: teal, gold, burgundy */
#intro,.hero{border-left-color:#c87b00!important}
#intro::before,.badge{color:#e3c27f!important}
#kpi-posts{--fxk:#0070f2}#kpi-views{--fxk:#049f9a}#kpi-median{--fxk:#c87b00}#kpi-authors{--fxk:#df1278}#kpi-likes{--fxk:#5d36ff}
.kpis .kpi:nth-child(1){--fxk:#0070f2}.kpis .kpi:nth-child(2){--fxk:#049f9a}.kpis .kpi:nth-child(3){--fxk:#047b77}.kpis .kpi:nth-child(4){--fxk:#c87b00}.kpis .kpi:nth-child(5){--fxk:#df1278}.kpis .kpi:nth-child(6){--fxk:#5d36ff}
.rb-kpis .rb-card::before,.kpi::before{background:var(--fxk,#0070f2)!important}
.rb-kpis .rb-card .rb-kpi-val,.kpi .v{color:var(--fxk,#0f2747)!important}
#by-month .rb-h2::before,#by-month.rb-h2::before,#top-authors .rb-h2::before,#rate-card .h2::before,#ttr-card .h2::before{background:#049f9a!important}
#by-topic .rb-h2::before,#top-viewed .rb-h2::before,#topic-card .h2::before,#heat-card .h2::before{background:#c87b00!important}
#by-board .rb-h2::before,#top-liked .rb-h2::before,#boards-card .h2::before,#solver-card .h2::before{background:#df1278!important}
.sitenav .sn-links a.on{box-shadow:inset 0 -2px 0 #c87b00}
.p-ok{background:#e0f0ee!important;color:#047b77!important}.p-bad{background:#f6ecd9!important;color:#7a5413!important}

/* extended palette: forest, plum, terracotta, ocean, slate */
#kpi-likes{--fxk:#8b47d7}
.kpis .kpi:nth-child(3){--fxk:#75980b}.kpis .kpi:nth-child(5){--fxk:#da6c6c}.kpis .kpi:nth-child(6){--fxk:#8b47d7}
#top-authors .rb-h2::before,#solver-card .h2::before{background:#75980b!important}
#top-viewed .rb-h2::before,#heat-card .h2::before{background:#168eff!important}
#top-liked .rb-h2::before,#ttr-card .h2::before{background:#da6c6c!important}
#all-posts .rb-h2::before,#all .h2::before,#open-card .h2::before{background:#8b47d7!important}
#method summary,details summary{color:#798c77!important}
#top-authors .rb-linkbtn{background:#e5f0e8!important;color:#2c5e3b!important}
#top-viewed td.num{color:#168eff!important}#top-liked td.num:nth-child(3){color:#da6c6c!important}
@media (prefers-color-scheme:dark){.rb-kpis .rb-card .rb-kpi-val,.kpi .v{filter:brightness(1.6)}}
</style>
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
(function(){var b=document.getElementById('xl-questions');if(!b)return;b.addEventListener('click',function(){
  var t=(document.querySelector('.hero h1, h1')||{}).textContent||'Questions';
  var S={solved:'Solved',replied:'Replied',none:'No reply'};
  xlExport(b,function(){return (window.qaExportRows||[]).map(function(q){return {'Question':q.title,'Asked by':q.author,'Asked':q.date.slice(0,10),'Status':S[q.status]||q.status,'Replies':q.replies,'Views':q.views,'Hours to solution':q.hours==null?'':Math.round(q.hours*10)/10,'Solution provider':q.solver?q.solver[0]:'','Board':q.board,'Topics':(q.topics||[]).join(', '),'Question link':q.url,'Asker profile':q.author_url};});},
    ['Question','Asked by','Asked','Status','Replies','Views','Hours to solution','Solution provider','Board','Topics','Question link','Asker profile'],[70,22,12,10,8,8,16,22,28,30,60,50],
    (function(n){n=n.replace(/\s*(Dashboard|Q&A)\s*$/i,'').trim();return /question/i.test(n)?n:n+' questions';})(t));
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
