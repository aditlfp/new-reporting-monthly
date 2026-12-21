<x-guest-layout>
    <main class="h-[100svh] max-h-[100svh] overflow-y-auto bg-blue-50 lg:grid lg:grid-cols-[0.9fr_1.1fr]">
        <section class="relative hidden overflow-hidden bg-gradient-to-r from-blue-600 via-blue-500 to-blue-50 px-10 py-12 text-white lg:flex lg:flex-col lg:justify-between xl:px-16">
            <div class="absolute -right-24 -top-24 h-72 w-72 rounded-full bg-white/20 blur-3xl"></div>
            <div class="absolute -bottom-32 -left-20 h-80 w-80 rounded-full bg-cyan-100/30 blur-3xl"></div>

            <div class="relative z-10 flex items-center gap-3">
                <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-blue-50 ring-1 ring-neutral-50/50">
                    <img src="{{ URL::asset('img/logo-320.webp') }}" alt="Logo" srcset="" class="h-8 w-8 rounded-xl p-1">
                </span>
                <span class="text-xl font-bold tracking-tight">SILAB</span>
            </div>

            <div class="relative z-10 max-w-xl py-16">
                <p class="mb-4 text-sm font-semibold uppercase tracking-[0.2em] text-cyan-100">Portal pelaporan</p>
                <h1 class="text-4xl font-bold leading-tight xl:text-5xl">Kelola laporan kerja dengan lebih mudah.</h1>
                <p class="mt-6 max-w-lg text-base leading-7 text-white/80 xl:text-lg">
                    Masuk untuk melanjutkan pekerjaan, memantau laporan, dan menjaga semua data tetap terorganisir.
                </p>

                <div class="mt-10 grid max-w-md grid-cols-3 gap-3 text-center">
                    <div class="rounded-2xl border border-white/15 bg-white/10 px-3 py-4 backdrop-blur-sm">
                        <i class="ri-file-list-3-line text-2xl" aria-hidden="true"></i>
                        <p class="mt-2 text-xs font-medium text-white/80">Laporan</p>
                    </div>
                    <div class="rounded-2xl border border-white/15 bg-white/10 px-3 py-4 backdrop-blur-sm">
                        <i class="ri-bar-chart-box-line text-2xl" aria-hidden="true"></i>
                        <p class="mt-2 text-xs font-medium text-white/80">Monitoring</p>
                    </div>
                    <div class="rounded-2xl border border-white/15 bg-white/10 px-3 py-4 backdrop-blur-sm">
                        <i class="ri-shield-check-line text-2xl" aria-hidden="true"></i>
                        <p class="mt-2 text-xs font-medium text-white/80">Terpercaya</p>
                    </div>
                </div>
            </div>

            <p class="relative z-10 text-sm text-cyan-100">Akses aman untuk kebutuhan kerja Anda.</p>
        </section>

        <section class="relative flex min-h-[100svh] max-h-[100svh] items-center justify-center overflow-y-auto bg-white px-3 py-4 sm:px-8 sm:py-6 lg:bg-gradient-to-r lg:from-blue-50 lg:via-blue-50 lg:to-white lg:px-12 xl:px-20">
            <div class="pointer-events-none absolute -right-24 top-10 h-72 w-72 rounded-full bg-blue-200/40 blur-3xl"></div>
            <div class="pointer-events-none absolute -bottom-24 -left-24 h-80 w-80 rounded-full bg-cyan-200/40 blur-3xl"></div>

            <div class="relative my-auto w-full max-w-sm rounded-2xl border border-blue-100 bg-white p-4 shadow-lg shadow-blue-200/60 sm:p-6 lg:p-7">
                <div class="mb-5">
                    <div class="mb-2 flex items-center gap-3 lg:hidden">
                        <span class="flex h-10 w-10 items-center justify-center rounded-xl border-2 border-blue-300/70">
                            <img src="{{ URL::asset('img/logo-320.webp') }}" alt="Logo" srcset="" class="h-8 w-8 rounded-xl p-1">
                        </span>
                        <span class="text-lg font-bold tracking-tight">SILAB</span>
                    </div>
                    <h2 class="text-xl font-bold tracking-tight text-slate-900 sm:text-2xl">Masuk ke akun Anda</h2>
                    <p class="mt-2 text-xs leading-5 text-slate-500 sm:text-sm">Gunakan akun absensi untuk melanjutkan ke portal.</p>
                </div>

                <div x-data="{ ratingModalOpen: false }" class="mb-4">
                    <div class="flex items-center gap-2 rounded-xl border border-blue-100 bg-blue-50 p-3">
                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-white text-blue-600 shadow-sm">
                            <i class="ri-chat-smile-2-line text-xl" aria-hidden="true"></i>
                        </span>
                        <p class="flex-1 text-sm leading-5 text-blue-900">Ingin memberikan ulasan pekerjaan?</p>
                        <button type="button" @click="ratingModalOpen = true" class="inline-flex shrink-0 items-center gap-1 text-sm font-semibold text-blue-600 transition hover:text-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-400 focus:ring-offset-2">
                            Ulasan
                            <i class="ri-arrow-right-line" aria-hidden="true"></i>
                        </button>
                    </div>

                    <div x-show="ratingModalOpen" x-cloak x-transition @keydown.escape.window="ratingModalOpen = false" class="fixed inset-0 z-50 flex items-center justify-center p-4" role="dialog" aria-modal="true" aria-labelledby="rating-modal-title">
                        <div class="absolute inset-0 bg-slate-950/60 backdrop-blur-sm" @click="ratingModalOpen = false"></div>
                        <div class="relative w-full max-w-sm rounded-2xl bg-white p-6 shadow-2xl">
                            <button type="button" @click="ratingModalOpen = false" class="absolute right-4 top-4 flex h-9 w-9 items-center justify-center rounded-lg text-slate-400 transition hover:bg-slate-100 hover:text-slate-700 focus:outline-none focus:ring-2 focus:ring-blue-400" aria-label="Tutup dialog">
                                <i class="ri-close-line text-xl" aria-hidden="true"></i>
                            </button>
                            <h3 id="rating-modal-title" class="pr-8 text-lg font-bold text-slate-900">Pilih jenis ulasan</h3>
                            <p class="mt-2 text-sm text-slate-500">Silakan pilih peran Anda saat memberikan ulasan.</p>
                            <div class="mt-6 grid gap-3 sm:grid-cols-2">
                                <a href="{{ route('rating-pekerjaan.create', ['jenis' => 'customer']) }}" class="inline-flex items-center justify-center gap-2 rounded-xl bg-blue-600 px-4 py-3 text-sm font-semibold text-white transition hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-400 focus:ring-offset-2">
                                    Customer <i class="ri-arrow-right-line" aria-hidden="true"></i>
                                </a>
                                <a href="{{ route('rating-pekerjaan.create', ['jenis' => 'kepala-jaga']) }}" class="inline-flex items-center justify-center gap-2 rounded-xl border border-blue-200 px-4 py-3 text-sm font-semibold text-blue-600 transition hover:bg-blue-50 focus:outline-none focus:ring-2 focus:ring-blue-400 focus:ring-offset-2">
                                    Kepala Jaga <i class="ri-arrow-right-line" aria-hidden="true"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                @if ($errors->any())
                    <div class="mb-6 flex gap-3 rounded-xl border border-red-200 bg-red-50 p-4 text-red-800" role="alert">
                        <i class="ri-error-warning-line mt-0.5 shrink-0 text-xl" aria-hidden="true"></i>
                        <div class="text-sm">
                            <p class="font-semibold">Login tidak berhasil</p>
                            <ul class="mt-1 list-disc space-y-1 pl-4">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                @endif

                <form method="POST" action="{{ route('login') }}" class="space-y-3">
                    @csrf

                    <div>
                        <label for="name" class="mb-2 block text-sm font-semibold text-slate-700">Nama / username</label>
                        <div class="relative">
                            <i class="ri-user-line pointer-events-none absolute left-4 top-1/2 -translate-y-1/2 text-lg text-slate-400" aria-hidden="true"></i>
                            <input id="name" type="text" name="name" value="{{ old('name') }}" autocomplete="username" placeholder="Masukkan nama atau username" class="h-11 w-full rounded-xl border bg-white pl-11 pr-4 text-sm text-slate-900 outline-none transition placeholder:text-slate-400 focus:border-blue-400 focus:ring-4 focus:ring-blue-400/10 @error('name') border-red-400 focus:border-red-500 focus:ring-red-500/10 @else border-slate-200 @enderror" required autofocus aria-describedby="name-error">
                        </div>
                        @error('name')
                            <p id="name-error" class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div x-data="{ showPassword: false }">
                        <label for="password" class="mb-2 block text-sm font-semibold text-slate-700">Password</label>
                        <div class="relative">
                            <i class="ri-lock-password-line pointer-events-none absolute left-4 top-1/2 -translate-y-1/2 text-lg text-slate-400" aria-hidden="true"></i>
                            <input id="password" :type="showPassword ? 'text' : 'password'" name="password" autocomplete="current-password" placeholder="Masukkan password" class="h-11 w-full rounded-xl border bg-white pl-11 pr-12 text-sm text-slate-900 outline-none transition placeholder:text-slate-400 focus:border-blue-400 focus:ring-4 focus:ring-blue-400/10 @error('password') border-red-400 focus:border-red-500 focus:ring-red-500/10 @else border-slate-200 @enderror" required aria-describedby="password-error">
                            <button type="button" @click="showPassword = !showPassword" class="absolute right-3 top-1/2 flex h-9 w-9 -translate-y-1/2 items-center justify-center rounded-lg text-slate-400 transition hover:bg-slate-100 hover:text-slate-700 focus:outline-none focus:ring-2 focus:ring-blue-400" :aria-label="showPassword ? 'Sembunyikan password' : 'Tampilkan password'">
                                <i :class="showPassword ? 'ri-eye-off-line' : 'ri-eye-line'" class="text-lg" aria-hidden="true"></i>
                            </button>
                        </div>
                        @error('password')
                            <p id="password-error" class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex items-center justify-between gap-4 pt-1">
                        <label for="remember" class="flex cursor-pointer items-center gap-2 text-sm text-slate-600">
                            <input id="remember" type="checkbox" name="remember" class="h-4 w-4 rounded border-slate-300 text-blue-600 focus:ring-blue-400">
                            Ingat saya
                        </label>
                        @if (Route::has('password.request'))
                            <a href="{{ route('password.request') }}" class="text-sm font-semibold text-blue-600 transition hover:text-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-400 focus:ring-offset-2">Lupa password?</a>
                        @endif
                    </div>

                    <button type="submit" class="flex h-11 w-full items-center justify-center gap-2 rounded-xl bg-blue-600 text-base font-semibold text-white shadow-lg shadow-blue-600/20 transition hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-400 focus:ring-offset-2 active:scale-[0.99]">
                        Masuk
                        <i class="ri-arrow-right-line" aria-hidden="true"></i>
                    </button>
                </form>

                <p class="mt-5 text-center text-[11px] leading-4 text-slate-400">Dengan masuk, Anda menggunakan akun resmi untuk mengakses sistem.</p>
            </div>
        </section>
    </main>
    <div class="absolute top-[-10svh] left-[42%] z-[111] hidden lg:block">
        <div class="bg-blue-100/85 blur-xl min-w-20 max-w-20 min-h-[125svh]"></div>
    </div>
</x-guest-layout>
