<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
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
<div class="d-flex justify-content-between align-items-center mb-7">

    <div>
        <h1 class="h3 mb-1">Users</h1>

        <p class="fg-3 mb-0">
            Manage UserGateway users.
        </p>
    </div>

    <form method="post" action="<?= site_url('dashboard/users/reg-link') ?>">
        <?= csrf_field() ?>
        <button type="submit" class="btn btn-solid theme-primary">
            <i class="fas fa-link"></i> Buat Reg Link
        </button>
    </form>

</div>

<div class="card shadow-sm">

    <div class="card-body">

        <table id="tblUsers" class="table table-hover align-middle w-100">

            <thead>
                <tr>
                    <th>Nama</th>
                    <th>Username</th>
                    <th>Email</th>
                    <th>Status</th>
                    <th>Dibuat</th>
                    <th>Role</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody></tbody>

        </table>

    </div>

</div>

<?= $this->endSection() ?>

<?= $this->section('modals') ?>
<dialog class="dialog" id="modalUserCreate" aria-labelledby="modalUserCreateLabel">


            <div class="dialog-header">
                <h5 class="dialog-title" id="modalUserCreateLabel">Create User</h5>
                <button type="button" class="btn-close" data-bs-dismiss="dialog" aria-label="Close"></button>
            </div>

            <div style="max-height: 75vh; overflow-y: auto;" data-form-slot>
                <?= view('partials/forms/user', ['mode' => 'create', 'errors' => null]) ?>
            </div>

            <div class="dialog-footer">
                <button type="submit" form="fUserCreate" class="btn btn-solid theme-primary" data-modal-submit>
                    Create User
                </button>
                <button type="button" class="btn btn-outline theme-secondary" data-bs-dismiss="dialog">
                    Batal
                </button>
            </div>
</dialog>

<dialog class="dialog" id="modalUserPassword" aria-labelledby="modalUserPasswordLabel">


            <div class="dialog-header">
                <h5 class="dialog-title" id="modalUserPasswordLabel">Buat Link Reset Password</h5>
                <button type="button" class="btn-close" data-bs-dismiss="dialog" aria-label="Close"></button>
            </div>

            <div class="dialog-body">
                <p class="mb-0">
                    Buat link reset password untuk user
                    <strong id="resetLinkTarget">-</strong>?
                    Link berlaku 7 hari dan hanya bisa dipakai sekali.
                </p>
            </div>

            <div class="dialog-footer">
                <form method="post" action="<?= site_url('dashboard/users/reset-link') ?>" class="d-inline">
                    <?= csrf_field() ?>
                    <input type="hidden" name="user_id" id="resetLinkUserId">
                    <button type="submit" class="btn btn-solid theme-warning">
                        Ya, Buat Link Reset
                    </button>
                </form>
                <button type="button" class="btn btn-outline theme-secondary" data-bs-dismiss="dialog">
                    Batal
                </button>
            </div>
</dialog>
<dialog class="dialog" id="modalUserRole" aria-labelledby="modalUserRoleLabel">


            <div class="dialog-header">
                <h5 class="dialog-title" id="modalUserRoleLabel">Role</h5>
                <button type="button" class="btn-close" data-bs-dismiss="dialog" aria-label="Close"></button>
            </div>

            <div style="max-height: 75vh; overflow-y: auto;" data-form-slot>
                <?= view('partials/forms/user_role', ['user' => [], 'isSuperAdmin' => false, 'error' => null]) ?>
            </div>

            <div class="dialog-footer">
                <button type="submit" form="fUserRole" class="btn btn-solid theme-primary" data-modal-submit>
                    Simpan
                </button>
                <button type="button" class="btn btn-outline theme-secondary" data-bs-dismiss="dialog">
                    Batal
                </button>
            </div>
</dialog>

<!-- Reg Link Modal -->
<dialog class="dialog" id="modalRegLink" aria-labelledby="modalLinkTitle">


            <div class="dialog-header">
                <h5 class="dialog-title" id="modalLinkTitle">Link</h5>
                <button type="button" class="btn-close" data-bs-dismiss="dialog" aria-label="Close"></button>
            </div>

            <div class="dialog-body p-7">
                <div class="mb-5">
                    <div class="form-label">Kode Link</div>
                    <div class="bg-1 border rounded p-5 small text-break">
                        <code id="modalLinkCodeDisplay"></code>
                    </div>
                </div>

                <div class="mb-5">
                    <div class="form-label" id="modalLinkUrlLabel">URL</div>
                    <div class="bg-1 border rounded p-5 small text-break">
                        <code id="modalLinkUrlDisplay"></code>
                    </div>
                </div>

                <div class="row g-5">
                    <div class="col-6">
                        <div class="form-label">Kadaluarsa</div>
                        <div id="modalLinkExpiresDisplay" class="small"></div>
                    </div>
                    <div class="col-6">
                        <div class="form-label">Status</div>
                        <div id="modalLinkStatusDisplay" class="small"></div>
                    </div>
                </div>

                <form method="post" id="fRegLinkRevoke"
                    action="<?= site_url('dashboard/users/reg-link/revoke') ?>"
                    onsubmit="return confirm('Yakin ingin membatalkan link ini?')">
                    <?= csrf_field() ?>
                    <input type="hidden" name="code" id="modalLinkRevokeCode">
                </form>
            </div>

            <div class="dialog-footer">
                <button type="button" class="btn btn-outline theme-danger" id="modalLinkRevokeBtn">Revoke</button>
                <button type="button" class="btn btn-solid theme-secondary" data-bs-dismiss="dialog">Tutup</button>
                <button type="button" class="btn btn-solid theme-primary" id="modalLinkCopyBtn">Salin URL</button>
            </div>
