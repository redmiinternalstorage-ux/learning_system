<?php
set_time_limit(60);
$base = 'c:/xampp/htdocs/a/lj/learning_system';

echo "=== COLLEGE/CAMPUS 500 DIAGNOSIS ===\n\n";

// 1. Check auth.php has staff provider
$auth = file_get_contents($base.'/config/auth.php');
echo "auth.php staff provider: " . (strpos($auth,"'staff' =>") !== false ? "EXISTS" : "MISSING") . "\n";
echo "auth.php providers staff: " . (preg_match("/'staff'\s*=>\s*\[/", $auth) && substr_count($auth,"'staff'") >= 2 ? "DEFINED" : "MISSING OR ONLY 1") . "\n\n";

// 2. Check CollegeAdmin studentsCount uses Schema check
$ca = file_get_contents($base.'/app/Models/CollegeAdmin.php');
echo "CollegeAdmin.php students() has Schema::hasColumn: " . (strpos($ca,'hasColumn') !== false ? "YES (safe)" : "NO (unsafe - will 500 if column missing)") . "\n\n";

// 3. Check all views that use studentsCount (dangerous - 3 DB calls in sidebar)
$layout = file_get_contents($base.'/resources/views/college/layout.blade.php');
$counts = substr_count($layout, 'studentsCount');
echo "college/layout.blade.php studentsCount() calls: $counts (each is a DB query)\n";
echo "If college_admin_id missing in DB, each will 500\n\n";

// 4. Check campus.auth.index has correct form actions
$ci = file_get_contents($base.'/resources/views/campus/auth/index.blade.php');
preg_match_all("/route\('([^']+)'\)/", $ci, $m);
echo "campus/auth/index.blade.php routes used:\n";
foreach(array_unique($m[1]) as $r) echo "  - $r\n";

// 5. Check college login/register views
$cl = file_get_contents($base.'/resources/views/college/auth/login.blade.php');
preg_match_all("/route\('([^']+)'\)/", $cl, $m);
echo "\ncollege/auth/login.blade.php routes used:\n";
foreach(array_unique($m[1]) as $r) echo "  - $r\n";

// 6. Verify CollegeAdminController register doesn't crash on GET
$cac = file_get_contents($base.'/app/Http/Controllers/CollegeAdminController.php');
echo "\nCollegeAdminController has ensureCollegeAdminIdColumn: " . (strpos($cac,'ensureCollegeAdminIdColumn') !== false ? "YES" : "NO") . "\n";
echo "CollegeAdminController register(): " . (strpos($cac,'showRegister') !== false ? "EXISTS" : "MISSING") . "\n";

// 7. entrypoint.sh APP_DEBUG check
$ep = file_get_contents($base.'/docker/entrypoint.sh');
echo "\nentrypoint.sh APP_DEBUG: " . (strpos($ep,'APP_DEBUG:-false') !== false || strpos($ep,'APP_DEBUG}') !== false ? "FROM ENV" : "HARDCODED false") . "\n";

// 8. render.yaml APP_DEBUG
$ry = file_get_contents($base.'/render.yaml');
preg_match('/APP_DEBUG.*\n.*value:\s*"([^"]+)"/', $ry, $m);
echo "render.yaml APP_DEBUG value: " . ($m[1] ?? 'NOT FOUND') . "\n";

echo "\n=== END ===\n";
