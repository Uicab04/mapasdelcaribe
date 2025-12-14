</main>

<footer class="gradient-aqua-blue text-white pt-16 pb-8">
    <div class="container mx-auto px-4">
        <!-- Footer Grid -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-12">
            <!-- Brand -->
            <div>
                <h3 class="text-xl font-bold mb-4 flex items-center gap-2">
                    <div class="w-8 h-8 rounded-lg bg-white/20 flex items-center justify-center">
                        <i data-lucide="map" class="w-5 h-5 text-white"></i>
                    </div>
                    Mapas del Caribe
                </h3>
                <p class="text-cyan-100 mb-4 text-sm leading-relaxed">
                    Cartografía premium de lujo para hoteles, resorts y agencias turísticas. Diseño editorial excepcional.
                </p>
                <div class="flex gap-3">
                    <a href="#" class="mobile-button-shadow w-10 h-10 rounded-lg bg-white/20 hover:bg-white/30 flex items-center justify-center transition">
                        <i data-lucide="facebook" class="w-5 h-5"></i>
                    </a>
                    <a href="#" class="mobile-button-shadow w-10 h-10 rounded-lg bg-white/20 hover:bg-white/30 flex items-center justify-center transition">
                        <i data-lucide="instagram" class="w-5 h-5"></i>
                    </a>
                    <a href="#" class="mobile-button-shadow w-10 h-10 rounded-lg bg-white/20 hover:bg-white/30 flex items-center justify-center transition">
                        <i data-lucide="twitter" class="w-5 h-5"></i>
                    </a>
                </div>
            </div>

            <!-- Quick Links -->
            <div>
                <h4 class="text-lg font-semibold mb-4 text-white">Enlaces Rápidos</h4>
                <ul class="space-y-2 text-sm text-cyan-100">
                    <li><a href="index.php?page=home" class="hover:text-white transition">Inicio</a></li>
                    <li><a href="index.php?page=shop" class="hover:text-white transition">Tienda</a></li>
                    <li><a href="index.php?page=b2b" class="hover:text-white transition">B2B</a></li>
                    <li><a href="#" class="hover:text-white transition">Blog</a></li>
                </ul>
            </div>

            <!-- Customer Support -->
            <?php /* COMENTADO TEMPORALMENTE
            <div>
                <h4 class="text-lg font-semibold mb-4 text-white">Soporte</h4>
                <ul class="space-y-2 text-sm text-cyan-100">
                    <li><a href="#" class="hover:text-white transition">Centro de Ayuda</a></li>
                    <li><a href="#" class="hover:text-white transition">Política de Devolución</a></li>
                    <li><a href="#" class="hover:text-white transition">Términos y Condiciones</a></li>
                    <li><a href="#" class="hover:text-white transition">Privacidad</a></li>
                </ul>
            </div>
            */ ?>

            <!-- Contact Info -->
            <div>
                <h4 class="text-lg font-semibold mb-4 text-white">Contacto</h4>
                <ul class="space-y-3 text-sm text-cyan-100">
                    <li class="flex items-start gap-3">
                        <i data-lucide="phone" class="w-4 h-4 mt-1 text-white/80"></i>
                        <a href="https://wa.me/529984072107" class="hover:text-white transition">+52 998 407 2107</a>
                    </li>
                    <li class="flex items-start gap-3">
                        <i data-lucide="mail" class="w-4 h-4 mt-1 text-white/80"></i>
                        <a href="mailto:cruzjuanjose871@gmail.com" class="hover:text-white transition">cruzjuanjose871@gmail.com</a>
                    </li>
                    <li class="flex items-start gap-3">
                        <i data-lucide="map-pin" class="w-4 h-4 mt-1 text-white/80"></i>
                        <span>Cancún, Quintana Roo, México</span>
                    </li>
                </ul>
            </div>
        </div>

        <!-- Newsletter Section with Card Shadow -->
        <!-- <div class="bg-white/10 backdrop-blur rounded-2xl p-8 mb-12 border border-white/20 card-shadow">
            <h3 class="text-2xl font-bold mb-4 text-white">Suscríbete a Nuestro Newsletter</h3>
            <p class="text-cyan-100 mb-6">Recibe novedades, ofertas exclusivas y actualizaciones de nuevas colecciones.</p>
            <form class="flex flex-col sm:flex-row gap-3">
                <input type="email" placeholder="Tu correo electrónico" class="flex-1 px-4 py-3 rounded-lg bg-white/20 border border-white/30 text-white placeholder:text-white/50 focus:outline-none focus:border-white/50 focus:bg-white/30 transition" required>
                <button type="submit" class="px-8 py-3 bg-white text-blue-600 font-bold rounded-lg hover:shadow-lg mobile-button-shadow transition">Suscribirse</button>
            </form>
        </div> -->

        <!-- Bottom Section -->
        <div class="border-t border-white/20 pt-8 flex flex-col md:flex-row justify-between items-center gap-4">
            <p class="text-white/70 text-sm">&copy; <?php echo date('Y'); ?> Mapas del Caribe. Todos los derechos reservados.</p>
            <a href="https://wa.me/529984072107" target="_blank" class="mobile-button-shadow flex items-center gap-2 bg-white text-blue-600 hover:bg-cyan-100 px-6 py-3 rounded-full text-sm font-bold transition">
                <i data-lucide="message-circle" class="w-4 h-4"></i>
                Contacta por WhatsApp
            </a>
        </div>
    </div>
