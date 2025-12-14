<?php
// Iniciar sesión para manejar login y carrito
session_start();

// Configuración básica
$site_name = "mapas del caribe";

// Determinar qué página mostrar (por defecto 'home')
$page = isset($_GET['page']) ? $_GET['page'] : 'home';

// Lista de páginas permitidas (lista blanca de seguridad)
$allowed_pages = ['home', 'shop', 'b2b', 'login', 'cart', 'profile', 'admin', 'blog', 'about', 'contact'];

// Título dinámico
$page_title = ucfirst($page) . " - " . $site_name;

// Incluir cabecera (Navegación)
include 'includes/header.php';

// Cargar la vista correspondiente
if (in_array($page, $allowed_pages)) {
    $file = "views/{$page}.php";
    if (file_exists($file)) {
        include $file;
    } else {
        // Fallback si el archivo no existe físicamente
        echo "<div class='container mx-auto py-20 text-center'>";
        echo "<h1 class='text-4xl font-bold mb-4'>Página en Construcción</h1>";
        echo "<p class='text-gray-600'>La sección '{$page}' estará disponible pronto.</p>";
        echo "<a href='index.php?page=home' class='mt-6 inline-block bg-slate-900 text-white px-6 py-2 rounded'>Volver al Inicio</a>";
        echo "</div>";
    }
} else {
    // Error 404
    echo "<div class='container mx-auto py-20 text-center'>";
    echo "<h1 class='text-6xl font-bold text-slate-900 mb-4'>404</h1>";
    echo "<p class='text-xl text-gray-600 mb-8'>Página no encontrada</p>";
    echo "<a href='index.php?page=home' class='bg-slate-900 text-white px-6 py-3 rounded hover:bg-slate-800 transition'>Volver al Inicio</a>";
    echo "</div>";
}

// Incluir pie de página
include 'includes/footer.php';
?>
