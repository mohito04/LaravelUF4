@extends('layouts.app')
@section('content')
<div>
    <a href="{{ route('brands.index') }}" class="text-gray-500 hover:text-amber-400 text-sm mb-6 inline-block transition">← Volver a marcas</a>
    <h1 class="text-4xl font-bold text-amber-400 mb-8">{{ $brand->name }}</h1>
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($brand->cars as $car)
        <a href="{{ route('cars.show', $car) }}" class="group bg-gray-900 border border-gray-800 hover:border-amber-500 rounded-2xl p-6 transition-all hover:-translate-y-1">
            <h2 class="text-xl font-bold text-white group-hover:text-amber-400 transition">{{ $car->modelo }}</h2>
            <p class="text-gray-400 text-sm mt-1">{{ $car->año }} · {{ $car->potencia }} CV</p>
            <div class="flex flex-wrap gap-2 mt-3">
                @foreach($car->tags as $tag)
                    <span class="bg-gray-800 text-gray-300 text-xs px-2 py-1 rounded-full">{{ $tag->name }}</span>
                @endforeach
            </div>
        </a>
        @empty
        <p class="text-gray-500">Esta marca no tiene coches registrados.</p>
        @endforelse
    </div>
</div>
@endsection
