<?php
// Verificar si el usuario está logueado y es admin
if (!isset($_SESSION['user_id']) || !isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: index.php?page=login');
    exit;
}

// Procesar subida de blog
$message = '';
$message_type = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'create_blog') {
    $title = $_POST['title'] ?? '';
    $excerpt = $_POST['excerpt'] ?? '';
    $content = $_POST['content'] ?? '';
    $author = $_SESSION['user_name'] ?? 'mapas del caribe';
    
    // Manejar subida de imagen
    $image_path = '';
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $upload_dir = __DIR__ . '/../img/blog/';
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }
        
        $file_extension = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
        $allowed_extensions = ['jpg', 'jpeg', 'png', 'webp', 'gif'];
        
        if (in_array($file_extension, $allowed_extensions)) {
            $file_name = uniqid('blog_') . '_' . time() . '.' . $file_extension;
            $file_path = $upload_dir . $file_name;
            
            if (move_uploaded_file($_FILES['image']['tmp_name'], $file_path)) {
                $image_path = 'img/blog/' . $file_name;
            }
        }
    }
    
    // Guardar blog en JSON (en producción usar base de datos)
    $blogs_file = __DIR__ . '/../data/blogs.json';
    $blogs_dir = dirname($blogs_file);
    if (!is_dir($blogs_dir)) {
        mkdir($blogs_dir, 0777, true);
    }
    
    $blogs = [];
    if (file_exists($blogs_file)) {
        $blogs = json_decode(file_get_contents($blogs_file), true) ?: [];
    }
    
    $new_blog = [
        'id' => uniqid(),
        'title' => $title,
        'excerpt' => $excerpt,
        'content' => $content,
        'image' => $image_path ?: 'img/poster.jpg',
        'author' => $author,
        'date' => date('Y-m-d'),
        'created_at' => date('Y-m-d H:i:s')
    ];
    
    $blogs[] = $new_blog;
    file_put_contents($blogs_file, json_encode($blogs, JSON_PRETTY_PRINT));
    
    $message = 'Blog publicado exitosamente!';
    $message_type = 'success';
}
?>

