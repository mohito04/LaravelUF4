@extends('layouts.app')
@section('content')
<div class="max-w-md mx-auto">
    <h1 class="text-3xl font-extrabold text-slate-900 mb-8">Editar etiqueta</h1>
    <form method="POST" action="{{ route('tags.update', $tag) }}" class="bg-white border border-slate-200 rounded-2xl p-8 space-y-5">
        @csrf @method('PUT')
        <div>
            <label class="block text-sm text-slate-600 mb-1">Nombre *</label>
            <input type="text" name="name" value="{{ old('name', $tag->name) }}" class="w-full bg-white border border-slate-300 rounded-xl px-4 py-2.5 text-slate-900 focus:outline-none focus:ring-2 focus:ring-indigo-200 focus:border-indigo-400" required autofocus>
            @error('name') <p class="text-red-400 text-sm mt-1">{{ $message }}</p> @enderror
        </div>
        <div class="flex gap-3 pt-2">
            <button type="submit" class="bg-indigo-600 hover:bg-indigo-500 text-white font-bold px-6 py-2.5 rounded-xl transition">Guardar</button>
            <a href="{{ route('tags.index') }}" class="text-slate-600 hover:text-slate-900 px-4 py-2.5 transition">Cancelar</a>
        </div>
    </form>
</div>
@endsection
