<x-app-layout title="Dashboard" subtitle="Selamat Datang Admin">
@push('styles')
  #activityContainer { scrollbar-width: thin; scrollbar-color: rgb(148 163 184 / .35) transparent; }
  #activityContainer::-webkit-scrollbar { width: 6px; }
  #activityContainer::-webkit-scrollbar-thumb { background: rgb(148 163 184 / .35); border-radius: 999px; }
  .activity-item { transition: background-color .2s ease, transform .2s ease; }
  .activity-item:hover { transform: translateX(2px); }
  @keyframes fadeIn { from { opacity: 0; transform: translateY(-8px); } to { opacity: 1; transform: translateY(0); } }
  .animate-fadeIn { animation: fadeIn .25s ease-out both; }
  @media (prefers-reduced-motion: reduce) { *, *::before, *::after { animation-duration: .01ms !important; transition-duration: .01ms !important; } }
@endpush

<div class="admin-shell flex min-h-screen bg-slate-50">
  @include('components.sidebar-component')

  <div class="admin-content min-w-0 flex-1 overflow-y-auto p-4 sm:p-6 lg:p-8">
    <div class="mx-auto max-w-7xl space-y-6">
      <section class="flex items-center justify-between rounded-xl bg-gradient-to-r from-slate-900 to-slate-700 px-4 py-4 text-neutral-50 shadow-sm sm:px-5">
        <div>
          <p class="text-xs font-medium">Dashboard</p>
          <span class="text-xl font-bold tracking-tight sm:text-2xl">Ringkasan Performa</span>
        </div>
        <span class="flex items-center gap-2 text-xs font-semibold">
          <span class="h-2 w-2 rounded-full bg-emerald-400"></span>Aktif
        </span>
      </section>

      <section class="grid grid-cols-1 gap-3 sm:grid-cols-2" aria-label="Statistik ringkasan">
        <article class="group rounded-xl border border-slate-200 bg-white p-4 shadow-sm transition-shadow duration-200 hover:shadow-md">
          <div class="flex items-center justify-between gap-3">
            <div>
              <p class="text-xs font-medium text-slate-500">Total Data Rekap</p>
              <p class="mt-1 text-2xl font-bold tracking-tight text-slate-900">{{ number_format($totalThisMonth) }}</p>
              <p class="mt-1 text-xs {{ $growthDirection === 'up' ? 'text-emerald-600' : 'text-red-600' }}">
                <span aria-hidden="true">{{ $growthDirection === 'up' ? '↑' : '↓' }}</span>
                <span class="sr-only">{{ $growthDirection === 'up' ? 'Naik' : 'Turun' }}</span>
                {{ number_format($growthAbs, 1) }}% bulan lalu
              </p>
            </div>
            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-blue-50 text-blue-600" aria-hidden="true">
              <i class="text-lg ri-file-chart-line"></i>
            </span>
          </div>
        </article>

        <article class="group rounded-xl border border-slate-200 bg-white p-4 shadow-sm transition-shadow duration-200 hover:shadow-md">
          <div class="flex items-center justify-between gap-3">
            <div>
              <p class="text-xs font-medium text-slate-500">Active Sessions</p>
              <p class="mt-1 text-2xl font-bold tracking-tight text-slate-900">{{ number_format($current) }}</p>
              <p class="mt-1 text-xs {{ $isUp ? 'text-emerald-600' : 'text-red-600' }}">
                <span aria-hidden="true">{{ $isUp ? '↑' : '↓' }}</span>
                <span class="sr-only">{{ $isUp ? 'Naik' : 'Turun' }}</span>
                {{ $isUp ? $percentage : abs($percentage) }}% bulan lalu
              </p>
            </div>
            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-violet-50 text-violet-600" aria-hidden="true">
              <i class="text-lg ri-group-line"></i>
            </span>
          </div>
        </article>
      </section>

      <section class="grid grid-cols-1 gap-6 xl:grid-cols-2">
        <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
          <header class="flex items-center justify-between border-b border-slate-200 px-5 py-4 sm:px-6">
            <div>
              <h2 class="font-semibold text-slate-900">Aktivitas Terbaru</h2>
              <p class="mt-1 text-xs text-slate-500">Perubahan terakhir pada sistem</p>
            </div>
            <span class="rounded-full bg-slate-100 px-2.5 py-1 text-xs font-medium text-slate-500">{{ count($activities) }} aktivitas</span>
          </header>

          <div class="max-h-[28rem] divide-y divide-slate-100 overflow-y-auto">
            @forelse ($activities as $activity)
              @php
                $activityStyle = match ($activity->type) {
                  'upload' => ['bg-emerald-50', 'text-emerald-600', 'ri-upload-cloud-2-line'],
                  'update' => ['bg-amber-50', 'text-amber-600', 'ri-edit-line'],
                  'delete' => ['bg-red-50', 'text-red-600', 'ri-delete-bin-line'],
                  default => ['bg-slate-100', 'text-slate-600', 'ri-information-line'],
                };
              @endphp
              <div class="activity-item flex items-start gap-3 px-5 py-4 sm:px-6">
                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full {{ $activityStyle[0] }} {{ $activityStyle[1] }}" aria-hidden="true">
                  <i class="text-lg {{ $activityStyle[2] }}"></i>
                </span>
                <div class="min-w-0 flex-1">
                  <p class="truncate text-sm font-medium text-slate-900" title="{{ $activity->title }}">{{ $activity->title }}</p>
                  <p class="mt-1 line-clamp-2 text-xs leading-5 text-slate-500">{{ $activity->description }}</p>
                </div>
                <time class="shrink-0 text-right text-[11px] text-slate-400" datetime="{{ $activity->created_at->toISOString() }}">{{ $activity->created_at->diffForHumans() }}</time>
              </div>
            @empty
              <div class="px-6 py-12 text-center">
                <i class="ri-inbox-line text-3xl text-slate-300" aria-hidden="true"></i>
                <p class="mt-2 text-sm font-medium text-slate-600">Belum ada aktivitas</p>
                <p class="mt-1 text-xs text-slate-400">Aktivitas terbaru akan muncul di sini.</p>
              </div>
            @endforelse
          </div>
        </article>

        <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
          <header class="flex items-center justify-between border-b border-slate-200 px-5 py-4 sm:px-6">
            <div>
              <h2 class="font-semibold text-slate-900">Persentase Aktivitas Bulanan</h2>
              <p class="mt-1 text-xs text-slate-500">Pencapaian setiap klien</p>
            </div>
            <span class="rounded-full bg-blue-50 px-2.5 py-1 text-xs font-medium text-blue-600">{{ count($result) }} klien</span>
          </header>

          <div id="activityContainer" class="max-h-[28rem] overflow-y-auto">
            @forelse ($result as $index => $item)
              @php
                $percentage = min(100, max(0, (float) $item['percentage']));
                $statusClass = $percentage <= 50 ? 'progress-error text-red-600' : ($percentage <= 85 ? 'progress-warning text-amber-600' : 'progress-success text-emerald-600');
              @endphp
              <div class="activity-item border-b border-slate-100 p-4 last:border-0 {{ $index >= 5 ? 'hidden' : '' }}" data-index="{{ $index }}">
                <div class="mb-2 flex items-start justify-between gap-3">
                  <div class="min-w-0">
                    <p class="truncate text-sm font-semibold text-slate-800" title="{{ $item['client'] }}">{{ $item['client'] }}</p>
                    <p class="mt-1 truncate text-xs text-slate-500" title="{{ $item['jabatan'] }}">{{ $item['jabatan'] }}</p>
                  </div>
                  <strong class="shrink-0 text-lg {{ $statusClass }}">{{ $item['percentage'] }}%</strong>
                </div>
                <progress class="progress {{ explode(' ', $statusClass)[0] }} h-2 w-full" value="0" max="100" data-percentage="{{ $percentage }}" aria-label="{{ $item['client'] }} {{ $item['percentage'] }} persen"></progress>
                <p class="mt-2 text-right text-[11px] font-medium {{ $percentage >= 100 ? 'text-emerald-600' : 'text-slate-400' }}">{{ $percentage >= 100 ? 'Tercapai' : 'Belum tercapai' }}</p>
              </div>
            @empty
              <div class="px-6 py-12 text-center text-sm text-slate-400">Belum ada data aktivitas bulanan.</div>
            @endforelse
          </div>

          @if(count($result) > 5)
            <footer class="border-t border-slate-200 px-5 py-3 text-center sm:px-6">
              <button id="showMoreBtn" type="button" class="inline-flex items-center gap-2 rounded-lg px-3 py-2 text-sm font-medium text-blue-600 transition-colors hover:bg-blue-50 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-blue-500">
                <span>Show More</span><i id="chevronIcon" class="ri-arrow-down-s-line transition-transform duration-300" aria-hidden="true"></i>
              </button>
            </footer>
          @endif
        </article>
      </section>
    </div>
  </div>
</div>

@push('scripts')
<script>
$(function () {
  setTimeout(function () {
    $('.progress').each(function () { $(this).val($(this).data('percentage')); });
  }, 150);

  let isExpanded = false;
  $('#showMoreBtn').on('click', function () {
    isExpanded = !isExpanded;
    $('.activity-item').each(function () {
      if ($(this).data('index') >= 5) $(this).toggleClass('hidden', !isExpanded).toggleClass('animate-fadeIn', isExpanded);
    });
    $('#showMoreBtn span').text(isExpanded ? 'Show Less' : 'Show More');
    $('#chevronIcon').toggleClass('rotate-180', isExpanded);
    if (!isExpanded) $('#activityContainer').animate({ scrollTop: 0 }, 250);
  });
});
</script>
@endpush
</x-app-layout>
