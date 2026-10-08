<?php
/**
 * App\Controllers\AuthController
 * Login, logout, forgot/reset password, forbidden.
 */
namespace App\Controllers;

use App\Core\BaseController;
use App\Core\Csrf;
use App\Core\Session;
use App\Models\User;

class AuthController extends BaseController
{
    public function login(): void
    {
        if (Session::userId()) {
            $this->redirectHome();
        }

        // Remember me auto-login
        if (($user = User::loginFromRememberCookie())) {
            Session::set('user', $user);
            $this->redirectHome();
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            Csrf::abortIfInvalid();
            $email = trim(post('email'));
            $password = post('password');

            // Brute-force protection via session failure count.
            $attempts = (int)Session::get('login_attempts', 0);
            if ($attempts >= 5) {
                $lockUntil = (int)Session::get('login_lock_until', 0);
                if (time() < $lockUntil) {
                    $this->flash('danger', 'Too many attempts. Try again in 5 minutes.');
                    $this->view('auth/login', $this->layoutData(['errors' => [], 'old' => $email]));
                }
                Session::set('login_lock_until', time() + 300);
                Session::remove('login_attempts');
            }

            $user = User::attempt($email, $password);
            if ($user) {
                Session::remove('login_attempts');
                Session::remove('login_lock_until');
                User::login($user, isset($_POST['remember']));
                $this->logAction('login');
                $this->redirectHome();
            }

            Session::set('login_attempts', $attempts + 1);
            $this->flash('danger', 'Invalid credentials. Attempt ' . ($attempts + 1) . '/5.');
            $this->view('auth/login', $this->layoutData(['errors' => ['email' => ''], 'old' => $email], true));
        } else {
            $this->view('auth/login', $this->layoutData(['errors' => [], 'old' => ''], true));
        }
    }

    public function logout(): void
    {
        $this->logAction('logout');
        Session::destroy();
        setcookie('hr_remember', '', time() - 3600, '/', '', false, true);
        redirect('login');
    }

    public function forgot(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            Csrf::abortIfInvalid();
            $email = trim(post('email'));
            $user = User::findByEmail($email);
            if ($user) {
                $token = bin2hex(random_bytes(32));
                db()->prepare('DELETE FROM password_resets WHERE email = ?')->execute([$email]);
                db()->prepare('INSERT INTO password_resets (email, token, expires_at) VALUES (?,?, DATE_ADD(NOW(), INTERVAL 1 HOUR))')
                    ->execute([$email, hash('sha256', $token)]);
                // In dev, display the reset link; in prod a real email is sent.
                $link = url("reset?token=$token&email=" . rawurlencode($email));
                $sent = \App\Helpers\Mail::send($email, 'Password Reset', "Click to reset: <a href=\"$link\">$link</a>");
                $this->flash($sent ? 'success' : 'info',
                    $sent ? 'Reset link sent to your email (check console output in dev).'
                          : 'Reset link: <a href="' . e($link) . '">' . e($link) . '</a>');
            } else {
                $this->flash('warning', 'If an account exists for that email, a reset link was sent.');
            }
            redirect('login');
        }
        $this->view('auth/forgot', $this->layoutData([], true));
    }

    public function reset(): void
    {
        $token = query('token');
        $email = query('email');
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            Csrf::abortIfInvalid();
            $token = post('token');
            $email = trim(post('email'));
            $pass = post('password');
            $confirm = post('password_confirmation');
            $s = db()->prepare('SELECT * FROM password_resets WHERE email = ? AND token = ? AND expires_at > NOW()');
            $s->execute([$email, hash('sha256', $token)]);
            if (!$s->fetch()) {
                $this->flash('danger', 'Invalid or expired reset token.');
                redirect('forgot');
            }
            if ($pass !== $confirm || strlen($pass) < 6) {
                $this->flash('danger', 'Passwords must match and be at least 6 characters.');
                redirect("reset?token=" . rawurlencode($token) . "&email=" . rawurlencode($email));
            }
            db()->prepare('UPDATE users SET password = ? WHERE email = ?')->execute([password_hash($pass, PASSWORD_BCRYPT), $email]);
            db()->prepare('DELETE FROM password_resets WHERE email = ?')->execute([$email]);
            $this->flash('success', 'Password updated. Please login.');
            redirect('login');
        }
        $this->view('auth/reset', $this->layoutData(['token' => $token, 'email' => $email], true));
    }

    public function forbidden(): void
    {
        http_response_code(403);
        $this->view('errors/403', $this->layoutData([], true));
    }

    private function redirectHome(): void
    {
        redirect('dashboard');
    }

    private function layoutData(array $extra, bool $guest = false): array
    {
        return array_merge($extra, ['guest' => $guest]);
    }
}