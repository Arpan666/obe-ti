@extends('layouts.app')
@section('judul', 'Input Nilai')
@section('isi')
<div class="flex flex-wrap items-end justify-between gap-3">
    <div>
        <h1 class="text-xl font-bold">Input Nilai</h1>
        <p class="text-sm text-slate-500">{{ auth()->user()->isDosen() ? 'Kelas yang Anda ampu.' : 'Semua kelas (mode lihat).' }}</p>
    </div>
    <form method="GET" class="flex items-center gap-2">
        <label for="ta" class="text-sm">Periode</label>
        <select id="ta" name="ta" class="input w-auto" onchange="this.form.submit()">
            @foreach ($ta as $t)<option value="{{ $t->id }}" @selected($taId === $t->id)>{{ $t->label }}</option>@endforeach
        </select>
    </form>
</div>
<div class="card overflow-x-auto p-0 sm:p-0">
    <table class="w-full">
        <thead><tr><th class="th">Mata kuliah</th><th class="th">Kelas</th><th class="th">Dosen</th><th class="th">Peserta</th><th class="th"></th></tr></thead>
        <tbody>
        @forelse ($kelas as $k)
            <tr><td class="td">{{ $k->mataKuliah->kode }} — {{ $k->mataKuliah->nama }}</td><td class="td">{{ $k->nama_kelas }}</td><td class="td">{{ $k->dosen_nama }}</td><td class="td">{{ $k->peserta_count }}</td>
                <td class="td whitespace-nowrap text-right"><a class="btn" href="{{ route('nilai.komponen', $k) }}">Komponen & bobot</a> <a class="btn btn-primary" href="{{ route('nilai.input', $k) }}">{{ auth()->user()->isDosen() ? 'Input nilai' : 'Lihat nilai' }}</a></td></tr>
        @empty
            <tr><td class="td text-center text-slate-500" colspan="5">Tidak ada kelas pada periode ini.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
@endsection
