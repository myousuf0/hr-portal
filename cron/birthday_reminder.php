<?php
/**
 * cron/birthday_reminder.php
 * Run daily at 09:00. Sends in-app notifications + emails to ALL active users
 * whose birthday is today. Adds to crontab:
 *   0 9 * * * php /path/to/hr-portal/cron/birthday_reminder.php
 */
declare(strict_types=1);

require dirname(__DIR__) . '/helpers/Env.php';
Env::load(dirname(__DIR__) . '/.env');
require dirname(__DIR__) . '/config/constants.php';
require dirname(__DIR__) . '/config/database.php';

$pdo = db();
$today = $pdo->query(
    "SELECT u.*, d.name AS department_name FROM users u
     LEFT JOIN departments d ON d.id = u.department_id
     WHERE MONTH(u.dob) = MONTH(CURDATE()) AND DAY(u.dob) = DAY(CURDATE())
       AND u.status IN ('Active','Probation')"
)->fetchAll();

foreach ($today as $bdayUser) {
    $age = (int)date('Y') - (int)substr($bdayUser['dob'], 0, 4);
    $message = "It's {$bdayUser['name']}'s birthday today! 🎂 They turn $age this year.";
    // Notify everyone except the birthday person.
    $stmt = $pdo->prepare(
        "INSERT INTO notifications (user_id, title, message, link)
         SELECT id, '🎂 Birthday today', ?, 'birthday/calendar' FROM users
         WHERE id <> ? AND status IN ('Active','Probation')"
    );
    $stmt->execute([$message, $bdayUser['id']]);

    // Email everyone.
    $recipients = $pdo->prepare(
        "SELECT email FROM users WHERE id <> ? AND status IN ('Active','Probation')"
    );
    $recipients->execute([$bdayUser['id']]);
    foreach ($recipients->fetchAll() as $r) {
        \App\Helpers\Mail::send($r['email'], "🎂 Birthday Today — {$bdayUser['name']}",
            "<h3>$message</h3><p>Department: {$bdayUser['department_name']}</p>");
    }
}

echo '[' . date('c') . "] Birthday reminder sent for " . count($today) . " celebrant(s).\n";