@extends('layouts.app')
@section('judul', 'Riwayat Perubahan')
@section('isi')
<div class="flex flex-wrap items-end justify-between gap-3">
    <div><h1 class="text-xl font-bold">Riwayat Perubahan</h1><p class="text-sm text-slate-500">Jejak audit perubahan data penting.</p></div>
    <form method="GET" class="flex items-center gap-2">
        <select name="tabel" class="input w-auto" aria-label="Tabel" onchange="this.form.submit()"><option value="">Semua tabel</option>@foreach ($tabel as $t)<option value="{{ $t }}" @selected(request('tabel') === $t)>{{ $t }}</option>@endforeach</select>
    </form>
</div>
<div class="card overflow-x-auto p-0 sm:p-0">
    <table class="w-full">
        <thead><tr><th class="th">Waktu</th><th class="th">Pengguna</th><th class="th">Tabel</th><th class="th">ID</th><th class="th">Nilai lama</th><th class="th">Nilai baru</th></tr></thead>
        <tbody>
        @forelse ($rows as $r)
            <tr><td class="td whitespace-nowrap">{{ $r->waktu?->format('d/m/Y H:i') }}</td><td class="td">{{ $r->user->nama ?? '—' }}</td><td class="td">{{ $r->tabel }}</td><td class="td">{{ $r->record_id }}</td>
                <td class="td max-w-xs break-words font-mono text-xs">{{ $r->nilai_lama ?? '—' }}</td><td class="td max-w-xs break-words font-mono text-xs">{{ $r->nilai_baru ?? '—' }}</td></tr>
        @empty
            <tr><td class="td text-center text-slate-500" colspan="6">Belum ada riwayat.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
{{ $rows->links() }}
@endsection
