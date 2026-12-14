@extends('layouts.app')
@section('judul', 'Kelas Kuliah')
@section('isi')
<div>
    <a href="{{ route('master.index', 'kelas') }}" class="text-sm text-indigo-700 hover:underline">← Daftar kelas</a>
    <h1 class="text-xl font-bold">{{ $kelas->mataKuliah->nama }} — Kelas {{ $kelas->nama_kelas }}</h1>
    <p class="text-sm text-slate-500">{{ $kelas->tahunAkademik->label }} · {{ $kelas->mataKuliah->kode }}</p>
</div>

<div class="grid gap-4 lg:grid-cols-2">
    <div class="card space-y-3">
        <h2 class="font-semibold">Dosen pengampu</h2>
        <ul class="divide-y divide-slate-100 text-sm">
            @forelse ($kelas->dosen as $d)
                <li class="flex items-center justify-between py-2">
                    <span>{{ $d->nama }} <span class="text-slate-400">{{ $d->nidn }}</span></span>
                    <form method="POST" action="{{ route('kelas.dosen.hapus', [$kelas, $d]) }}" onsubmit="return confirm('Hapus penugasan?')">@csrf @method('DELETE')<button class="btn btn-danger">Hapus</button></form>
                </li>
            @empty
                <li class="py-2 text-slate-500">Belum ada dosen ditugaskan.</li>
            @endforelse
        </ul>
        <form method="POST" action="{{ route('kelas.dosen.tambah', $kelas) }}" class="flex gap-2">
            @csrf
            <select name="dosen_id" class="input" required aria-label="Dosen">
                <option value="">— pilih dosen —</option>
                @foreach ($dosenTersedia as $d)<option value="{{ $d->id }}">{{ $d->nama }}</option>@endforeach
            </select>
            <button class="btn btn-primary">Tugaskan</button>
        </form>
        @if ($dosenTersedia->isEmpty() && $kelas->dosen->isEmpty())
            <p class="text-xs text-slate-500">Belum ada dosen. Buat akun berperan Dosen di Data Master › Pengguna & Dosen.</p>
        @endif
    </div>

    <div class="card space-y-3">
        <h2 class="font-semibold">Tambah peserta</h2>
        <form method="POST" action="{{ route('kelas.peserta.tambah', $kelas) }}" class="space-y-2">
            @csrf
            <label class="lbl" for="nim">NIM (satu per baris atau dipisah koma)</label>
            <textarea id="nim" name="nim" rows="3" class="input font-mono"></textarea>
            <label class="lbl" for="ang">atau seluruh mahasiswa angkatan</label>
            <select id="ang" name="angkatan" class="input"><option value="">—</option>@foreach ($angkatan as $a)<option value="{{ $a }}">{{ $a }}</option>@endforeach</select>
            <button class="btn btn-primary">Tambahkan</button>
        </form>
    </div>
</div>

<div class="card overflow-x-auto p-0 sm:p-0">
    <div class="px-4 pt-4 font-semibold">Peserta kuliah ({{ $peserta->count() }})</div>
    <table class="w-full">
        <thead><tr><th class="th">NIM</th><th class="th">Nama</th><th class="th">Angkatan</th><th class="th"></th></tr></thead>
        <tbody>
        @forelse ($peserta as $p)
            <tr><td class="td">{{ $p->mahasiswa->nim }}</td><td class="td">{{ $p->mahasiswa->nama }}</td><td class="td">{{ $p->mahasiswa->angkatan }}</td>
                <td class="td text-right"><form method="POST" action="{{ route('kelas.peserta.hapus', [$kelas, $p]) }}" onsubmit="return confirm('Keluarkan peserta? Nilainya di kelas ini ikut terhapus.')">@csrf @method('DELETE')<button class="btn btn-danger">Keluarkan</button></form></td></tr>
        @empty
            <tr><td class="td text-center text-slate-500" colspan="4">Belum ada peserta.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
@endsection
