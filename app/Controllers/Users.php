<?php

namespace App\Controllers;

use App\Models\UserModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class Users extends BaseController
{
    private function actor(): ?array
    {
        $id = (int) session()->get('user_id');
        $user = $id > 0 ? (new UserModel())->find($id) : null;
        return $user && (int) ($user['is_active'] ?? 0) === 1 && strcasecmp($user['role'] ?? '', 'Admin') === 0 ? $user : null;
    }

    private function isPrimaryAdmin(): bool
    {
        return (int) ($this->actor()['is_primary_admin'] ?? 0) === 1;
    }

    private function verifyAdminPassword(string $password): bool
    {
        $actor = $this->actor();
        return $actor !== null && $password !== '' && password_verify($password, $actor['password'] ?? '');
    }

    private function canManageAccount(array $target): bool
    {
        return strcasecmp($target['role'] ?? '', 'Admin') !== 0 || $this->isPrimaryAdmin();
    }

    private function denied(string $message)
    {
        return redirect()->back()->withInput()->with('errors', ['authorization' => $message]);
    }

    public function index()
    {
        $users = (new UserModel())
            ->where('is_active', 1)
            ->orderBy("
                CASE
                    WHEN role = 'Admin' THEN 1
                    WHEN role = 'Manager' THEN 2
                    WHEN role = 'Cashier' THEN 3
                    ELSE 4
                END
            ", '', false)
            ->orderBy('id', 'ASC')
            ->findAll();

        return view('users', ['users' => $users]);
    }

    public function new()
    {
        return view('users/new', ['isPrimaryAdmin' => $this->isPrimaryAdmin()]);
    }

    public function create()
    {
        $rules = [
            'username' => 'required|max_length[50]|is_unique[users.username]',
            'full_name' => 'required|max_length[100]',
            'password' => 'required|min_length[12]',
            'role' => 'required|in_list[Cashier,Manager,Admin]',
            'avatar' => 'max_size[avatar,2048]|is_image[avatar]|mime_in[avatar,image/jpeg,image/png]',
        ];
        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        if ((string) $this->request->getPost('password') !== (string) $this->request->getPost('password_confirm')) {
            return $this->denied('Password confirmation does not match.');
        }

        $role = (string) $this->request->getPost('role');
        if ($role === 'Admin' && !$this->isPrimaryAdmin()) {
            return $this->denied('Only the Primary Admin can create administrator accounts.');
        }
        if ($role === 'Admin' && !$this->verifyAdminPassword((string) $this->request->getPost('admin_password'))) {
            return $this->denied('Current administrator password is required and must be correct.');
        }

        $data = [
            'username' => $this->request->getPost('username'),
            'full_name' => $this->request->getPost('full_name'),
            'role' => $role,
            'password' => password_hash((string) $this->request->getPost('password'), PASSWORD_DEFAULT),
            'is_active' => 1,
            'is_primary_admin' => 0,
            'created_at' => date('Y-m-d H:i:s'),
        ];

        $avatarPath = null;
        try {
            $data = $this->processAvatar($data, $avatarPath);
        } catch (\Throwable $e) {
            log_message('error', 'Avatar processing failed: ' . $e->getMessage());
            return $this->denied('Unable to process avatar image.');
        }

        $db = db_connect();
        try {
            // Serialize admin creation against other admin creations using a locked row.
            $db->transBegin();
            if ($role === 'Admin') {
                $lock = $db->query('SELECT id FROM users WHERE is_primary_admin = 1 AND is_active = 1 FOR UPDATE')->getResultArray();
                if (count($lock) !== 1) {
                    throw new \RuntimeException('Primary administrator configuration must be checked.');
                }
                $count = (new UserModel())->where('role', 'Admin')->where('is_active', 1)->countAllResults();
                if ($count >= 3) {
                    throw new \RuntimeException('Maximum of three active administrators reached.');
                }
            }
            if ((new UserModel())->insert($data) === false || $db->transStatus() === false) {
                throw new \RuntimeException('Unable to create account.');
            }
            $db->transCommit();
        } catch (\Throwable $e) {
            $db->transRollback();
            if ($avatarPath && is_file($avatarPath)) {
                unlink($avatarPath);
            }
            log_message('error', 'Account creation failed: ' . $e->getMessage());
            return $this->denied($e->getMessage() === 'Maximum of three active administrators reached.' ? $e->getMessage() : 'Unable to create account. Check administrator configuration and try again.');
        }
        return redirect()->to(site_url('users'))->with('success', 'Account added successfully!');
    }

    public function edit($id)
    {
        $user = (new UserModel())->find($id);
        if (!$user) {
            throw PageNotFoundException::forPageNotFound();
        }
        if (!$this->canManageAccount($user)) {
            return $this->denied('Only the Primary Admin can edit administrator accounts.');
        }
        return view('users/edit', ['user' => $user, 'isPrimaryAdmin' => $this->isPrimaryAdmin()]);
    }

    public function update($id)
    {
        $model = new UserModel();
        $user = $model->find($id);
        if (!$user) {
            throw PageNotFoundException::forPageNotFound();
        }
        if (!$this->canManageAccount($user)) {
            return $this->denied('Only the Primary Admin can edit administrator accounts.');
        }
        $rules = [
            'username' => "required|max_length[50]|is_unique[users.username,id,{$id}]",
            'full_name' => 'required|max_length[100]',
            'password' => 'permit_empty|min_length[12]',
            'avatar' => 'max_size[avatar,2048]|is_image[avatar]|mime_in[avatar,image/jpeg,image/png]',
        ];
        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }
        $newPassword = (string) $this->request->getPost('password');
        $adminPassword = (string) $this->request->getPost('admin_password');
        // Editing another admin, or changing any password, requires reauthentication.
        if (($newPassword !== '' || strcasecmp($user['role'] ?? '', 'Admin') === 0)
            && !$this->verifyAdminPassword($adminPassword)) {
            return $this->denied('Enter your current administrator password to authorize this change.');
        }
        $data = [
            'username' => $this->request->getPost('username'),
            'full_name' => $this->request->getPost('full_name'),
        ];
        if ($newPassword !== '') {
            if ($newPassword !== (string) $this->request->getPost('password_confirm')) {
                return $this->denied('New password confirmation does not match.');
            }
            $data['password'] = password_hash($newPassword, PASSWORD_DEFAULT);
        }
        $avatarPath = null;
        try {
            $data = $this->processAvatar($data, $avatarPath);
            if ($model->update($id, $data) === false) {
                throw new \RuntimeException('Update failed.');
            }
        } catch (\Throwable $e) {
            if ($avatarPath && is_file($avatarPath)) {
                unlink($avatarPath);
            }
            log_message('error', 'Account update failed: ' . $e->getMessage());
            return $this->denied('Unable to update account.');
        }
        return redirect()->to(site_url('users'))->with('success', 'Account updated successfully!');
    }

    public function archive($id)
    {
        $model = new UserModel();
        $user = $model->find($id);
        if (!$user) {
            throw PageNotFoundException::forPageNotFound();
        }
        if ((int) session()->get('user_id') === (int) $id) {
            return $this->denied('You cannot archive your own account.');
        }
        if (strcasecmp($user['role'] ?? '', 'Admin') === 0) {
            return $this->denied('Administrator accounts cannot be archived through Staff Management.');
        }
        if (!$this->verifyAdminPassword((string) $this->request->getPost('admin_password'))) {
            return $this->denied('Enter your administrator password to archive an account.');
        }
        $model->update($id, ['is_active' => 0]);
        return redirect()->to(site_url('users'))->with('success', 'Staff account archived successfully!');
    }

    public function archived()
    {
        return view('users/archived', ['users' => (new UserModel())->where('is_active', 0)->findAll()]);
    }

    public function restore($id)
    {
        $model = new UserModel();
        $user = $model->find($id);
        if (!$user) {
            throw PageNotFoundException::forPageNotFound();
        }
        if (strcasecmp($user['role'] ?? '', 'Admin') === 0) {
            return $this->denied('Administrator restoration requires a separate controlled workflow.');
        }
        if (!$this->verifyAdminPassword((string) $this->request->getPost('admin_password'))) {
            return $this->denied('Enter your administrator password to restore an account.');
        }
        $model->update($id, ['is_active' => 1]);
        return redirect()->to(site_url('users/archived'))->with('success', 'Staff account restored successfully!');
    }

    private function processAvatar(array $data, ?string &$uploadedPath): array
    {
        $avatar = $this->request->getFile('avatar');
        if (!$avatar || !$avatar->isValid() || $avatar->hasMoved()) {
            return $data;
        }
        $folder = FCPATH . 'uploads/avatars/';
        if (!is_dir($folder) && !mkdir($folder, 0755, true)) {
            throw new \RuntimeException('Cannot create avatar folder.');
        }
        $name = $avatar->getRandomName();
        $avatar->move($folder, $name);
        $uploadedPath = $folder . $name;
        service('image')->withFile($uploadedPath)->fit(200, 200, 'center')->save($uploadedPath);
        $data['avatar'] = $name;
        return $data;
    }
}
