<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

<?php

$canManage = (new \App\Libraries\RolePermission())->has('user.read');
$cards = [
    [
        'label'  => 'Total Users',
        'value'  => $stats['users']['total'],
        'active' => $stats['users']['active'],
        'inactive' => $stats['users']['inactive'],
        'url'    => site_url('dashboard/users'),
        'label_url' => 'Manage Users',
        'show'   => $canManage,
    ],
    [
        'label'  => 'Total Applications',
        'value'  => $stats['applications']['total'],
        'active' => $stats['applications']['active'],
        'inactive' => $stats['applications']['inactive'],
        'url'    => site_url('dashboard/applications'),
        'label_url' => 'Manage Applications',
        'show'   => $canManage,
    ],
    [
        'label'  => 'Total API Keys',
        'value'  => $stats['apiKeys']['total'],
        'active' => $stats['apiKeys']['active'],
        'inactive' => $stats['apiKeys']['inactive'],
        'url'    => site_url('dashboard/applications'),
        'label_url' => 'Manage API Keys',
        'show'   => $canManage,
    ],
];

?>

<div class="d-flex justify-content-between align-items-center mb-7">

    <div>
        <h1 class="h3 mb-1">Dashboard</h1>

        <p class="fg-3 mb-0">
            Selamat datang, <?= esc(session()->get('full_name')) ?>.
        </p>
    </div>

    <a
        href="https://github.com/davis9c/User-Gate/tree/main/docs"
        target="_blank"
        class="btn btn-outline theme-secondary btn-sm">
        API Documentation
    </a>

</div>

<div class="row g-5 mb-7">

    <?php foreach ($cards as $card): ?>

        <div class="col-12 md:col-4">

            <div class="card shadow-sm h-100">

                <div class="card-body">

                    <p class="fg-3 text-uppercase small mb-1">
                        <?= esc($card['label']) ?>
                    </p>

                    <p class="fs-4xl fw-semibold mb-5">
                        <?= number_format($card['value'], 0, ',', '.') ?>
                    </p>

                    <p class="small fg-3 mb-5">
                        <span class="fg-success fw-semibold">
                            <?= number_format($card['active'], 0, ',', '.') ?> active
                        </span>
                        ·
                        <span class="fg-2">
                            <?= number_format($card['inactive'], 0, ',', '.') ?> inactive
                        </span>
                    </p>

                    <?php if ($card['show']): ?>
                    <a
                        href="<?= esc($card['url']) ?>"
                        class="btn btn-sm btn-outline theme-primary">
                        <?= esc($card['label_url']) ?>
                    </a>
                    <?php endif; ?>

                </div>

            </div>

        </div>

    <?php endforeach; ?>

</div>

<?= $this->endSection() ?>
