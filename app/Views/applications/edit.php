<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

<div class="mb-7">
    <h1 class="h3">Edit Application</h1>
    <p class="fg-3 mb-0">
        Update application information.
    </p>
</div>

<?php if (session()->getFlashdata('error')): ?>
    <div class="alert theme-danger">
        <?= esc(session()->getFlashdata('error')) ?>
    </div>
<?php endif; ?>

<div class="card shadow-sm">

    <div class="card-body p-0">

        <?= view('partials/forms/application', [
            'mode'       => 'edit',
            'application'=> $application,
            'errors'     => session()->getFlashdata('errors'),
        ]) ?>

        <div class="card-footer bg-transparent d-flex gap-5">
            <button type="submit" form="fApplicationEdit" class="btn btn-solid theme-primary">
                Save Changes
            </button>

            <a
                href="<?= site_url('dashboard/applications') ?>"
                class="btn btn-outline theme-secondary">
                Cancel
            </a>
        </div>

    </div>

</div>

<?= $this->endSection() ?>
