<?php
// Datos simulados (normalmente vendrían de una base de datos)
$maps = [
    [
        "id" => 1,
        "title" => "Mapa Turístico de Cancún",
        "description" => "Guía cartográfica completa con playas, hoteles y atracciones",
        "price" => 45,
        "image" => "https://images.unsplash.com/photo-1552074284-5e88ef1aef18?auto=format&fit=crop&q=80&w=1000",
        "category" => "cancun",
        "region" => "Cancún"
    ],
    [
        "id" => 2,
        "title" => "Guía de Riviera Maya",
        "description" => "Mapa detallado con Playa del Carmen, Cozumel y Tulum",
        "price" => 50,
        "image" => "https://images.unsplash.com/photo-1590523277543-a94d2e4eb00b?auto=format&fit=crop&q=80&w=1000",
        "category" => "riviera-maya",
        "region" => "Riviera Maya"
    ],
    [
        "id" => 3,
        "title" => "Mapa de Tulum",
        "description" => "Guía con ruinas mayas, playas y reservas naturales",
        "price" => 40,
        "image" => "https://images.unsplash.com/photo-1534567222416-2581699042bc?auto=format&fit=crop&q=80&w=1000",
        "category" => "riviera-maya",
        "region" => "Tulum"
    ],
    [
        "id" => 4,
        "title" => "Isla Mujeres Detallado",
        "description" => "Mapa de bolsillo perfecto para recorrer la isla en carrito de golf",
        "price" => 35,
        "image" => "https://images.unsplash.com/photo-1596423985392-5d46bb22b06e?auto=format&fit=crop&q=80&w=1000",
        "category" => "islands",
        "region" => "Isla Mujeres"
    ]
];

// Filtrado simple (simulado)
$category_filter = isset($_GET['category']) ? $_GET['category'] : 'all';
$filtered_maps = $maps;

if ($category_filter !== 'all') {
    $filtered_maps = array_filter($maps, function($map) use ($category_filter) {
        return $map['category'] === $category_filter;
    });
}
?>

<div class="min-h-screen pt-8 pb-16 bg-white">
    <div class="container mx-auto px-4">
        <div class="text-center mb-12">
            <h1 class="text-4xl font-bold text-slate-900 mb-2">Catálogo de Mapas</h1>
            <p class="text-lg text-gray-500">Guías cartográficas profesionales del Caribe</p>
        </div>

        <!-- Filtros -->
        <div class="flex flex-wrap gap-2 justify-center mb-12">
            <a href="index.php?page=shop&category=all" 
               class="px-4 py-2 rounded-md font-medium transition <?php echo $category_filter === 'all' ? 'bg-slate-900 text-white' : 'bg-gray-100 text-slate-700 hover:bg-gray-200'; ?>">
               Todos
            </a>
            <a href="index.php?page=shop&category=cancun" 
               class="px-4 py-2 rounded-md font-medium transition <?php echo $category_filter === 'cancun' ? 'bg-slate-900 text-white' : 'bg-gray-100 text-slate-700 hover:bg-gray-200'; ?>">
               Cancún
            </a>
            <a href="index.php?page=shop&category=riviera-maya" 
               class="px-4 py-2 rounded-md font-medium transition <?php echo $category_filter === 'riviera-maya' ? 'bg-slate-900 text-white' : 'bg-gray-100 text-slate-700 hover:bg-gray-200'; ?>">
               Riviera Maya
            </a>
        </div>

        <!-- Grid de Productos -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8 mb-12">
            <?php foreach($filtered_maps as $map): ?>
                <div class="group bg-white rounded-xl overflow-hidden border border-gray-100 hover:shadow-xl transition duration-300">
                    <div class="relative overflow-hidden">
                        <img src="<?php echo $map['image']; ?>" alt="<?php echo $map['title']; ?>" class="w-full h-64 object-cover group-hover:scale-105 transition duration-500">
                        
                        <div class="absolute top-3 left-3 bg-slate-900/90 text-white px-3 py-1 rounded-full text-xs font-bold flex items-center gap-1">
                            <i data-lucide="map-pin" class="w-3 h-3"></i>
                            <?php echo $map['region']; ?>
                        </div>
                        
                        <button class="absolute top-3 right-3 bg-white/90 hover:bg-white p-2 rounded-full transition shadow-sm text-gray-500 hover:text-red-500">
                            <i data-lucide="heart" class="w-5 h-5"></i>
                        </button>
                    </div>
                    
                    <div class="p-6">
                        <h3 class="text-xl font-bold text-slate-900 mb-2"><?php echo $map['title']; ?></h3>
                        <p class="text-gray-500 text-sm mb-4 line-clamp-2"><?php echo $map['description']; ?></p>
                        
                        <div class="flex items-center justify-between mt-auto">
                            <span class="text-2xl font-bold text-slate-900">$<?php echo $map['price']; ?></span>
                            <button onclick="alert('Producto añadido al carrito (Simulado)')" class="bg-slate-900 text-white px-4 py-2 rounded-md text-sm font-medium hover:bg-slate-800 transition flex items-center gap-2">
                                <i data-lucide="shopping-cart" class="w-4 h-4"></i>
                                Agregar
                            </button>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <?php if(empty($filtered_maps)): ?>
            <div class="text-center py-20 bg-gray-50 rounded-xl">
                <i data-lucide="search" class="w-12 h-12 text-gray-300 mx-auto mb-4"></i>
                <p class="text-gray-500 text-lg">No se encontraron mapas en esta categoría.</p>
                <a href="index.php?page=shop" class="text-sky-500 hover:underline mt-2 inline-block">Ver todos los mapas</a>
            </div>
        <?php endif; ?>
    </div>
</div>
