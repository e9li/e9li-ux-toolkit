#!/usr/bin/env php
<?php

/**
 * Check the reference files, package versions and translation catalogues
 * against the canonical components, form types and English keys.
 *
 * Exits 1 with a diff-style report when something is missing.
 */

$root = dirname(__DIR__);
$full = file_get_contents($root.'/llms-full.txt') ?: '';
$short = file_get_contents($root.'/llms.txt') ?: '';

$missing = [];

$version = json_decode(file_get_contents($root.'/composer.json'), true, flags: JSON_THROW_ON_ERROR)['version'];
$assets = json_decode(file_get_contents($root.'/assets/package.json'), true, flags: JSON_THROW_ON_ERROR);
if ($assets['version'] !== $version) {
    $missing[] = "assets/package.json should use version {$version}";
}
foreach (['llms.txt' => $short, 'llms-full.txt' => $full] as $name => $reference) {
    if (!str_contains($reference, "version {$version}")) {
        $missing[] = "{$name} should reference version {$version}";
    }
}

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

function translationKeys(string $file): array
{
    $yaml = file_get_contents($file) ?: '';
    preg_match_all('/^(\w+):/m', $yaml, $matches);

    return $matches[1];
}

$keys = translationKeys($root.'/translations/e9li_ux_toolkit.en.yaml');
foreach ($keys as $key) {
    if (!preg_match('/\b'.preg_quote($key, '/').'\b/', $full)) {
        $missing[] = "llms-full.txt misses translation key: {$key}";
    }
}
foreach (glob($root.'/translations/e9li_ux_toolkit.*.yaml') as $file) {
    foreach (array_diff($keys, translationKeys($file)) as $key) {
        $missing[] = basename($file)." misses translation key: {$key}";
    }
}

if ($missing) {
    fwrite(STDERR, implode("\n", $missing)."\n");
    exit(1);
}

echo "llms files are in sync.\n";
