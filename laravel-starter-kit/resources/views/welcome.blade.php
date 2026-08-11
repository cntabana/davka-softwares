<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Software Command Centre</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Mono:wght@400;500&family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css'])
    @endif
</head>
<body>
    <div class="app-shell">
        <aside class="sidebar">
            <div class="brand"><span class="brand-mark"><i></i><i></i><i></i></span><span>command<span class="brand-accent">.</span>centre</span></div>
            <div class="workspace-label">PERSONAL WORKSPACE</div>
            <nav class="main-nav" aria-label="Main navigation">
                <button class="nav-item active" data-view="overview"><span class="nav-icon">⌘</span> Overview</button>
                <button class="nav-item" data-view="projects"><span class="nav-icon">▦</span> My software <em>12</em></button>
                <button class="nav-item" data-view="attention"><span class="nav-icon">◉</span> Attention <em class="alert-count">5</em></button>
                <button class="nav-item" data-view="upgrades"><span class="nav-icon">↟</span> Upgrade centre <em>8</em></button>
                <button class="nav-item" data-view="sessions"><span class="nav-icon">◷</span> Work &amp; time</button>
                <button class="nav-item" data-view="reports"><span class="nav-icon">▤</span> Reports</button>
            </nav>
            <div class="sidebar-bottom">
                <div class="sync-status"><span class="pulse"></span><div><strong>All systems synced</strong><small>Last checked 4 min ago</small></div></div>
                <button class="settings"><span>⚙</span> Settings</button>
                <div class="profile"><span class="avatar">DR</span><div><strong>Dan Rutherford</strong><small>Developer</small></div><span class="more">•••</span></div>
            </div>
        </aside>

        <main class="main-content">
            <header class="topbar"><div class="breadcrumb">WORKSPACE <span>/</span> <strong>OVERVIEW</strong></div><div class="top-actions"><button class="icon-button" aria-label="Search">⌕</button><button class="icon-button" aria-label="Notifications">♢<b></b></button><button class="primary-button" id="quickAdd">＋ Add software</button></div></header>
            <div class="page-content">
                <section class="hero"><div><p class="eyebrow">TUESDAY, 11 AUGUST 2026</p><h1>Good morning, Dan<span class="dot">.</span></h1><p class="hero-copy">Here’s the state of your software estate. <span class="muted">You have 5 things that need your attention.</span></p></div><button class="date-control">This week <span>⌄</span></button></section>

                <section class="stats-grid" aria-label="Workspace summary">
                    <div class="stat-card"><div class="stat-label">ACTIVE SYSTEMS <span class="stat-icon blue">◈</span></div><strong>12</strong><small><span class="up">↑ 2</span> from last month</small></div>
                    <div class="stat-card"><div class="stat-label">TIME THIS WEEK <span class="stat-icon purple">◷</span></div><strong>23<span class="unit">h 45m</span></strong><small><span class="up">↑ 18%</span> vs last week</small></div>
                    <div class="stat-card"><div class="stat-label">NEEDS ATTENTION <span class="stat-icon orange">!</span></div><strong>5</strong><small><span class="warn">2 high priority</span> · review today</small></div>
                    <div class="stat-card"><div class="stat-label">UPGRADES AVAILABLE <span class="stat-icon green">↟</span></div><strong>8</strong><small><span class="up">3 important</span> · across 6 systems</small></div>
                </section>

                <section class="dashboard-grid">
                    <div class="section-card resume-card"><div class="card-heading"><div><p class="eyebrow">PICK UP WHERE YOU LEFT OFF</p><h2>Resume work</h2></div><span class="resume-badge">Last session · Yesterday</span></div><div class="resume-body"><div class="project-avatar invoice">IP</div><div class="resume-main"><div class="title-line"><h3>InvoicePulse</h3><span class="status active-status">Active</span><span class="priority">High priority</span></div><p class="session-meta">Bank reconciliation <span>•</span> 14:20 – 16:55 <span>•</span> 2h 35m</p><div class="resume-grid"><div><span class="label">LAST ACTION</span><strong>Added transaction matching service.</strong></div><div><span class="label">YOU WERE ABOUT TO</span><strong>Test GoCardless webhook.</strong></div></div><div class="since"><span class="check">✓</span> 5 commits <span class="check">✓</span> 1 feature completed <span class="issue">!</span> 1 test failure</div></div><button class="resume-button" data-project="InvoicePulse">Resume <span>→</span></button></div><div class="recommendation"><span>✦</span><div><small>RECOMMENDED NEXT ACTION</small><strong>Run webhook integration tests</strong></div><button>Open project →</button></div></div>

                    <div class="section-card attention-card"><div class="card-heading"><div><p class="eyebrow">REVIEW THESE FIRST</p><h2>Attention <span class="count-pill">5</span></h2></div><button class="text-button" data-view="attention">View all →</button></div><div class="attention-list"><div class="attention-row"><span class="attention-symbol critical">!</span><div><strong>InvoicePulse</strong><span>1 failing test on main branch</span></div><small>Today</small></div><div class="attention-row"><span class="attention-symbol warning">↟</span><div><strong>Payroll</strong><span>PHP 8.3 reaches end of support soon</span></div><small>2d ago</small></div><div class="attention-row"><span class="attention-symbol quiet">◷</span><div><strong>CRM</strong><span>No activity recorded for 12 days</span></div><small>12d ago</small></div><div class="attention-row"><span class="attention-symbol warning">◇</span><div><strong>Treasury</strong><span>High-priority feature is stalled</span></div><small>8d ago</small></div></div><button class="attention-footer" data-view="attention">See 1 more item <span>→</span></button></div>
                </section>

                <section class="section-card estate-card"><div class="card-heading estate-heading"><div><p class="eyebrow">YOUR SOFTWARE ESTATE</p><h2>My software</h2></div><div class="toolbar"><div class="search-box"><span>⌕</span><input id="projectSearch" placeholder="Search systems..." aria-label="Search systems"></div><div class="segmented"><button class="filter active" data-filter="all">All <span>12</span></button><button class="filter" data-filter="active">Active <span>8</span></button><button class="filter" data-filter="quiet">Quiet <span>4</span></button></div><button class="view-toggle active">▤</button><button class="view-toggle">▦</button></div></div><div class="project-table"><div class="table-head"><span>SYSTEM</span><span>STATE</span><span>OBJECTIVE / NEXT ACTION</span><span>STACK</span><span>LAST WORKED</span><span>THIS WEEK</span><span></span></div><div id="projectRows"></div></div></section>
                <footer class="footer-note"><span class="pulse"></span> Git activity synced 4 minutes ago <span>·</span> 12 repositories connected <button>Manage integrations →</button></footer>
            </div>
        </main>
    </div>
    <div class="toast" id="toast"></div>
    <dialog id="projectDialog"><button class="close-dialog">×</button><p class="eyebrow">PROJECT SNAPSHOT</p><div id="dialogContent"></div></dialog>
    <script src="{{ asset('js/command-centre.js') }}"></script>
</body>
</html>
