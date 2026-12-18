<?php
session_start();
require __DIR__ . '/koneksilaundry.php';

require __DIR__ . '/includes/functions.php';

$requestMethod = $_SERVER['REQUEST_METHOD'] ?? 'GET';

if (!isset($_SESSION['csrf'])) {
    $_SESSION['csrf'] = bin2hex(random_bytes(32));
}

$publicError = '';
if (($_GET['public'] ?? '') === 'order') {
    if ($requestMethod === 'POST' &&
        in_array((string) ($_POST['action'] ?? ''), ['create_public_order', 'save_receipt_jpg'], true)) {
        requireCsrf();
        try {
            if ($_POST['action'] === 'save_receipt_jpg') {
                require __DIR__ . '/actions/save_receipt_jpg.php';
            } else {
                require __DIR__ . '/actions/pemesanan.php';
            }
        } catch (Throwable $error) {
            if ($_POST['action'] === 'save_receipt_jpg') {
                http_response_code(422);
                header('Content-Type: application/json; charset=utf-8');
                echo json_encode(['success' => false, 'message' => $error->getMessage()]);
                exit;
            }
            $publicError = $error->getMessage();
        }
    }
    require __DIR__ . '/pages/public-order.php';
    exit;
}

require __DIR__ . '/auth.php';

$role = (string) ($_SESSION['role'] ?? '');
$employeeId = 0;
$customerId = 0;
if ($role === 'pelanggan') {
    $customerId = (int) ($_SESSION['customer_id'] ?? 0);
    $currentCustomer = dbRows(
        "SELECT pl.id_pelanggan, pl.nama_pelanggan, ak.status
         FROM pelanggan pl
         JOIN akun_pelanggan ak ON ak.id_pelanggan = pl.id_pelanggan
         WHERE pl.id_pelanggan = ? LIMIT 1",
        [$customerId]
    );
    if (!$currentCustomer || $currentCustomer[0]['status'] !== 'Aktif') {
        $_SESSION = [];
        session_destroy();
        header('Location: index.php');
        exit;
    }
    $firstEmployee = dbRows(
        "SELECT id_karyawan FROM pengelola
         WHERE jabatan = 'Karyawan' AND status = 'Aktif'
         ORDER BY id_karyawan LIMIT 1"
    );
    $employeeId = (int) ($firstEmployee[0]['id_karyawan'] ?? 0);
} elseif (in_array($role, ['karyawan', 'owner'], true)) {
    $employeeId = (int) ($_SESSION['employee_id'] ?? 0);
    $currentEmployee = dbRows(
        "SELECT id_karyawan, nama_karyawan, jabatan, status
         FROM pengelola
         WHERE id_karyawan = ? LIMIT 1",
        [$employeeId]
    );
    $expectedPosition = $role === 'owner' ? 'Owner' : 'Karyawan';
    if (!$currentEmployee || $currentEmployee[0]['status'] !== 'Aktif' ||
        $currentEmployee[0]['jabatan'] !== $expectedPosition) {
        $_SESSION = [];
        session_destroy();
        header('Location: index.php');
        exit;
    }
} else {
    $_SESSION = [];
    session_destroy();
    header('Location: index.php');
    exit;
}

$masterConfig = require __DIR__ . '/entities/config.php';

$page = (string) ($_GET['page'] ?? 'dashboard');
$rolePages = [
    'pelanggan' => ['dashboard', 'pemesanan', 'bukti', 'nota-jpg', 'riwayat'],
    'karyawan' => ['dashboard', 'pemesanan', 'pembayaran', 'bukti', 'nota-jpg', 'status', 'pemasukan', 'riwayat'],
    'owner' => ['dashboard', 'pelanggan', 'karyawan', 'pengelola', 'layanan', 'pemesanan', 'pembayaran', 'bukti', 'nota-jpg', 'status', 'pemasukan', 'riwayat'],
];
$validPages = $rolePages[$role];
if (!in_array($page, $validPages, true)) {
    $page = 'dashboard';
}

