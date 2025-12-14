<?php
// Procesar formulario de solicitud B2B
$form_success = false;
$form_error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['company'])) {
    $company = htmlspecialchars(trim($_POST['company']));
    $contact = htmlspecialchars(trim($_POST['contact']));
    $email = filter_var(trim($_POST['email']), FILTER_SANITIZE_EMAIL);
    $phone = htmlspecialchars(trim($_POST['phone']));
    $message = htmlspecialchars(trim($_POST['message'] ?? ''));
    
    // Validar email
    if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
        // Configurar correo
        $to = 'cruzjuanjose871@gmail.com';
        $subject = 'Nueva Solicitud de Proyecto B2B - ' . $company;
        
        $email_body = "Nueva solicitud de cotización B2B recibida:\n\n";
        $email_body .= "Empresa: " . $company . "\n";
        $email_body .= "Contacto: " . $contact . "\n";
        $email_body .= "Email: " . $email . "\n";
        $email_body .= "Teléfono: " . $phone . "\n";
        $email_body .= "Detalles del proyecto:\n" . $message . "\n\n";
        $email_body .= "Fecha: " . date('Y-m-d H:i:s') . "\n";
        
        $headers = "From: " . $email . "\r\n";
        $headers .= "Reply-To: " . $email . "\r\n";
        $headers .= "Content-Type: text/plain; charset=UTF-8\r\n";
        
        // Enviar correo
        if (mail($to, $subject, $email_body, $headers)) {
            $form_success = true;
        } else {
            $form_error = 'Error al enviar el correo. Por favor, intenta nuevamente.';
        }
    } else {
        $form_error = 'Por favor, ingresa un email válido.';
    }
}
?>

