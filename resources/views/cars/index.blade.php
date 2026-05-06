@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-slate-900 to-slate-800 px-6 py-10">

    <div class="max-w-6xl mx-auto">

        <!-- Header -->
        <div class="flex items-center justify-between mb-10">
            
            <h1 class="text-3xl font-bold text-white">
                Coches clásicos
            </h1>

            @guest
                <div class="bg-indigo-500/10 border border-indigo-500/30 text-indigo-300 px-4 py-2 rounded-xl text-sm">
                    Mostrando 5 coches. 
                    <a href="{{ route('register') }}" class="underline font-semibold hover:text-white transition">
                        Regístrate
                    </a> 
                    para ver todos.
                </div>
            @endguest

            @auth
                <a href="{{ route('cars.create') }}" 
                   class="bg-indigo-600 hover:bg-indigo-500 text-white font-semibold px-5 py-2.5 rounded-xl transition shadow-lg shadow-indigo-600/30">
                    + Nuevo coche
                </a>
            @endauth

        </div>

        <!-- Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($cars as $car)
            <a href="{{ route('cars.show', $car) }}" 
               class="group bg-slate-900/70 backdrop-blur-xl border border-slate-700 rounded-2xl p-6 transition-all duration-200 hover:-translate-y-1 hover:shadow-xl hover:shadow-indigo-500/10">

                <div class="flex items-start justify-between mb-3">
                    
                    <div>
                        <p class="text-xs text-indigo-400 font-semibold uppercase tracking-widest">
                            {{ $car->brand->name }}
                        </p>

                        <h2 class="text-xl font-bold text-white group-hover:text-indigo-400 transition">
                            {{ $car->modelo }}
                        </h2>
                    </div>

                    <span class="text-slate-400 text-sm">
                        {{ $car->año }}
                    </span>
                </div>

                <p class="text-slate-400 text-sm mb-4">
                    {{ $car->potencia }} CV
                </p>

                <div class="flex flex-wrap gap-2">
                    @foreach($car->tags as $tag)
                        <span class="bg-slate-800 text-slate-300 text-xs px-2 py-1 rounded-full border border-slate-700">
                            {{ $tag->name }}
                        </span>
                    @endforeach
                </div>

            </a>
            @endforeach
        </div>

        <!-- Paginación -->
        @auth
            <div class="mt-10">
                {{ $cars->links() }}
            </div>
        @endauth

    </div>
</div>
@endsection