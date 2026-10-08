<?php
/**
 * App\Core\Router
 * Simple front-controller router. Maps /module/action to Controller@method.
 */
namespace App\Core;

class Router
{
    /** Process the current request URI. */
    public static function dispatch(string $path, string $method): void
    {
        $path = trim(parse_url($path, PHP_URL_PATH) ?? '', '/');
        $path = preg_replace('#^public/#', '', $path); // ignore /public base
        if ($path === '' || $path === 'index.php' || $path === 'index') {
            $path = 'auth/login';
        }

        $segments = array_values(array_filter(explode('/', $path), static fn($s) => $s !== ''));

        // Route map: short alias => [Controller, method]
        $map = [
            'login'     => ['AuthController', 'login'],
            'logout'    => ['AuthController', 'logout'],
            'forgot'    => ['AuthController', 'forgot'],
            'reset'     => ['AuthController', 'reset'],
            'forbidden' => ['AuthController', 'forbidden'],
            'dashboard' => ['DashboardController', 'index'],
            'hr'        => ['DashboardController', 'index'],
            'employee'  => ['EmployeeController', 'index'],
            'leave'     => ['LeaveController', 'index'],
            'leaves'    => ['LeaveController', 'index'],
            'attendance'=> ['AttendanceController', 'index'],
            'birthday'  => ['BirthdayController', 'index'],
            'report'    => ['ReportController', 'index'],
            'announcement' => ['AnnouncementController', 'index'],
            'notification' => ['NotificationController', 'index'],
            'document'  => ['DocumentController', 'index'],
            'payroll'   => ['PayrollController', 'index'],
            'setting'   => ['SettingController', 'index'],
            'profile'   => ['ProfileController', 'index'],
            'sales'     => ['SalesController', 'index'],
        ];

        $module = $segments[0] ?? 'auth/login';
        $action = $segments[1] ?? 'index';
        $params = array_slice($segments, 2);

        // Expand short map aliases.
        if (isset($map[$module])) {
            [$controllerClass, $defaultAction] = $map[$module];
            if ($action === 'index') {
                $action = $defaultAction;
            }
        } else {
            $controllerClass = self::classify($module);
            if ($action === 'index') {
                $action = 'index';
            }
        }

        $controllerClass = '\\App\\Controllers\\' . $controllerClass;
        if (!class_exists($controllerClass)) {
            self::notFound("Controller '$controllerClass' not found.");
            return;
        }

        $controller = new $controllerClass();
        if (!method_exists($controller, $action)) {
            self::notFound("Action '$action' not found in " . $controllerClass);
            return;
        }

        // Dispatch. $method is HTTP verb; pass params + verb to the action.
        if ($method === 'POST') {
            $controller->$action(...$params);
        } else {
            $controller->$action(...$params);
        }
    }

    private static function classify(string $name): string
    {
        // dash/kebab -> Studly (e.g., employee -> EmployeeController)
        return str_replace(' ', '', ucwords(str_replace('-', ' ', $name))) . 'Controller';
    }

    private static function notFound(string $msg): void
    {
        http_response_code(404);
        echo '<h3>404 - Not Found</h3><p>' . htmlspecialchars($msg) . '</p>';
    }
}