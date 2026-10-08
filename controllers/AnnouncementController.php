<?php
/**
 * App\Controllers\AnnouncementController
 * Post/view announcements (HR/Boss/Super Admin can post).
 */
namespace App\Controllers;

use App\Core\BaseController;
use App\Core\Csrf;
use App\Core\Session;
use App\Models\Announcement;
use App\Models\Notification;

class AnnouncementController extends BaseController
{
    public function index(): void
    {
        $this->requireAuth();
        $announcements = Announcement::all();
        $canPost = in_array(Session::role(), ['hr', 'boss', 'super_admin'], true);
        $departments = db()->query('SELECT * FROM departments ORDER BY name')->fetchAll();
        $this->view('hr/announcements', compact('announcements', 'canPost', 'departments'));
    }

    public function store(): void
    {
        $this->requireRole(['hr', 'boss', 'super_admin']);
        Csrf::abortIfInvalid();
        $title = trim(post('title'));
        $body = trim(post('body'));
        if ($title === '' || $body === '') {
            $this->flash('danger', 'Title and body are required.');
            redirect('announcement');
        }
        $attachment = null;
        if (!empty($_FILES['attachment']['size'])) {
            try {
                $attachment = store_upload($_FILES['attachment'], 'documents', ['pdf', 'jpg', 'png', 'doc', 'docx', 'xlsx'], 10);
            } catch (\RuntimeException $ex) {
                $this->flash('danger', $ex->getMessage()); redirect('announcement');
            }
        }
        $id = Announcement::create($_POST, $attachment);
        Notification::notifyTargets(post('title'),
            'New announcement: ' . post('title'), 'announcement', post('target_role', 'all'), post('department_id') ?: null);
        $this->logAction('announcement_posted', "#$id");
        $this->flash('success', 'Announcement published.');
        redirect('announcement');
    }

    public function delete(int $id): void
    {
        $this->requireRole(['hr', 'boss', 'super_admin']);
        Csrf::abortIfInvalid();
        Announcement::delete($id);
        $this->flash('success', 'Announcement deleted.');
        redirect('announcement');
    }
}