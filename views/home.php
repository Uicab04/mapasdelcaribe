<div class="min-h-screen bg-white relative overflow-hidden">
    
    <!-- SUPER HERO SLIDER (Full Screen) -->
    <section class="relative h-screen w-full overflow-hidden bg-white" style="background-color: #ffffff !important;">
        
        <!-- Slider Container -->
        <div id="hero-slider" class="absolute inset-0 w-full h-full" style="background-color: #ffffff !important;">
            <?php
            // CONFIGURACIÓN: Si quieres forzar un orden/nombres específicos, define aquí $slidesManual
            // Ejemplo:
            // $slidesManual = [
            //   ['file' => 'sunset-poster.jpg', 'title' => 'Atardecer'],
            //   ['file' => '1000083173.jpg', 'title' => 'Playa Central'],
            // ];

            $slides = [];
            // SIEMPRE usar imágenes de slide-tours (forzar)
            $slideToursFiles = ['1.jpeg', '2.jpeg', '3.jpeg'];
            $baseDir = dirname(__DIR__);
            $slideToursDir = $baseDir . DIRECTORY_SEPARATOR . 'img' . DIRECTORY_SEPARATOR . 'slide-tours';
            
            // Verificar si la carpeta existe
            if (is_dir($slideToursDir)) {
                foreach ($slideToursFiles as $f) {
                    $fullPath = $slideToursDir . DIRECTORY_SEPARATOR . $f;
                    if (file_exists($fullPath)) {
                        // Derivar título legible desde el nombre del archivo
                        $name = pathinfo($f, PATHINFO_FILENAME);
                        $title = ucwords(str_replace(['-','_'], ' ', $name));
                        $slides[] = ['file' => 'slide-tours/' . $f, 'title' => $title];
                    }
                }
            }
            
            // Si hay configuración manual, usarla (pero solo si no hay slides de slide-tours)
            if (empty($slides) && isset($slidesManual) && is_array($slidesManual) && count($slidesManual) > 0) {
                foreach ($slidesManual as $s) {
                    if (!isset($s['file'])) continue;
                    $slides[] = [
                        'file' => $s['file'],
                        'title' => $s['title'] ?? pathinfo($s['file'], PATHINFO_FILENAME)
                    ];
                }
            }

            if (empty($slides)):
                // Fallback: slide remoto si no hay imágenes locales
            ?>
                <div class="hero-slide absolute inset-0 opacity-0 transition-all duration-1000 ease-in-out transform scale-105">
                    <div class="absolute inset-0 bg-cover bg-center animate-zoom" style="background-image: url('https://images.unsplash.com/photo-1511632765486-a01980e01a18?w=1600&h=900&fit=crop');"></div>
                    <div class="absolute inset-0 bg-gradient-to-t from-slate-950 via-slate-900/60 to-slate-900/30"></div>
                    <div class="relative z-10 container mx-auto px-4 h-full flex items-center justify-center text-center">
                        <div class="max-w-4xl">
                            <span class="inline-block py-1 px-3 rounded-full bg-cyan-500/20 border border-cyan-500/50 text-cyan-300 text-sm font-bold mb-6 tracking-widest uppercase backdrop-blur-md animate-fade-up">Destino Premium</span>
                            <h1 class="text-6xl md:text-8xl font-black text-white mb-6 tracking-tight leading-tight animate-fade-up" style="animation-delay: 0.1s">CANCÚN <span class="gradient-aqua-blue-text">VIBRANTE</span></h1>
                        </div>
                    </div>
                </div>
            <?php else: ?>
                <?php foreach ($slides as $idx => $s):
                    $imgFile = $s['file'];
                    $title = $s['title'] ?? pathinfo($imgFile, PATHINFO_FILENAME);
                ?>
                    <div class="hero-slide absolute inset-0 opacity-0 transition-all duration-1000 ease-in-out transform scale-105 bg-white" style="background-color: #ffffff !important;">
                        <!-- Mostrar la imagen entera en su tamaño real centrada -->
                        <div class="absolute inset-0 flex items-center justify-center bg-white hero-slide-bg" style="background-color: #ffffff !important; background: #ffffff !important;">
                            <img src="<?php echo htmlspecialchars('img/' . $imgFile); ?>" alt="<?php echo htmlspecialchars($title); ?>"
                                class="animate-zoom hero-slide-img" style="display:block; width:auto; height:auto; max-width:100%; max-height:100vh; object-fit:contain; background-color: #ffffff !important; background: #ffffff !important;" 
                                onerror="console.error('Error cargando imagen: <?php echo htmlspecialchars('img/' . $imgFile); ?>');" />
                        </div>
                        <div class="absolute inset-0 bg-gradient-to-t from-white/20 via-white/10 to-transparent" style="pointer-events: none; background: transparent !important;"></div>
                        <div class="relative z-10 container mx-auto px-4 h-full flex items-center justify-center text-center">
                            <div class="max-w-4xl">
                                <span class="inline-block py-1 px-2 sm:px-3 rounded-full bg-cyan-500/20 border border-cyan-500/50 text-cyan-600 text-xs sm:text-sm font-bold mb-3 sm:mb-4 md:mb-6 tracking-widest uppercase backdrop-blur-md animate-fade-up">Destino</span>
                                <h1 class="text-2xl sm:text-3xl md:text-5xl lg:text-7xl xl:text-8xl font-black text-slate-900 mb-3 sm:mb-4 md:mb-6 tracking-tight leading-tight animate-fade-up px-2 sm:px-4" style="animation-delay: 0.1s"><?php echo htmlspecialchars($title); ?></h1>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>

        </div>

        <!-- Overlay Elements (Fixed on Top of Slider) -->
        <div class="absolute bottom-0 left-0 w-full z-30">
            <!-- Progress Bar -->
            <div class="w-full h-1 bg-slate-800">
                <div id="slide-progress" class="h-full bg-gradient-to-r from-cyan-400 to-blue-600 w-0 transition-all duration-[3000ms] ease-linear"></div>
            </div>

            <!-- Thumbnails / Controls -->
            <div class="container mx-auto px-4 pb-6 sm:pb-12 pt-4 sm:pt-8 flex flex-col md:flex-row items-center justify-between gap-4 sm:gap-6">
                
                <!-- Active Slide Info (Left) -->
                <div class="hidden md:flex items-center gap-4">
                    <div class="text-5xl font-black text-slate-900/20" id="slide-number">01</div>
                    <div class="h-12 w-[1px] bg-slate-900/20"></div>
                    <div class="text-sm text-slate-600 uppercase tracking-widest font-semibold">
                        Explorando<br>El Caribe
                    </div>
                </div>

                <!-- CTA Button (Center) -->
                <div class="flex flex-col sm:flex-row gap-2 sm:gap-4 w-full sm:w-auto">
                    <a href="index.php?page=shop" class="group relative px-4 sm:px-6 md:px-8 py-3 sm:py-4 bg-slate-900 text-white font-bold rounded-full overflow-hidden transition-transform hover:scale-105 shadow-lg text-sm sm:text-base text-center">
                        <div class="absolute inset-0 bg-gradient-to-r from-cyan-400 to-blue-500 opacity-0 group-hover:opacity-10 transition-opacity"></div>
                        <span class="relative flex items-center justify-center gap-2">
                            Ver Catálogo
                            <i data-lucide="arrow-right" class="w-4 h-4 sm:w-5 sm:h-5"></i>
                        </span>
                    </a>
                    <a href="index.php?page=b2b#contact-form" class="px-4 sm:px-6 md:px-8 py-3 sm:py-4 border-2 border-slate-900 text-slate-900 font-bold rounded-full hover:bg-slate-900 hover:text-white transition flex items-center justify-center gap-2 text-sm sm:text-base">
                        Cotizar Pedido
                    </a>
                </div>

                <!-- Dots (Right) -->
                <div class="flex gap-2 sm:gap-3">
                    <?php 
                    // Generar dots basándose en el número real de slides
                    $totalSlidesCount = !empty($slides) ? count($slides) : 1;
                    for ($i = 0; $i < $totalSlidesCount; $i++): 
                    ?>
                        <button class="w-2 h-2 sm:w-3 sm:h-3 rounded-full bg-slate-400 hover:bg-cyan-600 transition-colors dot-btn" onclick="manualSlide(<?php echo $i; ?>)"></button>
                    <?php endfor; ?>
                </div>
            </div>
        </div>

    </section>

    <!-- Features Strip -->
    <section class="bg-slate-900 border-t border-white/5 py-8 sm:py-12 relative z-20">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-4 sm:gap-6 md:gap-8">
                <div class="flex items-center gap-4 p-4 rounded-2xl hover:bg-white/5 transition border border-transparent hover:border-white/10">
                    <div class="w-12 h-12 rounded-full bg-cyan-500/20 flex items-center justify-center text-cyan-400">
                        <i data-lucide="printer" class="w-6 h-6"></i>
                    </div>
                    <div>
                        <h3 class="text-white font-bold">Impresión HD</h3>
                        <p class="text-sm text-slate-400">Calidad de museo 300DPI</p>
                    </div>
                </div>
                <div class="flex items-center gap-4 p-4 rounded-2xl hover:bg-white/5 transition border border-transparent hover:border-white/10">
                    <div class="w-12 h-12 rounded-full bg-blue-500/20 flex items-center justify-center text-blue-400">
                        <i data-lucide="truck" class="w-6 h-6"></i>
                    </div>
                    <div>
                        <h3 class="text-white font-bold">Envío</h3>
                        <p class="text-sm text-slate-400">Entrega asegurada y rápida</p>
                    </div>
                </div>
                <div class="flex items-center gap-4 p-4 rounded-2xl hover:bg-white/5 transition border border-transparent hover:border-white/10">
                    <div class="w-12 h-12 rounded-full bg-teal-500/20 flex items-center justify-center text-teal-400">
                        <i data-lucide="shield-check" class="w-6 h-6"></i>
                    </div>
                    <div>
                        <h3 class="text-white font-bold">Garantía Total</h3>
                        <p class="text-sm text-slate-400">Satisfacción al 100%</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Carrusel de Logos (Publicidad) -->
    <section class="bg-white py-8 sm:py-12 md:py-16 relative z-20">
        <div class="container mx-auto px-4">
            <h2 class="text-2xl sm:text-3xl md:text-4xl font-bold text-center text-slate-900 mb-6 sm:mb-8 md:mb-12">
                Nuestros <span class="gradient-aqua-blue-text">Socios</span>
            </h2>
            <div class="relative overflow-hidden">
                <div id="logos-carousel" class="flex gap-4 sm:gap-6 md:gap-8 animate-scroll">
                    <!-- Logos se duplican para efecto infinito -->
                    <?php
                    $logos = [
                        ['name' => 'Hotel 1', 'logo' => 'img/logo/mapascaribe.png'],
                        ['name' => 'Hotel 2', 'logo' => 'img/logo/mapascaribe.png'],
                        ['name' => 'Hotel 3', 'logo' => 'img/logo/mapascaribe.png'],
                        ['name' => 'Hotel 4', 'logo' => 'img/logo/mapascaribe.png'],
                        ['name' => 'Hotel 5', 'logo' => 'img/logo/mapascaribe.png'],
                    ];
                    // Duplicar logos para efecto infinito
                    $logos = array_merge($logos, $logos);
                    foreach ($logos as $logo):
                    ?>
                    <div class="flex-shrink-0 w-32 h-20 sm:w-40 sm:h-28 md:w-48 md:h-32 bg-slate-50 rounded-lg sm:rounded-xl p-3 sm:p-4 md:p-6 flex items-center justify-center border border-slate-200 hover:shadow-lg transition">
                        <img src="<?php echo htmlspecialchars($logo['logo']); ?>" alt="<?php echo htmlspecialchars($logo['name']); ?>" 
                             class="max-w-full max-h-full object-contain opacity-60 hover:opacity-100 transition">
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </section>

    <!-- Sección de Publicaciones (Lista) -->
    <section class="bg-gradient-to-br from-cyan-50 to-blue-50 py-10 sm:py-16 md:py-20 relative z-20">
        <div class="container mx-auto px-4">
            <h2 class="text-2xl sm:text-3xl md:text-4xl font-bold text-center text-slate-900 mb-6 sm:mb-8 md:mb-12">
                Últimas <span class="gradient-aqua-blue-text">Publicaciones</span>
            </h2>
            <div class="max-w-4xl mx-auto space-y-6 sm:space-y-8">
                <?php
                // Orden específico: rivieramaya, zonahotelera, cancunciudad
                $publications = [
                    [
                        'title' => 'Guía de Riviera Maya',
                        'description' => 'Descubre los mejores destinos y atracciones de Riviera Maya con nuestra guía completa.',
                        'image' => 'img/maxiguias/rivieramaya.jpeg',
                        'date' => '2024-01-15'
                    ],
                    [
                        'title' => 'Zona Hotelera',
                        'description' => 'Explora la zona hotelera con nuestro mapa detallado de hoteles, restaurantes y atracciones.',
                        'image' => 'img/maxiguias/zonahotelera.jpeg',
                        'date' => '2024-01-10'
                    ],
                    [
                        'title' => 'Cancún Ciudad',
                        'description' => 'Conoce Cancún ciudad con nuestro mapa completo de calles, lugares de interés y servicios.',
                        'image' => 'img/maxiguias/cancunciudad.jpeg',
                        'date' => '2024-01-05'
                    ]
                ];
                foreach ($publications as $pub):
                ?>
                <div class="bg-white rounded-xl sm:rounded-2xl overflow-hidden shadow-lg card-shadow hover:shadow-xl transition-all duration-300">
                    <div class="flex flex-col md:flex-row">
                        <div class="md:w-1/3 h-48 sm:h-56 md:h-auto overflow-hidden">
                            <img src="<?php echo htmlspecialchars($pub['image']); ?>" 
                                 alt="<?php echo htmlspecialchars($pub['title']); ?>" 
                                 class="w-full h-full object-cover hover:scale-110 transition-transform duration-500">
                        </div>
                        <div class="md:w-2/3 p-4 sm:p-6 flex flex-col justify-center">
                            <span class="text-xs sm:text-sm text-slate-500"><?php echo date('d M Y', strtotime($pub['date'])); ?></span>
                            <h3 class="text-xl sm:text-2xl md:text-3xl font-bold text-slate-900 mt-2 mb-3"><?php echo htmlspecialchars($pub['title']); ?></h3>
                            <p class="text-sm sm:text-base text-slate-600 mb-4"><?php echo htmlspecialchars($pub['description']); ?></p>
                            <a href="index.php?page=blog" class="text-cyan-600 font-semibold hover:text-cyan-700 transition flex items-center gap-2 text-sm sm:text-base w-fit">
                                Leer más
                                <i data-lucide="arrow-right" class="w-3 h-3 sm:w-4 sm:h-4"></i>
                            </a>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

