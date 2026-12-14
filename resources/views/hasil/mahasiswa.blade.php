@extends('layouts.app')
@section('judul', 'Capaian Mahasiswa')
@section('isi')
<div>
    <a href="javascript:history.back()" class="text-sm text-indigo-700 hover:underline">← Kembali</a>
    <h1 class="text-xl font-bold">{{ $mahasiswa->nama }}</h1>
    <p class="text-sm text-slate-500">NIM {{ $mahasiswa->nim }} · Angkatan {{ $mahasiswa->angkatan }}</p>
</div>
@foreach ($cpl as $c)
    <div class="card space-y-2">
        <div class="flex flex-wrap items-center justify-between gap-2">
            <h2 class="font-semibold">{{ $c->kode }}</h2>
            <div class="flex items-center gap-3 text-sm">
                @if ($c->hasilMhs)
                    <span class="text-lg font-bold">{{ fmt($c->hasilMhs->nilai) }} ({{ huruf($c->hasilMhs->nilai) }})</span>
                    <span class="text-xs text-slate-500">bobot terisi {{ fmt($c->hasilMhs->bobot_terisi, 0) }}%</span>
                    @include('partials.status', ['ok' => $c->hasilMhs->tercapai])
                @else
                    <span class="text-slate-400">Belum ada nilai</span>
                @endif
            </div>
        </div>
        <p class="text-sm text-slate-500">{{ $c->deskripsi }}</p>
        @if ($c->pembentuk->isNotEmpty())
            <div class="overflow-x-auto"><table class="w-full">
                <thead><tr><th class="th">Mata kuliah</th><th class="th">CPMK</th><th class="th">Bobot kontribusi</th><th class="th">Nilai CPMK</th></tr></thead>
                <tbody>@foreach ($c->pembentuk as $m)
                    <tr><td class="td">{{ $m->cpmk->mataKuliah->nama }}</td><td class="td">{{ $m->cpmk->kode }}</td><td class="td">{{ fmt($m->bobot) }}%</td>
                        <td class="td">{{ $m->hasilCpmk ? fmt($m->hasilCpmk->nilai).' ('.huruf($m->hasilCpmk->nilai).')' : '–' }}</td></tr>
                @endforeach</tbody>
            </table></div>
        @endif
    </div>
@endforeach
@endsection
