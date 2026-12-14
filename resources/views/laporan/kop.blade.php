<style>
    body { font-family: Helvetica, Arial, sans-serif; font-size: 10px; color: #111; }
    h1 { font-size: 15px; margin: 0; } h2 { font-size: 12px; margin: 14px 0 4px; }
    .kop { border-bottom: 2px solid #111; padding-bottom: 6px; margin-bottom: 10px; }
    .kop div { font-size: 10px; color: #444; }
    table { width: 100%; border-collapse: collapse; margin-top: 4px; }
    th, td { border: 1px solid #888; padding: 3px 5px; text-align: left; vertical-align: top; }
    th { background: #e5e7eb; font-weight: bold; }
    .c { text-align: center; }
    .ok { color: #047857; font-weight: bold; } .no { color: #b91c1c; font-weight: bold; }
    .ttd { margin-top: 28px; width: 240px; float: right; text-align: left; }
</style>
<div class="kop">
    <h1>Laporan Capaian Pembelajaran — {{ $judul }}</h1>
    <div>Program Studi Teknik Informatika · Jurusan Teknologi Informasi dan Komputer · Politeknik Negeri Lhokseumawe</div>
    <div>Dicetak {{ now()->translatedFormat('d F Y H:i') }} WIB</div>
</div>
