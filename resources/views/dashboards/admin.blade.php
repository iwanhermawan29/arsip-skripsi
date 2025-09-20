<!-- resources/views/admin/dashboard.blade.php -->
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Dashboard Admin
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <!-- Info Cards -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                    <div class="p-4 bg-indigo-100 rounded-lg">
                        <h3 class="text-lg font-medium">Surat Dikirim</h3>
                        <p class="text-3xl font-bold">{{ $submittedCount }}</p>
                    </div>
                    <div class="p-4 bg-green-100 rounded-lg">
                        <h3 class="text-lg font-medium">Arsip Disetujui</h3>
                        <p class="text-3xl font-bold">{{ $archivedCount }}</p>
                    </div>
                    <div class="p-4 bg-yellow-100 rounded-lg">
                        <h3 class="text-lg font-medium">Total Pengguna</h3>
                        <p class="text-3xl font-bold">{{ $userCount }}</p>
                    </div>
                </div>

                <!-- Charts -->
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                    <div class="p-4 bg-white rounded-lg shadow">
                        <h4 class="font-medium mb-2">Distribusi Tipe Surat</h4>
                        <canvas id="adminTypeChart" height="200"></canvas>
                    </div>
                    <div class="p-4 bg-white rounded-lg shadow">
                        <h4 class="font-medium mb-2">Surat per Bulan</h4>
                        <canvas id="adminMonthlyChart" height="200"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        // Pie chart for admin type distribution
        const adminTypeCtx = document.getElementById('adminTypeChart').getContext('2d');
        new Chart(adminTypeCtx, {
            type: 'pie',
            data: {
                labels: ['Masuk', 'Keluar'],
                datasets: [{
                    data: [{{ $typeCounts['in'] }}, {{ $typeCounts['out'] }}],
                    backgroundColor: ['#6366F1', '#FBBF24'],
                }]
            },
            options: {
                responsive: false,
                maintainAspectRatio: false,
                animation: false
            }
        });

        // Bar chart for admin monthly submissions
        const adminMonthlyCtx = document.getElementById('adminMonthlyChart').getContext('2d');
        new Chart(adminMonthlyCtx, {
            type: 'bar',
            data: {
                labels: {!! json_encode(array_keys($monthlyCounts)) !!},
                datasets: [{
                    label: 'Surat per Bulan',
                    data: {!! json_encode(array_values($monthlyCounts)) !!},
                }]
            },
            options: {
                responsive: false,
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
