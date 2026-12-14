@extends('layouts.app')
@section('judul', 'Akun Saya')
@section('isi')
<div class="card max-w-lg">
    <h1 class="mb-1 text-lg font-semibold">{{ auth()->user()->nama }}</h1>
    <p class="mb-4 text-sm text-slate-500">{{ auth()->user()->email }} · {{ auth()->user()->namaPeran() }}</p>
    <form method="POST" action="{{ route('akun.simpan') }}" class="space-y-3">
        @csrf @method('PUT')
        <div><label class="lbl" for="pl">Kata sandi lama</label><input id="pl" type="password" name="password_lama" class="input @error('password_lama') input-err @enderror" required></div>
        <div><label class="lbl" for="pb">Kata sandi baru</label><input id="pb" type="password" name="password" class="input" required minlength="6"></div>
        <div><label class="lbl" for="pk">Ulangi kata sandi baru</label><input id="pk" type="password" name="password_confirmation" class="input" required></div>
        <button class="btn btn-primary">Ubah kata sandi</button>
    </form>
</div>
@endsection
