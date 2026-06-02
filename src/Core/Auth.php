<?php

namespace Core;

class Auth
{
    const COOKIE_REMEMBER_ME = 'thoi_vu_remember_me';
    const REMEMBER_ME_DURATION = 30 * 24 * 60 * 60; // 30 days
    
    public function __construct()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        
        // Kiểm tra cookie remember me
        $this->checkRememberMeCookie();
    }

    public function login($userId, $username, $fullname, $email, $role, $avatar = null, $rememberMe = false, $forceChangePassword = false)
    {
        session_regenerate_id(true);
        $_SESSION['user_id'] = $userId;
        $_SESSION['username'] = $username;
        $_SESSION['fullname'] = $fullname;
        $_SESSION['email'] = $email;
        $_SESSION['user_role'] = $role;
        $_SESSION['avatar'] = $avatar;
        $_SESSION['force_change_password'] = $forceChangePassword ? 1 : 0;
        $_SESSION['login_time'] = time();
        
        // Set remember me cookie nếu được chọn
        if ($rememberMe) {
            $rememberToken = $this->generateRememberToken($userId);
            setcookie(
                self::COOKIE_REMEMBER_ME,
                $rememberToken,
                time() + self::REMEMBER_ME_DURATION,
                '/',
                '',
                isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
                true // httpOnly để bảo vệ khỏi XSS
            );
        }
    }

    public function logout()
    {
        // Xóa remember me cookie
        setcookie(self::COOKIE_REMEMBER_ME, '', time() - 3600, '/');
        session_destroy();
    }
    
    /**
     * Kiểm tra và khôi phục session từ remember me cookie
     */
    private function checkRememberMeCookie()
    {
        if (!$this->isLoggedIn() && isset($_COOKIE[self::COOKIE_REMEMBER_ME])) {
            $rememberToken = $_COOKIE[self::COOKIE_REMEMBER_ME];
            
            // Verify token và restore session
            // Format token: userId:hash
            if (strpos($rememberToken, ':') !== false) {
                list($userId, $hash) = explode(':', $rememberToken, 2);
                
                // Validate token (trong production nên lưu vào DB)
                if ($this->verifyRememberToken($userId, $hash)) {
                    // Khôi phục session từ database
                    // (implement nếu có DB support)
                }
            }
        }
    }
    
    /**
     * Tạo remember token
     */
    private function generateRememberToken($userId)
    {
        $hash = hash('sha256', $userId . uniqid() . time());
        return $userId . ':' . $hash;
    }
    
    /**
     * Verify remember token
     */
    private function verifyRememberToken($userId, $hash)
    {
        // Implement verification logic
        return !empty($userId) && !empty($hash);
    }

    public function isLoggedIn()
    {
        return isset($_SESSION['user_id']);
    }

    public function getUserId()
    {
        return $_SESSION['user_id'] ?? null;
    }

    public function getUsername()
    {
        return $_SESSION['username'] ?? null;
    }

    public function getFullname()
    {
        return $_SESSION['fullname'] ?? null;
    }

    public function getUserRole()
    {
        return $_SESSION['user_role'] ?? null;
    }

    public function getEmail()
    {
        return $_SESSION['email'] ?? null;
    }

    public function isAdmin()
    {
        return $this->getUserRole() === 'admin';
    }

    public function isStaff()
    {
        return $this->getUserRole() === 'can_bo';
    }

    public function isMember()
    {
        return false;
    }

    public function getAvatar()
    {
        return $_SESSION['avatar'] ?? null;
    }

    public function requiresPasswordChange()
    {
        return !empty($_SESSION['force_change_password']);
    }

    public function clearPasswordChangeFlag()
    {
        $_SESSION['force_change_password'] = 0;
    }
}
