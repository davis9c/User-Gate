<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Daftar Akun - UserGateway</title>

    <?= view('partials/theme/head') ?>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >
</head>

<body class="bg-body">

<div class="position-fixed top-0 end-0 p-5">
    <?= view('partials/theme/toggle') ?>
</div>

<div class="container min-vh-100 d-flex align-items-center justify-content-center">

    <div class="card shadow-sm" style="max-width: 480px; width: 100%;">

        <div class="card-body p-7 md:p-12">

            <div class="text-center mb-7">
                <h2 class="fw-bold">UserGateway</h2>
                <p class="fg-3 mb-0">
                    Lengkapi data untuk membuat akun
                </p>
            </div>

            <?php if (! empty($errors)): ?>
                <div class="alert theme-danger">
                    <ul class="mb-0">
                        <?php foreach ($errors as $message): ?>
                            <li><?= esc($message) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <?php if (! empty($error)): ?>
                <div class="alert theme-danger">
                    <?= esc($error) ?>
                </div>
            <?php endif; ?>

            <?php if (! empty($code)): ?>
            <form method="post" action="<?= site_url('register-link/process/' . $code) ?>">

                <?= csrf_field() ?>

                <div class="mb-5">
                    <label for="full_name" class="form-label">Nama Lengkap</label>
                    <input type="text" class="form-control" id="full_name" name="full_name"
                        value="<?= old('full_name') ?>" required>
                </div>

                <div class="mb-5">
                    <label for="username" class="form-label">Username</label>
                    <input type="text" class="form-control" id="username" name="username"
                        value="<?= old('username') ?>" required>
                </div>

                <div class="mb-5">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" class="form-control" id="email" name="email"
                        value="<?= old('email') ?>" required>
                </div>

                <div class="mb-5">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" class="form-control" id="password" name="password"
                        minlength="8" autocomplete="new-password" required>
                </div>

                <div class="mb-7">
                    <label for="password_confirmation" class="form-label">Konfirmasi Password</label>
                    <input type="password" class="form-control" id="password_confirmation"
                        name="password_confirmation" minlength="8" autocomplete="new-password" required>
                </div>

                <div class="d-grid">
                    <button type="submit" class="btn btn-solid theme-primary">Daftar</button>
                </div>

            </form>
            <?php endif; ?>

        </div>

    </div>

</div>

<?= view('partials/theme/script') ?>

</body>
</html>
