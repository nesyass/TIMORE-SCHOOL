@php
    $content = data_get($tournament->payload, 'content', []);
    $cover = data_get($tournament->payload, 'cover');
    $regState = $tournament->teamRegistrationState();
    $registrationSuccess = (int) session('registered_tournament_id') === $tournament->id ? session('success') : null;
    $categories = $tournament->tournamentCategories();

    $heroImage = $cover
        ? $tournament->publicCoverUrl()
        : 'https://images.unsplash.com/photo-1526232761682-d26e03ac148e?auto=format&fit=crop&w=1600&q=80';
    // Badge = Status kegiatan dari admin, sama dengan kartu di landing page.
    $statusBadge = mb_strtoupper($tournament->eventStatusLabel());

    $startDate = $tournament->date?->locale('id')->translatedFormat('d M Y');
    $entryFee = isset($content['entry_fee']) && (float) $content['entry_fee'] > 0
        ? 'Rp '.\Illuminate\Support\Number::format((float) $content['entry_fee'], maxPrecision: 0, locale: 'id')
        : null;

@endphp
<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $tournament->title }} - Timore Soccer School</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@700;800&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    @include('partials.site-theme')
    <link rel="stylesheet" href="{{ asset('assets/site/css/academy.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/site/css/competition.css').'?v='.filemtime(public_path('assets/site/css/competition.css')) }}">
