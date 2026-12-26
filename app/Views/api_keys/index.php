<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-7">

    <div>
        <h1 class="h3 mb-1">API Keys</h1>

        <p class="fg-3 mb-0">
            <?= esc($application['name']) ?>
        </p>
    </div>

    <button
        type="button"
        class="btn btn-solid theme-primary"
        data-bs-toggle="dialog"
        data-bs-target="#modalApiKeyCreate">
        Create API Key
    </button>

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

    <div class="card-body">

        <!-- Baris tabel diisi lewat server-side (ApiKeys::data). -->
        <table id="tblApiKeys" class="table table-hover align-middle w-100">

            <thead>

                <tr>
                    <th>Name</th>
                    <th>Key</th>
                    <th>Status</th>
                    <th>Usage</th>
                    <th>Limit/Menit</th>
                    <th>Last Used</th>
                    <th>Action</th>
                </tr>

            </thead>

            <tbody></tbody>

        </table>

    </div>

</div>

<?= $this->endSection() ?>

<?= $this->section('modals') ?>
<dialog class="dialog" id="modalApiKeyCreate" aria-labelledby="modalApiKeyCreateLabel">


            <div class="dialog-header">
                <h5 class="dialog-title" id="modalApiKeyCreateLabel">Create API Key</h5>
                <button type="button" class="btn-close" data-bs-dismiss="dialog" aria-label="Close"></button>
            </div>

            <div style="max-height: 75vh; overflow-y: auto;" data-form-slot>
                <?= view('partials/forms/api_key', ['application' => $application, 'errors' => null]) ?>
            </div>

            <div class="dialog-footer">
                <button type="submit" form="fApiKeyCreate" class="btn btn-solid theme-primary" data-modal-submit>
                    Generate API Key
                </button>
                <button type="button" class="btn btn-outline theme-secondary" data-bs-dismiss="dialog">
                    Batal
                </button>
            </div>
</dialog>

<?php
/**
 * Satu modal konfirmasi untuk semua baris. Form-nya dirender sekali di
 * sini (termasuk csrf_field); JavaScript hanya mengisi action, nama key,
 * status sekarang, dan status tujuan.
 */
?>
<dialog class="dialog dialog-sm" id="modalToggleKey" aria-labelledby="modalToggleKeyLabel">


            <div class="dialog-header">
                <h5 class="dialog-title" id="modalToggleKeyLabel">Ubah Status API Key</h5>
                <button type="button" class="btn-close" data-bs-dismiss="dialog" aria-label="Close"></button>
            </div>

            <form method="post" id="fToggleKey">
                <?= csrf_field() ?>
                <div class="dialog-body">
                    <p class="mb-5">
                        Ubah status
                        <strong data-toggle-name></strong>
                        dari
                        <span class="badge theme-secondary" data-toggle-current></span>
                        menjadi
                        <span class="badge theme-success" data-toggle-next></span>?
                    </p>

                    <p class="fg-3 small mb-0" data-toggle-warning hidden>
                        API Key ini akan langsung tidak bisa dipakai.
                    </p>
                </div>
            </form>

            <div class="dialog-footer">
                <button type="submit" form="fToggleKey" class="btn btn-solid theme-warning">
                    Ya, Ubah Status
                </button>
                <button type="button" class="btn btn-outline theme-secondary" data-bs-dismiss="dialog">
                    Batal
                </button>
            </div>
</dialog>

<dialog class="dialog" id="modalKeyLimits" aria-labelledby="modalKeyLimitsLabel">
            <div class="dialog-header">
                <h5 class="dialog-title" id="modalKeyLimitsLabel">Atur Limit API Key</h5>
                <button type="button" class="btn-close" data-bs-dismiss="dialog" aria-label="Close"></button>
            </div>

            <form method="post" id="fKeyLimits">
                <?= csrf_field() ?>
                <div class="dialog-body">
                    <p class="small fg-3 mb-5">Kosongkan field untuk tanpa batas (selamanya).</p>
                    <div class="mb-5">
                        <label for="limitUsage" class="form-label">Total Limit</label>
                        <input type="number" min="1" step="1" class="form-control" id="limitUsage" name="usage_limit" placeholder="Kosong = tanpa batas">
                    </div>
                    <div class="mb-1">
                        <label for="limitRate" class="form-label">Limit per Menit</label>
                        <input type="number" min="1" step="1" class="form-control" id="limitRate" name="rate_limit_per_minute" placeholder="Kosong = tanpa batas">
                    </div>
                </div>
            </form>

            <div class="dialog-footer">
                <button type="submit" form="fKeyLimits" class="btn btn-solid theme-primary">Simpan Limit</button>
                <button type="button" class="btn btn-outline theme-secondary" data-bs-dismiss="dialog">Batal</button>
            </div>
