@extends('layouts.app')
@section('judul', 'Parameter Penilaian')
@section('isi')
<div>
    <h1 class="text-xl font-bold">Parameter Penilaian</h1>
    <p class="text-sm text-slate-500">Mengubah parameter akan menghitung ulang seluruh capaian CPMK dan CPL.</p>
</div>
<form method="POST" action="{{ route('pengaturan.simpan') }}" class="card max-w-2xl space-y-4">
    @csrf @method('PUT')
    @foreach ($label as $kunci => [$nama, $ket])
        <div>
            <label class="lbl" for="{{ $kunci }}">{{ $nama }}</label>
            <input id="{{ $kunci }}" name="{{ $kunci }}" type="number" step="0.01" min="0" max="100" value="{{ old($kunci, isset($nilai[$kunci]) ? $nilai[$kunci] + 0 : \App\Services\Penilaian::DEFAULT[$kunci]) }}" class="input w-40 {{ $errors->has($kunci) ? 'input-err' : '' }}" required>
            <p class="mt-1 text-xs text-slate-500">{{ $ket }}</p>
        </div>
    @endforeach
    <button class="btn btn-primary">Simpan & hitung ulang</button>
</form>

<div class="card max-w-2xl">
    <h2 class="mb-2 font-semibold">Tabel konversi nilai huruf (PNL)</h2>
    <table class="w-full">
        <thead><tr><th class="th">Huruf</th><th class="th">Bobot mutu</th><th class="th">Rentang</th><th class="th">Sebutan</th></tr></thead>
        <tbody>
        @php $a = (float) ($nilai['batas_nilai_a'] ?? 80); @endphp
        @foreach ([['A', '4,0', fmt($a, 0).' – 100', 'Istimewa / Sangat Baik'], ['AB', '3,5', '75 – '.fmt($a - 1, 0), 'Baik Sekali'], ['B', '3,0', '70 – 74', 'Baik'], ['BC', '2,5', '66 – 69', 'Cukup Baik'], ['C', '2,0', '60 – 65', 'Cukup'], ['D', '1,0', '40 – 59', 'Kurang'], ['E', '0,0', '0 – 39', 'Gagal (Wajib Mengulang)']] as $r)
            <tr><td class="td font-semibold">{{ $r[0] }}</td><td class="td">{{ $r[1] }}</td><td class="td">{{ $r[2] }}</td><td class="td">{{ $r[3] }}</td></tr>
        @endforeach
        </tbody>
    </table>
</div>

<form method="POST" action="{{ route('pengaturan.hitung') }}" class="card max-w-2xl flex items-center justify-between gap-3">
    @csrf
    <div><div class="font-semibold">Hitung ulang semua capaian</div><div class="text-xs text-slate-500">Gunakan bila data diubah langsung di basis data.</div></div>
    <button class="btn">Hitung ulang</button>
</form>
@endsection
