@extends('layouts.app')
@section('judul', 'Laporan')
@section('isi')
<div>
    <h1 class="text-xl font-bold">Laporan PDF</h1>
    <p class="text-sm text-slate-500">Laporan capaian untuk pimpinan prodi. Dokumen terbuka di tab baru dan dapat diunduh atau dicetak.</p>
</div>
<div class="grid gap-4 md:grid-cols-2">
    <form method="GET" class="card space-y-3" onsubmit="if(!this.kelas.value){return false}this.action='{{ url('/laporan/cpmk') }}/'+this.kelas.value" target="_blank">
        <h2 class="font-semibold">Laporan capaian CPMK</h2>
        <label class="lbl" for="kelas">Kelas kuliah</label>
        <select id="kelas" name="kelas" class="input" required>
            <option value="">— pilih —</option>
            @foreach ($kelas as $k)<option value="{{ $k->id }}">{{ $k->mataKuliah->nama }} — {{ $k->nama_kelas }} ({{ $k->tahunAkademik->label }})</option>@endforeach
        </select>
        <button class="btn btn-primary">Buat PDF</button>
    </form>
    <form method="GET" action="{{ route('laporan.cpl') }}" target="_blank" class="card space-y-3">
        <h2 class="font-semibold">Laporan capaian CPL</h2>
        <label class="lbl" for="angkatan">Angkatan</label>
        <select id="angkatan" name="angkatan" class="input"><option value="">Seluruh prodi</option>@foreach ($daftarAngkatan as $a)<option value="{{ $a }}">{{ $a }}</option>@endforeach</select>
        <button class="btn btn-primary">Buat PDF</button>
    </form>
</div>
@endsection