if ($page === 'nota-jpg') {
    if ($requestMethod !== 'GET') {
        http_response_code(405);
        exit('Metode permintaan tidak diizinkan.');
    }

    $paymentId = (int) ($_GET['id'] ?? 0);
    $orderId = (int) ($_GET['order'] ?? 0);
    if ($orderId > 0) {
        $rows = dbRows(
            'SELECT np.nota_jpg, p.kode_pemesanan FROM nota_pemesanan np
             JOIN pemesanan p ON p.id_pemesanan=np.id_pemesanan
             WHERE np.id_pemesanan=? LIMIT 1',
            [$orderId]
        );
    } else {
        $rows = dbRows(
            'SELECT pb.nota_jpg, p.kode_pemesanan FROM pembayaran pb
             JOIN pemesanan p ON p.id_pemesanan=pb.id_pemesanan
             WHERE pb.id_pembayaran=? LIMIT 1',
            [$paymentId]
        );
    }
    $image = $rows[0]['nota_jpg'] ?? null;
    if (!is_string($image) || $image === '') {
        http_response_code(404);
        exit('Nota tidak ditemukan.');
    }

    $fileName = preg_replace('/[^A-Za-z0-9_-]/', '-', (string) $rows[0]['kode_pemesanan']);
    header('Content-Type: image/jpeg');
    header('Content-Length: ' . strlen($image));
    header('Content-Disposition: inline; filename="' . $fileName . '.jpg"');
    header('Cache-Control: private, no-store');
    header('X-Content-Type-Options: nosniff');
    echo $image;
    exit;
}

if ($requestMethod === 'POST' &&
    (string) ($_POST['action'] ?? '') === 'save_report_jpg') {
    requireCsrf();
    try {
        require __DIR__ . '/actions/save_report_jpg.php';
    } catch (Throwable $error) {
        http_response_code(422);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['success' => false, 'message' => $error->getMessage()]);
        exit;
    }
}

if ($requestMethod === 'POST' &&
    !isset($_POST['login']) &&
    !isset($_POST['setup_first_employee']) &&
    !isset($_POST['setup_owner']) &&
    !isset($_POST['register_customer'])) {
    requireCsrf();
    $action = (string) ($_POST['action'] ?? '');
    $allowedActions = [
        'pelanggan' => ['create_order'],
        'karyawan' => ['create_order', 'record_payment', 'update_status', 'save_receipt_jpg'],
        'owner' => ['save_master', 'delete_master', 'create_order', 'record_payment', 'update_status', 'save_receipt_jpg'],
    ];
    if (!in_array($action, $allowedActions[$role], true)) {
        http_response_code(403);
        exit('Anda tidak memiliki hak akses untuk aksi ini.');
    }
    if ($role !== 'owner' && $action === 'save_master') {
        http_response_code(403);
        exit('Anda tidak memiliki hak akses untuk mengelola data master.');
    }
    try {
        require __DIR__ . '/actions/handler.php';
    } catch (Throwable $error) {
        $duplicateServicePackage = $error instanceof mysqli_sql_exception &&
            (int) $error->getCode() === 1062 && $action === 'save_master' &&
            (string) ($_POST['entity'] ?? '') === 'layanan';
        $message = $duplicateServicePackage
            ? 'Kombinasi jenis layanan dan paket tersebut sudah terdaftar.'
            : ($error instanceof mysqli_sql_exception
                ? 'Tidak dapat menyimpan data. Periksa kembali isian dan pastikan data tidak melanggar aturan database.'
                : $error->getMessage());
        flash($message, 'error');
        if ($action === 'create_order') {
            header('Location: index.php?page=pemesanan#buat-pesanan');
            exit;
        }
        $redirectPage = (string) ($_POST['entity'] ?? $page);
        redirect(in_array($redirectPage, $validPages, true) ? $redirectPage : $page);
    }
}

$flashMessage = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);
$editRecord = null;
if (isset($masterConfig[$page]) && isset($_GET['edit'])) {
    $editId = (int) $_GET['edit'];
    $where = !empty($masterConfig[$page]['where'])
        ? ' AND ' . $masterConfig[$page]['where']
        : '';
    $records = dbRows(
        'SELECT ' . $masterConfig[$page]['select'] . ' FROM `' . $masterConfig[$page]['table'] . '` WHERE `' .
        $masterConfig[$page]['id'] . '` = ?' . $where . ' LIMIT 1',
        [$editId]
    );
    $editRecord = $records[0] ?? null;
}

$navigation = require __DIR__ . '/layout/navigation.php';
$pageTitles = $navigation['pageTitles'];
$navGroups = $navigation['navGroups'];
$navIcons = $navigation['navIcons'];

?>
<?php
require __DIR__ . '/layout/header.php';
require __DIR__ . '/layout/sidebar.php';
require __DIR__ . '/layout/topbar.php';
require __DIR__ . '/pages/' . $page . '.php';
require __DIR__ . '/layout/footer.php';