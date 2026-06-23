<x-guest-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('History') }}
        </h2>
    </x-slot>

    @php
        $today = new DateTimeImmutable('now', new DateTimeZone('Asia/Jakarta'));
        $dates = [];
        for ($i = 0; $i < 7; $i++) {
            $dates[] = $today->sub(new DateInterval("P{$i}D"))->format('Y-m-d');
        }

        $machines = [
            ['name' => 'Machine 1', 'detail' => 'Online', 'weekly' => [
                ['date' => $dates[0], 'usage' => [320, 340, 350, 330, 360, 380, 400, 420, 430, 380, 390, 410, 430, 440, 360, 340, 310, 300, 290, 280, 260, 250, 240, 270]],
                ['date' => $dates[1], 'usage' => [315, 335, 345, 325, 355, 375, 395, 415, 425, 375, 385, 405, 425, 435, 355, 335, 305, 295, 285, 275, 255, 245, 235, 265]],
                ['date' => $dates[2], 'usage' => [310, 330, 340, 320, 350, 370, 390, 410, 420, 370, 380, 400, 420, 430, 350, 330, 300, 290, 280, 270, 250, 240, 230, 260]],
                ['date' => $dates[3], 'usage' => [325, 345, 355, 335, 365, 385, 405, 425, 435, 385, 395, 415, 435, 445, 365, 345, 315, 305, 295, 285, 265, 255, 245, 275]],
                ['date' => $dates[4], 'usage' => [330, 350, 360, 340, 370, 390, 410, 430, 440, 400, 410, 430, 450, 460, 380, 360, 340, 330, 320, 310, 300, 290, 320, 310]],
                ['date' => $dates[5], 'usage' => [320, 340, 350, 330, 360, 380, 400, 420, 430, 390, 400, 420, 440, 450, 370, 350, 330, 320, 310, 300, 290, 280, 310, 300]],
                ['date' => $dates[6], 'usage' => [318, 338, 348, 328, 358, 378, 398, 418, 428, 388, 398, 418, 438, 448, 368, 348, 328, 318, 308, 298, 288, 278, 308, 298]],
            ]],
            ['name' => 'Machine 2', 'detail' => 'Online', 'weekly' => [
                ['date' => $dates[0], 'usage' => [300, 320, 330, 310, 340, 360, 380, 400, 410, 370, 380, 400, 420, 430, 350, 330, 300, 290, 280, 270, 260, 250, 240, 260]],
                ['date' => $dates[1], 'usage' => [295, 315, 325, 305, 335, 355, 375, 395, 405, 365, 375, 395, 415, 425, 345, 325, 295, 285, 275, 265, 255, 245, 235, 255]],
                ['date' => $dates[2], 'usage' => [290, 310, 320, 300, 330, 350, 370, 390, 400, 360, 370, 390, 410, 420, 340, 320, 290, 280, 270, 260, 250, 240, 230, 250]],
                ['date' => $dates[3], 'usage' => [299, 319, 329, 309, 339, 359, 379, 399, 409, 369, 379, 399, 419, 429, 349, 329, 299, 289, 279, 269, 259, 249, 239, 259]],
                ['date' => $dates[4], 'usage' => [303, 323, 333, 313, 343, 363, 383, 403, 413, 373, 383, 403, 423, 433, 353, 333, 303, 293, 283, 273, 263, 253, 243, 263]],
                ['date' => $dates[5], 'usage' => [292, 312, 322, 302, 332, 352, 372, 392, 402, 362, 372, 392, 412, 422, 342, 322, 292, 282, 272, 262, 252, 242, 232, 252]],
                ['date' => $dates[6], 'usage' => [298, 318, 328, 308, 338, 358, 378, 398, 408, 368, 378, 398, 418, 428, 348, 328, 298, 288, 278, 268, 258, 248, 238, 258]],
            ]],
            ['name' => 'Machine 3', 'detail' => 'Maintenance', 'weekly' => [
                ['date' => $dates[0], 'usage' => [240, 260, 270, 250, 280, 300, 320, 330, 340, 300, 310, 330, 340, 350, 290, 270, 250, 240, 230, 220, 210, 200, 190, 200]],
                ['date' => $dates[1], 'usage' => [235, 255, 265, 245, 275, 295, 315, 325, 335, 295, 305, 325, 335, 345, 285, 265, 245, 235, 225, 215, 205, 195, 185, 195]],
                ['date' => $dates[2], 'usage' => [230, 250, 260, 240, 270, 290, 310, 320, 330, 290, 300, 320, 330, 340, 280, 260, 240, 230, 220, 210, 200, 190, 180, 190]],
                ['date' => $dates[3], 'usage' => [245, 265, 275, 255, 285, 305, 325, 335, 345, 305, 315, 335, 345, 355, 295, 275, 255, 245, 235, 225, 215, 205, 195, 205]],
                ['date' => $dates[4], 'usage' => [250, 270, 280, 260, 290, 310, 330, 340, 350, 310, 320, 340, 350, 360, 300, 280, 260, 250, 240, 230, 220, 210, 200, 210]],
                ['date' => $dates[5], 'usage' => [238, 258, 268, 248, 278, 298, 318, 328, 338, 298, 308, 328, 338, 348, 288, 268, 248, 238, 228, 218, 208, 198, 188, 198]],
                ['date' => $dates[6], 'usage' => [240, 260, 270, 250, 280, 300, 320, 330, 340, 300, 310, 330, 340, 350, 290, 270, 250, 240, 230, 220, 210, 200, 190, 200]],
            ]],
            ['name' => 'Machine 4', 'detail' => 'Online', 'weekly' => [
                ['date' => $dates[0], 'usage' => [360, 380, 390, 370, 400, 420, 440, 460, 470, 410, 420, 440, 460, 470, 390, 370, 350, 340, 330, 320, 310, 300, 290, 320]],
                ['date' => $dates[1], 'usage' => [355, 375, 385, 365, 395, 415, 435, 455, 465, 405, 415, 435, 455, 465, 385, 365, 345, 335, 325, 315, 305, 295, 285, 315]],
                ['date' => $dates[2], 'usage' => [350, 370, 380, 360, 390, 410, 430, 450, 460, 400, 410, 430, 450, 460, 380, 360, 340, 330, 320, 310, 300, 290, 280, 310]],
                ['date' => $dates[3], 'usage' => [358, 378, 388, 368, 398, 418, 438, 458, 468, 408, 418, 438, 458, 468, 388, 368, 348, 338, 328, 318, 308, 298, 288, 318]],
                ['date' => $dates[4], 'usage' => [362, 382, 392, 372, 402, 422, 442, 462, 472, 412, 422, 442, 462, 472, 392, 372, 352, 342, 332, 322, 312, 302, 292, 322]],
                ['date' => $dates[5], 'usage' => [353, 373, 383, 363, 393, 413, 433, 453, 463, 403, 413, 433, 453, 463, 383, 363, 343, 333, 323, 313, 303, 293, 283, 313]],
                ['date' => $dates[6], 'usage' => [355, 375, 385, 365, 395, 415, 435, 455, 465, 405, 415, 435, 455, 465, 385, 365, 345, 335, 325, 315, 305, 295, 285, 315]],
            ]],
            ['name' => 'Machine 5', 'detail' => 'Idle', 'weekly' => [
                ['date' => $dates[0], 'usage' => [220, 240, 250, 230, 260, 280, 300, 310, 320, 280, 290, 310, 320, 330, 270, 250, 230, 220, 210, 200, 190, 180, 170, 200]],
                ['date' => $dates[1], 'usage' => [215, 235, 245, 225, 255, 275, 295, 305, 315, 275, 285, 305, 315, 325, 265, 245, 225, 215, 205, 195, 185, 175, 165, 195]],
                ['date' => $dates[2], 'usage' => [212, 232, 242, 222, 252, 272, 292, 302, 312, 272, 282, 302, 312, 322, 262, 242, 222, 212, 202, 192, 182, 172, 162, 192]],
                ['date' => $dates[3], 'usage' => [221, 241, 251, 231, 261, 281, 301, 311, 321, 281, 291, 311, 321, 331, 271, 251, 231, 221, 211, 201, 191, 181, 171, 201]],
                ['date' => $dates[4], 'usage' => [224, 244, 254, 234, 264, 284, 304, 314, 324, 284, 294, 314, 324, 334, 274, 254, 234, 224, 214, 204, 194, 184, 174, 204]],
                ['date' => $dates[5], 'usage' => [213, 233, 243, 223, 253, 273, 293, 303, 313, 273, 283, 303, 313, 323, 263, 243, 223, 213, 203, 193, 183, 173, 163, 193]],
                ['date' => $dates[6], 'usage' => [218, 238, 248, 228, 258, 278, 298, 308, 318, 278, 288, 308, 318, 328, 268, 248, 228, 218, 208, 198, 188, 178, 168, 198]],
            ]],
        ];

        $maxDailyCapacity = 24 * 450;
    @endphp

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-xl sm:rounded-lg">
                <div class="p-6 space-y-6">
                    <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
                        <div>
                            <h3 class="text-lg font-semibold text-gray-900 dark:text-white">History</h3>
                            <p class="text-sm text-gray-500 dark:text-gray-400">Filter data per hari untuk 1 minggu ke belakang.</p>
                        </div>
                        <div class="flex items-center gap-3">
                            <label for="history-date" class="text-sm font-semibold text-gray-600 dark:text-gray-300">Pilih tanggal</label>
                            <select id="history-date" class="rounded-2xl border border-gray-200 bg-white px-3 py-2 text-sm text-gray-700 shadow-sm outline-none transition dark:border-gray-700 dark:bg-gray-900 dark:text-gray-200">
                                @foreach ($dates as $date)
                                    <option value="{{ $date }}">{{ $date }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div id="history-machines" class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
                        @foreach ($machines as $machine)
                            <div class="history-machine-card rounded-3xl border border-gray-200/70 bg-white p-5 shadow-sm dark:border-gray-700/70 dark:bg-gray-950/80">
                                <div class="space-y-4">
                                    <div>
                                        <p class="text-sm font-semibold uppercase tracking-[0.2em] text-gray-400 dark:text-gray-500">{{ $machine['name'] }}</p>
                                    </div>

                                    <div class="flex items-center justify-center">
                                        <div id="donut-{{ preg_replace('/[^a-z0-9-]/', '', strtolower(str_replace(' ', '-', $machine['name']))) }}" class="w-full max-w-[220px]"></div>
                                    </div>
                                </div>

                                <div class="mt-6">
                                    <p class="text-sm uppercase tracking-[0.2em] text-gray-400 dark:text-gray-500">Total Output</p>
                                    <p class="mt-2 text-3xl font-bold text-gray-900 dark:text-white" id="machine-total-{{ $loop->index }}">0</p>
                                </div>

                                <div class="mt-4 grid gap-3 sm:grid-cols-2">
                                    <div class="rounded-3xl border border-gray-200/70 bg-gray-50 p-4 text-sm dark:border-gray-700/70 dark:bg-gray-950/60">
                                        <p class="text-xs text-gray-500 dark:text-gray-400">Rata-rata output / jam</p>
                                        <p class="mt-2 font-semibold text-gray-900 dark:text-white" id="machine-average-{{ $loop->index }}">0</p>
                                    </div>
                                    <div class="rounded-3xl border border-gray-200/70 bg-gray-50 p-4 text-sm dark:border-gray-700/70 dark:bg-gray-950/60">
                                        <p class="text-xs text-gray-500 dark:text-gray-400">Performance</p>
                                        <p class="mt-2 font-semibold text-gray-900 dark:text-white" id="machine-performance-{{ $loop->index }}">0%</p>
                                    </div>
                                </div>

                                <div class="mt-5 flex items-center justify-between text-sm text-gray-500 dark:text-gray-400">
                                    <span class="font-medium">Detail per jam</span>
                                    <button type="button"
                                        class="history-view-button rounded-full bg-gray-100 px-3 py-1 text-xs font-semibold uppercase text-gray-600 hover:bg-gray-200 dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-gray-700"
                                        data-index="{{ $loop->index }}"
                                        data-name="{{ $machine['name'] }}"
                                        data-detail="{{ $machine['detail'] }}">
                                        View
                                    </button>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div id="guest-history-modal" class="fixed inset-0 z-50 hidden items-center justify-center p-4 bg-black/40">
        <div class="relative w-full max-w-4xl rounded-3xl bg-white p-6 shadow-2xl dark:bg-gray-900">
            <button type="button" id="close-guest-history-modal" class="absolute right-4 top-4 rounded-full bg-gray-100 p-2 text-gray-600 hover:bg-gray-200 dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-gray-700">
                <span class="sr-only">Close</span>
                ✕
            </button>

            <div class="mb-4 flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h2 class="text-xl font-semibold text-gray-900 dark:text-white" id="guest-history-machine-name">Machine Detail</h2>
                    <p class="text-sm text-gray-500 dark:text-gray-400" id="guest-history-machine-status">Status</p>
                </div>
                <div class="rounded-2xl bg-gray-100 px-4 py-2 text-sm font-semibold text-gray-700 dark:bg-gray-800 dark:text-gray-200" id="guest-history-machine-date">Tanggal</div>
            </div>

            <div class="rounded-3xl border border-gray-200/70 bg-white p-3 dark:border-gray-700/70 dark:bg-gray-950/60" style="min-height: 18rem;">
                <div id="guest-history-hourly-chart" class="h-full"></div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const dateSelect = document.getElementById('history-date');
            const viewButtons = document.querySelectorAll('.history-view-button');
            const modal = document.getElementById('guest-history-modal');
            const closeModal = document.getElementById('close-guest-history-modal');
            const modalName = document.getElementById('guest-history-machine-name');
            const modalStatus = document.getElementById('guest-history-machine-status');
            const modalDate = document.getElementById('guest-history-machine-date');
            const chartEl = document.getElementById('guest-history-hourly-chart');
            const machines = @json($machines);
            const maxDailyCapacity = {{ $maxDailyCapacity }};
            let hourlyChart = null;

            function getMachineData(machine, date) {
                return machine.weekly.find(entry => entry.date === date) || machine.weekly[0];
            }

            function calculatePerformance(usage) {
                const total = usage.reduce((sum, value) => sum + value, 0);
                const percentage = Math.round((total / maxDailyCapacity) * 100);
                return Math.min(100, Math.max(0, percentage));
            }

            function renderDonutChart(targetId, percentage) {
                const chartEl = document.getElementById(targetId);
                if (!chartEl) return;

                const options = {
                    chart: {
                        type: 'donut',
                        width: 180,
                        height: 180,
                    },
                    series: [percentage, Math.max(0, 100 - percentage)],
                    labels: ['Perf', 'Remaining'],
                    colors: ['#2563eb', '#e5e7eb'],
                    legend: { show: false },
                    dataLabels: { enabled: false },
                    plotOptions: {
                        pie: {
                            donut: {
                                size: '70%',
                                labels: {
                                    show: true,
                                    name: { show: false },
                                    value: {
                                        show: true,
                                        fontSize: '20px',
                                        color: '#111827',
                                        formatter: function (val) {
                                            return val + '%';
                                        }
                                    },
                                    total: {
                                        show: true,
                                        label: 'Perf',
                                        color: '#6b7280',
                                    }
                                }
                            }
                        }
                    }
                };

                if (chartEl._apexChart) {
                    chartEl._apexChart.updateOptions(options);
                    chartEl._apexChart.updateSeries([percentage, Math.max(0, 100 - percentage)]);
                } else {
                    const chart = new ApexCharts(chartEl, options);
                    chart.render();
                    chartEl._apexChart = chart;
                }
            }

            function formatNumber(value) {
                return value.toLocaleString('id-ID');
            }

            function updateCards() {
                const selectedDate = dateSelect.value;
                machines.forEach((machine, index) => {
                    const daily = getMachineData(machine, selectedDate);
                    const total = daily.usage.reduce((sum, value) => sum + value, 0);
                    const average = Math.round(total / daily.usage.length);
                    const performance = calculatePerformance(daily.usage);

                    const totalEl = document.getElementById(`machine-total-${index}`);
                    const averageEl = document.getElementById(`machine-average-${index}`);
                    const performanceEl = document.getElementById(`machine-performance-${index}`);

                    if (totalEl) totalEl.textContent = formatNumber(total);
                    if (averageEl) averageEl.textContent = `${formatNumber(average)} / jam`;
                    if (performanceEl) performanceEl.textContent = `${performance}%`;
                    renderDonutChart(`donut-${machine.name.toLowerCase().replace(/\s+/g, '-')}`, performance);
                });
            }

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
                    hourlyChart.updateOptions({ series: [{ name: 'Output', data: hourly }] }, false, true, true);
                } else {
                    hourlyChart = new ApexCharts(chartEl, options);
                    hourlyChart.render();
                }
            }

            function openModal(machineIndex) {
                const selectedDate = dateSelect.value;
                const machine = machines[machineIndex];
                const daily = getMachineData(machine, selectedDate);
                const total = daily.usage.reduce((sum, value) => sum + value, 0);

                modalName.textContent = `${machine.name} - ${machine.detail}`;
                modalStatus.textContent = `Total output: ${formatNumber(total)} pada tanggal ${selectedDate}`;
                modalDate.textContent = `Tanggal: ${selectedDate}`;
                renderHourlyChart(daily.usage);
                modal.classList.remove('hidden');
            }

            viewButtons.forEach(button => {
                button.addEventListener('click', () => {
                    openModal(parseInt(button.dataset.index, 10));
                });
            });

            closeModal.addEventListener('click', () => {
                modal.classList.add('hidden');
            });

            modal.addEventListener('click', (event) => {
                if (event.target === modal) {
                    modal.classList.add('hidden');
                }
            });

            updateCards();
            dateSelect.addEventListener('change', updateCards);
        });
    </script>
</x-guest-layout>
