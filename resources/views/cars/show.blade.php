@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-slate-900 to-slate-800 px-6 py-10">

    <div class="max-w-2xl mx-auto">

        <!-- Volver -->
        <a href="{{ route('cars.index') }}" 
           class="text-slate-400 hover:text-white text-sm mb-6 inline-block transition">
            ← Volver
        </a>

        <!-- Card -->
        <div class="bg-slate-900/70 backdrop-blur-xl border border-slate-700 rounded-3xl p-8 shadow-2xl">

            <p class="text-indigo-400 font-semibold uppercase tracking-widest text-sm mb-1">
                {{ $car->brand->name }}
            </p>

            <h1 class="text-4xl font-bold text-white mb-2">
                {{ $car->modelo }}
            </h1>

            <p class="text-slate-400 mb-8">
                {{ $car->año }}
            </p>

            <!-- Stats -->
            <div class="grid grid-cols-2 gap-4 mb-8">
                
                <div class="bg-slate-800 border border-slate-700 rounded-xl p-4">
                    <p class="text-xs text-slate-400 uppercase tracking-widest">Potencia</p>
                    <p class="text-2xl font-bold text-white">
                        {{ $car->potencia }} CV
                    </p>
                </div>

                <div class="bg-slate-800 border border-slate-700 rounded-xl p-4">
                    <p class="text-xs text-slate-400 uppercase tracking-widest">Propietario</p>
                    <p class="text-lg font-semibold text-white">
                        {{ $car->user->name }}
                    </p>
                </div>

            </div>

            <!-- Tags -->
            @if($car->tags->count())
            <div class="flex flex-wrap gap-2 mb-8">
                @foreach($car->tags as $tag)
                    <span class="bg-slate-800 text-slate-300 border border-slate-700 text-sm px-3 py-1 rounded-full">
                        {{ $tag->name }}
                    </span>
                @endforeach
            </div>
            @endif

            <!-- Acciones -->
            @auth
                @if(Auth::id() === $car->user_id || Auth::id() === 1)
                <div class="flex gap-3 pt-6 border-t border-slate-700">
                    
                    <a href="{{ route('cars.edit', $car) }}" 
                       class="bg-indigo-600 hover:bg-indigo-500 text-white font-semibold px-5 py-2.5 rounded-xl transition shadow-lg shadow-indigo-600/30">
                        Editar
                    </a>

                    <form method="POST" action="{{ route('cars.destroy', $car) }}" onsubmit="return confirm('¿Eliminar este coche?')">
                        @csrf 
                        @method('DELETE')
                        <button class="bg-rose-600 hover:bg-rose-500 text-white px-5 py-2.5 rounded-xl transition shadow-lg shadow-rose-600/30">
                            Eliminar
                        </button>
                    </form>

                </div>
                @endif
            @endauth

        </div>

    </div>
</div>
@endsection