</head>
<body class="academy competition bg-dark-bg text-white font-sans antialiased overflow-x-hidden selection:bg-gold selection:text-black">

    <!-- =========================================================
         NAVBAR
    ========================================================== -->
    <header class="sticky top-0 z-50 bg-dark-bg/95 backdrop-blur-md border-b border-dark-border/70">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-20 flex items-center justify-between gap-2 sm:gap-3">

            <!-- Brand Logo -->
            <a href="{{ route('home') }}" class="flex items-center gap-2 sm:gap-2.5 min-w-0">
                <div class="w-9 h-9 sm:w-10 sm:h-10 flex items-center justify-center shrink-0" style="box-shadow:0 0 0 1px rgb(222 174 62 / 35%),0 4px 16px rgb(0 0 0 / 20%)">
                    <img
                        src="{{ asset('assets/admin/images/timore-crest.png') }}"
                        alt="Logo Timore Soccer School"
                        class="w-full h-full object-contain"
                        onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';"
                    >
                    <div class="hidden w-full h-full rounded-lg bg-neutral-900 border border-gold items-center justify-center text-gold font-display font-extrabold text-xs">
                        TSS
                    </div>
                </div>
                <div class="site-header-brand-name leading-tight min-w-0">
                    <span class="block font-display font-extrabold text-[13px] sm:text-base xl:text-lg tracking-wide text-white uppercase truncate">
                        TIMORE SOCCER SCHOOL
                    </span>
                    <span class="hidden sm:block text-[8px] sm:text-[9px] font-semibold tracking-[0.1em] text-gold uppercase truncate">
                        PUSAT PEMBINAAN SEPAKBOLA UNGGUL
                    </span>
                </div>
            </a>

            <!-- Desktop Navigation Links -->
            <nav class="hidden lg:flex items-center gap-4 xl:gap-6 text-[11px] xl:text-[13px] font-medium whitespace-nowrap">
                <a href="{{ url('/#beranda') }}" class="relative py-1 text-gray-300 hover:text-white transition whitespace-nowrap">
                    Beranda
                </a>
                <a href="{{ url('/#jadwal-latihan') }}" class="relative py-1 text-gray-300 hover:text-white transition whitespace-nowrap">
                    Jadwal Latihan
                </a>
                <a href="{{ url('/#turnamen') }}" class="relative py-1 text-gold font-semibold transition whitespace-nowrap">
                    Turnamen
                    <span class="absolute left-0 right-0 -bottom-1 h-[2px] bg-gold rounded-full"></span>
                </a>
                <a href="{{ url('/#profil-pelatih') }}" class="relative py-1 text-gray-300 hover:text-white transition whitespace-nowrap">
                    Profil Pelatih
                </a>
                <a href="{{ url('/#prestasi-ssb') }}" class="relative py-1 text-gray-300 hover:text-white transition whitespace-nowrap">
                    Prestasi SSB
                </a>
            </nav>

            <!-- Right Actions -->
            <div class="flex items-center gap-2 shrink-0">
                <a href="{{ route('login') }}" title="Masuk ke Akun" aria-label="Masuk ke Akun" class="site-button site-button--icon shrink-0">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                        <circle cx="12" cy="7" r="4"></circle>
                    </svg>
                </a>
                @include('partials.site-theme-toggle')
                <button type="button" id="mobileMenuBtn" aria-label="Buka menu navigasi" aria-expanded="false" aria-controls="mobileMenu" class="site-button site-button--icon lg:hidden">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>
            </div>
        </div>

        <!-- Mobile Dropdown Navigation -->
        <div id="mobileMenu" class="hidden lg:hidden bg-dark-surface border-t border-dark-border px-4 py-4 space-y-2.5 text-sm">
            <a href="{{ url('/#beranda') }}" class="block py-1.5 text-gray-300 hover:text-gold">Beranda</a>
            <a href="{{ url('/#jadwal-latihan') }}" class="block py-1.5 text-gray-300 hover:text-gold">Jadwal Latihan</a>
            <a href="{{ url('/#turnamen') }}" class="block py-1.5 text-gold font-semibold">Turnamen</a>
            <a href="{{ url('/#profil-pelatih') }}" class="block py-1.5 text-gray-300 hover:text-gold">Profil Pelatih</a>
            <a href="{{ url('/#prestasi-ssb') }}" class="block py-1.5 text-gray-300 hover:text-gold">Prestasi SSB</a>
            <a href="{{ route('login') }}" class="block py-1.5 text-gray-300 hover:text-gold">Portal Siswa</a>
        </div>
    </header>

    <main class="competition-page">
        <div class="cup-nav"><a href="{{ route('public.tournaments') }}">Semua turnamen</a><span>/</span>Detail turnamen</div>
        <section class="competition-intro">
            <a class="competition-poster" href="{{ $heroImage }}" target="_blank" rel="noopener" aria-label="Buka poster ukuran penuh">
                <img src="{{ $heroImage }}" alt="{{ $content['image_alt'] ?? $tournament->title }}">
            </a>
            <div class="competition-info">
                <div class="competition-state"><x-admin.icon name="trophy"/> {{ $statusBadge }}</div>
                <h1>{{ $tournament->title }}</h1>
                <dl>
                    <div><dt>Tanggal</dt><dd>{{ $startDate ?: 'Belum diumumkan' }}</dd></div>
                    <div><dt>Lokasi</dt><dd>{{ $tournament->subtitle ?: (filled($content['address'] ?? null) ? $content['address'] : 'Belum diumumkan') }}
                        @if ($tournament->subtitle && !empty($content['address']) && trim($content['address']) !== trim((string) $tournament->subtitle))
                            <small>{{ $content['address'] }}</small>
                        @endif
                    </dd></div>
                    <div><dt>Kelompok usia</dt><dd>{{ implode(', ', $categories) ?: 'Belum ditentukan' }}</dd></div>
                    <div><dt>Biaya per tim</dt><dd>{{ $entryFee ?? (isset($content['entry_fee']) ? 'Gratis' : 'Belum diumumkan') }}</dd></div>
                </dl>
                @if ($regState !== 'open' && in_array($tournament->eventStatus(), ['upcoming','ongoing']))
                    <p class="competition-closed">{{ $tournament->eventStatus() === 'upcoming' ? 'Pendaftaran tim belum dibuka.' : 'Pendaftaran tim ditutup.' }}</p>
                @endif
            </div>
        </section>
        <div @class(['competition-body', 'with-entry' => $regState === 'open'])>
            <section class="competition-story">
                <h2>Tentang turnamen</h2>
                @if(!empty($content['summary']))<p>{{ $content['summary'] }}</p>@endif
                @if(data_get($tournament->payload, 'notes'))<p>{{ data_get($tournament->payload, 'notes') }}</p>@endif
                <dl class="organizer">
                    <div><dt>Penyelenggara</dt><dd>{{ ($content['organizer'] ?? null) ?: 'Timore Soccer School' }}</dd></div>
                    @if (!empty($content['contact']))
                        <div><dt>Kontak panitia</dt><dd>{{ $content['contact'] }}</dd></div>
                    @endif
                </dl>
                @if(!empty($content['rules']))
                    <h3>Ketentuan pendaftaran tim</h3>
                    <p>{{ $content['rules'] }}</p>
                @endif
            </section>
        @if ($regState === 'open')
            <section id="daftar-tim" tabindex="-1">
                <h2>Pendaftaran tim</h2>
                @if (!empty($content['closes_on']))
                    <p class="form-event">Daftar sampai {{ \Illuminate\Support\Carbon::parse($content['closes_on'])->locale('id')->translatedFormat('d F Y') }} (WIT)</p>
                @endif
                @if ($registrationSuccess)
                    <div class="mb-5 rounded-lg bg-emerald-500/10 border border-emerald-500/30 px-4 py-3 text-xs text-emerald-400">
                        {{ $registrationSuccess }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="mb-5 rounded-lg bg-red-500/10 border border-red-500/30 px-4 py-3 text-xs text-red-400">
                        <ul class="list-disc pl-4 space-y-0.5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @unless($registrationSuccess)
                <form method="POST"  action="{{ route('public.tournaments.register', $tournament) }}" class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    @csrf
                    <div>
                        <label for="club" class="block text-[10px] font-bold tracking-wider text-gray-300 uppercase mb-1.5">Nama SSB atau klub</label>
                        <input id="club" name="club" type="text" value="{{ old('club') }}" required maxlength="120" placeholder="Contoh: SSB Garuda Muda" class="w-full bg-dark-input border border-dark-border rounded-lg px-3.5 py-2.5 text-sm text-white placeholder-gray-500 focus:outline-none focus:border-gold">
                    </div>
                    <div>
                        <label for="team" class="block text-[10px] font-bold tracking-wider text-gray-300 uppercase mb-1.5">Nama tim</label>
                        <input id="team" name="team" type="text" value="{{ old('team') }}" required maxlength="120" placeholder="Contoh: Garuda Muda A" class="w-full bg-dark-input border border-dark-border rounded-lg px-3.5 py-2.5 text-sm text-white placeholder-gray-500 focus:outline-none focus:border-gold">
                    </div>
                    <div>
                        <label for="category" class="block text-[10px] font-bold tracking-wider text-gray-300 uppercase mb-1.5">Kategori usia</label>
                        <select id="category" name="category" required class="w-full bg-dark-input border border-dark-border rounded-lg px-3.5 py-2.5 text-sm text-white focus:outline-none focus:border-gold">
                            <option value="">Pilih kategori</option>
                            @foreach ($categories as $cat)
                                <option value="{{ $cat }}" @selected(old('category') === $cat)>{{ $cat }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label for="contact_name" class="block text-[10px] font-bold tracking-wider text-gray-300 uppercase mb-1.5">Penanggung jawab</label>
                        <input id="contact_name" name="contact_name" type="text" value="{{ old('contact_name') }}" required maxlength="120" placeholder="Nama lengkap" class="w-full bg-dark-input border border-dark-border rounded-lg px-3.5 py-2.5 text-sm text-white placeholder-gray-500 focus:outline-none focus:border-gold">
                    </div>
                    <div class="sm:col-span-2">
                        <label for="whatsapp" class="block text-[10px] font-bold tracking-wider text-gray-300 uppercase mb-1.5">WhatsApp penanggung jawab</label>
                        <input id="whatsapp" name="whatsapp" type="tel" value="{{ old('whatsapp') }}" required maxlength="22" placeholder="0812-xxxx-xxxx" class="w-full bg-dark-input border border-dark-border rounded-lg px-3.5 py-2.5 text-sm text-white placeholder-gray-500 focus:outline-none focus:border-gold">
                    </div>
                    <div class="sm:col-span-2 flex justify-end pt-2">
                        <button type="submit" class="site-button site-button--primary">
                            Kirim pendaftaran tim
                        </button>
                    </div>
                </form>
                @endunless
            </section>
        @endif

        </div>
    </main>

    @include('partials.footer', ['footerSpacing' => 'mt-12'])

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const mobileMenuBtn = document.getElementById('mobileMenuBtn');
            const mobileMenu = document.getElementById('mobileMenu');
            if (mobileMenuBtn && mobileMenu) {
                mobileMenuBtn.addEventListener('click', () => {
                    const isHidden = mobileMenu.classList.toggle('hidden');
                    mobileMenuBtn.setAttribute('aria-expanded', String(!isHidden));
                });
                mobileMenu.querySelectorAll('a').forEach(link => {
                    link.addEventListener('click', () => {
                        mobileMenu.classList.add('hidden');
                        mobileMenuBtn.setAttribute('aria-expanded', 'false');
                    });
                });
            }

            @if($errors->any() || $registrationSuccess)
                document.getElementById('daftar-tim')?.focus();
            @endif
        });
    </script>
</body>
</html>
