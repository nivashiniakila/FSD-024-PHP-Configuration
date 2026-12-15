
<?php
declare(strict_types=1);

header('Content-Type: text/html; charset=UTF-8');

$configFile = __DIR__ . '/config/app.php';

try {
    if (!is_file($configFile)) {
        throw new RuntimeException('Configuration file is missing.');
    }

    $config = require $configFile;

    if (!is_array($config)) {
        throw new RuntimeException('Invalid configuration.');
    }

    foreach (['DB_HOST', 'DB_NAME', 'DB_USER'] as $key) {
        if (empty($config[$key])) {
            throw new RuntimeException('Required configuration is missing.');
        }
    }
} catch (Throwable $error) {
    http_response_code(500);
    echo '500 - Application configuration error.';
    exit;
}

function escapeOutput(string $value): string
{
    return htmlspecialchars(
        $value,
        ENT_QUOTES | ENT_SUBSTITUTE,
        'UTF-8'
    );
}

$path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
$path = rtrim($path ?: '/', '/') ?: '/';

switch ($path) {
    case '/':
        http_response_code(200);
        echo '<h1>Welcome to Ayantrix Portal</h1>';
        echo '<p>PHP application is running.</p>';
        break;

    case '/health':
        http_response_code(200);
        echo '<h1>Application Health</h1>';
        echo '<p>Status: OK</p>';
        break;

    case '/services':
        http_response_code(200);
        $services = ['Web Development', 'PHP Development', 'Database Management'];

        echo '<h1>Available Services</h1><ul>';

        foreach ($services as $service) {
            echo '<li>' . escapeOutput($service) . '</li>';
        }

        echo '</ul>';
        break;

    default:
        http_response_code(404);
        echo '<h1>404 - Page Not Found</h1>';
        break;
}
