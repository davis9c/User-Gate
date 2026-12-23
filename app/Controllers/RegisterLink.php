<?php

namespace App\Controllers;

use App\Models\User;
use App\Models\UserCredential;
use CodeIgniter\Controller;

class RegisterLink extends Controller
{
    /**
     * User membuka link registrasi: tampilkan form (browser) atau JSON (AJAX).
     *
     * @return mixed
     */
    public function accept($code = null)
    {
        $code = $code ?? $this->request->getGet('code');
        $link = $this->findActiveLink($code);

        if (! is_array($link)) {
            // findActiveLink mengembalikan array info error
            return $link;
        }

        if ($this->request->isAJAX()) {
            return $this->response->setJSON([
                'status'  => true,
                'message' => 'Link valid.',
                'code'    => $link['code'],
                'formUrl' => base_url('register-link/accept/' . $link['code']),
            ]);
        }

        return view('register_link/index', [
            'title'  => 'Daftar Akun',
            'code'   => $link['code'],
            'errors' => [],
            'error'  => null,
        ]);
    }

    /**
     * Proses pendaftaran dari link.
     *
     * @return mixed
     */
    public function process($code = null)
    {
        $code = $code ?? $this->request->getGet('code') ?? $this->request->getPost('code');
        $link = $this->findActiveLink($code);

        if (! is_array($link)) {
            return $link;
        }

        $rules = [
            'full_name' => 'required|min_length[3]|max_length[150]',
            'username'  => 'required|min_length[3]|max_length[100]|alpha_numeric',
            'email'     => 'required|valid_email|max_length[255]',
            'password'  => 'required|min_length[8]',
            'password_confirmation' => 'required|matches[password]',
        ];

        if (! $this->validate($rules)) {
            $errors = $this->validator->getErrors();

            if ($this->request->isAJAX()) {
                return $this->response
                    ->setStatusCode(422)
                    ->setJSON([
                        'status'  => false,
                        'message' => 'Validasi gagal.',
                        'errors'  => $errors,
                    ]);
            }

            return view('register_link/index', [
                'title'  => 'Daftar Akun',
                'code'   => $link['code'],
                'errors' => $errors,
                'error'  => null,
            ]);
        }

        $username = trim($this->request->getPost('username'));
        $email    = trim($this->request->getPost('email'));
        $fullName = trim($this->request->getPost('full_name'));

        $userId    = $link['user_id'] ?? null;
        $userModel = new User();

        // Abaikan baris user milik link ini, karena datanya memang akan ditimpa.
        if ($userModel->where('username', $username)
            ->where('id !=', (string) $userId)
            ->first()) {
            return $this->fail($link, 'Username sudah digunakan.');
        }

        if ($userModel->where('email', $email)
            ->where('id !=', (string) $userId)
            ->first()) {
            return $this->fail($link, 'Email sudah digunakan.');
        }

        $db = db_connect();

        $db->transStart();

        if ($userId !== null && $userId !== '') {
            // User sudah dibuat saat link dibuat: lengkapi datanya dan aktifkan.
            $db->table('users')
                ->where('id', $userId)
                ->update([
                    'username'   => $username,
                    'email'      => $email,
                    'full_name'  => $fullName,
                    'status'     => 'ACTIVE',
                    'updated_at' => date('Y-m-d H:i:s'),
                ]);

            $db->table('user_credentials')->where('user_id', $userId)->delete();
        } else {
            // Link lama tanpa user terkait: buat baru seperti sebelumnya.
            $userId = $this->generateUuid();

            $db->table('users')->insert([
                'id'        => $userId,
                'username'  => $username,
                'email'     => $email,
                'full_name' => $fullName,
                'status'    => 'ACTIVE',
            ]);
        }

        $db->table('user_credentials')->insert([
            'user_id'       => $userId,
            'password_hash' => password_hash(
                $this->request->getPost('password'),
                PASSWORD_DEFAULT
            ),
        ]);

        $db->table('user_registration_links')
            ->where('code', $link['code'])
            ->update([
                'status'     => 'USED',
                'updated_at' => date('Y-m-d H:i:s'),
            ]);

        $db->transComplete();

        if ($db->transStatus() === false) {
            return $this->fail($link, 'Gagal menyimpan data.');
        }

        if ($this->request->isAJAX()) {
            return $this->response->setJSON([
                'status'  => true,
                'message' => 'Akun berhasil diaktifkan. Silakan login.',
                'userId'  => $userId,
            ]);
        }

        return redirect()
            ->to('/login')
            ->with('success', 'Akun berhasil diaktifkan. Silakan login.');
    }

    /**
     * Cari link ACTIVE yang belum expired.
     *
     * @return array|object
     */
    private function findActiveLink(?string $code)
    {
        if ($code === null || $code === '') {
            return $this->badLink('Kode link registrasi tidak valid.');
        }

        $db   = db_connect();
        $link = $db->table('user_registration_links')
            ->where('code', $code)
            ->get()
            ->getRowArray();

        if (! $link) {
            return $this->badLink('Link registrasi tidak valid.');
        }

        if ($link['status'] === 'USED') {
            return $this->badLink('Link registrasi sudah digunakan.');
        }

        if ($link['status'] === 'EXPIRED'
            || ($link['expires_at'] && strtotime($link['expires_at']) < time())) {
            if ($link['status'] !== 'EXPIRED') {
                $db->table('user_registration_links')
                    ->where('code', $code)
                    ->set('status', 'EXPIRED')
                    ->update();
            }

            return $this->badLink('Link registrasi sudah expired.');
        }

        return $link;
    }

    /**
     * Balas error link tidak valid (HTML sederhana atau JSON).
     */
    private function badLink(string $message)
    {
        if ($this->request->isAJAX()) {
            return $this->response
                ->setStatusCode(404)
                ->setJSON([
                    'status'  => false,
                    'message' => $message,
                ]);
        }

        return $this->response
            ->setStatusCode(404)
            ->setBody(view('register_link/index', [
                'title'  => 'Link Tidak Valid',
                'code'   => '',
                'errors' => [],
                'error'  => $message,
            ]));
    }

    /**
     * Kegagalan saat proses (username/email dipakai, dsb).
     */
    private function fail(array $link, string $message)
    {
        if ($this->request->isAJAX()) {
            return $this->response
                ->setStatusCode(422)
                ->setJSON([
                    'status'  => false,
                    'message' => $message,
                ]);
        }

        return view('register_link/index', [
            'title'  => 'Daftar Akun',
            'code'   => $link['code'],
            'errors' => [],
            'error'  => $message,
        ]);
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
