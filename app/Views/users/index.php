<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<?php if (session()->getFlashdata('success')): ?>

    <div class="alert alert-success">
        <?= esc(session()->getFlashdata('success')) ?>
    </div>

<?php endif; ?>

<?php if (session()->getFlashdata('error')): ?>

    <div class="alert alert-danger">
        <?= esc(session()->getFlashdata('error')) ?>
    </div>

<?php endif; ?>

<?php if (session()->getFlashdata('reset_url')): ?>

    <div class="alert alert-warning">
        <div class="fw-semibold mb-1">Link reset password:</div>
        <a href="<?= esc(session()->getFlashdata('reset_url')) ?>">
            <?= esc(session()->getFlashdata('reset_url')) ?>
        </a>
        <div class="form-text">
            Berlaku sampai <?= esc(session()->getFlashdata('reset_expires_at')) ?>.
        </div>
    </div>

<?php endif; ?>

<?php if (session()->getFlashdata('registration_url')): ?>

    <div class="alert alert-warning">
        <div class="fw-semibold mb-1">Link pendaftaran user:</div>
        <a href="<?= esc(session()->getFlashdata('registration_url')) ?>">
            <?= esc(session()->getFlashdata('registration_url')) ?>
        </a>
    </div>

<?php endif; ?>
<div class="d-flex justify-content-between align-items-center mb-4">

    <div>
        <h1 class="h3 mb-1">Users</h1>

        <p class="text-muted mb-0">
            Manage UserGateway users.
        </p>
    </div>

    <button
        type="button"
        class="btn btn-primary"
        data-bs-toggle="modal"
        data-bs-target="#modalUserCreate">
        Create User
    </button>

</div>

<div class="card shadow-sm">

    <div class="card-body">

        <!-- Baris tabel diisi lewat server-side (Users::data), bukan dirender
             di sini, supaya tabel tetap ringan untuk data yang banyak. -->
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
<div class="modal fade" id="modalUserCreate" tabindex="-1" aria-hidden="true">

    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title">Create User</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body">

                <div id="fUserCreateIntro">
                    <form id="fUserCreate" method="post" action="<?= site_url('dashboard/users/create') ?>">
                        <?= csrf_field() ?>

                        <p class="mb-0">
                            User akan dibuat dengan ID acak tanpa nama, username, atau email.
                            Statusnya INACTIVE sampai user mengisi link pendaftaran.
                        </p>
                    </form>
                </div>

                <div id="fUserCreateResult" hidden>
                    <p class="text-muted">
                        Kirim URL ini ke user. Link berlaku sampai form pendaftaran diisi.
                    </p>

                    <div class="input-group">
                        <input
                            type="text"
                            class="form-control"
                            id="fUserCreateUrl"
                            readonly>

                        <button
                            type="button"
                            class="btn btn-outline-secondary"
                            id="fUserCreateCopy">
                            Copy
                        </button>
                    </div>

                    <div class="form-text text-success" id="fUserCreateFeedback" hidden>
                        Link tersalin.
                    </div>
                </div>

                <div class="alert alert-danger mt-3 mb-0" id="fUserCreateError" hidden></div>

            </div>

            <div class="modal-footer">
                <button type="submit" form="fUserCreate" class="btn btn-primary" id="fUserCreateSubmit">
                    Create User
                </button>
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
                    Batal
                </button>
            </div>

        </div>
    </div>

</div>

<div class="modal fade" id="modalUserEdit" tabindex="-1" aria-hidden="true">

    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title">Edit User</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body" style="max-height: 75vh; overflow-y: auto;">
                <?= view('partials/forms/user', ['mode' => 'edit', 'errors' => null]) ?>
            </div>

            <div class="modal-footer">
                <button type="submit" form="fUserEdit" class="btn btn-primary" data-modal-submit>
                    Save Changes
                </button>
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
                    Batal
                </button>
            </div>

        </div>
    </div>

</div>

