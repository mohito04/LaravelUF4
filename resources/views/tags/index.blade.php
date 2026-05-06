@extends('layouts.app')
@section('content')
<div class="flex items-center justify-between mb-8">
    <h1 class="text-3xl font-extrabold text-slate-900">Etiquetas</h1>
    <a href="{{ route('tags.create') }}" class="bg-indigo-600 hover:bg-indigo-500 text-white font-bold px-5 py-2 rounded-xl transition">+ Nueva etiqueta</a>
</div>
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
    @foreach($tags as $tag)
    <div class="bg-white border border-slate-200 hover:border-indigo-300 rounded-2xl p-5 flex items-center justify-between group transition hover:shadow-lg">
        <div>
            <h2 class="font-extrabold text-slate-900">{{ $tag->name }}</h2>
            <p class="text-slate-500 text-sm">{{ $tag->cars_count }} coches</p>
        </div>
        <div class="flex gap-2 opacity-0 group-hover:opacity-100 transition">
            <a href="{{ route('tags.edit', $tag) }}" class="bg-slate-100 hover:bg-indigo-600 hover:text-white text-slate-700 px-3 py-1 rounded-lg text-sm transition">Editar</a>
            <form method="POST" action="{{ route('tags.destroy', $tag) }}" onsubmit="return confirm('¿Eliminar?')">
                @csrf @method('DELETE')
                <button class="bg-slate-100 hover:bg-rose-600 hover:text-white text-slate-700 px-3 py-1 rounded-lg text-sm transition">Borrar</button>
            </form>
        </div>
    </div>
    @endforeach
</div>
<div class="mt-8">{{ $tags->links() }}</div>
@endsection
