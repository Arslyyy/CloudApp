<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Cloud Storage Dashboard
        </h2>
    </x-slot>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            {{-- STAT CARDS --}}
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">

                <div class="bg-white p-5 rounded shadow">
                    <h3 class="text-sm text-gray-500">Total Images</h3>
                    <p class="text-2xl font-bold">{{ $totalImages }}</p>
                </div>

                <div class="bg-white p-5 rounded shadow">
                    <h3 class="text-sm text-gray-500">Uploaded Today</h3>
                    <p class="text-2xl font-bold">{{ $todayUploads }}</p>
                </div>

                <div class="bg-white p-5 rounded shadow">
                    <h3 class="text-sm text-gray-500">Last 7 Days Upload</h3>
                    <p class="text-2xl font-bold">{{ $last7Days }}</p>
                </div>

                <div class="bg-white p-5 rounded shadow">
                    <h3 class="text-sm text-gray-500">Total Storage Used</h3>
                    <p class="text-2xl font-bold">
                        {{ number_format($totalStorageMB, 4) }} MB
                    </p>
                </div>

            </div>

            {{-- CHART --}}
            <div class="bg-white p-6 rounded shadow">
                <h3 class="text-lg font-semibold mb-4">
                    Upload Activity (Last 7 Days)
                </h3>

                <canvas id="uploadChart" height="100"></canvas>
            </div>

        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {

            const labels = {!! json_encode($uploadsPerDay->pluck('date')) !!};
            const uploadData = {!! json_encode($uploadsPerDay->pluck('total')) !!};

            const ctx = document.getElementById('uploadChart').getContext('2d');

            new Chart(ctx, {
                type: 'line',
                data: {
                    labels: labels,
                    datasets: [{
                        label: 'Uploads per Day',
                        data: uploadData,
                        borderWidth: 2,
                        fill: false
                    }]
                },
                options: {
                    responsive: true,
                    scales: {
                        y: {
                            beginAtZero: true,
                            precision: 0
                        }
                    }
                }
            });

        });
    </script>

</x-app-layout>
