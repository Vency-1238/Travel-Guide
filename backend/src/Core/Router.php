<?php
namespace Core;

class Router {
    private $routes = [];
    private $request;

    public function __construct(Request $request) {
        $this->request = $request;
    }

    public function get($path, $handler) {
        $this->addRoute('GET', $path, $handler);
    }

    public function post($path, $handler) {
        $this->addRoute('POST', $path, $handler);
    }

    public function put($path, $handler) {
        $this->addRoute('PUT', $path, $handler);
    }

    public function delete($path, $handler) {
        $this->addRoute('DELETE', $path, $handler);
    }

    private function addRoute($method, $path, $handler) {
        $pattern = $this->convertToPattern($path);
        $this->routes[] = [
            'method' => $method,
            'path' => $path,
            'pattern' => $pattern,
            'handler' => $handler
        ];
    }

    private function convertToPattern($path) {
        // Convert {id} to regex pattern
        $pattern = preg_replace('/\{([a-zA-Z_][a-zA-Z0-9_]*)\}/', '(?P<$1>[^/]+)', $path);
        return '#^' . $pattern . '$#';
    }

    public function dispatch() {
        $method = $this->request->getMethod();
        $uri = $this->request->getUri();

        // Handle OPTIONS for CORS
        if ($method === 'OPTIONS') {
            Response::success(null, 'OK', 200);
        }

        foreach ($this->routes as $route) {
            if ($route['method'] === $method && preg_match($route['pattern'], $uri, $matches)) {
                // Extract route parameters
                $params = array_filter($matches, 'is_string', ARRAY_FILTER_USE_KEY);
                
                // Call handler
                $handler = $route['handler'];
                
                if (is_callable($handler)) {
                    return call_user_func_array($handler, [$this->request, $params]);
                }
                
                if (is_array($handler)) {
                    [$controller, $method] = $handler;
                    $controllerInstance = new $controller();
                    return call_user_func_array([$controllerInstance, $method], [$this->request, $params]);
                }
            }
        }

        Response::notFound('Endpoint not found');
    }
}
