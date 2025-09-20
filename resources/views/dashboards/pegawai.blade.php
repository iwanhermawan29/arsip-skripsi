<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard Pegawai') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Summary Cards -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                <div class="p-4 bg-blue-100 rounded-lg">
                    <h3 class="text-lg font-medium">Draft Saya</h3>
                    <p class="text-3xl font-bold">{{ $myDrafts }}</p>
                </div>
                <div class="p-4 bg-green-100 rounded-lg">
                    <h3 class="text-lg font-medium">Surat Dikirim</h3>
                    <p class="text-3xl font-bold">{{ $mySubmitted }}</p>
                </div>
            </div>

            <!-- Charts -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <h3 class="text-lg font-medium mb-4">Distribusi Jenis Surat</h3>
                    <canvas id="typeChartPegawai" height="200"></canvas>
                </div>
                <div>
                    <h3 class="text-lg font-medium mb-4">Surat per Bulan</h3>
                    <canvas id="monthlyChartPegawai" height="200"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        // Pie chart: masuk vs keluar
        const typeCtx = document.getElementById('typeChartPegawai').getContext('2d');
        new Chart(typeCtx, {
            type: 'pie',
            data: {
                labels: ['Masuk', 'Keluar'],
                datasets: [{
                    data: [{{ $typeCounts['in'] }}, {{ $typeCounts['out'] }}],
                }]
            },
            options: {
                responsive: false,
                animation: false
            }
        });

        // Bar chart: jumlah surat per bulan
        const monthlyCtx = document.getElementById('monthlyChartPegawai').getContext('2d');
        new Chart(monthlyCtx, {
            type: 'bar',
            data: {
                labels: {!! json_encode(array_keys($monthlyCounts)) !!},
                datasets: [{
                    label: 'Jumlah Surat',
                    data: {!! json_encode(array_values($monthlyCounts)) !!}
                }]
            },
            options: {
                responsive: false,
                animation: false,
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });
    </script>
</x-app-layout>
