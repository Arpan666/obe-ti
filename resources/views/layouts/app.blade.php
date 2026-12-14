<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('judul', 'Dashboard') — OBE Teknik Informatika</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style type="text/tailwindcss">
        @layer components {
            .btn { @apply inline-flex items-center justify-center rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm font-medium text-slate-700 hover:bg-slate-100 focus:outline-none focus:ring-2 focus:ring-indigo-400; }
            .btn-primary { @apply border-indigo-600 bg-indigo-600 text-white hover:bg-indigo-700; }
            .btn-danger { @apply border-red-300 text-red-700 hover:bg-red-50; }
            .input { @apply w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-200; }
            .input-err { @apply border-red-500 bg-red-50; }
            .card { @apply rounded-xl border border-slate-200 bg-white p-4 shadow-sm sm:p-5; }
            .th { @apply whitespace-nowrap bg-slate-100 px-3 py-2 text-left text-xs font-semibold uppercase tracking-wide text-slate-600; }
            .td { @apply border-t border-slate-100 px-3 py-2 align-top text-sm; }
            .lbl { @apply mb-1 block text-sm font-medium text-slate-700; }
            .err { @apply mt-1 text-xs text-red-600; }
        }
    </style>
</head>
<body class="bg-slate-50 text-slate-800">
@php
    $u = auth()->user();
    $menu = [['Dashboard', route('dashboard'), 'dashboard', []]];
    if ($u->isAdmin()) {
        $menu[] = ['Data Master', route('master.index', 'pengguna'), 'master.*|kelas.*', [
            ['Pengguna & Dosen', route('master.index', 'pengguna'), 'master.*', 'pengguna'],
            ['Tahun Akademik', route('master.index', 'tahun-akademik'), 'master.*', 'tahun-akademik'],
            ['Kelas Kuliah', route('master.index', 'kelas'), 'kelas.*|master.*', 'kelas'],
            ['CPL', route('master.index', 'cpl'), 'master.*', 'cpl'],
            ['Mata Kuliah', route('master.index', 'mata-kuliah'), 'master.*', 'mata-kuliah'],
            ['Mahasiswa', route('master.index', 'mahasiswa'), 'master.*', 'mahasiswa'],
        ]];
        $menu[] = ['Pemetaan', route('pemetaan.cplmk'), 'pemetaan.*', [
            ['Matriks CPL–Mata Kuliah', route('pemetaan.cplmk'), 'pemetaan.cplmk*', null],
            ['CPMK & Pemetaan CPL', route('pemetaan.cpmk'), 'pemetaan.cpmk*', null],
            ['Bobot Kontribusi CPL', route('pemetaan.bobot'), 'pemetaan.bobot*', null],
        ]];
    }
    if ($u->isDosen()) {
        $menu[] = ['Pemetaan', route('pemetaan.cpmk'), 'pemetaan.*', []];
    }
    if ($u->isAdmin() || $u->isDosen()) {
        $menu[] = ['Input Nilai', route('nilai.index'), 'nilai.*', []];
    }
    $menu[] = ['Hasil CPMK', route('hasil.cpmk'), 'hasil.cpmk', []];
    $menu[] = ['Hasil CPL', route('hasil.cpl'), 'hasil.cpl*|hasil.mahasiswa', []];
    $menu[] = ['Laporan', route('laporan.index'), 'laporan.*', []];
    if ($u->isAdmin()) {
        $menu[] = ['Pengaturan', route('pengaturan.index'), 'pengaturan.*', [
            ['Parameter Penilaian', route('pengaturan.index'), 'pengaturan.index', null],
            ['Riwayat Perubahan', route('pengaturan.riwayat'), 'pengaturan.riwayat', null],
        ]];
    }
    if ($u->isKaprodi()) {
        $menu[] = ['Riwayat Perubahan', route('pengaturan.riwayat'), 'pengaturan.riwayat', []];
    }
    $aktif = fn ($pola) => request()->routeIs(...explode('|', $pola));
@endphp

<div class="min-h-screen md:flex">
    <aside id="side" class="fixed inset-y-0 left-0 z-30 hidden w-64 shrink-0 overflow-y-auto bg-slate-900 p-4 text-slate-200 md:static md:block">
        <div class="mb-6">
            <div class="text-lg font-bold text-white">OBE Teknik Informatika</div>
            <div class="text-xs text-slate-400">Politeknik Negeri Lhokseumawe</div>
        </div>
        <nav class="space-y-1" aria-label="Menu utama">
            @foreach ($menu as [$label, $href, $pola, $anak])
                <a href="{{ $href }}" class="block rounded-lg px-3 py-2 text-sm font-medium {{ $aktif($pola) ? 'bg-indigo-600 text-white' : 'hover:bg-slate-800' }}">{{ $label }}</a>
                @if ($anak && $aktif($pola))
                    <div class="ml-3 space-y-1 border-l border-slate-700 pl-3">
                        @foreach ($anak as [$l2, $h2, $p2, $slug])
                            @php $sub = $slug ? (request()->route('slug') === $slug || ($slug === 'kelas' && request()->routeIs('kelas.*'))) : $aktif($p2); @endphp
                            <a href="{{ $h2 }}" class="block rounded px-2 py-1 text-xs {{ $sub ? 'font-semibold text-white' : 'text-slate-400 hover:text-white' }}">{{ $l2 }}</a>
                        @endforeach
                    </div>
                @endif
            @endforeach
        </nav>
    </aside>

    <div class="min-w-0 flex-1">
        <header class="sticky top-0 z-20 flex items-center justify-between border-b border-slate-200 bg-white px-4 py-3">
            <button type="button" class="btn md:hidden" onclick="document.getElementById('side').classList.toggle('hidden')" aria-label="Buka menu">☰ Menu</button>
            <div class="hidden text-sm text-slate-500 md:block">@yield('judul', 'Dashboard')</div>
            <div class="flex items-center gap-3 text-sm">
                <a href="{{ route('akun') }}" class="text-right leading-tight hover:underline">
                    <span class="block font-medium">{{ $u->nama }}</span>
                    <span class="block text-xs text-slate-500">{{ $u->namaPeran() }}</span>
                </a>
                <form method="POST" action="{{ route('logout') }}">@csrf<button class="btn">Keluar</button></form>
            </div>
        </header>

        <main class="mx-auto max-w-7xl space-y-4 p-4 sm:p-6">
            @if (session('sukses'))
                <div class="rounded-lg border border-emerald-300 bg-emerald-50 px-4 py-3 text-sm text-emerald-800" role="status">✔ {{ session('sukses') }}</div>
            @endif
            @if (session('galat'))
                <div class="rounded-lg border border-red-300 bg-red-50 px-4 py-3 text-sm text-red-800" role="alert">✖ {{ session('galat') }}</div>
            @endif
            @if (session('peringatan'))
                <div class="rounded-lg border border-amber-300 bg-amber-50 px-4 py-3 text-sm text-amber-900" role="alert">
                    <div class="font-semibold">Perlu perhatian:</div>
                    <ul class="list-disc pl-5">@foreach (session('peringatan') as $w)<li>{{ $w }}</li>@endforeach</ul>
                </div>
            @endif
            @if ($errors->any() && ! session('galat'))
                <div class="rounded-lg border border-red-300 bg-red-50 px-4 py-3 text-sm text-red-800" role="alert">
                    <div class="font-semibold">Periksa isian berikut:</div>
                    <ul class="list-disc pl-5">@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
                </div>
            @endif

            @yield('isi')
        </main>
    </div>
</div>
@stack('skrip')
</body>
</html>
