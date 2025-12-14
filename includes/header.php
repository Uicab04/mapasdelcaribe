<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title ?? 'mapas del caribe'; ?></title>
    
    <!-- Google Fonts: Inter for Professional Look -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;800&display=swap" rel="stylesheet">

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>
    
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                    },
                    colors: {
                        aqua: {
                            400: '#22d3ee',
                            500: '#06b6d4',
                            600: '#0891b2',
                            700: '#0e7490',
                        },
                        'aqua-water': {
                            50: '#ecfeff',
                            100: '#cffafe',
                            200: '#a5f3fc',
                            300: '#67e8f9',
                            400: '#22d3ee',
                            500: '#06b6d4',
                            600: '#0891b2',
                            700: '#0e7490',
                            800: '#155e75',
                            900: '#164e63',
                        },
                        blue: {
                            600: '#2563eb',
                            800: '#1e40af',
                            900: '#0f172a',
                        }
                    }
                }
            }
        }
    </script>
    
    <!-- Custom Carousel & Animations -->
    <style>
        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateX(100%);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        @keyframes slideOut {
            from {
                opacity: 1;
                transform: translateX(0);
            }
            to {
                opacity: 0;
                transform: translateX(-100%);
            }
        }

        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-20px); }
        }

        @keyframes pulse-glow {
            0%, 100% { box-shadow: 0 0 0 0 rgba(34, 211, 238, 0.7); }
            50% { box-shadow: 0 0 0 10px rgba(34, 211, 238, 0); }
        }

        @keyframes zoomEffect {
            0% { transform: scale(1); }
            100% { transform: scale(1.1); }
        }

        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .carousel-slide {
            animation: slideIn 0.8s ease-out;
        }

        .carousel-slide.exit {
            animation: slideOut 0.8s ease-out;
        }

        .float-animation {
            animation: float 3s ease-in-out infinite;
        }

        .pulse-glow {
            animation: pulse-glow 2s infinite;
        }

        .gradient-aqua-blue {
            background: linear-gradient(135deg, #06b6d4 0%, #0284c7 50%, #1e40af 100%);
        }

        .gradient-overlay {
            background: linear-gradient(180deg, rgba(0,0,0,0) 0%, rgba(0,0,0,0.3) 100%);
        }

        /* Agregado: overlay oscuro para mejor contraste de texto en carrusel */
        .gradient-overlay-dark {
            background: linear-gradient(180deg, rgba(0,0,0,0.2) 0%, rgba(0,0,0,0.6) 100%);
        }

        .card-shadow {
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.15), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
            transition: all 0.3s ease;
        }

        .card-shadow:hover {
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
            transform: translateY(-5px);
        }

        .mobile-button-shadow {
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1), 0 1px 3px rgba(0, 0, 0, 0.08);
        }

        .mobile-button-shadow:active {
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            transform: scale(0.98);
        }

        .animate-zoom {
            animation: zoomEffect 6s infinite alternate; /* Suave movimiento constante */
        }

        .animate-fade-up {
            animation: fadeInUp 0.8s ease-out forwards;
        }

        .gradient-aqua-blue-text {
            background: linear-gradient(to right, #22d3ee, #3b82f6);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        
        .gradient-aqua-blue-bg {
            background: linear-gradient(135deg, #06b6d4 0%, #1e40af 100%);
        }

        .glass-panel {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        /* Progress Bar Animation */
        @keyframes progress {
            0% { width: 0%; }
            100% { width: 100%; }
        }
        
        .progress-bar {
            height: 4px;
            background: linear-gradient(to right, #22d3ee, #3b82f6);
            animation: progress 3s linear infinite; /* Sincronizado con el slide */
        }

        /* Navbar scroll styles */
        .navbar-scrolled .navbar-bg {
            background: white !important;
            opacity: 1 !important;
        }

        .navbar-scrolled .navbar-link {
            color: #0e7490 !important;
        }

        .navbar-scrolled .navbar-link:hover {
            color: #06b6d4 !important;
        }

        .navbar-link {
            color: white;
        }

        /* Estilos para móvil - texto blanco */
        @media (max-width: 767px) {
            .navbar-link {
                color: white !important;
            }
            
            #navbar {
                background: linear-gradient(135deg, #06b6d4 0%, #0284c7 50%, #1e40af 100%) !important;
            }
            
            #navbar .navbar-bg {
                opacity: 1 !important;
            }
        }

        /* Animación para carrusel de logos */
        @keyframes scroll {
            0% { transform: translateX(0); }
            100% { transform: translateX(-50%); }
        }

        .animate-scroll {
            animation: scroll 30s linear infinite;
        }

        .animate-scroll:hover {
            animation-play-state: paused;
        }

        /* Estilos para menú desplegable de usuario */
        .user-menu-dropdown {
            z-index: 9999 !important;
            display: none;
            opacity: 0;
            transform: translateY(-10px);
            transition: opacity 0.2s ease, transform 0.2s ease;
        }

        .user-menu-dropdown.show {
            display: block !important;
            opacity: 1;
            transform: translateY(0);
        }

        .user-menu-group {
            position: relative;
        }

        #user-menu-btn {
            min-width: 48px;
            min-height: 48px;
        }

        .user-menu-dropdown a {
            color: #1e293b !important;
        }

        .user-menu-dropdown a:hover {
            color: #0891b2 !important;
        }

        /* Estilos para menú móvil - asegurar que funcione correctamente */
        @media (max-width: 767px) {
            #navbar {
                position: fixed !important;
            }
            
            #mobile-menu {
                position: absolute !important;
                top: 100% !important;
                left: 0 !important;
                width: 100% !important;
                z-index: 9999 !important;
                display: none;
            }
            
            #mobile-menu:not(.hidden) {
                display: block !important;
            }
        }

        /* Estilos para fondo blanco en todas las resoluciones para imágenes del slider */
        .hero-slide-bg {
            background-color: #ffffff !important;
            background: #ffffff !important;
        }
        
        .hero-slide-img {
            background-color: #ffffff !important;
            background: #ffffff !important;
        }
        
        .hero-slide {
            background-color: #ffffff !important;
            background: #ffffff !important;
        }
        
        #hero-slider {
            background-color: #ffffff !important;
        }
        
        /* Estilo específico para imágenes que contengan "luis" en el src */
        img[src*="luis"] {
            background-color: #ffffff !important;
            background: #ffffff !important;
        }
        
        /* Estilos específicos para móvil */
        @media (max-width: 767px) {
            .hero-slide-bg {
                background-color: #ffffff !important;
                background: #ffffff !important;
            }
            
            .hero-slide-img {
                background-color: #ffffff !important;
                background: #ffffff !important;
            }
            
            .hero-slide {
                background-color: #ffffff !important;
                background: #ffffff !important;
            }
            
            #hero-slider {
                background-color: #ffffff !important;
            }
            
            /* Asegurar fondo blanco específicamente para resoluciones pequeñas como 479px */
            @media (max-width: 479px) {
                .hero-slide-bg,
                .hero-slide-img,
                .hero-slide {
                    background-color: #ffffff !important;
                    background: #ffffff !important;
                }
                
                #hero-slider {
                    background-color: #ffffff !important;
                }
            }
        }
    </style>
