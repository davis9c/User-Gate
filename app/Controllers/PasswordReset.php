<?php

namespace App\Controllers;

use App\Models\User;
use App\Models\UserCredential;
use CodeIgniter\Exceptions\PageNotFoundException;

class PasswordReset extends BaseController
{
    public function show($token)
    {
        if ($this->findUser($token) === null) {
            throw PageNotFoundException::forPageNotFound('Link reset tidak valid atau sudah kedaluwarsa.');
        }

        return view('password_reset/form', [
            'title'  => 'Reset Password',
            'token'  => $token,
            'errors' => session()->getFlashdata('errors') ?? [],
        ]);
    }

    public function submit($token)
    {
        $user = $this->findUser($token);

        if ($user === null) {
            throw PageNotFoundException::forPageNotFound('Link reset tidak valid atau sudah kedaluwarsa.');
        }

        $rules = [
            'password'              => 'required|min_length[8]',
            'password_confirmation' => 'required|matches[password]',
        ];

        if (! $this->validate($rules)) {
            return redirect()
                ->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $credential = (new UserCredential())
            ->where('user_id', $user['id'])
            ->first();

        if ($credential === null) {
            return redirect()
                ->back()
                ->with('error', 'Credential user tidak ditemukan.');
        }

        $db = db_connect();

        $db->transStart();

        $db->table('users')
            ->where('id', $user['id'])
            ->where('password_reset_token', $token)
            ->update([
                // Sekali pakai: link langsung mati setelah password diganti.
                'password_reset_token'      => null,
                'password_reset_expires_at' => null,
                'updated_at'                => date('Y-m-d H:i:s'),
            ]);

        if ($db->affectedRows() !== 1) {
            $db->transRollback();

            throw PageNotFoundException::forPageNotFound('Link reset tidak valid atau sudah kedaluwarsa.');
        }

        (new UserCredential())->update($credential['id'], [
            'password_hash' => password_hash(
                $this->request->getPost('password'),
                PASSWORD_DEFAULT
            ),
        ]);

        $db->transComplete();

        if ($db->transStatus() === false) {
            return redirect()
                ->back()
                ->with('error', 'Gagal menyimpan password. Silakan coba lagi.');
        }

        return redirect()
            ->to('/login')
            ->with('success', 'Password berhasil diubah. Silakan login.');
    }

    private function findUser($token): ?array
    {
        if (! preg_match('/^[a-f0-9]{64}$/', (string) $token)) {
            return null;
        }

        $user = (new User())
            ->where('password_reset_token', $token)
            ->first();

        if (
            $user === null
            || empty($user['password_reset_expires_at'])
            || strtotime($user['password_reset_expires_at']) <= time()
        ) {
            return null;
        }

        return $user;
    }
}
