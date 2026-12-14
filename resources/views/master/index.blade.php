@extends('layouts.app')
@section('judul', $c['judul'])
@section('isi')
<div class="flex flex-wrap items-center justify-between gap-3">
    <h1 class="text-xl font-bold">{{ $c['judul'] }}</h1>
    <a href="{{ route('master.create', $slug) }}" class="btn btn-primary">+ Tambah</a>
</div>

@if (! empty($c['cari']))
    <form method="GET" class="flex gap-2">
        <input name="q" value="{{ $cari }}" placeholder="Cari…" class="input max-w-xs" aria-label="Cari">
        <button class="btn">Cari</button>
    </form>
@endif

<div class="card overflow-x-auto p-0 sm:p-0">
    <table class="w-full">
        <thead><tr>@foreach ($c['kolom'] as $k)<th class="th">{{ $k[1] }}</th>@endforeach<th class="th text-right">Aksi</th></tr></thead>
        <tbody>
        @forelse ($rows as $row)
            <tr>
                @foreach ($c['kolom'] as $k)
                    @php $v = data_get($row, $k[0]); @endphp
                    <td class="td">{{ ($k[2] ?? null) === 'bool' ? ($v ? '✔ Ya' : '✖ Tidak') : $v }}</td>
                @endforeach
                <td class="td whitespace-nowrap text-right">
                    @if (! empty($c['extra']))<a class="btn" href="{{ route($c['extra'], $row) }}">Dosen & Peserta</a>@endif
                    <a class="btn" href="{{ route('master.edit', [$slug, $row->id]) }}">Ubah</a>
                    <form method="POST" action="{{ route('master.destroy', [$slug, $row->id]) }}" class="inline" onsubmit="return confirm('Hapus data ini?')">
                        @csrf @method('DELETE')<button class="btn btn-danger">Hapus</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td class="td text-center text-slate-500" colspan="{{ count($c['kolom']) + 1 }}">Belum ada data.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
{{ $rows->links() }}

@if (! empty($c['import']))
    <form method="POST" action="{{ route('mahasiswa.impor') }}" class="card space-y-2">
        @csrf
        <h2 class="font-semibold">Impor massal</h2>
        <p class="text-sm text-slate-500">Satu mahasiswa per baris: <code>NIM;Nama;Angkatan</code> (pemisah titik koma, koma, atau tab). NIM yang sudah ada akan diperbarui.</p>
        <textarea name="data" rows="5" class="input font-mono" placeholder="2301001;Nama Mahasiswa;2023" required></textarea>
        <button class="btn btn-primary">Impor</button>
    </form>
@endif
@endsection
