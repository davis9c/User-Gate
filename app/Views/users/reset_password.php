<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

<div class="mb-7">

    <h1 class="h3 mb-1">Reset Password</h1>

    <p class="fg-3 mb-0">
        Reset password user.
    </p>

</div>

<?php if (session()->getFlashdata('error')): ?>

    <div class="alert theme-danger">
        <?= esc(session()->getFlashdata('error')) ?>
    </div>

<?php endif; ?>

<div class="card shadow-sm">

    <div class="card-body p-0">

        <?= view('partials/forms/user_password', [
            'user'   => $user,
            'errors' => session()->getFlashdata('errors'),
        ]) ?>

        <div class="card-footer bg-transparent d-flex gap-5">
            <button type="submit" form="fUserPassword" class="btn btn-solid theme-warning">
                Reset Password
            </button>

            <a
                href="<?= site_url('dashboard/users') ?>"
                class="btn btn-outline theme-secondary">
                Cancel
            </a>
        </div>

    </div>

</div>

<?= $this->endSection() ?>
