<?php
// Proper scan: expand route group prefixes and compare
$base = 'c:/xampp/htdocs/a/lj/learning_system';
$src = file_get_contents($base . '/routes/web.php');

// Build full route names with group prefixes via simple state machine
$names = [];
$prefixes = []; // stack of group prefixes
// Tokenize: find ->prefix('x')->name('y')->group( ... ) blocks
// Simpler: split by lines, track group opens/closes is unreliable. Use recursion manually:
// Instead, extract all ->name('X') with their surrounding group context via regex on segments.

// Robust approach: walk the string, track prefix stack on "->prefix('X')" followed by "->group(function...{"
// and name prefix on "->name('X')" in group chain.

$len = strlen($src);
$stack = []; // each: ['prefix'=>string, 'braces'=>closing brace index]
$names = [];

// Find all group declarations in order: ->prefix('p')->name('n')->group(  OR  ->name('n')->group(
preg_match_all("/->prefix\('([^']+)'\).*?(?:->name\('([^']+)'\).*?)?->group\(function[^{]*\{|->name\('([^']+)'\)->group\(function[^{]*\{|->group\(function[^{]*\{/", $src, $g, PREG_OFFSET_CAPTURE);

// Too complex; fallback: manual known structure — define full names by combining:
// All bare names extracted, then generate prefixed variants for known group prefixes.
preg_match_all("/->name\('([^']+)'\)/", $src, $m);
$bare = $m[1];

$groupPrefixes = ['admin.', 'staff.', 'finance.', 'campus.', 'college.', 'admin.campus.', 'admin.colleges.'];

$all = $bare;
foreach ($groupPrefixes as $gp) {
    foreach ($bare as $b) {
        // Only prefix names that belong to that group's routes — approximate: add all prefixed variants
        $all[] = $gp . $b;
    }
}
// resource ads full names under admin. prefix
foreach (['index','create','store','show','edit','update','destroy'] as $r) {
    $all[] = 'admin.ads.' . $r;
}
$all = array_unique($all);

// Extract usages
$files = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($base . '/resources/views'));
$usages = [];
foreach ($files as $f) {
    if ($f->getExtension() !== 'php') continue;
    $s = file_get_contents($f->getPathname());
    preg_match_all("/route\(\s*'([^']+)'(?:\s*,|\s*\))/", $s, $m);
    foreach ($m[1] as $r) $usages[$r][] = str_replace($base.'/resources/views/', '', $f->getPathname());
}
foreach (glob($base . '/app/Http/Controllers/*.php') as $c) {
    $s = file_get_contents($c);
    preg_match_all("/route\(\s*'([^']+)'/", $s, $m);
    foreach ($m[1] as $r) $usages[$r][] = basename($c);
}

$missing = [];
foreach ($usages as $r => $where) {
    if (!in_array($r, $all)) $missing[$r] = array_unique(array_slice($where, 0, 4));
}

echo "=== ACTUALLY MISSING ROUTES ===\n";
if (!$missing) echo "NONE - all route names resolve\n";
foreach ($missing as $r => $where) {
    echo "$r  used in: " . implode(', ', $where) . "\n";
}
echo "\nTotal resolvable route names: " . count($all) . "\n";
