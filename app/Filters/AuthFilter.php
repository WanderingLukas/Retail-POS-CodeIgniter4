<?php

namespace App\Filters;

use App\Models\UserModel;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\Filters\FilterInterface;

class AuthFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        // Check if user is logged in
        if (!session()->get('isLoggedIn')) {
            return redirect()->to(site_url('login'))
                ->with('error', 'Please login first.');
        }

        // Get logged-in staff ID
        $userId = session()->get('user_id');

        if (!$userId) {
            session()->destroy();

            return redirect()->to(site_url('login'))
                ->with('error', 'Invalid session. Please log in again.');
        }

        // Verify the account still exists and is active
        $userModel = new UserModel();
        $user = $userModel->find($userId);

        if (!$user || (int) ($user['is_active'] ?? 0) !== 1) {
            session()->destroy();

            return redirect()->to(site_url('login'))
                ->with('error', 'Your account is inactive or unavailable.');
        }

        // Update session role from the database
        session()->set('role', $user['role']);

        // Allow access
        return null;
    }

    public function after(
        RequestInterface $request,
        ResponseInterface $response,
        $arguments = null
    ) {
        // No action required after request.
    }
}
