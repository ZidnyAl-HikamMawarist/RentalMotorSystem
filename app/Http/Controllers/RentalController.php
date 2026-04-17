<?php

namespace App\Http\Controllers;

use App\Models\Bike;
use App\Models\Rental;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class RentalController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        $limit = $request->input('per_page', 10);
        $search = $request->input('search');

        $query = Rental::with(['bike', 'user']);

        // Role-based filtering
        if ($user->role === 'owner') {
            $query->whereHas('bike', function ($q) use ($user) {
                $q->where('user_id', $user->id);
            });
        } elseif ($user->role !== 'admin') {
            // Renter
            $query->where('user_id', $user->id);
        }

        // Search Logic
        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->whereHas('bike', function ($bq) use ($search) {
                    $bq->where('name', 'like', "%{$search}%");
                })
                    ->orWhereHas('user', function ($uq) use ($search) {
                        $uq->where('name', 'like', "%{$search}%");
                    })
                    ->orWhere('id', 'like', "%{$search}%");
            });
        }

        $rentals = $query->latest()->paginate($limit);

        return view('rentals.index', compact('rentals'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request)
    {
        $bike = null;
        if ($request->has('bike_id')) {
            $bike = Bike::findOrFail($request->bike_id);
        }
        return view('rentals.create', compact('bike'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'bike_id' => 'required|exists:bikes,id',
            'start_date' => 'required|date|after_or_equal:today',
            'end_date' => 'required|date|after:start_date',
        ]);

        $bike = Bike::findOrFail($request->bike_id);

        if ($bike->status !== 'available') {
            return back()->withErrors(['bike_id' => 'Motor tidak tersedia.']);
        }

        $start = Carbon::parse($request->start_date);
        $end = Carbon::parse($request->end_date);
        $days = $start->diffInDays($end) ?: 1;
        $totalPrice = $bike->price_per_day * $days;

        Auth::user()->rentals()->create([
            'bike_id' => $bike->id,
            'start_date' => $start,
            'end_date' => $end,
            'total_price' => $totalPrice,
            'status' => 'pending',
        ]);

        return redirect()->route('rentals.index')->with('success', 'Penyewaan berhasil dibuat, menunggu konfirmasi owner.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Rental $rental)
    {
        $user = Auth::user();
        // Allow if Renter (owner of rental) OR Owner (owner of bike) OR Admin
        if ($user->id !== $rental->user_id && $user->id !== $rental->bike->user_id && $user->role !== 'admin') {
            abort(403);
        }
        return view('rentals.show', compact('rental'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Rental $rental)
    {
        $user = Auth::user();

        // Check permissions: Owner (bike owner) OR Renter (rental owner - mostly for payment confirm)
        if ($user->id !== $rental->bike->user_id && $user->id !== $rental->user_id && $user->role !== 'admin') {
            abort(403);
        }

        // Renter Logic: Can only set to 'paid_confirmation'
        if ($user->id === $rental->user_id && $user->role !== 'admin' && $user->role !== 'owner') {
            // For simplicity, we just trust the input is 'paid_confirmation' or validate strict
            $validated = $request->validate([
                'status' => 'required|in:paid_confirmation',
            ]);
            $rental->update(['status' => 'paid_confirmation']); // Or custom column 'payment_status'
            return back()->with('success', 'Pembayaran dikonfirmasi! Tunggu owner verifikasi.');
        }

        // Owner Logic
        $validated = $request->validate([
            'status' => 'required|in:active,completed,cancelled',
        ]);

        $rental->update(['status' => $validated['status']]);

        // If active, mark bike as rented
        if ($validated['status'] === 'active') {
            $rental->bike->update(['status' => 'rented']);
        }
        // If completed or cancelled, mark bike as available
        elseif ($validated['status'] === 'completed' || $validated['status'] === 'cancelled') {
            $rental->bike->update(['status' => 'available']);
        }

        return back()->with('success', 'Status penyewaan berhasil diperbarui jadi ' . $validated['status']);
    }

    public function exportWord(Request $request)
    {
        // Only Admin or Owner allowed (though Owner probably wants only their bikes)
        if (Auth::user()->role === 'penyewa') {
            abort(403);
        }

        $user = Auth::user();
        $query = Rental::with(['bike', 'user']);

        if ($user->role === 'owner') {
            $query->whereHas('bike', function ($q) use ($user) {
                $q->where('user_id', $user->id);
            });
        }

        // Use the same search logic if needed, or just dump all latest
        $rentals = $query->latest()->get();

        $html = view('rentals.print', compact('rentals'))->render();

        return response($html)
            ->header('Content-Type', 'application/vnd.ms-word')
            ->header('Content-Disposition', 'attachment; filename="laporan_peminjaman.doc"');
    }
}
