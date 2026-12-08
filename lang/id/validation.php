<?php

return [
    'required' => ':attribute wajib diisi.',
    'email' => ':attribute harus berupa alamat email yang valid.',
    'unique' => ':attribute sudah terdaftar.',
    'confirmed' => 'Konfirmasi :attribute tidak cocok.',
    'min' => [
        'string' => ':attribute minimal :min karakter.',
        'numeric' => ':attribute minimal :min.',
    ],
    'max' => [
        'string' => ':attribute maksimal :max karakter.',
        'numeric' => ':attribute maksimal :max.',
    ],
    'in' => ':attribute tidak valid.',
    'string' => ':attribute harus berupa teks.',
    'integer' => ':attribute harus berupa angka.',

    'attributes' => [
        'name' => 'Nama lengkap',
        'email' => 'Email',
        'password' => 'Kata sandi',
        'phone' => 'Nomor telepon',
        'teks' => 'Teks',
    ],
];
