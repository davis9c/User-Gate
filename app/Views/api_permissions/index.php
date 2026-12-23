<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

<div class="mb-7">

    <h1 class="h3 mb-1">API Permissions</h1>

    <p class="fg-3 mb-0">
        API Key: <code><?= esc($apiKey['key_prefix']) ?>...</code>
    </p>

</div>

<?php if (session()->getFlashdata('success')): ?>

    <div class="alert theme-success">
        <?= esc(session()->getFlashdata('success')) ?>
    </div>

<?php endif; ?>

<?php if (session()->getFlashdata('error')): ?>

    <div class="alert theme-danger">
        <?= esc(session()->getFlashdata('error')) ?>
    </div>

<?php endif; ?>

<div class="card shadow-sm">

    <div class="card-body p-0">

        <?= view('partials/forms/api_permissions', [
            'apiKey'      => $apiKey,
            'permissions' => $permissions,
            'assignedIds' => $assignedIds,
        ]) ?>

        <div class="card-footer bg-transparent d-flex gap-5">
            <button type="submit" form="fApiPermissions" class="btn btn-solid theme-primary">
                Save Permissions
            </button>

            <a
                href="<?= site_url('dashboard/applications/' . $application['id'] . '/api-keys') ?>"
                class="btn btn-outline theme-secondary">
                Cancel
            </a>
        </div>

    </div>

</div>

<?= $this->endSection() ?>
