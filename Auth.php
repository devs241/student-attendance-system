<?php
class Auth {
    private $username = "admin";
    private $password = "admin123";

    public function login($username, $password) {
        if ($username === $this->username && $password === $this->password) {
            session_start();
            $_SESSION['admin_logged_in'] = true;
            return true;
        }
        return false;
    }

    public function isLoggedIn() {
        session_start();
        $result = isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true;
        session_write_close();
        return $result;
    }

    public function logout() {
        session_start();
        session_destroy();
    }
}
?>