<div class="min-h-screen bg-white">
    <!-- Hero Section -->
    <section class="bg-slate-900 text-white py-20 relative overflow-hidden">
        <div class="absolute inset-0 bg-slate-800/50"></div>
        <div class="container mx-auto px-4 relative z-10">
            <div class="max-w-3xl">
                <div class="flex items-center gap-3 mb-6">
                    <i data-lucide="building-2" class="w-8 h-8 text-sky-400"></i>
                    <p class="text-sm font-bold uppercase tracking-wide text-sky-400">Soluciones Corporativas</p>
                </div>
                <h1 class="text-3xl sm:text-4xl md:text-5xl lg:text-6xl font-bold mb-6 leading-tight">Mapas del Caribe para Empresas</h1>
                <p class="text-base sm:text-lg md:text-xl text-slate-300 mb-8 leading-relaxed">
                    Venta en volumen de guías cartográficas de alta calidad para hoteles, resorts, agencias de viajes y
                    operadores turísticos. Personalización disponible con tu logo corporativo.
                </p>
                <button onclick="document.getElementById('contact-form').scrollIntoView({behavior: 'smooth'})" class="bg-white text-slate-900 px-8 py-3 rounded-md font-bold hover:bg-gray-100 transition flex items-center gap-2 inline-flex">
                    <i data-lucide="shopping-cart" class="w-5 h-5"></i>
                    Cotizar Pedido
                </button>
            </div>
        </div>
    </section>

    <!-- Benefits -->
    <section class="py-20 bg-white">
        <div class="container mx-auto px-4">
            <h2 class="text-2xl sm:text-3xl md:text-4xl font-bold text-center text-slate-900 mb-8 sm:mb-12 md:mb-16">Ventajas para tu Negocio</h2>

            <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-8 mb-16">
                <!-- Beneficio 1 -->
                <div class="p-8 border border-gray-100 rounded-lg hover:shadow-lg transition text-center group">
                    <div class="bg-slate-50 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4 group-hover:bg-slate-900 transition">
                        <i data-lucide="trending-up" class="w-8 h-8 text-slate-600 group-hover:text-white transition"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-3 text-slate-900">Precios en Volumen</h3>
                    <p class="text-gray-500 text-sm">Descuentos progresivos desde 50 unidades. Negocia directamente con nuestro equipo.</p>
                </div>

                <!-- Beneficio 2 -->
                <div class="p-8 border border-gray-100 rounded-lg hover:shadow-lg transition text-center group">
                     <div class="bg-slate-50 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4 group-hover:bg-slate-900 transition">
                        <i data-lucide="award" class="w-8 h-8 text-slate-600 group-hover:text-white transition"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-3 text-slate-900">Calidad Premium</h3>
                    <p class="text-gray-500 text-sm">Impresión de primera categoría en papel de archivo. Garantía de satisfacción.</p>
                </div>

                <!-- Beneficio 3 -->
                <div class="p-8 border border-gray-100 rounded-lg hover:shadow-lg transition text-center group">
                     <div class="bg-slate-50 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4 group-hover:bg-slate-900 transition">
                        <i data-lucide="building-2" class="w-8 h-8 text-slate-600 group-hover:text-white transition"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-3 text-slate-900">Logo Personalizado</h3>
                    <p class="text-gray-500 text-sm">Imprime tu logo de empresa en cada mapa. Branding corporativo perfecto.</p>
                </div>

                <!-- Beneficio 4 -->
                <div class="p-8 border border-gray-100 rounded-lg hover:shadow-lg transition text-center group">
                     <div class="bg-slate-50 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4 group-hover:bg-slate-900 transition">
                        <i data-lucide="truck" class="w-8 h-8 text-slate-600 group-hover:text-white transition"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-3 text-slate-900">Entrega Rápida</h3>
                    <p class="text-gray-500 text-sm">Empaque profesional y envío directo a tu negocio. Seguimiento en tiempo real.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Packages -->
    <?php /* COMENTADO TEMPORALMENTE
    <section class="py-20 bg-slate-50">
        <div class="container mx-auto px-4">
            <h2 class="text-2xl sm:text-3xl md:text-4xl font-bold text-center text-slate-900 mb-8 sm:mb-12 md:mb-16">Paquetes Corporativos</h2>

            <div class="grid md:grid-cols-3 gap-8 max-w-6xl mx-auto">
                <!-- Starter -->
                <div class="bg-white p-8 rounded-xl border border-gray-200 shadow-sm hover:shadow-md transition">
                    <h3 class="text-2xl font-bold text-slate-900 mb-2">Starter</h3>
                    <p class="text-gray-500 text-sm mb-6">Para negocios pequeños</p>
                    <div class="mb-6">
                        <p class="text-4xl font-bold text-slate-900">$950</p>
                        <p class="text-sm text-gray-400">50 unidades</p>
                    </div>
                    <ul class="space-y-3 text-sm text-gray-600 mb-8">
                        <li class="flex gap-3"><i data-lucide="check" class="w-4 h-4 text-green-500"></i> 50 mapas impresos</li>
                        <li class="flex gap-3"><i data-lucide="check" class="w-4 h-4 text-green-500"></i> Calidad premium</li>
                        <li class="flex gap-3"><i data-lucide="check" class="w-4 h-4 text-green-500"></i> Envío incluido</li>
                    </ul>
                    <button class="w-full bg-slate-100 text-slate-900 font-bold py-3 rounded-md hover:bg-slate-200 transition">Solicitar Cotización</button>
                </div>

                <!-- Professional -->
                <div class="bg-white p-8 rounded-xl border-2 border-slate-900 shadow-xl relative transform md:-translate-y-4">
                    <div class="absolute top-0 right-0 bg-sky-500 text-white text-xs font-bold px-3 py-1 rounded-bl-lg rounded-tr-lg">RECOMENDADO</div>
                    <h3 class="text-2xl font-bold text-slate-900 mb-2">Professional</h3>
                    <p class="text-gray-500 text-sm mb-6">Más popular</p>
                    <div class="mb-6">
                        <p class="text-4xl font-bold text-sky-500">$1,850</p>
                        <p class="text-sm text-gray-400">100 unidades</p>
                    </div>
                    <ul class="space-y-3 text-sm text-gray-600 mb-8">
                        <li class="flex gap-3"><i data-lucide="check" class="w-4 h-4 text-sky-500"></i> 100 mapas impresos</li>
                        <li class="flex gap-3"><i data-lucide="check" class="w-4 h-4 text-sky-500"></i> Logo personalizado</li>
                        <li class="flex gap-3"><i data-lucide="check" class="w-4 h-4 text-sky-500"></i> Asesoría incluida</li>
                        <li class="flex gap-3"><i data-lucide="check" class="w-4 h-4 text-sky-500"></i> Envío prioritario</li>
                    </ul>
                    <button class="w-full bg-slate-900 text-white font-bold py-3 rounded-md hover:bg-slate-800 transition">Solicitar Cotización</button>
                </div>

                <!-- Enterprise -->
                <div class="bg-white p-8 rounded-xl border border-gray-200 shadow-sm hover:shadow-md transition">
                    <h3 class="text-2xl font-bold text-slate-900 mb-2">Enterprise</h3>
                    <p class="text-gray-500 text-sm mb-6">Para grandes volúmenes</p>
                    <div class="mb-6">
                        <p class="text-4xl font-bold text-slate-900">$3,500+</p>
                        <p class="text-sm text-gray-400">500+ unidades</p>
                    </div>
                    <ul class="space-y-3 text-sm text-gray-600 mb-8">
                        <li class="flex gap-3"><i data-lucide="check" class="w-4 h-4 text-green-500"></i> 500+ mapas personalizados</li>
                        <li class="flex gap-3"><i data-lucide="check" class="w-4 h-4 text-green-500"></i> Diseño personalizado</li>
                        <li class="flex gap-3"><i data-lucide="check" class="w-4 h-4 text-green-500"></i> Soporte dedicado</li>
                    </ul>
                    <button class="w-full bg-white border border-slate-300 text-slate-700 font-bold py-3 rounded-md hover:bg-gray-50 transition">Contactar Ventas</button>
                </div>
            </div>
        </div>
    </section>
    */ ?>

    <!-- Contact Form -->
    <section id="contact-form" class="py-20 bg-white">
        <div class="container mx-auto px-4">
            <div class="max-w-2xl mx-auto">
                <h2 class="text-2xl sm:text-3xl md:text-4xl font-bold text-center text-slate-900 mb-6 sm:mb-8 md:mb-12">Cotizar Pedido</h2>

                <?php if ($form_success): ?>
                    <div class="bg-green-50 border border-green-200 text-green-800 px-6 py-4 rounded-lg mb-6">
                        <p class="font-semibold">¡Solicitud enviada exitosamente!</p>
                        <p class="text-sm mt-1">Te contactaremos pronto.</p>
                    </div>
                <?php endif; ?>

                <?php if ($form_error): ?>
                    <div class="bg-red-50 border border-red-200 text-red-800 px-6 py-4 rounded-lg mb-6">
                        <p class="font-semibold"><?php echo $form_error; ?></p>
                    </div>
                <?php endif; ?>

                <div class="bg-white p-4 sm:p-6 md:p-8 rounded-xl shadow-lg border border-gray-100">
                    <form action="index.php?page=b2b" method="POST" class="space-y-6">
                        <div class="grid md:grid-cols-2 gap-6">
                            <div>
                                <label for="company" class="block text-sm font-medium text-gray-700 mb-1">Empresa</label>
                                <input type="text" id="company" name="company" placeholder="Tu Empresa" class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-sky-500 focus:border-sky-500 outline-none transition" required>
                            </div>
                            <div>
                                <label for="contact" class="block text-sm font-medium text-gray-700 mb-1">Contacto</label>
                                <input type="text" id="contact" name="contact" placeholder="Tu Nombre" class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-sky-500 focus:border-sky-500 outline-none transition" required>
                            </div>
                        </div>

                        <div class="grid md:grid-cols-2 gap-6">
                            <div>
                                <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                                <input type="email" id="email" name="email" placeholder="correo@empresa.com" class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-sky-500 focus:border-sky-500 outline-none transition" required>
                            </div>
                            <div>
                                <label for="phone" class="block text-sm font-medium text-gray-700 mb-1">Teléfono</label>
                                <input type="tel" id="phone" name="phone" placeholder="+52 555 555 5555" class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-sky-500 focus:border-sky-500 outline-none transition" required>
                            </div>
                        </div>

                        <div>
                            <label for="message" class="block text-sm font-medium text-gray-700 mb-1">Detalles</label>
                            <textarea id="message" name="message" rows="4" placeholder="Cuéntanos sobre tu proyecto..." class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-sky-500 focus:border-sky-500 outline-none transition"></textarea>
                        </div>

                        <button type="submit" class="w-full bg-slate-900 text-white font-bold py-3 rounded-md hover:bg-slate-800 transition shadow-lg">Enviar Solicitud</button>
                    </form>
                </div>
            </div>
        </div>
    </section>
</div>
