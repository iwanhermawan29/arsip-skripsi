<!-- resources/views/kepala/dashboard.blade.php -->
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Dashboard Kepala
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                    <div class="p-4 bg-blue-100 rounded-lg">
                        <h3 class="text-lg font-medium">Total Arsip</h3>
                        <p class="text-3xl font-bold">{{ $totalArchived }}</p>
                    </div>
                    <div class="p-4 bg-green-100 rounded-lg">
                        <h3 class="text-lg font-medium">Surat Masuk</h3>
                        <p class="text-3xl font-bold">{{ $typeCounts['in'] }}</p>
                    </div>
                    <div class="p-4 bg-yellow-100 rounded-lg">
                        <h3 class="text-lg font-medium">Surat Keluar</h3>
                        <p class="text-3xl font-bold">{{ $typeCounts['out'] }}</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                    <div>
                        <canvas id="typeChart" height="300"></canvas>
                    </div>
                    <div>
                        <canvas id="monthlyChart" height="300"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        // Pie chart for type distribution (static)
        const typeCtx = document.getElementById('typeChart').getContext('2d');
        new Chart(typeCtx, {
            type: 'pie',
            data: {
                labels: ['Masuk', 'Keluar'],
                datasets: [{
                    data: [{{ $typeCounts['in'] }}, {{ $typeCounts['out'] }}],
                    backgroundColor: ['#3B82F6', '#FACC15'],
                }]
            },
            options: {
                responsive: false,
                animation: false,
                maintainAspectRatio: false
            }
        });

        // Bar chart for monthly archives (static)
        const monthlyCtx = document.getElementById('monthlyChart').getContext('2d');
        new Chart(monthlyCtx, {
            type: 'bar',
            data: {
                labels: {!! json_encode(array_keys($monthlyCounts)) !!},
                datasets: [{
                    label: 'Jumlah Arsip per Bulan',
                    data: {!! json_encode(array_values($monthlyCounts)) !!},
                }]
            },
            options: {
                responsive: false,
                animation: false,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });
    </script>
</x-app-layout>
