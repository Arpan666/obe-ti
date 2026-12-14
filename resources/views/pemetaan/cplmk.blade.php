@extends('layouts.app')
@section('judul', 'Matriks CPL–Mata Kuliah')
@section('isi')
<div>
    <h1 class="text-xl font-bold">Matriks CPL – Mata Kuliah</h1>
    <p class="text-sm text-slate-500">Centang CPL yang didukung tiap mata kuliah. Menghapus centang juga menghapus pemetaan CPMK–CPL yang terkait.</p>
</div>
<form method="POST" action="{{ route('pemetaan.cplmk.simpan') }}" class="space-y-3">
    @csrf
    <div class="card overflow-x-auto p-0 sm:p-0">
        <table class="w-full">
            <thead><tr><th class="th">Mata kuliah</th><th class="th">Smt</th>@foreach ($cpl as $c)<th class="th text-center" title="{{ $c->deskripsi }}">{{ $c->kode }}</th>@endforeach</tr></thead>
            <tbody>
            @forelse ($mk as $m)
                <tr>
                    <td class="td whitespace-nowrap">{{ $m->kode }} — {{ $m->nama }}</td><td class="td">{{ $m->semester }}</td>
                    @foreach ($cpl as $c)
                        <td class="td text-center"><input type="checkbox" name="map[{{ $m->id }}][]" value="{{ $c->id }}" @checked($m->cpl->contains('id', $c->id)) aria-label="{{ $m->kode }} – {{ $c->kode }}"></td>
                    @endforeach
                </tr>
            @empty
                <tr><td class="td text-center text-slate-500" colspan="{{ $cpl->count() + 2 }}">Belum ada mata kuliah. Tambahkan di Data Master.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <button class="btn btn-primary">Simpan matriks</button>
</form>
@endsection
