    <aside class="sidebar">
        <a class="brand" href="index.php">
            <img src="assets/img/logo-laundryku.png" alt="Logo LaundryKU">
            <span>Laundry<span class="brand-light">KU</span></span>
        </a>
        <div class="sidebar-contact">
            <strong>Jalan Ciledug Raya</strong>
            <a href="tel:088295059770"><span aria-hidden="true">☎</span><span>088295059770</span></a>
        </div>
        <nav class="sidebar-navigation" aria-label="Navigasi utama">
            <?php foreach ($navGroups as $group => $items): ?>
                <div class="nav-group">
                    <div class="nav-heading"><?= h($group) ?></div>
                    <?php foreach ($items as $key => $label): ?>
                        <a class="nav-link<?= $page === $key ? ' active' : '' ?>" href="index.php?page=<?= h($key) ?>">
                            <span class="nav-icon"><?= h($navIcons[$key]) ?></span><span><?= h($label) ?></span>
                        </a>
                    <?php endforeach; ?>
                </div>
            <?php endforeach; ?>
        </nav>
        <div class="sidebar-bottom">
            <?php
            $displayName = isCustomer()
                ? (string) $_SESSION['customer_name']
                : (string) $_SESSION['employee_name'];
            $roleLabel = isOwner() ? 'Owner' : (isCustomer() ? 'Pelanggan' : 'Karyawan');
            ?>
            <div class="user-avatar"><?= h(strtoupper(substr($displayName, 0, 1))) ?></div>
            <div class="user-info"><strong><?= h($displayName) ?></strong><span><?= h($roleLabel) ?></span></div>
            <a class="logout-link" href="index.php?logout=1" title="Keluar">↗</a>
        </div>
    </aside>
