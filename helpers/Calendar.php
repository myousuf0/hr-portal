/**
 * App\Helpers\Calendar
 * Date/calendar helpers.
 */
namespace App\Helpers;

class Calendar
{
    /** Bulk fetch holidays across a year range for quick lookup. */
    public static function holidaysInRange(string $from, string $to): array
    {
        $s = db()->prepare('SELECT date, name FROM holidays WHERE date BETWEEN ? AND ?');
        $s->execute([$from, $to]);
        $map = [];
        foreach ($s->fetchAll() as $h) {
            $map[$h['date']] = $h['name'];
        }
        return $map;
    }
}