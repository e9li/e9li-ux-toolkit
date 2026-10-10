#!/usr/bin/env php
<?php

/**
 * Copy the canonical Twig components into depth-1 UX Toolkit recipes.
 *
 * Package templates stay the source of truth. A copied recipe has no upgrade
 * path; behaviour (Stimulus, Live Components, form types, icons, CSS) stays
 * in the e9li/ux-toolkit Composer package.
 */

$root = dirname(__DIR__);
$components = $root.'/templates/components';
$reserved = [
    'assets', 'bin', 'config', 'icons', 'showcase', 'src', 'templates', 'tests',
    'translations', 'vendor',
];

foreach (glob($components.'/*.html.twig') ?: [] as $file) {
    $name = basename($file, '.html.twig');
    $slug = strtolower((string) preg_replace('/(?<!^)[A-Z]/', '-$0', $name));
    if (in_array($slug, $reserved, true)) {
        fwrite(STDERR, "Refusing to create a recipe named {$slug}.\n");
        exit(1);
    }

    $recipe = $root.'/'.$slug;
    $targetDir = $recipe.'/templates/components';
    if (!is_dir($targetDir) && !mkdir($targetDir, 0777, true) && !is_dir($targetDir)) {
        fwrite(STDERR, "Could not create {$targetDir}.\n");
        exit(1);
    }

    copy($file, $targetDir.'/'.$name.'.html.twig');

    $nested = $components.'/'.$name;
    if (is_dir($nested)) {
        $nestedTarget = $targetDir.'/'.$name;
        if (!is_dir($nestedTarget) && !mkdir($nestedTarget, 0777, true) && !is_dir($nestedTarget)) {
            fwrite(STDERR, "Could not create {$nestedTarget}.\n");
            exit(1);
        }
        foreach (glob($nested.'/*.html.twig') ?: [] as $child) {
            copy($child, $nestedTarget.'/'.basename($child));
        }
    }

    $manifest = [
        'type' => 'component',
        'name' => $name,
        'copy-files' => [
            'templates/' => 'templates/',
        ],
    ];
    file_put_contents(
        $recipe.'/manifest.json',
        json_encode($manifest, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES)."\n",
    );
    echo $slug."\n";
}
