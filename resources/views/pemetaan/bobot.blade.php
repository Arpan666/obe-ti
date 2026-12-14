@extends('layouts.app')
@section('judul', 'Bobot Kontribusi CPL')
@section('isi')
<div>
    <h1 class="text-xl font-bold">Bobot Kontribusi CPL</h1>
    <p class="text-sm text-slate-500">Tetapkan seberapa besar tiap CPMK menyumbang pada CPL. Total tiap CPL harus tepat 100%. NCPL = Σ (nilai CPMK × bobot kontribusi).</p>
</div>

@forelse ($cpl as $c)
    @php $total = $c->cpmkMap->sum('bobot'); @endphp
    <form method="POST" action="{{ route('pemetaan.bobot.simpan', $c) }}" class="card space-y-3">
        @csrf @method('PUT')
        <div class="flex flex-wrap items-center justify-between gap-2">
            <h2 class="font-semibold">{{ $c->kode }} <span class="font-normal text-slate-500">— {{ \Illuminate\Support\Str::limit($c->deskripsi, 90) }}</span></h2>
            @if ($c->cpmkMap->isNotEmpty())
                <span class="rounded-full px-2 py-0.5 text-xs font-semibold {{ abs($total - 100) < 0.01 ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-900' }}">
                    {{ abs($total - 100) < 0.01 ? '✔' : '✖' }} Total {{ fmt($total) }}%
                </span>
            @endif
        </div>
        @if ($c->cpmkMap->isEmpty())
            <p class="text-sm text-slate-500">Belum ada CPMK yang dipetakan ke CPL ini oleh dosen.</p>
        @else
            <div class="overflow-x-auto"><table class="w-full">
                <thead><tr><th class="th">Mata kuliah</th><th class="th">CPMK</th><th class="th w-40">Bobot (%)</th></tr></thead>
                <tbody>@foreach ($c->cpmkMap as $m)
                    <tr><td class="td">{{ $m->cpmk->mataKuliah->kode }} — {{ $m->cpmk->mataKuliah->nama }}</td><td class="td">{{ $m->cpmk->kode }} <span class="text-slate-500">{{ $m->cpmk->deskripsi }}</span></td>
                        <td class="td"><input type="number" step="0.01" min="0" max="100" name="bobot[{{ $m->id }}]" value="{{ old('bobot.'.$m->id, $m->bobot + 0) }}" class="input" aria-label="Bobot {{ $m->cpmk->kode }}"></td></tr>
                @endforeach</tbody>
            </table></div>
            <button class="btn btn-primary">Simpan bobot {{ $c->kode }}</button>
        @endif
    </form>
@empty
    <div class="card text-sm text-slate-500">Belum ada CPL.</div>
@endforelse
@endsection
