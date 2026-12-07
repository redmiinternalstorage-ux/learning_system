<?php
// Scan: find view() calls in controllers and check view files exist
$base = 'c:/xampp/htdocs/a/lj/learning_system';

$controllers = glob($base . '/app/Http/Controllers/*.php');
$viewCalls = [];
foreach ($controllers as $c) {
    $src = file_get_contents($c);
    preg_match_all("/view\(\s*'([^']+)'/", $src, $m);
    foreach ($m[1] as $v) {
        $viewCalls[$v][] = basename($c);
    }
}

$missing = [];
foreach (array_keys($viewCalls) as $view) {
    $file = $base . '/resources/views/' . str_replace('.', '/', $view) . '.blade.php';
    if (!file_exists($file)) {
        $missing[$view] = $viewCalls[$view];
    }
}

echo "=== MISSING VIEWS (500 errors) ===\n";
if (!$missing) echo "NONE - all views exist\n";
foreach ($missing as $view => $ctrls) {
    echo "$view  <- used by: " . implode(', ', array_unique($ctrls)) . "\n";
}

// Also check include partials in views
$bladeFiles = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($base . '/resources/views'));
$missingIncludes = [];
foreach ($bladeFiles as $f) {
    if ($f->getExtension() !== 'php') continue;
    $src = file_get_contents($f->getPathname());
    preg_match_all("/@include\(\s*'([^']+)'/", $src, $m);
    foreach ($m[1] as $inc) {
        $file = $base . '/resources/views/' . str_replace('.', '/', $inc) . '.blade.php';
        if (!file_exists($file)) {
            $missingIncludes[$inc][] = str_replace($base.'/resources/views/', '', $f->getPathname());
        }
    }
}

echo "\n=== MISSING @include PARTIALS ===\n";
if (!$missingIncludes) echo "NONE - all includes exist\n";
foreach ($missingIncludes as $inc => $usages) {
    echo "$inc  <- in: " . implode(', ', array_unique(array_slice($usages,0,3))) . "\n";
}
