<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-bold text-2xl text-gray-800 leading-tight">
                {{ __('Detail Penyewaan') }} #{{ $rental->id }}
            </h2>
            <a href="{{ route('rentals.index') }}"
                class="text-indigo-600 hover:text-indigo-900 font-bold text-sm flex items-center transition">
                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
                Kembali ke Riwayat
            </a>
        </div>
    </x-slot>

    <div class="py-12 bg-gray-50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @if(session('success'))
                <div class="mb-6 bg-green-500 text-white px-4 py-3 rounded-lg shadow-lg flex items-center justify-between">
                    <span>{{ session('success') }}</span>
                    <button onclick="this.parentElement.remove()">&times;</button>
                </div>
            @endif

            <div
                class="bg-white overflow-hidden shadow-xl sm:rounded-2xl border border-gray-100 grid grid-cols-1 md:grid-cols-3">

                <!-- Bike Info (Left Column) -->
                <div class="col-span-1 bg-gray-50 p-6 border-r border-gray-200">
                    <h3 class="text-lg font-bold text-gray-800 mb-4">Informasi Motor</h3>
                    <div class="rounded-xl overflow-hidden shadow-md mb-4 bg-white">
                        @if($rental->bike->image)
                            <img src="{{ asset('storage/' . $rental->bike->image) }}" alt="{{ $rental->bike->name }}"
                                class="w-full h-48 object-cover">
                        @else
                            <div
                                class="h-48 bg-gradient-to-br from-indigo-50 to-blue-100 flex items-center justify-center text-indigo-300">
                                <svg class="h-16 w-16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                        d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z">
                                    </path>
                                </svg>
                            </div>
                        @endif
                    </div>
                    <div class="space-y-2">
                        <p class="text-xl font-bold text-gray-900">{{ $rental->bike->name }}</p>
                        <p class="text-sm font-semibold text-indigo-600 uppercase tracking-wide">
                            {{ $rental->bike->type }}
                        </p>
                        <p class="text-gray-600 text-sm">Pemilik: <span
                                class="font-medium text-gray-900">{{ $rental->bike->owner->name }}</span></p>
                    </div>
                </div>

                <!-- Rental Info (Right Column) -->
                <div class="col-span-1 md:col-span-2 p-8">
                    <div class="flex justify-between items-start mb-8">
                        <div>
                            <h3 class="text-2xl font-bold text-gray-800">Detail Sewa</h3>
                            <label
                                class="block text-xs font-bold text-gray-400 uppercase tracking-wider mb-1">Penyewa</label>
                            <p class="text-lg font-bold text-gray-800">{{ $rental->user->name }}</p>
                            <p class="text-sm text-gray-500">{{ $rental->user->email }}</p>
                        </div>
                        <div class="bg-gray-50 p-4 rounded-xl">
                            <label class="block text-xs font-bold text-gray-400 uppercase tracking-wider mb-1">Total
                                Biaya</label>
                            <p class="text-2xl font-extrabold text-indigo-600">Rp
                                {{ number_format($rental->total_price, 0, ',', '.') }}
                            </p>
                            <p class="text-xs text-gray-500">
                                {{ $rental->start_date->diffInDays($rental->end_date) }} Hari x Rp
                                {{ number_format($rental->bike->price_per_day, 0, ',', '.') }}
                            </p>
                        </div>
                    </div>

                    <div
                        class="bg-indigo-50 p-4 rounded-xl border border-indigo-100 flex items-center justify-between mb-8">
                        <div>
                            <p class="text-sm text-indigo-800 font-bold">Tanggal Mulai</p>
                            <p class="text-lg text-indigo-900 font-semibold">{{ $rental->start_date->format('d M Y') }}
                            </p>
                        </div>
                        <div class="text-indigo-300">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
                            </svg>
                        </div>
                        <div class="text-right">
                            <p class="text-sm text-indigo-800 font-bold">Tanggal Selesai</p>
                            <p class="text-lg text-indigo-900 font-semibold">{{ $rental->end_date->format('d M Y') }}
                            </p>
                        </div>
                    </div>

                    <!-- Renter Actions -->
                    @if(Auth::user()->id === $rental->user_id)
                        @if($rental->status === 'pending')
                            <div class="border-t border-gray-100 pt-6 mb-6">
                                <h4 class="text-sm font-bold text-gray-900 mb-4">Aksi Penyewa</h4>
                                <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4">
                                    <p class="text-yellow-800 text-sm mb-3">Silakan lakukan pembayaran sebesar <strong>Rp
                                            {{ number_format($rental->total_price, 0, ',', '.') }}</strong> ke rekening owner,
                                        lalu konfirmasi pembayaran.</p>
                                    <form action="{{ route('rentals.update', $rental) }}" method="POST">
                                        @csrf
                                        @method('PUT')
                                        <input type="hidden" name="status" value="paid_confirmation">
                                        <button type="submit"
                                            class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded-lg shadow transition transform hover:-translate-y-0.5">
                                            Konfirmasi Pembayaran
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @elseif($rental->status === 'paid_confirmation')
                            <div class="bg-purple-50 border border-purple-200 rounded-lg p-4 mb-6 text-center">
                                <p class="text-purple-800 font-bold mb-4">Pembayaran telah dikonfirmasi. Menunggu verifikasi
                                    pemilik motor.</p>
                                <a href="{{ route('rentals.index') }}"
                                    class="inline-flex items-center text-sm font-bold text-indigo-600 hover:text-indigo-800">
                                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                                    </svg>
                                    Kembali ke Riwayat Sewa
                                </a>
                            </div>
                        @elseif($rental->status === 'active')
                            <div class="bg-green-50 border border-green-200 rounded-lg p-4 mb-6">
                                <p class="text-green-800 font-bold text-center">Selamat menikmati perjalananmu! Motor sedang
                                    disewa.</p>
                            </div>
                        @endif
                    @endif

                    <!-- Owner Actions -->
                    @if(Auth::user()->id === $rental->bike->user_id)
                        <div class="border-t border-gray-100 pt-6">
                            <h4 class="text-sm font-bold text-gray-900 mb-4">Aksi Pemilik</h4>
                            <div class="flex space-x-4">
                                @if($rental->status === 'pending' || $rental->status === 'paid_confirmation')
                                    <form action="{{ route('rentals.update', $rental) }}" method="POST">
                                        @csrf
                                        @method('PUT')
                                        <input type="hidden" name="status" value="active">
                                        <button type="submit"
                                            class="bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-6 rounded-lg shadow transition transform hover:-translate-y-0.5"
                                            onclick="return confirm('Terima pesanan ini?');">
                                            &#10003;
                                            {{ $rental->status === 'paid_confirmation' ? 'Verifikasi Pembayaran & Terima' : 'Terima Pesanan' }}
                                        </button>
                                    </form>
                                    <form action="{{ route('rentals.update', $rental) }}" method="POST">
                                        @csrf
                                        @method('PUT')
                                        <input type="hidden" name="status" value="cancelled">
                                        <button type="submit"
                                            class="bg-red-500 hover:bg-red-600 text-white font-bold py-2 px-6 rounded-lg shadow transition transform hover:-translate-y-0.5"
                                            onclick="return confirm('Tolak pesanan ini?');">
                                            &#10007; Tolak
                                        </button>
                                    </form>
                                @elseif($rental->status === 'active')
                                    <form action="{{ route('rentals.update', $rental) }}" method="POST">
                                        @csrf
                                        @method('PUT')
                                        <input type="hidden" name="status" value="completed">
                                        <button type="submit"
                                            class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-6 rounded-lg shadow transition transform hover:-translate-y-0.5"
                                            onclick="return confirm('Tandai selesai?');">
                                            &#10003; Selesaikan Sewa
                                        </button>
                                    </form>
                                @else
                                    <p class="text-gray-500 italic">Pesanan ini telah selesai atau dibatalkan.</p>
                                @endif
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>