<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nadiv Nurlutfiatsani | Portfolio</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
        <style>
            * {
                margin: 0;
                padding: 0;
                box-sizing: border-box;
            }

            body {
                font-family: 'Poppins', sans-serif;
                overflow-x: hidden;
            }

            html {
                scroll-behavior: smooth;
            }

            /* Preloader */
            .preloader {
                position: fixed;
                top: 0;
                left: 0;
                width: 100%;
                height: 100%;
                background: #343f4f;
                display: flex;
                justify-content: center;
                align-items: center;
                z-index: 9999;
                transition: opacity 0.5s, visibility 0.5s;
            }

            .preloader.hide {
                opacity: 0;
                visibility: hidden;
            }

            .loader {
                width: 60px;
                height: 60px;
                border: 4px solid rgba(255, 255, 255, 0.1);
                border-top-color: #61DAFB;
                border-radius: 50%;
                animation: spin 1s linear infinite;
            }

            @keyframes spin {
                to { transform: rotate(360deg); }
            }

            .loader-text {
                position: absolute;
                margin-top: 100px;
                color: #61DAFB;
                font-weight: 600;
                animation: pulse 1.5s ease-in-out infinite;
            }

            @keyframes pulse {
                0%, 100% { opacity: 1; }
                50% { opacity: 0.5; }
            }

            /* Custom Scrollbar */
            ::-webkit-scrollbar {
                width: 8px;
            }

            ::-webkit-scrollbar-track {
                background: #2d3848;
            }

            ::-webkit-scrollbar-thumb {
                background: #6b7280;
                border-radius: 10px;
            }

            /* Sidebar */
            .sidebar {
                position: fixed;
                left: 0;
                top: 0;
                width: 280px;
                height: 100vh;
                background: #2a3442;
                border-right: 1px solid rgba(255, 255, 255, 0.08);
                z-index: 1000;
                padding: 40px 30px;
                display: flex;
                flex-direction: column;
            }

            /* Main Content */
            .main-content {
                margin-left: 280px;
                min-height: 100vh;
            }

            /* Section */
            section {
                min-height: 100vh;
                padding: 100px 80px;
                position: relative;
            }

            /* Navigation Active State */
            .nav-link {
                position: relative;
                padding-left: 25px;
                transition: all 0.3s ease;
            }

            .nav-link::before {
                content: '';
                position: absolute;
                left: 0;
                top: 50%;
                transform: translateY(-50%);
                width: 0;
                height: 2px;
                background: #ffffff;
                transition: width 0.3s ease;
            }

            .nav-link.active::before,
            .nav-link:hover::before {
                width: 15px;
            }

            .nav-link.active {
                color: #ffffff;
            }

            /* Fade In Animation */
            .fade-in {
                opacity: 0;
                transform: translateY(30px);
                transition: all 0.8s ease;
            }

            .fade-in.visible {
                opacity: 1;
                transform: translateY(0);
            }

            /* Project Card Hover */
            .project-card {
                position: relative;
                overflow: hidden;
                border-radius: 16px;
                transition: all 0.4s ease;
            }

            .project-card::before {
                content: '';
                position: absolute;
                top: 0;
                left: 0;
                right: 0;
                bottom: 0;
                background: linear-gradient(135deg, rgba(255, 255, 255, 0.05), rgba(255, 255, 255, 0.02));
                opacity: 0;
                transition: opacity 0.4s ease;
            }

            .project-card:hover::before {
                opacity: 1;
            }

            .project-card:hover {
                transform: translateY(-8px);
                box-shadow: 0 20px 40px rgba(0, 0, 0, 0.4);
            }

            /* Service Card */
            .service-card {
                background: #2a3442;
                border: 1px solid rgba(255, 255, 255, 0.08);
                border-radius: 16px;
                padding: 40px;
                transition: all 0.4s ease;
            }

            .service-card:hover {
                border-color: rgba(255, 255, 255, 0.2);
                transform: translateY(-5px);
                box-shadow: 0 10px 30px rgba(255, 255, 255, 0.1);
            }

            /* Lanyard Animation */
            /* Animasi asli kamu */
    @keyframes swing {
            0%, 100% { transform: rotate(0deg); }
            25% { transform: rotate(3deg); }
            75% { transform: rotate(-3deg); }
        }

        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
        }

        /* CONTAINER UTAMA (Melayang & Ayun ke Samping) */
        .lanyard-container {
            position: relative;
            /* Menggabungkan animasi float dan swing asli kamu */
            animation: float 3s ease-in-out infinite, swing 4s ease-in-out infinite;
            perspective: 1200px;
            transform-origin: top center; /* Titik ayun ada di atas */
        }

        /* WRAPPER KARTU UNTUK FLIP (Tanpa merusak animasi luar) */
        .id-card-inner {
            position: relative;
            width: 100%;
            height: 600px;
            transition: transform 0.8s cubic-bezier(0.4, 0, 0.2, 1);
            transform-style: preserve-3d;
        }

        /* TRIGGER FLIP SAAT DIKLIK */
        .lanyard-container.is-flipped .id-card-inner {
            transform: rotateY(180deg);
        }

        .id-card-front, .id-card-back {
            position: absolute;
            inset: 0;
            backface-visibility: hidden;
            -webkit-backface-visibility: hidden;
        }

        .id-card-back {
            transform: rotateY(180deg);
        }

        /* CSS LANYARD KAMU */
        .lanyard-string {
            position: absolute;
            top: -80px;
            left: 50%;
            transform: translateX(-50%);
            width: 20px;
            height: 80px;
            background: linear-gradient(180deg, #6b7280 0%, #9ca3af 100%);
            border-radius: 10px;
            z-index: 5;
        }

        .lanyard-clip {
            position: absolute;
            top: -100px;
            left: 50%;
            transform: translateX(-50%);
            width: 40px;
            height: 25px;
            background: #4b5563;
            border-radius: 5px 5px 0 0;
            z-index: 6;
        }

            .id-card-frame {
                position: relative;
                border-radius: 20px;
                overflow: hidden;
                box-shadow:
                    0 10px 30px rgba(0, 0, 0, 0.3),
                    0 1px 8px rgba(0, 0, 0, 0.2);
                animation: swing 4s ease-in-out infinite;
                transform-origin: top center;
            }

            .id-card-frame::before {
                content: '';
                position: absolute;
                top: 0;
                left: 0;
                right: 0;
                height: 40px;
                background: linear-gradient(135deg, #2a3442 0%, #343f4f 100%);
                z-index: 10;
                border-bottom: 2px solid rgba(255, 255, 255, 0.1);
            }

            .id-card-frame::after {
                content: '';
                position: absolute;
                top: 15px;
                left: 50%;
                transform: translateX(-50%);
                width: 30px;
                height: 10px;
                background: #6b7280;
                border-radius: 5px;
                z-index: 11;
            }

            .photo-wrapper {
                position: relative;
                padding-top: 40px;
            }

            /* Skills Progress Bar */
            .skill-bar {
                background: rgba(255, 255, 255, 0.05);
                border-radius: 10px;
                height: 10px;
                overflow: hidden;
                position: relative;
            }

            .skill-progress {
                height: 100%;
                background: linear-gradient(90deg, #61DAFB 0%, #0891b2 100%);
                border-radius: 10px;
                transition: width 1.5s ease;
                width: 0;
            }

            .skill-progress.animate {
                width: var(--progress);
            }

            /* Stats Counter */
            .stat-number {
                font-size: 3rem;
                font-weight: 800;
                color: #61DAFB;
                line-height: 1;
            }

            /* Timeline */
            .timeline-item {
                position: relative;
                padding-left: 40px;
                padding-bottom: 40px;
            }

            .timeline-item::before {
                content: '';
                position: absolute;
                left: 0;
                top: 0;
                bottom: 0;
                width: 2px;
                background: rgba(97, 218, 251, 0.3);
            }

            .timeline-item::after {
                content: '';
                position: absolute;
                left: -6px;
                top: 0;
                width: 14px;
                height: 14px;
                border-radius: 50%;
                background: #61DAFB;
                border: 3px solid #2d3848;
            }

            .timeline-item:last-child::before {
                display: none;
            }

            /* Back to Top Button */
            .back-to-top {
                position: fixed;
                bottom: 30px;
                right: 30px;
                width: 50px;
                height: 50px;
                background: #61DAFB;
                border-radius: 50%;
                display: flex;
                align-items: center;
                justify-content: center;
                cursor: pointer;
                opacity: 0;
                visibility: hidden;
                transition: all 0.3s ease;
                z-index: 999;
                box-shadow: 0 4px 15px rgba(97, 218, 251, 0.4);
            }

            .back-to-top.show {
                opacity: 1;
                visibility: visible;
            }

            .back-to-top:hover {
                background: #0891b2;
                transform: translateY(-5px);
                box-shadow: 0 6px 20px rgba(97, 218, 251, 0.6);
            }

            /* Button Hover */
            .btn-primary {
                position: relative;
                overflow: hidden;
                z-index: 1;
            }

            .btn-primary::before {
                content: '';
                position: absolute;
                top: 0;
                left: -100%;
                width: 100%;
                height: 100%;
                background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
                transition: left 0.5s ease;
            }

            .btn-primary:hover::before {
                left: 100%;
            }

            /* CV Download Button */
            .btn-download {
                background: linear-gradient(135deg, #61DAFB 0%, #0891b2 100%);
                box-shadow: 0 4px 15px rgba(97, 218, 251, 0.3);
            }

            .btn-download:hover {
                box-shadow: 0 6px 20px rgba(97, 218, 251, 0.5);
                transform: translateY(-2px);
            }

            /* Mobile Styles - ENHANCED */
            @media (max-width: 768px) {
                /* Hide lanyard elements on mobile */
                .lanyard-container {
                    animation: none;
                }

                .lanyard-string,
                .lanyard-clip {
                    display: none;
                }

                .id-card-frame {
                    animation: none;
                    border-radius: 16px;
                }

                .id-card-frame::before,
                .id-card-frame::after {
                    display: none;
                }

                .photo-wrapper {
                    padding-top: 0;
                }

                .sidebar {
                    width: 100%;
                    height: auto;
                    position: relative;
                    border-right: none;
                    border-bottom: 1px solid rgba(255, 255, 255, 0.05);
                    padding: 20px;
                }

                .sidebar .mb-12 {
                    margin-bottom: 20px;
                    text-align: center;
                }

                .main-content {
                    margin-left: 0;
                }

                section {
                    padding: 40px 20px;
                    min-height: auto;
                }

                .nav-menu {
                    flex-direction: row;
                    gap: 15px;
                    overflow-x: auto;
                    padding-bottom: 10px;
                    justify-content: center;
                    -webkit-overflow-scrolling: touch;
                }

                .nav-link {
                    white-space: nowrap;
                    font-size: 14px;
                }

                /* Typography responsive */
                .text-5xl {
                    font-size: 2.5rem !important;
                }

                .text-7xl {
                    font-size: 2.5rem !important;
                }

                .text-3xl {
                    font-size: 1.5rem !important;
                }

                .text-2xl {
                    font-size: 1.25rem !important;
                }

                .text-xl {
                    font-size: 1.125rem !important;
                }

                .stat-number {
                    font-size: 2rem !important;
                }

                /* Grid responsive */
                .grid {
                    grid-template-columns: 1fr !important;
                }

                /* Gap adjustments */
                .gap-12 {
                    gap: 2rem !important;
                }

                .gap-8 {
                    gap: 1.5rem !important;
                }

                .gap-6 {
                    gap: 1rem !important;
                }

                .gap-4 {
                    gap: 0.75rem !important;
                }

                /* Padding adjustments */
                .px-8 {
                    padding-left: 1.5rem !important;
                    padding-right: 1.5rem !important;
                }

                .py-4 {
                    padding-top: 0.75rem !important;
                    padding-bottom: 0.75rem !important;
                }

                .p-8 {
                    padding: 1.5rem !important;
                }

                /* Margin adjustments */
                .mb-12 {
                    margin-bottom: 2rem !important;
                }

                .mb-8 {
                    margin-bottom: 1.5rem !important;
                }

                .mb-6 {
                    margin-bottom: 1rem !important;
                }

                /* Hide floating social on mobile */
                .absolute.-right-12 {
                    display: none !important;
                }

                /* Form inputs - prevent zoom */
                input, textarea {
                    font-size: 16px !important;
                }

                /* Cards */
                .service-card,
                .project-card {
                    padding: 1.5rem !important;
                }

                /* Image height */
                .h-\[600px\] {
                    height: 400px !important;
                }

                /* Container padding */
                .max-w-7xl,
                .max-w-6xl,
                .max-w-4xl {
                    padding-left: 1rem !important;
                    padding-right: 1rem !important;
                }

                /* Personal info responsive */
                .space-y-4 > div {
                    flex-direction: column !important;
                    align-items: flex-start !important;
                }

                /* Text center on mobile for hero */
                section#home > div > div:first-child {
                    text-align: center;
                }

                section#home .flex-wrap {
                    justify-content: center;
                }

                /* Back to top mobile */
                .back-to-top {
                    bottom: 20px;
                    right: 20px;
                    width: 45px;
                    height: 45px;
                }
            }

            /* Small mobile */
            @media (max-width: 375px) {
                section {
                    padding: 30px 15px !important;
                }

                .text-5xl,
                .text-7xl {
                    font-size: 2rem !important;
                }

                .text-3xl {
                    font-size: 1.25rem !important;
                }

                .service-card,
                .project-card {
                    padding: 1.25rem !important;
                }

                .h-\[600px\] {
                    height: 300px !important;
                }
            }

            /* Tablet */
            @media (min-width: 769px) and (max-width: 1024px) {
                section {
                    padding: 60px 40px;
                }
            }
        </style>
    </head>
    <body class="bg-[#343f4f] text-white">

        <!-- Preloader -->
        <div class="preloader">
            <div>
                <div class="loader"></div>
                <div class="loader-text">Loading...</div>
            </div>
        </div>

        <!-- Sidebar Navigation -->
        <aside class="sidebar">
            <div class="mb-12">
                <div class="w-20 h-20 mb-4 overflow-hidden border-2 rounded-full shadow-lg border-white/10">
                    <img src="{{ asset('profile.jpg') }}" alt="Nadiv Profile" class="object-cover w-full h-full">
                </div>
                <h2 class="text-xl font-bold">Nadiv</h2>
                <p class="mt-1 text-sm text-gray-400">Web Developer</p>
            </div>

            <nav class="flex flex-col flex-1 gap-6 nav-menu">
                <a href="#home" class="font-medium text-gray-300 nav-link active hover:text-white">Home</a>
                <a href="#about" class="font-medium text-gray-300 nav-link hover:text-white">About</a>
                <a href="#experience" class="font-medium text-gray-300 nav-link hover:text-white">Experience</a>
                <a href="#services" class="font-medium text-gray-300 nav-link hover:text-white">Services</a>
                <a href="#projects" class="font-medium text-gray-300 nav-link hover:text-white">Projects</a>
                <a href="#contact" class="font-medium text-gray-300 nav-link hover:text-white">Contact</a>
            </nav>

            <div class="pt-8 mt-auto">
                <div class="flex gap-4">
                    <a href="https://github.com/NadivNN" target="_blank" class="flex items-center justify-center w-10 h-10 transition-all rounded-lg bg-white/5 hover:bg-blue-500">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M12 0c-6.626 0-12 5.373-12 12 0 5.302 3.438 9.8 8.207 11.387.599.111.793-.261.793-.577v-2.234c-3.338.726-4.033-1.416-4.033-1.416-.546-1.387-1.333-1.756-1.333-1.756-1.089-.745.083-.729.083-.729 1.205.084 1.839 1.237 1.839 1.237 1.07 1.834 2.807 1.304 3.492.997.107-.775.418-1.305.762-1.604-2.665-.305-5.467-1.334-5.467-5.931 0-1.311.469-2.381 1.236-3.221-.124-.303-.535-1.524.117-3.176 0 0 1.008-.322 3.301 1.23.957-.266 1.983-.399 3.003-.404 1.02.005 2.047.138 3.006.404 2.291-1.552 3.297-1.23 3.297-1.23.653 1.653.242 2.874.118 3.176.77.84 1.235 1.911 1.235 3.221 0 4.609-2.807 5.624-5.479 5.921.43.372.823 1.102.823 2.222v3.293c0 .319.192.694.801.576 4.765-1.589 8.199-6.086 8.199-11.386 0-6.627-5.373-12-12-12z"/></svg>
                    </a>
                    <a href="https://www.linkedin.com/in/nadiv-nugraha-9390a627a/" target="_blank" class="flex items-center justify-center w-10 h-10 transition-all rounded-lg bg-white/5 hover:bg-blue-500">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.783 1.764-1.75 1.764zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z"/></svg>
                    </a>
                </div>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="main-content">

            <!-- HOME SECTION -->
            <section id="home" class="relative flex items-center justify-center overflow-hidden">
                <div class="grid items-center w-full gap-12 mx-auto max-w-7xl md:grid-cols-2">

                    <!-- Left Content -->
                    <div class="fade-in">
                        <h1 class="mb-6 text-5xl font-bold leading-tight text-white md:text-7xl">
                            Hello! I'm<br>
                            <span class="text-white">Nadiv Nurlutfiatsani</span>
                        </h1>

                        <p class="mb-8 text-xl leading-relaxed text-gray-400">
                            Fullstack Developer specializing in Laravel.
                        </p>

                        <div class="flex flex-wrap gap-4">
                            <a href="#contact" class="px-8 py-4 font-medium text-white transition-all bg-transparent border rounded-full hover:bg-white/5 border-white/20 hover:border-white/40">
                                Get In Touch
                            </a>
                        <a href="{{ asset('CV_Nadiv.pdf') }}" download="CV_Nadiv.pdf" class="flex items-center gap-2 px-8 py-4 font-medium text-white transition-all rounded-full btn-download btn-primary">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
        </svg>
        Download CV
    </a>
                        </div>
                    </div>

                    <!-- Right Content - Photo with Lanyard Design -->
                    <div class="relative hidden fade-in md:block">
    <div class="cursor-pointer lanyard-container group" onclick="this.classList.toggle('is-flipped')">
        <div class="lanyard-clip"></div>
        <div class="lanyard-string"></div>

        <div class="transition-transform duration-700 id-card-inner preserve-3d">

            <div class="id-card-front backface-hidden">
                <div class="relative overflow-hidden border-2 photo-wrapper rounded-2xl border-white/10">
                    <div class="w-full h-[600px] relative">
                        <img src="{{ asset('profile.jpg') }}" alt="Nadiv Nurlutfiatsani" class="object-cover w-full h-full">

                        <div class="absolute inset-0 bg-gradient-to-t from-[#343f4f]/90 via-transparent to-transparent"></div>

                        <div class="absolute text-left bottom-6 left-6">
                            <h3 class="text-2xl font-bold text-white">Nadiv Nurlutfiatsani</h3>
                            <p class="text-[#61DAFB] font-mono text-sm">Fullstack Developer</p>
                        </div>

                        <div class="absolute flex flex-col gap-3 bottom-6 right-6">
                            <a href="https://www.facebook.com/nadiv.nurlutfiatsani/?locale=id_ID" target="_blank"
                               class="flex items-center justify-center w-10 h-10 transition-all border shadow-lg rounded-xl border-white/20 hover:bg-blue-600 backdrop-blur-md bg-white/10 group">
                                <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
                                </svg>
                            </a>

                            <a href="https://www.instagram.com/nadivnugraha_/" target="_blank"
                               class="flex items-center justify-center w-10 h-10 transition-all border shadow-lg rounded-xl border-white/20 hover:bg-pink-600 backdrop-blur-md bg-white/10 group">
                                <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/>
                                </svg>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="id-card-back backface-hidden absolute inset-0 bg-[#2d3848] rounded-2xl border-2 border-[#61DAFB]/30 p-8 flex flex-col items-center justify-center rotate-y-180 shadow-2xl">
                <div class="w-24 h-24 rounded-full border-2 border-[#61DAFB] overflow-hidden mb-6 shadow-lg shadow-[#61DAFB]/20">
                    <img src="{{ asset('profile.jpg') }}" class="object-cover w-full h-full">
                </div>

                <div class="w-full space-y-4 text-center">
                    <div class="pb-2 border-b border-white/10">
                        <p class="text-[10px] text-[#61DAFB] uppercase tracking-[0.2em] font-bold">Name</p>
                        <p class="text-sm font-semibold text-white">Nadiv Nurlutfiatsani Nugraha</p>
                    </div>
                    <div class="pb-2 border-b border-white/10">
                        <p class="text-[10px] text-[#61DAFB] uppercase tracking-[0.2em] font-bold">Education</p>
                        <p class="text-sm font-semibold text-white text-wrap">S1 Teknologi Informasi - UMY (IPK 3.68)</p>
                    </div>
                    <div class="pb-2 border-b border-white/10">
                        <p class="text-[10px] text-[#61DAFB] uppercase tracking-[0.2em] font-bold">Status</p>
                        <p class="text-sm font-semibold text-white">Available for Work</p>
                    </div>
                    <div class="pt-2">
                        <p class="text-[10px] text-[#61DAFB] uppercase tracking-[0.2em] font-bold">Location</p>
                        <p class="text-sm font-semibold text-white">Tasikmalaya, Indonesia</p>
                    </div>
                </div>

                <div class="mt-8 pt-4 border-t border-[#61DAFB]/20 w-full text-center">
                    <p class="text-[10px] text-gray-500 font-mono tracking-tighter">ID: 2026-NNN-{{ date('Y') }}</p>
                </div>
            </div>

        </div>
    </div>
</div>

            <!-- Decorative Lines (optional) -->
            <div class="absolute top-0 left-0 w-full h-full pointer-events-none opacity-20">
                <svg class="w-full h-full" xmlns="http://www.w3.org/2000/svg">
                    <path d="M 0 100 Q 250 50 500 100" stroke="rgba(255,255,255,0.1)" fill="none" stroke-width="2"/>
                    <path d="M 500 300 Q 750 250 1000 300" stroke="rgba(255,255,255,0.1)" fill="none" stroke-width="2"/>
                </svg>
            </div>
        </section>

        <!-- ABOUT SECTION with Stats & Skills Progress Bars -->
        <section id="about" class="bg-[#2d3848]">
            <div class="max-w-6xl mx-auto">
                <div class="mb-12 fade-in">
                    <h2 class="mb-4 text-5xl font-bold">About Me</h2>
                    <div class="w-20 h-1 bg-blue-600"></div>
                </div>

                <!-- Stats Counter -->
                <div class="grid grid-cols-2 gap-6 mb-12 md:grid-cols-4 fade-in">
                    <div class="text-center p-6 bg-[#343f4f] rounded-xl border border-white/10">
                        <div class="stat-number" data-target="5">0</div>
                        <p class="mt-2 text-gray-400">Projects</p>
                    </div>
                    <div class="text-center p-6 bg-[#343f4f] rounded-xl border border-white/10">
                        <div class="stat-number" data-target="3">0</div>
                        <p class="mt-2 text-gray-400">Years Exp</p>
                    </div>
                    <div class="text-center p-6 bg-[#343f4f] rounded-xl border border-white/10">
                        <div class="stat-number" data-target="100">0</div>
                        <p class="mt-2 text-gray-400">Satisfaction</p>
                    </div>
                    <div class="text-center p-6 bg-[#343f4f] rounded-xl border border-white/10">
                        <div class="stat-number" data-target="10">0</div>
                        <p class="mt-2 text-gray-400">Technologies</p>
                    </div>
                </div>

                <div class="grid items-center gap-12 md:grid-cols-2">
                    <div class="fade-in">
                        <p class="mb-6 text-lg leading-relaxed text-gray-400">
    Lulusan Sarjana Teknologi Informasi yang berkarier sebagai Fullstack Developer dan UI/UX Designer. Berpengalaman membangun sistem web kompleks dengan fokus pada solusi inovatif, efisiensi kerja, dan kenyamanan pengguna.
</p>

                        <!-- Skills Progress Bars -->
                        <div class="mt-8 space-y-6">
                            <div>
                                <div class="flex justify-between mb-2">
                                    <span class="text-[#61DAFB] font-semibold">Laravel</span>
                                    <span class="text-gray-400">90%</span>
                                </div>
                                <div class="skill-bar">
                                    <div class="skill-progress" style="--progress: 90%"></div>
                                </div>
                            </div>

                            <div>
                                <div class="flex justify-between mb-2">
                                    <span class="text-[#61DAFB] font-semibold">React</span>
                                    <span class="text-gray-400">85%</span>
                                </div>
                                <div class="skill-bar">
                                    <div class="skill-progress" style="--progress: 85%"></div>
                                </div>
                            </div>

                            <div>
                                <div class="flex justify-between mb-2">
                                    <span class="text-[#61DAFB] font-semibold">Tailwind CSS</span>
                                    <span class="text-gray-400">95%</span>
                                </div>
                                <div class="skill-bar">
                                    <div class="skill-progress" style="--progress: 95%"></div>
                                </div>
                            </div>

                            <div>
                                <div class="flex justify-between mb-2">
                                    <span class="text-[#61DAFB] font-semibold">UI/UX Design</span>
                                    <span class="text-gray-400">80%</span>
                                </div>
                                <div class="skill-bar">
                                    <div class="skill-progress" style="--progress: 80%"></div>
                                </div>
                            </div>

                            <div>
                                <div class="flex justify-between mb-2">
                                    <span class="text-[#61DAFB] font-semibold">Git & Version Control</span>
                                    <span class="text-gray-400">88%</span>
                                </div>
                                <div class="skill-bar">
                                    <div class="skill-progress" style="--progress: 88%"></div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="fade-in">
    <div class="relative p-8 overflow-hidden border shadow-2xl bg-white/5 backdrop-blur-md rounded-3xl border-white/10 group">
        <div class="absolute -top-24 -right-24 w-48 h-48 bg-[#61DAFB]/10 rounded-full blur-3xl transition-all group-hover:bg-[#61DAFB]/20"></div>

        <h3 class="flex items-center gap-3 mb-8 text-2xl font-bold text-white">
            <span class="p-2 bg-[#61DAFB]/10 rounded-lg">
                <svg class="w-5 h-5 text-[#61DAFB]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                </svg>
            </span>
            Personal Details
        </h3>

        <div class="space-y-6">
            <div class="group/item">
                <p class="text-xs font-bold text-gray-500 uppercase tracking-widest mb-1 transition-colors group-hover/item:text-[#61DAFB]">Full Name</p>
                <p class="text-lg font-medium text-white">Nadiv Nurlutfiatsani Nugraha</p>
            </div>

            <div class="group/item">
                <p class="text-xs font-bold text-gray-500 uppercase tracking-widest mb-1 transition-colors group-hover/item:text-[#61DAFB]">Location</p>
                <p class="text-lg font-medium text-white">Tasikmalaya, Indonesia</p>
            </div>

            <div class="group/item">
                <p class="text-xs font-bold text-gray-500 uppercase tracking-widest mb-1 transition-colors group-hover/item:text-[#61DAFB]">Professional Email</p>
                <p class="text-lg font-medium text-white">nadiv730@gmail.com</p>
            </div>

            <div class="pt-4 border-t border-white/5">
                <div class="flex items-center justify-between p-4 border bg-white/5 rounded-2xl border-white/10">
                    <span class="text-sm font-semibold text-gray-400">Current Status</span>
                    <div class="flex items-center gap-3 px-4 py-1.5 bg-green-500/10 border border-green-500/20 rounded-full">
                        <span class="relative flex w-2.5 h-2.5">
                            <span class="absolute inline-flex w-full h-full bg-green-400 rounded-full opacity-75 animate-ping"></span>
                            <span class="relative inline-flex w-2.5 h-2.5 bg-green-500 rounded-full"></span>
                        </span>
                        <span class="text-xs font-bold tracking-wider text-green-400 uppercase">Available for Hire</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
            </div>
        </section>

        <!-- EXPERIENCE/TIMELINE SECTION -->
        <section id="experience" class="py-20 bg-[#2d3848]">
    <div class="max-w-6xl px-8 mx-auto">
        <div class="mb-16 fade-in">
            <h2 class="mb-4 text-5xl font-extrabold text-white">Experience & Education</h2>
            <div class="w-20 h-1.5 bg-blue-600 rounded-full"></div>
        </div>

        <div class="grid gap-16 md:grid-cols-2">
            <div class="fade-in">
                <h3 class="text-2xl font-bold mb-10 text-[#61DAFB] flex items-center gap-3">
                    <span>💼</span> Work Experience
                </h3>

                <div class="space-y-12">
                    <div class="relative pl-8 border-l-2 border-[#61DAFB]/30">
                        <div class="absolute w-4 h-4 bg-[#61DAFB] rounded-full -left-[9px] top-1 shadow-[0_0_10px_#61DAFB]"></div>
                        <div class="text-sm font-bold text-[#61DAFB] mb-1">April 2025 — Agustus 2025</div>
                        <h4 class="text-xl font-bold text-white">Web Developer</h4>
                        <p class="mb-3 font-medium text-gray-400">Rumah Budaya Tembi</p>
                        <ul class="ml-4 space-y-2 text-sm text-gray-500 list-disc">
                            <li>Merancang sistem absensi karyawan yang terintegrasi antara platform web dan aplikasi mobile.</li>
                            <li>Mengembangkan arsitektur database sinkron untuk akurasi data real-time.</li>
                        </ul>
                    </div>

                    <div class="relative pl-8 border-l-2 border-[#61DAFB]/30">
                        <div class="absolute w-4 h-4 bg-[#61DAFB] rounded-full -left-[9px] top-1 shadow-[0_0_10px_#61DAFB]"></div>
                        <div class="text-sm font-bold text-[#61DAFB] mb-1">April 2024 — Mei 2024</div>
                        <h4 class="text-xl font-bold text-white">Web Developer Internship</h4>
                        <p class="mb-3 font-medium text-gray-400">CV. Tetha Development Institute</p>
                        <ul class="ml-4 space-y-2 text-sm text-gray-500 list-disc">
                            <li>Mengembangkan situs web E-Course daring menggunakan Laravel.</li>
                            <li>Berkolaborasi dengan tim untuk menyelesaikan milestone proyek tepat waktu.</li>
                        </ul>
                    </div>

                    <div class="relative pl-8 border-l-2 border-[#61DAFB]/30">
                        <div class="absolute w-4 h-4 bg-[#61DAFB] rounded-full -left-[9px] top-1 shadow-[0_0_10px_#61DAFB]"></div>
                        <div class="text-sm font-bold text-[#61DAFB] mb-1">2025 — Present</div>
                        <h4 class="text-xl font-bold text-white">Founder & Fullstack Developer</h4>
                        <p class="mb-2 font-medium text-gray-400">Ternity Premium</p>
                        <p class="text-sm italic leading-relaxed text-gray-500">Membangun platform akun premium digital otomatis menggunakan Laravel & React.</p>
                    </div>
                </div>
            </div>

            <div class="fade-in">
                <h3 class="text-2xl font-bold mb-10 text-[#61DAFB] flex items-center gap-3">
                    <span>🎓</span> Education
                </h3>

                <div class="space-y-12">
                    <div class="relative pl-8 border-l-2 border-[#61DAFB]/30">
                        <div class="absolute w-4 h-4 bg-[#61DAFB] rounded-full -left-[9px] top-1 shadow-[0_0_10px_#61DAFB]"></div>
                        <div class="text-sm font-bold text-[#61DAFB] mb-1">2021 — 2025</div>
                        <h4 class="text-xl font-bold text-white">Bachelor of Information Technology</h4>
                        <p class="mb-3 font-medium text-gray-400">Universitas Muhammadiyah Yogyakarta</p>
                        <div class="inline-block px-3 py-1 bg-[#61DAFB]/10 border border-[#61DAFB]/30 rounded-lg text-[#61DAFB] text-xs font-bold mb-3">
                            IPK 3.68 / 4.00
                        </div>
                        <p class="text-sm leading-relaxed text-gray-500">Berfokus pada pengembangan sistem web Laravel dan Software Engineering.</p>
                    </div>

                    <div class="relative pl-8 border-l-2 border-[#61DAFB]/30">
                        <div class="absolute w-4 h-4 bg-[#61DAFB] rounded-full -left-[9px] top-1 shadow-[0_0_10px_#61DAFB]"></div>
                        <div class="text-sm font-bold text-[#61DAFB] mb-1">Professional Certifications</div>
                        <h4 class="mb-4 text-xl font-bold text-white">Certifications & Training</h4>
                        <div class="space-y-4">
                            <div class="p-4 border bg-white/5 border-white/10 rounded-xl">
                                <p class="text-sm font-bold text-white">Certified Web Developer (BNSP)</p>
                                <p class="mt-1 text-xs text-gray-500">Badan Nasional Sertifikasi Profesi | 2025</p>
                            </div>
                            <div class="p-4 border bg-white/5 border-white/10 rounded-xl">
                                <p class="text-sm font-bold text-white">Software Deployment Certificate</p>
                                <p class="mt-1 text-xs text-gray-500">Issued June 2024</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

        <!-- SERVICES SECTION -->
        <section id="services" class="py-20 bg-[#2d3848]">
    <div class="max-w-6xl px-8 mx-auto">
        <div class="mb-16 fade-in">
            <h2 class="mb-4 text-5xl font-extrabold text-white">Services</h2>
            <div class="w-20 h-1.5 bg-blue-600 rounded-full"></div>
        </div>

        <div class="grid gap-6 md:grid-cols-2">
            <div class="group relative p-8 bg-white/5 border border-white/10 rounded-3xl transition-all duration-500 hover:bg-white/[0.08] hover:border-[#61DAFB]/40 overflow-hidden fade-in">
                <div class="absolute top-0 right-0 p-12 bg-[#61DAFB]/5 rounded-full blur-3xl -mr-16 -mt-16 transition-all group-hover:bg-[#61DAFB]/10"></div>

                <div class="relative z-10 flex flex-col gap-8 sm:flex-row">
                    <div class="flex-shrink-0 flex items-center justify-center w-20 h-20 bg-[#2d3848] border border-[#61DAFB]/20 rounded-2xl shadow-xl text-[#61DAFB] transition-transform duration-500 group-hover:scale-110 group-hover:rotate-3">
                        <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"/>
                        </svg>
                    </div>
                    <div>
                        <h3 class="mb-3 text-2xl font-bold text-white group-hover:text-[#61DAFB] transition-colors">Web Development</h3>
                        <p class="leading-relaxed text-gray-400">
                            Membangun sistem web performa tinggi menggunakan **Laravel** dan **React**. Fokus pada skalabilitas dan kode yang bersih.
                        </p>
                    </div>
                </div>
            </div>

            <div class="group relative p-8 bg-white/5 border border-white/10 rounded-3xl transition-all duration-500 hover:bg-white/[0.08] hover:border-[#61DAFB]/40 overflow-hidden fade-in">
                <div class="absolute top-0 right-0 p-12 bg-[#61DAFB]/5 rounded-full blur-3xl -mr-16 -mt-16 transition-all group-hover:bg-[#61DAFB]/10"></div>

                <div class="relative z-10 flex flex-col gap-8 sm:flex-row">
                    <div class="flex-shrink-0 flex items-center justify-center w-20 h-20 bg-[#2d3848] border border-[#61DAFB]/20 rounded-2xl shadow-xl text-[#61DAFB] transition-transform duration-500 group-hover:scale-110 group-hover:rotate-3">
                        <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zm0 0h12a2 2 0 002-2v-4a2 2 0 00-2-2h-2.343M11 7.343l1.657-1.657a2 2 0 012.828 0l2.829 2.829a2 2 0 010 2.828l-8.486 8.485M7 17h.01"/>
                        </svg>
                    </div>
                    <div>
                        <h3 class="mb-3 text-2xl font-bold text-white group-hover:text-[#61DAFB] transition-colors">UI/UX Design</h3>
                        <p class="leading-relaxed text-gray-400">
                            Merancang inerface estetik di **Figma** yang mengutamakan kenyamanan pengguna (User Experience).
                        </p>
                    </div>
                </div>
            </div>

            <div class="group relative p-8 bg-white/5 border border-white/10 rounded-3xl transition-all duration-500 hover:bg-white/[0.08] hover:border-[#61DAFB]/40 overflow-hidden fade-in">
                <div class="absolute top-0 right-0 p-12 bg-[#61DAFB]/5 rounded-full blur-3xl -mr-16 -mt-16 transition-all group-hover:bg-[#61DAFB]/10"></div>

                <div class="relative z-10 flex flex-col gap-8 sm:flex-row">
                    <div class="flex-shrink-0 flex items-center justify-center w-20 h-20 bg-[#2d3848] border border-[#61DAFB]/20 rounded-2xl shadow-xl text-[#61DAFB] transition-transform duration-500 group-hover:scale-110 group-hover:rotate-3">
                        <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                        </svg>
                    </div>
                    <div>
                        <h3 class="mb-3 text-2xl font-bold text-white group-hover:text-[#61DAFB] transition-colors">Mobile Responsive</h3>
                        <p class="leading-relaxed text-gray-400">
                            Menjamin aplikasi berjalan sempurna di smartphone hingga desktop dengan teknik sinkronisasi data real-time.
                        </p>
                    </div>
                </div>
            </div>

            <div class="group relative p-8 bg-white/5 border border-white/10 rounded-3xl transition-all duration-500 hover:bg-white/[0.08] hover:border-[#61DAFB]/40 overflow-hidden fade-in">
                <div class="absolute top-0 right-0 p-12 bg-[#61DAFB]/5 rounded-full blur-3xl -mr-16 -mt-16 transition-all group-hover:bg-[#61DAFB]/10"></div>

                <div class="relative z-10 flex flex-col gap-8 sm:flex-row">
                    <div class="flex-shrink-0 flex items-center justify-center w-20 h-20 bg-[#2d3848] border border-[#61DAFB]/20 rounded-2xl shadow-xl text-[#61DAFB] transition-transform duration-500 group-hover:scale-110 group-hover:rotate-3">
                        <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                        </svg>
                    </div>
                    <div>
                        <h3 class="mb-3 text-2xl font-bold text-white group-hover:text-[#61DAFB] transition-colors">e-Commerce</h3>
                        <p class="leading-relaxed text-gray-400">
                            Optimalisasi sistem otomatisasi toko online seperti **Ternity Premium** untuk meningkatkan konversi.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

        <!-- PROJECTS SECTION -->
        <section id="projects" class="bg-[#2d3848]">
            <div class="max-w-6xl mx-auto">
                <div class="mb-12 fade-in">
                    <h2 class="mb-4 text-5xl font-bold">Featured Projects</h2>
                    <div class="w-20 h-1 bg-blue-600"></div>
                </div>

                <div class="grid gap-8 md:grid-cols-2">
                    <div class="project-card bg-[#343f4f] border border-white/10 fade-in relative group">
                        <div class="relative z-10 p-8">
                            <div class="mb-4">
                                <span class="text-xs font-medium tracking-wider text-gray-400 uppercase">Ongoing Project</span>
                            </div>
                            <h3 class="mb-4 text-3xl font-bold text-white">Rumah Budaya Tembi</h3>
                            <p class="mb-6 leading-relaxed text-gray-400">
                                Membangun sistem absensi karyawan terintegrasi dan desain profil perusahaan untuk skripsi saya.
                            </p>
                            <div class="flex flex-wrap gap-2 mb-6">
                                <span class="px-3 py-1 bg-[#61DAFB]/10 text-[#61DAFB] border border-[#61DAFB]/20 rounded-full text-xs font-bold">Laravel</span>
                                <span class="px-3 py-1 bg-[#61DAFB]/10 text-[#61DAFB] border border-[#61DAFB]/20 rounded-full text-xs font-bold">React</span>
                                <span class="px-3 py-1 bg-[#61DAFB]/10 text-[#61DAFB] border border-[#61DAFB]/20 rounded-full text-xs font-bold">MySQL</span>
                            </div>
                            <a href="https://tembihistoricalhome.com/" target="_blank" class="inline-flex items-center text-white hover:text-[#61DAFB] font-semibold transition-colors relative z-20">
                                View Project
                                <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                                </svg>
                            </a>
                        </div>
                    </div>

                    <div class="project-card bg-[#343f4f] border border-white/10 fade-in relative group">
                        <div class="relative z-10 p-8">
                            <div class="mb-4">
                                <span class="text-xs font-medium tracking-wider text-gray-400 uppercase">Featured</span>
                            </div>
                            <h3 class="mb-4 text-3xl font-bold text-white">Ternity Premium</h3>
                            <p class="mb-6 leading-relaxed text-gray-400">
                                Founder & Developer dari platform penyedia akun premium digital dengan sistem otomatis.
                            </p>
                            <div class="flex flex-wrap gap-2 mb-6">
                                <span class="px-3 py-1 bg-[#61DAFB]/10 text-[#61DAFB] border border-[#61DAFB]/20 rounded-full text-xs font-bold">Laravel</span>
                                <span class="px-3 py-1 bg-[#61DAFB]/10 text-[#61DAFB] border border-[#61DAFB]/20 rounded-full text-xs font-bold">Payment Gateway</span>
                                <span class="px-3 py-1 bg-[#61DAFB]/10 text-[#61DAFB] border border-[#61DAFB]/20 rounded-full text-xs font-bold">API</span>
                            </div>
                            <a href="https://ternitypremium.web.id" target="_blank" class="inline-flex items-center text-white hover:text-[#61DAFB] font-semibold transition-colors relative z-20">
                                View Project
                                <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                                </svg>
                            </a>
                        </div>
                    </div>

                    <div class="project-card bg-[#343f4f] border border-white/10 fade-in relative group">
                        <div class="relative z-10 p-8">
                            <div class="mb-4">
                                <span class="text-xs font-medium tracking-wider text-gray-400 uppercase">E-Commerce</span>
                            </div>
                            <h3 class="mb-4 text-3xl font-bold text-white">Nara Tani</h3>
                            <p class="mb-6 leading-relaxed text-gray-400">
                                Agriculture Supply on Shopee - Platform penjualan perlengkapan pertanian online.
                            </p>
                            <div class="flex flex-wrap gap-2 mb-6">
                                <span class="px-3 py-1 bg-[#61DAFB]/10 text-[#61DAFB] border border-[#61DAFB]/20 rounded-full text-xs font-bold">Shopee</span>
                                <span class="px-3 py-1 bg-[#61DAFB]/10 text-[#61DAFB] border border-[#61DAFB]/20 rounded-full text-xs font-bold">E-Commerce</span>
                            </div>
                            <a href="#" class="inline-flex items-center text-white hover:text-[#61DAFB] font-semibold transition-colors relative z-20">
                                View Project
                                <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                                </svg>
                            </a>
                        </div>
                    </div>

                    <div class="project-card bg-[#343f4f] border border-white/10 fade-in relative group">
                        <div class="relative z-10 p-8">
                            <div class="mb-4">
                                <span class="text-xs font-medium tracking-wider text-gray-400 uppercase">Web App</span>
                            </div>
                            <h3 class="mb-4 text-3xl font-bold text-white">More Projects Coming</h3>
                            <p class="mb-6 leading-relaxed text-gray-400">
                                Sedang mengerjakan beberapa project menarik lainnya. Stay tuned!
                            </p>
                            <div class="flex flex-wrap gap-2 mb-6">
                                <span class="px-3 py-1 bg-[#61DAFB]/10 text-[#61DAFB] border border-[#61DAFB]/20 rounded-full text-xs font-bold">In Progress</span>
                            </div>
                            <a href="#contact" class="inline-flex items-center text-white hover:text-[#61DAFB] font-semibold transition-colors relative z-20 cursor-pointer">
                                Get in Touch
                                <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                                </svg>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- CONTACT SECTION -->
        <section id="contact" class="py-20 bg-[#2d3848]">
    <div class="max-w-4xl px-8 mx-auto">
        <div class="mb-16 text-center fade-in">
            <h2 class="mb-4 text-5xl font-extrabold text-white">Get In Touch</h2>
            <div class="w-20 h-1.5 mx-auto mb-6 bg-blue-600 rounded-full"></div>
            <p class="text-lg text-gray-400">
                Tertarik untuk berkolaborasi atau sekadar berdiskusi? Mari wujudkan ide Anda bersama saya!
            </p>
        </div>

        <div class="grid gap-6 mb-12 md:grid-cols-3">
            <div class="group bg-white/5 rounded-2xl p-6 text-center border border-white/10 transition-all duration-300 hover:bg-white/10 hover:border-[#61DAFB]/50 fade-in">
                <div class="flex items-center justify-center w-12 h-12 mx-auto mb-4 bg-[#61DAFB]/10 rounded-xl border border-[#61DAFB]/20 group-hover:bg-[#61DAFB] group-hover:text-[#2d3848] transition-all duration-300 text-[#61DAFB]">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                    </svg>
                </div>
                <h3 class="mb-1 font-bold text-white">Email</h3>
                <p class="text-sm text-gray-400">nadiv730@gmail.com</p>
            </div>

            <div class="group bg-white/5 rounded-2xl p-6 text-center border border-white/10 transition-all duration-300 hover:bg-white/10 hover:border-[#61DAFB]/50 fade-in">
                <div class="flex items-center justify-center w-12 h-12 mx-auto mb-4 bg-[#61DAFB]/10 rounded-xl border border-[#61DAFB]/20 group-hover:bg-[#61DAFB] group-hover:text-[#2d3848] transition-all duration-300 text-[#61DAFB]">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                    </svg>
                </div>
                <h3 class="mb-1 font-bold text-white">Phone</h3>
                    <p class="text-sm text-gray-400">+62 822-1585-2412</p>
            </div>

            <div class="group bg-white/5 rounded-2xl p-6 text-center border border-white/10 transition-all duration-300 hover:bg-white/10 hover:border-[#61DAFB]/50 fade-in">
                <div class="flex items-center justify-center w-12 h-12 mx-auto mb-4 bg-[#61DAFB]/10 rounded-xl border border-[#61DAFB]/20 group-hover:bg-[#61DAFB] group-hover:text-[#2d3848] transition-all duration-300 text-[#61DAFB]">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                </div>
                <h3 class="mb-1 font-bold text-white">Location</h3>
                <p class="text-sm text-gray-400">Tasikmalaya, Indonesia</p>
            </div>
        </div>

        <div class="p-8 border shadow-2xl bg-white/5 rounded-3xl border-white/10 backdrop-blur-sm fade-in">
            <form action="https://formspree.io/f/mqedpdwe" method="POST" class="space-y-6">
                <div class="grid gap-6 md:grid-cols-2">
                    <div class="space-y-2">
                        <label class="block ml-1 text-sm font-semibold text-gray-300">Your Name</label>
                        <input type="text" name="name" required class="w-full bg-[#2d3848] border border-white/10 rounded-xl px-4 py-4 focus:border-[#61DAFB] focus:ring-1 focus:ring-[#61DAFB] focus:outline-none transition-all duration-300 placeholder-gray-600" placeholder="Nama Lengkap">
                    </div>
                    <div class="space-y-2">
                        <label class="block ml-1 text-sm font-semibold text-gray-300">Your Email</label>
                        <input type="email" name="email" required class="w-full bg-[#2d3848] border border-white/10 rounded-xl px-4 py-4 focus:border-[#61DAFB] focus:ring-1 focus:ring-[#61DAFB] focus:outline-none transition-all duration-300 placeholder-gray-600" placeholder="email@example.com">
                    </div>
                </div>

                <div class="space-y-2">
                    <label class="block ml-1 text-sm font-semibold text-gray-300">Subject</label>
                    <input type="text" name="subject" class="w-full bg-[#2d3848] border border-white/10 rounded-xl px-4 py-4 focus:border-[#61DAFB] focus:ring-1 focus:ring-[#61DAFB] focus:outline-none transition-all duration-300 placeholder-gray-600" placeholder="Judul Pesan">
                </div>

                <div class="space-y-2">
                    <label class="block ml-1 text-sm font-semibold text-gray-300">Message</label>
                    <textarea name="message" rows="5" required class="w-full bg-[#2d3848] border border-white/10 rounded-xl px-4 py-4 focus:border-[#61DAFB] focus:ring-1 focus:ring-[#61DAFB] focus:outline-none transition-all duration-300 resize-none placeholder-gray-600" placeholder="Tuliskan pesan Anda di sini..."></textarea>
                </div>

                <input type="hidden" name="_subject" value="New Submission from Portfolio!">

                <button type="submit" class="w-full py-4 font-bold text-[#2d3848] bg-[#61DAFB] rounded-xl hover:bg-white transition-all duration-300 transform hover:scale-[1.02] active:scale-[0.98] shadow-lg shadow-[#61DAFB]/20">
                    Send Message
                </button>
            </form>
        </div>
    </div>
</section>

        <!-- Footer -->
        <footer class="bg-[#2d3848] py-8 border-t border-white/10">
            <div class="max-w-6xl px-8 mx-auto">
                <div class="flex items-center justify-center">
                    <p class="text-sm text-center text-gray-400">© 2026 HazeDiv. All rights reserved.</p>
                </div>
            </div>
        </footer>

    </main>

    <!-- Back to Top Button -->
    <div class="back-to-top">
        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7m0 0l7 7m-7-7v18"/>
        </svg>
    </div>

    <!-- Scripts -->
    <script>
        // Preloader
        window.addEventListener('load', () => {
            setTimeout(() => {
                document.querySelector('.preloader').classList.add('hide');
            }, 1000);
        });

        // Smooth Scroll & Active Navigation
        const sections = document.querySelectorAll('section');
        const navLinks = document.querySelectorAll('.nav-link');

        window.addEventListener('scroll', () => {
            let current = '';

            sections.forEach(section => {
                const sectionTop = section.offsetTop;
                const sectionHeight = section.clientHeight;
                if (pageYOffset >= sectionTop - 200) {
                    current = section.getAttribute('id');
                }
            });

            navLinks.forEach(link => {
                link.classList.remove('active');
                if (link.getAttribute('href').slice(1) === current) {
                    link.classList.add('active');
                }
            });
        });

        // Fade In Animation on Scroll
        const fadeElements = document.querySelectorAll('.fade-in');

        const appearOptions = {
            threshold: 0.15,
            rootMargin: "0px 0px -100px 0px"
        };

        const appearOnScroll = new IntersectionObserver((entries, appearOnScroll) => {
            entries.forEach(entry => {
                if (!entry.isIntersecting) return;
                entry.target.classList.add('visible');
                appearOnScroll.unobserve(entry.target);
            });
        }, appearOptions);

        fadeElements.forEach(element => {
            appearOnScroll.observe(element);
        });

        // Initial trigger for elements in viewport
        setTimeout(() => {
            fadeElements.forEach(element => {
                const rect = element.getBoundingClientRect();
                if (rect.top < window.innerHeight) {
                    element.classList.add('visible');
                }
            });
        }, 100);

        // Stats Counter Animation
        const statsObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const target = parseInt(entry.target.getAttribute('data-target'));
                    const duration = 2000;
                    const step = target / (duration / 16);
                    let current = 0;

                    const updateCounter = () => {
                        current += step;
                        if (current < target) {
                            entry.target.textContent = Math.floor(current);
                            requestAnimationFrame(updateCounter);
                        } else {
                            entry.target.textContent = target + (target === 100 ? '%' : '+');
                        }
                    };

                    updateCounter();
                    statsObserver.unobserve(entry.target);
                }
            });
        }, { threshold: 0.5 });

        document.querySelectorAll('.stat-number').forEach(stat => {
            statsObserver.observe(stat);
        });

        // Skills Progress Bar Animation
        const skillsObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('animate');
                    skillsObserver.unobserve(entry.target);
                }
            });
        }, { threshold: 0.5 });

        document.querySelectorAll('.skill-progress').forEach(skill => {
            skillsObserver.observe(skill);
        });

        // Back to Top Button
        const backToTop = document.querySelector('.back-to-top');

        window.addEventListener('scroll', () => {
            if (window.pageYOffset > 300) {
                backToTop.classList.add('show');
            } else {
                backToTop.classList.remove('show');
            }
        });

        backToTop.addEventListener('click', () => {
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        });
    </script>

</body>
</html>
