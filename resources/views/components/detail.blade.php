@php
    $machines = [
        ['name' => 'Machine 1', 'total_output' => '8,150', 'detail' => 'Online', 'hourly' => [320,340,350,330,360,380,400,420,430,380,390,410,430,440,360,340,310,300,290,280,260,250,240,270]],
        ['name' => 'Machine 2', 'total_output' => '7,930', 'detail' => 'Online', 'hourly' => [300,320,330,310,340,360,380,400,410,370,380,400,420,430,350,330,300,290,280,270,260,250,240,260]],
        ['name' => 'Machine 3', 'total_output' => '6,540', 'detail' => 'Maintenance', 'hourly' => [240,260,270,250,280,300,320,330,340,300,310,330,340,350,290,270,250,240,230,220,210,200,190,200]],
        ['name' => 'Machine 4', 'total_output' => '9,210', 'detail' => 'Online', 'hourly' => [360,380,390,370,400,420,440,460,470,410,420,440,460,470,390,370,350,340,330,320,310,300,290,320]],
        ['name' => 'Machine 5', 'total_output' => '5,780', 'detail' => 'Idle', 'hourly' => [220,240,250,230,260,280,300,310,320,280,290,310,320,330,270,250,230,220,210,200,190,180,170,200]],
        ['name' => 'Machine 6', 'total_output' => '8,470', 'detail' => 'Online', 'hourly' => [320,340,350,330,360,380,400,420,430,390,400,420,440,450,370,350,330,320,310,300,290,280,310]],
        ['name' => 'Machine 7', 'total_output' => '7,120', 'detail' => 'Online', 'hourly' => [260,280,290,270,300,320,340,360,370,330,340,360,380,390,310,290,270,260,250,240,230,220,210,230]],
        ['name' => 'Machine 8', 'total_output' => '6,900', 'detail' => 'Offline', 'hourly' => [250,260,270,250,280,300,320,340,350,310,320,340,360,370,290,270,250,240,230,220,210,200,190,220]],
        ['name' => 'Machine 9', 'total_output' => '8,330', 'detail' => 'Online', 'hourly' => [320,340,350,330,360,380,400,420,430,390,400,420,440,450,370,350,330,320,310,300,290,280,310]],
        ['name' => 'Machine 10', 'total_output' => '7,450', 'detail' => 'Online', 'hourly' => [280,300,310,290,320,340,360,380,390,350,360,380,400,410,330,310,290,280,270,260,250,240,270]],
    ];
@endphp

<div class="p-6 space-y-6">
    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-5">
        @foreach ($machines as $machine)
            <div class="rounded-2xl border border-gray-200/70 bg-white/80 p-5 shadow-sm backdrop-blur transition hover:shadow-lg dark:border-gray-700/70 dark:bg-gray-900/80">
                <div class="flex items-center justify-between gap-4">
                    <div>
                        <p class="text-sm font-semibold text-gray-500 dark:text-gray-400">Nama Machine</p>
                        <p class="mt-1 text-xl font-semibold text-gray-900 dark:text-white">{{ $machine['name'] }}</p>
                    </div>
                    <span class="inline-flex items-center rounded-full bg-blue-100 px-3 py-1 text-xs font-semibold text-blue-700 dark:bg-blue-900/30 dark:text-blue-300">{{ $machine['detail'] }}</span>
                </div>

                <div class="mt-6">
                    <p class="text-sm uppercase tracking-[0.2em] text-gray-400 dark:text-gray-500">Total Output</p>
                    <p class="mt-2 text-3xl font-bold text-gray-900 dark:text-white">{{ $machine['total_output'] }}</p>
                </div>

                <div class="mt-5 flex items-center justify-between text-sm text-gray-500 dark:text-gray-400">
                    <span class="font-medium">Detail</span>
                    <button type="button"
                        class="detail-view-button rounded-full bg-gray-100 px-3 py-1 text-xs font-semibold uppercase text-gray-600 hover:bg-gray-200 dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-gray-700"
                        data-name="{{ $machine['name'] }}"
                        data-detail="{{ $machine['detail'] }}"
                        data-total-output="{{ $machine['total_output'] }}"
                        data-hourly='@json($machine['hourly'])'>
                        View
                    </button>
                </div>
            </div>
        @endforeach
    </div>
</div>

