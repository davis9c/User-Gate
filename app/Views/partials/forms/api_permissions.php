<?php

/**
 * Form permission untuk satu API Key.
 *
 * Dipakai oleh:
 *   - modal yang di-fetch AJAX di api_keys/index.php
 *   - halaman api_permissions/index.php
 *
 * Tombol submit tidak ada di dalam form ini; letaknya di .dialog-footer (dialog)
 * atau card-footer (halaman) memakai atribut form="fApiPermissions".
 *
 * Variabel:
 *   $apiKey      array data API Key
 *   $permissions array seluruh permission yang tersedia
 *   $assignedIds array id permission yang sudah terpasang ke API Key ini
 */

$assignedInt = array_map('intval', $assignedIds ?? []);

?>
<form
    id="fApiPermissions"
    method="post"
    action="<?= site_url('dashboard/api-keys/' . $apiKey['id'] . '/permissions') ?>">

    <?= csrf_field() ?>

    <div class="dialog-body">

        <p class="fg-3 small mb-5">
            API Key:
            <code><?= esc($apiKey['key_prefix']) ?>...</code>
        </p>

        <?php if (empty($permissions)): ?>

            <div class="alert theme-warning mb-0">
                Belum ada permission yang tersedia.
            </div>

        <?php else: ?>

            <p class="small fg-3 mb-5">
                Centang permission yang boleh dipakai oleh API Key ini.
            </p>

            <?php foreach ($permissions as $permission): ?>

                <?php $permissionId = (int) $permission['id']; ?>

                <div class="form-field mb-5">

                    <input
                        class="check"
                        type="checkbox"
                        name="permissions[]"
                        value="<?= esc($permissionId) ?>"
                        id="permission_<?= esc($permissionId) ?>"
                        <?= in_array($permissionId, $assignedInt, true) ? 'checked' : '' ?>>

                    <label for="permission_<?= esc($permissionId) ?>">

                        <code><?= esc($permission['code']) ?></code>

                        <?php if (! empty($permission['description'])): ?>

                            <span class="fg-3">
                                — <?= esc($permission['description']) ?>
                            </span>

                        <?php endif; ?>

                    </label>

                </div>

            <?php endforeach; ?>

        <?php endif; ?>

    </div>

</form>
