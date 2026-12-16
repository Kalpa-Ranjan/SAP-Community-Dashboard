<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 64 64'%3E%3Cdefs%3E%3ClinearGradient id='g' x1='0' y1='0' x2='1' y2='1'%3E%3Cstop offset='0' stop-color='%231F4E79'/%3E%3Cstop offset='1' stop-color='%230B1E38'/%3E%3C/linearGradient%3E%3C/defs%3E%3Crect width='64' height='64' rx='14' fill='url%28%23g%29'/%3E%3Cpath d='M33.66 13.07A19 19 0 1 1 27.08 50.35' stroke='%23ffffff' stroke-width='6.5' fill='none' stroke-linecap='round'/%3E%3Cpath d='M23.97 49.22A19 19 0 0 1 14.15 25.50' stroke='%233fb8ae' stroke-width='6.5' fill='none' stroke-linecap='round'/%3E%3Cpath d='M15.55 22.50A19 19 0 0 1 30.34 13.07' stroke='%23e3b04b' stroke-width='6.5' fill='none' stroke-linecap='round'/%3E%3Crect x='24' y='33' width='4.4' height='8' rx='1.2' fill='%23fff' opacity='.75'/%3E%3Crect x='29.8' y='28' width='4.4' height='13' rx='1.2' fill='%23fff' opacity='.9'/%3E%3Crect x='35.6' y='23' width='4.4' height='18' rx='1.2' fill='%23e3b04b'/%3E%3C/svg%3E">
<link rel="apple-touch-icon" href="https://kalpabehera.in/wp-content/uploads/2026/12/sap-community-insights-icon.png">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>AI Forum on SAP Community – analysis</title>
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
.hero{position:relative;overflow:hidden;background:linear-gradient(120deg, #3b0764 0%, #7e22ce 40%, #db2777 75%, #f97316 100%);color:#fff;border-radius:20px;padding:30px 30px 28px;box-shadow:0 14px 40px rgba(15,23,42,.25)}
.hero::after{content:"";position:absolute;right:-90px;top:-90px;width:300px;height:300px;border-radius:50%;background:radial-gradient(circle,rgba(255,255,255,.2),transparent 70%)}
.badge{display:inline-block;font-size:12px;letter-spacing:.08em;text-transform:uppercase;background:rgba(255,255,255,.16);border:1px solid rgba(255,255,255,.3);padding:4px 10px;border-radius:999px;margin-bottom:12px}
.hero h1{font-family:var(--serif);font-weight:400;font-size:clamp(26px,3.4vw,38px);margin:0 0 10px;line-height:1.15}
.hero p{margin:0;max-width:62rem;line-height:1.6;color:rgba(255,255,255,.92)}
.hero b{color:#fde68a}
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
<header class="fx-shell" id="sitenav"><div class="fx-shell-in"><a class="fx-brand" href="/" aria-label="SAP Community Insights home"><svg width="28" height="28" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 64 64"><defs><linearGradient id="sng" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#1F4E79"/><stop offset="1" stop-color="#0B1E38"/></linearGradient></defs><rect width="64" height="64" rx="14" fill="url(#sng)"/><path d="M33.66 13.07A19 19 0 1 1 27.08 50.35" stroke="#ffffff" stroke-width="6.5" fill="none" stroke-linecap="round"/><path d="M23.97 49.22A19 19 0 0 1 14.15 25.50" stroke="#3fb8ae" stroke-width="6.5" fill="none" stroke-linecap="round"/><path d="M15.55 22.50A19 19 0 0 1 30.34 13.07" stroke="#e3b04b" stroke-width="6.5" fill="none" stroke-linecap="round"/><rect x="24" y="33" width="4.4" height="8" rx="1.2" fill="#fff" opacity=".75"/><rect x="29.8" y="28" width="4.4" height="13" rx="1.2" fill="#fff" opacity=".9"/><rect x="35.6" y="23" width="4.4" height="18" rx="1.2" fill="#e3b04b"/></svg><span>SAP Community Insights</span></a><span class="fx-sep" aria-hidden="true"></span><span class="fx-app">AI Q&A</span><nav class="fx-nav" aria-label="Site"><a href="/">Home</a><a href="/rap-dashboard/">RAP</a><a href="/cap-dashboard/">CAP</a><a href="/ai-dashboard/" class="on" aria-current="page">AI</a><a href="/integration-dashboard/">Integration</a><a href="/abap-keyword/">ABAP Keywords</a><a href="/released-apis-dashboard/">Released APIs</a></nav><details class="fx-menu"><summary aria-label="Open site menu"><svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M4 7h16M4 12h16M4 17h16"/></svg></summary><nav aria-label="Site menu"><a href="/">Home</a><a href="/rap-dashboard/">RAP</a><a href="/cap-dashboard/">CAP</a><a href="/ai-dashboard/" class="on" aria-current="page">AI</a><a href="/integration-dashboard/">Integration</a><a href="/abap-keyword/">ABAP Keywords</a><a href="/released-apis-dashboard/">Released APIs</a></nav></details></div></header>
<script>try{if(window.self!==window.top){var n=document.getElementById("sitenav");n.parentNode.removeChild(n);}}catch(e){}</script>

<div class="qa">
  <header class="hero" id="intro">
    <span class="badge">SAP Community · AI · Forum</span>
    <h1>AI questions on SAP Community</h1>
    <p id="lede">Loading…</p>
    <nav class="tabs"><a href="./" target="_top">Blog posts</a><a class="on" href="#">Forum</a><a href="https://community.sap.com/t5/artificial-intelligence-forum/bd-p/aiforum-board" target="_blank" rel="noopener">Post a question on SAP Community ↗</a></nav>
  </header>

  <section class="card" id="filters">
    <div class="filters">
      <label class="field">Year<select id="f-year"></select></label>
      <label class="field">Topic<select id="f-topic"></select></label>
      <label class="field">Status<select id="f-status">
        <option value="">All statuses</option><option value="answered">Received a reply</option><option value="solved">Accepted solution</option>
        <option value="replied">Replied, no accepted solution</option><option value="none">No reply</option></select></label>
      <label class="field" style="flex:2 1 14rem">Search titles or authors<input id="f-q" type="search" placeholder="e.g. Joule, RAG, agents" autocomplete="off"></label>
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
    <p>Snapshot of <span id="snap"></span> from SAP Community's public search API (LiQL): every top-level thread on the Artificial Intelligence group's Forum board, with its reply count, views and whether it is marked solved. For solved questions, the time to solution is measured from the question to the earliest reply marked as the accepted solution, and that reply's author is the solution provider. “No reply” means the reply count was zero at the snapshot. Weekday and hour are converted to India Standard Time. Topics come from keywords in the question title.</p>
  </details>
  <p class="foot">Data: SAP Community public search API · Independent analysis, not affiliated with SAP SE.</p>
</div>
<script>window.QA = {"rows":[["14528386","Reset Quota, is not working","2026-11-24",1,3,0,0,85,0,0,0,null,null,"artificial-intelligence-forum/reset-quota-is-not-working/td-p/14528386"],["14490652","How does an autonomous agent deliver a proactively-generated message to the end user in Joule Work?","2026-09-23",2,18,0,1,229,0,0,0,null,null,"artificial-intelligence-forum/how-does-an-autonomous-agent-deliver-a-proactively-generated-message-to-the/td-p/14490652"],["14489632","I want to add a JWD skill-sap-rfx-word-response","2026-09-22",1,15,0,2,321,0,1,0,null,null,"artificial-intelligence-forum/i-want-to-add-a-jwd-skill-sap-rfx-word-response/td-p/14489632"],["14487626","Real-world AI use cases during ECC to S/4HANA migration — what's working for your team?","2026-09-18",4,18,0,3,336,0,0,0,null,null,"artificial-intelligence-forum/real-world-ai-use-cases-during-ecc-to-s-4hana-migration-what-s-working-for/td-p/14487626"],["14476308","Call for 30 min AI Interviews: People First - AI Adoption Through Your Eyes","2026-08-31",0,16,0,4,377,0,0,0,null,null,"artificial-intelligence-forum/call-for-30-min-ai-interviews-people-first-ai-adoption-through-your-eyes/td-p/14476308"],["14470810","Can a \"wrapper\" skill check Jira MCP status and route to topic-specific workflows?","2026-08-24",0,17,0,5,369,0,3,0,null,null,"artificial-intelligence-forum/can-a-quot-wrapper-quot-skill-check-jira-mcp-status-and-route-to-topic/td-p/14470810"],["14468979","Unable to Find Joule URL for ADT AI Quick Fix Configuration in an Internal BTP Test System","2026-08-21",4,7,0,6,331,0,0,0,null,null,"artificial-intelligence-forum/unable-to-find-joule-url-for-adt-ai-quick-fix-configuration-in-an-internal/td-p/14468979"],["14461501","Joule Studio CLI Login Fails with 401 invalid_client: app_tid","2026-08-11",1,20,0,7,998,3,1,0,null,null,"artificial-intelligence-forum/joule-studio-cli-login-fails-with-401-invalid-client-app-tid/td-p/14461501"],["14446303","How are you implementing AI-powered search across SAP business documents?","2026-07-22",2,16,0,9,562,1,2,1,1.7,8,"artificial-intelligence-forum/how-are-you-implementing-ai-powered-search-across-sap-business-documents/td-p/14446303"],["14434899","Event‑driven architecture","2026-07-07",1,2,0,8,613,3,5,1,330.9,8,"artificial-intelligence-forum/event-driven-architecture/td-p/14434899"],["14434898","BTP + Joule integration","2026-07-07",1,2,0,8,975,2,8,1,330.9,8,"artificial-intelligence-forum/btp-joule-integration/td-p/14434898"],["14434383","Begin with Sap BTp and sap Joule","2026-07-06",0,16,0,10,451,1,2,0,null,null,"artificial-intelligence-forum/begin-with-sap-btp-and-sap-joule/td-p/14434383"],["14429607","How long it will take for approving my Blog?","2026-06-29",0,22,0,11,447,2,2,1,171.3,11,"artificial-intelligence-forum/how-long-it-will-take-for-approving-my-blog/td-p/14429607"],["14426803","Blogpost Approval Timelines","2026-06-25",3,6,0,12,374,0,1,0,null,null,"artificial-intelligence-forum/blogpost-approval-timelines/td-p/14426803"],["14413273","Document Ai Service","2026-06-08",0,15,0,14,853,1,7,1,22.4,13,"artificial-intelligence-forum/document-ai-service/td-p/14413273"],["14412461","Access Denied on AI Launchpad - SAP Generative AI Hub 30-Day Trial","2026-06-06",5,18,0,15,1391,2,2,0,null,null,"artificial-intelligence-forum/access-denied-on-ai-launchpad-sap-generative-ai-hub-30-day-trial/td-p/14412461"],["14384438","Agentic coding: does it really work, or is it just a skill issue on my side?","2026-04-28",1,7,0,16,1826,1,6,0,null,null,"artificial-intelligence-forum/agentic-coding-does-it-really-work-or-is-it-just-a-skill-issue-on-my-side/td-p/14384438"],["14383635","Week 4: AI Developer Challenge SAP-RPT-1 Model","2026-04-27",0,12,0,17,27387,11,87,0,null,null,"artificial-intelligence-forum/week-4-ai-developer-challenge-sap-rpt-1-model/td-p/14383635"],["14377616","Week 3 - Use AI Agents with Grounding Tools","2026-04-19",6,22,0,17,20482,14,104,0,null,null,"artificial-intelligence-forum/week-3-use-ai-agents-with-grounding-tools/td-p/14377616"],["14371763","Week 2 – Building AI Agents with CrewAI and Generative AI Hub","2026-04-13",0,0,0,19,41670,25,161,1,36.5,18,"artificial-intelligence-forum/week-2-building-ai-agents-with-crewai-and-generative-ai-hub/td-p/14371763"],["14370389","CAP vs RAP confusion in real projects","2026-04-10",4,7,0,8,1158,4,3,1,7.2,20,"artificial-intelligence-forum/cap-vs-rap-confusion-in-real-projects/td-p/14370389"],["14370388","SAP Business Technology Platform API Management layer.","2026-04-10",4,7,0,8,1256,2,5,1,255.3,8,"artificial-intelligence-forum/sap-business-technology-platform-api-management-layer/td-p/14370388"],["14370387","Event-driven architecture","2026-04-10",4,7,0,8,3268,5,12,1,1138.9,8,"artificial-intelligence-forum/event-driven-architecture/td-p/14370387"],["14366146","AI Developer Challenge - Week 1: Grounding with SAP Generative AI Hub","2026-04-06",0,1,0,19,86084,49,358,1,37.8,21,"artificial-intelligence-forum/ai-developer-challenge-week-1-grounding-with-sap-generative-ai-hub/td-p/14366146"],["14358100","BTP account architecture for Joule","2026-03-25",2,21,0,3,1104,1,2,1,21.5,22,"artificial-intelligence-forum/btp-account-architecture-for-joule/td-p/14358100"],["14351577","Joule Skill for S/4HANA Public Cloud","2026-03-18",2,2,0,23,1603,1,3,0,null,null,"artificial-intelligence-forum/joule-skill-for-s-4hana-public-cloud/td-p/14351577"],["14335792","SAP-ABAP-1 retirement date","2026-02-24",1,22,0,24,1070,1,2,0,null,null,"artificial-intelligence-forum/sap-abap-1-retirement-date/td-p/14335792"],["14328166","OCR for Grounding management","2026-02-13",4,21,0,25,877,0,3,0,null,null,"artificial-intelligence-forum/ocr-for-grounding-management/td-p/14328166"],["14324006","Version mismatch of LLM","2026-02-09",0,13,0,26,772,0,2,0,null,null,"artificial-intelligence-forum/version-mismatch-of-llm/td-p/14324006"],["14320939","Failing to create a Docker Registration Secret","2026-02-03",1,23,0,27,754,1,1,0,null,null,"artificial-intelligence-forum/failing-to-create-a-docker-registration-secret/td-p/14320939"],["14320445","How can I deploy Joule Skills / Agents from Studio to S/4HANA's Joule Bot?","2026-02-03",1,13,0,28,3760,3,10,0,null,null,"artificial-intelligence-forum/how-can-i-deploy-joule-skills-agents-from-studio-to-s-4hana-s-joule-bot/td-p/14320445"],["14313310","SAP Certified - SAP Generative AI Developer  (C_AIG_New Format)","2026-01-23",4,13,0,29,10695,4,31,0,null,null,"artificial-intelligence-forum/sap-certified-sap-generative-ai-developer-c-aig-new-format/td-p/14313310"],["14292125","Artificial intelligent","2025-12-17",2,13,0,30,867,1,2,0,null,null,"artificial-intelligence-forum/artificial-intelligent/td-p/14292125"],["14273952","Joule Skill Behavior: Will Custom Skills Override or Combine with SAP Default Knowledge Sources?","2025-11-20",3,21,0,31,942,0,1,0,null,null,"artificial-intelligence-forum/joule-skill-behavior-will-custom-skills-override-or-combine-with-sap/td-p/14273952"],["14271607","S4HANA_Joule_Product (S/4 Product) is not available in SAP Systems list in Service Center","2025-11-18",1,14,0,32,517,0,0,0,null,null,"artificial-intelligence-forum/s4hana-joule-product-s-4-product-is-not-available-in-sap-systems-list-in/td-p/14271607"],["14245806","PromptTemplate(Declarative) SyncFailed resource in SAP AI Core","2025-10-16",3,17,0,33,673,0,0,0,null,null,"artificial-intelligence-forum/prompttemplate-declarative-syncfailed-resource-in-sap-ai-core/td-p/14245806"],["14236114","AI capabilities for custom Application","2025-10-07",1,1,0,34,1039,1,2,0,null,null,"artificial-intelligence-forum/ai-capabilities-for-custom-application/td-p/14236114"],["14233604","Trial SAP BTP with Process automation are not maintained with Extract Data (Pre-trained Model)","2025-10-02",3,20,0,35,1881,1,2,0,null,null,"artificial-intelligence-forum/trial-sap-btp-with-process-automation-are-not-maintained-with-extract-data/td-p/14233604"],["14231309","Joule Activation in BTP Trial Account","2025-09-30",1,12,0,37,5731,0,4,1,1.5,36,"artificial-intelligence-forum/joule-activation-in-btp-trial-account/td-p/14231309"],["14224450","No deployment found for OpenAI Embedding","2025-09-22",0,21,0,38,4036,0,5,0,null,null,"artificial-intelligence-forum/no-deployment-found-for-openai-embedding/td-p/14224450"],["14219933","AI-Driven Engineering Research and Development (ER&D) @Nasscom Design & Engineering Summit 2025","2025-09-17",2,16,0,39,1414,2,1,0,null,null,"artificial-intelligence-forum/ai-driven-engineering-research-and-development-er-amp-d-nasscom-design-amp/td-p/14219933"],["14202410","Facing Missing Resource group","2025-09-01",0,10,0,40,3828,0,1,0,null,null,"artificial-intelligence-forum/facing-missing-resource-group/td-p/14202410"],["14197161","RBAC: access denied on inference call to SAP AI Core deployment","2025-08-28",3,18,0,41,6754,0,2,0,null,null,"artificial-intelligence-forum/rbac-access-denied-on-inference-call-to-sap-ai-core-deployment/td-p/14197161"],["14187193","JOULE　IN　BUILD　CODE　TEST","2025-08-22",4,7,0,42,3754,0,0,0,null,null,"artificial-intelligence-forum/joule-in-build-code-test/td-p/14187193"],["14161122","How to use Gemini 2.5 Flash Explicit Context Cache Capability with GenAI Hub SDK","2025-07-24",3,14,0,43,2397,0,1,0,null,null,"artificial-intelligence-forum/how-to-use-gemini-2-5-flash-explicit-context-cache-capability-with-genai/td-p/14161122"],["14125229","Joule for ABAP-Developers: An unexpected error occured","2025-06-11",2,17,0,44,4204,1,5,1,356.8,44,"artificial-intelligence-forum/joule-for-abap-developers-an-unexpected-error-occured/td-p/14125229"],["14070742","Joule Multi Language Support","2025-04-09",2,12,0,45,2110,1,1,0,null,null,"artificial-intelligence-forum/joule-multi-language-support/td-p/14070742"],["14067371","Getting authorization error while creating application to sync workflows with SAP AI Core","2025-04-06",6,1,0,46,1678,0,2,1,40.2,46,"artificial-intelligence-forum/getting-authorization-error-while-creating-application-to-sync-workflows/td-p/14067371"],["14033251","Table Input Format for Anomaly Detection in HANA_ML","2025-03-04",1,16,0,47,3192,0,7,1,22.9,47,"artificial-intelligence-forum/table-input-format-for-anomaly-detection-in-hana-ml/td-p/14033251"],["14019347","How to prepare SAP Certified Professional - Solution Architect - SAP BTP","2025-02-18",1,11,0,48,2685,1,2,1,523.1,48,"artificial-intelligence-forum/how-to-prepare-sap-certified-professional-solution-architect-sap-btp/td-p/14019347"],["14018261","Prepare Like a Pro: Your Guide to SAP Generative AI Certification - C_AIG","2025-02-17",0,13,0,49,26880,15,10,1,0.1,49,"artificial-intelligence-forum/prepare-like-a-pro-your-guide-to-sap-generative-ai-certification-c-aig/td-p/14018261"],["14009733","SAP-Voyager: How OpenAI can take control of your SAP GUI","2025-02-07",4,4,0,50,9768,5,4,0,null,null,"artificial-intelligence-forum/sap-voyager-how-openai-can-take-control-of-your-sap-gui/td-p/14009733"],["13991080","SAP Apphaus: The Official Learning Journey For Business AI Workshops!","2025-01-20",0,20,0,51,2224,5,2,0,null,null,"artificial-intelligence-forum/sap-apphaus-the-official-learning-journey-for-business-ai-workshops/td-p/13991080"],["13942804","Managing AI Models with SAP AI Core on BTP: Setup to Deployment Using Docker, GitHub & Object Store","2024-11-20",2,10,0,52,7498,2,7,0,null,null,"artificial-intelligence-forum/managing-ai-models-with-sap-ai-core-on-btp-setup-to-deployment-using-docker/td-p/13942804"],["13942798","Managing AI Models with SAP AI Core on BTP: Setup to Deployment Using Docker, GitHub & Object Store","2024-11-20",2,10,0,52,2809,2,0,0,null,null,"artificial-intelligence-forum/managing-ai-models-with-sap-ai-core-on-btp-setup-to-deployment-using-docker/td-p/13942798"],["13927750","Getting a blank screen when clicking on Joule Icon","2024-11-04",0,19,0,53,2470,0,1,0,null,null,"artificial-intelligence-forum/getting-a-blank-screen-when-clicking-on-joule-icon/td-p/13927750"],["13904022","Quick Actions for Joule","2024-10-18",4,16,0,54,1703,1,2,0,null,null,"artificial-intelligence-forum/quick-actions-for-joule/td-p/13904022"],["13897782","OpenAI’s Groundbreaking 🔥$6.6B Investment and Latest Real-Time API","2024-10-14",0,13,0,55,1497,0,0,0,null,null,"artificial-intelligence-forum/openai-s-groundbreaking-6-6b-investment-and-latest-real-time-api/td-p/13897782"],["13894650","Building an Effective Testing Architecture for SAP Implementations","2024-10-10",3,10,0,56,4052,3,0,0,null,null,"artificial-intelligence-forum/building-an-effective-testing-architecture-for-sap-implementations/td-p/13894650"],["13890725","o1 coding in ABAP","2024-10-07",0,16,0,57,5003,2,8,0,null,null,"artificial-intelligence-forum/o1-coding-in-abap/td-p/13890725"],["13876186","Deliver Real World Results with SAP Business AI at SAP TechEd 2024","2024-09-24",1,20,0,58,2395,5,1,0,null,null,"artificial-intelligence-forum/deliver-real-world-results-with-sap-business-ai-at-sap-teched-2024/td-p/13876186"],["13870121","Looking for a use case using AI/ML offerings powered by BTP.","2024-09-19",3,2,0,59,2008,0,2,0,null,null,"artificial-intelligence-forum/looking-for-a-use-case-using-ai-ml-offerings-powered-by-btp/td-p/13870121"],["13866194","Functional consultant creating CAP application using SAP Joule","2024-09-16",0,0,0,61,2163,2,1,1,14.0,60,"artificial-intelligence-forum/functional-consultant-creating-cap-application-using-sap-joule/td-p/13866194"],["13866193","Functional creating CAP application for recording and tracking eating sensations using SAP Joule","2024-09-16",0,0,0,61,848,0,0,0,null,null,"artificial-intelligence-forum/functional-creating-cap-application-for-recording-and-tracking-eating/td-p/13866193"],["13810052","Follow tutorial to Develop a CAP-based application using GenAI/RAG but subscription failed","2024-08-28",2,18,0,63,1821,0,1,1,7.1,62,"artificial-intelligence-forum/follow-tutorial-to-develop-a-cap-based-application-using-genai-rag-but/td-p/13810052"],["13799795","Where to find SAP wide Forum for AI SAP specific topics?","2024-08-19",0,23,0,64,1475,0,1,0,null,null,"artificial-intelligence-forum/where-to-find-sap-wide-forum-for-ai-sap-specific-topics/td-p/13799795"],["13794888","GENERATIVE AI HUB SDK - Python Error","2024-08-14",2,20,0,66,7861,0,4,1,20.3,65,"artificial-intelligence-forum/generative-ai-hub-sdk-python-error/td-p/13794888"],["13779875","SAP AI Core app & Azure Storage file Reading/Writing challenge","2024-08-01",3,17,0,67,2297,1,3,0,null,null,"artificial-intelligence-forum/sap-ai-core-app-amp-azure-storage-file-reading-writing-challenge/td-p/13779875"],["13750599","if you want to go a bit further than the SAP trainings on AI and understand how SAP JOULE works","2024-07-04",3,0,0,68,2590,6,3,0,null,null,"artificial-intelligence-forum/if-you-want-to-go-a-bit-further-than-the-sap-trainings-on-ai-and-understand/td-p/13750599"],["13739287","SAP AI Assistant Tool for On Premise Insurance Claims Management Solution","2024-06-22",5,0,0,69,1385,0,0,0,null,null,"artificial-intelligence-forum/sap-ai-assistant-tool-for-on-premise-insurance-claims-management-solution/td-p/13739287"],["13726940","SAP JOULE","2024-06-11",1,18,0,70,1886,0,1,0,null,null,"artificial-intelligence-forum/sap-joule/td-p/13726940"],["13718957","Follow tutorial to create and run AI Core scenario, but I cannot see the result in log","2024-06-02",6,8,0,71,2555,0,2,0,null,null,"artificial-intelligence-forum/follow-tutorial-to-create-and-run-ai-core-scenario-but-i-can-t-see-the/td-p/13718957"],["13718589","SAP Joule","2024-06-01",5,11,0,72,3654,1,4,0,null,null,"artificial-intelligence-forum/sap-joule/td-p/13718589"],["13715708","PoC with SAP Business Network Purchase Order PDF with Document Information Extraction (AI Services)","2024-05-29",2,15,0,61,4546,1,4,0,null,null,"artificial-intelligence-forum/poc-with-sap-business-network-purchase-order-pdf-with-document-information/td-p/13715708"],["13711568","Cracking the Knowledge Code: Hybrid AI for matching Information Systems and Natural Language","2024-05-24",4,13,0,73,2607,1,1,0,null,null,"artificial-intelligence-forum/cracking-the-knowledge-code-hybrid-ai-for-matching-information-systems-and/td-p/13711568"],["13703834","What is the actual URL endpoint for using a deployment for chat completions in SAP AI Core?","2024-05-16",3,21,0,74,3592,0,1,0,null,null,"artificial-intelligence-forum/what-is-the-actual-url-endpoint-for-using-a-deployment-for-chat-completions/td-p/13703834"],["13703208","GPT-4o coding in ABAP","2024-05-16",3,13,0,57,2569,3,0,0,null,null,"artificial-intelligence-forum/gpt-4o-coding-in-abap/td-p/13703208"],["13695218","Is avalaible certificate on sap ai not generative ai ?","2024-05-08",2,18,0,75,936,0,0,0,null,null,"artificial-intelligence-forum/is-avalaible-certificate-on-sap-ai-not-generative-ai/td-p/13695218"],["13688212","Revolutionizing CAP Applications with AI: Introducing the SAP CAP LLM Plugin","2024-05-01",2,14,0,52,7780,4,5,0,null,null,"artificial-intelligence-forum/revolutionizing-cap-applications-with-ai-introducing-the-sap-cap-llm-plugin/td-p/13688212"],["13678522","LLAMA3 70B programming in ABAP","2024-04-22",0,22,0,57,1416,2,0,0,null,null,"artificial-intelligence-forum/llama3-70b-programming-in-abap/td-p/13678522"],["13660437","AI Core - problem with copying object from AWS to /mnt/models","2024-04-05",4,17,0,76,5396,2,7,1,289.0,76,"artificial-intelligence-forum/ai-core-problem-with-copying-object-from-aws-to-mnt-models/td-p/13660437"],["13647517","AI launchpad certificate expired","2024-03-23",5,15,0,77,1579,0,1,1,47.8,77,"artificial-intelligence-forum/ai-launchpad-certificate-expired/td-p/13647517"],["13640617","SAP AI Core not exist on trial account","2024-03-17",6,15,0,75,3897,0,4,0,null,null,"artificial-intelligence-forum/sap-ai-core-not-exist-on-trial-account/td-p/13640617"],["13637966","Extracting Multiple PO's in single invoice in SAP Buiild Process Automation","2024-03-14",3,14,0,78,1358,0,1,0,null,null,"artificial-intelligence-forum/extracting-multiple-po-s-in-single-invoice-in-sap-buiild-process-automation/td-p/13637966"],["13632626","Looking for AI related projects with github links to contribute to","2024-03-08",4,23,0,79,1086,0,0,0,null,null,"artificial-intelligence-forum/looking-for-ai-related-projects-with-github-links-to-contribute-to/td-p/13632626"],["13629204","Calculation behind \"Sporadic Forecast\" option in IBP Croston method","2024-03-06",2,11,0,80,1002,0,0,0,null,null,"artificial-intelligence-forum/calculation-behind-quot-sporadic-forecast-quot-option-in-ibp-croston-method/td-p/13629204"],["13625335","Can AI code in ABAP?","2024-03-01",4,19,0,57,1604,2,0,0,null,null,"artificial-intelligence-forum/can-ai-code-in-abap/td-p/13625335"],["13624527","Looking to Connect with Azure AI Studio Users","2024-03-01",4,8,0,81,934,1,0,0,null,null,"artificial-intelligence-forum/looking-to-connect-with-azure-ai-studio-users/td-p/13624527"],["13623489","Innovate with Impact!","2024-02-29",3,14,0,82,1067,0,0,0,null,null,"artificial-intelligence-forum/innovate-with-impact/td-p/13623489"],["13617424","concat","2024-02-23",4,22,0,83,1411,0,1,0,null,null,"artificial-intelligence-forum/concat/td-p/13617424"],["13613841","AI Core - Error during tutorial execution","2024-02-21",2,7,0,84,2779,0,3,0,null,null,"artificial-intelligence-forum/ai-core-error-during-tutorial-execution/td-p/13613841"],["13601441","AI Core SDK Create an Artifact","2024-02-10",5,23,0,86,2440,0,2,1,375.6,85,"artificial-intelligence-forum/ai-core-sdk-create-an-artifact/td-p/13601441"],["13599887","Postman to AI Core Access Denied","2024-02-09",4,1,0,86,5647,0,4,1,21.6,86,"artificial-intelligence-forum/postman-to-ai-core-access-denied/td-p/13599887"],["13594209","Reason for the existence of this group","2024-02-05",0,11,0,57,1635,2,2,0,null,null,"artificial-intelligence-forum/reason-for-the-existence-of-this-group/td-p/13594209"],["13590287","Streamlining BOL Processing in SAP with SAP Intelligent Robotic Process Automation","2024-02-01",3,12,0,87,925,0,0,0,null,null,"artificial-intelligence-forum/streamlining-bol-processing-in-sap-with-sap-intelligent-robotic-process/td-p/13590287"],["13586595","AI-related projects in your company","2024-01-30",1,15,0,57,1991,1,2,0,null,null,"artificial-intelligence-forum/ai-related-projects-in-your-company/td-p/13586595"],["311811","Empowering the Intelligent Enterprise: Harnessing the power of AI in Revolutionizing Business Ops","2024-01-15",0,12,0,88,1521,2,0,0,null,null,"artificial-intelligence-forum/empowering-the-intelligent-enterprise-harnessing-the-power-of-ai-in/td-p/311811"],["309906","Reflecting on how SAP plans to win the CX and AI game","2024-01-02",1,1,0,89,2263,1,2,0,null,null,"artificial-intelligence-forum/reflecting-on-how-sap-plans-to-win-the-cx-and-ai-game/td-p/309906"],["309852","Happy New Year 2024","2023-12-31",6,15,0,57,1010,3,0,0,null,null,"artificial-intelligence-forum/happy-new-year-2024/td-p/309852"],["12810196","Ongoing discussion in OpenSAP course \"AI Ethics at SAP (Update Q4/2023)\"","2023-12-21",3,16,0,90,1237,0,1,0,null,null,"artificial-intelligence-forum/ongoing-discussion-in-opensap-course-quot-ai-ethics-at-sap-update-q4-2023/td-p/12810196"],["306420","Is the Gemini model the new king?","2023-12-07",3,12,0,57,5296,4,5,0,null,null,"artificial-intelligence-forum/is-the-gemini-model-the-new-king/td-p/306420"],["305535","Infuse AI into your SAP applications and extensions with AI Foundation","2023-12-01",4,15,0,91,1736,5,0,0,null,null,"artificial-intelligence-forum/infuse-ai-into-your-sap-applications-and-extensions-with-ai-foundation/td-p/305535"],["12732842","ChatGPT specialized in SAP","2023-11-25",5,5,0,93,3903,0,3,1,57.9,92,"artificial-intelligence-forum/chatgpt-specialized-in-sap/td-p/12732842"],["12781789","How can I connect the data obtained from a machine with SAP B1","2023-11-16",3,19,0,94,810,0,0,0,null,null,"artificial-intelligence-forum/how-can-i-connect-the-data-obtained-from-a-machine-with-sap-b1/td-p/12781789"],["295067","Join us virtually at SAP TechEd on Nov 2-3!","2023-10-13",4,16,0,91,3104,1,3,0,null,null,"artificial-intelligence-forum/join-us-virtually-at-sap-teched-on-nov-2-3/td-p/295067"],["291108","Have you seen the ChatGPT vision feature?","2023-09-29",4,17,0,95,4824,1,4,0,null,null,"artificial-intelligence-forum/have-you-seen-the-chatgpt-vision-feature/td-p/291108"],["290654","Domain : SAP HELP would benefit on short term the most","2023-09-28",3,16,0,96,2104,1,1,0,null,null,"artificial-intelligence-forum/domain-sap-help-would-benefit-on-short-term-the-most/td-p/290654"],["290200","Joule language support","2023-09-27",2,13,0,98,7462,1,3,1,0.3,97,"artificial-intelligence-forum/joule-language-support/td-p/290200"],["12747707","Vendor Credit Clearing with Credit Balance Remaining","2023-09-08",4,20,0,99,1259,0,1,0,null,null,"artificial-intelligence-forum/vendor-credit-clearing-with-credit-balance-remaining/td-p/12747707"],["12773203","Changing Incomplete Status to Complete","2023-09-08",4,8,0,100,2067,0,2,0,null,null,"artificial-intelligence-forum/changing-incomplete-status-to-complete/td-p/12773203"],["12737089","AI for Success Factors","2023-09-05",1,11,0,101,1716,1,1,0,null,null,"artificial-intelligence-forum/ai-for-success-factors/td-p/12737089"],["12809584","What are the ways in which we can incorporate chat GPT with SAP ABAP ?","2023-07-10",0,15,0,102,2368,2,4,0,null,null,"artificial-intelligence-forum/what-are-the-ways-in-which-we-can-incorporate-chat-gpt-with-sap-abap/td-p/12809584"],["12752971","Data Scientist  role in SAP","2023-06-16",4,21,0,104,6897,1,7,1,1.0,103,"artificial-intelligence-forum/data-scientist-role-in-sap/td-p/12752971"],["12673184","SAP BTP COCKPIT","2023-05-18",3,14,0,105,1661,1,0,0,null,null,"artificial-intelligence-forum/sap-btp-cockpit/td-p/12673184"],["12648403","AI Sales Forecasting","2023-04-19",2,1,0,106,2033,0,3,0,null,null,"artificial-intelligence-forum/ai-sales-forecasting/td-p/12648403"],["12718015","Google Authorization","2023-04-18",1,22,0,108,1665,0,1,1,363.0,107,"artificial-intelligence-forum/google-authorization/td-p/12718015"],["12651892","Managing closed captions on SAP Litmos","2023-03-02",3,1,0,109,1485,0,1,0,null,null,"artificial-intelligence-forum/managing-closed-captions-on-sap-litmos/td-p/12651892"],["219686","ChatGPT and AI chatbots","2023-02-08",2,15,0,110,10308,14,6,0,null,null,"artificial-intelligence-forum/chatgpt-and-ai-chatbots/td-p/219686"],["12652635","manual ILP system","2023-01-04",2,0,0,111,815,0,0,0,null,null,"artificial-intelligence-forum/manual-ilp-system/td-p/12652635"],["12626027","SD_PREDICTED_DELIVERY Predicted Delivery Processing Delay ML train failure","2022-11-14",0,18,0,112,868,0,0,0,null,null,"artificial-intelligence-forum/sd-predicted-delivery-predicted-delivery-processing-delay-ml-train-failure/td-p/12626027"],["12591326","HTTP 415 error while calling classify records","2022-09-28",2,7,0,113,1330,0,1,0,null,null,"artificial-intelligence-forum/http-415-error-while-calling-classify-records/td-p/12591326"],["12617678","What are the programming languages for machine learning supported by SAP ?","2022-09-20",1,20,0,114,2659,0,2,0,null,null,"artificial-intelligence-forum/what-are-the-programming-languages-for-machine-learning-supported-by-sap/td-p/12617678"],["12620792","Cloud Studio: Unable to Script Input with Ranged Inputs and Scrolling","2022-09-16",4,18,0,115,1451,0,2,1,0.0,115,"artificial-intelligence-forum/cloud-studio-unable-to-script-input-with-ranged-inputs-and-scrolling/td-p/12620792"],["12587228","Any standard Algorithm for Production Planning and Line Balancing in AI Business Services","2022-09-13",1,21,0,116,1343,0,2,0,null,null,"artificial-intelligence-forum/any-standard-algorithm-for-production-planning-and-line-balancing-in-ai/td-p/12587228"],["12566856","SAP Intelligent Robotics Process Automation Cloud Factory / Cloud Studio - Destinations","2022-07-05",1,13,0,115,1138,0,1,1,0.0,115,"artificial-intelligence-forum/sap-intelligent-robotics-process-automation-cloud-factory-cloud-studio/td-p/12566856"],["12532514","Qr code for zakat","2022-04-01",4,15,0,117,3138,0,1,0,null,null,"artificial-intelligence-forum/qr-code-for-zakat/td-p/12532514"],["12536365","Defining variables","2022-03-16",2,12,0,118,1472,0,1,0,null,null,"artificial-intelligence-forum/defining-variables/td-p/12536365"],["12507356","What is the alternative to Sap Leonardo Machine Learning Foundation?","2022-01-27",3,3,0,119,1946,0,1,0,null,null,"artificial-intelligence-forum/what-is-the-alternative-to-sap-leonardo-machine-learning-foundation/td-p/12507356"],["12529830","Document Information Extraction with Custom Documents","2021-11-25",3,14,0,121,7682,0,8,1,3833.3,120,"artificial-intelligence-forum/document-information-extraction-with-custom-documents/td-p/12529830"],["12486232","Connect Azure to AI Core","2021-11-19",4,11,0,121,1630,1,2,0,null,null,"artificial-intelligence-forum/connect-azure-to-ai-core/td-p/12486232"],["12554989","Ml models. Data preprocessing.","2021-11-12",4,13,0,122,1339,0,2,0,null,null,"artificial-intelligence-forum/ml-models-data-preprocessing/td-p/12554989"],["12543893","Tutorial ai core: Failed to post /admin/repositories: Jwt issuer is not configured","2021-11-09",1,14,0,121,9106,0,17,0,null,null,"artificial-intelligence-forum/tutorial-ai-core-failed-to-post-admin-repositories-jwt-issuer-is-not/td-p/12543893"],["12400354","is it possible to get a static IP address in VDI?","2021-09-20",0,14,0,123,4758,0,2,0,null,null,"artificial-intelligence-forum/is-it-possible-to-get-a-static-ip-address-in-vdi/td-p/12400354"],["12454198","IDP Integration","2021-07-30",4,13,0,56,1391,0,1,0,null,null,"artificial-intelligence-forum/idp-integration/td-p/12454198"],["12406795","AI ML Use Cases in IT","2021-07-22",3,17,0,56,2348,0,3,0,null,null,"artificial-intelligence-forum/ai-ml-use-cases-in-it/td-p/12406795"],["12426146","Looking for Image Processing Services","2021-07-07",2,18,0,124,1953,1,1,0,null,null,"artificial-intelligence-forum/looking-for-image-processing-services/td-p/12426146"],["12471094","Use of Machine Learning in SAP","2021-06-28",0,0,0,56,2892,2,2,1,1.9,125,"artificial-intelligence-forum/use-of-machine-learning-in-sap/td-p/12471094"],["12466057","Recommendations on upcoming trainings for machine learning","2021-05-26",2,0,0,126,1774,0,3,1,2.7,56,"artificial-intelligence-forum/recommendations-on-upcoming-trainings-for-machine-learning/td-p/12466057"],["12388129","JSONError: Unexpected token '<' at 1:1  ^ causes on Postman Application","2021-05-11",1,13,0,56,11256,0,3,0,null,null,"artificial-intelligence-forum/jsonerror-unexpected-token-lt-at-1-1-causes-on-postman-application/td-p/12388129"],["12380122","Installation of R machine learning client for SAP HANA","2021-02-28",6,3,0,128,2092,0,3,1,28.3,127,"artificial-intelligence-forum/installation-of-r-machine-learning-client-for-sap-hana/td-p/12380122"],["12270506","SAP Cash Application - Generic line-item matching ?","2020-12-10",3,19,0,56,1483,0,1,0,null,null,"artificial-intelligence-forum/sap-cash-application-generic-line-item-matching/td-p/12270506"],["12278070","There was an error redirecting you to your webinar","2020-12-09",2,12,0,129,1567,0,2,0,null,null,"artificial-intelligence-forum/there-was-an-error-redirecting-you-to-your-webinar/td-p/12278070"],["12219979","Machine learning api face detection","2020-11-07",5,9,0,131,1512,0,1,1,54.7,130,"artificial-intelligence-forum/machine-learning-api-face-detection/td-p/12219979"],["12225139","S4  HANA 中服务类采购订单修改过价格之后，做ML81N服务确认怎么带不过去，最新修改后的价格，求解","2020-10-27",1,9,0,56,728,0,0,0,null,null,"artificial-intelligence-forum/s4-hana-%E4%B8%AD%E6%9C%8D%E5%8A%A1%E7%B1%BB%E9%87%87%E8%B4%AD%E8%AE%A2%E5%8D%95%E4%BF%AE%E6%94%B9%E8%BF%87%E4%BB%B7%E6%A0%BC%E4%B9%8B%E5%90%8E-%E5%81%9Aml81n%E6%9C%8D%E5%8A%A1%E7%A1%AE%E8%AE%A4%E6%80%8E%E4%B9%88%E5%B8%A6%E4%B8%8D%E8%BF%87%E5%8E%BB-%E6%9C%80%E6%96%B0%E4%BF%AE%E6%94%B9%E5%90%8E%E7%9A%84%E4%BB%B7%E6%A0%BC-%E6%B1%82%E8%A7%A3/td-p/12225139"],["12230480","How to test the deduplication service from SAP Leonardo","2020-10-24",5,22,0,56,3072,0,3,1,38.9,132,"artificial-intelligence-forum/how-to-test-the-deduplication-service-from-sap-leonardo/td-p/12230480"],["12236923","SAP Leaonardo","2020-10-22",3,14,0,56,736,0,0,0,null,null,"artificial-intelligence-forum/sap-leaonardo/td-p/12236923"],["12238890","Macro that takes screenshot of SAP","2020-09-08",1,14,0,56,1367,0,1,0,null,null,"artificial-intelligence-forum/macro-that-takes-screenshot-of-sap/td-p/12238890"],["12157175","AI Business Services and Medical fraud","2020-04-09",3,22,0,133,1344,0,1,0,null,null,"artificial-intelligence-forum/ai-business-services-and-medical-fraud/td-p/12157175"],["12201197","What is the commercialization model for embedded AI?","2020-04-08",2,19,0,135,1601,0,1,1,17.7,134,"artificial-intelligence-forum/what-is-the-commercialization-model-for-embedded-ai/td-p/12201197"],["12148872","how to make generic data validation for machine learning","2020-04-07",1,20,0,136,2495,0,5,0,null,null,"artificial-intelligence-forum/how-to-make-generic-data-validation-for-machine-learning/td-p/12148872"],["12137004","What ML Technique is used in Data Attribute Recommendation Business Service?","2020-03-18",2,23,0,138,1697,0,2,1,40.3,137,"artificial-intelligence-forum/what-ml-technique-is-used-in-data-attribute-recommendation-business-service/td-p/12137004"],["12138093","How to start using Embedded Machine Learning within S/4 HANA 1709 On Premise edition ?","2020-02-17",0,12,0,139,3685,1,4,0,null,null,"artificial-intelligence-forum/how-to-start-using-embedded-machine-learning-within-s-4-hana-1709-on/td-p/12138093"],["12158932","Jupyterlab: File Load Error for autos.csv","2020-01-17",4,19,0,140,1845,0,2,0,null,null,"artificial-intelligence-forum/jupyterlab-file-load-error-for-autos-csv/td-p/12158932"],["12109238","github download ml-examples not possible","2020-01-10",4,22,0,140,1675,0,3,0,null,null,"artificial-intelligence-forum/github-download-ml-examples-not-possible/td-p/12109238"],["12112312","SAP Leonardo Machine Learning Foundation availability on Cloud Foundry Trial Account","2019-12-16",0,19,0,141,1254,1,1,0,null,null,"artificial-intelligence-forum/sap-leonardo-machine-learning-foundation-availability-on-cloud-foundry/td-p/12112312"],["12075013","Python code to call ML Object Detection API","2019-10-17",3,20,0,56,1645,0,2,1,20.7,142,"artificial-intelligence-forum/python-code-to-call-ml-object-detection-api/td-p/12075013"],["11961057","Forecast Model - Gradient Boosting","2019-08-01",3,5,0,143,789,0,0,0,null,null,"artificial-intelligence-forum/forecast-model-gradient-boosting/td-p/11961057"],["11915294","SAP Hana Python","2019-07-05",4,19,0,56,1944,0,1,1,4.0,144,"artificial-intelligence-forum/sap-hana-python/td-p/11915294"],["11954966","Bring Your Own Model in SAP ML Foundation: Saved_Model format","2019-06-24",0,18,0,145,2663,0,3,1,19.2,56,"artificial-intelligence-forum/bring-your-own-model-in-sap-ml-foundation-saved-model-format/td-p/11954966"],["11886834","what are things we can think of from python for SAP?","2019-05-24",4,19,0,146,1289,0,1,1,18.1,142,"artificial-intelligence-forum/what-are-things-we-can-think-of-from-python-for-sap/td-p/11886834"],["11948770","SAP Leonardo Machine Learning Foundation BYOM error","2019-05-14",1,18,0,56,1524,0,1,1,21.3,56,"artificial-intelligence-forum/sap-leonardo-machine-learning-foundation-byom-error/td-p/11948770"],["11929622","Leonardo ML Foundation Re-trainable services - image classification - instantiation does not work","2019-05-13",0,19,0,56,2168,0,3,1,90.0,147,"artificial-intelligence-forum/leonardo-ml-foundation-re-trainable-services-image-classification/td-p/11929622"],["11901503","Connection Unauthorized SAP Leonardo Machine Learning","2019-05-08",2,15,0,56,1234,0,1,0,null,null,"artificial-intelligence-forum/connection-unauthorized-sap-leonardo-machine-learning/td-p/11901503"],["11871777","Is there  any Online machine learning algorithm for complex dynamical system","2019-05-02",3,12,0,56,1513,0,1,0,null,null,"artificial-intelligence-forum/is-there-any-online-machine-learning-algorithm-for-complex-dynamical-system/td-p/11871777"],["11936975","PAL_ONEWAY_ANOVA : statistics output table not created through R","2019-03-15",4,21,0,56,761,0,0,0,null,null,"artificial-intelligence-forum/pal-oneway-anova-statistics-output-table-not-created-through-r/td-p/11936975"],["706191","Training Service for Customizable Image Object Detection - long runtime, no result","2018-12-18",1,13,0,148,2111,0,3,1,71.8,142,"artificial-intelligence-forum/training-service-for-customizable-image-object-detection-long-runtime-no/td-p/706191"],["706659","OCR parameters explanation","2018-11-13",1,17,0,56,1060,0,0,0,null,null,"artificial-intelligence-forum/ocr-parameters-explanation/td-p/706659"],["701920","How to retrain product text classification in SAP Leonardo","2018-11-09",4,11,0,56,1021,0,1,0,null,null,"artificial-intelligence-forum/how-to-retrain-product-text-classification-in-sap-leonardo/td-p/701920"],["672494","How we can deploy retrain models of SAP Leonardo machine learning on SAP WEB UI","2018-10-11",3,15,0,56,1475,0,2,0,null,null,"artificial-intelligence-forum/how-we-can-deploy-retrain-models-of-sap-leonardo-machine-learning-on-sap/td-p/672494"],["729816","SAP DBTech JDBC: [591]: internal error: no more resultset for table out parameter  ?","2018-10-08",0,9,0,149,1801,0,2,0,null,null,"artificial-intelligence-forum/sap-dbtech-jdbc-591-internal-error-no-more-resultset-for-table-out/td-p/729816"],["668279","Time Series API from Machine Learning Foundation is missing","2018-09-25",1,17,0,56,1195,0,1,0,null,null,"artificial-intelligence-forum/time-series-api-from-machine-learning-foundation-is-missing/td-p/668279"],["728236","Machine Learning Inference service for Sandbox not working.","2018-08-13",0,16,0,150,1719,1,2,1,2880.8,142,"artificial-intelligence-forum/machine-learning-inference-service-for-sandbox-not-working/td-p/728236"],["652731","Machine Learning algorithm to find correlations between columns in a table.","2018-06-25",0,17,0,151,2632,0,4,0,null,null,"artificial-intelligence-forum/machine-learning-algorithm-to-find-correlations-between-columns-in-a-table/td-p/652731"],["658754","OCR API from SAP Leonardo ML functional services error","2018-05-07",0,21,0,152,1831,0,2,1,165.0,152,"artificial-intelligence-forum/ocr-api-from-sap-leonardo-ml-functional-services-error/td-p/658754"],["543769","POC for SAP Leonardo","2017-12-05",1,10,0,153,2135,0,3,0,null,null,"artificial-intelligence-forum/poc-for-sap-leonardo/td-p/543769"],["537978","Regarding usage of Optical Character Recognition (OCR) API","2017-12-01",4,16,0,154,4713,0,6,0,null,null,"artificial-intelligence-forum/regarding-usage-of-optical-character-recognition-ocr-api/td-p/537978"],["516405","ML Post closing with 'No Stock Coverage' & high stock value","2017-11-29",2,14,0,155,954,0,0,0,null,null,"artificial-intelligence-forum/ml-post-closing-with-no-stock-coverage-high-stock-value/td-p/516405"],["516427","ML Post Closing and Inventory Value without 'Stock Coverage Check'","2017-11-29",2,14,0,155,2113,0,2,0,null,null,"artificial-intelligence-forum/ml-post-closing-and-inventory-value-without-stock-coverage-check/td-p/516427"],["518746","Blog still in \"Submit for review\"","2017-10-11",2,17,0,156,2413,0,4,0,null,null,"artificial-intelligence-forum/blog-still-in-quot-submit-for-review-quot/td-p/518746"],["550407","SAPTechEd presentations?","2017-10-03",1,17,0,158,2866,1,4,1,0.4,157,"artificial-intelligence-forum/sapteched-presentations/td-p/550407"],["502010","Leonardo ML Functional API Python examples","2017-09-21",3,2,0,56,2912,0,3,1,381.9,56,"artificial-intelligence-forum/leonardo-ml-functional-api-python-examples/td-p/502010"],["559048","Need Python 3 code snippet to call SAP Leonardo ML ReST API prodimgclassifier","2017-09-14",3,21,0,56,2484,1,2,1,91.6,159,"artificial-intelligence-forum/need-python-3-code-snippet-to-call-sap-leonardo-ml-rest-api/td-p/559048"],["510397","How to learn SAP Leonardo machine learning","2017-08-22",1,16,0,56,1777,1,2,0,null,null,"artificial-intelligence-forum/how-to-learn-sap-leonardo-machine-learning/td-p/510397"],["516810","How to get a set up with SAP HCP and Leonardo ?","2017-08-22",1,11,0,50,1517,0,1,1,1.8,160,"artificial-intelligence-forum/how-to-get-a-set-up-with-sap-hcp-and-leonardo/td-p/516810"],["488424","Image Feature Extraction API Error with PostMan (400 Bad Request)","2017-07-14",4,12,0,161,3163,0,3,0,null,null,"artificial-intelligence-forum/image-feature-extraction-api-error-with-postman-400-bad-request/td-p/488424"]],"authors":[["TSM_ECS","1942764"],["xin_he2","328819"],["SUBRAT_TARENIA","2197724"],["I860267","4546"],["Sylvia_Barnard","6293"],["LeoAnthony","1562018"],["jesse_ma","261550"],["FLang","2080419"],["Atul_Joshi85","2274193"],["filerelay-io_2026","2316107"],["nikunj0984","750924"],["Nibedita","42141"],["MrRaj","1854209"],["komal_narsinghani","593259"],["darren_bambrick2","617851"],["nikhil_bhosale74b730","2307735"],["eamarce23","135413"],["KevinR","1423549"],["shishupalreddy","42394"],["noravonthenen","7343"],["ChristophLordieck","37841"],["Jahedali1","2292679"],["kvibhasharma","11131"],["Juwin","169790"],["morris91","772206"],["Animatron56","3676"],["alcinoaaa","2036419"],["glen_s","187594"],["mryenthanh92","14908"],["Markomanis","1957753"],["RehanChougle","2222874"],["DIpanshuBhangale","1641847"],["prasad_gvk2","532883"],["BhargavaTanguturi","14763"],["Abinaya05","1949642"],["Anna_Bondarenko51","831444"],["KishoreKumarV","3340"],["RavikumarRichie","1606701"],["usinha3","2239331"],["vigneshwari_s","148558"],["akshay12aks_","2182984"],["florin_amza","2232171"],["KISEKI","46505"],["vivek_agrawal2","435762"],["zisch","1475238"],["s-selcukarslan","1925636"],["Kaustav099","2011122"],["mark_foerster","349682"],["Peng_Lu","1573383"],["samanthaheron","101370"],["sabarna17","147402"],["t_biedermann","281202"],["AbhijeetK","153870"],["AylwinJerome","1432351"],["anand7","65124"],["Bartosz_Siminski","130967"],["Former Member",""],["L_Skorwider","172246"],["Milav","1756921"],["nikhilghadge","817592"],["Abhijit_Shinde","13977"],["VictorSevilla","15643"],["Vitaliy-R","183"],["bernd_degenhardt","230515"],["MaximilianPurk","1428282"],["MarioDeFelipe","13491"],["lnog","1537943"],["felixfdez","748008"],["Eric_Ledu","125805"],["arunscorpio1987","945899"],["umeshkarane","1460509"],["NanWang","9223"],["RaghuveerMVD","1465684"],["Giancarlo","167472"],["TiagoAlmeida","39225"],["mohameddd58","1419373"],["WojciechLewando","1407505"],["Cocquerel","754"],["shozabr33","1417766"],["AaronZhao","1414341"],["rp0018","1412080"],["FrankWrubel","123120"],["TaniaD","8989"],["DeborahPiccoli","1404581"],["PauloHGRosa","1402107"],["anurag_batra","828187"],["robert_schmidt01","656072"],["susee","1387775"],["mchopra9","5896"],["twieberneit","165589"],["former_member483813","483813"],["Paul_P","64"],["KamilPL73","163855"],["RobertZR","175698"],["oiieer1","887080"],["sjochen","165798"],["interwood","165559"],["cnay","150723"],["jsysel","22002"],["aabbs94","903597"],["csanmiguel45","120315"],["Pallavi13","85316"],["nbitish","150927"],["TrusPatel","137142"],["former_member147380","147380"],["vsskrt124","142147"],["former_member916095","916095"],["asavarimuthu","47328"],["former_member851580","851580"],["former_member1004246","1004246"],["AnnePetteroe","36"],["former_member806718","806718"],["yejinshim","828907"],["achowdhury","114381"],["jean-luc_dene","207601"],["SAPSupport","121003"],["rakeshtej48","821332"],["former_member1062986","1062986"],["former_member794716","794716"],["batoul_kserawy","630982"],["Shu_Zhen","769979"],["marcus_schiffer","195686"],["taras_navakhatska","776058"],["vc2021","725810"],["Ger","120817"],["matt","310"],["murat_cakir47","636875"],["xinchen","712820"],["thomasyuan","12232"],["vyking","676924"],["Matthias2","17115"],["former_member311089","311089"],["former_member7038","7038"],["DeanFarrow","98904"],["former_member612056","612056"],["former_member85317","85317"],["matteo_matteuzzi","468701"],["manivel_kulanthaivel","226831"],["AvijitDhar-IBM","128593"],["prabhugoni","660859"],["s0000241042","189259"],["rabel1992","607242"],["AndreasForster","14188"],["former_member540046","540046"],["henrique_pinto","181898"],["fabioferrari","97207"],["vimal","3165"],["danieldi","160206"],["kmeersman","598731"],["boudhayan-dev","155141"],["former_member515171","515171"],["former_member510186","510186"],["luis_murillo2","387058"],["former_member211671","211671"],["Saritha_K1","5178"],["former_member218048","218048"],["Rajprasath89","39141"],["TammyPowlas","82"],["fred_verheul","182177"],["christianmathias_mueller","341407"],["architectSAP","207"],["markus_reich","204314"]],"boards":[["aiforum-board","Artificial intelligence forum","https://community.sap.com/t5/artificial-intelligence-forum/bd-p/aiforum-board"]],"topics":[["Joule","joule"],["AI agents & MCP","agent|agentic|\\bmcp\\b|multi-agent|a2a"],["Generative AI hub & LLMs","generative ai hub|gen ?ai|generative|\\bllms?\\b|gpt|gemini|claude|mistral|prompt|foundation model"],["SAP AI Core & Launchpad","ai core|ai launchpad|model training|inference|deploy(ing|ment)? (a )?model"],["RAG, embeddings & vectors","\\brag\\b|retrieval|embedding|vector|grounding|knowledge graph"],["Business AI & embedded scenarios","business ai|embedded ai|s/4hana|successfactors|ariba|concur|ibp|cx ai|ai scenario|ai feature"],["Document & data extraction","document|extraction|\\bocr\\b|invoice|dox"],["Developers & SDKs","\\bsdk\\b|python|langchain|\\bcap\\b|abap|\\bapis?\\b|node\\.?js|\\bjava\\b|\\bcode\\b|coding|developer|vibe"],["Machine learning & predictive","machine learning|\\bml\\b|predict|forecast|classification|time series|hana ml|pal\\b"],["Data & Business Data Cloud","datasphere|business data cloud|\\bbdc\\b|databricks|data product|analytics cloud|\\bsac\\b"],["Learning & certification","learning (path|journey|hub)|\\blearn\\b|certif|course|beginner|introduc|getting started|tutorial|teched|webinar"],["Ethics, security & governance","ethic|responsible|governance|security|trust|privacy|compliance|guardrail"]],"snapshot":"8 December 2026"};</script>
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
    if (!act.length) { c.textContent = 'No filters applied; all AI questions are shown.'; return; }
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
    lede.append(B(fmt(n)), ' questions in the ', link('Artificial Intelligence group forum', 'https://community.sap.com/t5/artificial-intelligence-forum/bd-p/aiforum-board'), ' match this view. ', B(pct(replied.length, n) + '%'), ' received at least one reply and ', B(pct(solved.length, n) + '%'), ' have an accepted solution', mt != null ? ', with a median time to solution of ' : '.', ...(mt != null ? [B(fdur(mt)), '.'] : []));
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
