<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nadiv Nurlutfiatsani | Portfolio</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,600;0,700;0,900;1,400;1,600&family=DM+Mono:ital,wght@0,300;0,400;0,500;1,300&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    <style>
        :root {
            --bg-deep:      #161412;
            --bg-main:      #1e1b18;
            --bg-card:      #252118;
            --bg-elevated:  #2c2720;
            --border:       rgba(196, 168, 130, 0.12);
            --border-hover: rgba(196, 168, 130, 0.3);
            --accent:       #c4a882;
            --accent-dim:   #a08a68;
            --sage:         #8a9e8a;
            --sage-dim:     #6a7e6a;
            --text-primary: #e8e0d5;
            --text-secondary: #a89880;
            --text-muted:   #6b5f52;
        }
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'DM Sans', sans-serif; background: var(--bg-main); color: var(--text-primary); overflow-x: hidden; }
        body::before {
            content: '';
            position: fixed; inset: 0;
            background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 512 512' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='noise'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.9' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23noise)' opacity='0.04'/%3E%3C/svg%3E");
            pointer-events: none; z-index: 9998; opacity: 0.6;
        }
        html { scroll-behavior: smooth; }
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: var(--bg-deep); }
        ::-webkit-scrollbar-thumb { background: var(--accent-dim); border-radius: 10px; }

        .preloader { position:fixed;inset:0;background:var(--bg-deep);display:flex;flex-direction:column;justify-content:center;align-items:center;z-index:9999;transition:opacity 0.7s,visibility 0.7s; }
        .preloader.hide { opacity:0;visibility:hidden; }
        .loader-ring { width:48px;height:48px;border:2px solid rgba(196,168,130,0.15);border-top-color:var(--accent);border-radius:50%;animation:spin 1s linear infinite; }
        .loader-text { margin-top:16px;font-family:'DM Mono',monospace;font-size:11px;letter-spacing:0.2em;color:var(--accent-dim);animation:pulse 1.5s ease-in-out infinite;text-transform:uppercase; }
        @keyframes spin { to { transform: rotate(360deg); } }
        @keyframes pulse { 0%,100%{opacity:1}50%{opacity:0.4} }

        .sidebar { position:fixed;left:0;top:0;width:260px;height:100vh;background:var(--bg-deep);border-right:1px solid var(--border);z-index:1000;padding:44px 28px;display:flex;flex-direction:column; }
        .sidebar-avatar { width:52px;height:52px;border-radius:50%;border:1px solid var(--border-hover);overflow:hidden;margin-bottom:14px; }
        .sidebar-name { font-family:'Playfair Display',serif;font-size:1.1rem;font-weight:600;color:var(--text-primary);margin-bottom:4px; }
        .sidebar-role { font-family:'DM Mono',monospace;font-size:10px;letter-spacing:0.15em;text-transform:uppercase;color:var(--accent-dim); }
        .sidebar-divider { width:32px;height:1px;background:var(--border-hover);margin:24px 0; }
        .nav-link { font-family:'DM Mono',monospace;font-size:11px;letter-spacing:0.12em;text-transform:uppercase;color:var(--text-muted);padding:8px 0 8px 20px;position:relative;transition:color 0.3s;display:block; }
        .nav-link::before { content:'';position:absolute;left:0;top:50%;transform:translateY(-50%);width:0;height:1px;background:var(--accent);transition:width 0.3s; }
        .nav-link:hover,.nav-link.active { color:var(--accent); }
        .nav-link:hover::before,.nav-link.active::before { width:12px; }

        .main-content { margin-left:260px;min-height:100vh; }
        section { min-height:100vh;padding:100px 80px;position:relative; }

        .section-eyebrow { font-family:'DM Mono',monospace;font-size:10px;letter-spacing:0.25em;text-transform:uppercase;color:var(--accent-dim);margin-bottom:12px; }
        .section-title { font-family:'Playfair Display',serif;font-size:3.2rem;font-weight:700;color:var(--text-primary);line-height:1.1;margin-bottom:20px; }
        .section-rule { width:40px;height:1px;background:var(--accent);margin-bottom:48px; }

        .fade-in { opacity:0;transform:translateY(24px);transition:all 0.9s cubic-bezier(0.16,1,0.3,1); }
        .fade-in.visible { opacity:1;transform:translateY(0); }

        /* LANYARD */
        @keyframes float {
            0%,100% { transform: translateY(0px) rotate(0deg); }
            25%      { transform: translateY(-8px) rotate(1.5deg); }
            75%      { transform: translateY(-4px) rotate(-1.5deg); }
        }
        .lanyard-wrapper { position:relative;width:320px;margin:0 auto;padding-top:114px; }
        .lanyard-clip { position:absolute;top:0;left:50%;transform:translateX(-50%);width:36px;height:22px;background:linear-gradient(180deg,#7a8491 0%,#b0b8c4 60%,#7a8491 100%);border-radius:4px 4px 0 0;z-index:10;box-shadow:0 2px 8px rgba(0,0,0,0.6); }
        .lanyard-clip::after { content:'';position:absolute;bottom:-5px;left:50%;transform:translateX(-50%);width:12px;height:7px;background:#5a6270;border-radius:0 0 4px 4px; }
        .lanyard-string { position:absolute;top:22px;left:50%;transform:translateX(-50%);width:3px;height:92px;background:linear-gradient(180deg,#b0b8c4 0%,#6b7280 100%);border-radius:2px;z-index:9; }
        .lanyard-card { position:relative;width:100%;animation:float 4s ease-in-out infinite;transform-origin:top center;cursor:pointer; }
        .id-card-inner { position:relative;width:100%;height:540px;transition:transform 0.85s cubic-bezier(0.4,0,0.2,1);transform-style:preserve-3d;perspective:1200px; }
        .lanyard-card.is-flipped .id-card-inner { transform:rotateY(180deg); }
        .id-card-front,.id-card-back { position:absolute;inset:0;backface-visibility:hidden;-webkit-backface-visibility:hidden;border-radius:18px;overflow:hidden; }
        .id-card-back { transform:rotateY(180deg); }
        .card-notch { position:absolute;top:0;left:0;right:0;height:36px;background:var(--bg-elevated);z-index:5;border-bottom:1px solid rgba(196,168,130,0.15);border-radius:18px 18px 0 0; }
        .card-notch-hole { position:absolute;top:50%;left:50%;transform:translate(-50%,-50%);width:28px;height:10px;background:#111;border-radius:5px; }

        .stat-card { background:var(--bg-card);border:1px solid var(--border);border-radius:12px;padding:24px;text-align:center;transition:border-color 0.3s; }
        .stat-card:hover { border-color:var(--border-hover); }
        .stat-number { font-family:'Playfair Display',serif;font-size:2.6rem;font-weight:700;color:var(--accent);line-height:1; }
        .stat-label { font-family:'DM Mono',monospace;font-size:10px;letter-spacing:0.15em;text-transform:uppercase;color:var(--text-muted);margin-top:8px; }

        .skill-category-label { font-family:'DM Mono',monospace;font-size:9px;letter-spacing:0.22em;text-transform:uppercase;color:var(--sage-dim);margin-bottom:16px;margin-top:8px; }
        .skill-name { font-family:'DM Mono',monospace;font-size:11px;letter-spacing:0.08em;text-transform:uppercase;color:var(--text-secondary);font-weight:500; }
        .skill-pct { font-family:'DM Mono',monospace;font-size:10px;color:var(--accent); }
        .dot-track { display:flex;gap:4px;align-items:center;margin-top:6px; }
        .dot { width:9px;height:9px;border-radius:2px;background:rgba(196,168,130,0.06);border:1px solid rgba(196,168,130,0.1);transition:all 0.4s ease;transform:scale(0.8); }
        .dot.filled { background:var(--accent-dim);border-color:var(--accent);box-shadow:0 0 5px rgba(196,168,130,0.4);transform:scale(1);animation:dot-pop 0.3s ease forwards; }
        .dot.filled.high { background:var(--accent);box-shadow:0 0 8px rgba(196,168,130,0.6); }
        @keyframes dot-pop { 0%{transform:scale(0.4);opacity:0}60%{transform:scale(1.15)}100%{transform:scale(1);opacity:1} }

        .details-card { background:var(--bg-card);border:1px solid var(--border);border-radius:20px;padding:36px;position:relative;overflow:hidden; }
        .details-card::before { content:'';position:absolute;top:-60px;right:-60px;width:160px;height:160px;background:radial-gradient(circle,rgba(196,168,130,0.08) 0%,transparent 70%);pointer-events:none; }
        .detail-label { font-family:'DM Mono',monospace;font-size:9px;letter-spacing:0.2em;text-transform:uppercase;color:var(--text-muted);margin-bottom:4px; }
        .detail-value { font-size:15px;font-weight:400;color:var(--text-primary); }

        .timeline-dot { position:absolute;left:-9px;top:4px;width:14px;height:14px;border-radius:50%;background:var(--accent-dim);border:2px solid var(--bg-main);box-shadow:0 0 8px rgba(196,168,130,0.4); }

        .service-card { background:var(--bg-card);border:1px solid var(--border);border-radius:20px;padding:36px;transition:all 0.4s ease;position:relative;overflow:hidden; }
        .service-card:hover { border-color:var(--border-hover);transform:translateY(-4px); }
        .service-icon { width:52px;height:52px;border-radius:12px;background:var(--bg-elevated);border:1px solid var(--border-hover);display:flex;align-items:center;justify-content:center;color:var(--accent);margin-bottom:20px;transition:transform 0.4s; }
        .service-card:hover .service-icon { transform:rotate(5deg) scale(1.05); }

        .project-card { background:var(--bg-card);border:1px solid var(--border);border-radius:20px;padding:32px;transition:all 0.4s ease;position:relative;overflow:hidden; }
        .project-card:hover { border-color:var(--border-hover);transform:translateY(-6px);box-shadow:0 20px 40px rgba(0,0,0,0.4); }
        .tag { display:inline-block;padding:4px 12px;background:rgba(196,168,130,0.08);border:1px solid rgba(196,168,130,0.2);border-radius:100px;font-family:'DM Mono',monospace;font-size:10px;letter-spacing:0.05em;color:var(--accent-dim); }

        .contact-card { background:var(--bg-card);border:1px solid var(--border);border-radius:16px;padding:24px;text-align:center;transition:all 0.3s; }
        .contact-card:hover { border-color:var(--border-hover);background:var(--bg-elevated); }
        .contact-icon { width:44px;height:44px;margin:0 auto 12px;border-radius:10px;background:rgba(196,168,130,0.08);border:1px solid var(--border-hover);display:flex;align-items:center;justify-content:center;color:var(--accent); }

        input, textarea { background:var(--bg-elevated)!important;border:1px solid var(--border)!important;color:var(--text-primary)!important;border-radius:12px!important;font-family:'DM Sans',sans-serif!important; }
        input:focus, textarea:focus { border-color:var(--accent)!important;outline:none!important;box-shadow:0 0 0 3px rgba(196,168,130,0.1)!important; }
        input::placeholder, textarea::placeholder { color:var(--text-muted)!important; }

        .back-to-top { position:fixed;bottom:28px;right:28px;width:44px;height:44px;background:var(--bg-elevated);border:1px solid var(--border-hover);border-radius:50%;display:flex;align-items:center;justify-content:center;cursor:pointer;opacity:0;visibility:hidden;transition:all 0.3s;z-index:999;color:var(--accent); }
        .back-to-top.show { opacity:1;visibility:visible; }
        .back-to-top:hover { background:var(--accent);color:var(--bg-deep);transform:translateY(-4px); }

        .btn-outline { padding:14px 28px;border:1px solid var(--border-hover);border-radius:100px;font-family:'DM Mono',monospace;font-size:11px;letter-spacing:0.1em;text-transform:uppercase;color:var(--text-secondary);transition:all 0.3s;background:transparent;display:inline-block; }
        .btn-outline:hover { border-color:var(--accent);color:var(--accent);background:rgba(196,168,130,0.05); }
        .btn-filled { padding:14px 28px;border-radius:100px;font-family:'DM Mono',monospace;font-size:11px;letter-spacing:0.1em;text-transform:uppercase;background:var(--accent);color:var(--bg-deep);font-weight:500;transition:all 0.3s;display:inline-flex;align-items:center;gap:8px; }
        .btn-filled:hover { background:var(--text-primary);transform:translateY(-2px);box-shadow:0 8px 24px rgba(196,168,130,0.2); }

        .status-badge { display:inline-flex;align-items:center;gap:8px;padding:6px 14px;background:rgba(138,158,138,0.1);border:1px solid rgba(138,158,138,0.25);border-radius:100px; }
        .status-dot { width:8px;height:8px;border-radius:50%;background:var(--sage);position:relative; }
        .status-dot::before { content:'';position:absolute;inset:-3px;border-radius:50%;background:rgba(138,158,138,0.3);animation:ping 1.5s ease-in-out infinite; }
        @keyframes ping { 0%,100%{transform:scale(1);opacity:0.8}50%{transform:scale(1.6);opacity:0} }

        .corner-mark { position:absolute;width:20px;height:20px;border-color:rgba(196,168,130,0.15);border-style:solid; }
        .corner-mark.tl { top:20px;left:20px;border-width:1px 0 0 1px; }
        .corner-mark.tr { top:20px;right:20px;border-width:1px 1px 0 0; }
        .corner-mark.bl { bottom:20px;left:20px;border-width:0 0 1px 1px; }
        .corner-mark.br { bottom:20px;right:20px;border-width:0 1px 1px 0; }

        @media (max-width:768px) {
            .sidebar { width:100%;height:auto;position:relative;border-right:none;border-bottom:1px solid var(--border);padding:20px; }
            .main-content { margin-left:0; }
            section { padding:40px 20px;min-height:auto; }
            .nav-menu { flex-direction:row;flex-wrap:wrap;gap:12px; }
            .section-title { font-size:2rem; }
            .lanyard-wrapper { display:none; }
            .home-grid { grid-template-columns:1fr!important; }
            .about-grid { grid-template-columns:1fr!important; }
            .exp-grid { grid-template-columns:1fr!important; }
            .services-grid { grid-template-columns:1fr!important; }
            .projects-grid { grid-template-columns:1fr!important; }
            .contact-grid { grid-template-columns:1fr!important; }
            .stats-grid { grid-template-columns:repeat(2,1fr)!important; }
        }
        @media (min-width:769px) and (max-width:1024px) { section { padding:60px 40px; } }
    </style>
</head>
<body>

<div class="preloader" id="preloader">
    <div class="loader-ring"></div>
    <div class="loader-text">Loading</div>
</div>

<aside class="sidebar">
    <div style="margin-bottom:28px;">
        <div class="sidebar-avatar">
            <img src="{{ asset('profile.jpg') }}" alt="Nadiv" style="width:100%;height:100%;object-fit:cover;">
        </div>
        <div class="sidebar-name">Nadiv</div>
        <div class="sidebar-role">Web Developer</div>
    </div>
    <div class="sidebar-divider"></div>
    <nav style="flex:1;display:flex;flex-direction:column;gap:4px;" class="nav-menu">
        <a href="#home"       class="nav-link active">Home</a>
        <a href="#about"      class="nav-link">About</a>
        <a href="#experience" class="nav-link">Experience</a>
        <a href="#services"   class="nav-link">Services</a>
        <a href="#projects"   class="nav-link">Projects</a>
        <a href="#contact"    class="nav-link">Contact</a>
    </nav>
    <div style="margin-top:auto;padding-top:24px;border-top:1px solid var(--border);">
        <div style="font-family:'DM Mono',monospace;font-size:9px;letter-spacing:0.15em;text-transform:uppercase;color:var(--text-muted);margin-bottom:12px;">Find me</div>
        <div style="display:flex;gap:10px;">
            <a href="https://github.com/NadivNN" target="_blank" style="width:36px;height:36px;border:1px solid var(--border);border-radius:8px;display:flex;align-items:center;justify-content:center;color:var(--text-muted);transition:all 0.3s;text-decoration:none;"
               onmouseover="this.style.borderColor='var(--accent)';this.style.color='var(--accent)'"
               onmouseout="this.style.borderColor='var(--border)';this.style.color='var(--text-muted)'">
                <svg width="16" height="16" fill="currentColor" viewBox="0 0 24 24"><path d="M12 0c-6.626 0-12 5.373-12 12 0 5.302 3.438 9.8 8.207 11.387.599.111.793-.261.793-.577v-2.234c-3.338.726-4.033-1.416-4.033-1.416-.546-1.387-1.333-1.756-1.333-1.756-1.089-.745.083-.729.083-.729 1.205.084 1.839 1.237 1.839 1.237 1.07 1.834 2.807 1.304 3.492.997.107-.775.418-1.305.762-1.604-2.665-.305-5.467-1.334-5.467-5.931 0-1.311.469-2.381 1.236-3.221-.124-.303-.535-1.524.117-3.176 0 0 1.008-.322 3.301 1.23.957-.266 1.983-.399 3.003-.404 1.02.005 2.047.138 3.006.404 2.291-1.552 3.297-1.23 3.297-1.23.653 1.653.242 2.874.118 3.176.77.84 1.235 1.911 1.235 3.221 0 4.609-2.807 5.624-5.479 5.921.43.372.823 1.102.823 2.222v3.293c0 .319.192.694.801.576 4.765-1.589 8.199-6.086 8.199-11.386 0-6.627-5.373-12-12-12z"/></svg>
            </a>
            <a href="https://www.linkedin.com/in/nadiv-nugraha-9390a627a/" target="_blank" style="width:36px;height:36px;border:1px solid var(--border);border-radius:8px;display:flex;align-items:center;justify-content:center;color:var(--text-muted);transition:all 0.3s;text-decoration:none;"
               onmouseover="this.style.borderColor='var(--accent)';this.style.color='var(--accent)'"
               onmouseout="this.style.borderColor='var(--border)';this.style.color='var(--text-muted)'">
                <svg width="16" height="16" fill="currentColor" viewBox="0 0 24 24"><path d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.783 1.764-1.75 1.764zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z"/></svg>
            </a>
        </div>
    </div>
</aside>

<main class="main-content">

<!-- HOME -->
<section id="home" style="display:flex;align-items:center;background:var(--bg-main);">
    <div class="corner-mark tl"></div><div class="corner-mark tr"></div>
    <div class="corner-mark bl"></div><div class="corner-mark br"></div>
    <div class="home-grid" style="display:grid;grid-template-columns:1fr 1fr;gap:60px;align-items:center;width:100%;max-width:1100px;margin:0 auto;">
        <div class="fade-in">
            <div style="font-family:'DM Mono',monospace;font-size:10px;letter-spacing:0.25em;color:var(--accent-dim);text-transform:uppercase;margin-bottom:20px;">— Portfolio 2026</div>
            <h1 style="font-family:'Playfair Display',serif;font-size:clamp(2.4rem,4vw,3.8rem);font-weight:700;line-height:1.1;color:var(--text-primary);margin-bottom:16px;">
                Hello,<br>I'm <em style="font-style:italic;color:var(--accent);">Nadiv</em><br>Nurlutfiatsani
            </h1>
            <p style="font-size:14px;line-height:1.9;color:var(--text-muted);margin-bottom:36px;max-width:380px;">
                Fullstack Developer — building thoughtful digital experiences with Laravel &amp; React.
            </p>
            <div style="display:flex;gap:14px;flex-wrap:wrap;">
                <a href="#contact" class="btn-outline">Get In Touch</a>
                <a href="{{ asset('CV_Nadiv.pdf') }}" download="CV_Nadiv.pdf" class="btn-filled">
                    <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    Download CV
                </a>
            </div>
        </div>

        <!-- LANYARD FIXED -->
        <div class="fade-in" style="display:none;" class="hidden md:block" id="lanyardCol">
            <div class="lanyard-wrapper">
                <div class="lanyard-clip"></div>
                <div class="lanyard-string"></div>
                <div class="lanyard-card" id="lanyardCard" onclick="this.classList.toggle('is-flipped')" title="Click to flip">
                    <div class="id-card-inner">
                        <!-- FRONT -->
                        <div class="id-card-front" style="box-shadow:0 20px 60px rgba(0,0,0,0.7),inset 0 1px 0 rgba(196,168,130,0.1);">
                            <div class="card-notch"><div class="card-notch-hole"></div></div>
                            <div style="position:relative;width:100%;height:100%;padding-top:36px;">
                                <img src="{{ asset('profile.jpg') }}" alt="Nadiv Nurlutfiatsani" style="width:100%;height:100%;object-fit:cover;object-position:top center;">
                                <div style="position:absolute;inset:0;background:linear-gradient(to top,rgba(22,20,18,0.95) 0%,rgba(22,20,18,0.25) 45%,transparent 70%);"></div>
                                <div style="position:absolute;bottom:20px;left:20px;">
                                    <div style="font-family:'Playfair Display',serif;font-size:1.15rem;font-weight:600;color:var(--text-primary);margin-bottom:4px;">Nadiv Nurlutfiatsani</div>
                                    <div style="font-family:'DM Mono',monospace;font-size:10px;letter-spacing:0.12em;color:var(--accent);">Fullstack Developer</div>
                                </div>
                                <div style="position:absolute;bottom:20px;right:16px;display:flex;flex-direction:column;gap:8px;">
                                    <a href="https://www.facebook.com/nadiv.nurlutfiatsani/?locale=id_ID" target="_blank" style="width:36px;height:36px;border-radius:10px;border:1px solid rgba(196,168,130,0.2);backdrop-filter:blur(8px);background:rgba(22,20,18,0.5);display:flex;align-items:center;justify-content:center;color:var(--text-secondary);transition:all 0.3s;text-decoration:none;"
                                       onmouseover="this.style.background='rgba(59,89,152,0.7)';this.style.color='white'"
                                       onmouseout="this.style.background='rgba(22,20,18,0.5)';this.style.color='var(--text-secondary)'">
                                        <svg width="14" height="14" fill="currentColor" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                                    </a>
                                    <a href="https://www.instagram.com/nadivnugraha_/" target="_blank" style="width:36px;height:36px;border-radius:10px;border:1px solid rgba(196,168,130,0.2);backdrop-filter:blur(8px);background:rgba(22,20,18,0.5);display:flex;align-items:center;justify-content:center;color:var(--text-secondary);transition:all 0.3s;text-decoration:none;"
                                       onmouseover="this.style.background='rgba(193,53,132,0.6)';this.style.color='white'"
                                       onmouseout="this.style.background='rgba(22,20,18,0.5)';this.style.color='var(--text-secondary)'">
                                        <svg width="14" height="14" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
                                    </a>
                                </div>
                                <div style="position:absolute;top:50px;right:14px;font-family:'DM Mono',monospace;font-size:9px;letter-spacing:0.1em;color:rgba(196,168,130,0.4);writing-mode:vertical-rl;transform:rotate(180deg);">click to flip</div>
                            </div>
                        </div>
                        <!-- BACK -->
                        <div class="id-card-back" style="background:var(--bg-card);border:1px solid rgba(196,168,130,0.2);padding:32px;display:flex;flex-direction:column;align-items:center;justify-content:center;box-shadow:0 20px 60px rgba(0,0,0,0.7);">
                            <div style="position:absolute;inset:0;background-image:repeating-linear-gradient(45deg,rgba(196,168,130,0.025) 0px,rgba(196,168,130,0.025) 1px,transparent 1px,transparent 8px);pointer-events:none;"></div>
                            <div style="width:68px;height:68px;border-radius:50%;border:1px solid rgba(196,168,130,0.3);overflow:hidden;margin-bottom:20px;position:relative;">
                                <img src="{{ asset('profile.jpg') }}" style="width:100%;height:100%;object-fit:cover;">
                            </div>
                            <div style="width:100%;position:relative;">
                                <div style="border-bottom:1px solid rgba(196,168,130,0.1);padding:10px 0;text-align:center;">
                                    <div class="detail-label">Full Name</div>
                                    <div style="font-size:13px;color:var(--text-primary);">Nadiv Nurlutfiatsani Nugraha</div>
                                </div>
                                <div style="border-bottom:1px solid rgba(196,168,130,0.1);padding:10px 0;text-align:center;">
                                    <div class="detail-label">Education</div>
                                    <div style="font-size:13px;color:var(--text-primary);">S1 TI – UMY (IPK 3.68)</div>
                                </div>
                                <div style="border-bottom:1px solid rgba(196,168,130,0.1);padding:10px 0;text-align:center;">
                                    <div class="detail-label" style="margin-bottom:8px;">Status</div>
                                    <div class="status-badge" style="display:inline-flex;">
                                        <div class="status-dot"></div>
                                        <span style="font-family:'DM Mono',monospace;font-size:9px;letter-spacing:0.12em;text-transform:uppercase;color:var(--sage);">Available for Work</span>
                                    </div>
                                </div>
                                <div style="padding:10px 0;text-align:center;">
                                    <div class="detail-label">Location</div>
                                    <div style="font-size:13px;color:var(--text-primary);">Tasikmalaya, Indonesia</div>
                                </div>
                            </div>
                            <div style="margin-top:16px;padding-top:12px;border-top:1px solid rgba(196,168,130,0.1);width:100%;text-align:center;">
                                <div style="font-family:'DM Mono',monospace;font-size:9px;color:var(--text-muted);letter-spacing:0.12em;">ID: 2026-NNN-DEV</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ABOUT -->
<section id="about" style="background:var(--bg-deep);">
    <div style="max-width:1000px;margin:0 auto;">
        <div class="fade-in">
            <div class="section-eyebrow">// Who I am</div>
            <h2 class="section-title">About Me</h2>
            <div class="section-rule"></div>
        </div>
        <div class="stats-grid fade-in" style="display:grid;grid-template-columns:repeat(4,1fr);gap:16px;margin-bottom:60px;">
            <div class="stat-card"><div class="stat-number" data-target="5">0</div><div class="stat-label">Projects</div></div>
            <div class="stat-card"><div class="stat-number" data-target="3">0</div><div class="stat-label">Years Exp</div></div>
            <div class="stat-card"><div class="stat-number" data-target="100">0</div><div class="stat-label">Satisfaction</div></div>
            <div class="stat-card"><div class="stat-number" data-target="10">0</div><div class="stat-label">Technologies</div></div>
        </div>
        <div class="about-grid" style="display:grid;grid-template-columns:1fr 1fr;gap:48px;align-items:start;">
            <div class="fade-in">
                <p style="font-size:14px;line-height:1.9;color:var(--text-muted);margin-bottom:32px;">
                    Lulusan Sarjana Teknologi Informasi yang berkarier sebagai Fullstack Developer dan UI/UX Designer. Berpengalaman membangun sistem web kompleks dengan fokus pada solusi inovatif, efisiensi kerja, dan kenyamanan pengguna.
                </p>
                <div id="skills-container">
                    <div class="skill-category-label">— Core Stack</div>
                    <div style="margin-bottom:16px;"><div style="display:flex;justify-content:space-between;align-items:center;"><span class="skill-name">Laravel</span><span class="skill-pct">90%</span></div><div class="dot-track" data-filled="18" data-total="20"></div></div>
                    <div style="margin-bottom:16px;"><div style="display:flex;justify-content:space-between;align-items:center;"><span class="skill-name">React</span><span class="skill-pct">85%</span></div><div class="dot-track" data-filled="17" data-total="20"></div></div>
                    <div style="margin-bottom:16px;"><div style="display:flex;justify-content:space-between;align-items:center;"><span class="skill-name">Tailwind CSS</span><span class="skill-pct">95%</span></div><div class="dot-track" data-filled="19" data-total="20"></div></div>
                    <div class="skill-category-label" style="margin-top:20px;">— Design & Tools</div>
                    <div style="margin-bottom:16px;"><div style="display:flex;justify-content:space-between;align-items:center;"><span class="skill-name">UI/UX Design</span><span class="skill-pct">80%</span></div><div class="dot-track" data-filled="16" data-total="20"></div></div>
                    <div style="margin-bottom:16px;"><div style="display:flex;justify-content:space-between;align-items:center;"><span class="skill-name">Git & Version Control</span><span class="skill-pct">88%</span></div><div class="dot-track" data-filled="18" data-total="20"></div></div>
                </div>
            </div>
            <div class="fade-in">
                <div class="details-card">
                    <div style="display:flex;align-items:center;gap:12px;margin-bottom:28px;">
                        <div style="width:32px;height:32px;border-radius:8px;background:rgba(196,168,130,0.1);border:1px solid var(--border-hover);display:flex;align-items:center;justify-content:center;color:var(--accent);">
                            <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                        </div>
                        <div style="font-family:'Playfair Display',serif;font-size:1.1rem;font-weight:600;color:var(--text-primary);">Personal Details</div>
                    </div>
                    <div style="display:flex;flex-direction:column;gap:20px;">
                        <div style="padding-bottom:16px;border-bottom:1px solid var(--border);"><div class="detail-label">Full Name</div><div class="detail-value">Nadiv Nurlutfiatsani Nugraha</div></div>
                        <div style="padding-bottom:16px;border-bottom:1px solid var(--border);"><div class="detail-label">Location</div><div class="detail-value">Tasikmalaya, Indonesia</div></div>
                        <div style="padding-bottom:16px;border-bottom:1px solid var(--border);"><div class="detail-label">Professional Email</div><div class="detail-value" style="font-size:14px;">nadiv730@gmail.com</div></div>
                        <div><div class="detail-label" style="margin-bottom:10px;">Current Status</div><div class="status-badge"><div class="status-dot"></div><span style="font-family:'DM Mono',monospace;font-size:9px;letter-spacing:0.12em;text-transform:uppercase;color:var(--sage);">Available for Hire</span></div></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- EXPERIENCE -->
<section id="experience" style="background:var(--bg-main);">
    <div style="max-width:1000px;margin:0 auto;">
        <div class="fade-in">
            <div class="section-eyebrow">// Journey</div>
            <h2 class="section-title">Experience &amp;<br><em style="font-style:italic;">Education</em></h2>
            <div class="section-rule"></div>
        </div>
        <div class="exp-grid" style="display:grid;grid-template-columns:1fr 1fr;gap:60px;">
            <div class="fade-in">
                <div style="font-family:'DM Mono',monospace;font-size:10px;letter-spacing:0.2em;text-transform:uppercase;color:var(--accent-dim);margin-bottom:32px;">Work Experience</div>
                <div style="display:flex;flex-direction:column;gap:36px;">
                    <div style="padding-left:28px;position:relative;border-left:1px solid rgba(196,168,130,0.2);">
                        <div class="timeline-dot"></div>
                        <div style="font-family:'DM Mono',monospace;font-size:10px;color:var(--accent-dim);margin-bottom:6px;">April 2025 — Agustus 2025</div>
                        <div style="font-family:'Playfair Display',serif;font-size:1.05rem;font-weight:600;color:var(--text-primary);margin-bottom:4px;">Web Developer</div>
                        <div style="font-size:12px;color:var(--text-muted);margin-bottom:10px;">Rumah Budaya Tembi</div>
                        <div style="font-size:13px;color:var(--text-muted);line-height:1.7;"><span style="color:var(--accent);margin-right:6px;">—</span>Merancang sistem absensi karyawan terintegrasi web &amp; mobile.<br><span style="color:var(--accent);margin-right:6px;">—</span>Arsitektur database sinkron real-time.</div>
                    </div>
                    <div style="padding-left:28px;position:relative;border-left:1px solid rgba(196,168,130,0.2);">
                        <div class="timeline-dot"></div>
                        <div style="font-family:'DM Mono',monospace;font-size:10px;color:var(--accent-dim);margin-bottom:6px;">April 2024 — Mei 2024</div>
                        <div style="font-family:'Playfair Display',serif;font-size:1.05rem;font-weight:600;color:var(--text-primary);margin-bottom:4px;">Web Developer Internship</div>
                        <div style="font-size:12px;color:var(--text-muted);margin-bottom:10px;">CV. Tetha Development Institute</div>
                        <div style="font-size:13px;color:var(--text-muted);"><span style="color:var(--accent);margin-right:6px;">—</span>Mengembangkan situs E-Course daring dengan Laravel.</div>
                    </div>
                    <div style="padding-left:28px;position:relative;">
                        <div class="timeline-dot" style="background:var(--sage);box-shadow:0 0 8px rgba(138,158,138,0.5);"></div>
                        <div style="font-family:'DM Mono',monospace;font-size:10px;color:var(--sage-dim);margin-bottom:6px;">2025 — Present</div>
                        <div style="font-family:'Playfair Display',serif;font-size:1.05rem;font-weight:600;color:var(--text-primary);margin-bottom:4px;">Founder &amp; Fullstack Developer</div>
                        <div style="font-size:12px;color:var(--text-muted);margin-bottom:8px;">Ternity Premium</div>
                        <div style="font-size:13px;color:var(--text-muted);font-style:italic;">Platform akun premium digital otomatis — Laravel &amp; React.</div>
                    </div>
                </div>
            </div>
            <div class="fade-in">
                <div style="font-family:'DM Mono',monospace;font-size:10px;letter-spacing:0.2em;text-transform:uppercase;color:var(--sage-dim);margin-bottom:32px;">Education</div>
                <div style="display:flex;flex-direction:column;gap:36px;">
                    <div style="padding-left:28px;position:relative;border-left:1px solid rgba(138,158,138,0.2);">
                        <div class="timeline-dot" style="background:var(--sage);box-shadow:0 0 8px rgba(138,158,138,0.4);border-color:var(--bg-main);"></div>
                        <div style="font-family:'DM Mono',monospace;font-size:10px;color:var(--sage-dim);margin-bottom:6px;">2021 — 2025</div>
                        <div style="font-family:'Playfair Display',serif;font-size:1.05rem;font-weight:600;color:var(--text-primary);margin-bottom:4px;">Bachelor of Information Technology</div>
                        <div style="font-size:12px;color:var(--text-muted);margin-bottom:10px;">Universitas Muhammadiyah Yogyakarta</div>
                        <div style="display:inline-block;padding:4px 12px;background:rgba(138,158,138,0.1);border:1px solid rgba(138,158,138,0.25);border-radius:100px;font-family:'DM Mono',monospace;font-size:10px;color:var(--sage);margin-bottom:10px;">IPK 3.68 / 4.00</div>
                        <div style="font-size:13px;color:var(--text-muted);font-style:italic;">Fokus pada Laravel &amp; Software Engineering.</div>
                    </div>
                    <div style="padding-left:28px;position:relative;">
                        <div class="timeline-dot"></div>
                        <div style="font-family:'DM Mono',monospace;font-size:10px;color:var(--accent-dim);margin-bottom:6px;">Certifications</div>
                        <div style="font-family:'Playfair Display',serif;font-size:1.05rem;font-weight:600;color:var(--text-primary);margin-bottom:16px;">Professional Training</div>
                        <div style="display:flex;flex-direction:column;gap:10px;">
                            <div style="padding:14px 16px;background:var(--bg-elevated);border:1px solid var(--border);border-radius:12px;">
                                <div style="font-size:13px;font-weight:500;color:var(--text-primary);">Certified Web Developer (BNSP)</div>
                                <div style="font-family:'DM Mono',monospace;font-size:10px;color:var(--text-muted);margin-top:4px;">Badan Nasional Sertifikasi Profesi | 2025</div>
                            </div>
                            <div style="padding:14px 16px;background:var(--bg-elevated);border:1px solid var(--border);border-radius:12px;">
                                <div style="font-size:13px;font-weight:500;color:var(--text-primary);">Software Deployment Certificate</div>
                                <div style="font-family:'DM Mono',monospace;font-size:10px;color:var(--text-muted);margin-top:4px;">Issued June 2024</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- SERVICES -->
<section id="services" style="background:var(--bg-deep);">
    <div style="max-width:1000px;margin:0 auto;">
        <div class="fade-in">
            <div class="section-eyebrow">// What I do</div>
            <h2 class="section-title">Services</h2>
            <div class="section-rule"></div>
        </div>
        <div class="services-grid" style="display:grid;grid-template-columns:1fr 1fr;gap:20px;">
            <div class="service-card fade-in">
                <div class="service-icon"><svg width="22" height="22" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"/></svg></div>
                <div style="font-family:'Playfair Display',serif;font-size:1.2rem;font-weight:600;color:var(--text-primary);margin-bottom:10px;">Web Development</div>
                <div style="font-size:13px;line-height:1.8;color:var(--text-muted);">Membangun sistem web performa tinggi menggunakan Laravel dan React. Fokus pada skalabilitas dan kode yang bersih.</div>
            </div>
            <div class="service-card fade-in">
                <div class="service-icon"><svg width="22" height="22" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zm0 0h12a2 2 0 002-2v-4a2 2 0 00-2-2h-2.343M11 7.343l1.657-1.657a2 2 0 012.828 0l2.829 2.829a2 2 0 010 2.828l-8.486 8.485M7 17h.01"/></svg></div>
                <div style="font-family:'Playfair Display',serif;font-size:1.2rem;font-weight:600;color:var(--text-primary);margin-bottom:10px;">UI/UX Design</div>
                <div style="font-size:13px;line-height:1.8;color:var(--text-muted);">Merancang interface estetik di Figma yang mengutamakan kenyamanan pengguna dan pengalaman yang intuitif.</div>
            </div>
            <div class="service-card fade-in">
                <div class="service-icon"><svg width="22" height="22" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg></div>
                <div style="font-family:'Playfair Display',serif;font-size:1.2rem;font-weight:600;color:var(--text-primary);margin-bottom:10px;">Mobile Responsive</div>
                <div style="font-size:13px;line-height:1.8;color:var(--text-muted);">Menjamin aplikasi berjalan sempurna di smartphone hingga desktop dengan sinkronisasi data real-time.</div>
            </div>
            <div class="service-card fade-in">
                <div class="service-icon"><svg width="22" height="22" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg></div>
                <div style="font-family:'Playfair Display',serif;font-size:1.2rem;font-weight:600;color:var(--text-primary);margin-bottom:10px;">e-Commerce</div>
                <div style="font-size:13px;line-height:1.8;color:var(--text-muted);">Optimalisasi sistem otomatisasi toko online seperti Ternity Premium untuk meningkatkan konversi penjualan.</div>
            </div>
        </div>
    </div>
</section>

<!-- PROJECTS -->
<section id="projects" style="background:var(--bg-main);">
    <div style="max-width:1000px;margin:0 auto;">
        <div class="fade-in">
            <div class="section-eyebrow">// Selected Work</div>
            <h2 class="section-title">Featured<br><em style="font-style:italic;">Projects</em></h2>
            <div class="section-rule"></div>
        </div>
        <div class="projects-grid" style="display:grid;grid-template-columns:1fr 1fr;gap:20px;">
            <div class="project-card fade-in">
                <div style="font-family:'DM Mono',monospace;font-size:9px;letter-spacing:0.2em;text-transform:uppercase;color:var(--text-muted);margin-bottom:12px;">Ongoing Project</div>
                <div style="font-family:'Playfair Display',serif;font-size:1.5rem;font-weight:700;color:var(--text-primary);margin-bottom:10px;">Rumah Budaya Tembi</div>
                <div style="font-size:13px;line-height:1.8;color:var(--text-muted);margin-bottom:20px;">Sistem absensi karyawan terintegrasi dan desain profil perusahaan untuk skripsi.</div>
                <div style="display:flex;flex-wrap:wrap;gap:6px;margin-bottom:24px;"><span class="tag">Laravel</span><span class="tag">React</span><span class="tag">MySQL</span></div>
                <a href="https://tembihistoricalhome.com/" target="_blank" style="display:inline-flex;align-items:center;gap:6px;font-family:'DM Mono',monospace;font-size:10px;letter-spacing:0.1em;text-transform:uppercase;color:var(--accent);text-decoration:none;transition:gap 0.3s;" onmouseover="this.style.gap='12px'" onmouseout="this.style.gap='6px'">View Project <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg></a>
            </div>
            <div class="project-card fade-in">
                <div style="font-family:'DM Mono',monospace;font-size:9px;letter-spacing:0.2em;text-transform:uppercase;color:var(--text-muted);margin-bottom:12px;">Featured</div>
                <div style="font-family:'Playfair Display',serif;font-size:1.5rem;font-weight:700;color:var(--text-primary);margin-bottom:10px;">Ternity Premium</div>
                <div style="font-size:13px;line-height:1.8;color:var(--text-muted);margin-bottom:20px;">Founder &amp; Developer platform penyedia akun premium digital dengan sistem otomatis.</div>
                <div style="display:flex;flex-wrap:wrap;gap:6px;margin-bottom:24px;"><span class="tag">Laravel</span><span class="tag">Payment Gateway</span><span class="tag">API</span></div>
                <a href="https://ternitypremium.web.id" target="_blank" style="display:inline-flex;align-items:center;gap:6px;font-family:'DM Mono',monospace;font-size:10px;letter-spacing:0.1em;text-transform:uppercase;color:var(--accent);text-decoration:none;transition:gap 0.3s;" onmouseover="this.style.gap='12px'" onmouseout="this.style.gap='6px'">View Project <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg></a>
            </div>
            <div class="project-card fade-in">
                <div style="font-family:'DM Mono',monospace;font-size:9px;letter-spacing:0.2em;text-transform:uppercase;color:var(--text-muted);margin-bottom:12px;">E-Commerce</div>
                <div style="font-family:'Playfair Display',serif;font-size:1.5rem;font-weight:700;color:var(--text-primary);margin-bottom:10px;">Nara Tani</div>
                <div style="font-size:13px;line-height:1.8;color:var(--text-muted);margin-bottom:20px;">Agriculture Supply on Shopee — platform penjualan perlengkapan pertanian online.</div>
                <div style="display:flex;flex-wrap:wrap;gap:6px;margin-bottom:24px;"><span class="tag">Shopee</span><span class="tag">E-Commerce</span></div>
                <a href="#" style="display:inline-flex;align-items:center;gap:6px;font-family:'DM Mono',monospace;font-size:10px;letter-spacing:0.1em;text-transform:uppercase;color:var(--accent);text-decoration:none;transition:gap 0.3s;" onmouseover="this.style.gap='12px'" onmouseout="this.style.gap='6px'">View Project <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg></a>
            </div>
            <div class="project-card fade-in" style="border-style:dashed;background:transparent;">
                <div style="font-family:'DM Mono',monospace;font-size:9px;letter-spacing:0.2em;text-transform:uppercase;color:var(--text-muted);margin-bottom:12px;">Coming Soon</div>
                <div style="font-family:'Playfair Display',serif;font-size:1.5rem;font-weight:700;color:var(--text-primary);margin-bottom:10px;font-style:italic;">More Projects</div>
                <div style="font-size:13px;line-height:1.8;color:var(--text-muted);margin-bottom:20px;">Sedang mengerjakan beberapa project menarik. Stay tuned!</div>
                <div style="display:flex;flex-wrap:wrap;gap:6px;margin-bottom:24px;"><span class="tag">In Progress</span></div>
                <a href="#contact" style="display:inline-flex;align-items:center;gap:6px;font-family:'DM Mono',monospace;font-size:10px;letter-spacing:0.1em;text-transform:uppercase;color:var(--sage);text-decoration:none;transition:gap 0.3s;" onmouseover="this.style.gap='12px'" onmouseout="this.style.gap='6px'">Get in Touch <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg></a>
            </div>
        </div>
    </div>
</section>

<!-- CONTACT -->
<section id="contact" style="background:var(--bg-deep);">
    <div style="max-width:760px;margin:0 auto;">
        <div class="fade-in" style="text-align:center;">
            <div class="section-eyebrow">// Let's talk</div>
            <h2 class="section-title" style="text-align:center;">Get In Touch</h2>
            <div class="section-rule" style="margin:0 auto 48px;"></div>
            <p style="font-size:14px;color:var(--text-muted);margin-bottom:48px;line-height:1.8;">Tertarik untuk berkolaborasi atau sekadar berdiskusi?<br>Mari wujudkan ide Anda bersama saya.</p>
        </div>
        <div class="contact-grid fade-in" style="display:grid;grid-template-columns:repeat(3,1fr);gap:16px;margin-bottom:40px;">
            <div class="contact-card"><div class="contact-icon"><svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg></div><div style="font-family:'DM Mono',monospace;font-size:10px;letter-spacing:0.12em;text-transform:uppercase;color:var(--accent-dim);margin-bottom:6px;">Email</div><div style="font-size:12px;color:var(--text-muted);">nadiv730@gmail.com</div></div>
            <div class="contact-card"><div class="contact-icon"><svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg></div><div style="font-family:'DM Mono',monospace;font-size:10px;letter-spacing:0.12em;text-transform:uppercase;color:var(--accent-dim);margin-bottom:6px;">Phone</div><div style="font-size:12px;color:var(--text-muted);">+62 822-1585-2412</div></div>
            <div class="contact-card"><div class="contact-icon"><svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg></div><div style="font-family:'DM Mono',monospace;font-size:10px;letter-spacing:0.12em;text-transform:uppercase;color:var(--accent-dim);margin-bottom:6px;">Location</div><div style="font-size:12px;color:var(--text-muted);">Tasikmalaya, Indonesia</div></div>
        </div>
        <div style="background:var(--bg-card);border:1px solid var(--border);border-radius:20px;padding:40px;" class="fade-in">
            <form action="https://formspree.io/f/mqedpdwe" method="POST" style="display:flex;flex-direction:column;gap:20px;">
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;">
                    <div><label style="display:block;font-family:'DM Mono',monospace;font-size:10px;letter-spacing:0.12em;text-transform:uppercase;color:var(--text-muted);margin-bottom:8px;">Your Name</label><input type="text" name="name" required style="width:100%;padding:14px 16px;font-size:14px;" placeholder="Nama Lengkap"></div>
                    <div><label style="display:block;font-family:'DM Mono',monospace;font-size:10px;letter-spacing:0.12em;text-transform:uppercase;color:var(--text-muted);margin-bottom:8px;">Your Email</label><input type="email" name="email" required style="width:100%;padding:14px 16px;font-size:14px;" placeholder="email@example.com"></div>
                </div>
                <div><label style="display:block;font-family:'DM Mono',monospace;font-size:10px;letter-spacing:0.12em;text-transform:uppercase;color:var(--text-muted);margin-bottom:8px;">Subject</label><input type="text" name="subject" style="width:100%;padding:14px 16px;font-size:14px;" placeholder="Judul Pesan"></div>
                <div><label style="display:block;font-family:'DM Mono',monospace;font-size:10px;letter-spacing:0.12em;text-transform:uppercase;color:var(--text-muted);margin-bottom:8px;">Message</label><textarea name="message" rows="5" required style="width:100%;padding:14px 16px;font-size:14px;resize:none;" placeholder="Tuliskan pesan Anda di sini..."></textarea></div>
                <input type="hidden" name="_subject" value="New Submission from Portfolio!">
                <button type="submit" style="width:100%;padding:16px;background:var(--accent);color:var(--bg-deep);border:none;border-radius:12px;font-family:'DM Mono',monospace;font-size:11px;letter-spacing:0.15em;text-transform:uppercase;font-weight:500;cursor:pointer;transition:all 0.3s;"
                        onmouseover="this.style.background='var(--text-primary)';this.style.transform='translateY(-2px)'"
                        onmouseout="this.style.background='var(--accent)';this.style.transform='translateY(0)'">Send Message</button>
            </form>
        </div>
    </div>
</section>

<footer style="background:var(--bg-deep);padding:28px 80px;border-top:1px solid var(--border);">
    <div style="max-width:1000px;margin:0 auto;text-align:center;">
        <div style="font-family:'DM Mono',monospace;font-size:10px;letter-spacing:0.12em;color:var(--text-muted);">© 2026 HazeDiv — crafted with care</div>
    </div>
</footer>
</main>

<div class="back-to-top" id="backToTop">
    <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7m0 0l7 7m-7-7v18"/></svg>
</div>

<script>
    // Show lanyard on desktop
    window.addEventListener('DOMContentLoaded', () => {
        const col = document.getElementById('lanyardCol');
        if (col && window.innerWidth >= 768) col.style.display = 'block';
    });

    // Preloader
    window.addEventListener('load', () => {
        setTimeout(() => document.getElementById('preloader').classList.add('hide'), 900);
    });

    // Active nav
    const sections = document.querySelectorAll('section');
    const navLinks = document.querySelectorAll('.nav-link');
    window.addEventListener('scroll', () => {
        let cur = '';
        sections.forEach(s => { if (pageYOffset >= s.offsetTop - 200) cur = s.id; });
        navLinks.forEach(l => {
            l.classList.remove('active');
            if (l.getAttribute('href').slice(1) === cur) l.classList.add('active');
        });
    });

    // Fade in
    const obs = new IntersectionObserver(entries => {
        entries.forEach(e => { if (e.isIntersecting) { e.target.classList.add('visible'); obs.unobserve(e.target); } });
    }, { threshold: 0.1, rootMargin: '0px 0px -50px 0px' });
    document.querySelectorAll('.fade-in').forEach(el => obs.observe(el));
    setTimeout(() => {
        document.querySelectorAll('.fade-in').forEach(el => {
            if (el.getBoundingClientRect().top < window.innerHeight) el.classList.add('visible');
        });
    }, 100);

    // Stats counter
    const statsObs = new IntersectionObserver(entries => {
        entries.forEach(e => {
            if (!e.isIntersecting) return;
            const t = parseInt(e.target.dataset.target);
            let c = 0, step = t/(2000/16);
            const tick = () => { c+=step; if(c<t){e.target.textContent=Math.floor(c);requestAnimationFrame(tick);}else{e.target.textContent=t+(t===100?'%':'+');} };
            tick(); statsObs.unobserve(e.target);
        });
    }, { threshold: 0.5 });
    document.querySelectorAll('.stat-number').forEach(el => statsObs.observe(el));

    // Dot skills
    function buildDots(track) {
        const filled=parseInt(track.dataset.filled), total=parseInt(track.dataset.total);
        track.innerHTML='';
        for(let i=0;i<total;i++){const d=document.createElement('div');d.classList.add('dot');track.appendChild(d);}
    }
    function animateDots(track) {
        const filled=parseInt(track.dataset.filled), total=parseInt(track.dataset.total);
        track.querySelectorAll('.dot').forEach((d,i)=>{
            if(i<filled) setTimeout(()=>{d.classList.add('filled');if(i>=Math.floor(total*0.75))d.classList.add('high');},i*40);
        });
    }
    document.querySelectorAll('.dot-track').forEach(buildDots);
    const skillsObs = new IntersectionObserver(entries=>{
        entries.forEach(e=>{
            if(!e.isIntersecting) return;
            e.target.querySelectorAll('.dot-track').forEach((t,i)=>setTimeout(()=>animateDots(t),i*100));
            skillsObs.unobserve(e.target);
        });
    },{threshold:0.3});
    const sc=document.getElementById('skills-container');
    if(sc) skillsObs.observe(sc);

    // Back to top
    const btt=document.getElementById('backToTop');
    window.addEventListener('scroll',()=>btt.classList.toggle('show',window.pageYOffset>300));
    btt.addEventListener('click',()=>window.scrollTo({top:0,behavior:'smooth'}));
</script>
</body>
</html>
