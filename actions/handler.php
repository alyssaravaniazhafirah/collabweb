<?php
if (in_array($action, ['save_master', 'delete_master'], true)) {
    require __DIR__ . '/master.php';
} elseif ($action === 'create_order') {
    require __DIR__ . '/pemesanan.php';
} elseif ($action === 'record_payment') {
    require __DIR__ . '/pembayaran.php';
} elseif ($action === 'save_receipt_jpg') {
    require __DIR__ . '/save_receipt_jpg.php';
} elseif ($action === 'update_status') {
    require __DIR__ . '/status.php';
} else {
    throw new RuntimeException('Aksi tidak dikenali.');
}
