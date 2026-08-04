<?php
class Session
{
    public function __construct()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }
    public function set($key, $value)
    {
        $_SESSION[$key] = $value;
    }
    public function get($key)
    {
        return $_SESSION[$key] ?? null;
    }
    public function has($key)
    {
        return isset($_SESSION[$key]);
    }
    // public function remove($key)
    // {
    //     if ($this->has($key)) {
    //         unset($_SESSION[$key]);
    //     }
    // }
    public function destroy()
    {
        $_SESSION = [];
        if (ini_get("session.use_cookies")) {
            $params = session_get_cookie_params();
            setcookie(
                session_name(),"",
                time() - 42000,
                $params["path"],
                $params["domain"],
                $params["secure"],
                $params["httponly"]
            );
        }
        session_destroy();
    }
    public function login(array $user)
    {
        $this->set("user_id", $user["id"]);
        $this->set("user_name", $user["name"]);
        $this->set("user_email", $user["email"]);
        $this->set("is_logged_in", true);
    }
    public function logout()
    {
        $this->destroy();
    }
    public function isLoggedIn()
    {
        return $this->has("is_logged_in");
    }
    public function user()
    {
        if (!$this->isLoggedIn()) {
            return null;
        }
        return [
            "id" => $this->get("user_id"),
            "name" => $this->get("user_name"),
            "email" => $this->get("user_email")
        ];
    }
}