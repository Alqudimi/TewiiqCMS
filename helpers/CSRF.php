<?php

class CSRF 
{
    /**
     * Generate a CSRF token and store it in the session
     * 
     * @return string
     */
    public static function generateToken() 
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        
        return $_SESSION['csrf_token'];
    }
    
    /**
     * Verify the provided CSRF token against the session token
     * 
     * @param string $token
     * @return bool
     */
    public static function verifyToken($token) 
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        
        if (!isset($_SESSION['csrf_token']) || empty($token)) {
            return false;
        }
        
        return hash_equals($_SESSION['csrf_token'], $token);
    }
    
    /**
     * Generate a hidden input field for CSRF token
     * 
     * @return string
     */
    public static function input() 
    {
        $token = self::generateToken();
        return '<input type="hidden" name="csrf_token" value="' . $token . '">';
    }
}
