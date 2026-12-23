<?php

namespace App\Controllers;

use App\Libraries\DataTableServer;
use App\Models\ApiKey;
use App\Models\Application;

class ApiKeys extends BaseController
{
    public function index($applicationId)
    {
        $permission = $this->requireRolePermission('api_key.read');

        if ($permission !== null) {
            return $permission;
        }
        $applicationModel = new Application();

        $application = $applicationModel->find($applicationId);

        if (!$application) {
            return redirect()
                ->to('/dashboard/applications')
                ->with('error', 'Application tidak ditemukan.');
        }

        // Baris tabel diambil lewat endpoint server-side (lihat data()).
        return view('api_keys/index', [
            'title'       => 'API Keys',
            'application' => $application,
        ]);
    }

    /**
     * Endpoint server-side untuk tabel API Keys (selalu per application).
     */
    public function data($applicationId)
    {
        $permission = $this->requireRolePermission('api_key.read');

        if ($permission !== null) {
            return $permission;
        }

        $applicationModel = new Application();

        if (! $applicationModel->find($applicationId)) {
            return $this->response->setStatusCode(404)->setJSON([
                'draw'            => 0,
                'recordsTotal'    => 0,
                'recordsFiltered' => 0,
                'data'            => [],
                'error'           => 'Application tidak ditemukan.',
            ]);
        }

        $table = new DataTableServer($this->request, $this->response, new ApiKey(), [
            'columns'      => ['name', 'key_prefix', 'status', 'usage_count', 'rate_limit_per_minute', 'last_used_at'],
            'needed'       => ['id', 'usage_limit'],
            'searchable'   => [0, 1, 2, 5],
            'orderable'    => [0, 1, 2, 3, 4, 5],
            'defaultOrder' => [['column' => 'created_at', 'dir' => 'DESC']],
            'constraints'  => static function ($builder) use ($applicationId): void {
                $builder->where('application_id', $applicationId);
            },
            'map'          => static fn (array $row): array => [
                'name'                  => $row['name'],
                'key_prefix'            => $row['key_prefix'],
                'status'                => $row['status'],
                'usage_count'           => (int) ($row['usage_count'] ?? 0),
                'usage_limit'           => $row['usage_limit'] !== null ? (int) $row['usage_limit'] : null,
                'rate_limit_per_minute' => $row['rate_limit_per_minute'] !== null ? (int) $row['rate_limit_per_minute'] : null,
                'last_used_at'          => $row['last_used_at'] ?? '',
                'id'                    => $row['id'],
            ],
        ]);

        return $table->respond();
    }

    public function create($applicationId)
    {
        $permission = $this->requireRolePermission('api_key.create');

        if ($permission !== null) {
            return $permission;
        }
        $applicationModel = new Application();

        $application = $applicationModel->find($applicationId);

        if (!$application) {
            return redirect()
                ->to('/dashboard/applications')
                ->with('error', 'Application tidak ditemukan.');
        }

        return view('api_keys/create', [
            'title'       => 'Create API Key',
            'application' => $application,
        ]);
    }

