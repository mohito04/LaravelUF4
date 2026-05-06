@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-slate-900 to-slate-800 px-6 py-10">

    <div class="max-w-6xl mx-auto">

        <!-- Header -->
        <div class="flex items-center justify-between mb-10">
            <h1 class="text-3xl font-bold text-white">
                Marcas
            </h1>

            @can('admin')
                <a href="{{ route('brands.create') }}" 
                   class="bg-indigo-600 hover:bg-indigo-500 text-white font-semibold px-5 py-2.5 rounded-xl transition shadow-lg shadow-indigo-600/30">
                    + Nueva marca
                </a>
            @endcan
        </div>

        <!-- Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($brands as $brand)
            <div class="bg-slate-900/70 backdrop-blur-xl border border-slate-700 rounded-2xl p-6 transition-all hover:shadow-xl hover:shadow-indigo-500/10 group">
                
                <div class="flex items-start justify-between">
                    
                    <div>
                        <h2 class="text-xl font-bold text-white group-hover:text-indigo-400 transition">
                            {{ $brand->name }}
                        </h2>

                        <p class="text-slate-400 text-sm mt-1">
                            {{ $brand->cars_count }} {{ Str::plural('coche', $brand->cars_count) }}
                        </p>
                    </div>

                    @can('admin')
                    <div class="flex gap-2 opacity-0 group-hover:opacity-100 transition">
                        <a href="{{ route('brands.edit', $brand) }}" 
                           class="bg-slate-800 hover:bg-indigo-600 hover:text-white text-slate-300 px-3 py-1.5 rounded-lg text-sm transition">
                            Editar
                        </a>

                        <form method="POST" action="{{ route('brands.destroy', $brand) }}" onsubmit="return confirm('¿Eliminar esta marca?')">
                            @csrf @method('DELETE')
                            <button class="bg-slate-800 hover:bg-rose-600 hover:text-white text-slate-300 px-3 py-1.5 rounded-lg text-sm transition">
                                Borrar
                            </button>
                        </form>
                    </div>
                    @endcan

                </div>

                <a href="{{ route('brands.show', $brand) }}" 
                   class="inline-block mt-5 text-indigo-400 hover:text-indigo-300 text-sm font-semibold transition">
                    Ver coches →
                </a>

            </div>
            @endforeach
        </div>

        <!-- Paginación -->
        <div class="mt-10">
            {{ $brands->links() }}
        </div>

    </div>
</div>
@endsection