<?php

namespace App\Controllers\Api;

use App\Exceptions\UserException;
use App\Services\UserService;

class Users extends ApiController
{
    protected UserService $userService;

    public function initController(
        \CodeIgniter\HTTP\RequestInterface $request,
        \CodeIgniter\HTTP\ResponseInterface $response,
        \Psr\Log\LoggerInterface $logger
    ) {
        parent::initController(
            $request,
            $response,
            $logger
        );

        $this->userService = new UserService();
    }

    public function index()
    {
        $permissionError = $this->requirePermission('user.read');

        if ($permissionError !== null) {
            return $permissionError;
        }

        $search = trim(
            $this->request->getGet('search') ?? ''
        );

        $page = max(
            1,
            (int) ($this->request->getGet('page') ?? 1)
        );

        $perPage = (int) (
            $this->request->getGet('per_page') ?? 20
        );

        $result = $this->userService->getList(
            $search,
            $page,
            $perPage
        );

        return $this->apiResponse->success(
            $this->response,
            $result['data'],
            'Users retrieved successfully.',
            200,
            $result['meta']
        );
    }

    public function create()
    {
        $permissionError = $this->requirePermission('user.create');

        if ($permissionError !== null) {
            return $permissionError;
        }

        $data = $this->request->getJSON(true);

        $rules = [
            'username'  => 'required|min_length[3]|max_length[100]|alpha_numeric',
            'email'     => 'required|valid_email|max_length[255]',
            'full_name' => 'required|min_length[3]|max_length[150]',
            'password'  => 'required|min_length[8]',
        ];

        if (!$this->validateData($data, $rules)) {
            return $this->apiResponse->error(
                $this->response,
                'Validation failed.',
                422,
                $this->validator->getErrors()
            );
        }

        try {
            $user = $this->userService->create($data);

            return $this->apiResponse->success(
                $this->response,
                $user,
                'User created successfully.',
                201
            );
        } catch (UserException $e) {
            return $this->errorResponse($e);
        }
    }

    public function show($id)
    {
        $permissionError = $this->requirePermission('user.read');

        if ($permissionError !== null) {
            return $permissionError;
        }

        $user = $this->userService->findById($id);

        // lanjut kode yang sudah ada...

        if (!$user) {
            return $this->apiResponse->error(
                $this->response,
                'User not found.',
                404
            );
        }

        return $this->apiResponse->success(
            $this->response,
            $user,
            'User retrieved successfully.'
        );
    }

    public function update($id)
    {
        $permissionError = $this->requirePermission('user.update');

        if ($permissionError !== null) {
            return $permissionError;
        }

        $data = $this->request->getJSON(true);

        // lanjut kode yang sudah ada...

        $rules = [
            'username'  => 'required|min_length[3]|max_length[100]|alpha_numeric',
            'email'     => 'required|valid_email|max_length[255]',
            'full_name' => 'required|min_length[3]|max_length[150]',
            'status'    => 'required|in_list[ACTIVE,INACTIVE]',
        ];

        if (!$this->validateData($data, $rules)) {
            return $this->apiResponse->error(
                $this->response,
                'Validation failed.',
                422,
                $this->validator->getErrors()
            );
        }

        try {
            $user = $this->userService->update(
                $id,
                $data
            );

            return $this->apiResponse->success(
                $this->response,
                $user,
                'User updated successfully.'
            );
        } catch (UserException $e) {
            return $this->errorResponse($e);
        }
    }

    public function delete($id)
    {
        $permissionError = $this->requirePermission('user.delete');

        if ($permissionError !== null) {
            return $permissionError;
        }

        try {
            $user = $this->userService->delete($id);

            // lanjut kode yang sudah ada...

            return $this->apiResponse->success(
                $this->response,
                $user,
                'User deleted successfully.'
            );
        } catch (UserException $e) {
            return $this->errorResponse($e);
        }
    }

    /**
     * Buat link registrasi akun baru dari app local.
     * User pending INACTIVE dibuat sekarang; user melengkapi data via link.
     */
    public function registrationLink()
    {
        $permissionError = $this->requirePermission('user.create.link');

        if ($permissionError !== null) {
            return $permissionError;
        }

        $db          = db_connect();
        $now         = date('Y-m-d H:i:s');
        $code        = bin2hex(random_bytes(8));
        $userId      = $this->generateUuid();
        $placeholder = 'pending_' . substr($code, 0, 8);
        $expiresAt   = date('Y-m-d H:i:s', strtotime('+7 days'));

        $db->transStart();

        $db->table('users')->insert([
            'id'         => $userId,
            'username'   => $placeholder,
            'email'      => $placeholder . '@invalid.local',
            'full_name'  => 'Pending User',
            'status'     => 'INACTIVE',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        $db->table('user_registration_links')->insert([
            'id'         => $this->generateUuid(),
            'code'       => $code,
            'user_id'    => $userId,
            'email'      => '',
            'full_name'  => '',
            'status'     => 'ACTIVE',
            'link_type'  => 'REGISTRATION',
            'expires_at' => $expiresAt,
            'created_at' => $now,
        ]);

        $db->transComplete();

        if ($db->transStatus() === false) {
            return $this->apiResponse->error(
                $this->response,
                'Failed to create registration link.',
                500
            );
        }

        return $this->apiResponse->success(
            $this->response,
            [
                'code'       => $code,
                'url'        => base_url('register-link/accept') . '?code=' . $code,
                'link_type'  => 'REGISTRATION',
                'status'     => 'ACTIVE',
                'expires_at' => $expiresAt,
                'user_id'    => $userId,
            ],
            'Registration link created successfully.',
            201
        );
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