</head>
<body class="min-h-screen bg-slate-50 flex flex-col font-sans text-slate-900">

<!-- Barra de Navegación Flotante (Glassmorphism) -->
<nav class="fixed w-full z-50 top-0 transition-all duration-300" id="navbar">
    <!-- Usar el mismo degradado del footer en el header -->
    <div class="absolute inset-0 gradient-aqua-blue backdrop-blur-md border-b border-white/10 shadow-lg navbar-bg" style="opacity:0.96"></div>
    
    <div class="container mx-auto px-4 py-4 relative z-10 flex items-center justify-between">
        <!-- Logo grande a la izquierda -->
        <a href="index.php?page=home" class="z-30 group flex-shrink-0">
            <div class="w-40 h-16 sm:w-48 sm:h-18 md:w-56 md:h-20 lg:w-80 lg:h-32 xl:w-96 xl:h-36 rounded-xl overflow-hidden flex items-center justify-center shadow-2xl shadow-cyan-500/40 transition transform group-hover:scale-105 bg-white/5">
                <img src="img/logo/mapascaribe.png" alt="mapas del caribe" class="w-full h-full object-cover md:object-contain" title="mapas del caribe">
            </div>
        </a>

        <!-- Menú Escritorio -->
        <div class="hidden md:flex items-center gap-8 navbar-menu">
            <a href="index.php?page=home" class="text-sm font-semibold navbar-link hover:text-cyan-400 transition tracking-wide">INICIO</a>
            <a href="index.php?page=shop" class="text-sm font-semibold navbar-link hover:text-cyan-400 transition tracking-wide">TIENDA</a>
            <a href="index.php?page=b2b" class="text-sm font-semibold navbar-link hover:text-cyan-400 transition tracking-wide">EMPRESAS</a>
            <a href="index.php?page=blog" class="text-sm font-semibold navbar-link hover:text-cyan-400 transition tracking-wide">BLOG</a>
            <a href="index.php?page=about" class="text-sm font-semibold navbar-link hover:text-cyan-400 transition tracking-wide">QUIÉNES SOMOS</a>
            <a href="index.php?page=contact" class="text-sm font-semibold navbar-link hover:text-cyan-400 transition tracking-wide">CONTACTO</a>
            
            <!-- Botón WhatsApp -->
            <a href="https://wa.me/529984072107" target="_blank" class="bg-green-500 hover:bg-green-600 text-white px-3 py-2 sm:px-4 rounded-full text-xs sm:text-sm font-bold transition flex items-center gap-1 sm:gap-2 shadow-lg">
                <i data-lucide="message-circle" class="w-3 h-3 sm:w-4 sm:h-4"></i>
                <span class="hidden sm:inline">WhatsApp</span>
            </a>
            
            <!-- Carrito -->
            <a href="index.php?page=cart" class="relative navbar-link hover:text-cyan-400 transition p-2">
                <i data-lucide="shopping-bag" class="w-5 h-5"></i>
                <?php if(isset($_SESSION['cart']) && count($_SESSION['cart']) > 0): ?>
                    <span class="absolute -top-1 -right-1 bg-cyan-500 text-white text-[10px] font-bold rounded-full w-4 h-4 flex items-center justify-center shadow-lg">
                        <?php echo count($_SESSION['cart']); ?>
                    </span>
                <?php endif; ?>
            </a>

            <!-- Menú Usuario -->
            <?php if (isset($_SESSION['user_id'])): ?>
                <div class="relative z-50 user-menu-group">
                    <button id="user-menu-btn" class="flex items-center gap-2 navbar-link hover:text-cyan-400 transition cursor-pointer p-2 -mr-2" type="button" onclick="toggleUserMenu(event)">
                        <div class="w-10 h-10 rounded-full border-2 border-cyan-500/50 bg-slate-800 flex items-center justify-center text-sm font-bold text-cyan-400">
                            <?php echo substr($_SESSION['user_name'] ?? 'U', 0, 1); ?>
                        </div>
                        <i data-lucide="chevron-down" class="w-4 h-4" id="user-menu-chevron"></i>
                    </button>
                    <!-- Dropdown -->
                    <div id="user-menu-dropdown" class="absolute right-0 mt-2 w-56 bg-white rounded-xl shadow-2xl border border-slate-200 overflow-hidden transform origin-top-right transition-all duration-200 user-menu-dropdown">
                        <div class="px-5 py-4 border-b border-slate-200 bg-gradient-to-r from-cyan-500 to-blue-600">
                            <p class="text-sm font-bold text-white truncate"><?php echo $_SESSION['user_name'] ?? 'Usuario'; ?></p>
                            <p class="text-xs text-white/80 truncate"><?php echo $_SESSION['user_email'] ?? ''; ?></p>
                        </div>
                        <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
                            <a href="index.php?page=admin" class="block px-5 py-3 text-sm text-slate-700 hover:bg-cyan-50 hover:text-cyan-600 transition flex items-center gap-2 font-medium">
                                <i data-lucide="layout-dashboard" class="w-4 h-4"></i> Panel Admin
                            </a>
                        <?php endif; ?>
                        <a href="index.php?page=profile" class="block px-5 py-3 text-sm text-slate-700 hover:bg-cyan-50 hover:text-cyan-600 transition flex items-center gap-2 font-medium">
                            <i data-lucide="user" class="w-4 h-4"></i> Mi Perfil
                        </a>
                        <a href="logout.php" class="block px-5 py-3 text-sm text-red-600 hover:bg-red-50 hover:text-red-700 transition flex items-center gap-2 font-medium">
                            <i data-lucide="log-out" class="w-4 h-4"></i> Cerrar Sesión
                        </a>
                    </div>
                </div>
            <?php else: ?>
                <a href="index.php?page=login" class="bg-white/10 hover:bg-white/20 border border-white/20 navbar-link px-5 py-2 rounded-full text-sm font-bold transition flex items-center gap-2 backdrop-blur-sm">
                    <i data-lucide="user" class="w-4 h-4"></i>
                    <span>Acceder</span>
                </a>
            <?php endif; ?>
        </div>
        
        <!-- Botón Menú Móvil -->
        <button id="mobile-menu-btn" class="md:hidden bg-white text-cyan-600 hover:bg-cyan-50 p-3 rounded-lg transition z-[10000] relative flex items-center justify-center shadow-xl border-2 border-white/50 min-w-[48px] min-h-[48px]" type="button" onclick="toggleMobileMenu(event)" aria-label="Menú">
            <i data-lucide="menu" class="w-7 h-7" id="menu-icon"></i>
        </button>
    </div>
    
    <!-- Menú Móvil -->
    <div id="mobile-menu" class="hidden md:hidden gradient-aqua-blue border-t border-white/20 shadow-lg absolute top-full left-0 w-full z-[9999]">
        <div class="px-4 py-4 space-y-2">
            <a href="index.php?page=home" class="block py-3 px-4 text-white hover:bg-white/20 rounded-lg transition font-semibold">Inicio</a>
            <a href="index.php?page=shop" class="block py-3 px-4 text-white hover:bg-white/20 rounded-lg transition font-semibold">Tienda</a>
            <a href="index.php?page=b2b" class="block py-3 px-4 text-white hover:bg-white/20 rounded-lg transition font-semibold">B2B</a>
            <a href="index.php?page=blog" class="block py-3 px-4 text-white hover:bg-white/20 rounded-lg transition font-semibold">Blog</a>
            <a href="index.php?page=about" class="block py-3 px-4 text-white hover:bg-white/20 rounded-lg transition font-semibold">Quiénes Somos</a>
            <a href="index.php?page=contact" class="block py-3 px-4 text-white hover:bg-white/20 rounded-lg transition font-semibold">Contacto</a>
            <a href="https://wa.me/529984072107" target="_blank" class="block py-3 px-4 bg-green-500 text-white rounded-lg font-bold text-center hover:bg-green-600 transition">
                <i data-lucide="message-circle" class="w-4 h-4 inline mr-2"></i>
                WhatsApp
            </a>
            <?php if (isset($_SESSION['user_id'])): ?>
                <a href="index.php?page=profile" class="block py-3 px-4 text-white hover:bg-white/20 rounded-lg transition font-semibold">Mi Perfil</a>
                <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
                    <a href="index.php?page=admin" class="block py-3 px-4 text-white hover:bg-white/20 rounded-lg transition font-semibold">Panel Admin</a>
                <?php endif; ?>
                <a href="logout.php" class="block py-3 px-4 text-white hover:bg-red-500/30 rounded-lg transition font-semibold">Cerrar Sesión</a>
            <?php else: ?>
                <a href="index.php?page=login" class="block py-3 px-4 bg-white text-blue-600 rounded-lg font-bold text-center hover:bg-cyan-100 transition shadow-lg">Iniciar Sesión</a>
            <?php endif; ?>
        </div>
    </div>
