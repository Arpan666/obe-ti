@extends('layouts.app')
@section('judul', 'Komponen Asesmen')
@section('isi')
<div>
    <a href="{{ route('nilai.index') }}" class="text-sm text-indigo-700 hover:underline">← Daftar kelas</a>
    <h1 class="text-xl font-bold">Komponen & Bobot Asesmen</h1>
    <p class="text-sm text-slate-500">{{ $kelas->mataKuliah->nama }} — Kelas {{ $kelas->nama_kelas }} · {{ $kelas->tahunAkademik->label }}. Total bobot komponen tiap CPMK harus 100%.</p>
    <a href="{{ route('nilai.input', $kelas) }}" class="btn btn-primary mt-2">Ke input nilai →</a>
</div>

@forelse ($cpmk as $c)
    @php $daftar = $komponen->get($c->id, collect()); $total = $daftar->sum('bobot'); @endphp
    <div class="card space-y-3">
        <div class="flex flex-wrap items-center justify-between gap-2">
            <h2 class="font-semibold">{{ $c->kode }} <span class="font-normal text-slate-500">{{ $c->deskripsi }}</span></h2>
            @if ($daftar->isNotEmpty())
                <span class="rounded-full px-2 py-0.5 text-xs font-semibold {{ abs($total - 100) < 0.01 ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-900' }}">{{ abs($total - 100) < 0.01 ? '✔' : '✖' }} Total {{ fmt($total) }}%</span>
            @endif
        </div>

        @foreach ($daftar as $k)
            <div class="flex flex-wrap items-center gap-2">
                <form method="POST" action="{{ route('nilai.komponen.ubah', [$kelas, $k]) }}" class="flex flex-1 flex-wrap items-center gap-2">
                    @csrf @method('PUT')
                    <input name="nama" value="{{ $k->nama }}" class="input max-w-[14rem]" aria-label="Nama komponen" @disabled(! $boleh)>
                    <input name="bobot" type="number" step="0.01" min="0.01" max="100" value="{{ $k->bobot + 0 }}" class="input w-28" aria-label="Bobot (%)" @disabled(! $boleh)> <span class="text-sm">%</span>
                    @if ($boleh)<button class="btn">Simpan</button>@endif
                </form>
                @if ($boleh)
                    <form method="POST" action="{{ route('nilai.komponen.hapus', [$kelas, $k]) }}" onsubmit="return confirm('Hapus komponen beserta nilainya?')">@csrf @method('DELETE')<button class="btn btn-danger">Hapus</button></form>
                @endif
            </div>
        @endforeach

        @if ($boleh)
            <form method="POST" action="{{ route('nilai.komponen.tambah', $kelas) }}" class="flex flex-wrap items-center gap-2 border-t border-dashed border-slate-200 pt-3">
                @csrf
                <input type="hidden" name="cpmk_id" value="{{ $c->id }}">
                <input name="nama" placeholder="Tugas / UTS / UAS / Proyek" class="input max-w-[14rem]" aria-label="Nama komponen baru" required>
                <input name="bobot" type="number" step="0.01" min="0.01" max="100" placeholder="Bobot" class="input w-28" aria-label="Bobot baru (%)" required> <span class="text-sm">%</span>
                <button class="btn btn-primary">+ Tambah komponen</button>
            </form>
        @endif
    </div>
@empty
    <div class="card text-sm text-slate-500">Mata kuliah ini belum punya CPMK. Dosen menyusunnya di menu Pemetaan.</div>
@endforelse
@endsection
