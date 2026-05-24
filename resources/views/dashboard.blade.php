<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-2xl font-bold text-gray-800">
                    Dashboard CRM
                </h2>

                <p class="text-sm text-gray-500 mt-1">
                    Monitoring leads, deals, dan omzet penjualan
                </p>
            </div>

            <div class="text-sm text-gray-500">
                {{ now()->format('d M Y') }}
            </div>
        </div>
    </x-slot>

    <div class="py-8 bg-gray-100 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <!-- Statistic Cards -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">

                <!-- Total Omzet -->
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 hover:shadow-md transition">

                    <div class="flex items-center justify-between mb-4">

                        <div>
                            <p class="text-sm font-medium text-gray-500 uppercase tracking-wide">
                                Total Omzet
                            </p>

                            <h2 class="text-3xl font-bold text-emerald-600 mt-2">
                                Rp {{ number_format($totalOmzet ?? 0, 0, ',', '.') }}
                            </h2>
                        </div>

                        <div class="w-14 h-14 rounded-xl bg-emerald-100 flex items-center justify-center">
                            <svg xmlns="http://www.w3.org/2000/svg"
                                class="w-7 h-7 text-emerald-600"
                                fill="none"
                                viewBox="0 0 24 24"
                                stroke="currentColor">

                                <path stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M12 8c-1.657 0-3 1.12-3 2.5S10.343 13 12 13s3 1.12 3 2.5S13.657 18 12 18m0-10V6m0 12v-2" />
                            </svg>
                        </div>

                    </div>

                </div>

                <!-- Total Deal -->
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 hover:shadow-md transition">

                    <div class="flex items-center justify-between mb-4">

                        <div>
                            <p class="text-sm font-medium text-gray-500 uppercase tracking-wide">
                                Total Deal
                            </p>

                            <h2 class="text-3xl font-bold text-blue-600 mt-2">
                                {{ $totalDeal ?? 0 }}
                            </h2>

                            <span class="text-sm text-gray-500">
                                Transaksi berhasil
                            </span>
                        </div>

                        <div class="w-14 h-14 rounded-xl bg-blue-100 flex items-center justify-center">
                            <svg xmlns="http://www.w3.org/2000/svg"
                                class="w-7 h-7 text-blue-600"
                                fill="none"
                                viewBox="0 0 24 24"
                                stroke="currentColor">

                                <path stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M9 12l2 2 4-4" />
                            </svg>
                        </div>

                    </div>

                </div>

                <!-- Total Leads -->
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 hover:shadow-md transition">

                    <div class="flex items-center justify-between mb-4">

                        <div>
                            <p class="text-sm font-medium text-gray-500 uppercase tracking-wide">
                                Total Leads
                            </p>

                            <h2 class="text-3xl font-bold text-orange-500 mt-2">
                                {{ $totalLeads ?? 0 }}
                            </h2>

                            <span class="text-sm text-gray-500">
                                Kontak aktif
                            </span>
                        </div>

                        <div class="w-14 h-14 rounded-xl bg-orange-100 flex items-center justify-center">
                            <svg xmlns="http://www.w3.org/2000/svg"
                                class="w-7 h-7 text-orange-500"
                                fill="none"
                                viewBox="0 0 24 24"
                                stroke="currentColor">

                                <path stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M17 20h5V4H2v16h5m10 0v-4a3 3 0 00-3-3H10a3 3 0 00-3 3v4m10 0H7" />
                            </svg>
                        </div>

                    </div>

                </div>

            </div>

            <!-- Chart Section -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">

                <div class="px-6 py-5 border-b border-gray-100 flex items-center justify-between">

                    <div>
                        <h3 class="text-lg font-semibold text-gray-800">
                            Grafik Penjualan
                        </h3>

                        <p class="text-sm text-gray-500 mt-1">
                            Total omzet berdasarkan bulan
                        </p>
                    </div>

                </div>

                <div class="p-6">
                    <div class="relative w-full h-[400px]">
                        <canvas id="salesChart"></canvas>
                    </div>
                </div>

            </div>

        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {

            const ctx = document.getElementById('salesChart');

            new Chart(ctx, {
                type: 'bar',

                data: {
                    // Cukup panggil variabel aslinya langsung
                    labels: @json($chartLabels),

                    datasets: [{
                        label: 'Total Omzet (Rp)',

                        // Cukup panggil variabel aslinya langsung
                        data: @json($chartData),

                        borderWidth: 1,
                        borderRadius: 8,
                        backgroundColor: 'rgba(59, 130, 246, 0.7)',
                        borderColor: 'rgb(59, 130, 246)',
                        hoverBackgroundColor: 'rgba(37, 99, 235, 0.9)'
                    }]
                },

                options: {
                    responsive: true,
                    maintainAspectRatio: false,

                    plugins: {
                        legend: {
                            display: false
                        }
                    },

                    scales: {
                        x: {
                            grid: {
                                display: false
                            }
                        },

                        y: {
                            beginAtZero: true,

                            ticks: {
                                callback: function(value) {

                                    if (value >= 1000000000) {
                                        return 'Rp ' + (value / 1000000000) + ' M';
                                    }

                                    if (value >= 1000000) {
                                        return 'Rp ' + (value / 1000000) + ' Jt';
                                    }

                                    return value;
                                }
                            }
                        }
                    }
                }
            });

        });
    </script>
    <x-slot name="scripts">
    </x-slot>

</x-app-layout>