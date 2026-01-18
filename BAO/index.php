<?php
session_start();

// Si des données sont reçues en POST, on met à jour la session
if (!empty($_POST)) {
    foreach ($_POST as $key => $value) {
        $_SESSION[$key] = $value;
    }
}

// Récupération des données utilisateur depuis la session (ou vide par défaut)
$nom = $_SESSION['Nom'] ?? '';
$firstName = $_SESSION['first_name'] ?? '';
$lastName = $_SESSION['last_name'] ?? '';
$civility = $_SESSION['civility'] ?? '';
$droit = $_SESSION['droit'] ?? '';

// Formatage du nom complet
$fullName = trim($firstName . ' ' . $lastName);
if (empty($fullName)) {
    $fullName = "ESPACE CLIENT";
}
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Boite à Outils Client IDéoClic - ID GROUP</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="../styles/global.css">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        :root {
            --id-red: #e41e28;
            --id-navy: #101828;
            --text-dark: #101828;
            --text-muted: #475467;
        }

        body {
            font-family: 'Manrope', system-ui, -apple-system, sans-serif;
            background-color: #f8fafc;
            color: var(--text-dark);
            overflow-x: hidden;
            min-height: 100vh;
            overscroll-behavior-y: none;
        }

        /* Access Badge */
        .access-badge {
            position: absolute;
            top: 1rem;
            right: 1rem;
            background: rgba(255, 255, 255, 0.9);
            color: var(--id-navy);
            font-weight: 800;
            font-size: 0.75rem;
            padding: 0.25rem 0.5rem;
            border-radius: 6px;
            z-index: 50;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            border: 1px solid rgba(0, 0, 0, 0.1);
            font-family: monospace;
        }

        /* --- BACKGROUND DECORATION --- */
        .bg-decoration {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -1;
            background:
                radial-gradient(circle at 15% 50%, rgba(222, 12, 26, 0.03) 0%, transparent 25%),
                radial-gradient(circle at 85% 30%, rgba(30, 41, 59, 0.05) 0%, transparent 25%);
        }

        /* --- CARD DECK MECHANICS (COMMON) --- */
        .card-bg-image {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            z-index: 0;
            transition: transform 0.6s ease;
            pointer-events: none;
        }

        .card-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(to bottom, rgba(0, 0, 0, 0) 0%, rgba(0, 0, 0, 0.6) 50%, rgba(0, 0, 0, 0.95) 100%);
            z-index: 1;
            pointer-events: none;
        }

        .icon-box {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(4px);
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        /* --- DESKTOP STYLES (> 768px) --- */
        @media (min-width: 768px) {
            .deck-container {
                perspective: 1200px;
                padding: 80px 0;
            }

            .card-item {
                transition: all 0.4s cubic-bezier(0.25, 0.8, 0.25, 1);
                transform-origin: bottom left;
                box-shadow: -5px 5px 15px rgba(0, 0, 0, 0.25);
                border-width: 4px;
                /* Bordure plus fine (était 8px) */
            }

            .card-item:nth-child(1) {
                z-index: 1;
                transform: rotate(-10deg) translateY(40px);
            }

            .card-item:nth-child(2) {
                z-index: 2;
                transform: rotate(-7deg) translateY(20px);
            }

            .card-item:nth-child(3) {
                z-index: 3;
                transform: rotate(-4deg) translateY(5px);
            }

            .card-item:nth-child(4) {
                z-index: 4;
                transform: rotate(-1deg) translateY(0px);
            }

            .card-item:nth-child(5) {
                z-index: 5;
                transform: rotate(2deg) translateY(0px);
            }

            .card-item:nth-child(6) {
                z-index: 6;
                transform: rotate(5deg) translateY(5px);
            }

            .card-item:nth-child(7) {
                z-index: 7;
                transform: rotate(8deg) translateY(20px);
            }

            .card-item:nth-child(8) {
                z-index: 8;
                transform: rotate(11deg) translateY(40px);
            }

            .card-item:nth-child(9) {
                z-index: 9;
                transform: rotate(14deg) translateY(60px);
            }

            .card-item:nth-child(10) {
                z-index: 10;
                transform: rotate(17deg) translateY(80px);
            }

            .deck-container:hover .card-item {
                margin-right: -60px;
            }

            .deck-container:hover .card-item:not(:hover) {
                filter: blur(2px) grayscale(0.4);
                opacity: 0.7;
                transform: scale(0.95) translateY(20px);
            }

            .card-item:hover {
                transform: translateY(-100px) scale(1.15) rotate(0deg) !important;
                z-index: 100 !important;
                box-shadow: 0 40px 70px -10px rgba(0, 0, 0, 0.5);
                margin-right: 40px;
                margin-left: 40px;
                filter: none !important;
                opacity: 1 !important;
                border-color: #fff;
            }

            .card-item:hover .card-bg-image {
                transform: scale(1.1);
            }
        }

        /* --- MOBILE STYLES (< 768px) --- */
        @media (max-width: 767px) {
            .deck-container {
                display: flex;
                flex-direction: column;
                align-items: center;
                padding-top: 20px;
                padding-bottom: 150px;
                perspective: 1000px;
            }

            .card-item {
                width: 90%;
                height: 200px;
                margin-top: -120px;
                transition: transform 0.3s cubic-bezier(0.34, 1.56, 0.64, 1), box-shadow 0.3s ease, opacity 0.3s ease;
                transform: scale(0.9) translateY(0) translateZ(-50px);
                opacity: 0.8;
                box-shadow: 0 -5px 20px rgba(0, 0, 0, 0.3);
                position: relative;
                touch-action: pan-y;
                border-width: 2px;
                /* Bordure plus fine (était 3px) */
            }

            .card-item:first-child {
                margin-top: 0;
            }

            .card-item.is-active {
                transform: scale(1.05) translateY(-10px) translateZ(0);
                opacity: 1;
                z-index: 50;
                box-shadow: 0 15px 35px rgba(0, 0, 0, 0.4);
                border-color: white;
            }

            .swipe-hint {
                position: absolute;
                top: 50%;
                left: 50%;
                transform: translate(-50%, -50%);
                color: white;
                font-size: 1.5rem;
                font-weight: 800;
                opacity: 0;
                pointer-events: none;
                z-index: 10;
                text-shadow: 0 2px 4px rgba(0, 0, 0, 0.5);
                transition: opacity 0.2s;
            }
        }

        /* --- LOGO INTERACTION --- */
        .logo-container {
            transition: transform 0.3s ease;
        }

        .logo-container:active {
            transform: scale(0.95);
        }

        /* Animations */
        @keyframes dealCards {
            from {
                opacity: 0;
                transform: translateY(100vh) rotate(0);
            }

            to {
                opacity: 1;
            }
        }

        .animate-deal {
            animation: dealCards 0.8s cubic-bezier(0.16, 1, 0.3, 1) backwards;
        }

        .delay-1 {
            animation-delay: 0.1s;
        }

        .delay-2 {
            animation-delay: 0.2s;
        }

        .delay-3 {
            animation-delay: 0.3s;
        }

        .delay-4 {
            animation-delay: 0.4s;
        }

        .delay-5 {
            animation-delay: 0.5s;
        }

        .delay-6 {
            animation-delay: 0.6s;
        }

        .delay-7 {
            animation-delay: 0.7s;
        }

        .delay-8 {
            animation-delay: 0.8s;
        }

        .delay-9 {
            animation-delay: 0.9s;
        }

        .delay-10 {
            animation-delay: 1.0s;
        }

        .delay-11 {
            animation-delay: 1.1s;
        }

        /* Guide de swipe sur mobile */
        .swipe-guide {
            display: none;
        }

        @media(max-width: 767px) {
            .swipe-guide {
                display: block;
                animation: fadeInOut 3s infinite;
            }
        }

        @keyframes fadeInOut {

            0%,
            100% {
                opacity: 0.3;
            }

            50% {
                opacity: 1;
            }
        }
    </style>
</head>

<body class="antialiased text-slate-800 flex flex-col justify-between min-h-screen overflow-hidden-x">
    <!-- GLOBAL NAVIGATION HEADER -->
    <nav
        class="fixed top-0 left-0 w-full bg-white/90 backdrop-blur-md border-b border-gray-100 z-[100] h-20 shadow-sm transition-all duration-300">
        <div class="h-full max-w-[1900px] mx-auto px-6 flex items-center justify-between">
            <!-- Brand / Logo -->
            <a href="../index.html" class="flex items-center gap-3 group">
                <img src="../logos/ID GROUP.png" alt="ID GROUP" class="h-10 w-auto object-contain">
                <div class="flex flex-col">
                    <span
                        class="font-black text-xl tracking-tighter text-slate-900 group-hover:text-[#de0c1a] transition-colors leading-none font-avenir">IDéoClic</span>
                    <span class="text-[9px] font-bold text-slate-400 uppercase tracking-[0.2em] leading-none mt-1">Boite
                        à
                        Outils</span>
                </div>
            </a>

            <!-- Right Side: User & Actions -->
            <div class="flex items-center gap-4 md:gap-8">
                <!-- User Profile (Hidden on very small screens) -->
                <div class="hidden md:flex flex-col items-end text-right">
                    <span class="text-sm font-bold text-slate-900 leading-none font-avenir">
                        <?php
                        echo ($civility === 'mr' ? 'M.' : ($civility === 'mrs' ? 'Mme' : '')) . ' ' . htmlspecialchars($firstName) . ' ' . htmlspecialchars($lastName);
                        ?>
                    </span>
                    <span class="text-[10px] text-slate-500 font-bold uppercase tracking-wider mt-1">
                        <?php echo htmlspecialchars($nom); ?>
                    </span>
                </div>

                <!-- Separator -->
                <div class="h-8 w-px bg-slate-200 hidden md:block"></div>

                <div class="flex items-center gap-2">
                    <!-- Debug Trigger -->
                    <button onclick="document.getElementById('debugModal').classList.toggle('hidden')"
                        class="p-2 rounded-full hover:bg-slate-100 text-slate-400 hover:text-[#de0c1a] transition-all"
                        title="Données de session">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4" />
                        </svg>
                    </button>

                    <!-- Logout Button -->
                    <a href="../selogger.html"
                        class="flex items-center justify-center px-5 py-2.5 bg-[#1b2230] hover:bg-[#de0c1a] text-white text-[10px] font-bold uppercase tracking-widest rounded-lg shadow-sm hover:shadow-md hover:-translate-y-0.5 transition-all">
                        Déconnexion
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- DEBUG MODAL (Hidden by default) -->
    <div id="debugModal"
        class="hidden fixed inset-0 z-[200] flex items-center justify-center bg-slate-900/50 backdrop-blur-sm p-4">
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-2xl max-h-[80vh] overflow-hidden flex flex-col">
            <div class="p-4 border-b border-slate-100 flex justify-between items-center bg-slate-50">
                <h3 class="font-bold text-slate-800 flex items-center gap-2">
                    <svg class="w-5 h-5 text-[#de0c1a]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4" />
                    </svg>
                    SESSION & POST DEBUGGER
                </h3>
                <button onclick="document.getElementById('debugModal').classList.add('hidden')"
                    class="p-2 hover:bg-slate-200 rounded-lg text-slate-500">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
            <div class="p-6 overflow-auto font-mono text-xs text-slate-600 space-y-4">
                <div>
                    <strong class="block text-[#de0c1a] mb-1">$_POST DATA (Incoming)</strong>
                    <div class="bg-slate-50 p-3 rounded border border-slate-200">
                        <?php echo !empty($_POST) ? '<pre>' . htmlspecialchars(print_r($_POST, true)) . '</pre>' : '<span class="italic text-slate-400">Aucune donnée POST reçue lors de ce chargement.</span>'; ?>
                    </div>
                </div>
                <div>
                    <strong class="block text-[#de0c1a] mb-1">$_SESSION DATA (Current State)</strong>
                    <div class="bg-slate-50 p-3 rounded border border-slate-200">
                        <pre><?php print_r($_SESSION); ?></pre>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="bg-decoration"></div>

    <!-- Main Content with padding for fixed header -->
    <main class="flex-grow flex flex-col justify-center py-4 pt-24 relative">

        <!-- Title Section (Simplified) -->
        <div class="text-center mb-10 animate-deal delay-1">
            <h1 class="text-3xl md:text-5xl font-black text-slate-900 tracking-tighter mb-2 font-avenir">
                Bienvenue dans votre <span
                    class="text-transparent bg-clip-text bg-gradient-to-r from-[#de0c1a] to-orange-500">Espace
                    IDéoClic</span>
            </h1>
            <p class="text-slate-500 font-medium">Sélectionnez une application pour commencer</p>
        </div>

        <!-- THE DECK CONTAINER -->
        <div class="deck-container w-full max-w-[1900px] mx-auto md:flex md:flex-row md:justify-center md:items-center md:-space-x-32 px-4 pb-10"
            id="deck">

            <!-- CARTE 1: Réclamation -->
            <a href="https://www.idgroup-france.com/bao/FicheReclamation.html" target="_blank"
                class="card-item animate-deal delay-2 group relative w-full md:w-80 h-32 md:h-[460px] bg-white rounded-3xl border-white flex flex-col overflow-hidden mb-4 md:mb-0">
                <div class="access-badge">REC</div>
                <img src="https://images.unsplash.com/photo-1534536281715-e28d76689b4d?auto=format&fit=crop&w=600&q=80"
                    alt="Téléphone et Service Client" class="card-bg-image">
                <div class="card-overlay"></div>
                <div class="swipe-hint">OUVRIR</div>

                <div class="relative z-10 p-5 h-full flex flex-col justify-end md:justify-between items-start">
                    <div
                        class="icon-box w-10 h-10 md:w-16 md:h-16 rounded-2xl text-[#de0c1a] flex items-center justify-center mb-2 md:mb-8 relative z-20 shadow-lg">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 md:h-8 md:w-8" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <div class="text-left relative z-20 text-white w-full">
                        <span
                            class="text-[10px] md:text-sm font-bold text-white/90 uppercase tracking-wider mb-2 block font-avenir">SAV</span>
                        <h2 class="text-2xl md:text-3xl font-bold leading-tight drop-shadow-md font-avenir">Fiche
                            Réclamation</h2>
                        <p class="text-sm md:text-base text-white/80 mt-1 md:mt-3 font-medium leading-snug">Signaler un
                            défaut ou un problème.</p>
                    </div>
                </div>
            </a>

            <!-- CARTE 2: Nouveau Client -->
            <a href="./NouveauClient.html" target="_blank"
                class="card-item animate-deal delay-3 group relative w-full md:w-80 h-32 md:h-[460px] bg-white rounded-3xl border-white flex flex-col overflow-hidden mb-4 md:mb-0">
                <div class="access-badge">NCL</div>
                <img src="https://images.unsplash.com/photo-1521791136064-7986c2920216?auto=format&fit=crop&w=600&q=80"
                    alt="Bienvenue Partenaire Handshake" class="card-bg-image">
                <div class="card-overlay"></div>
                <div class="swipe-hint">OUVRIR</div>

                <div class="relative z-10 p-5 h-full flex flex-col justify-end md:justify-between items-start">
                    <div
                        class="icon-box w-10 h-10 md:w-16 md:h-16 rounded-2xl text-[#de0c1a] flex items-center justify-center mb-2 md:mb-8 relative z-20 shadow-lg">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 md:h-8 md:w-8" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" />
                        </svg>
                    </div>
                    <div class="text-left relative z-20 text-white w-full">
                        <span
                            class="text-[10px] md:text-sm font-bold text-blue-300 uppercase tracking-wider mb-2 block font-avenir">ADMIN</span>
                        <h2 class="text-2xl md:text-3xl font-bold leading-tight drop-shadow-md font-avenir">Nouveau
                            Client</h2>
                        <p class="text-sm md:text-base text-white/80 mt-1 md:mt-3 font-medium leading-snug">Formulaire
                            d'enregistrement.</p>
                    </div>
                </div>
            </a>

            <!-- CARTE 3: IDTAP -->
            <a href="./idtap/IDTAP.html" target="_blank"
                class="card-item animate-deal delay-4 group relative w-full md:w-80 h-32 md:h-[460px] bg-white rounded-3xl border-white flex flex-col overflow-hidden mb-4 md:mb-0">
                <div class="access-badge">TAP</div>
                <img src="https://images.unsplash.com/photo-1516455590571-18256e5bb9ff?auto=format&fit=crop&w=600&q=80"
                    alt="Entrée Magasin Tapis" class="card-bg-image">
                <div class="card-overlay"></div>
                <div class="swipe-hint">OUVRIR</div>

                <div class="relative z-10 p-5 h-full flex flex-col justify-end md:justify-between items-start">
                    <div
                        class="icon-box w-10 h-10 md:w-16 md:h-16 rounded-2xl text-[#de0c1a] flex items-center justify-center mb-2 md:mb-8 relative z-20 shadow-lg">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 md:h-8 md:w-8" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                    </div>
                    <div class="text-left relative z-20 text-white w-full">
                        <span
                            class="text-[10px] md:text-sm font-bold text-orange-300 uppercase tracking-wider mb-2 block font-avenir">DESIGN</span>
                        <h2 class="text-2xl md:text-3xl font-bold leading-tight drop-shadow-md font-avenir">Tapis Perso
                        </h2>
                        <p class="text-sm md:text-base text-white/80 mt-1 md:mt-3 font-medium leading-snug">Création de
                            tapis sur mesure.</p>
                    </div>
                </div>
            </a>

            <!-- CARTE 4: Calepinage -->
            <a href="./idcal/index.html" target="_blank"
                class="card-item animate-deal delay-5 group relative w-full md:w-80 h-32 md:h-[460px] bg-white rounded-3xl border-white flex flex-col overflow-hidden mb-4 md:mb-0">
                <div class="access-badge">CAL</div>
                <img src="https://images.unsplash.com/photo-1504917595217-d4dc5ebe6122?auto=format&fit=crop&w=600&q=80"
                    alt="Rouleaux Tapis Technique Agricole" class="card-bg-image">
                <div class="card-overlay"></div>
                <div class="swipe-hint">OUVRIR</div>

                <div class="relative z-10 p-5 h-full flex flex-col justify-end md:justify-between items-start">
                    <div
                        class="icon-box w-10 h-10 md:w-16 md:h-16 rounded-2xl text-[#de0c1a] flex items-center justify-center mb-2 md:mb-8 relative z-20 shadow-lg">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 md:h-8 md:w-8" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                        </svg>
                    </div>
                    <div class="text-left relative z-20 text-white w-full">
                        <span
                            class="text-[10px] md:text-sm font-bold text-purple-300 uppercase tracking-wider mb-2 block font-avenir">TECHNIQUE</span>
                        <h2 class="text-2xl md:text-3xl font-bold leading-tight drop-shadow-md font-avenir">Calepinage
                        </h2>
                        <p class="text-sm md:text-base text-white/80 mt-1 md:mt-3 font-medium leading-snug">Calcul de
                            découpe et plans.</p>
                    </div>
                </div>
            </a>

            <!-- CARTE 5: Atelier PDF -->
            <a href="./PDF/index.html" target="_blank"
                class="card-item animate-deal delay-6 group relative w-full md:w-80 h-32 md:h-[460px] bg-white rounded-3xl border-white flex flex-col overflow-hidden mb-4 md:mb-0">
                <div class="access-badge">PDF</div>
                <img src="https://images.unsplash.com/photo-1568667256549-094345857637?auto=format&fit=crop&w=600&q=80"
                    alt="Documents PDF Papiers" class="card-bg-image">
                <div class="card-overlay"></div>
                <div class="swipe-hint">OUVRIR</div>

                <div class="relative z-10 p-5 h-full flex flex-col justify-end md:justify-between items-start">
                    <div
                        class="icon-box w-10 h-10 md:w-16 md:h-16 rounded-2xl text-[#de0c1a] flex items-center justify-center mb-2 md:mb-8 relative z-20 shadow-lg">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 md:h-8 md:w-8" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M8 7v8a2 2 0 002 2h6M8 7V5a2 2 0 012-2h4.586a1 1 0 01.707.293l4.414 4.414a1 1 0 01.293.707V15a2 2 0 01-2 2h-2M8 7H6a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2v-2" />
                        </svg>
                    </div>
                    <div class="text-left relative z-20 text-white w-full">
                        <span
                            class="text-[10px] md:text-sm font-bold text-red-300 uppercase tracking-wider mb-2 block font-avenir">OUTIL</span>
                        <h2 class="text-2xl md:text-3xl font-bold leading-tight drop-shadow-md font-avenir">Atelier PDF
                        </h2>
                        <p class="text-sm md:text-base text-white/80 mt-1 md:mt-3 font-medium leading-snug">Fusionner,
                            diviser vos PDF.</p>
                    </div>
                </div>
            </a>

            <!-- CARTE 6: Clic Mesure -->
            <a href="./MESURE/index.html" target="_blank"
                class="card-item animate-deal delay-7 group relative w-full md:w-80 h-32 md:h-[460px] bg-white rounded-3xl border-white flex flex-col overflow-hidden mb-4 md:mb-0">
                <div class="access-badge">MES</div>
                <img src="https://images.unsplash.com/photo-1600607686527-6fb886090705?auto=format&fit=crop&w=600&q=80"
                    alt="Fosse à Tapis Sol Vide" class="card-bg-image">
                <div class="card-overlay"></div>
                <div class="swipe-hint">OUVRIR</div>

                <div class="relative z-10 p-5 h-full flex flex-col justify-end md:justify-between items-start">
                    <div
                        class="icon-box w-10 h-10 md:w-16 md:h-16 rounded-2xl text-[#de0c1a] flex items-center justify-center mb-2 md:mb-8 relative z-20 shadow-lg">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 md:h-8 md:w-8" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z" />
                        </svg>
                    </div>
                    <div class="text-left relative z-20 text-white w-full">
                        <span
                            class="text-[10px] md:text-sm font-bold text-yellow-300 uppercase tracking-wider mb-2 block font-avenir">CHANTIER</span>
                        <h2 class="text-2xl md:text-3xl font-bold leading-tight drop-shadow-md font-avenir">Clic Mesure
                        </h2>
                        <p class="text-sm md:text-base text-white/80 mt-1 md:mt-3 font-medium leading-snug">Prise de
                            mesure par photo.</p>
                    </div>
                </div>
            </a>

            <!-- CARTE 7: Mon Deviseur -->
            <a href="./deviseur/index.php" target="_blank"
                class="card-item animate-deal delay-8 group relative w-full md:w-80 h-32 md:h-[460px] bg-white rounded-3xl border-white flex flex-col overflow-hidden mb-4 md:mb-0">
                <div class="access-badge">DEV</div>
                <img src="https://images.unsplash.com/photo-1554224155-6726b3ff858f?auto=format&fit=crop&w=600&q=80"
                    alt="Calculatrice Devis Finance" class="card-bg-image">
                <div class="card-overlay"></div>
                <div class="swipe-hint">OUVRIR</div>

                <div class="relative z-10 p-5 h-full flex flex-col justify-end md:justify-between items-start">
                    <div
                        class="icon-box w-10 h-10 md:w-16 md:h-16 rounded-2xl text-[#de0c1a] flex items-center justify-center mb-2 md:mb-8 relative z-20 shadow-lg">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 md:h-8 md:w-8" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                    </div>
                    <div class="text-left relative z-20 text-white w-full">
                        <span
                            class="text-[10px] md:text-sm font-bold text-emerald-300 uppercase tracking-wider mb-2 block font-avenir">FINANCE</span>
                        <h2 class="text-2xl md:text-3xl font-bold leading-tight drop-shadow-md font-avenir">Mon Deviseur
                        </h2>
                        <p class="text-sm md:text-base text-white/80 mt-1 md:mt-3 font-medium leading-snug">Devis en
                            ligne.</p>
                    </div>
                </div>
            </a>

            <!-- CARTE 8: Traducteur Technique -->
            <a href="./Trad/index.html" target="_blank"
                class="card-item animate-deal delay-9 group relative w-full md:w-80 h-32 md:h-[460px] bg-white rounded-3xl border-white flex flex-col overflow-hidden mb-4 md:mb-0">
                <div class="access-badge">TRD</div>
                <img src="https://images.unsplash.com/photo-1543165796-5426273eaab3?auto=format&fit=crop&w=600&q=80"
                    alt="Dictionnaire et Traduction" class="card-bg-image">
                <div class="card-overlay"></div>
                <div class="swipe-hint">OUVRIR</div>

                <div class="relative z-10 p-5 h-full flex flex-col justify-end md:justify-between items-start">
                    <div
                        class="icon-box w-10 h-10 md:w-16 md:h-16 rounded-2xl text-[#de0c1a] flex items-center justify-center mb-2 md:mb-8 relative z-20 shadow-lg">
                        <!-- Icone de traduction -->
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 md:h-8 md:w-8" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M3 5h12M9 3v2m1.048 9.5A18.022 18.022 0 016.412 9m6.088 9h7M11 21l5-10 5 10M12.751 5C11.783 10.77 8.07 15.61 3 18.129" />
                        </svg>
                    </div>
                    <div class="text-left relative z-20 text-white w-full">
                        <span
                            class="text-[10px] md:text-sm font-bold text-indigo-300 uppercase tracking-wider mb-2 block font-avenir">OUTIL</span>
                        <h2 class="text-2xl md:text-3xl font-bold leading-tight drop-shadow-md font-avenir">Traducteur
                            Technique</h2>
                        <p class="text-sm md:text-base text-white/80 mt-1 md:mt-3 font-medium leading-snug">Traduction
                            CSV multilingue.</p>
                    </div>
                </div>
            </a>

            <!-- CARTE 9: Chatbot (Lock) -->
            <div
                class="card-item animate-deal delay-10 group relative w-full md:w-80 h-32 md:h-[460px] bg-slate-100 rounded-3xl border-slate-200 flex flex-col overflow-hidden mb-4 md:mb-0 cursor-not-allowed opacity-90">
                <div class="access-badge">BOT</div>
                <img src="https://images.unsplash.com/photo-1590069261209-f8e9b8642343?auto=format&fit=crop&w=600&q=80"
                    alt="Chantier Construction" class="card-bg-image grayscale opacity-40">
                <div class="card-overlay bg-gradient-to-t from-slate-900 via-slate-500/50 to-transparent"></div>

                <div
                    class="relative z-10 p-5 h-full flex flex-col justify-end md:justify-between items-start transition-all">
                    <div
                        class="icon-box w-10 h-10 md:w-16 md:h-16 rounded-2xl text-slate-500 bg-white/80 flex items-center justify-center mb-2 md:mb-8 relative z-20 shadow-lg">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 md:h-8 md:w-8" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M19 11a7 7 0 01-7 7m0 0a7 7 0 01-7-7m7 7v4m0 0H8m4 0h4m-4-8a3 3 0 01-3-3V5a3 3 0 116 0v6a3 3 0 01-3 3z" />
                        </svg>
                    </div>
                    <div class="text-left relative z-20 text-white w-full">
                        <span
                            class="inline-block px-2 py-0.5 bg-slate-800/80 backdrop-blur text-white/80 rounded text-[10px] font-bold uppercase tracking-wide mb-2 border border-white/20 font-avenir">Bientôt</span>
                        <h2 class="text-2xl md:text-3xl font-bold text-white/80 leading-tight font-avenir">Assistant IA
                        </h2>
                        <p class="text-sm md:text-base text-white/50 mt-1 md:mt-3 hidden md:block">Chantier en cours.
                        </p>
                    </div>
                </div>
            </div>

            <!-- CARTE 10: Produit (Lock) -->
            <div
                class="card-item animate-deal delay-11 group relative w-full md:w-80 h-32 md:h-[460px] bg-slate-100 rounded-3xl border-slate-200 flex flex-col overflow-hidden mb-4 md:mb-0 cursor-not-allowed opacity-90">
                <div class="access-badge">PRD</div>
                <img src="https://images.unsplash.com/photo-1541888946425-d81bb19240f5?auto=format&fit=crop&w=600&q=80"
                    alt="Chantier Bâtiment" class="card-bg-image grayscale opacity-40">
                <div class="card-overlay bg-gradient-to-t from-slate-900 via-slate-500/50 to-transparent"></div>

                <div
                    class="relative z-10 p-5 h-full flex flex-col justify-end md:justify-between items-start transition-all">
                    <div
                        class="icon-box w-10 h-10 md:w-16 md:h-16 rounded-2xl text-slate-500 bg-white/80 flex items-center justify-center mb-2 md:mb-8 relative z-20 shadow-lg">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 md:h-8 md:w-8" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                        </svg>
                    </div>
                    <div class="text-left relative z-20 text-white w-full">
                        <span
                            class="inline-block px-2 py-0.5 bg-slate-800/80 backdrop-blur text-white/80 rounded text-[10px] font-bold uppercase tracking-wide mb-2 border border-white/20 font-avenir">Bientôt</span>
                        <h2 class="text-2xl md:text-3xl font-bold text-white/80 leading-tight font-avenir">Fiche Produit
                        </h2>
                        <p class="text-sm md:text-base text-white/50 mt-1 md:mt-3 hidden md:block">Chantier en cours.
                        </p>
                    </div>
                </div>
            </div>

        </div>

    </main>

    <div class="fixed bottom-4 right-4 text-xs text-slate-300 md:opacity-50 pointer-events-none hidden md:block">
        Use mouse to fan cards
    </div>

    <!-- JAVASCRIPT FOR MOBILE INTERACTIONS -->
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const isMobile = window.innerWidth < 768;
            const logo = document.getElementById('interactive-logo');

            // --- LOGO INTERACTION ---
            if (logo) {
                logo.addEventListener('click', () => {
                    // Animation "Pop"
                    logo.style.transform = 'scale(0.9)';
                    setTimeout(() => {
                        logo.style.transform = 'scale(1.1)';
                        setTimeout(() => logo.style.transform = 'scale(1)', 150);
                    }, 100);
                });
            }

            if (!isMobile) return;

            // --- MOBILE STACK LOGIC ---
            const cards = document.querySelectorAll('.card-item');

            // 1. SCROLL FOCUS LOGIC (Intersection Observer)
            // Cet observer détecte quelle carte est au "centre" de la zone visible
            const observerOptions = {
                root: null,
                rootMargin: '-40% 0px -40% 0px', // Zone active au centre de l'écran (20% height)
                threshold: 0.1
            };

            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('is-active');
                    } else {
                        entry.target.classList.remove('is-active');
                    }
                });
            }, observerOptions);

            cards.forEach(card => observer.observe(card));


            // 2. SWIPE LOGIC
            // Désactiver le lien au clic sur mobile, activer au swipe
            cards.forEach(card => {
                if (card.tagName !== 'A') return; // Ignorer les cartes non cliquables

                let startX = 0;
                let currentX = 0;
                let isDragging = false;
                const threshold = 100; // Pixels à parcourir pour valider

                const hint = card.querySelector('.swipe-hint');

                // Empêcher le clic par défaut sur mobile
                card.addEventListener('click', (e) => {
                    e.preventDefault();
                    // Feedback visuel "Non, il faut swiper"
                    card.style.transform = 'translateX(10px)';
                    setTimeout(() => {
                        card.style.transform = 'translateX(-10px)';
                        setTimeout(() => {
                            // Remettre le style géré par le CSS (is-active ou pas)
                            card.style.transform = '';
                        }, 100);
                    }, 100);
                });

                card.addEventListener('touchstart', (e) => {
                    startX = e.touches[0].clientX;
                    isDragging = true;
                    card.style.transition = 'none'; // Enlever transition pour fluidité immédiate
                });

                card.addEventListener('touchmove', (e) => {
                    if (!isDragging) return;
                    currentX = e.touches[0].clientX;
                    const diffX = currentX - startX;

                    // Ne bouger que si on swipe vraiment horizontalement
                    if (Math.abs(diffX) > 10) {
                        // Limiter le scroll vertical si on swipe horizontalement
                        if (e.cancelable) e.preventDefault();

                        card.style.transform = `translateX(${diffX}px) rotate(${diffX * 0.05}deg)`;

                        // Afficher hint
                        if (hint) {
                            hint.style.opacity = Math.min(Math.abs(diffX) / 100, 1);
                        }
                    }
                });

                card.addEventListener('touchend', (e) => {
                    isDragging = false;
                    const diffX = currentX - startX;

                    // Rétablir la transition
                    card.style.transition = 'transform 0.3s ease, opacity 0.3s ease';

                    if (Math.abs(diffX) > threshold) {
                        // SWIPE RÉUSSI !
                        // Animer la sortie
                        const direction = diffX > 0 ? 1 : -1;
                        card.style.transform = `translateX(${direction * 500}px) rotate(${direction * 20}deg)`;
                        card.style.opacity = '0';

                        // Rediriger
                        setTimeout(() => {
                            // FIX: Gestion correcte des liens relatifs et target="_blank"
                            const target = card.getAttribute('target');
                            const url = card.href; // Utilise la propriété absolue résolue par le navigateur

                            if (target === '_blank') {
                                window.open(url, '_blank');
                            } else {
                                window.location.href = url;
                            }
                        }, 300);
                    } else {
                        // ANNULATION (Retour à la position)
                        // On enlève le style inline pour que la classe CSS (is-active ou pas) reprenne le dessus
                        card.style.transform = '';
                        if (hint) hint.style.opacity = '0';
                    }
                });
            });
        });
    </script>

</body>

</html>