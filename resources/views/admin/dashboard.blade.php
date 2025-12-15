@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Dashboard</h1>
        <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">Overview of your products and categories.</p>
    </div>

    <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4 mb-8">
        <div class="overflow-hidden rounded-xl bg-white shadow-sm ring-1 ring-gray-900/5 dark:bg-gray-800 dark:ring-gray-700">
            <div class="px-4 py-5 sm:p-6">
                <dt class="text-sm font-medium text-gray-500 truncate dark:text-gray-400">Total Products</dt>
                <dd class="mt-2 text-3xl font-semibold text-gray-900 dark:text-white">{{ $totalProducts }}</dd>
            </div>
        </div>

        <div class="overflow-hidden rounded-xl bg-white shadow-sm ring-1 ring-gray-900/5 dark:bg-gray-800 dark:ring-gray-700">
            <div class="px-4 py-5 sm:p-6">
                <dt class="text-sm font-medium text-gray-500 truncate dark:text-gray-400">Active Products</dt>
                <dd class="mt-2 text-3xl font-semibold text-emerald-600 dark:text-emerald-400">{{ $enabledProducts }}</dd>
            </div>
        </div>

        <div class="overflow-hidden rounded-xl bg-white shadow-sm ring-1 ring-gray-900/5 dark:bg-gray-800 dark:ring-gray-700">
            <div class="px-4 py-5 sm:p-6">
                <dt class="text-sm font-medium text-gray-500 truncate dark:text-gray-400">Inactive Products</dt>
                <dd class="mt-2 text-3xl font-semibold text-amber-600 dark:text-amber-400">{{ $disabledProducts }}</dd>
            </div>
        </div>

        <div class="overflow-hidden rounded-xl bg-white shadow-sm ring-1 ring-gray-900/5 dark:bg-gray-800 dark:ring-gray-700">
            <div class="px-4 py-5 sm:p-6">
                <dt class="text-sm font-medium text-gray-500 truncate dark:text-gray-400">Categories</dt>
                <dd class="mt-2 text-3xl font-semibold text-indigo-600 dark:text-indigo-400">{{ $totalCategories }}</dd>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 gap-8 lg:grid-cols-2">
        
        <div class="overflow-hidden rounded-xl bg-white shadow-sm ring-1 ring-gray-900/5 dark:bg-gray-800 dark:ring-gray-700">
            <div class="px-4 py-5 sm:p-6">
                <h2 class="text-sm font-medium text-gray-900 dark:text-white">Products Status</h2>
                <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">Enabled vs Disabled products.</p>
                <div class="mt-4 h-64">
                    <canvas id="productsStatusChart"></canvas>
                </div>
            </div>
        </div>

        <!-- Bar Chart -->
        <div class="overflow-hidden rounded-xl bg-white shadow-sm ring-1 ring-gray-900/5 dark:bg-gray-800 dark:ring-gray-700">
            <div class="px-4 py-5 sm:p-6">
                <h2 class="text-sm font-medium text-gray-900 dark:text-white">Products per Category</h2>
                <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">Distribution of products across categories.</p>
                <div class="mt-4 h-64">
                    <canvas id="productsPerCategoryChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const isDark = document.documentElement.classList.contains('dark');
            const textColor = isDark ? '#e5e7eb' : '#374151'; // gray-200 : gray-700
            
            // Simple helper to update chart colors on theme toggle if needed (requires more complex logic to watch changes)
            // For now, static init based on current mode is a good start, or generic colors.
            // Chart.js defaults usually read well enough on dark/light if we stick to non-black text.
            Chart.defaults.color = textColor;
            Chart.defaults.borderColor = isDark ? '#374151' : '#e5e7eb';

            const statusCtx = document.getElementById('productsStatusChart').getContext('2d');
            const perCategoryCtx = document.getElementById('productsPerCategoryChart').getContext('2d');

            const enabled = {{ $enabledProducts }};
            const disabled = {{ $disabledProducts }};

            new Chart(statusCtx, {
                type: 'pie',
                data: {
                    labels: ['Enabled', 'Disabled'],
                    datasets: [{
                        data: [enabled, disabled],
                        backgroundColor: ['#22c55e', '#9ca3af'], // emerald-500, gray-400
                        borderWidth: 0, // removed border to avoid white lines in dark mode
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: { color: textColor }
                        }
                    }
                }
            });

            const categoryLabels = @json($categoryLabels);
            const categoryCounts = @json($categoryCounts);

            new Chart(perCategoryCtx, {
                type: 'bar',
                data: {
                    labels: categoryLabels,
                    datasets: [{
                        label: 'Products',
                        data: categoryCounts,
                        backgroundColor: '#6366f1', // indigo-500
                        borderRadius: 4,
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                precision: 0,
                                color: textColor
                            },
                            grid: {
                                color: isDark ? '#374151' : '#e5e7eb'
                            }
                        },
                        x: {
                            ticks: {
                                color: textColor
                            },
                            grid: {
                                display: false
                            }
                        }
                    },
                    plugins: {
                        legend: {
                            display: false,
                        }
                    }
                }
            });
        });
    </script>
@endsection
