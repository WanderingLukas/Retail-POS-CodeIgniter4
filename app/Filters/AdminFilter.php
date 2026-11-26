<?php

namespace App\Filters;

use App\Models\UserModel;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\Filters\FilterInterface;

class AdminFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        // Verify the logged-in account
        $userId = session()->get('user_id');

        if (!$userId || !session()->get('isLoggedIn')) {
            return redirect()->to(site_url('login'))
                ->with('error', 'Please log in first.');
        }

        // Retrieve the current user from the database
        $userModel = new UserModel();
        $user = $userModel->find($userId);

        if (!$user || (int) ($user['is_active'] ?? 0) !== 1) {
            session()->destroy();

            return redirect()->to(site_url('login'));
        }

        // Allow administrators only
        if (strtolower(trim($user['role'] ?? '')) !== 'admin') {
            return redirect()->to(site_url('/'))
                ->with('error', 'Access denied. Administrators only.');
        }

        return null;
    }

    public function after(
        RequestInterface $request,
        ResponseInterface $response,
        $arguments = null
    ) {
        // No action required.
    }
}
