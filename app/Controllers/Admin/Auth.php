<?php

namespace App\Controllers\Admin;

use App\Libraries\AttemptLimiter;
use CodeIgniter\Controller;

class Auth extends Controller
{
    protected $helpers = ['url', 'form', 'admin'];

    public function loginForm()
    {
        if (session()->get('admin_logged_in')) {
            return redirect()->to(base_url('admin'));
        }
        return view('admin/login', ['title' => 'Administration']);
    }

    public function login()
    {
        $email    = trim((string) $this->request->getPost('email'));
        $password = (string) $this->request->getPost('password');

        $adminEmail    = (string) env('admin.email', '');
        $adminPassword = (string) env('admin.password', '');

        $attemptKey = $email . '|' . $this->request->getIPAddress();
        if (! AttemptLimiter::allow('admin-login', $attemptKey)) {
            return redirect()->to(base_url('admin/login'))->with('error', 'Trop de tentatives. Réessayez dans quelques minutes.');
        }

        if ($adminEmail !== '' && $adminPassword !== ''
            && hash_equals($adminEmail, $email) && hash_equals($adminPassword, $password)) {
            AttemptLimiter::clear('admin-login', $attemptKey);
            session()->regenerate(true);
            session()->set([
                'admin_logged_in' => true,
                'admin_email'     => $email,
            ]);
            return redirect()->to(base_url('admin'));
        }

        return redirect()->back()->with('error', 'Identifiants incorrects')->withInput();
    }

    public function logout()
    {
        session()->remove(['admin_logged_in', 'admin_email']);
        return redirect()->to(base_url('admin/login'));
    }
}