    public function store($applicationId)
    {
        $permission = $this->requireRolePermission('api_key.create');

        if ($permission !== null) {
            return $permission;
        }
        $applicationModel = new Application();

        $application = $applicationModel->find($applicationId);

        if (!$application) {
            return redirect()
                ->to('/dashboard/applications')
                ->with('error', 'Application tidak ditemukan.');
        }

        $rules = [
            'name'                  => 'required|min_length[3]|max_length[150]',
            'usage_limit'           => 'permit_empty|is_natural_no_zero',
            'rate_limit_per_minute' => 'permit_empty|is_natural_no_zero',
        ];

        if (!$this->validate($rules)) {
            $errors = $this->validator->getErrors();

            if ($this->request->isAJAX()) {
                return $this->response
                    ->setStatusCode(422)
                    ->setBody(view('partials/forms/api_key', [
                        'application' => $application,
                        'errors'      => $errors,
                    ]));
            }

            return redirect()
                ->back()
                ->withInput()
                ->with('errors', $errors);
        }

        /*
         * API Key asli.
         *
         * Contoh:
         * ugk_live_xxxxxxxxxxxxxxxxxxxxxxxxx
         */
        $plainKey = 'ugk_live_' . bin2hex(random_bytes(32));

        $prefix = substr($plainKey, 0, 16);

        $name = trim($this->request->getPost('name'));
        $usageLimit = $this->limitValue($this->request->getPost('usage_limit'));
        $rateLimit = $this->limitValue($this->request->getPost('rate_limit_per_minute'));

        $model = new ApiKey();

        $model->insert([
            'id'                    => $this->generateUuid(),
            'application_id'        => $applicationId,
            'name'                  => $name,
            'key_hash'              => hash('sha256', $plainKey),
            'key_prefix'            => $prefix,
            'status'                => 'ACTIVE',
            'usage_limit'           => $usageLimit,
            'rate_limit_per_minute' => $rateLimit,
        ]);

        /*
         * Diminta dari modal: balas JSON supaya JavaScript bisa membuka
         * modal "API Key tersimpan".
         *
         * Halaman penuh show_key.php tidak boleh dipakai di sini — requestnya
         * AJAX, jadi submitModalForm() akan membuang respons itu (kecuali 422)
         * dan reload halaman. Akibatnya key-nya tidak pernah terlihat padahal
         * hanya hash-nya yang tersimpan, jadi key aslinya hilang selamanya.
         *
         * csrfToken ikut dikirim karena Security::$regenerate = true: setiap
         * POST memutar token, dan halaman tidak di-reload pada jalur ini, jadi
         * form lain di halaman (toggle, permissions) akan memegang token lama.
         */
        if ($this->request->isAJAX()) {
            return $this->response
                ->setStatusCode(201)
                ->setJSON([
                    'apiKey'    => $plainKey,
                    'name'      => $name,
                    'keyPrefix' => $prefix,
                    'csrfToken' => csrf_hash(),
                ]);
        }

        return view('api_keys/show_key', [
            'title'       => 'API Key Created',
            'application' => $application,
            'apiKey'      => $plainKey,
        ]);
    }

    public function toggle($id)
    {
        $permission = $this->requireRolePermission('api_key.update');

        if ($permission !== null) {
            return $permission;
        }
        $model = new ApiKey();

        $apiKey = $model->find($id);

        if (!$apiKey) {
            return redirect()
                ->back()
                ->with('error', 'API Key tidak ditemukan.');
        }

        $newStatus = $apiKey['status'] === 'ACTIVE'
            ? 'INACTIVE'
            : 'ACTIVE';

        $model->update($id, [
            'status' => $newStatus,
        ]);

        return redirect()
            ->back()
            ->with('success', 'Status API Key berhasil diperbarui.');
    }

    public function updateLimits($id)
    {
        $permission = $this->requireRolePermission('api_key.update');

        if ($permission !== null) {
            return $permission;
        }

        $model = new ApiKey();
        $apiKey = $model->find($id);

        if (!$apiKey) {
            return redirect()->back()->with('error', 'API Key tidak ditemukan.');
        }

        $rules = [
            'usage_limit'           => 'permit_empty|is_natural_no_zero',
            'rate_limit_per_minute' => 'permit_empty|is_natural_no_zero',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $model->update($id, [
            'usage_limit'           => $this->limitValue($this->request->getPost('usage_limit')),
            'rate_limit_per_minute' => $this->limitValue($this->request->getPost('rate_limit_per_minute')),
        ]);

        return redirect()->back()->with('success', 'Limit API Key berhasil diperbarui.');
    }

    private function limitValue($value): ?int
    {
        $value = is_string($value) ? trim($value) : $value;
        if ($value === '' || $value === null) {
            return null;
        }

        return (int) $value;
    }

    private function generateUuid(): string
    {
        return sprintf(
            '%04x%04x-%04x-%04x-%04x-%04x%04x%04x',
            random_int(0, 0xffff),
            random_int(0, 0xffff),
            random_int(0, 0xffff),
            random_int(0, 0x0fff) | 0x4000,
            random_int(0, 0x3fff) | 0x8000,
            random_int(0, 0xffff),
            random_int(0, 0xffff),
            random_int(0, 0xffff)
        );
    }
}
