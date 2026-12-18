<?php
$config = $masterEntity;
$records = dbRows(
    'SELECT ' . $config['select'] . ' FROM `' . $config['table'] . '` ' .
    (!empty($config['where']) ? 'WHERE ' . $config['where'] . ' ' : '') .
    'ORDER BY `' . $config['id'] . '` DESC LIMIT 250'
);
?>

<div class="page-heading">
    <div>
        <p class="eyebrow">PENGELOLAAN DATA</p>
        <h1>Data <?= h(strtolower($config['title'])) ?></h1>
        <p class="muted">Tambah, perbarui, dan kelola <?= h(strtolower($config['title'])) ?>.</p>
    </div>
</div>

<div class="master-layout">
    <section class="panel master-panel">
        <div class="panel-heading">
            <div>
                <h2>Daftar <?= h($config['title']) ?></h2>
                <p class="muted"><?= count($records) ?> data ditampilkan</p>
            </div>
        </div>

        <?php if (!$records): ?>
            <div class="empty-state compact">
                <div class="empty-icon">◇</div>
                <strong>Belum ada data</strong>
                <p>Gunakan formulir untuk menambahkan data pertama.</p>
            </div>
        <?php else: ?>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <?php foreach ($config['columns'] as $label): ?>
                                <th><?= h($label) ?></th>
                            <?php endforeach; ?>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($records as $record): ?>
                            <tr>
                                <?php foreach ($config['columns'] as $column => $label): ?>
                                    <?php $value = $record[$column] ?? ''; ?>
                                    <td>
                                        <?php if (in_array($column, ['harga_per_satuan', 'biaya_tambahan'], true)): ?>
                                            <?= h(money($value)) ?>
                                        <?php elseif (in_array($column, ['status', 'status_aktif'], true)): ?>
                                            <span class="badge <?= $value === 'Aktif' ? 'paid' : 'inactive' ?>">
                                                <?= h($value) ?>
                                            </span>
                                        <?php else: ?>
                                            <?= h($value) ?>
                                        <?php endif; ?>
                                    </td>
                                <?php endforeach; ?>
                                <td>
                                    <div class="action-row">
                                        <a
                                            class="button tiny secondary"
                                            href="index.php?page=<?= h($page) ?>&edit=<?= (int) $record[$config['id']] ?>"
                                        >Edit</a>
                                        <form method="post" onsubmit="return confirm('Hapus data ini?')">
                                            <?= csrfField() ?>
                                            <input type="hidden" name="action" value="delete_master">
                                            <input type="hidden" name="entity" value="<?= h($page) ?>">
                                            <input
                                                type="hidden"
                                                name="id"
                                                value="<?= (int) $record[$config['id']] ?>"
                                            >
                                            <button class="button tiny danger" type="submit">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </section>

    <section class="panel form-panel">
        <div class="panel-heading">
            <div>
                <h2><?= $editRecord ? 'Edit data' : 'Tambah ' . h(strtolower($config['title'])) ?></h2>
                <p class="muted">
                    <?= $editRecord ? 'Perbarui informasi di bawah ini.' : 'Isi informasi untuk membuat data baru.' ?>
                </p>
            </div>
        </div>

        <form method="post" class="stack-form">
            <?= csrfField() ?>
            <input type="hidden" name="action" value="save_master">
            <input type="hidden" name="entity" value="<?= h($page) ?>">
            <input
                type="hidden"
                name="id"
                value="<?= (int) ($editRecord[$config['id']] ?? 0) ?>"
            >

            <?php foreach ($config['fields'] as $field): ?>
                <?php
                $fieldValue = $field['name'] === 'password'
                    ? ''
                    : ($editRecord[$field['name']] ?? '');

                if (isset($field['options']) && $fieldValue !== '' &&
                    !array_key_exists($fieldValue, $field['options'])) {
                    $field['options'] = [$fieldValue => $fieldValue] + $field['options'];
                }
                if ($field['name'] === 'password' && $editRecord) {
                    $field['placeholder'] = 'Kosongkan jika tidak diubah';
                }
                echo fieldInput($field, $fieldValue);
                ?>
            <?php endforeach; ?>

            <div class="form-actions">
                <button class="button primary" type="submit">
                    <?= $editRecord ? 'Simpan perubahan' : 'Tambah data' ?>
                </button>
                <?php if ($editRecord): ?>
                    <a class="button secondary" href="index.php?page=<?= h($page) ?>">Batal</a>
                <?php endif; ?>
            </div>
        </form>

        <?php if (in_array($page, ['karyawan', 'pengelola'], true)): ?>
            <p class="small-note">
                Akun baru otomatis dapat login dengan username dan password yang diisi.
                Password maksimal 15 karakter.
            </p>
        <?php endif; ?>
    </section>
</div>
