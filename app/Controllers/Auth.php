<?php

namespace App\Controllers;

use App\Models\UserModel;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;
use CodeIgniter\Controller;

class Auth extends Controller
{
    private $key = "YOUR_SECRET_KEY"; // change this

    public function register()
    {
        return view('auth/register');
    }

    public function store()
    {
        $userModel = new UserModel();
        $data = [
            'name'     => $this->request->getPost('name'),
            'email'    => $this->request->getPost('email'),
            'password' => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
        ];
        $userModel->save($data);

        return redirect()->to('/login')->with('success', 'User registered successfully.');
    }

    public function login()
    {
        return view('auth/login');
    }

    public function check()
    {
        $userModel = new UserModel();
        $email = $this->request->getPost('email');
        $password = $this->request->getPost('password');

        $user = $userModel->where('email', $email)->first();

        if ($user && password_verify($password, $user['password'])) {
            $payload = [
                'iss' => "ci4-jwt",
                'sub' => $user['id'],
                'iat' => time(),
                'exp' => time() + 3600 // 1 hour
            ];
            $jwt = JWT::encode($payload, $this->key, 'HS256');

            session()->set('jwt', $jwt);

            return redirect()->to('/dashboard');
        }

        return redirect()->back()->with('error', 'Invalid credentials.');
    }

    public function dashboard()
    {
        $userId = $this->request->userId ?? null;
        return view('auth/dashboard', ['userId' => $userId]);
    }

    public function logout()
    {
        session()->remove('jwt'); // remove token
        session()->destroy();     // clear all session data
        return redirect()->to('/login')->with('success', 'You have been logged out.');
    }
}
