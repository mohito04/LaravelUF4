<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Classic Cars Hub</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-50 text-slate-900 min-h-screen font-sans antialiased">

<nav class="bg-white/80 backdrop-blur border-b border-slate-200 sticky top-0 z-50">
    <div class="max-w-7xl mx-auto px-4 flex items-center justify-between h-16">
        <a href="{{ route('home') }}" class="text-xl font-extrabold tracking-tight text-slate-900">
            Classic Cars Hub
            <span class="text-indigo-600">.</span>
        </a>
        <div class="flex items-center gap-6 text-sm">
            <a href="{{ route('cars.index') }}" class="text-slate-600 hover:text-slate-900 transition">Coches</a>
            <a href="{{ route('brands.index') }}" class="text-slate-600 hover:text-slate-900 transition">Marcas</a>
            @auth
                @can('admin')
                    <a href="{{ route('tags.index') }}" class="text-slate-600 hover:text-slate-900 transition">Etiquetas</a>
                @endcan
                <a href="{{ route('cars.create') }}" class="bg-indigo-600 hover:bg-indigo-500 text-white font-semibold px-4 py-1.5 rounded-full transition">+ Añadir coche</a>
                <a href="{{ route('profile.edit') }}" class="text-slate-700 hover:text-slate-900 font-semibold transition">{{ Auth::user()->name }}</a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="text-slate-500 hover:text-rose-600 transition">Salir</button>
                </form>
            @else
                <a href="{{ route('login') }}" class="text-slate-600 hover:text-slate-900 transition">Iniciar sesión</a>
                <a href="{{ route('register') }}" class="bg-indigo-600 hover:bg-indigo-500 text-white font-semibold px-4 py-1.5 rounded-full transition">Registrarse</a>
            @endauth
        </div>
    </div>
</nav>

<main class="max-w-7xl mx-auto px-4 py-8">
    @if(session('success'))
        <div class="mb-6 bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 rounded-xl">
            {{ session('success') }}
        </div>
    @endif
    @yield('content')
</main>

<footer class="border-t border-slate-200 text-center text-slate-500 py-6 text-sm mt-12">
    Classic Cars Hub &copy; {{ date('Y') }} — Mohamed Aouragh
</footer>
</body>
</html>
