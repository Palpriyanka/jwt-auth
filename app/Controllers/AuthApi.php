<?php

namespace App\Controllers;

use App\Models\UserModel;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;
use CodeIgniter\RESTful\ResourceController;

class AuthApi extends ResourceController
{
    private $key = "YOUR_SECRET_KEY"; // replace with env('JWT_SECRET')

    // ✅ Register
    public function register()
    {
        $userModel = new UserModel();
        $data = $this->request->getJSON(true);

        if (! isset($data['email'], $data['password'], $data['name'])) {
            return $this->fail('Missing fields', 400);
        }

        $data['password'] = password_hash($data['password'], PASSWORD_DEFAULT);
        $userModel->insert($data);

        return $this->respondCreated(['message' => 'User registered successfully']);
    }

    // ✅ Login
    public function login()
    {
        $userModel = new UserModel();
        $data = $this->request->getJSON(true);

        $user = $userModel->where('email', $data['email'])->first();

        if (! $user || ! password_verify($data['password'], $user['password'])) {
            return $this->fail('Invalid credentials', 401);
        }

        $payload = [
            'iss' => "ci4-jwt",
            'sub' => $user['id'],
            'iat' => time(),
            'exp' => time() + 3600, // 1 hour expiry
        ];

        $jwt = JWT::encode($payload, $this->key, 'HS256');

        return $this->respond([
            'message' => 'Login successful',
            'token'   => $jwt,
        ]);
    }

    // ✅ Example protected route
    public function profile()
    {
        $authHeader = $this->request->getHeaderLine("Authorization");

        if (! $authHeader) {
            return $this->fail('Missing Authorization Header', 401);
        }

        $token = null;
        if (preg_match('/Bearer\s(\S+)/', $authHeader, $matches)) {
            $token = $matches[1];
        }

        if (! $token) {
            return $this->fail('Token not found', 401);
        }

        try {
            $decoded = JWT::decode($token, new Key($this->key, 'HS256'));
            return $this->respond([
                'message' => 'Profile data',
                'userId'  => $decoded->sub,
            ]);
        } catch (\Exception $e) {
            return $this->fail('Invalid or expired token', 401);
        }
    }
}
