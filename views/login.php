<div class="min-h-screen flex items-center justify-center bg-gray-50 py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-md w-full space-y-8 bg-white p-10 rounded-xl shadow-lg">
        <div class="text-center">
            <div class="bg-slate-900 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                <i data-lucide="user" class="w-8 h-8 text-white"></i>
            </div>
            <h2 class="mt-2 text-3xl font-extrabold text-gray-900">Iniciar Sesión</h2>
            <p class="mt-2 text-sm text-gray-600">
                O <a href="#" class="font-medium text-sky-600 hover:text-sky-500">regístrate gratis</a>
            </p>
        </div>
        <form class="mt-8 space-y-6" action="index.php?page=home" method="POST">
            <div class="rounded-md shadow-sm -space-y-px">
                <div>
                    <label for="email-address" class="sr-only">Correo electrónico</label>
                    <input id="email-address" name="email" type="email" autocomplete="email" required class="appearance-none rounded-none rounded-t-md relative block w-full px-3 py-3 border border-gray-300 placeholder-gray-500 text-gray-900 focus:outline-none focus:ring-sky-500 focus:border-sky-500 focus:z-10 sm:text-sm" placeholder="Correo electrónico">
                </div>
                <div>
                    <label for="password" class="sr-only">Contraseña</label>
                    <input id="password" name="password" type="password" autocomplete="current-password" required class="appearance-none rounded-none rounded-b-md relative block w-full px-3 py-3 border border-gray-300 placeholder-gray-500 text-gray-900 focus:outline-none focus:ring-sky-500 focus:border-sky-500 focus:z-10 sm:text-sm" placeholder="Contraseña">
                </div>
            </div>

            <div class="flex items-center justify-between">
                <div class="flex items-center">
                    <input id="remember-me" name="remember-me" type="checkbox" class="h-4 w-4 text-sky-600 focus:ring-sky-500 border-gray-300 rounded">
                    <label for="remember-me" class="ml-2 block text-sm text-gray-900"> Recordarme </label>
                </div>

                <div class="text-sm">
                    <a href="#" class="font-medium text-sky-600 hover:text-sky-500"> ¿Olvidaste tu contraseña? </a>
                </div>
            </div>

            <div>
                <button type="submit" class="group relative w-full flex justify-center py-3 px-4 border border-transparent text-sm font-medium rounded-md text-white bg-slate-900 hover:bg-slate-800 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-slate-500 transition">
                    <span class="absolute left-0 inset-y-0 flex items-center pl-3">
                        <i data-lucide="lock" class="h-5 w-5 text-slate-400 group-hover:text-slate-300"></i>
                    </span>
                    Ingresar
                </button>
            </div>
        </form>
    </div>
</div>