<div id="machine-detail-modal" class="fixed inset-0 z-50 hidden items-center justify-center p-4 bg-black/40">
    <div class="relative w-full max-w-4xl rounded-3xl bg-white p-6 shadow-2xl dark:bg-gray-900">
        <button type="button" id="close-machine-detail" class="absolute right-4 top-4 rounded-full bg-gray-100 p-2 text-gray-600 hover:bg-gray-200 dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-gray-700">
            <span class="sr-only">Close</span>
            ✕
        </button>

        <div class="mb-4 flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-xl font-semibold text-gray-900 dark:text-white" id="machine-detail-name">Machine Detail</h2>
                <p class="text-sm text-gray-500 dark:text-gray-400" id="machine-detail-status">Status</p>
            </div>
            <div class="rounded-2xl bg-gray-100 px-4 py-2 text-sm font-semibold text-gray-700 dark:bg-gray-800 dark:text-gray-200" id="machine-detail-total">Total Output</div>
        </div>

        <div class="grid gap-4 lg:grid-cols-[minmax(180px,280px)_1fr]">
            <div class="rounded-3xl border border-gray-200/70 bg-gray-50 p-4 dark:border-gray-700/70 dark:bg-gray-950/60">
                <p class="text-sm uppercase tracking-[0.2em] text-gray-500 dark:text-gray-400">Grafik output per jam</p>
                <div class="mt-5 space-y-3 text-sm text-gray-600 dark:text-gray-300">
                    <p>Detail setiap jam akan tampil di sini.</p>
                    <p>Gunakan tombol tutup untuk kembali ke daftar mesin.</p>
                </div>
            </div>

            <div>
                <div class="mb-4 flex items-center justify-between">
                    <span class="text-sm font-semibold text-gray-500 uppercase tracking-[0.18em] dark:text-gray-400">Output jam</span>
                    <span class="text-xs text-gray-400 dark:text-gray-500">00 - 23</span>
                </div>
                <div id="machine-hourly-chart" class="rounded-3xl border border-gray-200/70 bg-white p-3 dark:border-gray-700/70 dark:bg-gray-950/60" style="min-height: 18rem;"></div>
                <div class="mt-4 grid grid-cols-3 text-xs text-gray-400 dark:text-gray-500">
                    @for ($hour = 0; $hour < 24; $hour += 8)
                        <span>{{ str_pad($hour, 2, '0', STR_PAD_LEFT) }}:00</span>
                    @endfor
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const modal = document.getElementById('machine-detail-modal');
        const nameEl = document.getElementById('machine-detail-name');
        const statusEl = document.getElementById('machine-detail-status');
        const totalEl = document.getElementById('machine-detail-total');
        const chartEl = document.getElementById('machine-hourly-chart');
        const buttons = document.querySelectorAll('.detail-view-button');
        const closeButton = document.getElementById('close-machine-detail');
        let hourlyChart = null;

        function renderHourlyChart(hourly) {
            const options = {
                chart: {
                    type: 'bar',
                    height: 320,
                    toolbar: { show: false },
                    animations: { enabled: true },
                },
                plotOptions: {
                    bar: {
                        borderRadius: 8,
                        columnWidth: '60%',
                        endingShape: 'rounded',
                    },
                },
                dataLabels: {
                    enabled: true,
                    formatter: (val) => val,
                    style: { colors: ['#ffffff'], fontSize: '10px', fontWeight: '600' },
                    offsetY: -6,
                },
                stroke: {
                    show: true,
                    width: 2,
                    colors: ['transparent'],
                },
                series: [
                    { name: 'Output', data: hourly }
                ],
                xaxis: {
                    categories: Array.from({ length: 24 }, (_, index) => `${String(index).padStart(2, '0')}:00`),
                    labels: { rotate: -45, style: { fontSize: '11px', colors: '#6b7280' } },
                },
                yaxis: {
                    labels: { style: { fontSize: '11px', colors: '#6b7280' } },
                },
                tooltip: {
                    theme: 'light',
                    y: {
                        formatter: (value) => `${value}`,
                    },
                },
                fill: {
                    opacity: 0.9,
                    colors: ['#2563eb'],
                },
                grid: {
                    borderColor: '#e5e7eb',
                    strokeDashArray: 4,
                },
            };

            if (hourlyChart) {
                hourlyChart.updateOptions({
                    series: [{ name: 'Output', data: hourly }],
                }, false, true, true);
            } else {
                hourlyChart = new ApexCharts(chartEl, options);
                hourlyChart.render();
            }
        }

        buttons.forEach(button => {
            button.addEventListener('click', () => {
                const name = button.dataset.name;
                const detail = button.dataset.detail;
                const totalOutput = button.dataset.totalOutput;
                const hourly = JSON.parse(button.dataset.hourly || '[]');

                nameEl.textContent = `${name} - Grafik Per Jam`;
                statusEl.textContent = `Status: ${detail}`;
                totalEl.textContent = `Total Output: ${totalOutput}`;
                renderHourlyChart(hourly);

                modal.classList.remove('hidden');
            });
        });

        closeButton.addEventListener('click', () => {
            modal.classList.add('hidden');
        });

        modal.addEventListener('click', (event) => {
            if (event.target === modal) {
                modal.classList.add('hidden');
            }
        });
    });
</script>
