@extends('layouts.app')
@section('judul', 'Input Nilai')
@section('isi')
@php $cpmkList = $komponen->pluck('cpmk')->unique('id')->values(); @endphp
<div>
    <a href="{{ route('nilai.index') }}" class="text-sm text-indigo-700 hover:underline">← Daftar kelas</a>
    <h1 class="text-xl font-bold">Input Nilai — {{ $kelas->mataKuliah->nama }} (Kelas {{ $kelas->nama_kelas }})</h1>
    <p class="text-sm text-slate-500">{{ $kelas->tahunAkademik->label }}. Skala 0–100; kosongkan bila belum ada nilai. Kolom CPMK tampil setelah semua komponennya terisi dan total bobot 100%.</p>
</div>

@if ($komponen->isEmpty())
    <div class="card text-sm">Belum ada komponen asesmen. <a class="text-indigo-700 underline" href="{{ route('nilai.komponen', $kelas) }}">Atur komponen & bobot dulu</a>.</div>
@elseif ($peserta->isEmpty())
    <div class="card text-sm text-slate-500">Kelas belum punya peserta. Admin Prodi menambahkannya di Data Master › Kelas Kuliah.</div>
@else
    <form method="POST" action="{{ route('nilai.simpan', $kelas) }}" class="space-y-3">
        @csrf
        <div class="card overflow-x-auto p-0 sm:p-0">
            <table class="w-full">
                <thead>
                    <tr>
                        <th class="th" rowspan="2">NIM</th><th class="th" rowspan="2">Nama</th>
                        @foreach ($cpmkList as $c)
                            <th class="th border-l border-slate-300 text-center" colspan="{{ $komponen->where('cpmk_id', $c->id)->count() + 1 }}">{{ $c->kode }}</th>
                        @endforeach
                    </tr>
                    <tr>
                        @foreach ($cpmkList as $c)
                            @foreach ($komponen->where('cpmk_id', $c->id) as $k)
                                <th class="th border-l border-slate-300 normal-case">{{ $k->nama }} <span class="text-slate-400">({{ fmt($k->bobot, 0) }}%)</span></th>
                            @endforeach
                            <th class="th bg-indigo-50 normal-case text-indigo-800">Nilai {{ $c->kode }}</th>
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                @foreach ($peserta as $p)
                    <tr>
                        <td class="td whitespace-nowrap">{{ $p->mahasiswa->nim }}</td><td class="td whitespace-nowrap">{{ $p->mahasiswa->nama }}</td>
                        @foreach ($cpmkList as $c)
                            @foreach ($komponen->where('cpmk_id', $c->id) as $k)
                                @php $nama = "nilai.{$p->id}.{$k->id}"; $err = $errors->has($nama); @endphp
                                <td class="td border-l border-slate-100">
                                    <input type="number" step="0.01" min="0" max="100" inputmode="decimal"
                                           name="nilai[{{ $p->id }}][{{ $k->id }}]" value="{{ old($nama, $nilai[$p->id.'-'.$k->id] ?? '') }}"
                                           class="input w-24 {{ $err ? 'input-err' : '' }}" @disabled(! $boleh)
                                           aria-label="{{ $p->mahasiswa->nama }} {{ $k->nama }}" @if ($err) aria-invalid="true" @endif>
                                    @if ($err)<div class="err">✖ {{ $errors->first($nama) }}</div>@endif
                                </td>
                            @endforeach
                            @php $h = $hasil[$p->id.'-'.$c->id] ?? null; @endphp
                            <td class="td whitespace-nowrap bg-indigo-50 font-semibold">{{ $h === null ? '–' : fmt($h).' ('.huruf($h).')' }}</td>
                        @endforeach
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
        @if ($boleh)
            <button class="btn btn-primary">Simpan nilai & hitung capaian</button>
        @else
            <p class="text-sm text-slate-500">Hanya dosen pengampu yang dapat mengubah nilai. Anda dalam mode lihat.</p>
        @endif
    </form>
@endif
@endsection
