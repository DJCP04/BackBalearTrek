<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Baleartrek - Descubre las islas a pie</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 font-sans text-gray-900">

    <nav class="flex items-center justify-between px-8 py-6 bg-white shadow-sm">
        <div class="text-2xl font-bold text-indigo-600 tracking-tighter">
            BALEARTREK
        </div>
        <div class="space-x-6 flex items-center">
            <a href="#rutas" class="hover:text-indigo-600 transition">Rutas</a>
            <a href="#quedadas" class="hover:text-indigo-600 transition">Quedadas</a>
            @if (Route::has('login'))
                @auth
                    <a href="{{ url('/dashboard') }}" class="bg-indigo-600 text-white px-5 py-2 rounded-lg font-semibold hover:bg-indigo-700 transition">Panel Control</a>
                @else
                    <a href="{{ route('login') }}" class="text-gray-600 hover:text-indigo-600">Entrar</a>
                    <a href="{{ route('register') }}" class="bg-indigo-600 text-white px-5 py-2 rounded-lg font-semibold hover:bg-indigo-700 transition">Regístrate</a>
                @endauth
            @endif
        </div>
    </nav>

    <header class="relative bg-white pt-16 pb-32 overflow-hidden">
        <div class="max-w-7xl mx-auto px-6 grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
            <div>
                <h1 class="text-5xl lg:text-6xl font-extrabold text-gray-900 leading-tight mb-6">
                    Explora la belleza natural de las <span class="text-indigo-600">Islas Baleares</span>
                </h1>
                <p class="text-lg text-gray-600 mb-8">
                    Únete a nuestras rutas de senderismo guiadas. Descubre lugares mágicos, conoce gente nueva y conecta con la naturaleza en su estado puro.
                </p>
                <div class="flex space-x-4">
                    <a href="{{ route('register') }}" class="px-8 py-4 bg-indigo-600 text-white rounded-xl font-bold shadow-lg hover:bg-indigo-700 transform hover:-translate-y-1 transition">Empezar ahora</a>
                    <a href="#rutas" class="px-8 py-4 bg-white border border-gray-200 text-gray-700 rounded-xl font-bold hover:bg-gray-50 transition">Ver rutas</a>
                </div>
            </div>
            <div class="relative">
                <img src="https://images.unsplash.com/photo-1551632811-561732d1e306?auto=format&fit=crop&w=800&q=80" alt="Senderismo" class="rounded-3xl shadow-2xl rotate-2">
            </div>
        </div>
    </header>

    <section id="rutas" class="py-24 bg-gray-100">
        <div class="max-w-7xl mx-auto px-6 text-center">
            <h2 class="text-3xl font-bold mb-12">¿Por qué elegir Baleartrek?</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="bg-white p-8 rounded-2xl shadow-sm">
                    <div class="w-12 h-12 bg-indigo-100 text-indigo-600 rounded-lg flex items-center justify-center mb-6 mx-auto">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold mb-4">Rutas Exclusivas</h3>
                    <p class="text-gray-600">Acceso a senderos que solo los locales conocen.</p>
                </div>
                <div class="bg-white p-8 rounded-2xl shadow-sm">
                    <div class="w-12 h-12 bg-green-100 text-green-600 rounded-lg flex items-center justify-center mb-6 mx-auto">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold mb-4">Comunidad Activa</h3>
                    <p class="text-gray-600">Quedadas semanales para todos los niveles.</p>
                </div>
                <div class="bg-white p-8 rounded-2xl shadow-sm">
                    <div class="w-12 h-12 bg-yellow-100 text-yellow-600 rounded-lg flex items-center justify-center mb-6 mx-auto">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold mb-4">Seguridad</h3>
                    <p class="text-gray-600">Monitores expertos certificados en todas nuestras salidas.</p>
                </div>
            </div>
        </div>
    </section>

    <footer class="bg-white py-12 border-t border-gray-100 text-center text-gray-500 text-sm">
        &copy; 2026 Baleartrek. Todos los derechos reservados.
    </footer>

</body>
</html>