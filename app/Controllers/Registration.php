<?php

namespace App\Controllers;

use App\Models\User;
use App\Models\UserCredential;
use CodeIgniter\Exceptions\PageNotFoundException;

class Registration extends BaseController
{
    public function show($token)
    {
        if ($this->findUser($token) === null) {
            throw PageNotFoundException::forPageNotFound('Link tidak valid atau sudah digunakan.');
        }

        return view('registration/form', [
            'title'  => 'Daftar Akun',
            'token'  => $token,
            'errors' => session()->getFlashdata('errors') ?? [],
        ]);
    }

    public function submit($token)
    {
        $user = $this->findUser($token);

        if ($user === null) {
            throw PageNotFoundException::forPageNotFound('Link tidak valid atau sudah digunakan.');
        }

        $rules = [
            'full_name' => 'required|min_length[3]|max_length[150]',
            'username'  => 'required|min_length[3]|max_length[100]|alpha_numeric|is_unique[users.username]',
            'email'     => 'required|valid_email|max_length[255]|is_unique[users.email]',
            'password'  => 'required|min_length[8]',
            'password_confirmation' => 'required|matches[password]',
        ];

        if (! $this->validate($rules)) {
            return redirect()
                ->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $db = db_connect();

        $db->transStart();

        $db->table('users')
            ->where('id', $user['id'])
            ->where('registration_token', $token)
            ->update([
                'full_name'          => trim($this->request->getPost('full_name')),
                'username'           => trim($this->request->getPost('username')),
                'email'              => trim($this->request->getPost('email')),
                'status'             => 'ACTIVE',
                // Sekali pakai: link lama langsung mati setelah submit.
                'registration_token' => null,
                'updated_at'         => date('Y-m-d H:i:s'),
            ]);

        if ($db->affectedRows() !== 1) {
            $db->transRollback();

            throw PageNotFoundException::forPageNotFound('Link tidak valid atau sudah digunakan.');
        }

        (new UserCredential())->insert([
            'user_id'       => $user['id'],
            'password_hash' => password_hash(
                $this->request->getPost('password'),
                PASSWORD_DEFAULT
            ),
        ]);

        $db->transComplete();

        if ($db->transStatus() === false) {
            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Gagal menyimpan akun. Silakan coba lagi.');
        }

        return redirect()
            ->to('/login')
            ->with('success', 'Akun berhasil dibuat. Silakan login.');
    }

    private function findUser($token): ?array
    {
        if (! preg_match('/^[a-f0-9]{64}$/', (string) $token)) {
            return null;
        }

        return (new User())
            ->where('registration_token', $token)
            ->first();
    }
}
