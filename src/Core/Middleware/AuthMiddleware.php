<?php

namespace Core\Middleware;

use Core\Auth;

class AuthMiddleware
{
    private $auth;

    public function __construct()
    {
        $this->auth = new Auth();
    }

    public function requireLogin()
    {
        if (!$this->auth->isLoggedIn()) {
            header("Location: " . BASE_URL . "/dang-nhap");
            exit;
        }
    }

    public function requireAdmin()
    {
        $this->requireLogin();
        if (!$this->auth->isAdmin()) {
            header("Location: " . BASE_URL . "/403");
            exit;
        }
    }

    public function requireStaff()
    {
        $this->requireLogin();
        if (!$this->auth->isStaff() && !$this->auth->isAdmin()) {
            header("Location: " . BASE_URL . "/403");
            exit;
        }
    }

    public function guestOnly()
    {
        if ($this->auth->isLoggedIn()) {
            header("Location: " . BASE_URL . "/");
            exit;
        }
    }
}
