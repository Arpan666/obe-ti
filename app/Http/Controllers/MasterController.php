<?php

namespace App\Http\Controllers;

use App\Models\Dosen;
use App\Models\Mahasiswa;
use App\Models\Role;
use App\Support\Audit;
use App\Support\Master;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

/** UC-03 s.d. UC-08: CRUD data master generik (Admin Prodi). */
class MasterController extends Controller
{
    private function cfg(string $slug): array
    {
        $c = Master::get($slug);
        abort_unless($c, 404);

        return $c;
    }

    public function index(Request $request, string $slug)
    {
        $c = $this->cfg($slug);
        $q = $c['model']::query()->with($c['with'] ?? []);
        if ($cari = trim((string) $request->query('q'))) {
            $q->where(function ($w) use ($c, $cari) {
                foreach ($c['cari'] as $kol) {
                    $w->orWhere($kol, 'like', "%{$cari}%");
                }
            });
        }
        $q->orderBy($c['urut'], ($c['urut_desc'] ?? false) ? 'desc' : 'asc');

        return view('master.index', [
            'slug' => $slug, 'c' => $c, 'rows' => $q->paginate(15)->withQueryString(), 'cari' => $cari,
        ]);
    }

    public function create(string $slug)
    {
        $c = $this->cfg($slug);

        return view('master.form', ['slug' => $slug, 'c' => $c, 'item' => new $c['model']]);
    }

    public function edit(string $slug, int $id)
    {
        $c = $this->cfg($slug);

        return view('master.form', ['slug' => $slug, 'c' => $c, 'item' => $c['model']::findOrFail($id)]);
    }

    public function store(Request $request, string $slug)
    {
        return $this->simpan($request, $slug, null);
    }

    public function update(Request $request, string $slug, int $id)
    {
        return $this->simpan($request, $slug, $id);
    }

    private function simpan(Request $request, string $slug, ?int $id)
    {
        $c = $this->cfg($slug);
        $item = $id ? $c['model']::findOrFail($id) : new $c['model'];

        $aturan = [];
        foreach ($c['field'] as $f) {
            $aturan[$f[0]] = $f[3]($id, $request);
        }
        $data = Validator::make($request->all(), $aturan)->validate();

        $attrs = [];
        foreach ($c['field'] as $f) {
            if (($f[5] ?? false) === true) {
                continue; // field virtual ditangani manual
            }
            $nama = $f[0];
            if ($f[2] === 'checkbox') {
                $attrs[$nama] = $request->boolean($nama);
            } elseif ($f[2] === 'password') {
                if (! empty($data[$nama])) {
                    $attrs[$nama] = $data[$nama];
                }
            } else {
                $attrs[$nama] = $data[$nama] ?? null;
            }
        }

        DB::transaction(function () use ($item, $attrs, $slug, $data, $id) {
            $aman = fn (array $a) => array_diff_key($a, ['password' => 1]);
            $lama = $id ? $aman($item->only(array_keys($attrs))) : null;
            $item->fill($attrs)->save();

            if ($slug === 'pengguna' && Role::find($item->role_id)?->nama === 'dosen') {
                Dosen::updateOrCreate(['user_id' => $item->id], ['nama' => $item->nama, 'nidn' => $data['nidn'] ?? null]);
            }
            Audit::catat($item->getTable(), $item->id, $lama, $aman($attrs));
        });

        return redirect()->route('master.index', $slug)->with('sukses', 'Data tersimpan.');
    }

    public function destroy(string $slug, int $id)
    {
        $c = $this->cfg($slug);
        $item = $c['model']::findOrFail($id);

        if ($slug === 'pengguna' && $id === auth()->id()) {
            return back()->with('galat', 'Akun yang sedang dipakai tidak dapat dihapus.');
        }

        try {
            DB::transaction(function () use ($item) {
                $lama = $item->only(array_keys(array_diff_key($item->getAttributes(), ['password' => 1, 'remember_token' => 1])));
                $item->delete();
                Audit::catat($item->getTable(), $item->id, $lama, null);
            });
        } catch (QueryException) {
            return back()->with('galat', 'Data tidak dapat dihapus karena masih dipakai data lain.');
        }

        return back()->with('sukses', 'Data dihapus.');
    }

    /** Impor massal mahasiswa: satu baris "nim;nama;angkatan". */
    public function imporMahasiswa(Request $request)
    {
        $request->validate(['data' => ['required', 'string']]);
        $ok = 0;
        $gagal = [];
        foreach (preg_split('/\r\n|\r|\n/', trim($request->data)) as $i => $baris) {
            if (trim($baris) === '') {
                continue;
            }
            $kol = array_map('trim', preg_split('/[;\t,]/', $baris));
            if (count($kol) < 3 || ! ctype_digit($kol[2]) || $kol[0] === '' || $kol[1] === '') {
                $gagal[] = 'Baris '.($i + 1);

                continue;
            }
            Mahasiswa::updateOrCreate(['nim' => $kol[0]], ['nama' => $kol[1], 'angkatan' => (int) $kol[2]]);
            $ok++;
        }
        Audit::catat('mahasiswa', null, null, ['impor' => $ok]);

        $pesan = "$ok mahasiswa diimpor.".($gagal ? ' Format salah: '.implode(', ', $gagal).'.' : '');

        return back()->with($gagal ? 'galat' : 'sukses', $pesan);
    }
}
