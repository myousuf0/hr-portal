# Testing

## Smoke test (no dependencies)

Verifies connectivity, schema integrity, and core invariants:

```bash
php tests/smoke.php
```

Expect `PASSED` results for all checks. Exit code is non-zero on failure.

## PHPUnit

The project is structured to add PHPUnit test suites easily. Example:

```bash
composer require --dev phpunit/phpunit ^10
```

Then create `tests/LeaveTest.php`:

```php
<?php
use PHPUnit\Framework\TestCase;

final class LeaveTest extends TestCase
{
    public function testLeaveTypeIsValid(): void
    {
        $this->assertContains('sick', ['sick','annual','casual']);
    }
    public function testRemainingNeverNegative(): void
    {
        $b = \App\Models\Leave::balance(1);
        $this->assertGreaterThanOrEqual(0, $b['sick']['total'] - $b['sick']['used']);
    }
}
```

Run with `vendor/bin/phpunit`.

## Manual test matrix (recommended before launch)

| # | Scenario | Role | Expected |
|---|---|---|---|
| 1 | Login with wrong password 5x | all | Locked out for 5 minutes |
| 2 | Employee applies leave (≤3d) | Employee | Goes to HR, HR approves → status approved |
| 3 | Employee applies leave (>3d) | Employee | HR approves → boss_pending → Boss approves → approved |
| 4 | Apply more leave than balance | Employee | Blocked with message |
| 5 | Check in after 09:15 | Employee | Marked 'late' |
| 6 | Today's birthday banner | all | Shown, dismissible, wish creates notification |
| 7 | HR creates employee | HR | Auto ID + temp password, balance 10/10/10 |
| 8 | Export report CSV/PDF | HR/Boss/Super | File downloads |
| 9 | Super Admin backup | Super Admin | SQL file downloads |
| 10 | Offboard employee | HR | Status Resigned, cannot login |

## Security review checklist

- PDO prepared statements in all queries ✓
- `htmlspecialchars` on all output ✓
- CSRF tokens on all POST forms ✓
- bcrypt password hashing ✓
- Upload validation (type + size) + PHP disabled in uploads ✓
- Session cookie HTTP-only + Secure + SameSite ✓
- Audit logging on sensitive actions ✓