<div class="modal fade" id="modalUserPassword" tabindex="-1" aria-hidden="true">

    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title">Reset Password</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body">

                <div id="fUserResetConfirm">
                    <p>
                        Yakin reset password untuk
                        <strong id="fUserResetName"></strong>?
                    </p>
                    <p class="text-muted mb-0">
                        Link reset unik akan dibuat dan berlaku selama 60 menit.
                    </p>

                    <form id="fUserResetLink" method="post" action="">
                        <?= csrf_field() ?>
                    </form>
                </div>

                <div id="fUserResetResult" hidden>
                    <p class="text-muted">
                        Kirim URL ini ke user. Link hanya bisa dipakai sekali.
                    </p>

                    <div class="input-group">
                        <input
                            type="text"
                            class="form-control"
                            id="fUserResetUrl"
                            readonly>

                        <button
                            type="button"
                            class="btn btn-outline-secondary"
                            id="fUserResetCopy">
                            Copy
                        </button>
                    </div>

                    <div class="form-text text-success" id="fUserResetFeedback" hidden>
                        Link tersalin.
                    </div>

                    <div class="form-text" id="fUserResetExpires"></div>
                </div>

                <div class="alert alert-danger mt-3 mb-0" id="fUserResetError" hidden></div>

            </div>

            <div class="modal-footer">
                <button type="submit" form="fUserResetLink" class="btn btn-warning" id="fUserResetSubmit">
                    Ya, Buat Link Reset
                </button>
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
                    Batal
                </button>
            </div>

        </div>
    </div>

</div>
<div class="modal fade" id="modalUserRole" tabindex="-1" aria-hidden="true">

    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title">Role</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body" style="max-height: 75vh; overflow-y: auto;">
                <?= view('partials/forms/user', ['mode' => 'role', 'errors' => null]) ?>
            </div>

            <div class="modal-footer">
                <button type="submit" form="fUserRole" class="btn btn-primary" data-modal-submit>
                    Simpan
                </button>
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
                    Batal
                </button>
            </div>

        </div>
    </div>

</div>

<div class="modal fade" id="modalUserShare" tabindex="-1" aria-hidden="true">

    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title">Bagikan Link</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body">

                <p class="text-muted">
                    Kirim URL ini ke user. Link hanya bisa dipakai sekali dan mati
                    setelah form pendaftaran disubmit.
                </p>

                <div class="input-group">
                    <input
                        type="text"
                        class="form-control"
                        id="fUserShareUrl"
                        readonly>

                    <button
                        type="button"
                        class="btn btn-outline-secondary"
                        id="fUserShareCopy">
                        Copy
                    </button>
                </div>

                <div class="form-text text-success" id="fUserShareFeedback" hidden>
                    Link tersalin.
                </div>

            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
                    Tutup
                </button>
            </div>

        </div>
    </div>

