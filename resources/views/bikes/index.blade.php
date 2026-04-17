<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-2xl text-gray-800 leading-tight">
            {{ __('Daftar Motor') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-gray-50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            @if(session('success'))
                <div class="mb-6 bg-green-500 text-white px-4 py-3 rounded-lg shadow-lg flex items-center justify-between" role="alert">
                    <span class="flex items-center">
                        <svg class="w-6 h-6 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        {{ session('success') }}
                    </span>
                    <button onclick="this.parentElement.remove()" class="text-white hover:text-gray-200">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </button>
                </div>
            @endif

            <div class="flex justify-between items-center mb-8">
                <h3 class="text-xl text-gray-700 font-semibold">Temukan Motor Impianmu</h3>
                @if(Auth::user()->role === 'owner')
                    <a href="{{ route('bikes.create') }}" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-3 px-6 rounded-full shadow-lg transition duration-300 transform hover:scale-105 flex items-center">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                        Tambah Motor
                    </a>
                @endif
            </div>

            <!-- Search and Filter -->
            <div class="mb-8 bg-white p-4 rounded-xl shadow-sm border border-gray-100">
                <form method="GET" action="{{ route('bikes.index') }}" class="flex flex-col md:flex-row gap-4 items-center justify-between">
                    <div class="flex-grow w-full md:w-auto">
                        <div class="relative">
                            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari motor..." class="w-full pl-4 pr-10 py-2 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500">
                        </div>
                    </div>
                    <div class="flex items-center gap-2 w-full md:w-auto">
                        <label for="per_page" class="text-sm text-gray-600 whitespace-nowrap">Tampilkan:</label>
                        <select name="per_page" id="per_page" onchange="this.form.submit()" class="border border-gray-300 rounded-lg py-2 pl-3 pr-8 focus:ring-indigo-500 focus:border-indigo-500 text-sm">
                            <option value="10" {{ request('per_page') == 10 ? 'selected' : '' }}>10</option>
                            <option value="20" {{ request('per_page') == 20 ? 'selected' : '' }}>20</option>
                            <option value="30" {{ request('per_page') == 30 ? 'selected' : '' }}>30</option>
                            <option value="40" {{ request('per_page') == 40 ? 'selected' : '' }}>40</option>
                            <option value="50" {{ request('per_page') == 50 ? 'selected' : '' }}>50</option>
                        </select>
                    </div>
                </form>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach($bikes as $bike)
                    <div class="bg-white rounded-2xl shadow-xl overflow-hidden hover:shadow-2xl transition duration-500 transform hover:-translate-y-2 flex flex-col h-full border border-gray-100">
                        
                        <!-- Image Section -->
                        <div class="relative h-56 bg-gray-200 group overflow-hidden">
                             @if($bike->image)
                                <img src="{{ asset('storage/' . $bike->image) }}" alt="{{ $bike->name }}" class="w-full h-full object-cover transition duration-700 group-hover:scale-110">
                             @else
                                <div class="flex items-center justify-center h-full bg-gradient-to-br from-indigo-50 to-blue-100 text-indigo-300">
                                    <svg class="h-20 w-20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                </div>
                             @endif
                             
                             <!-- Overlay Gradient -->
                             <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent opacity-0 group-hover:opacity-100 transition duration-300"></div>

                             <!-- Status Badge -->
                             <div class="absolute top-4 right-4">
                                 <span class="px-3 py-1 text-xs font-bold text-white uppercase tracking-wider rounded-full shadow-lg backdrop-blur-md
                                    {{ $bike->status === 'available' ? 'bg-green-500/90' : 
                                       ($bike->status === 'rented' ? 'bg-red-500/90' : 'bg-gray-500/90') }}">
                                     {{ $bike->status }}
                                 </span>
                             </div>
                        </div>

                        <!-- Content Section -->
                        <div class="p-6 flex-grow flex flex-col justify-between">
                            <div>
                                <div class="flex justify-between items-start mb-2">
                                    <h3 class="text-2xl font-bold text-gray-800 leading-tight hover:text-indigo-600 transition">{{ $bike->name }}</h3>
                                </div>
                                <p class="text-sm font-semibold text-indigo-500 uppercase tracking-wide mb-4 flex items-center">
                                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path></svg>
                                    {{ $bike->type }}
                                </p>
                            </div>

                            <div class="mt-4">
                                <div class="flex items-baseline mb-6">
                                    <span class="text-3xl font-extrabold text-gray-900">Rp {{ number_format($bike->price_per_day, 0, ',', '.') }}</span>
                                    <span class="ml-1 text-sm text-gray-500 font-medium">/ hari</span>
                                </div>

                                <div class="flex items-center justify-between border-t border-gray-100 pt-4">
                                    <a href="{{ route('bikes.show', $bike) }}" class="text-gray-600 hover:text-indigo-600 font-semibold text-sm flex items-center transition">
                                        Lihat Detail
                                        <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                                    </a>

                                    @if(Auth::user()->role === 'penyewa' && $bike->status === 'available')
                                        <a href="{{ route('rentals.create', ['bike_id' => $bike->id]) }}" class="inline-flex items-center px-5 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-bold rounded-lg shadow-md hover:shadow-lg transition transform hover:-translate-y-0.5">
                                            Sewa Sekarang
                                        </a>
                                    @elseif(Auth::user()->role === 'owner' && $bike->user_id === Auth::id())
                                        <div class="flex space-x-2">
                                            <a href="{{ route('bikes.edit', $bike) }}" class="p-2 bg-yellow-100 text-yellow-600 hover:bg-yellow-200 rounded-lg transition" title="Edit">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                                            </a>
                                            <form action="{{ route('bikes.destroy', $bike) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="p-2 bg-red-100 text-red-600 hover:bg-red-200 rounded-lg transition" title="Hapus">
                                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                                </button>
                                            </form>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="mt-12 flex justify-center">
                {{ $bikes->links() }}
            </div>
        </div>
    </div>
</x-app-layout>