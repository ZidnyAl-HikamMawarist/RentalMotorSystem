<?php

namespace App\Http\Controllers;

use App\Models\Bike;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class BikeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Bike::query();
        $limit = $request->input('per_page', 10);
        $search = $request->input('search');

        // Search
        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('type', 'like', "%{$search}%");
            });
        }

        // Role restriction
        if (Auth::user()->role === 'penyewa' || !Auth::user()) {
            // For renters, show only available bikes unless searching specifically? 
            // Normally renters only want available. But if searching, maybe show rented too but disabled?
            // Let's stick to available for renters for simplicity, or all if we want them to see what's out there.
            // User instruction implied "available" before.
            $query->where('status', 'available');
        } elseif (Auth::user()->role === 'owner') {
            $query->where('user_id', Auth::id());
        }

        $bikes = $query->latest()->paginate($limit);

        return view('bikes.index', compact('bikes'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        if (Auth::user()->role !== 'owner' && Auth::user()->role !== 'admin') {
            abort(403);
        }
        return view('bikes.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        if (Auth::user()->role !== 'owner' && Auth::user()->role !== 'admin') {
            abort(403);
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|string|max:255',
            'price_per_day' => 'required|numeric|min:0',
            'status' => 'required|in:available,rented,maintenance',
            'image' => 'nullable|image|max:2048',
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('bikes', 'public');
        }

        Auth::user()->bikes()->create([
            'name' => $request->name,
            'type' => $request->type,
            'price_per_day' => $request->price_per_day,
            'status' => $request->status,
            'image' => $imagePath,
        ]);

        return redirect()->route('bikes.index')->with('success', 'Motor berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Bike $bike)
    {
        return view('bikes.show', compact('bike'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Bike $bike)
    {
        if (Auth::user()->id !== $bike->user_id && Auth::user()->role !== 'admin') {
            abort(403);
        }
        return view('bikes.edit', compact('bike'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Bike $bike)
    {
        if (Auth::user()->id !== $bike->user_id && Auth::user()->role !== 'admin') {
            abort(403);
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|string|max:255',
            'price_per_day' => 'required|numeric|min:0',
            'status' => 'required|in:available,rented,maintenance',
            'image' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('image')) {
            if ($bike->image) {
                Storage::disk('public')->delete($bike->image);
            }
            $bike->image = $request->file('image')->store('bikes', 'public');
        }

        $bike->update($request->only('name', 'type', 'price_per_day', 'status'));

        return redirect()->route('bikes.index')->with('success', 'Motor berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Bike $bike)
    {
        if (Auth::user()->id !== $bike->user_id && Auth::user()->role !== 'admin') {
            abort(403);
        }

        if ($bike->image) {
            Storage::disk('public')->delete($bike->image);
        }
        $bike->delete();

        return redirect()->route('bikes.index')->with('success', 'Motor berhasil dihapus!');
    }
}
