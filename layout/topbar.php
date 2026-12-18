    <main class="main-content">
        <header class="topbar">
            <div><strong><?= h($pageTitles[$page]) ?></strong></div>
            <?php
            $indonesianWeekdays = [1 => 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'];
            $indonesianMonths = [1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
            $currentDateLabel = $indonesianWeekdays[(int) date('N')] . ', ' . date('j') . ' ' .
                $indonesianMonths[(int) date('n')] . ' ' . date('Y');
            ?>
            <div class="topbar-right topbar-datetime"><span id="currentDate"><?= h($currentDateLabel) ?></span><time class="topbar-time" id="currentTime"><?= h(date('H:i:s')) ?></time></div>
        </header>
        <section class="page-content">
            <?php if ($flashMessage): ?><div class="alert <?= h($flashMessage['type']) ?>"><?= h($flashMessage['message']) ?></div><?php endif; ?>

