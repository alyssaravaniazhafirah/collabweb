<?php
function h($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function dbExecute(string $sql, array $params = []): mysqli_stmt
{
    global $koneksi;
    $statement = $koneksi->prepare($sql);
    $statement->execute($params);
    return $statement;
}

function dbRows(string $sql, array $params = []): array
{
    $statement = dbExecute($sql, $params);
    $result = $statement->get_result();
    return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
}

function dbRun(string $sql, array $params = []): int
{
    $statement = dbExecute($sql, $params);
    return $statement->insert_id;
}

function money($amount): string
{
    return 'Rp ' . number_format((float) $amount, 0, ',', '.');
}

function redirect(string $page = 'dashboard'): void
{
    header('Location: index.php?page=' . rawurlencode($page));
    exit;
}

function hasRole(string $role): bool
{
    return ($_SESSION['role'] ?? '') === $role;
}

function isOwner(): bool
{
    return hasRole('owner');
}

function isEmployee(): bool
{
    return hasRole('karyawan');
}

function isCustomer(): bool
{
    return hasRole('pelanggan');
}

function reportPeriod(array $get = []): array
{
    $defaultStart = date('Y-m-01');
    $defaultEnd = date('Y-m-d');
    $parseDate = static function ($value, $fallback) {
        if (!is_string($value) || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $value)) {
            return $fallback;
        }
        $date = DateTimeImmutable::createFromFormat('!Y-m-d', $value);
        $errors = DateTimeImmutable::getLastErrors();
        if (!$date || $date->format('Y-m-d') !== $value ||
            ($errors && ($errors['warning_count'] > 0 || $errors['error_count'] > 0))) {
            return $fallback;
        }
        return $value;
    };
    $start = $parseDate($get['mulai'] ?? null, $defaultStart);
    $end = $parseDate($get['sampai'] ?? null, $defaultEnd);
    $error = '';
    if ($start > $end) {
        $error = 'Tanggal mulai harus sama dengan atau sebelum tanggal akhir.';
        $start = $defaultStart;
        $end = $defaultEnd;
    }
    return [$start, $end, $error];
}

function verifyLegacyPassword(string $stored, string $provided): bool
{
    $info = password_get_info($stored);
    if ($info['algoName'] !== 'unknown') {
        return password_verify($provided, $stored);
    }
    return hash_equals($stored, $provided);
}

function flash(string $message, string $type = 'success'): void
{
    $_SESSION['flash'] = ['message' => $message, 'type' => $type];
}

function csrfField(): string
{
    return '<input type="hidden" name="csrf" value="' . h($_SESSION['csrf']) . '">';
}

function requireCsrf(): void
{
    if (!isset($_POST['csrf']) || !hash_equals($_SESSION['csrf'], (string) $_POST['csrf'])) {
        http_response_code(400);
        exit('Permintaan tidak valid. Muat ulang halaman, lalu coba lagi.');
    }
}

function fieldInput(array $field, $value = ''): string
{
    $name = $field['name'];
    $label = $field['label'];
    $required = !empty($field['required']) ? ' required' : '';
    $value = (string) $value;
    $html = '<label class="form-field"><span>' . h($label) . '</span>';

    if (isset($field['options'])) {
        $html .= '<select name="' . h($name) . '"' . $required . '>';
        foreach ($field['options'] as $optionValue => $optionLabel) {
            $selected = $value === (string) $optionValue ? ' selected' : '';
            $html .= '<option value="' . h($optionValue) . '"' . $selected . '>' . h($optionLabel) . '</option>';
        }
        $html .= '</select>';
    } elseif (($field['type'] ?? 'text') === 'textarea') {
        $html .= '<textarea name="' . h($name) . '" rows="3"' . $required . '>' . h($value) . '</textarea>';
    } else {
        $placeholder = !empty($field['placeholder']) ? ' placeholder="' . h($field['placeholder']) . '"' : '';
        $html .= '<input type="' . h($field['type'] ?? 'text') . '" name="' . h($name) . '" value="' . h($value) . '"' .
            $placeholder . $required . (!empty($field['max']) ? ' maxlength="' . (int) $field['max'] . '"' : '') . '>';
    }
    return $html . '</label>';
}