</nav>

<script>
    // Navbar scroll effect - fondo blanco al hacer scroll
    window.addEventListener('scroll', function() {
        const navbar = document.getElementById('navbar');
        if (window.scrollY > 50) {
            navbar.classList.add('navbar-scrolled');
        } else {
            navbar.classList.remove('navbar-scrolled');
        }
    });

    // Función para toggle del menú móvil
    function toggleMobileMenu(event) {
        if (event) {
            event.preventDefault();
            event.stopPropagation();
        }
        const mobileMenu = document.getElementById('mobile-menu');
        const menuIcon = document.getElementById('menu-icon');
        
        if (mobileMenu) {
            const isHidden = mobileMenu.classList.contains('hidden');
            
            if (isHidden) {
                mobileMenu.classList.remove('hidden');
                mobileMenu.style.display = 'block';
                mobileMenu.style.visibility = 'visible';
                if (menuIcon) {
                    menuIcon.setAttribute('data-lucide', 'x');
                    if (typeof lucide !== 'undefined') {
                        lucide.createIcons();
                    }
                }
            } else {
                mobileMenu.classList.add('hidden');
                mobileMenu.style.display = 'none';
                mobileMenu.style.visibility = 'hidden';
                if (menuIcon) {
                    menuIcon.setAttribute('data-lucide', 'menu');
                    if (typeof lucide !== 'undefined') {
                        lucide.createIcons();
                    }
                }
            }
        }
    }
    
    // Agregar event listeners al botón del menú móvil (click y touch)
    document.addEventListener('DOMContentLoaded', function() {
        const mobileMenuBtn = document.getElementById('mobile-menu-btn');
        if (mobileMenuBtn) {
            // Agregar múltiples event listeners para asegurar compatibilidad
            mobileMenuBtn.addEventListener('click', toggleMobileMenu);
            mobileMenuBtn.addEventListener('touchend', function(e) {
                e.preventDefault();
                toggleMobileMenu(e);
            });
        }
    });

    // Función para toggle del menú de usuario
    function toggleUserMenu(event) {
        event.stopPropagation();
        const userMenu = document.getElementById('user-menu-dropdown');
        const chevron = document.getElementById('user-menu-chevron');
        
        if (userMenu) {
            userMenu.classList.toggle('show');
            
            // Rotar chevron
            if (chevron) {
                if (userMenu.classList.contains('show')) {
                    chevron.style.transform = 'rotate(180deg)';
                } else {
                    chevron.style.transform = 'rotate(0deg)';
                }
                chevron.style.transition = 'transform 0.2s ease';
            }
            
            // Re-inicializar iconos Lucide cuando se abre el menú
            if (typeof lucide !== 'undefined' && userMenu.classList.contains('show')) {
                setTimeout(() => {
                    lucide.createIcons();
                }, 10);
            }
        }
    }

    // Cerrar menú móvil al hacer clic fuera
    document.addEventListener('click', function(event) {
        const mobileMenu = document.getElementById('mobile-menu');
        const mobileMenuBtn = document.getElementById('mobile-menu-btn');
        const userMenu = document.getElementById('user-menu-dropdown');
        const userMenuBtn = document.getElementById('user-menu-btn');
        
        // Cerrar menú móvil
        if (mobileMenu && mobileMenuBtn && !mobileMenu.contains(event.target) && !mobileMenuBtn.contains(event.target)) {
            if (!mobileMenu.classList.contains('hidden')) {
                mobileMenu.classList.add('hidden');
                const menuIcon = document.getElementById('menu-icon');
                if (menuIcon) {
                    menuIcon.setAttribute('data-lucide', 'menu');
                    if (typeof lucide !== 'undefined') {
                        lucide.createIcons();
                    }
                }
            }
        }
        
        // Cerrar menú de usuario
        if (userMenu && userMenuBtn && !userMenu.contains(event.target) && !userMenuBtn.contains(event.target)) {
            if (userMenu.classList.contains('show')) {
                userMenu.classList.remove('show');
                const chevron = document.getElementById('user-menu-chevron');
                if (chevron) {
                    chevron.style.transform = 'rotate(0deg)';
                }
            }
        }
    });

    // Inicializar iconos Lucide al cargar
    document.addEventListener('DOMContentLoaded', function() {
        if (typeof lucide !== 'undefined') {
            lucide.createIcons();
        }
    });
</script>

<main class="flex-1">

</main>
</body>
</html>