</div>

<script>
    const slides = document.querySelectorAll('.hero-slide');
    const dots = document.querySelectorAll('.dot-btn');
    const progressBar = document.getElementById('slide-progress');
    const slideNumber = document.getElementById('slide-number');
    
    let currentSlide = 0;
    const totalSlides = slides.length;
    const intervalTime = 3000; // 3 segundos para mejor UX (1s es demasiado rápido para leer)
    let slideInterval;

    function updateSlide(index) {
        // Validar que el índice sea válido
        if (index < 0 || index >= totalSlides || !slides[index]) {
            return;
        }

        // Reset Styles
        slides.forEach(slide => {
            slide.style.opacity = '0';
            slide.style.zIndex = '0';
            slide.classList.remove('scale-100');
            slide.classList.add('scale-105'); // Zoom effect reset
        });
        
        // Reset dots solo si existen
        if (dots && dots.length > 0) {
            dots.forEach(dot => {
                if (dot) {
                    dot.classList.replace('bg-cyan-600', 'bg-slate-400');
                }
            });
        }

        // Activate Slide
        slides[index].style.opacity = '1';
        slides[index].style.zIndex = '10';
        slides[index].classList.remove('scale-105');
        slides[index].classList.add('scale-100');
        
        // Update UI - validar que el dot existe antes de acceder
        if (dots && dots[index] && dots[index].classList) {
            dots[index].classList.replace('bg-slate-400', 'bg-cyan-600');
        }
        
        if (slideNumber) {
            slideNumber.innerText = `0${index + 1}`.slice(-2);
        }
        
        // Reset Progress Bar Animation
        if (progressBar) {
            progressBar.style.transition = 'none';
            progressBar.style.width = '0%';
            setTimeout(() => {
                progressBar.style.transition = `width ${intervalTime}ms linear`;
                progressBar.style.width = '100%';
            }, 50);
        }
    }

    function nextSlide() {
        if (totalSlides === 0) return;
        currentSlide = (currentSlide + 1) % totalSlides;
        updateSlide(currentSlide);
    }

    function manualSlide(index) {
        if (index < 0 || index >= totalSlides) return;
        clearInterval(slideInterval);
        currentSlide = index;
        updateSlide(currentSlide);
        slideInterval = setInterval(nextSlide, intervalTime);
    }

    // Start solo si hay slides
    if (totalSlides > 0) {
        updateSlide(0);
        slideInterval = setInterval(nextSlide, intervalTime);
    }

    // Publicaciones ahora es una lista, no necesita código de slider

    // Icons
    lucide.createIcons();
</script>
