<?php

return [
    'required' => ':attribute wajib diisi.',
    'string' => ':attribute harus berupa teks.',
    'numeric' => ':attribute harus berupa angka.',
    'integer' => ':attribute harus berupa bilangan bulat.',
    'email' => ':attribute harus berupa alamat email yang valid.',
    'boolean' => ':attribute tidak valid.',
    'array' => ':attribute tidak valid.',
    'exists' => ':attribute yang dipilih tidak valid.',
    'in' => ':attribute yang dipilih tidak valid.',
    'unique' => ':attribute sudah dipakai.',
    'confirmed' => 'Konfirmasi :attribute tidak cocok.',
    'current_password' => 'Kata sandi lama salah.',
    'between' => [
        'numeric' => ':attribute harus antara :min dan :max.',
        'string' => ':attribute harus antara :min dan :max karakter.',
        'array' => ':attribute harus antara :min dan :max item.',
    ],
    'min' => [
        'numeric' => ':attribute minimal :min.',
        'string' => ':attribute minimal :min karakter.',
        'array' => ':attribute minimal :min item.',
    ],
    'max' => [
        'numeric' => ':attribute maksimal :max.',
        'string' => ':attribute maksimal :max karakter.',
        'array' => ':attribute maksimal :max item.',
    ],
    'attributes' => [
        'nama' => 'Nama', 'email' => 'Email', 'password' => 'Kata sandi', 'password_lama' => 'Kata sandi lama',
        'role_id' => 'Peran', 'nidn' => 'NIDN', 'kode' => 'Kode', 'semester' => 'Semester', 'deskripsi' => 'Deskripsi',
        'kurikulum' => 'Kurikulum', 'sks' => 'SKS', 'nim' => 'NIM', 'angkatan' => 'Angkatan', 'bobot' => 'Bobot',
        'mata_kuliah_id' => 'Mata kuliah', 'tahun_akademik_id' => 'Tahun akademik', 'nama_kelas' => 'Nama kelas',
        'dosen_id' => 'Dosen', 'cpmk_id' => 'CPMK', 'data' => 'Data', 'batas_nilai_a' => 'Batas nilai A',
        'target_cpmk' => 'Target CPMK', 'target_cpl' => 'Target CPL', 'target_mahasiswa_cpl' => 'Target mahasiswa mencapai',
    ],
];
