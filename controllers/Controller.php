<?php
/**
 * Base Controller Class
 * Provides common methods for all controllers
 */

require_once __DIR__ . '/../includes/config.php';

abstract class Controller {
    
    /**
     * Send JSON response
     */
    protected function json($data, $statusCode = 200) {
        http_response_code($statusCode);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($data, JSON_UNESCAPED_UNICODE);
        exit;
    }
    
    /**
     * Send success response
     */
    protected function success($data = null, $message = 'Success') {
        return $this->json([
            'success' => true,
            'message' => $message,
            'data' => $data
        ]);
    }
    
    /**
     * Send error response
     */
    protected function error($message = 'Error', $statusCode = 400) {
        return $this->json([
            'success' => false,
            'message' => $message
        ], $statusCode);
    }
    
    /**
     * Get request body as array (for POST/PUT)
     */
    protected function getInput() {
        $contentType = $_SERVER['CONTENT_TYPE'] ?? '';
        
        if (strpos($contentType, 'application/json') !== false) {
            $json = file_get_contents('php://input');
            return json_decode($json, true) ?? [];
        }
        
        return $_POST;
    }
    
    /**
     * Get query parameters
     */
    protected function getQuery($key = null, $default = null) {
        if ($key === null) {
            return $_GET;
        }
        return $_GET[$key] ?? $default;
    }
    
    /**
     * Validate required fields
     */
    protected function validate($data, $rules) {
        $errors = [];
        
        foreach ($rules as $field => $rule) {
            $fieldRules = explode('|', $rule);
            
            foreach ($fieldRules as $r) {
                if ($r === 'required' && empty($data[$field])) {
                    $errors[$field] = "Field {$field} is required";
                }
                
                if ($r === 'email' && !empty($data[$field]) && !filter_var($data[$field], FILTER_VALIDATE_EMAIL)) {
                    $errors[$field] = "Field {$field} must be a valid email";
                }
                
                if ($r === 'numeric' && !empty($data[$field]) && !is_numeric($data[$field])) {
                    $errors[$field] = "Field {$field} must be numeric";
                }
            }
        }
        
        return $errors;
    }
    
    /**
     * Verify CSRF token
     */
    protected function verifyCSRF() {
        $token = $_POST['_token'] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
        if (!verifyCSRFToken($token)) {
            $this->error('Invalid CSRF token', 403);
        }
    }
    
    /**
     * Check if request is AJAX
     */
    protected function isAjax() {
        return !empty($_SERVER['HTTP_X_REQUESTED_WITH']) && 
               strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';
    }
    
    /**
     * Get request method
     */
    protected function method() {
        return $_SERVER['REQUEST_METHOD'];
    }
}
