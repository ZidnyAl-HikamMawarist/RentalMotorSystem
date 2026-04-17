<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-bold text-xl text-gray-800 leading-tight">
                {{ $bike->name }}
            </h2>
            <a href="{{ route('bikes.index') }}"
                class="text-indigo-600 hover:text-indigo-900 font-bold text-sm flex items-center transition bg-white px-3 py-1 rounded-md shadow-sm border border-gray-200">
                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
                Kembali ke Daftar
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    <div class="md:flex">
                        <div class="md:w-1/2">
                            @if($bike->image)
                                <img src="{{ asset('storage/' . $bike->image) }}" alt="{{ $bike->name }}"
                                    class="w-full h-auto rounded-lg shadow-md">
                            @else
                                <div class="w-full h-64 bg-gray-200 flex items-center justify-center rounded-lg">
                                    <span class="text-gray-400">No Image</span>
                                </div>
                            @endif
                        </div>
                        <div class="md:w-1/2 md:pl-8 mt-4 md:mt-0">
                            <h3 class="text-2xl font-bold text-gray-900 mb-2">{{ $bike->name }}</h3>
                            <p class="text-lg text-gray-600 mb-4">{{ $bike->type }}</p>
                            <p class="text-3xl font-bold text-indigo-600 mb-6">Rp
                                {{ number_format($bike->price_per_day, 0, ',', '.') }}<span
                                    class="text-base text-gray-500 font-normal"> / hari</span>
                            </p>

                            <div class="mb-6">
                                <span class="px-3 py-1 text-sm font-bold text-white uppercase rounded 
                                    {{ $bike->status === 'available' ? 'bg-green-500' : 'bg-red-500' }}">
                                    {{ $bike->status }}
                                </span>
                            </div>

                            @if(Auth::user()->role === 'penyewa' && $bike->status === 'available')
                                <a href="{{ route('rentals.create', ['bike_id' => $bike->id]) }}"
                                    class="block w-full text-center bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-3 px-4 rounded-lg shadow transition transform hover:-translate-y-0.5">
                                    Sewa Sekarang
                                </a>
                            @endif

                            <div class="mt-8 text-sm text-gray-500">
                                <p>Pemilik: {{ $bike->owner->name }}</p>
                                <p>Diposting: {{ $bike->created_at->diffForHumans() }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>