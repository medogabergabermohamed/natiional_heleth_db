<?php
/** Small shared helpers used across every page. */

function sanitize(?string $value): string
{
    return htmlspecialchars(trim($value ?? ''), ENT_QUOTES, 'UTF-8');
}

function redirect(string $path): void
{
    header('Location: ' . BASE_URL . $path);
    exit;
}

/** Set a flash message: flash('error', 'Something went wrong.')
 *  Read + clear a flash message: flash('error') */
function flash(string $key, ?string $message = null)
{
    if ($message !== null) {
        $_SESSION['flash'][$key] = $message;
        return null;
    }
    if (isset($_SESSION['flash'][$key])) {
        $msg = $_SESSION['flash'][$key];
        unset($_SESSION['flash'][$key]);
        return $msg;
    }
    return null;
}

function flashErrors(array $errors): void
{
    $_SESSION['flash']['errors'] = $errors;
}

function getFlashErrors(): array
{
    $errors = $_SESSION['flash']['errors'] ?? [];
    unset($_SESSION['flash']['errors']);
    return $errors;
}

function formatDate(?string $date): string
{
    if (!$date) return '—';
    return date('M j, Y', strtotime($date));
}

function formatDateTime(?string $date): string
{
    if (!$date) return '—';
    return date('M j, Y \a\t g:i A', strtotime($date));
}

function statusBadge(string $status): string
{
    $map = [
        'pending'   => 'badge-amber',
        'confirmed' => 'badge-teal',
        'completed' => 'badge-navy',
        'cancelled' => 'badge-coral',
    ];
    $class = $map[$status] ?? 'badge-navy';
    return '<span class="badge ' . $class . '">' . ucfirst(sanitize($status)) . '</span>';
}

function roleBadge(string $role): string
{
    $map = ['admin' => 'badge-navy', 'doctor' => 'badge-teal', 'patient' => 'badge-amber'];
    $class = $map[$role] ?? 'badge-navy';
    return '<span class="badge ' . $class . '">' . ucfirst(sanitize($role)) . '</span>';
}

/** Fetches the full row for the signed-in user and wraps it in the
 *  correct User subclass (Admin / Doctor / Patient), cached per request. */
function currentUser(): ?User
{
    static $cached = null;
    if ($cached !== null) return $cached;
    if (!Auth::check()) return null;

    $stmt = Database::getInstance()->getConnection()->prepare('SELECT * FROM users WHERE id = :id');
    $stmt->execute(['id' => Auth::id()]);
    $row = $stmt->fetch();
    if (!$row) return null;

    $cached = User::makeFromRow($row);
    return $cached;
}
