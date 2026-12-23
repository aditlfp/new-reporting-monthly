@props(['title' => 'Dashboard Overview', 'subtitle' => "Welcome back! Here's what's happening today."])
<nav class="fixed top-0 z-40 w-full border-b border-slate-200 bg-white/95 shadow-sm backdrop-blur transition-shadow duration-300">
    <header class="admin-topbar flex items-center justify-between gap-3 px-4 py-3 md:pr-6">
        <a href="{{ route('dashboard') }}" class="group flex items-center gap-2 rounded-lg focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-blue-500 focus-visible:ring-offset-2"
            aria-label="Kembali ke dashboard">
            <img src="{{ URL::asset('img/logo.png') }}" alt="Logo SILAB" srcset="{{ URL::asset('img/logo.png') }}"
                width="40" height="40"
                class="transition-transform duration-200 group-hover:scale-105 motion-reduce:transition-none">
            <span class="text-3xl font-bold leading-none tracking-tight text-slate-800 transition-colors duration-200 group-hover:text-blue-700 motion-reduce:transition-none">SILAB</span>
        </a>
        <div class="flex w-full max-w-3xl items-center gap-3">
            <button id="sidebarToggleDesktop" type="button"
                class="hidden rounded-lg p-2 text-slate-500 transition-all duration-200 hover:bg-slate-100 hover:text-slate-700 active:scale-95 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-blue-500 motion-reduce:transition-none"
                aria-label="Buka menu sidebar">
                <i class="text-lg ri-menu-line"></i>
            </button>
        </div>

        <div class="flex shrink-0 items-center gap-1 self-center sm:gap-2">
            <button type="button"
                class="btn btn-ghost btn-sm btn-circle shrink-0 text-slate-500 transition-all duration-200 hover:bg-blue-50 hover:text-blue-600 active:scale-95 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-blue-500 motion-reduce:transition-none"
                title="Notifikasi" aria-label="Notifikasi">
                <i class="text-lg ri-notification-3-line"></i>
            </button>
            <form action="{{ route('logout') }}" method="POST" class="m-0 shrink-0" x-data="{ submitting: false }" @submit="submitting = true">
                @csrf
                <button type="submit"
                    class="btn btn-ghost btn-sm btn-circle shrink-0 text-slate-500 transition-all duration-200 hover:bg-red-50 hover:text-red-600 active:scale-95 disabled:cursor-wait disabled:opacity-60 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-red-500 motion-reduce:transition-none"
                    title="Keluar" aria-label="Keluar" :disabled="submitting">
                    <i class="text-lg ri-logout-box-r-line transition-transform duration-200 hover:translate-x-0.5 motion-reduce:transition-none"
                        x-show="!submitting"></i>
                    <i class="text-lg ri-loader-4-line animate-spin" x-show="submitting" x-cloak></i>
                </button>
            </form>
        </div>
    </header>
</nav>
