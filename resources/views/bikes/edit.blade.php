<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-white leading-tight">
            {{ __('Edit Motor') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-lg sm:rounded-lg border-t-4 border-indigo-500">
                <div class="p-6 bg-white border-b border-gray-200">
                    <form action="{{ route('bikes.update', $bike) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <div class="grid grid-cols-1 gap-6">
                            <div>
                                <label for="name" class="block text-sm font-bold text-gray-700">Nama Motor</label>
                                <input type="text" name="name" id="name" value="{{ old('name', $bike->name) }}" required
                                    class="mt-1 focus:ring-indigo-500 focus:border-indigo-500 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md bg-gray-50">
                            </div>

                            <div>
                                <label for="type" class="block text-sm font-bold text-gray-700">Tipe / Model</label>
                                <input type="text" name="type" id="type" value="{{ old('type', $bike->type) }}" required
                                    class="mt-1 focus:ring-indigo-500 focus:border-indigo-500 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md bg-gray-50">
                            </div>

                            <div>
                                <label for="price_per_day" class="block text-sm font-bold text-gray-700">Harga Per Hari
                                    (Rp)</label>
                                <input type="number" name="price_per_day" id="price_per_day"
                                    value="{{ old('price_per_day', $bike->price_per_day) }}" required min="0"
                                    class="mt-1 focus:ring-indigo-500 focus:border-indigo-500 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md bg-gray-50">
                            </div>

                            <div>
                                <label for="status" class="block text-sm font-bold text-gray-700">Status</label>
                                <select name="status" id="status"
                                    class="mt-1 block w-full py-2 px-3 border border-gray-300 bg-white rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                                    <option value="available" {{ $bike->status == 'available' ? 'selected' : '' }}>
                                        Tersedia</option>
                                    <option value="rented" {{ $bike->status == 'rented' ? 'selected' : '' }}>Disewa
                                    </option>
                                    <option value="maintenance" {{ $bike->status == 'maintenance' ? 'selected' : '' }}>
                                        Perawatan</option>
                                </select>
                            </div>

                            <div>
                                <label class="block text-sm font-bold text-gray-700">Foto Saat Ini</label>
                                @if($bike->image)
                                    <div class="mt-2 mb-4">
                                        <img src="{{ asset('storage/' . $bike->image) }}" alt="Foto Motor"
                                            class="h-32 w-auto rounded-lg shadow-md">
                                    </div>
                                @else
                                    <p class="text-gray-500 text-sm italic mt-1">Belum ada foto.</p>
                                @endif

                                <label for="image" class="block text-sm font-bold text-gray-700 mt-4">Ganti Foto
                                    (Opsional)</label>
                                <input type="file" name="image" id="image"
                                    class="mt-1 focus:ring-indigo-500 focus:border-indigo-500 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md">
                            </div>

                            <div class="flex justify-between items-center mt-4">
                                <a href="{{ route('bikes.index') }}"
                                    class="text-gray-600 hover:text-gray-900 font-semibold">
                                    &larr; Kembali
                                </a>
                                <button type="submit"
                                    class="bg-indigo-600 border border-transparent rounded-md shadow-md py-2 px-6 inline-flex justify-center text-sm font-bold text-white hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transform transition hover:scale-105">
                                    Simpan Perubahan
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>