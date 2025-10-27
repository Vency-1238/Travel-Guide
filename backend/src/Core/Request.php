<?php
namespace Core;

class Request {
    private $method;
    private $uri;
    private $params;
    private $body;
    private $headers;

    public function __construct() {
        $this->method = $_SERVER['REQUEST_METHOD'];
        $this->uri = $this->parseUri();
        $this->params = $_GET;
        $this->body = $this->parseBody();
        $this->headers = $this->parseHeaders();
    }

    private function parseUri() {
        $uri = $_SERVER['REQUEST_URI'];
        
        // Remove query string
        if (false !== $pos = strpos($uri, '?')) {
            $uri = substr($uri, 0, $pos);
        }
        
        // Normalize by removing base folder (e.g. /travel-guide) and /backend/public
        $uri = preg_replace('#^/travel-guide#i', '', $uri);
        $uri = str_replace('/backend/public', '', $uri);
        
        return rtrim($uri, '/');
    }

    private function parseBody() {
        if ($this->method === 'POST' || $this->method === 'PUT' || $this->method === 'PATCH') {
            $contentType = $_SERVER['CONTENT_TYPE'] ?? '';
            
            if (strpos($contentType, 'application/json') !== false) {
                return json_decode(file_get_contents('php://input'), true) ?? [];
            }
            
            if (strpos($contentType, 'multipart/form-data') !== false) {
                return array_merge($_POST, $_FILES);
            }
            
            return $_POST;
        }
        
        return [];
    }

    private function parseHeaders() {
        $headers = [];
        foreach ($_SERVER as $key => $value) {
            if (substr($key, 0, 5) === 'HTTP_') {
                $header = str_replace(' ', '-', ucwords(str_replace('_', ' ', strtolower(substr($key, 5)))));
                $headers[$header] = $value;
            }
        }
        return $headers;
    }

    public function getMethod() {
        return $this->method;
    }

    public function getUri() {
        return $this->uri;
    }

    public function getParams() {
        return $this->params;
    }

    public function getParam($key, $default = null) {
        return $this->params[$key] ?? $default;
    }

    public function getBody() {
        return $this->body;
    }

    public function getBodyParam($key, $default = null) {
        return $this->body[$key] ?? $default;
    }

    public function getHeader($key, $default = null) {
        return $this->headers[$key] ?? $default;
    }

    public function getAuthToken() {
        $authHeader = $this->getHeader('Authorization');
        if ($authHeader && preg_match('/Bearer\s+(.*)$/i', $authHeader, $matches)) {
            return $matches[1];
        }
        return null;
    }
}
