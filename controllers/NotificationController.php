<?php
/**
 * App\Controllers\NotificationController
 * In-app notification bell, read/unread, AJAX count.
 */
namespace App\Controllers;

use App\Core\BaseController;
use App\Core\Session;
use App\Models\Notification;

class NotificationController extends BaseController
{
    public function index(): void
    {
        $this->requireAuth();
        $notifications = Notification::forUser(Session::userId());
        $unread = Notification::unreadCount(Session::userId());
        $this->view('hr/notifications', compact('notifications', 'unread'));
    }

    /** AJAX: unread count for the bell badge. */
    public function count(): void
    {
        $this->requireAuth();
        $this->json(['unread' => Notification::unreadCount(Session::userId())]);
    }

    /** AJAX: latest notifications for the dropdown. */
    public function latest(): void
    {
        $this->requireAuth();
        $this->json(['notifications' => Notification::forUser(Session::userId(), 8),
            'unread' => Notification::unreadCount(Session::userId())]);
    }

    public function read(int $id): void
    {
        $this->requireAuth();
        Notification::markRead($id, Session::userId());
        redirect('notification');
    }

    public function readAll(): void
    {
        $this->requireAuth();
        Notification::markAllRead(Session::userId());
        $this->json(['ok' => true]);
    }
}