<div class="min-h-screen bg-white pt-24 sm:pt-28 md:pt-32 pb-12 sm:pb-16 md:pb-20">
    <div class="container mx-auto px-4 sm:px-6 max-w-4xl">
        <div class="mb-6 sm:mb-8">
            <h1 class="text-2xl sm:text-3xl md:text-4xl lg:text-5xl font-black text-slate-900 mb-2">
                Panel de <span class="gradient-aqua-blue-text">Administración</span>
            </h1>
            <p class="text-sm sm:text-base text-slate-600">Gestiona el contenido del blog de mapas del caribe</p>
        </div>

        <?php if ($message): ?>
        <div class="mb-4 sm:mb-6 p-3 sm:p-4 rounded-lg text-sm sm:text-base <?php echo $message_type === 'success' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'; ?>">
            <?php echo htmlspecialchars($message); ?>
        </div>
        <?php endif; ?>

        <!-- Formulario para crear blog -->
        <div class="bg-white rounded-xl sm:rounded-2xl shadow-xl p-4 sm:p-6 md:p-8 mb-6 sm:mb-8">
            <h2 class="text-xl sm:text-2xl font-bold text-slate-900 mb-4 sm:mb-6">Publicar Nuevo Blog</h2>
            
            <form method="POST" enctype="multipart/form-data" class="space-y-4 sm:space-y-6">
                <input type="hidden" name="action" value="create_blog">
                
                <div>
                    <label class="block text-slate-700 font-semibold mb-2 text-sm sm:text-base">Título del Blog</label>
                    <input type="text" name="title" required 
                           class="w-full px-3 sm:px-4 py-2 sm:py-3 text-sm sm:text-base rounded-lg border border-slate-300 focus:outline-none focus:ring-2 focus:ring-cyan-500">
                </div>
                
                <div>
                    <label class="block text-slate-700 font-semibold mb-2 text-sm sm:text-base">Resumen (Excerpt)</label>
                    <textarea name="excerpt" rows="3" required 
                              class="w-full px-3 sm:px-4 py-2 sm:py-3 text-sm sm:text-base rounded-lg border border-slate-300 focus:outline-none focus:ring-2 focus:ring-cyan-500"></textarea>
                </div>
                
                <div>
                    <label class="block text-slate-700 font-semibold mb-2 text-sm sm:text-base">Contenido Completo</label>
                    <textarea name="content" rows="8" required 
                              class="w-full px-3 sm:px-4 py-2 sm:py-3 text-sm sm:text-base rounded-lg border border-slate-300 focus:outline-none focus:ring-2 focus:ring-cyan-500"></textarea>
                </div>
                
                <div>
                    <label class="block text-slate-700 font-semibold mb-2 text-sm sm:text-base">Imagen del Blog</label>
                    <input type="file" name="image" accept="image/*" 
                           class="w-full px-3 sm:px-4 py-2 sm:py-3 text-sm sm:text-base rounded-lg border border-slate-300 focus:outline-none focus:ring-2 focus:ring-cyan-500">
                    <p class="text-xs sm:text-sm text-slate-500 mt-1">Formatos permitidos: JPG, PNG, WEBP, GIF</p>
                </div>
                
                <div class="flex flex-col sm:flex-row gap-3 sm:gap-4">
                    <button type="submit" 
                            class="flex-1 bg-gradient-to-r from-cyan-500 to-blue-600 text-white py-3 sm:py-4 rounded-xl font-bold text-base sm:text-lg hover:shadow-xl transition">
                        <i data-lucide="upload" class="w-4 h-4 sm:w-5 sm:h-5 inline mr-2"></i>
                        Publicar Blog
                    </button>
                    <a href="index.php?page=blog" 
                       class="px-4 sm:px-6 py-3 sm:py-4 bg-slate-200 text-slate-700 rounded-xl font-bold hover:bg-slate-300 transition text-center text-sm sm:text-base">
                        Ver Blog
                    </a>
                </div>
            </form>
        </div>

        <!-- Lista de blogs existentes -->
        <div class="bg-white rounded-xl sm:rounded-2xl shadow-xl p-4 sm:p-6 md:p-8">
            <h2 class="text-xl sm:text-2xl font-bold text-slate-900 mb-4 sm:mb-6">Blogs Publicados</h2>
            
            <?php
            $blogs_file = __DIR__ . '/../data/blogs.json';
            $blogs = [];
            if (file_exists($blogs_file)) {
                $blogs = json_decode(file_get_contents($blogs_file), true) ?: [];
            }
            
            if (empty($blogs)):
            ?>
                <p class="text-sm sm:text-base text-slate-600 text-center py-6 sm:py-8">No hay blogs publicados aún.</p>
            <?php else: ?>
                <div class="space-y-3 sm:space-y-4">
                    <?php foreach (array_reverse($blogs) as $blog): ?>
                    <div class="border border-slate-200 rounded-lg p-3 sm:p-4 hover:shadow-md transition">
                        <div class="flex flex-col sm:flex-row items-start gap-3 sm:gap-4">
                            <?php if (!empty($blog['image'])): ?>
                            <img src="<?php echo htmlspecialchars($blog['image']); ?>" 
                                 alt="<?php echo htmlspecialchars($blog['title']); ?>" 
                                 class="w-full sm:w-20 sm:h-20 md:w-24 md:h-24 object-cover rounded-lg">
                            <?php endif; ?>
                            <div class="flex-1 min-w-0">
                                <h3 class="font-bold text-slate-900 mb-1 text-sm sm:text-base"><?php echo htmlspecialchars($blog['title']); ?></h3>
                                <p class="text-xs sm:text-sm text-slate-600 mb-2 line-clamp-2"><?php echo htmlspecialchars($blog['excerpt']); ?></p>
                                <div class="flex items-center gap-2 sm:gap-4 text-xs text-slate-500">
                                    <span><?php echo date('d M Y', strtotime($blog['date'])); ?></span>
                                    <span>•</span>
                                    <span><?php echo htmlspecialchars($blog['author']); ?></span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<script>
    lucide.createIcons();
</script>


