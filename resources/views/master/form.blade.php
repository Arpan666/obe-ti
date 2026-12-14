@extends('layouts.app')
@section('judul', $c['judul'])
@section('isi')
<div class="card max-w-2xl">
    <h1 class="mb-4 text-lg font-semibold">{{ $item->exists ? 'Ubah' : 'Tambah' }} — {{ $c['judul'] }}</h1>
    <form method="POST" action="{{ $item->exists ? route('master.update', [$slug, $item->id]) : route('master.store', $slug) }}" class="space-y-4">
        @csrf
        @if ($item->exists) @method('PUT') @endif

        @foreach ($c['field'] as $f)
            @php
                [$nama, $label, $tipe] = $f;
                $err = $errors->has($nama);
                $nilai = old($nama, match (true) {
                    $nama === 'nidn' => $item->dosen->nidn ?? '',
                    $tipe === 'password' => '',
                    $tipe === 'checkbox' => $item->exists ? $item->{$nama} : ($slug === 'pengguna'),
                    default => $item->{$nama},
                });
            @endphp
            <div>
                @if ($tipe === 'checkbox')
                    <input type="hidden" name="{{ $nama }}" value="0">
                    <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="{{ $nama }}" value="1" @checked((bool) $nilai)> {{ $label }}</label>
                @else
                    <label class="lbl" for="f_{{ $nama }}">{{ $label }}</label>
                    @if ($tipe === 'select')
                        <select id="f_{{ $nama }}" name="{{ $nama }}" class="input {{ $err ? 'input-err' : '' }}" required>
                            <option value="">— pilih —</option>
                            @foreach (($f[4])() as $val => $teks)<option value="{{ $val }}" @selected((string) $nilai === (string) $val)>{{ $teks }}</option>@endforeach
                        </select>
                    @elseif ($tipe === 'textarea')
                        <textarea id="f_{{ $nama }}" name="{{ $nama }}" rows="4" class="input {{ $err ? 'input-err' : '' }}">{{ $nilai }}</textarea>
                    @else
                        <input id="f_{{ $nama }}" type="{{ $tipe }}" name="{{ $nama }}" value="{{ $nilai }}" class="input {{ $err ? 'input-err' : '' }}" @if ($tipe === 'password') autocomplete="new-password" @endif>
                    @endif
                @endif
                @error($nama)<div class="err">✖ {{ $message }}</div>@enderror
            </div>
        @endforeach

        <div class="flex gap-2">
            <button class="btn btn-primary">Simpan</button>
            <a href="{{ route('master.index', $slug) }}" class="btn">Batal</a>
        </div>
    </form>
</div>
@endsection
