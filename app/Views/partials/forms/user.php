<?php

/**
 * Form Create User (modal).
 *
 * Variabel:
 *   $errors array pesan validasi, null kalau tidak ada
 */

$errors = $errors ?? [];

$err = static function (string $key) use ($errors): ?string {
    return $errors[$key] ?? null;
};
?>

<form
    id="fUserCreate"
    method="post"
    action="<?= site_url('dashboard/users/create') ?>">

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

            <label for="fUser_full_name" class="form-label">
                Nama Lengkap
            </label>

            <input
                type="text"
                class="form-control <?= $err('full_name') ? 'is-invalid' : '' ?>"
                id="fUser_full_name"
                name="full_name"
                value="<?= old('full_name') ?>"
                required>

            <?php if ($err('full_name')): ?>
                <div class="invalid-feedback"><?= esc($err('full_name')) ?></div>
            <?php endif; ?>

        </div>

        <div class="mb-5">

            <label for="fUser_username" class="form-label">
                Username
            </label>

            <input
                type="text"
                class="form-control <?= $err('username') ? 'is-invalid' : '' ?>"
                id="fUser_username"
                name="username"
                value="<?= old('username') ?>"
                required>

            <?php if ($err('username')): ?>
                <div class="invalid-feedback"><?= esc($err('username')) ?></div>
            <?php endif; ?>

        </div>

        <div class="mb-5">

            <label for="fUser_email" class="form-label">
                Email
            </label>

            <input
                type="email"
                class="form-control <?= $err('email') ? 'is-invalid' : '' ?>"
                id="fUser_email"
                name="email"
                value="<?= old('email') ?>"
                required>

            <?php if ($err('email')): ?>
                <div class="invalid-feedback"><?= esc($err('email')) ?></div>
            <?php endif; ?>

        </div>

        <div class="mb-1">

            <label for="fUser_status" class="form-label">
                Status
            </label>

            <select
                class="form-control <?= $err('status') ? 'is-invalid' : '' ?>"
                id="fUser_status"
                name="status"
                required>

                <option value="ACTIVE" <?= old('status', 'ACTIVE') === 'ACTIVE' ? 'selected' : '' ?>>ACTIVE</option>
                <option value="INACTIVE" <?= old('status') === 'INACTIVE' ? 'selected' : '' ?>>INACTIVE</option>

            </select>

            <?php if ($err('status')): ?>
                <div class="invalid-feedback"><?= esc($err('status')) ?></div>
            <?php endif; ?>

        </div>

    </div>

</form>
