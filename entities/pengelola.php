<?php
return [
    'title' => 'Pengelola',
    'table' => 'pengelola',
    'id' => 'id_karyawan',
    'fields' => [
        ['name' => 'nama_karyawan', 'label' => 'Nama pengelola', 'required' => true, 'max' => 30],
        ['name' => 'username', 'label' => 'Username login', 'required' => true, 'max' => 50],
        ['name' => 'password', 'label' => 'Password login (maks. 15 karakter)', 'type' => 'password', 'max' => 15],
        ['name' => 'no_hp', 'label' => 'Nomor HP', 'type' => 'tel', 'max' => 12],
        ['name' => 'status', 'label' => 'Status akun', 'options' => ['Aktif' => 'Aktif', 'Tidak Aktif' => 'Tidak Aktif']],
    ],
    'columns' => ['nama_karyawan' => 'Nama pengelola', 'username' => 'Username', 'no_hp' => 'Nomor HP', 'status' => 'Status'],
    'select' => 'id_karyawan, nama_karyawan, username, no_hp, status',
    'where' => "jabatan = 'Karyawan'",
];
