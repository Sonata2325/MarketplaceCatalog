<?php

return [
    // Directories to scan relative to project root
    'scan_directories' => [
        'app',
        'routes',
        'resources/views',
        'config',
        'database/migrations',
        'tests',
        'docs',
    ],

    // File extensions to include while scanning
    'file_extensions' => [
        'php', 'blade.php', 'js', 'ts', 'vue', 'json', 'md'
    ],

    // Optional Slack webhook for notifications
    'slack_webhook' => env('CM_SLACK_WEBHOOK_URL', null),
];