</dialog>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<?php
    // Peta user_id -> link aktif untuk tombol di tabel, dan code -> link
    // untuk membuka modal. Link registrasi dan reset ditampilkan di kolom Action.
    $regByUser   = [];
    $resetByUser = [];
    $linkByCode  = [];

    foreach ($activeLinks as $link) {
        if (empty($link['user_id'])) {
            continue;
        }

        $isReset = ($link['link_type'] ?? 'REGISTRATION') === 'PASSWORD_RESET';

        $info = [
            'code'    => $link['code'],
            'type'    => $isReset ? 'PASSWORD_RESET' : 'REGISTRATION',
            'url'     => base_url($isReset ? 'password-reset/accept' : 'register-link/accept')
                . '?code=' . $link['code'],
            'expires' => $link['expires_at'] ? date('d M Y, H:i', strtotime($link['expires_at'])) : 'Never',
            'status'  => $link['status'],
        ];

        if ($isReset) {
            $resetByUser[$link['user_id']] = $info;
        } else {
            $regByUser[$link['user_id']] = $info;
        }

        $linkByCode[$link['code']] = $info;
    }

    // Link yang baru dibuat: langsung buka modalnya.
    $autoLink = null;
    $newCode  = session()->getFlashdata('reg_code') ?? session()->getFlashdata('reset_code');

    if ($newCode && isset($linkByCode[$newCode])) {
        $autoLink = $newCode;
    }
