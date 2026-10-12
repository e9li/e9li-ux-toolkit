#!/usr/bin/env php
<?php

/**
 * Verifies llms.txt and llms-full.txt stay in sync with the codebase:
 * every canonical component and every form type must be mentioned.
 *
 * Exits 1 with a diff-style report when something is missing.
 */

$root = dirname(__DIR__);
$full = file_get_contents($root.'/llms-full.txt') ?: '';
$short = file_get_contents($root.'/llms.txt') ?: '';

$missing = [];

foreach (glob($root.'/templates/components/*.html.twig') ?: [] as $file) {
    $name = basename($file, '.html.twig');
    if (!preg_match('/\b'.preg_quote($name, '/').'\b/', $full)) {
        $missing[] = "llms-full.txt misses component: {$name}";
    }
}

foreach (glob($root.'/src/Form/Type/*.php') ?: [] as $file) {
    $name = basename($file, '.php');
    if (!str_contains($full, $name)) {
        $missing[] = "llms-full.txt misses form type: {$name}";
    }
    if (!str_contains($short, $name)) {
        $missing[] = "llms.txt misses form type: {$name}";
    }
}

foreach (glob($root.'/translations/e9li_ux_toolkit.en.yaml') ?: [] as $file) {
    $yaml = file_get_contents($file) ?: '';
    preg_match_all('/^(\w+):/m', $yaml, $matches);
    foreach ($matches[1] as $key) {
        if (!preg_match('/\b'.preg_quote($key, '/').'\b/', $full)) {
            $missing[] = "llms-full.txt misses translation key: {$key}";
        }
    }
}

if ($missing) {
    fwrite(STDERR, implode("\n", $missing)."\n");
    exit(1);
}

echo "llms files are in sync.\n";