</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    var editBase = '<?= site_url('dashboard/users/edit') ?>';
    var passBase = '<?= site_url('dashboard/users/reset-password') ?>';
    var roleBase = '<?= site_url('dashboard/users/role') ?>';

    var usersTable = initServerSideTable('#tblUsers', {
        ajax: '<?= site_url('dashboard/users/data') ?>',
        // Samakan dengan urutan default di controller.
        order: [[4, 'desc']],
        columns: [
            {
                data: 'full_name',
                render: function (value) {
                    return value !== '' ? dtEscape(value) : '<span class="text-muted">-</span>';
                }
            },
            {
                data: 'username',
                render: function (value) {
                    return value !== '' ? dtEscape(value) : '<span class="text-muted">-</span>';
                }
            },
            {
                data: 'email',
                render: function (value) {
                    return value !== '' ? dtEscape(value) : '<span class="text-muted">-</span>';
                }
            },
            {
                data: 'status',
                render: function (value) {
                    return value === 'ACTIVE'
                        ? '<span class="badge text-bg-success">ACTIVE</span>'
                        : '<span class="badge text-bg-secondary">' + dtEscape(value) + '</span>';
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
                        ? '<span class="badge text-bg-dark">SUPER_ADMIN</span>'
                        : '<span class="text-muted">-</span>';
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
                    // User kosong: satu-satunya aksi yang masuk akal adalah
                    // membagikan link pendaftaran.
                    if (row.registration_url) {
                        var label = row.full_name || row.username || value;

                        return '<button type="button" class="btn btn-sm btn-outline-primary js-user-share"' +
                            ' data-bs-toggle="modal" data-bs-target="#modalUserShare"' +
                            ' data-url="' + dtEscape(row.registration_url) + '"' +
                            ' data-label="' + dtEscape(label) + '">Bagikan Link</button>';
                    }

                    var isSuperAdmin = row.is_super_admin === 1;

                    return '<div class="d-flex gap-1">' +
                        '<button type="button" class="btn btn-sm btn-outline-primary js-user-edit"' +
                        ' data-bs-toggle="modal" data-bs-target="#modalUserEdit"' +
                        ' data-id="' + dtEscape(value) + '"' +
                        ' data-name="' + dtEscape(row.full_name) + '">Edit</button>' +
                        '<button type="button" class="btn btn-sm btn-outline-warning js-user-password"' +
                        ' data-bs-toggle="modal" data-bs-target="#modalUserPassword"' +
                        ' data-id="' + dtEscape(value) + '"' +
                        ' data-username="' + dtEscape(row.username) + '">Reset Password</button>' +
                        '<button type="button" class="btn btn-sm ' +
                        (isSuperAdmin ? 'btn-outline-danger' : 'btn-outline-dark') + ' js-user-role"' +
                        ' data-bs-toggle="modal" data-bs-target="#modalUserRole"' +
                        ' data-id="' + dtEscape(value) + '"' +
                        ' data-username="' + dtEscape(row.username) + '">' +
                        (isSuperAdmin ? 'Cabut Super Admin' : 'Jadikan Super Admin') +
                        '</button>' +
                        '</div>';
                }
            }
        ]
    });

    initModalForm('#modalUserEdit');
    initModalForm('#modalUserRole');

    // Label tombol "Jadikan Super Admin" / "Cabut Super Admin" ikut
    // berubah mengikuti state form, termasuk setelah 422.
    syncModalSubmit('#modalUserRole');

    // Delegasi: tombol Edit / Reset dirender ulang setiap draw, jadi
    // listener dipasang sekali di document, bukan per elemen.
    document.addEventListener('click', function (event) {
        var shareBtn = event.target.closest('.js-user-share');
        var editBtn = event.target.closest('.js-user-edit');
        var passBtn = event.target.closest('.js-user-password');
        var roleBtn = event.target.closest('.js-user-role');

        if (shareBtn) {
            var shareTitle = document.querySelector('#modalUserShare .modal-title');
            var shareInput = document.getElementById('fUserShareUrl');
            var shareFeedback = document.getElementById('fUserShareFeedback');

            if (shareTitle) {
                shareTitle.textContent = 'Bagikan Link - ' + shareBtn.dataset.label;
            }

            if (shareInput) {
                shareInput.value = shareBtn.dataset.url;
            }

            if (shareFeedback) {
                shareFeedback.hidden = true;
            }

            return;
        }

        if (editBtn) {
            var title = document.querySelector('#modalUserEdit .modal-title');

            if (title) {
                title.textContent = 'Edit User - ' + editBtn.dataset.name;
            }

            loadModalForm(editBase + '/' + encodeURIComponent(editBtn.dataset.id), '#modalUserEdit');
            return;
        }

        if (passBtn) {
            var passTitle = document.querySelector('#modalUserPassword .modal-title');
            var resetForm = document.getElementById('fUserResetLink');
            var resetName = document.getElementById('fUserResetName');
            var resetResult = document.getElementById('fUserResetResult');
            var resetConfirm = document.getElementById('fUserResetConfirm');
            var resetError = document.getElementById('fUserResetError');
            var resetSubmit = document.getElementById('fUserResetSubmit');

            if (passTitle) {
                passTitle.textContent = 'Reset Password - ' + passBtn.dataset.username;
            }

            if (resetName) {
                resetName.textContent = passBtn.dataset.username;
            }

            if (resetForm) {
                resetForm.setAttribute(
                    'action',
                    passBase + '/' + encodeURIComponent(passBtn.dataset.id)
                );
            }

            if (resetConfirm) {
                resetConfirm.hidden = false;
            }

            if (resetResult) {
                resetResult.hidden = true;
            }

            if (resetError) {
                resetError.hidden = true;
            }

            if (resetSubmit) {
                resetSubmit.hidden = false;
                resetSubmit.disabled = false;
            }

            return;
        }

        if (roleBtn) {
            var roleTitle = document.querySelector('#modalUserRole .modal-title');

            if (roleTitle) {
                roleTitle.textContent = 'Role - ' + roleBtn.dataset.username;
            }

            loadModalForm(roleBase + '/' + encodeURIComponent(roleBtn.dataset.id), '#modalUserRole');
        }
    });

    var shareCopyBtn = document.getElementById('fUserShareCopy');

    if (shareCopyBtn) {
        shareCopyBtn.addEventListener('click', function () {
            var input = document.getElementById('fUserShareUrl');

            copyToClipboard(
                input ? input.value : '',
                document.getElementById('fUserShareFeedback'),
                shareCopyBtn
            );
        });
    }

    var createModal = document.getElementById('modalUserCreate');

    if (createModal) {
        createModal.addEventListener('show.bs.modal', function () {
            document.getElementById('fUserCreateIntro').hidden = false;
            document.getElementById('fUserCreateResult').hidden = true;
            document.getElementById('fUserCreateError').hidden = true;
            document.getElementById('fUserCreateFeedback').hidden = true;
            document.getElementById('fUserCreateUrl').value = '';

            var createSubmit = document.getElementById('fUserCreateSubmit');

            if (createSubmit) {
                createSubmit.hidden = false;
                createSubmit.disabled = false;
            }
        });
    }

    var createForm = document.getElementById('fUserCreate');

    if (createForm) {
        createForm.addEventListener('submit', function (event) {
            event.preventDefault();

            var submitBtn = document.getElementById('fUserCreateSubmit');
            var errorBox = document.getElementById('fUserCreateError');

            if (submitBtn) {
                submitBtn.disabled = true;
            }

            if (errorBox) {
                errorBox.hidden = true;
            }

            fetch(createForm.getAttribute('action'), {
                method: 'POST',
                body: new FormData(createForm),
                headers: { 'X-Requested-With': 'XMLHttpRequest' },
                redirect: 'manual',
            })
                .then(function (response) {
                    return response.json().catch(function () {
                        return null;
                    }).then(function (data) {
                        // POST memutar token CSRF; samakan token form lain.
                        if (data && data.csrf) {
                            applyCsrfToken(data.csrf);
                        }

                        if (!response.ok || !data || !data.url) {
                            throw new Error(
                                (data && data.message) || 'Gagal membuat user.'
                            );
                        }

                        return data;
                    });
                })
                .then(function (data) {
                    document.getElementById('fUserCreateIntro').hidden = true;
                    document.getElementById('fUserCreateResult').hidden = false;
                    document.getElementById('fUserCreateUrl').value = data.url;
                    document.getElementById('fUserCreateFeedback').hidden = true;

                    if (submitBtn) {
                        submitBtn.hidden = true;
                    }

                    // Baris baru langsung muncul di belakang modal.
                    if (usersTable) {
                        usersTable.ajax.reload(null, false);
                    }
                })
                .catch(function (error) {
                    if (errorBox) {
                        errorBox.textContent = error.message;
                        errorBox.hidden = false;
                    }

                    if (submitBtn) {
                        submitBtn.disabled = false;
                    }
                });
        });
    }

    var createCopyBtn = document.getElementById('fUserCreateCopy');

    if (createCopyBtn) {
        createCopyBtn.addEventListener('click', function () {
            var input = document.getElementById('fUserCreateUrl');

            copyToClipboard(
                input ? input.value : '',
                document.getElementById('fUserCreateFeedback'),
                createCopyBtn
            );
        });
    }

    var resetLinkForm = document.getElementById('fUserResetLink');

    if (resetLinkForm) {
        resetLinkForm.addEventListener('submit', function (event) {
            event.preventDefault();

            var submitBtn = document.getElementById('fUserResetSubmit');
            var errorBox = document.getElementById('fUserResetError');

            if (submitBtn) {
                submitBtn.disabled = true;
            }

            if (errorBox) {
                errorBox.hidden = true;
            }

            fetch(resetLinkForm.getAttribute('action'), {
                method: 'POST',
                body: new FormData(resetLinkForm),
                headers: { 'X-Requested-With': 'XMLHttpRequest' },
                redirect: 'manual',
            })
                .then(function (response) {
                    return response.json().catch(function () {
                        return null;
                    }).then(function (data) {
                        // POST memutar token CSRF; samakan token form lain.
                        if (data && data.csrf) {
                            applyCsrfToken(data.csrf);
                        }

                        if (!response.ok || !data || !data.url) {
                            throw new Error(
                                (data && data.message) || 'Gagal membuat link reset.'
                            );
                        }

                        return data;
                    });
                })
                .then(function (data) {
                    document.getElementById('fUserResetConfirm').hidden = true;
                    document.getElementById('fUserResetResult').hidden = false;
                    document.getElementById('fUserResetUrl').value = data.url;
                    document.getElementById('fUserResetExpires').textContent =
                        'Berlaku sampai ' + data.expires_at + '.';
                    document.getElementById('fUserResetFeedback').hidden = true;

                    if (submitBtn) {
                        submitBtn.hidden = true;
                    }
                })
                .catch(function (error) {
                    if (errorBox) {
                        errorBox.textContent = error.message;
                        errorBox.hidden = false;
                    }

                    if (submitBtn) {
                        submitBtn.disabled = false;
                    }
                });
        });
    }

    var resetCopyBtn = document.getElementById('fUserResetCopy');

    if (resetCopyBtn) {
        resetCopyBtn.addEventListener('click', function () {
            var input = document.getElementById('fUserResetUrl');

            copyToClipboard(
                input ? input.value : '',
                document.getElementById('fUserResetFeedback'),
                resetCopyBtn
            );
        });
    }
</script>
<?= $this->endSection() ?>
