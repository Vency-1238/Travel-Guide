<?php
namespace Controllers;

use Core\Request;
use Core\Response;
use Core\JWT;
use Models\User;
use Models\Admin;

class AuthController {
    
    public function register(Request $request) {
        $name = $request->getBodyParam('name');
        $email = $request->getBodyParam('email');
        $password = $request->getBodyParam('password');
        
        // Validation
        $errors = [];
        
        if (empty($name)) {
            $errors['name'] = 'Name is required';
        }
        
        if (empty($email)) {
            $errors['email'] = 'Email is required';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Invalid email format';
        }
        
        if (empty($password)) {
            $errors['password'] = 'Password is required';
        } elseif (strlen($password) < 6) {
            $errors['password'] = 'Password must be at least 6 characters';
        }
        
        if (!empty($errors)) {
            Response::validationError($errors);
        }
        
        $userModel = new User();
        
        // Check if email already exists
        if ($userModel->emailExists($email)) {
            Response::error('Email already registered', 409);
        }
        
        // Create user
        $userId = $userModel->create($name, $email, $password);
        
        if ($userId) {
            $token = JWT::encode([
                'user_id' => $userId,
                'role' => 'user',
                'email' => $email
            ]);
            
            Response::success([
                'token' => $token,
                'user' => [
                    'id' => $userId,
                    'name' => $name,
                    'email' => $email,
                    'role' => 'user'
                ]
            ], 'Registration successful', 201);
        } else {
            Response::serverError('Failed to create user');
        }
    }
    
    public function login(Request $request) {
        $email = $request->getBodyParam('email');
        $password = $request->getBodyParam('password');
        $isAdmin = $request->getBodyParam('is_admin') ?? false;
        
        // Validation
        if (empty($email) || empty($password)) {
            Response::error('Email and password are required', 400);
        }
        
        if ($isAdmin) {
            // Admin login
            $adminModel = new Admin();
            $admin = $adminModel->findByUsername($email);
            
            if (!$admin || !$adminModel->verifyPassword($password, $admin['password'])) {
                Response::unauthorized('Invalid credentials');
            }
            
            $token = JWT::encode([
                'user_id' => $admin['id'],
                'role' => 'admin',
                'username' => $admin['username']
            ]);
            
            Response::success([
                'token' => $token,
                'user' => [
                    'id' => $admin['id'],
                    'username' => $admin['username'],
                    'role' => 'admin'
                ]
            ], 'Login successful');
        } else {
            // User login
            $userModel = new User();
            $user = $userModel->findByEmail($email);
            
            if (!$user || !$userModel->verifyPassword($password, $user['password'])) {
                Response::unauthorized('Invalid credentials');
            }
            
            $token = JWT::encode([
                'user_id' => $user['id'],
                'role' => 'user',
                'email' => $user['email']
            ]);
            
            Response::success([
                'token' => $token,
                'user' => [
                    'id' => $user['id'],
                    'name' => $user['name'],
                    'email' => $user['email'],
                    'role' => 'user'
                ]
            ], 'Login successful');
        }
    }
    
    public function me(Request $request) {
        $token = $request->getAuthToken();
        
        if (!$token) {
            Response::unauthorized('No token provided');
        }
        
        $payload = JWT::decode($token);
        
        if (!$payload) {
            Response::unauthorized('Invalid or expired token');
        }
        
        if ($payload['role'] === 'admin') {
            $adminModel = new Admin();
            $admin = $adminModel->findByUsername($payload['username']);
            
            Response::success([
                'id' => $admin['id'],
                'username' => $admin['username'],
                'role' => 'admin'
            ]);
        } else {
            $userModel = new User();
            $user = $userModel->findById($payload['user_id']);
            
            Response::success([
                'id' => $user['id'],
                'name' => $user['name'],
                'email' => $user['email'],
                'role' => 'user'
            ]);
        }
    }
}
