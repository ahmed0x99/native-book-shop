<?php
declare(strict_types=1);

require_once __DIR__ . '/mailer.php';

function render_botpress_webchat(): void
{
    // Read Botpress webchat settings from the shared local config.
    $enabled = (bool) (app_config()['botpress']['enabled'] ?? false);
    $injectUrl = trim((string) (app_config()['botpress']['inject_url'] ?? ''));
    $configUrl = trim((string) (app_config()['botpress']['config_url'] ?? ''));
    $autoOpen = (bool) (app_config()['botpress']['auto_open'] ?? false);

    if (!$enabled || $injectUrl === '' || $configUrl === '') {
        return;
    }

    $safeInjectUrl = htmlspecialchars($injectUrl, ENT_QUOTES, 'UTF-8');
    $safeConfigUrl = htmlspecialchars($configUrl, ENT_QUOTES, 'UTF-8');

    echo '<script src="' . $safeInjectUrl . '"></script>' . PHP_EOL;
    echo '<script src="' . $safeConfigUrl . '" defer></script>' . PHP_EOL;

    if ($autoOpen) {
        echo "<script>\n";
        echo "window.botpress?.on?.('webchat:initialized', () => {\n";
        echo "  setTimeout(() => window.botpress.open(), 500)\n";
        echo "})\n";
        echo "</script>\n";
    }
}
