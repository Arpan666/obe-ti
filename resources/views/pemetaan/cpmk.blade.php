@extends('layouts.app')
@section('judul', 'CPMK & Pemetaan')
@section('isi')
<div>
    <h1 class="text-xl font-bold">CPMK & Pemetaan CPMK–CPL</h1>
    <p class="text-sm text-slate-500">Dosen menyusun CPMK pada mata kuliah yang diampu dan menandai CPL yang dipetakan. Bobot kontribusi ditetapkan Admin Prodi.</p>
</div>

<form method="GET" class="flex flex-wrap items-center gap-2">
    <label for="mk" class="text-sm">Mata kuliah</label>
    <select id="mk" name="mk" class="input w-auto max-w-full" onchange="this.form.submit()">
        <option value="">— pilih —</option>
        @foreach ($daftarMk as $m)<option value="{{ $m->id }}" @selected($mk && $mk->id === $m->id)>{{ $m->kode }} — {{ $m->nama }}</option>@endforeach
    </select>
</form>
@if ($daftarMk->isEmpty())
    <div class="card text-sm text-slate-500">Belum ada mata kuliah yang dapat dikelola. Dosen perlu ditugaskan pada kelas oleh Admin Prodi.</div>
@endif

@if ($mk)
    @if ($cplMk->isEmpty())
        <div class="rounded-lg border border-amber-300 bg-amber-50 px-4 py-3 text-sm text-amber-900">Mata kuliah ini belum dipetakan ke CPL. Minta Admin Prodi mengisi Matriks CPL–Mata Kuliah.</div>
    @endif

    @foreach ($cpmk as $c)
        <div class="card space-y-3">
            <form method="POST" action="{{ route('pemetaan.cpmk.ubah', $c) }}" class="grid gap-2 sm:grid-cols-[8rem_1fr_auto]">
                @csrf @method('PUT')
                <input name="kode" value="{{ $c->kode }}" class="input" aria-label="Kode CPMK" @disabled(! $boleh)>
                <input name="deskripsi" value="{{ $c->deskripsi }}" class="input" aria-label="Deskripsi CPMK" @disabled(! $boleh)>
                @if ($boleh)<button class="btn">Simpan</button>@endif
            </form>
            <form method="POST" action="{{ route('pemetaan.cpmk.cpl', $c) }}" class="flex flex-wrap items-center gap-x-4 gap-y-2 text-sm">
                @csrf
                <span class="font-medium">Dipetakan ke CPL:</span>
                @forelse ($cplMk as $l)
                    @php $map = $c->cplMap->firstWhere('cpl_id', $l->id); @endphp
                    <label class="inline-flex items-center gap-1"><input type="checkbox" name="cpl[]" value="{{ $l->id }}" @checked($map) @disabled(! $boleh)> {{ $l->kode }}@if ($map) <span class="text-xs text-slate-500">(bobot {{ fmt($map->bobot, 0) }}%)</span>@endif</label>
                @empty
                    <span class="text-slate-400">—</span>
                @endforelse
                @if ($boleh && $cplMk->isNotEmpty())<button class="btn">Simpan pemetaan</button>@endif
            </form>
            @if ($boleh)
                <form method="POST" action="{{ route('pemetaan.cpmk.hapus', $c) }}" onsubmit="return confirm('Hapus CPMK beserta komponen dan hasilnya?')">@csrf @method('DELETE')<button class="btn btn-danger">Hapus CPMK</button></form>
            @endif
        </div>
    @endforeach

    @if ($boleh)
        <form method="POST" action="{{ route('pemetaan.cpmk.simpan') }}" class="card grid gap-2 sm:grid-cols-[8rem_1fr_auto]">
            @csrf
            <input type="hidden" name="mata_kuliah_id" value="{{ $mk->id }}">
            <input name="kode" placeholder="CPMK-{{ $cpmk->count() + 1 }}" value="{{ old('kode') }}" class="input" aria-label="Kode CPMK baru" required>
            <input name="deskripsi" placeholder="Deskripsi CPMK baru" value="{{ old('deskripsi') }}" class="input" aria-label="Deskripsi CPMK baru" required>
            <button class="btn btn-primary">+ Tambah CPMK</button>
        </form>
    @elseif (! auth()->user()->isDosen())
        <p class="text-sm text-slate-500">Hanya dosen pengampu yang dapat mengubah CPMK. Anda dalam mode lihat.</p>
    @endif
@endif
@endsection
