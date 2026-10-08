<?php
/**
 * App\Controllers\BirthdayController
 * Birthday widgets, calendar (month view), send wish.
 */
namespace App\Controllers;

use App\Core\BaseController;
use App\Core\Session;
use App\Models\Birthday;
use App\Models\Notification;
use App\Models\User;

class BirthdayController extends BaseController
{
    public function index(): void
    {
        $this->requireAuth();
        $today = Birthday::today();
        $upcoming = Birthday::upcoming(30);
        $this->view('partials/birthday_widget', compact('today', 'upcoming'), 'layouts/_plain');
    }

    /** JSON endpoint: today's birthdays (for popup banner). */
    public function today(): void
    {
        $this->requireAuth();
        $this->json(['birthdays' => Birthday::today()]);
    }

    /** Month calendar view (HR/all logged in). */
    public function calendar(): void
    {
        $this->requireAuth();
        $month = (int)query('month', (string)date('n'));
        $year = (int)query('year', (string)date('Y'));
        $people = Birthday::byMonth($month);
        $this->view('birthday/calendar', compact('people', 'month', 'year'));
    }

    /** Send a "Happy Birthday" wish → creates a notification. */
    public function wish(int $id): void
    {
        $this->requireAuth();
        $target = User::find($id);
        $me = User::find(Session::userId());
        if ($target) {
            Notification::notify($target['id'], '🎂 Happy Birthday!',
                $me['name'] . ' wished you a happy birthday.');
            $this->json(['ok' => true, 'message' => 'Birthday wish sent to ' . $target['name']]);
        }
        $this->json(['ok' => false], 400);
    }

    /** Dismiss today's birthday banner for the session. */
    public function dismiss(): void
    {
        $this->requireAuth();
        Session::set('_birthday_hidden', date('Ymd'));
        $this->json(['ok' => true]);
    }
}