<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk · LaundryKu</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="login-page">
    <section class="login-intro" aria-label="Tentang LaundryKU">
        <p class="eyebrow">SISTEM MANAJEMEN LAUNDRY</p>
        <h2>#1 LAYANAN LAUNDRY</h2>
        <p class="login-intro-copy">Serahkan urusan cucian Anda pada kami! <br> Nikmati layanan laundry cepat, bersih, &amp; terpercaya.</p>
    </section>
    <main class="login-card">
        <a class="brand brand-login" href="index.php"><img src="assets/img/logo-laundryku.png" alt=""><span>Laundry<span class="brand-light">Ku</span></span></a>
        <p class="eyebrow">SISTEM MANAJEMEN LAUNDRY</p>
        <h1>Masuk</h1>
        <p class="muted">Masukkan username dan password Anda.</p>
        <?php if ($notice): ?><div class="alert success"><?= h($notice['message']) ?></div><?php endif; ?>
        <?php if ($errorMessage !== ''): ?><div class="alert error"><?= h($errorMessage) ?></div><?php endif; ?>

        <?php if (($_GET['setup'] ?? '') === 'owner' && $ownerCount === 0): ?>
            <form method="post" class="stack-form">
                <?= csrfField() ?>
                <label class="form-field"><span>Nama owner</span><input name="nama_owner" maxlength="30" required></label>
                <label class="form-field"><span>Username owner</span><input name="username_owner" maxlength="50" required autocomplete="username"></label>
                <label class="form-field"><span>Password (6-15 karakter)</span><input type="password" name="password" minlength="6" maxlength="15" required autocomplete="new-password"></label>
                <button class="button primary full" name="setup_owner" value="1">Buat akun owner pertama</button>
            </form>
        <?php elseif (($_GET['setup'] ?? '') === 'karyawan' && $employeeCount === 0): ?>
            <form method="post" class="stack-form">
                <?= csrfField() ?>
                <label class="form-field"><span>Nama karyawan (username)</span><input name="nama_karyawan" maxlength="30" required autocomplete="username"></label>
                <label class="form-field"><span>Nomor HP</span><input name="no_hp" maxlength="12" inputmode="tel"></label>
                <label class="form-field"><span>Password (6-15 karakter)</span><input type="password" name="password" minlength="6" maxlength="15" required autocomplete="new-password"></label>
                <button class="button primary full" name="setup_first_employee" value="1">Buat akun karyawan pertama</button>
            </form>
        <?php else: ?>
            <form method="post" class="stack-form">
                <?= csrfField() ?>
                <input type="hidden" name="login_role" value="auto">
                <label class="form-field"><span>Username</span><input name="username" maxlength="50" required autocomplete="username"></label>
                <label class="form-field"><span>Password</span><input type="password" name="password" maxlength="15" required autocomplete="current-password"></label>
                <button class="button primary full" name="login" value="1">Masuk</button>
            </form>
            <a class="button secondary full login-register-trigger" href="index.php?public=order">BUAT PESANAN</a>
        <?php endif; ?>
    </main>
</body>
</html>
