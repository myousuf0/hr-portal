<?php
/**
 * App\Controllers\ProfileController
 * Employee profile management (limited fields, avatar, password).
 */
namespace App\Controllers;

use App\Core\BaseController;
use App\Core\Csrf;
use App\Models\User;

class ProfileController extends BaseController
{
    public function index(): void
    {
        $this->requireAuth();
        $user = User::find(\App\Core\Session::userId());
        $this->view('profile/index', compact('user'));
    }

    public function updateContact(): void
    {
        $this->requireAuth();
        Csrf::abortIfInvalid();
        $id = \App\Core\Session::userId();
        db()->prepare('UPDATE users SET phone=?, address=? WHERE id=?')
            ->execute([post('phone'), post('address'), $id]);
        $this->logAction('profile_updated');
        $this->flash('success', 'Profile updated.');
        redirect('profile');
    }

    public function updateAvatar(): void
    {
        $this->requireAuth();
        Csrf::abortIfInvalid();
        if (!empty($_FILES['profile_pic']['size'])) {
            try {
                $path = store_upload($_FILES['profile_pic'], 'profiles', ['jpg', 'jpeg', 'png', 'webp'], 2);
                db()->prepare('UPDATE users SET profile_pic=? WHERE id=?')->execute([$path, \App\Core\Session::userId()]);
                // Refresh session user array
                $u = User::find(\App\Core\Session::userId());
                unset($u['password']);
                \App\Core\Session::set('user', $u);
                $this->flash('success', 'Profile picture updated.');
            } catch (\RuntimeException $ex) {
                $this->flash('danger', $ex->getMessage());
            }
        }
        redirect('profile');
    }

    public function changePassword(): void
    {
        $this->requireAuth();
        Csrf::abortIfInvalid();
        $current = post('current_password');
        $new = post('new_password');
        $confirm = post('confirm_password');
        $id = \App\Core\Session::userId();
        $user = User::find($id);
        if (!$user || !password_verify($current, $user['password'])) {
            $this->flash('danger', 'Current password is incorrect.');
            redirect('profile');
        }
        if (strlen($new) < 8 || $new !== $confirm) {
            $this->flash('danger', 'New password must be 8+ characters and match confirmation.');
            redirect('profile');
        }
        db()->prepare('UPDATE users SET password=? WHERE id=?')->execute([password_hash($new, PASSWORD_BCRYPT), $id]);
        $this->logAction('password_changed');
        $this->flash('success', 'Password changed successfully.');
        redirect('profile');
    }
}