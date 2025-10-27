<?php
namespace Core;

class AuthMiddleware {
    
    public static function authenticate(Request $request) {
        $token = $request->getAuthToken();
        
        if (!$token) {
            Response::unauthorized('No token provided');
        }
        
        $payload = JWT::decode($token);
        
        if (!$payload) {
            Response::unauthorized('Invalid or expired token');
        }
        
        return $payload;
    }
    
    public static function requireAdmin(Request $request) {
        $payload = self::authenticate($request);
        
        if (!isset($payload['role']) || $payload['role'] !== 'admin') {
            Response::forbidden('Admin access required');
        }
        
        return $payload;
    }
    
    public static function requireUser(Request $request) {
        $payload = self::authenticate($request);
        
        if (!isset($payload['role']) || $payload['role'] !== 'user') {
            Response::forbidden('User access required');
        }
        
        return $payload;
    }
}
