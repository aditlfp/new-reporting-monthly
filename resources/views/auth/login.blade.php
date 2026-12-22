<x-guest-layout>
    <main class="relative h-[100svh] max-h-[100svh] overflow-y-auto bg-base-200 text-base-content lg:grid lg:grid-cols-[1.05fr_0.95fr]">
        <section class="relative hidden overflow-hidden bg-blue-600 px-10 py-12 text-white lg:flex lg:flex-col lg:justify-between xl:px-16">
            <div class="absolute -right-20 -top-20 h-72 w-72 rotate-12 rounded-[4rem] border-[24px] border-white/10"></div>
            <div class="absolute -bottom-24 -left-20 h-80 w-80 -rotate-12 rounded-full border-[32px] border-cyan-300/20"></div>
            <div class="absolute right-20 top-1/2 h-24 w-24 rotate-45 rounded-3xl bg-cyan-300/20"></div>

            <div class="relative z-10 flex items-center gap-3">
                <span class="flex h-11 w-11 items-center justify-center rounded-2xl bg-white/15 ring-1 ring-white/30">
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

        <section class="relative flex min-h-[100svh] max-h-[100svh] items-center justify-center overflow-y-auto bg-base-100 px-3 py-4 sm:px-8 sm:py-6 lg:px-12 xl:px-20">
            <div class="pointer-events-none absolute -right-16 top-12 h-48 w-48 rotate-12 rounded-[3rem] border-[18px] border-blue-100"></div>
            <div class="pointer-events-none absolute -bottom-16 -left-16 h-56 w-56 -rotate-12 rounded-full border-[20px] border-cyan-100"></div>

            <div class="relative my-auto w-full max-w-sm rounded-3xl border border-base-300 bg-base-100 p-5 shadow-xl shadow-slate-900/10 sm:p-7 lg:p-8">
                <div class="mb-5">
                    <div class="mb-2 flex items-center gap-3 lg:hidden">
                        <span class="flex h-10 w-10 items-center justify-center rounded-xl border-2 border-blue-300/70">
                            <img src="{{ URL::asset('img/logo-320.webp') }}" alt="Logo" srcset="" class="h-8 w-8 rounded-xl p-1">
                        </span>
                        <span class="text-lg font-bold tracking-tight">SILAB</span>
                    </div>
                    <h2 class="text-2xl font-bold tracking-tight text-base-content sm:text-3xl">Masuk ke akun Anda</h2>
                    <p class="mt-2 text-sm leading-5 text-base-content/60">Gunakan akun absensi untuk melanjutkan ke portal.</p>
                </div>

                <div x-data="{ ratingModalOpen: false }" class="mb-4">
                    <div class="flex items-center gap-2 rounded-2xl border border-blue-100 bg-blue-50 p-3">
                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-base-100 text-primary shadow-sm">
                            <i class="ri-chat-smile-2-line text-xl" aria-hidden="true"></i>
                        </span>
                        <p class="flex-1 text-sm leading-5 text-blue-950">Ingin memberikan ulasan pekerjaan?</p>
                        <button type="button" @click="ratingModalOpen = true" class="inline-flex shrink-0 items-center gap-1 text-sm font-semibold text-blue-600 transition hover:text-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-400 focus:ring-offset-2">
                            Ulasan
                            <i class="ri-arrow-right-line" aria-hidden="true"></i>
                        </button>
                    </div>

                    <div x-show="ratingModalOpen" x-cloak x-transition @keydown.escape.window="ratingModalOpen = false" class="fixed inset-0 z-50 flex items-center justify-center p-4" role="dialog" aria-modal="true" aria-labelledby="rating-modal-title">
                        <div class="absolute inset-0 bg-slate-950/60 backdrop-blur-sm" @click="ratingModalOpen = false"></div>
                        <div class="relative w-full max-w-sm rounded-2xl border border-base-300 bg-base-100 p-6 text-base-content shadow-2xl">
                            <button type="button" @click="ratingModalOpen = false" class="absolute right-4 top-4 flex h-9 w-9 items-center justify-center rounded-lg text-base-content/50 transition hover:bg-base-200 hover:text-base-content focus:outline-none focus:ring-2 focus:ring-primary" aria-label="Tutup dialog">
                                <i class="ri-close-line text-xl" aria-hidden="true"></i>
                            </button>
                            <h3 id="rating-modal-title" class="pr-8 text-lg font-bold text-base-content">Pilih jenis ulasan</h3>
                            <p class="mt-2 text-sm text-base-content/60">Silakan pilih peran Anda saat memberikan ulasan.</p>
                            <div class="mt-6 grid gap-3 sm:grid-cols-2">
                                <a href="{{ route('rating-pekerjaan.create', ['jenis' => 'customer']) }}" class="inline-flex items-center justify-center gap-2 rounded-xl bg-primary px-4 py-3 text-sm font-semibold text-primary-content transition hover:bg-primary/90 focus:outline-none focus:ring-2 focus:ring-primary focus:ring-offset-2">
                                    Customer <i class="ri-arrow-right-line" aria-hidden="true"></i>
                                </a>
                                <a href="{{ route('rating-pekerjaan.create', ['jenis' => 'kepala-jaga']) }}" class="inline-flex items-center justify-center gap-2 rounded-xl border border-primary/30 px-4 py-3 text-sm font-semibold text-primary transition hover:bg-primary/10 focus:outline-none focus:ring-2 focus:ring-primary focus:ring-offset-2">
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
                        <label for="name" class="mb-2 block text-sm font-semibold text-base-content/80">Nama / username</label>
                        <div class="relative">
                            <i class="ri-user-line pointer-events-none absolute left-4 top-1/2 -translate-y-1/2 text-lg text-base-content/40" aria-hidden="true"></i>
                            <input id="name" type="text" name="name" value="{{ old('name') }}" autocomplete="username" placeholder="Masukkan nama atau username" class="h-11 w-full rounded-xl border border-base-300 bg-base-100 pl-11 pr-4 text-sm text-base-content outline-none transition placeholder:text-base-content/40 focus:border-primary focus:ring-4 focus:ring-primary/10 @error('name') border-red-400 focus:border-red-500 focus:ring-red-500/10 @else border-slate-200 @enderror" required autofocus aria-describedby="name-error">
                        </div>
                        @error('name')
                            <p id="name-error" class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div x-data="{ showPassword: false }">
                        <label for="password" class="mb-2 block text-sm font-semibold text-base-content/80">Password</label>
                        <div class="relative">
                            <i class="ri-lock-password-line pointer-events-none absolute left-4 top-1/2 -translate-y-1/2 text-lg text-base-content/40" aria-hidden="true"></i>
                            <input id="password" :type="showPassword ? 'text' : 'password'" name="password" autocomplete="current-password" placeholder="Masukkan password" class="h-11 w-full rounded-xl border border-base-300 bg-base-100 pl-11 pr-12 text-sm text-base-content outline-none transition placeholder:text-base-content/40 focus:border-primary focus:ring-4 focus:ring-primary/10 @error('password') border-red-400 focus:border-red-500 focus:ring-red-500/10 @else border-slate-200 @enderror" required aria-describedby="password-error">
                            <button type="button" @click="showPassword = !showPassword" class="absolute right-3 top-1/2 flex h-9 w-9 -translate-y-1/2 items-center justify-center rounded-lg text-base-content/40 transition hover:bg-base-200 hover:text-base-content focus:outline-none focus:ring-2 focus:ring-primary" :aria-label="showPassword ? 'Sembunyikan password' : 'Tampilkan password'">
                                <i :class="showPassword ? 'ri-eye-off-line' : 'ri-eye-line'" class="text-lg" aria-hidden="true"></i>
                            </button>
                        </div>
                        @error('password')
                            <p id="password-error" class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex items-center justify-between gap-4 pt-1">
                        <label for="remember" class="flex cursor-pointer items-center gap-2 text-sm text-base-content/70">
                            <input id="remember" type="checkbox" name="remember" class="h-4 w-4 rounded border-base-300 text-primary focus:ring-primary">
                            Ingat saya
                        </label>
                        @if (Route::has('password.request'))
                            <a href="{{ route('password.request') }}" class="text-sm font-semibold text-primary transition hover:text-primary/80 focus:outline-none focus:ring-2 focus:ring-primary focus:ring-offset-2">Lupa password?</a>
                        @endif
                    </div>

                    <button type="submit" class="flex h-11 w-full items-center justify-center gap-2 rounded-xl bg-primary text-primary-content shadow-lg shadow-primary/20 transition hover:bg-primary/90 focus:outline-none focus:ring-2 focus:ring-primary focus:ring-offset-2 active:scale-[0.99]">
                        Masuk
                        <i class="ri-arrow-right-line" aria-hidden="true"></i>
                    </button>
                </form>

                <p class="mt-5 text-center text-[11px] leading-4 text-base-content/50">Dengan masuk, Anda menggunakan akun resmi untuk mengakses sistem.</p>
            </div>
        </section>
    </main>
    </x-guest-layout>
