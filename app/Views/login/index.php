<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Login - UserGateway</title>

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

    <div class="card shadow-sm" style="max-width: 420px; width: 100%;">

        <div class="card-body p-7 md:p-12">

            <div class="text-center mb-7">
                <h2 class="fw-bold">UserGateway</h2>
                <p class="fg-3 mb-0">
                    Sign in to your account
                </p>
            </div>

            <?php if (session()->getFlashdata('error')): ?>
                <div class="alert theme-danger">
                    <?= esc(session()->getFlashdata('error')) ?>
                </div>
            <?php endif; ?>

            <?php if (session()->getFlashdata('success')): ?>
                <div class="alert theme-success">
                    <?= esc(session()->getFlashdata('success')) ?>
                </div>
            <?php endif; ?>

            <form method="post" action="<?= site_url('login/authenticate') ?>">

                <?= csrf_field() ?>

                <div class="mb-5">
                    <label for="identity" class="form-label">
                        Username atau Email
                    </label>

                    <input
                        type="text"
                        class="form-control"
                        id="identity"
                        name="identity"
                        value="<?= old('identity') ?>"
                        autocomplete="username"
                        required
                    >
                </div>

                <div class="mb-7">
                    <label for="password" class="form-label">
                        Password
                    </label>

                    <input
                        type="password"
                        class="form-control"
                        id="password"
                        name="password"
                        autocomplete="current-password"
                        required
                    >
                </div>

                <div class="d-grid">
                    <button type="submit" class="btn btn-solid theme-primary">
                        Login
                    </button>
                </div>

            </form>

        </div>

    </div>

</div>

<?= view('partials/theme/script') ?>

</body>
</html>
