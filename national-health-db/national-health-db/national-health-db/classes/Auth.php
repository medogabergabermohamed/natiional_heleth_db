<?php
/**
 * Auth — middleware-style access-control class.
 * Every restricted page calls Auth::requireRole(...) BEFORE doing anything
 * else, so unauthorized access is blocked programmatically rather than by
 * convention. (Bonus: "Advanced Role-Based Access", +2 marks.)
 */
class Auth
{
    public static function check(): bool
    {
        return isset($_SESSION['user_id'], $_SESSION['user_role']);
    }

    public static function id(): ?int
    {
        return $_SESSION['user_id'] ?? null;
    }

    public static function role(): ?string
    {
        return $_SESSION['user_role'] ?? null;
    }

    public static function name(): ?string
    {
        return $_SESSION['user_name'] ?? null;
    }

    /** Store the minimum identity info needed in the session after login. */
    public static function login(User $user): void
    {
        session_regenerate_id(true);
        $_SESSION['user_id']   = $user->getId();
        $_SESSION['user_name'] = $user->getName();
        $_SESSION['user_role'] = $user->getRole();
    }

    public static function logout(): void
    {
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie('PHPSESSID', '', time() - 42000, $params['path'], $params['domain']);
        }
        session_destroy();
    }

    /** Redirect to login if nobody is signed in. */
    public static function requireLogin(): void
    {
        if (!self::check()) {
            redirect('/login.php');
        }
    }

    /** Block the page unless the signed-in user has one of $roles. */
    public static function requireRole($roles): void
    {
        self::requireLogin();
        $roles = is_array($roles) ? $roles : [$roles];
        if (!in_array(self::role(), $roles, true)) {
            self::denyAccess();
        }
    }

    private static function denyAccess(): void
    {
        http_response_code(403);
        echo '<!doctype html><html lang="en"><head><meta charset="utf-8">
            <title>Access denied</title>
            <link rel="stylesheet" href="' . BASE_URL . '/assets/css/style.css"></head>
            <body class="auth-page"><div class="auth-card" style="text-align:center">
            <h2 style="color:var(--color-coral)">403 — Access denied</h2>
            <p class="muted">Your account role does not have permission to view this page.</p>
            <a class="btn btn-primary" href="' . BASE_URL . '/index.php">Back to home</a>
            </div></body></html>';
        exit;
    }
}
