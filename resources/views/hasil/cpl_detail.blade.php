@extends('layouts.app')
@section('judul', 'Hasil CPL')
@section('isi')
<div class="flex flex-wrap items-end justify-between gap-3">
    <div>
        <a href="{{ route('hasil.cpl', ['angkatan' => $angkatan]) }}" class="text-sm text-indigo-700 hover:underline">← Semua CPL</a>
        <h1 class="text-xl font-bold">{{ $cpl->kode }}</h1>
        <p class="text-sm text-slate-500">{{ $cpl->deskripsi }}</p>
    </div>
    <form method="GET" class="flex items-center gap-2">
        <label for="angkatan" class="text-sm">Angkatan</label>
        <select id="angkatan" name="angkatan" class="input w-auto" onchange="this.form.submit()">
            <option value="">Semua</option>
            @foreach ($daftarAngkatan as $a)<option value="{{ $a }}" @selected($angkatan === (int) $a)>{{ $a }}</option>@endforeach
        </select>
    </form>
</div>

<div class="card overflow-x-auto p-0 sm:p-0">
    <div class="px-4 pt-4 font-semibold">CPMK pembentuk</div>
    <table class="w-full">
        <thead><tr><th class="th">Mata kuliah</th><th class="th">CPMK</th><th class="th">Bobot kontribusi</th></tr></thead>
        <tbody>
        @forelse ($pembentuk as $m)
            <tr><td class="td">{{ $m->cpmk->mataKuliah->kode }} — {{ $m->cpmk->mataKuliah->nama }}</td><td class="td">{{ $m->cpmk->kode }} <span class="text-slate-500">{{ $m->cpmk->deskripsi }}</span></td><td class="td">{{ fmt($m->bobot) }}%</td></tr>
        @empty
            <tr><td class="td text-center text-slate-500" colspan="3">Belum ada CPMK dengan bobot kontribusi.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>

<div class="card overflow-x-auto p-0 sm:p-0">
    <div class="px-4 pt-4 font-semibold">Capaian per mahasiswa ({{ $hasil->count() }})</div>
    <table class="w-full">
        <thead><tr><th class="th">NIM</th><th class="th">Nama</th><th class="th">Angkatan</th><th class="th">NCPL</th><th class="th">Bobot terisi</th><th class="th">Status (≥ {{ fmt($targetCpl, 0) }})</th></tr></thead>
        <tbody>
        @forelse ($hasil as $h)
            <tr><td class="td">{{ $h->mahasiswa->nim }}</td>
                <td class="td"><a class="text-indigo-700 hover:underline" href="{{ route('hasil.mahasiswa', $h->mahasiswa) }}">{{ $h->mahasiswa->nama }}</a></td>
                <td class="td">{{ $h->mahasiswa->angkatan }}</td><td class="td">{{ fmt($h->nilai) }} ({{ huruf($h->nilai) }})</td>
                <td class="td">{{ fmt($h->bobot_terisi, 0) }}%</td><td class="td">@include('partials.status', ['ok' => $h->tercapai])</td></tr>
        @empty
            <tr><td class="td text-center text-slate-500" colspan="6">Belum ada data.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
@endsection
