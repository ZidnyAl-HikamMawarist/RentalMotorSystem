<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-2xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-gray-50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            @if(Auth::user()->role === 'admin')
                <!-- Admin Dashboard -->
                <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
                    <!-- Stats Cards -->
                    <div class="bg-white overflow-hidden shadow-xl sm:rounded-xl p-6 border-l-4 border-indigo-500">
                        <div class="flex items-center">
                            <div class="p-3 rounded-full bg-indigo-100 text-indigo-500 mr-4">
                                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                            </div>
                            <div>
                                <p class="text-gray-500 text-sm font-bold uppercase">Total Users</p>
                                <p class="text-2xl font-extrabold text-gray-800">{{ $stats['total_users'] }}</p>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white overflow-hidden shadow-xl sm:rounded-xl p-6 border-l-4 border-green-500">
                         <div class="flex items-center">
                            <div class="p-3 rounded-full bg-green-100 text-green-500 mr-4">
                                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            </div>
                            <div>
                                <p class="text-gray-500 text-sm font-bold uppercase">Pendapatan</p>
                                <p class="text-xl font-extrabold text-gray-800">Rp {{ number_format($stats['total_revenue'] / 1000000, 1, ',', '.') }} Juta</p>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white overflow-hidden shadow-xl sm:rounded-xl p-6 border-l-4 border-yellow-500">
                         <div class="flex items-center">
                            <div class="p-3 rounded-full bg-yellow-100 text-yellow-500 mr-4">
                                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                            </div>
                            <div>
                                <p class="text-gray-500 text-sm font-bold uppercase">Total Sewa</p>
                                <p class="text-2xl font-extrabold text-gray-800">{{ $stats['total_rentals'] }}</p>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white overflow-hidden shadow-xl sm:rounded-xl p-6 border-l-4 border-red-500">
                         <div class="flex items-center">
                            <div class="p-3 rounded-full bg-red-100 text-red-500 mr-4">
                                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            </div>
                            <div>
                                <p class="text-gray-500 text-sm font-bold uppercase">Pending</p>
                                <p class="text-2xl font-extrabold text-gray-800">{{ $stats['pending_rentals'] }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Charts Section -->
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8">
                    <!-- Revenue Chart -->
                    <div class="bg-white overflow-hidden shadow-xl sm:rounded-2xl p-6">
                        <h3 class="text-lg font-bold text-gray-800 mb-4">Grafik Pendapatan Bulanan</h3>
                        <canvas id="revenueChart" height="200"></canvas>
                    </div>

                    <!-- Status Chart -->
                    <div class="bg-white overflow-hidden shadow-xl sm:rounded-2xl p-6">
                        <h3 class="text-lg font-bold text-gray-800 mb-4">Distribusi Status Sewa</h3>
                        <div class="h-64 flex justify-center">
                            <canvas id="statusChart"></canvas>
                        </div>
                    </div>
                </div>

                <!-- Recent Activity -->
                <div class="bg-white overflow-hidden shadow-xl sm:rounded-2xl">
                    <div class="p-6 border-b border-gray-100">
                        <h3 class="text-lg font-bold text-gray-800">Aktivitas Sewa Terbaru</h3>
                    </div>
                    <div class="overflow-x-auto">
                         <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase">ID</th>
                                    <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase">Penyewa</th>
                                    <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase">Motor</th>
                                    <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase">Status</th>
                                    <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase">Tanggal</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @forelse($latestRentals as $rental)
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">#{{ $rental->id }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ $rental->user->name }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $rental->bike->name }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                                {{ $rental->status === 'active' ? 'bg-green-100 text-green-800' : 
                                                   ($rental->status === 'pending' ? 'bg-yellow-100 text-yellow-800' : 'bg-gray-100 text-gray-800') }}">
                                                {{ ucfirst($rental->status) }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $rental->created_at->diffForHumans() }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="px-6 py-4 text-center text-gray-500">Belum ada aktivitas.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Scripts for Charts -->
                <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
                <script>
                    const ctxRevenue = document.getElementById('revenueChart').getContext('2d');
                    const revenueChart = new Chart(ctxRevenue, {
                        type: 'line',
                        data: {
                            labels: {!! json_encode($chartLabels) !!},
                            datasets: [{
                                label: 'Pendapatan (Rp)',
                                data: {!! json_encode($chartRevenue) !!},
                                borderColor: '#4F46E5', // Indigo 600
                                backgroundColor: 'rgba(79, 70, 229, 0.1)',
                                borderWidth: 3,
                                tension: 0.4,
                                fill: true,
                                pointBackgroundColor: '#fff',
                                pointBorderColor: '#4F46E5',
                                pointRadius: 5
                            }]
                        },
                        options: {
                            responsive: true,
                            plugins: {
                                legend: { display: false }
                            },
                            scales: {
                                y: {
                                    beginAtZero: true,
                                    grid: { color: '#f3f4f6' }
                                },
                                x: {
                                    grid: { display: false }
                                }
                            }
                        }
                    });

                    const ctxStatus = document.getElementById('statusChart').getContext('2d');
                    const statusChart = new Chart(ctxStatus, {
                        type: 'doughnut',
                        data: {
                            labels: ['Active', 'Pending', 'Completed', 'Cancelled'],
                            datasets: [{
                                data: [
                                    {{ $statusDistribution['active'] ?? 0 }},
                                    {{ $statusDistribution['pending'] ?? 0 }},
                                    {{ $statusDistribution['completed'] ?? 0 }},
                                    {{ $statusDistribution['cancelled'] ?? 0 }}
                                ],
                                backgroundColor: [
                                    '#10B981', // Emerald 500
                                    '#F59E0B', // Amber 500
                                    '#3B82F6', // Blue 500
                                    '#EF4444'  // Red 500
                                ],
                                hoverOffset: 4
                            }]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            plugins: {
                                legend: { position: 'bottom' }
                            }
                        }
                    });
                </script>

            @elseif(Auth::user()->role === 'owner')
                 <div class="bg-white shadow-xl sm:rounded-lg p-6 mb-6">
                    <h3 class="text-lg font-bold text-gray-800 mb-2">Selamat Datang, Partner!</h3>
                    <p class="text-gray-600">Kelola motor Anda di menu "Daftar Motor" dan pantau pesanan di "Riwayat Sewa".</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                     <div class="bg-white overflow-hidden shadow-xl sm:rounded-xl p-6 border-l-4 border-indigo-500">
                        <p class="text-gray-500 text-sm font-bold uppercase">Motor Saya</p>
                        <p class="text-3xl font-extrabold text-gray-800">{{ $myBikes }}</p>
                    </div>
                    <div class="bg-white overflow-hidden shadow-xl sm:rounded-xl p-6 border-l-4 border-green-500">
                        <p class="text-gray-500 text-sm font-bold uppercase">Total Disewa</p>
                        <p class="text-3xl font-extrabold text-gray-800">{{ $myRentalsCount }} <span class="text-sm font-normal text-gray-400">kali</span></p>
                    </div>
                     <div class="bg-white overflow-hidden shadow-xl sm:rounded-xl p-6 border-l-4 border-yellow-500">
                        <p class="text-gray-500 text-sm font-bold uppercase">Total Pendapatan</p>
                        <p class="text-2xl font-extrabold text-gray-800">Rp {{ number_format($myRevenue, 0, ',', '.') }}</p>
                    </div>
                </div>

            @else
                <!-- Renter Dashboard -->
                <div class="space-y-8">
                    <!-- Welcome Section -->
                    <div class="bg-white rounded-2xl shadow-xl p-8 border border-gray-200 flex flex-col md:flex-row items-center justify-between">
                        <div>
                            <h3 class="text-3xl font-extrabold mb-2 text-gray-900">Halo, {{ Auth::user()->name }}! 👋</h3>
                            <p class="text-gray-600 text-lg">Siap untuk petualangan baru hari ini?</p>
                        </div>
                        <a href="{{ route('bikes.index') }}" class="mt-6 md:mt-0 bg-indigo-600 text-white font-bold py-3 px-8 rounded-full shadow-lg hover:bg-indigo-700 transition transform hover:scale-105">
                            Cari Motor Sekarang
                        </a>
                    </div>

                    <!-- Stats Overview -->
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <div class="bg-white overflow-hidden shadow-xl sm:rounded-xl p-6 border-l-4 border-indigo-500 flex items-center">
                            <div class="p-3 rounded-full bg-indigo-100 text-indigo-500 mr-4">
                                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            </div>
                            <div>
                                <p class="text-gray-500 text-sm font-bold uppercase">Status Sewa</p>
                                <p class="text-lg font-bold text-gray-800">{{ $activeRental ? 'Aktif / Proses' : 'Tidak Ada' }}</p>
                            </div>
                        </div>
                        <div class="bg-white overflow-hidden shadow-xl sm:rounded-xl p-6 border-l-4 border-green-500 flex items-center">
                            <div class="p-3 rounded-full bg-green-100 text-green-500 mr-4">
                                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            </div>
                            <div>
                                <p class="text-gray-500 text-sm font-bold uppercase">Total Perjalanan</p>
                                <p class="text-2xl font-extrabold text-gray-800">{{ $totalTrips }}</p>
                            </div>
                        </div>
                        <div class="bg-white overflow-hidden shadow-xl sm:rounded-xl p-6 border-l-4 border-yellow-500 flex items-center">
                            <div class="p-3 rounded-full bg-yellow-100 text-yellow-500 mr-4">
                                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            </div>
                            <div>
                                <p class="text-gray-500 text-sm font-bold uppercase">Total Pengeluaran</p>
                                <p class="text-lg font-extrabold text-gray-800">Rp {{ number_format($totalSpent, 0, ',', '.') }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Active Rental / Promo -->
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                        <!-- Active Rental Card -->
                        <div class="bg-white overflow-hidden shadow-xl sm:rounded-2xl border border-gray-100">
                             <div class="p-6 border-b border-gray-200 bg-gray-50 flex justify-between items-center">
                                <h3 class="text-lg font-bold text-gray-800">Sewa Yang Sedang Berjalan</h3>
                                @if($activeRental)
                                    <span class="px-2 py-1 text-xs font-bold text-white uppercase rounded bg-indigo-500">{{ $activeRental->status }}</span>
                                @endif
                            </div>
                            <div class="p-6">
                                @if($activeRental)
                                    <div class="flex items-center mb-6">
                                        <div class="w-20 h-20 bg-gray-200 rounded-lg overflow-hidden mr-6 flex-shrink-0 shadow-sm border border-gray-100">
                                            @if($activeRental->bike->image)
                                                <img src="{{ asset('storage/' . $activeRental->bike->image) }}" class="w-full h-full object-cover">
                                            @else
                                                <div class="flex items-center justify-center h-full text-indigo-300">
                                                    <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                                </div>
                                            @endif
                                        </div>
                                        <div>
                                            <h4 class="text-xl font-bold text-gray-800 mb-1">{{ $activeRental->bike->name }}</h4>
                                            <p class="text-sm text-gray-500">{{ $activeRental->start_date->format('d M') }} - {{ $activeRental->end_date->format('d M Y') }}</p>
                                        </div>
                                    </div>
                                    <div class="flex justify-between items-center bg-gray-50 p-4 rounded-xl mb-6">
                                        <span class="text-sm text-gray-600 font-medium">Total Biaya</span>
                                        <span class="font-bold text-indigo-600 text-lg">Rp {{ number_format($activeRental->total_price, 0, ',', '.') }}</span>
                                    </div>
                                    <a href="{{ route('rentals.show', $activeRental) }}" class="block w-full text-center bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-3 rounded-xl transition shadow-md hover:shadow-lg transform hover:-translate-y-0.5">Lihat Detail</a>
                                @else
                                    <div class="text-center py-8">
                                        <div class="bg-indigo-50 rounded-full w-20 h-20 flex items-center justify-center mx-auto mb-6 text-indigo-400">
                                            <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                                        </div>
                                        <p class="text-gray-500 mb-6 font-medium">Tidak ada sewa aktif saat ini.</p>
                                        <a href="{{ route('bikes.index') }}" class="text-indigo-600 font-bold hover:underline hover:text-indigo-800 transition">Sewa Motor Sekarang &rarr;</a>
                                    </div>
                                @endif
                            </div>
                        </div>

                        <!-- Recent Activity -->
                        <div class="bg-white overflow-hidden shadow-xl sm:rounded-2xl border border-gray-100">
                            <div class="p-6 border-b border-gray-200 bg-gray-50">
                                <h3 class="text-lg font-bold text-gray-800">Aktivitas Terakhir</h3>
                            </div>
                            <div class="p-6">
                                <div class="space-y-6">
                                    @forelse($recentRentals as $rental)
                                        <div class="flex items-center justify-between border-b border-gray-100 pb-4 last:border-0 last:pb-0">
                                            <div class="flex items-center">
                                                <div class="p-3 bg-indigo-50 rounded-xl text-indigo-500 mr-4 shadow-sm">
                                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                                </div>
                                                <div>
                                                    <p class="text-base font-bold text-gray-900">{{ $rental->bike->name }}</p>
                                                    <p class="text-xs text-gray-500">{{ $rental->created_at->diffForHumans() }}</p>
                                                </div>
                                            </div>
                                            <span class="text-xs font-bold px-3 py-1 rounded-full {{ $rental->status === 'completed' ? 'bg-green-100 text-green-800' : 
                                                ($rental->status === 'active' ? 'bg-indigo-100 text-indigo-800' :
                                                ($rental->status === 'pending' ? 'bg-yellow-100 text-yellow-800' : 'bg-gray-100 text-gray-800')) }}">
                                                {{ ucfirst($rental->status) }}
                                            </span>
                                        </div>
                                    @empty
                                        <p class="text-gray-500 italic text-center text-sm py-4">Belum ada riwayat aktivitas.</p>
                                    @endforelse
                                </div>
                                <div class="mt-8 text-center pt-4 border-t border-gray-50">
                                    <a href="{{ route('rentals.index') }}" class="text-sm text-indigo-600 font-bold hover:text-indigo-800 transition">Lihat Semua Riwayat</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endif

        </div>
    </div>
</x-app-layout>
