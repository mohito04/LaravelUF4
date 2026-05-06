@extends('layouts.app')

@section('content')
<div class="min-h-screen flex items-center justify-center bg-gradient-to-br from-slate-900 to-slate-800 px-4">
    
    <div class="w-full max-w-md bg-slate-900/70 backdrop-blur-xl border border-slate-700 rounded-3xl shadow-2xl p-8">
        
        <h1 class="text-3xl font-bold text-white mb-6 text-center">
            Editar marca
        </h1>

        <form method="POST" action="{{ route('brands.update', $brand) }}" class="space-y-6">
            @csrf 
            @method('PUT')

            <div>
                <label class="block text-sm text-slate-400 mb-2">
                    Nombre de la marca *
                </label>

                <input 
                    type="text" 
                    name="name" 
                    value="{{ old('name', $brand->name) }}"
                    class="w-full bg-slate-800 border border-slate-700 rounded-xl px-4 py-3 text-white placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition"
                    required 
                    autofocus
                >

                @error('name') 
                    <p class="text-red-400 text-sm mt-2">{{ $message }}</p> 
                @enderror
            </div>

            <div class="flex items-center justify-between pt-4">
                
                <a href="{{ route('brands.index') }}" 
                   class="text-slate-400 hover:text-white transition">
                    Cancelar
                </a>

                <button 
                    type="submit" 
                    class="bg-indigo-600 hover:bg-indigo-500 text-white font-semibold px-6 py-3 rounded-xl transition shadow-lg shadow-indigo-600/30">
                    Guardar cambios
                </button>

            </div>
        </form>
    </div>

</div>
@endsection