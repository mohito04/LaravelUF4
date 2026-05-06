<?php

namespace App\Http\Controllers;

use App\Models\Car;
use App\Models\Brand;
use App\Models\Tag;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CarController extends Controller
{
    public function index()
    {
        if (!Auth::check()) {
            $cars = Car::with('brand', 'tags')->latest()->limit(5)->get();
        } else {
            $cars = Car::with('brand', 'tags')->latest()->paginate(12);
        }
        return view('cars.index', compact('cars'));
    }

    public function show(Car $car)
    {
        $car->load('brand', 'tags', 'user');
        return view('cars.show', compact('car'));
    }

    public function create()
    {
        $brands = Brand::all();
        $tags = Tag::all();
        return view('cars.create', compact('brands', 'tags'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'modelo' => 'required|string|max:255',
            'año' => 'required|integer|min:1900|max:2024',
            'potencia' => 'required|integer|min:1',
            'brand_id' => 'required|exists:brands,id',
            'tags' => 'nullable|array',
            'tags.*' => 'exists:tags,id',
        ]);

        $car = Car::create([
            'modelo' => $request->modelo,
            'año' => $request->año,
            'potencia' => $request->potencia,
            'brand_id' => $request->brand_id,
            'user_id' => Auth::id(),
        ]);

        if ($request->tags) {
            $car->tags()->sync($request->tags);
        }

        return redirect()->route('cars.index')->with('success', 'Coche creado correctamente.');
    }

    public function edit(Car $car)
    {
        if (Auth::id() !== $car->user_id && Auth::id() !== 1) {
            abort(403);
        }
        $brands = Brand::all();
        $tags = Tag::all();
        return view('cars.edit', compact('car', 'brands', 'tags'));
    }

    public function update(Request $request, Car $car)
    {
        if (Auth::id() !== $car->user_id && Auth::id() !== 1) {
            abort(403);
        }

        $request->validate([
            'modelo' => 'required|string|max:255',
            'año' => 'required|integer|min:1900|max:2024',
            'potencia' => 'required|integer|min:1',
            'brand_id' => 'required|exists:brands,id',
            'tags' => 'nullable|array',
            'tags.*' => 'exists:tags,id',
        ]);

        $car->update($request->only('modelo', 'año', 'potencia', 'brand_id'));
        $car->tags()->sync($request->tags ?? []);

        return redirect()->route('cars.index')->with('success', 'Coche actualizado correctamente.');
    }

    public function destroy(Car $car)
    {
        if (Auth::id() !== $car->user_id && Auth::id() !== 1) {
            abort(403);
        }
        $car->delete();
        return redirect()->route('cars.index')->with('success', 'Coche eliminado correctamente.');
    }
}
