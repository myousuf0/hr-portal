<?php
/**
 * App\Core\Config
 * Loads and caches config values (from constants + database settings table).
 */
namespace App\Core;

class Config
{
    /** @var array|null DB-backed settings cache */
    private static ?array $dbCache = null;

    public static function get(string $key, $default = null)
    {
        $const = __get($key) !== null ? __get($key) : null;
        if ($const !== null) {
            return $const;
        }
        if (defined($key)) {
            return constant($key);
        }
        return $default;
    }

    /** Fetch a setting saved in the settings table (fallback default). */
    public static function setting(string $key, $default = null)
    {
        if (self::$dbCache === null) {
            self::$dbCache = [];
            try {
                $rows = db()->query('SELECT `key`, `value` FROM settings')->fetchAll();
                foreach ($rows as $r) {
                    self::$dbCache[$r['key']] = $r['value'];
                }
            } catch (\Throwable $e) {
                // settings table may not exist yet
                self::$dbCache = [];
            }
        }
        return self::$dbCache[$key] ?? $default;
    }
}