@extends('layouts.app')

@section('content')
<div class="min-h-screen flex items-center justify-center bg-gradient-to-br from-slate-900 to-slate-800 px-4">

    <div class="w-full max-w-xl bg-slate-900/70 backdrop-blur-xl border border-slate-700 rounded-3xl shadow-2xl p-8">

        <h1 class="text-3xl font-bold text-white mb-6 text-center">
            Editar coche
        </h1>

        <form method="POST" action="{{ route('cars.update', $car) }}" class="space-y-6">
            @csrf 
            @method('PUT')

            <!-- Modelo -->
            <div>
                <label class="block text-sm text-slate-400 mb-2">Modelo *</label>
                <input type="text" name="modelo" value="{{ old('modelo', $car->modelo) }}"
                    class="w-full bg-slate-800 border border-slate-700 rounded-xl px-4 py-3 text-white focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition"
                    required>
                @error('modelo') 
                    <p class="text-red-400 text-sm mt-2">{{ $message }}</p> 
                @enderror
            </div>

            <!-- Año + Potencia -->
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm text-slate-400 mb-2">Año *</label>
                    <input type="number" name="año" value="{{ old('año', $car->año) }}"
                        class="w-full bg-slate-800 border border-slate-700 rounded-xl px-4 py-3 text-white focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition"
                        required>
                </div>

                <div>
                    <label class="block text-sm text-slate-400 mb-2">Potencia (CV) *</label>
                    <input type="number" name="potencia" value="{{ old('potencia', $car->potencia) }}"
                        class="w-full bg-slate-800 border border-slate-700 rounded-xl px-4 py-3 text-white focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition"
                        required>
                </div>
            </div>

            <!-- Marca -->
            <div>
                <label class="block text-sm text-slate-400 mb-2">Marca *</label>
                <select name="brand_id"
                    class="w-full bg-slate-800 border border-slate-700 rounded-xl px-4 py-3 text-white focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition"
                    required>
                    @foreach($brands as $brand)
                        <option value="{{ $brand->id }}" 
                            {{ old('brand_id', $car->brand_id) == $brand->id ? 'selected' : '' }}>
                            {{ $brand->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Tags -->
            <div>
                <label class="block text-sm text-slate-400 mb-3">Etiquetas</label>
                <div class="flex flex-wrap gap-2">
                    @foreach($tags as $tag)
                        <label class="flex items-center gap-2 bg-slate-800 border border-slate-700 rounded-xl px-3 py-2 cursor-pointer hover:border-indigo-500 transition">
                            <input type="checkbox" name="tags[]" value="{{ $tag->id }}" 
                                class="accent-indigo-500"
                                {{ in_array($tag->id, old('tags', $car->tags->pluck('id')->toArray())) ? 'checked' : '' }}>
                            <span class="text-sm text-slate-300">{{ $tag->name }}</span>
                        </label>
                    @endforeach
                </div>
            </div>

            <!-- Botones -->
            <div class="flex items-center justify-between pt-4">
                <a href="{{ route('cars.show', $car) }}" 
                   class="text-slate-400 hover:text-white transition">
                    Cancelar
                </a>

                <button type="submit" 
                    class="bg-indigo-600 hover:bg-indigo-500 text-white font-semibold px-6 py-3 rounded-xl transition shadow-lg shadow-indigo-600/30">
                    Guardar cambios
                </button>
            </div>

        </form>
    </div>

</div>
@endsection