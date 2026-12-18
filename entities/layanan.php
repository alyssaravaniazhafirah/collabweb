<?php
return [
    'title' => 'Layanan',
    'table' => 'layanan',
    'id' => 'id_layanan',
    'fields' => [
        ['name' => 'jenis_layanan', 'label' => 'Jenis layanan', 'required' => true, 'options' => [
            'Cuci Kering' => 'Cuci Kering',
            'Cuci Setrika' => 'Cuci Setrika',
            'Cuci Bedcover' => 'Cuci Bedcover',
            'Cuci Sepatu' => 'Cuci Sepatu',
        ]],
        ['name' => 'pilihan_layanan', 'label' => 'Paket pengerjaan', 'required' => true, 'options' => [
            'Reguler' => 'Reguler',
            'Express' => 'Express',
            'Super Express' => 'Super Express',
        ]],
        ['name' => 'estimasi_waktu', 'label' => 'Estimasi waktu', 'type' => 'number', 'required' => true],
        ['name' => 'satuan_estimasi', 'label' => 'Satuan estimasi', 'required' => true, 'options' => [
            'Hari' => 'Hari',
            'Jam' => 'Jam',
        ]],
        ['name' => 'satuan', 'label' => 'Satuan harga', 'options' => ['Kg' => 'Kilogram (Kg)', 'Item' => 'Item']],
        ['name' => 'harga_per_satuan', 'label' => 'Harga per satuan (Rp)', 'type' => 'number', 'required' => true],
        ['name' => 'biaya_tambahan', 'label' => 'Biaya tambahan (Rp)', 'type' => 'number', 'required' => true],
        ['name' => 'keterangan', 'label' => 'Keterangan', 'type' => 'textarea'],
        ['name' => 'status_aktif', 'label' => 'Status', 'options' => ['Aktif' => 'Aktif', 'Tidak Aktif' => 'Tidak Aktif']],
    ],
    'columns' => [
        'jenis_layanan' => 'Jenis layanan',
        'pilihan_layanan' => 'Paket',
        'estimasi_waktu' => 'Estimasi waktu',
        'satuan_estimasi' => 'Satuan estimasi',
        'satuan' => 'Satuan',
        'harga_per_satuan' => 'Harga',
        'biaya_tambahan' => 'Biaya tambahan',
        'status_aktif' => 'Status',
    ],
    'select' => 'id_layanan, jenis_layanan, pilihan_layanan, estimasi_waktu, satuan_estimasi, satuan, harga_per_satuan, biaya_tambahan, keterangan, status_aktif',
];
