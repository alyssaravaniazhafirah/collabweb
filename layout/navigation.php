<?php
$role = (string) ($_SESSION['role'] ?? 'karyawan');
$pageTitles = [
    'dashboard' => $role === 'owner' ? 'Tata Kelola Usaha' : 'Dashboard',
    'pelanggan' => 'Pelanggan',
    'karyawan' => 'Karyawan',
    'pengelola' => 'Pengelola',
    'layanan' => 'Layanan',
    'pemesanan' => 'Pemesanan',
    'pembayaran' => 'Pembayaran',
    'bukti' => 'Bukti transaksi',
    'status' => 'Status cucian',
    'pemasukan' => 'Pemasukan',
    'riwayat' => 'Riwayat transaksi',
];
if ($role === 'pelanggan') {
    $navGroups = [
        'MENU UTAMA' => ['dashboard' => 'Dashboard', 'pemesanan' => 'Pemesanan'],
        'AKUN SAYA' => ['bukti' => 'Nota & bukti', 'riwayat' => 'Riwayat saya'],
    ];
} elseif ($role === 'karyawan') {
    $navGroups = [
        'MENU UTAMA' => ['dashboard' => 'Dashboard', 'pemesanan' => 'Pemesanan'],
        'TRANSAKSI' => ['pembayaran' => 'Pembayaran', 'bukti' => 'Bukti transaksi', 'status' => 'Status cucian'],
        'LAPORAN' => ['pemasukan' => 'Pemasukan', 'riwayat' => 'Riwayat transaksi'],
    ];
} else {
    $navGroups = [
        'MENU UTAMA' => ['dashboard' => 'Tata Kelola Usaha', 'pemesanan' => 'Pemesanan'],
        'DATA USAHA' => ['pelanggan' => 'Pelanggan', 'karyawan' => 'Aktivitas Karyawan', 'pengelola' => 'Pengelola', 'layanan' => 'Layanan'],
        'TRANSAKSI' => ['pembayaran' => 'Pembayaran', 'bukti' => 'Bukti transaksi', 'status' => 'Status cucian'],
        'LAPORAN' => ['pemasukan' => 'Pemasukan', 'riwayat' => 'Riwayat transaksi'],
    ];
}
$navIcons = ['dashboard' => '▦', 'pemesanan' => '▤', 'pelanggan' => '♙', 'karyawan' => '♧', 'pengelola' => '♧', 'layanan' => '◇', 'pembayaran' => '▣', 'bukti' => '▤', 'status' => '✓', 'pemasukan' => 'Rp', 'riwayat' => '◴'];
return compact('pageTitles', 'navGroups', 'navIcons');