?>
<script type="module">
    import { Dialog } from 'https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/js/bootstrap.bundle.min.js';

    window.regLinkByUser = <?= json_encode($regByUser) ?>;
    window.resetLinkByUser = <?= json_encode($resetByUser) ?>;
    window.linkByCode = <?= json_encode($linkByCode) ?>;

    var regToggleBase = '<?= site_url('dashboard/users/toggle-status') ?>';
    var regRoleBase = '<?= site_url('dashboard/users/role') ?>';
    var csrfField = '<?= csrf_field() ?>';

    function openRegLinkModal(info) {
        var isReset = info.type === 'PASSWORD_RESET';

        document.querySelector('#modalLinkTitle').textContent   = isReset ? 'Link Reset Password' : 'Link Registrasi';
        document.querySelector('#modalLinkUrlLabel').textContent = isReset ? 'URL Reset Password' : 'URL Registrasi';
        document.querySelector('#modalLinkCodeDisplay').textContent    = info.code;
        document.querySelector('#modalLinkUrlDisplay').textContent     = info.url;
        document.querySelector('#modalLinkExpiresDisplay').textContent = info.expires;
        document.querySelector('#modalLinkStatusDisplay').textContent  = info.status;
        document.querySelector('#modalLinkRevokeCode').value = info.code;

        Dialog.getOrCreateInstance(document.querySelector('#modalRegLink')).show();
    }

    initServerSideTable('#tblUsers', {
        ajax: '<?= site_url('dashboard/users/data') ?>',
        // Samakan dengan urutan default di controller.
        order: [[4, 'desc']],
        columns: [
            { data: 'full_name' },
            { data: 'username' },
            { data: 'email' },
            {
                data: 'status',
                render: function (value) {
                    return value === 'ACTIVE'
                        ? '<span class="badge theme-success">ACTIVE</span>'
                        : '<span class="badge theme-secondary">' + dtEscape(value) + '</span>';
                }
            },
            { data: 'created_at' },
            {
                // Di luar allowlist kolom di Users::data, jadi tidak bisa
                // dicari/diurutkan. Badge-nya tetap ikut diekspor.
                data: 'is_super_admin',
                orderable: false,
                searchable: false,
                render: function (value) {
                    return value === 1
                        ? '<span class="badge theme-inverse">SUPER_ADMIN</span>'
                        : '<span class="fg-3">-</span>';
                }
            },
            {
                // Kolom action: bukan kolom data, jadi tidak dikirim ke server
                // dan tidak ikut diekspor.
                data: 'id',
                orderable: false,
                searchable: false,
                exportable: false,
                render: function (value, type, row) {
                    var isSuperAdmin = row.is_super_admin === 1;
                    var isActive = row.status === 'ACTIVE';
                    // Reset password membuat link baru, sedangkan satu user
                    // hanya boleh punya satu link aktif. Kalau sudah ada link,
                    // tombol reset disembunyikan; link dibuka dari kolom Action.
                    var isReset = !!window.resetLinkByUser[row.id];
                    var link = window.regLinkByUser[row.id] || window.resetLinkByUser[row.id];

                    return '<div class="d-flex gap-1 flex-wrap">' +
                        '<form method="post" action="' + regToggleBase + '/' + encodeURIComponent(value) + '" class="d-inline">' +
                        csrfField +
                        '<button type="submit" class="btn btn-sm ' +
                        (isActive ? 'btn-outline theme-danger' : 'btn-outline theme-success') + '">' +
                        (isActive ? 'Nonaktifkan' : 'Aktifkan') +
                        '</button></form>' +
                        (link ? '' :
                            '<button type="button" class="btn btn-sm btn-outline theme-warning js-user-password"' +
                            ' data-bs-toggle="dialog" data-bs-target="#modalUserPassword"' +
                            ' data-id="' + dtEscape(value) + '"' +
                            ' data-username="' + dtEscape(row.username) + '">Reset Password</button>') +
                        '<button type="button" class="btn btn-sm ' +
                        (isSuperAdmin ? 'btn-outline theme-danger' : 'btn-outline theme-inverse') + ' js-user-role"' +
                        ' data-bs-toggle="dialog" data-bs-target="#modalUserRole"' +
                        ' data-id="' + dtEscape(value) + '"' +
                        ' data-username="' + dtEscape(row.username) + '">' +
                        (isSuperAdmin ? 'Cabut Super Admin' : 'Jadikan Super Admin') +
                        '</button>' +
                        (link ? '<button type="button" class="btn btn-sm ' +
                            (isReset ? 'btn-outline theme-warning' : 'btn-outline theme-primary') +
                            ' js-link" data-code="' + dtEscape(link.code) + '">' +
                            (isReset ? 'Lihat Link Reset' : 'Lihat Link') +
                            '</button>' : '') +
                        '</div>';
                }
            },

        ]
    });

    initModalForm('#modalUserCreate');
    initModalForm('#modalUserRole');

    // Label tombol "Jadikan Super Admin" / "Cabut Super Admin" ikut
    // berubah mengikuti state form, termasuk setelah 422.
    syncModalSubmit('#modalUserRole');

    // Delegasi: tombol dirender ulang setiap draw, jadi listener dipasang
    // sekali di document, bukan per elemen.
    document.addEventListener('click', function (event) {
        var passBtn = event.target.closest('.js-user-password');
        var roleBtn = event.target.closest('.js-user-role');
        var linkBtn = event.target.closest('.js-link');

        if (passBtn) {
            document.querySelector('#resetLinkTarget').textContent = passBtn.dataset.username;
            document.querySelector('#resetLinkUserId').value = passBtn.dataset.id;
            return;
        }

        if (roleBtn) {
            var roleTitle = document.querySelector('#modalUserRole .dialog-title');

            if (roleTitle) {
                roleTitle.textContent = 'Role - ' + roleBtn.dataset.username;
            }

            loadModalForm(regRoleBase + '/' + encodeURIComponent(roleBtn.dataset.id), '#modalUserRole');
            return;
        }

        if (linkBtn) {
            openRegLinkModal(window.linkByCode[linkBtn.dataset.code]);
        }
    });

    document.querySelector('#modalLinkCopyBtn').addEventListener('click', function () {
        var text = document.querySelector('#modalLinkUrlDisplay').textContent;

        function done() {
            var btn = document.querySelector('#modalLinkCopyBtn');
            var original = btn.textContent;

            btn.textContent = 'Tersalin!';

            setTimeout(function () {
                btn.textContent = original;
            }, 1500);
        }

        if (navigator.clipboard) {
            navigator.clipboard.writeText(text).then(done, function () {
                document.execCommand('copy');
                done();
            });
        } else {
            var area = document.createElement('textarea');

            area.value = text;
            document.body.appendChild(area);
            area.select();
            document.execCommand('copy');
            document.body.removeChild(area);
            done();
        }
    });

    document.querySelector('#modalLinkRevokeBtn').addEventListener('click', function () {
        document.querySelector('#fRegLinkRevoke').submit();
    });

    <?php if ($autoLink !== null): ?>
    openRegLinkModal(window.linkByCode['<?= esc($autoLink, 'js') ?>']);
    <?php endif; ?>
</script>
<?= $this->endSection() ?>
