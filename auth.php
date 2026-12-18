<?php
$employeeCount = (int) (dbRows(
    "SELECT COUNT(*) AS total FROM pengelola WHERE jabatan = 'Karyawan'"
)[0]['total'] ?? 0);
$ownerCount = (int) (dbRows(
    "SELECT COUNT(*) AS total FROM pengelola WHERE jabatan = 'Owner' AND status = 'Aktif'"
)[0]['total'] ?? 0);

if (isset($_GET['logout'])) {
    $_SESSION = [];
    session_destroy();
    header('Location: index.php');
    exit;
}

$errorMessage = '';
$loginRole = (string) ($_POST['login_role'] ?? $_GET['role'] ?? 'auto');
if (!in_array($loginRole, ['karyawan', 'owner', 'pelanggan', 'auto'], true)) {
    $loginRole = 'auto';
}

if ($requestMethod === 'POST' && isset($_POST['login'])) {
    requireCsrf();
    $username = trim((string) ($_POST['username'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');

    if ($loginRole === 'auto' || $loginRole !== 'pelanggan') {
        $jabatan = $loginRole === 'owner' ? 'Owner' : 'Karyawan';
        $employeeSql =
            "SELECT id_karyawan, nama_karyawan, username, password, jabatan, status
             FROM pengelola
             WHERE (username = ? OR nama_karyawan = ?)";
        $employeeParams = [$username, $username];
        if ($loginRole !== 'auto') {
            $employeeSql .= " AND jabatan = ?";
            $employeeParams[] = $jabatan;
        }
        $employeeSql .= " LIMIT 1";
        $employees = dbRows($employeeSql, $employeeParams);
        if ($employees && $employees[0]['status'] === 'Aktif' &&
            verifyLegacyPassword((string) $employees[0]['password'], $password)) {
            session_regenerate_id(true);
            $_SESSION['role'] = $employees[0]['jabatan'] === 'Owner' ? 'owner' : 'karyawan';
            $_SESSION['employee_id'] = (int) $employees[0]['id_karyawan'];
            $_SESSION['employee_name'] = $employees[0]['nama_karyawan'];
            $_SESSION['csrf'] = bin2hex(random_bytes(32));
            redirect();
        }
    }
    $errorMessage = 'Username atau password salah, atau akun tidak aktif.';
}

if ($requestMethod === 'POST' && isset($_POST['setup_first_employee'])) {
    requireCsrf();
    if ($employeeCount !== 0) {
        $errorMessage = 'Akun karyawan sudah tersedia. Silakan login.';
    } else {
        $name = trim((string) ($_POST['nama_karyawan'] ?? ''));
        $password = (string) ($_POST['password'] ?? '');
        $phone = trim((string) ($_POST['no_hp'] ?? ''));
        if ($name === '' || strlen($name) > 30 || strlen($password) < 6 ||
            strlen($password) > 15 || strlen($phone) > 12) {
            $errorMessage = 'Isi nama, nomor HP, dan password 6-15 karakter.';
        } else {
            dbRun(
                "INSERT INTO pengelola
                 (nama_karyawan, username, password, no_hp, jabatan, status)
                 VALUES (?, ?, ?, ?, 'Karyawan', 'Aktif')",
                [$name, $name, password_hash($password, PASSWORD_DEFAULT), $phone ?: null]
            );
            flash('Akun karyawan pertama berhasil dibuat. Silakan login.');
            header('Location: index.php?role=karyawan');
            exit;
        }
    }
}

if ($requestMethod === 'POST' && isset($_POST['setup_owner'])) {
    requireCsrf();
    if ($ownerCount !== 0) {
        $errorMessage = 'Akun owner sudah tersedia. Silakan login.';
    } else {
        $name = trim((string) ($_POST['nama_owner'] ?? ''));
        $username = trim((string) ($_POST['username_owner'] ?? ''));
        $password = (string) ($_POST['password'] ?? '');
        if ($name === '' || $username === '' || strlen($username) > 50 ||
            strlen($password) < 6 || strlen($password) > 15) {
            $errorMessage = 'Isi nama owner, username, dan password 6-15 karakter.';
        } elseif (dbRows('SELECT id_karyawan FROM pengelola WHERE username = ? LIMIT 1', [$username])) {
            $errorMessage = 'Username owner sudah digunakan.';
        } else {
            dbRun(
                "INSERT INTO pengelola
                 (nama_karyawan, username, password, no_hp, jabatan, status)
                 VALUES (?, ?, ?, NULL, 'Owner', 'Aktif')",
                [$name, $username, password_hash($password, PASSWORD_DEFAULT)]
            );
            flash('Akun owner berhasil dibuat. Silakan login.');
            header('Location: index.php?role=owner');
            exit;
        }
    }
}

if (!isset($_SESSION['role'])):
    $notice = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    require __DIR__ . '/pages/login.php';
    exit;
endif;