</dialog>

<?php

/**
 * Satu modal permission untuk semua baris. Form-nya (daftar checkbox)
 * di-fetch dari ApiPermissions::index lalu disuntik ke [data-form-slot].
 * Tombol Save memakai atribut form="fApiPermissions" supaya submit-nya
 * tetap milik form yang disuntik, bukan form statis.
 */
?>
<dialog class="dialog dialog-lg" id="modalPermissions" aria-labelledby="modalPermissionsLabel">


            <div class="dialog-header">
                <h5 class="dialog-title" id="modalPermissionsLabel">API Permissions</h5>
                <button type="button" class="btn-close" data-bs-dismiss="dialog" aria-label="Close"></button>
            </div>

            <div style="max-height: 75vh; overflow-y: auto;" data-form-slot>
                <!-- Isi akan di-inject oleh JavaScript -->
            </div>

            <div class="dialog-footer">
                <button type="submit" form="fApiPermissions" class="btn btn-solid theme-primary" data-modal-submit>
                    Save Permissions
                </button>
                <button type="button" class="btn btn-outline theme-secondary" data-bs-dismiss="dialog">
                    Batal
                </button>
            </div>
</dialog>

<?php

/**
 * Modal hasil pembuatan API Key.
 *
 * Isinya diisi lewat JavaScript (input.value = ...) dari JSON yang dikirim
 * ApiKeys::store, bukan lewat esc() — key-nya disalin ke clipboard, bukan
 * ditampilkan sebagai HTML. Setelah modal ditutup, key dibersihkan dari DOM
 * supaya tidak tertinggal di DOM halaman.
 */
?>
<dialog class="dialog" id="modalApiKeyResult" aria-labelledby="modalApiKeyResultLabel">


            <div class="dialog-header">
                <h5 class="dialog-title" id="modalApiKeyResultLabel">API Key Created</h5>
                <button type="button" class="btn-close" data-bs-dismiss="dialog" aria-label="Close"></button>
            </div>

            <div class="dialog-body" style="max-height: 75vh; overflow-y: auto;">

                <div class="alert theme-warning mb-5">
                    <strong>Important!</strong>
                    API Key ini hanya ditampilkan sekali. Simpan dengan aman —
                    setelah modal ini ditutup, API Key asli tidak dapat
                    ditampilkan kembali.
                </div>

                <label for="resultApiKey" class="form-label">
                    API Key
                </label>

                <div class="input-group">
                    <input
                        type="text"
                        class="form-control font-monospace"
                        id="resultApiKey"
                        readonly
                        autocomplete="off"
                        spellcheck="false">

                    <button
                        type="button"
                        class="btn-outline theme-secondary input-group-btn"
                        id="resultApiKeyCopy">
                        Copy to Clipboard
                    </button>
                </div>

                <div id="resultApiKeyMessage" class="fg-success small mt-5" hidden>
                    API Key berhasil disalin.
                </div>

            </div>

            <div class="dialog-footer">
                <button type="button" class="btn btn-solid theme-primary" data-bs-dismiss="dialog">
                    Selesai
                </button>
            </div>
