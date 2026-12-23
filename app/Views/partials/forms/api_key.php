<?php

/**
 * Form Create API Key.
 *
 * Dipakai oleh:
 *   - modal inline di api_keys/index.php
 *   - halaman api_keys/create.php
 *
 * Variabel:
 *   $application array data application
 *   $errors     array pesan validasi, null kalau tidak ada
 */

$errors = $errors ?? [];

$err = static function (string $key) use ($errors): ?string {
    return $errors[$key] ?? null;
};

?>
<form
    id="fApiKeyCreate"
    method="post"
    action="<?= site_url('dashboard/applications/' . $application['id'] . '/api-keys/create') ?>">

    <?= csrf_field() ?>

    <div class="dialog-body">

        <?php if ($errors): ?>
            <div class="alert theme-danger" role="alert">
                <ul class="mb-0">
                    <?php foreach ($errors as $message): ?>
                        <li><?= esc($message) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <div class="mb-5">
            <label for="fApiKeyCreate_name" class="form-label">API Key Name</label>
            <input
                type="text"
                class="form-control <?= $err('name') ? 'is-invalid' : '' ?>"
                id="fApiKeyCreate_name"
                name="name"
                value="<?= old('name') ?>"
                placeholder="Contoh: HR Production"
                required>
            <?php if ($err('name')): ?>
                <div class="invalid-feedback"><?= esc($err('name')) ?></div>
            <?php endif; ?>
        </div>

        <div class="mb-5">
            <label for="fApiKeyCreate_usage_limit" class="form-label">Total Limit (opsional)</label>
            <input
                type="number"
                min="1"
                step="1"
                class="form-control <?= $err('usage_limit') ? 'is-invalid' : '' ?>"
                id="fApiKeyCreate_usage_limit"
                name="usage_limit"
                value="<?= old('usage_limit') ?>"
                placeholder="Kosong = tanpa batas">
            <?php if ($err('usage_limit')): ?>
                <div class="invalid-feedback"><?= esc($err('usage_limit')) ?></div>
            <?php else: ?>
                <div class="form-text">Jumlah total pemakaian. Kosongkan untuk selamanya.</div>
            <?php endif; ?>
        </div>

        <div class="mb-1">
            <label for="fApiKeyCreate_rate_limit" class="form-label">Limit per Menit (opsional)</label>
            <input
                type="number"
                min="1"
                step="1"
                class="form-control <?= $err('rate_limit_per_minute') ? 'is-invalid' : '' ?>"
                id="fApiKeyCreate_rate_limit"
                name="rate_limit_per_minute"
                value="<?= old('rate_limit_per_minute') ?>"
                placeholder="Kosong = tanpa batas">
            <?php if ($err('rate_limit_per_minute')): ?>
                <div class="invalid-feedback"><?= esc($err('rate_limit_per_minute')) ?></div>
            <?php else: ?>
                <div class="form-text">Batas request dalam 1 menit. Kosongkan untuk tanpa batas.</div>
            <?php endif; ?>
        </div>

    </div>

</form>
