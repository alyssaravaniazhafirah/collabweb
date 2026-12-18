<?php
if ($action === 'save_master') {
    $entity = (string) ($_POST['entity'] ?? '');
    if (!isset($masterConfig[$entity])) {
        throw new RuntimeException('Jenis data tidak dikenali.');
    }

    $config = $masterConfig[$entity];
    $id = (int) ($_POST['id'] ?? 0);
    $values = [];

    foreach ($config['fields'] as $field) {
        $name = $field['name'];
        $value = trim((string) ($_POST[$name] ?? ''));

        if ($name === 'password' && $value === '' && $id > 0) {
            continue;
        }
        if (!empty($field['required']) && $value === '') {
            throw new RuntimeException($field['label'] . ' wajib diisi.');
        }
        if (!empty($field['max']) && strlen($value) > $field['max']) {
            throw new RuntimeException($field['label'] . ' melebihi batas karakter.');
        }
        if ($name === 'password' && $value === '' && $id === 0) {
            throw new RuntimeException('Password wajib diisi untuk karyawan baru.');
        }
        if (in_array($name, ['estimasi_waktu', 'harga_per_satuan', 'biaya_tambahan'], true) &&
            ($value === '' || !is_numeric($value) || (float) $value < 0)) {
            throw new RuntimeException($field['label'] . ' harus berupa angka nol atau lebih.');
        }
        if ($name === 'estimasi_waktu' && (float) $value < 1) {
            throw new RuntimeException($field['label'] . ' harus lebih dari nol.');
        }

        $values[$name] = $value === '' && in_array($name, ['no_hp', 'keterangan'], true)
            ? null
            : $value;
    }

    if ($entity === 'pelanggan') {
        $phoneMatch = dbRows(
            'SELECT id_pelanggan FROM pelanggan WHERE no_hp = ? AND id_pelanggan <> ? LIMIT 1',
            [$values['no_hp'], $id]
        );
        if ($phoneMatch) {
            throw new RuntimeException('Nomor HP tersebut sudah terdaftar.');
        }
    }
    if (in_array($entity, ['karyawan', 'pengelola'], true) &&
        $id === $employeeId && ($values['status'] ?? '') !== 'Aktif') {
        throw new RuntimeException('Akun yang sedang digunakan tidak dapat dinonaktifkan.');
    }
    if (in_array($entity, ['karyawan', 'pengelola'], true) && isset($values['password'])) {
        $values['password'] = password_hash($values['password'], PASSWORD_DEFAULT);
    }

    $koneksi->begin_transaction();
    try {
        if ($id > 0) {
            $columns = array_keys($values);
            $assignments = array_map(static function ($column) {
                return '`' . $column . '` = ?';
            }, $columns);
            dbRun(
                "UPDATE `{$config['table']}` SET " . implode(', ', $assignments) .
                " WHERE `{$config['id']}` = ?",
                array_merge(array_values($values), [$id])
            );
        } else {
            $columns = array_keys($values);
            $hasRegistrationDate = $entity === 'pelanggan';
            $hasPosition = in_array($entity, ['karyawan', 'pengelola'], true);
            if ($hasRegistrationDate) {
                $columns[] = 'tanggal_daftar';
            }
            if ($hasPosition) {
                $columns[] = 'jabatan';
            }
            $quotedColumns = array_map(static function ($column) {
                return '`' . $column . '`';
            }, $columns);
            $placeholders = array_fill(0, count($values), '?');
            if ($hasRegistrationDate) {
                $placeholders[] = 'NOW()';
            }
            if ($hasPosition) {
                $placeholders[] = "'Karyawan'";
            }
            dbRun(
                "INSERT INTO `{$config['table']}` (" . implode(', ', $quotedColumns) .
                ') VALUES (' . implode(', ', $placeholders) . ')',
                array_values($values)
            );
        }

        $koneksi->commit();
    } catch (Throwable $error) {
        $koneksi->rollback();
        throw $error;
    }

    flash($config['title'] . ' berhasil disimpan.');
    redirect($entity);
}

if ($action === 'delete_master') {
    $entity = (string) ($_POST['entity'] ?? '');
    $id = (int) ($_POST['id'] ?? 0);
    if (!isset($masterConfig[$entity]) || $id < 1) {
        throw new RuntimeException('Data yang akan dihapus tidak valid.');
    }

    $config = $masterConfig[$entity];
    if (in_array($entity, ['karyawan', 'pengelola'], true) && $id === $employeeId) {
        throw new RuntimeException('Akun yang sedang digunakan tidak dapat dihapus.');
    }

    $references = [
        'pelanggan' => [['pemesanan', 'id_pelanggan']],
        'karyawan' => [['pemesanan', 'id_karyawan'], ['status_cucian', 'id_karyawan']],
        'pengelola' => [['pemesanan', 'id_karyawan'], ['status_cucian', 'id_karyawan']],
        'layanan' => [['detail_pemesanan', 'id_layanan'], ['pemesanan', 'id_pilihan_layanan']],
    ];
    foreach ($references[$entity] ?? [] as [$referenceTable, $referenceColumn]) {
        $reference = dbRows(
            "SELECT COUNT(*) AS total FROM `{$referenceTable}` WHERE `{$referenceColumn}` = ?",
            [$id]
        );
        if ((int) $reference[0]['total'] > 0) {
            throw new RuntimeException(
                'Data ini sudah digunakan transaksi dan tidak dapat dihapus. Ubah statusnya menjadi tidak aktif jika tersedia.'
            );
        }
    }

    $koneksi->begin_transaction();
    try {
        dbRun("DELETE FROM `{$config['table']}` WHERE `{$config['id']}` = ?", [$id]);
        $koneksi->commit();
    } catch (Throwable $error) {
        $koneksi->rollback();
        throw $error;
    }
    flash($config['title'] . ' berhasil dihapus.');
    redirect($entity);
}