</dialog>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script type="module">
    import { Dialog } from 'https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/js/bootstrap.bundle.min.js';

    var keysBase = '<?= site_url('dashboard/applications') ?>';
    var toggleBase = '<?= site_url('dashboard/api-keys/toggle') ?>';
    var permsBase = '<?= site_url('dashboard/api-keys') ?>';

    var keysTable = initServerSideTable('#tblApiKeys', {
        ajax: '<?= site_url('dashboard/applications/' . $application['id'] . '/api-keys/data') ?>',
        columns: [
            {
                data: 'name',
                render: function (value) {
                    return '<strong>' + dtEscape(value) + '</strong>';
                }
            },
            {
                data: 'key_prefix',
                render: function (value) {
                    return '<code>' + dtEscape(value) + '...</code>';
                }
            },
            {
                data: 'status',
                render: function (value) {
                    return value === 'ACTIVE'
                        ? '<span class="badge theme-success">ACTIVE</span>'
                        : '<span class="badge theme-secondary">' + dtEscape(value) + '</span>';
                }
            },
            {
                data: 'usage_count',
                render: function (value, type, row) {
                    var limit = row.usage_limit === null ? '∞' : String(row.usage_limit);
                    return dtEscape(String(value)) + ' / ' + dtEscape(limit);
                }
            },
            {
                data: 'rate_limit_per_minute',
                render: function (value) {
                    return value === null ? '∞' : dtEscape(String(value));
                }
            },
            {
                data: 'last_used_at',
                render: function (value) {
                    return dtEscape(value === '' ? '-' : value);
                }
            },
            {
                data: 'id',
                orderable: false,
                searchable: false,
                exportable: false,
                render: function (value, type, row) {
                    var usageLimit = row.usage_limit === null ? '' : String(row.usage_limit);
                    var rateLimit = row.rate_limit_per_minute === null ? '' : String(row.rate_limit_per_minute);
                    return '<div class="d-flex gap-1 flex-wrap">' +
                        '<button type="button" class="btn btn-sm btn-outline theme-warning js-key-toggle"' +
                        ' data-bs-toggle="dialog" data-bs-target="#modalToggleKey"' +
                        ' data-id="' + dtEscape(value) + '"' +
                        ' data-name="' + dtEscape(row.name) + '"' +
                        ' data-status="' + dtEscape(row.status) + '"' +
                        ' data-action="' + toggleBase + '/' + encodeURIComponent(value) + '">Toggle Status</button>' +
                        '<button type="button" class="btn btn-sm btn-outline theme-secondary js-key-limits"' +
                        ' data-bs-toggle="dialog" data-bs-target="#modalKeyLimits"' +
                        ' data-id="' + dtEscape(value) + '"' +
                        ' data-name="' + dtEscape(row.name) + '"' +
                        ' data-usage-limit="' + dtEscape(usageLimit) + '"' +
                        ' data-rate-limit="' + dtEscape(rateLimit) + '"' +
                        ' data-action="' + permsBase + '/' + encodeURIComponent(value) + '/limits">Limits</button>' +
                        '<button type="button" class="btn btn-sm btn-outline theme-primary js-key-permissions"' +
                        ' data-bs-toggle="dialog" data-bs-target="#modalPermissions"' +
                        ' data-id="' + dtEscape(value) + '"' +
                        ' data-name="' + dtEscape(row.name) + '">Permissions</button>' +
                        '</div>';
                }
            }
        ]
    });

    var resultModalEl = document.getElementById('modalApiKeyResult');
    var resultInput = document.getElementById('resultApiKey');
    var resultMessage = document.getElementById('resultApiKeyMessage');
    var resultCopyBtn = document.getElementById('resultApiKeyCopy');

    var readApiKeyResult = function (data) {
        if (!data || typeof data !== 'object') {
            return {};
        }

        var payload = data.data && typeof data.data === 'object' ? data.data : data;

        return {
            apiKey: payload.apiKey || payload.api_key || payload.key,
            name: payload.name || data.name
        };
    };

    /**
     * Sukses create API Key.
     *
     * Hasilnya hanya ada sekali, jadi halaman tidak boleh di-reload — key-nya
     * tinggal di hash() di database. Token CSRF ikut disamakan karena
     * Security::$regenerate = true: setiap POST memutar token, sedangkan
     * halaman ini tidak di-reload, jadi form toggle / permissions di bawah
     * akan memegang token lama kalau tidak di-update di sini.
     */
    var showApiKeyResult = function (data, modal, form) {
        var keyResult = readApiKeyResult(data);

        // Form create dikosongkan supaya user bisa langsung membuat key
        // berikutnya tanpa mengetik ulang nama.
        if (form) {
            form.reset();
        }

        applyCsrfToken(data && data.csrfToken);

        resultInput.value = typeof keyResult.apiKey === 'string' ? keyResult.apiKey : '';
        resultCopyBtn.disabled = !resultInput.value;
        resultMessage.hidden = true;
        resultMessage.classList.remove('fg-danger');
        resultMessage.classList.add('fg-success');
        resultMessage.textContent = 'API Key berhasil disalin.';
        resultCopyBtn.textContent = 'Copy to Clipboard';

        // Nama key ikut ditampilkan supaya user bisa memastikan key mana
        // yang sedang disalin.
        resultModalEl.querySelector('.dialog-title').textContent = keyResult.name
            ? 'API Key Created - ' + keyResult.name
            : 'API Key Created';

        if (!resultInput.value) {
            resultMessage.classList.replace('fg-success', 'fg-danger');
            resultMessage.textContent = 'Server tidak mengirim API Key. Buat API Key baru dan simpan sebelum menutup modal.';
            resultMessage.hidden = false;
        }

        // Tutup modal create dulu: dua modal Bootstrap yang tumpang tindih
        // bikin focus dan scrollbars behaving aneh. Tunggu animasi hide
        // selesai sebelum membuka modal berikutnya — Bootstrap mengunci
        // overflow body per modal, jadi membuka yang kedua di tengah
        // transisi menyisakan scrollbar yang tidak kembali normal.
        var createModalEl = document.getElementById('modalApiKeyCreate');
        var createModal = Dialog.getInstance(createModalEl);
        var openResult = function () {
            Dialog.getOrCreateInstance(resultModalEl).show();
        };

        if (createModal) {
            Promise.resolve(createModal.hide()).then(openResult);

            return;
        }

        openResult();
    };

    initModalForm('#modalApiKeyCreate', { onSuccess: showApiKeyResult });
    initModalForm('#modalPermissions');

    resultCopyBtn.addEventListener('click', function () {
        copyToClipboard(resultInput.value, resultMessage, resultCopyBtn);
    });

    resultModalEl.addEventListener('hidden.bs.dialog', function () {
        // Jangan biarkan secret nyangkut di DOM setelah modal ditutup.
        resultInput.value = '';

        // Gambar ulang tabel supaya key baru langsung kelihatan, tanpa
        // reload — filter, pencarian, dan pagination tetap utuh.
        if (keysTable) {
            keysTable.draw();
        }
    });

    var toggleModal = document.getElementById('modalToggleKey');
    var toggleForm = document.getElementById('fToggleKey');

    // Delegasi: tombol aksi dirender ulang setiap draw.
    document.addEventListener('click', function (event) {
        var permsBtn = event.target.closest('.js-key-permissions');
        if (permsBtn) {
            var permsTitle = document.querySelector('#modalPermissions .dialog-title');
            if (permsTitle) permsTitle.textContent = 'API Permissions - ' + permsBtn.dataset.name;
            loadModalForm(permsBase + '/' + encodeURIComponent(permsBtn.dataset.id) + '/permissions', '#modalPermissions');
            return;
        }

        var limitsBtn = event.target.closest('.js-key-limits');
        if (limitsBtn) {
            var limitsModal = document.getElementById('modalKeyLimits');
            var limitsForm = document.getElementById('fKeyLimits');
            limitsForm.action = limitsBtn.dataset.action;
            limitsForm.reset();
            document.getElementById('limitUsage').value = limitsBtn.dataset.usageLimit || '';
            document.getElementById('limitRate').value = limitsBtn.dataset.rateLimit || '';
            limitsModal.querySelector('.dialog-title').textContent = 'Atur Limit - ' + limitsBtn.dataset.name;
            return;
        }

        var button = event.target.closest('.js-key-toggle');
        if (!button || !toggleModal) return;

        var isActive = button.dataset.status === 'ACTIVE';
        var next = isActive ? 'INACTIVE' : 'ACTIVE';
        toggleForm.action = button.dataset.action;
        toggleForm.reset();
        toggleModal.querySelector('[data-toggle-name]').textContent = button.dataset.name;
        toggleModal.querySelector('[data-toggle-current]').textContent = button.dataset.status;
        toggleModal.querySelector('[data-toggle-next]').textContent = next;
        toggleModal.querySelector('[data-toggle-warning]').hidden = !isActive;
    });
</script>
<?= $this->endSection() ?>
