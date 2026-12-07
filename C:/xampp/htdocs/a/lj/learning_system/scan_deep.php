<?php
// Deep scan: check all view() calls, DB columns used in views, and known error patterns
$base = 'c:/xampp/htdocs/a/lj/learning_system';

$issues = [];

// ── 1. Check all PHP files for syntax errors ──────────────────────────────
echo "=== SYNTAX ERRORS IN PHP FILES ===\n";
$phpDirs = [
    $base . '/app/Http/Controllers',
    $base . '/app/Models',
    $base . '/app/Helpers',
    $base . '/app/Mail',
];
$syntaxErrors = [];
foreach ($phpDirs as $dir) {
    foreach (glob($dir . '/*.php') as $file) {
        $output = shell_exec('c:\\xampp\\php\\php.exe -l "' . $file . '" 2>&1');
        if (strpos($output, 'No syntax errors') === false) {
            $syntaxErrors[] = basename($file) . ': ' . trim($output);
        }
    }
}
if (!$syntaxErrors) echo "NONE - all files clean\n";
foreach ($syntaxErrors as $e) echo "ERROR: $e\n";

// ── 2. Check key model relationships & methods called in blades ────────────
echo "\n=== MODEL METHOD / COLUMN ISSUES ===\n";
// Check SalaryPayment columns used
$sp = file_get_contents($base . '/database/migrations/2026_09_21_153019_create_salary_payments_table.php');
$salaryPayCols = [];
preg_match_all('/\$table->(?:string|integer|decimal|boolean|text|timestamp|date|bigInteger|unsignedInteger)\(\'([^\']+)\'\)/', $sp, $m);
$salaryPayCols = $m[1] ?? [];

// Check additional column migrations for salary_payments
$addMig = $base . '/database/migrations/2026_09_21_200000_add_bank_account_to_users_and_payment_status.php';
if (file_exists($addMig)) {
    $src = file_get_contents($addMig);
    preg_match_all('/\$table->(?:string|decimal|timestamp)\(\'([^\']+)\'\)/', $src, $m);
    $salaryPayCols = array_merge($salaryPayCols, $m[1]);
}
echo "salary_payments columns: " . implode(', ', $salaryPayCols) . "\n";

// Check finance/staff-detail uses $p->payment_status
$sdView = file_get_contents($base . '/resources/views/finance/staff-detail.blade.php');
preg_match_all('/\$p->(\w+)/', $sdView, $m);
$usedInSD = array_unique($m[1]);
$missingCols = array_diff($usedInSD, $salaryPayCols);
if ($missingCols) {
    echo "WARN: staff-detail uses SalaryPayment->".implode(', ->', $missingCols)." (may not exist)\n";
}

// ── 3. Check progress view uses correct variable names ─────────────────────
echo "\n=== PROGRESS VIEW VARIABLE CHECK ===\n";
$pv = file_get_contents($base . '/resources/views/progress/index.blade.php');
// Should use $courses, $totalEnrolled etc from ProgressController
$expected = ['courses', 'totalEnrolled', 'completedCourses', 'inProgressCourses', 'totalHours', 'earnedHours', 'totalSubmissions', 'gradedSubmissions', 'totalPointsEarned', 'badges'];
$pc = file_get_contents($base . '/app/Http/Controllers/ProgressController.php');
preg_match('/compact\(([^)]+)\)/', $pc, $cm);
$compactVars = [];
if ($cm) {
    preg_match_all("/'([^']+)'/", $cm[1], $cv);
    $compactVars = $cv[1];
}
echo "Controller sends: " . implode(', ', $compactVars) . "\n";
// Check $badges used in view
if (strpos($pv, '$badges') !== false && !in_array('badges', $compactVars)) {
    echo "MISSING: \$badges not passed to progress view!\n";
} else echo "OK: progress variables match\n";

// ── 4. Check certificates/certificate.blade.php exists (used for PDF) ──────
echo "\n=== PDF TEMPLATE FILES ===\n";
$pdfViews = [
    'certificates/certificate',
    'certificates/demo_certificate',
    'emails/master-sheet-pdf',
    'emails/finance-vault-pdf',
];
foreach ($pdfViews as $pv) {
    $f = $base . '/resources/views/' . $pv . '.blade.php';
    echo ($f && file_exists($f) ? "OK" : "MISSING") . ": $pv\n";
}

// ── 5. Check WelcomeMail class exists (used in StaffController) ─────────────
echo "\n=== MAIL CLASS FILES ===\n";
$mailClasses = [
    'WelcomeMail', 'SalaryPaidMail', 'StaffAccountNoticeMail',
    'CourseCertificateMail', 'OtpMail', 'PasswordChangedMail',
    'AccountBlockedMail', 'AccountDeletedMail', 'AccountUnblockedMail',
    'AdminDirectMail', 'FinanceSheetMail', 'MasterDataSheetMail',
    'TicketOpenedMail', 'TicketReplyMail', 'TicketStatusUpdatedMail',
    'FallbackLogMail',
];
foreach ($mailClasses as $mc) {
    $f = $base . '/app/Mail/' . $mc . '.php';
    echo (file_exists($f) ? "OK" : "MISSING") . ": $mc\n";
}

// ── 6. Check Auth views for login exist ─────────────────────────────────────
echo "\n=== AUTH VIEWS ===\n";
$authViews = [
    'auth/index', 'auth/login-content', 'auth/forgot-password',
    'auth/otp-form', 'auth/reset-password',
    'admin/auth/login',
];
foreach ($authViews as $av) {
    $f = $base . '/resources/views/' . $av . '.blade.php';
    echo (file_exists($f) ? "OK" : "MISSING") . ": $av\n";
}

// ── 7. Check campus views ───────────────────────────────────────────────────
echo "\n=== CAMPUS VIEWS ===\n";
$campusViews = [
    'campus/auth/index','campus/auth/verify-email',
    'campus/layout','campus/dashboard','campus/courses',
    'campus/course-detail','campus/progress','campus/leaderboard','campus/profile',
    'admin/campus/index','admin/campus/students','admin/campus/student-detail',
    'admin/campus/domains','admin/campus/analytics',
];
foreach ($campusViews as $cv) {
    $f = $base . '/resources/views/' . $cv . '.blade.php';
    echo (file_exists($f) ? "OK" : "MISSING") . ": $cv\n";
}

// ── 8. Check college views ───────────────────────────────────────────────────
echo "\n=== COLLEGE VIEWS ===\n";
$collegeViews = [
    'college/auth/login','college/auth/register',
    'college/layout','college/dashboard','college/students',
    'college/student-edit','college/student-courses','college/profile',
    'admin/colleges/index','admin/colleges/create','admin/colleges/edit',
];
foreach ($collegeViews as $cv) {
    $f = $base . '/resources/views/' . $cv . '.blade.php';
    echo (file_exists($f) ? "OK" : "MISSING") . ": $cv\n";
}

// ── 9. Check partials ────────────────────────────────────────────────────────
echo "\n=== KEY PARTIALS ===\n";
$partials = ['partials/global-loader','partials/ai-chatbot'];
foreach ($partials as $p) {
    $f = $base . '/resources/views/' . $p . '.blade.php';
    echo (file_exists($f) ? "OK" : "MISSING") . ": $p\n";
}

echo "\n=== SCAN COMPLETE ===\n";
