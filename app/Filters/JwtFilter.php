<?php

namespace App\Filters;

use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\Filters\FilterInterface;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;

class JwtFilter implements FilterInterface
{
    private $key = "YOUR_SECRET_KEY"; // same as in Auth controller

    public function before(RequestInterface $request, $arguments = null)
    {
        $session = session();
        $jwt = $session->get('jwt');

        if (!$jwt) {
            return redirect()->to('/login')->with('error', 'You must login first.');
        }

        try {
            $decoded = JWT::decode($jwt, new Key($this->key, 'HS256'));
            // ✅ Store user ID in request so controller can use it
            $request->userId = $decoded->sub;
        } catch (\Exception $e) {
            return redirect()->to('/login')->with('error', 'Session expired or invalid.');
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // nothing
    }
}
