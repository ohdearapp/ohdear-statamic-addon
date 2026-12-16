<?php

function loadConfigWithEnvironment(array $variables): array
{
    foreach ($variables as $name => $value) {
        putenv("{$name}={$value}");
        $_ENV[$name] = $_SERVER[$name] = $value;
    }

    try {
        return require __DIR__.'/../../config/oh-dear.php';
    } finally {
        foreach (array_keys($variables) as $name) {
            putenv($name);
            unset($_ENV[$name], $_SERVER[$name]);
        }
    }
}

it('reads the monitor id from OH_DEAR_MONITOR_ID', function () {
    expect(loadConfigWithEnvironment(['OH_DEAR_MONITOR_ID' => '42'])['monitor_id'])->toBe('42');
});

it('falls back to the OH_DEAR_SITE_ID that version 2 used', function () {
    expect(loadConfigWithEnvironment(['OH_DEAR_SITE_ID' => '7'])['monitor_id'])->toBe('7');
});

it('prefers OH_DEAR_MONITOR_ID over OH_DEAR_SITE_ID', function () {
    $config = loadConfigWithEnvironment(['OH_DEAR_MONITOR_ID' => '42', 'OH_DEAR_SITE_ID' => '7']);

    expect($config['monitor_id'])->toBe('42');
});