</footer>

<!-- Chatbot Widget Flotante -->
<?php /* COMENTADO TEMPORALMENTE - PARA USAR DESPUÉS
<div id="chatbot-widget" class="fixed bottom-4 right-4 sm:bottom-6 sm:right-6 z-50">
    <button id="chatbot-toggle" class="w-14 h-14 sm:w-16 sm:h-16 bg-gradient-to-r from-cyan-500 to-blue-600 rounded-full shadow-2xl flex items-center justify-center text-white hover:scale-110 transition-transform">
        <i data-lucide="message-circle" class="w-6 h-6 sm:w-8 sm:h-8" id="chatbot-icon"></i>
    </button>
    <div id="chatbot-window" class="hidden absolute bottom-16 right-0 sm:bottom-20 w-[calc(100vw-2rem)] sm:w-80 max-w-sm h-[calc(100vh-8rem)] sm:h-96 max-h-96 bg-white rounded-xl sm:rounded-2xl shadow-2xl border border-slate-200 flex flex-col">
        <div class="bg-gradient-to-r from-cyan-500 to-blue-600 text-white p-3 sm:p-4 rounded-t-xl sm:rounded-t-2xl flex items-center justify-between">
            <div class="flex items-center gap-2">
                <i data-lucide="bot" class="w-4 h-4 sm:w-5 sm:h-5"></i>
                <span class="font-bold text-sm sm:text-base">Asistente Virtual</span>
            </div>
            <button id="chatbot-close" class="text-white hover:text-slate-200">
                <i data-lucide="x" class="w-4 h-4 sm:w-5 sm:h-5"></i>
            </button>
        </div>
        <div id="chatbot-messages" class="flex-1 p-3 sm:p-4 overflow-y-auto space-y-3 sm:space-y-4">
            <div class="bg-slate-100 rounded-lg p-2 sm:p-3">
                <p class="text-xs sm:text-sm text-slate-700">¡Hola! Soy el asistente virtual de mapas del caribe. ¿En qué puedo ayudarte hoy?</p>
            </div>
        </div>
        <div class="p-3 sm:p-4 border-t border-slate-200">
            <div class="flex gap-2">
                <input type="text" id="chatbot-input" placeholder="Escribe tu mensaje..." 
                       class="flex-1 px-3 sm:px-4 py-2 text-sm sm:text-base border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-cyan-500">
                <button id="chatbot-send" class="bg-cyan-500 text-white px-3 sm:px-4 py-2 rounded-lg hover:bg-cyan-600 transition">
                    <i data-lucide="send" class="w-4 h-4"></i>
                </button>
            </div>
        </div>
    </div>
</div>

<script>
    // Chatbot functionality
    const chatbotToggle = document.getElementById('chatbot-toggle');
    const chatbotWindow = document.getElementById('chatbot-window');
    const chatbotClose = document.getElementById('chatbot-close');
    const chatbotSend = document.getElementById('chatbot-send');
    const chatbotInput = document.getElementById('chatbot-input');
    const chatbotMessages = document.getElementById('chatbot-messages');

    chatbotToggle.addEventListener('click', () => {
        chatbotWindow.classList.toggle('hidden');
        lucide.createIcons();
    });

    chatbotClose.addEventListener('click', () => {
        chatbotWindow.classList.add('hidden');
    });

    function addMessage(text, isUser = false) {
        const messageDiv = document.createElement('div');
        messageDiv.className = isUser 
            ? 'bg-cyan-500 text-white rounded-lg p-3 ml-auto max-w-[80%]' 
            : 'bg-slate-100 rounded-lg p-3 max-w-[80%]';
        messageDiv.innerHTML = `<p class="text-sm">${text}</p>`;
        chatbotMessages.appendChild(messageDiv);
        chatbotMessages.scrollTop = chatbotMessages.scrollHeight;
    }

    chatbotSend.addEventListener('click', () => {
        const message = chatbotInput.value.trim();
        if (message) {
            addMessage(message, true);
            chatbotInput.value = '';
            
            // Enviar mensaje al servidor
            fetch('send_chatbot_message.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: 'message=' + encodeURIComponent(message)
            }).catch(err => {
                console.log('Error al enviar mensaje:', err);
            });
            
            // Respuesta automática simple
            setTimeout(() => {
                addMessage('Gracias por tu mensaje. Nuestro equipo te responderá pronto. También puedes contactarnos por WhatsApp.');
            }, 500);
        }
    });

    chatbotInput.addEventListener('keypress', (e) => {
        if (e.key === 'Enter') {
            chatbotSend.click();
        }
    });

    // Inicializar iconos Lucide
    lucide.createIcons();
</script>
*/ ?>
</body>
</html>
