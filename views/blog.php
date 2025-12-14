<div class="min-h-screen bg-white pt-32 pb-20">
    <div class="container mx-auto px-4">
        <!-- Header del Blog -->
        <div class="text-center mb-8 sm:mb-12 md:mb-16 px-4">
            <h1 class="text-3xl sm:text-4xl md:text-5xl lg:text-6xl font-black text-slate-900 mb-3 sm:mb-4">Blog de <span class="gradient-aqua-blue-text">mapas del caribe</span></h1>
            <p class="text-base sm:text-lg md:text-xl text-slate-600 max-w-2xl mx-auto">Descubre las últimas noticias, consejos y actualizaciones sobre nuestros productos y servicios.</p>
        </div>

        <!-- Grid de Posts del Blog -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-6 md:gap-8 mb-8 sm:mb-12">
            <?php
            // Cargar blogs desde archivo JSON (o usar datos por defecto)
            $blogs_file = __DIR__ . '/../data/blogs.json';
            $blog_posts = [];
            
            if (file_exists($blogs_file)) {
                $blog_posts = json_decode(file_get_contents($blogs_file), true) ?: [];
            }
            
            // Si no hay blogs, usar datos por defecto
            if (empty($blog_posts)) {
                $blog_posts = [
                    [
                        'title' => 'Nuevos Mapas de Cancún Disponibles',
                        'excerpt' => 'Descubre nuestra nueva colección de mapas detallados de la zona hotelera de Cancún.',
                        'image' => 'img/cancun.jpeg',
                        'date' => '2024-01-15',
                        'author' => 'mapas del caribe'
                    ],
                    [
                        'title' => 'Guía Completa de Riviera Maya',
                        'excerpt' => 'Todo lo que necesitas saber sobre los mejores destinos en Riviera Maya.',
                        'image' => 'img/riviera-maya.jpeg',
                        'date' => '2024-01-10',
                        'author' => 'mapas del caribe'
                    ],
                    [
                        'title' => 'Mapas Personalizados para Hoteles',
                        'excerpt' => 'Cómo nuestros mapas personalizados pueden mejorar la experiencia de tus huéspedes.',
                        'image' => 'img/zona-hotelera.jpg',
                        'date' => '2024-01-05',
                        'author' => 'mapas del caribe'
                    ]
                ];
            }
            
            // Invertir orden para mostrar los más recientes primero
            $blog_posts = array_reverse($blog_posts);

            foreach ($blog_posts as $post):
            ?>
            <article class="bg-white rounded-xl sm:rounded-2xl overflow-hidden shadow-lg card-shadow hover:shadow-2xl transition-all duration-300">
                <div class="relative h-48 sm:h-56 md:h-64 overflow-hidden">
                    <img src="<?php echo htmlspecialchars($post['image']); ?>" alt="<?php echo htmlspecialchars($post['title']); ?>" 
                         class="w-full h-full object-cover hover:scale-110 transition-transform duration-500">
                </div>
                <div class="p-4 sm:p-6">
                    <div class="flex items-center gap-2 text-xs sm:text-sm text-slate-500 mb-2 sm:mb-3">
                        <span><?php echo date('d M Y', strtotime($post['date'])); ?></span>
                        <span>•</span>
                        <span><?php echo htmlspecialchars($post['author']); ?></span>
                    </div>
                    <h2 class="text-lg sm:text-xl md:text-2xl font-bold text-slate-900 mb-2 sm:mb-3"><?php echo htmlspecialchars($post['title']); ?></h2>
                    <p class="text-sm sm:text-base text-slate-600 mb-3 sm:mb-4"><?php echo htmlspecialchars($post['excerpt']); ?></p>
                    <a href="#" class="text-cyan-600 font-semibold hover:text-cyan-700 transition flex items-center gap-2 text-sm sm:text-base">
                        Leer más
                        <i data-lucide="arrow-right" class="w-3 h-3 sm:w-4 sm:h-4"></i>
                    </a>
                </div>
            </article>
            <?php endforeach; ?>
        </div>

        <!-- Paginación -->
        <div class="flex justify-center gap-2">
            <button class="px-4 py-2 bg-cyan-500 text-white rounded-lg font-semibold hover:bg-cyan-600 transition">1</button>
            <button class="px-4 py-2 bg-slate-200 text-slate-700 rounded-lg font-semibold hover:bg-slate-300 transition">2</button>
            <button class="px-4 py-2 bg-slate-200 text-slate-700 rounded-lg font-semibold hover:bg-slate-300 transition">3</button>
        </div>
    </div>
</div>

<script>
    lucide.createIcons();
</script>

