<x-app-layout>
    <div class="flex flex-col h-screen bg-white" data-page="dashboard">
        <!-- Top Navbar -->
        <x-user-navbar />

        <div class="flex flex-1 overflow-hidden">
            {{-- sidebar --}}
            <x-user-sidebar />

            <!-- Main Content -->
            <main class="flex-1 p-4 overflow-y-auto md:p-6">
                <div class="max-w-6xl mx-auto">
                    <!-- Page Header -->
                    <div class="mb-8">
                        <h2 class="mb-1 text-2xl font-bold text-slate-900">Rekapitulasi Bulanan</h2>
                        <p class="text-slate-500">Buat dan kelola laporan bulanan Anda</p>
                    </div>

                    <!-- Stats Cards -->
                    @php
                        $imageLimit = 33;
                        $varCount = max(0, $imageLimit - (int) $totalImageCount * 3);
                        $persen = $imageLimit > 0 ? min(100, max(0, ($varCount / $imageLimit) * 100)) : 0;
                        $varClass = $varCount >= 25 ? 'text-emerald-600' : ($varCount >= 15 ? 'text-amber-600' : 'text-red-600');
                        $varPersenClass = $persen >= 75 ? 'bg-emerald-500' : ($persen >= 50 ? 'bg-lime-500' : ($persen >= 25 ? 'bg-amber-500' : 'bg-red-500'));
                    @endphp
                    <div class="mb-8 max-w-xl rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-3">
                                <div class="rounded-lg bg-slate-100 p-2 text-slate-600">
                                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
                                </div>
                                <div><p class="font-semibold text-slate-800">Limit Gambar</p><p class="text-xs text-slate-500">Sisa bulan ini</p></div>
                            </div>
                            <p class="text-2xl font-bold {{ $varClass }}" id="remainingImages">{{ $varCount }}<span class="ml-1 text-sm font-normal text-slate-400">/ {{ $imageLimit }}</span></p>
                        </div>
                        <div class="mt-4 h-2 overflow-hidden rounded-full bg-slate-100"><div class="{{ $varPersenClass }} h-full rounded-full transition-all duration-300" id="imageProgress" style="width: {{ $persen }}%"></div></div>
                        <div class="mt-2 flex justify-between text-xs text-slate-400"><span>{{ number_format($persen, 0) }}% tersisa</span><span>{{ (int) $totalImageCount * 3 }} digunakan</span></div>
                    </div>
                     <div class="grid grid-cols-1 gap-4 mb-8 md:grid-cols-3">
                        <div class="p-4 bg-white border rounded-lg shadow-sm border-slate-100">
                            <canvas id="monthlyChart" height="210"></canvas>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>

    @push('scripts')
        <script>
            $(document).ready(async function() {
                const chartData = @json($chart);
                await window.ChartReady;
                const monthlyChartEl = document.getElementById('monthlyChart');

                window.addEventListener('online', () => {
                    if (detectBrowser() == 'Chrome' || detectBrowser() == 'Edge') {
                        navigator.serviceWorker.ready.then(reg => {
                            reg.sync.register('sync-reports');
                        });
                    } else {
                        syncDrafts();
                    }
                });

                async function syncDrafts() {
                    const db = await idb.openDB('reportDB', 1);
                    const drafts = await db.getAll('drafts');

                    for (const draft of drafts) {
                        try {
                            const form = new FormData();
                            form.append('note', draft.note);

                            // Muat ulang file besar dari storage lokal sebelum upload.
                            form.append('img_before', await loadLocalFile(draft.img_before));
                            form.append('img_proccess', await loadLocalFile(draft.img_proccess));
                            form.append('img_final', await loadLocalFile(draft.img_final));

                            await fetch('/upload-img-lap', {
                                method: 'POST',
                                body: form
                            });

                            await db.delete('drafts', draft.id);
                        } catch (e) {
                            console.log('Sync gagal, coba lagi nanti');
                            return;
                        }
                    }
                }

                if (monthlyChartEl && window.Chart) {
                    new window.Chart(monthlyChartEl, {
                        type: 'line',
                        data: {
                            labels: chartData.months,
                            datasets: [{
                                label: `Uploads Per Month (${chartData.year})`,
                                data: chartData.totals,
                                borderWidth: 1,
                                backgroundColor: 'rgba(54, 162, 235, 0.2)',
                                borderColor: 'rgb(54, 162, 235)',
                                pointBackgroundColor: 'rgb(54, 162, 235)',
                                pointRadius: 4,
                                tension: 0.35,
                                fill: true
                            }]
                        },
                        options: {
                            animation: {
                                duration: 1500,
                                easing: 'easeInOutQuart'
                            },
                            scales: {
                                x: {
                                    ticks: {
                                        autoSkip: false
                                    }
                                },
                                y: {
                                    beginAtZero: true
                                }
                            }
                        }
                    });
                }
            });
        </script>
    @endpush
</x-app-layout>
