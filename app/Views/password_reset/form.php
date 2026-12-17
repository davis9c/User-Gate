<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title><?= esc($title ?? 'Reset Password') ?> - UserGateway</title>

    <?= view('partials/theme/head') ?>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >
</head>

<body class="bg-body">

<div class="position-fixed top-0 end-0 p-3">
    <?= view('partials/theme/toggle') ?>
</div>

<div class="container min-vh-100 d-flex align-items-center justify-content-center py-4">

    <div class="card shadow-sm" style="max-width: 420px; width: 100%;">

        <div class="card-body p-4 p-md-5">

            <div class="text-center mb-4">
                <h2 class="fw-bold">Reset Password</h2>
                <p class="text-muted mb-0">
                    Masukkan password baru untuk akun Anda.
                </p>
            </div>

            <?php if (session()->getFlashdata('error')): ?>
                <div class="alert alert-danger">
                    <?= esc(session()->getFlashdata('error')) ?>
                </div>
            <?php endif; ?>

            <?php if ($errors): ?>
                <div class="alert alert-danger" role="alert">
                    <ul class="mb-0">
                        <?php foreach ($errors as $message): ?>
                            <li><?= esc($message) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <form method="post" action="<?= site_url('reset-password/' . $token) ?>">

                <?= csrf_field() ?>

                <div class="mb-3">
                    <label for="password" class="form-label">Password Baru</label>
                    <input
                        type="password"
                        class="form-control"
                        id="password"
                        name="password"
                        minlength="8"
                        autocomplete="new-password"
                        required
                    >
                    <div class="form-text">Minimal 8 karakter.</div>
                </div>

                <div class="mb-4">
                    <label for="password_confirmation" class="form-label">
                        Konfirmasi Password
                    </label>
                    <input
                        type="password"
                        class="form-control"
                        id="password_confirmation"
                        name="password_confirmation"
                        minlength="8"
                        autocomplete="new-password"
                        required
                    >
                </div>

                <div class="d-grid">
                    <button type="submit" class="btn btn-warning">
                        Simpan Password
                    </button>
                </div>

            </form>

        </div>

    </div>

</div>

<?= view('partials/theme/script') ?>

</body>
</html>
