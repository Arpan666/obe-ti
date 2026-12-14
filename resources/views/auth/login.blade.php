<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk — OBE Teknik Informatika</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="flex min-h-screen items-center justify-center bg-slate-100 p-4">
<form method="POST" action="{{ route('login.proses') }}" class="w-full max-w-sm space-y-4 rounded-2xl bg-white p-6 shadow">
    @csrf
    <div>
        <h1 class="text-xl font-bold text-slate-800">Sistem Informasi CPMK & CPL</h1>
        <p class="text-sm text-slate-500">Teknik Informatika — Politeknik Negeri Lhokseumawe</p>
    </div>
    @error('email')<div class="rounded-lg border border-red-300 bg-red-50 px-3 py-2 text-sm text-red-800" role="alert">✖ {{ $message }}</div>@enderror
    <div>
        <label class="mb-1 block text-sm font-medium" for="email">Email</label>
        <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-200">
    </div>
    <div>
        <label class="mb-1 block text-sm font-medium" for="password">Kata sandi</label>
        <input id="password" name="password" type="password" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-200">
    </div>
    <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="ingat" value="1"> Ingat saya</label>
    <button class="w-full rounded-lg bg-indigo-600 px-3 py-2 text-sm font-semibold text-white hover:bg-indigo-700">Masuk</button>
</form>
</body>
</html>
