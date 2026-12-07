<?php
set_time_limit(120);
$base = 'c:/xampp/htdocs/a/lj/learning_system';

// 1. PHP Syntax check on controllers
$errors = [];
$ctrls = glob($base.'/app/Http/Controllers/*.php');
foreach ($ctrls as $f) {
    exec('c:\\xampp\\php\\php.exe -l "'.addslashes($f).'" 2>&1', $out);
    $r = implode(' ', $out);
    if (strpos($r,'No syntax errors')===false) $errors[] = basename($f).': '.$r;
}
echo "SYNTAX ERRORS: ".(count($errors)? implode("\n",$errors) : "NONE")."\n\n";

// 2. Missing mail files
$mails=['WelcomeMail','SalaryPaidMail','StaffAccountNoticeMail','CourseCertificateMail','OtpMail',
        'PasswordChangedMail','AccountBlockedMail','AccountDeletedMail','AccountUnblockedMail',
        'AdminDirectMail','FinanceSheetMail','MasterDataSheetMail','TicketOpenedMail',
        'TicketReplyMail','TicketStatusUpdatedMail','FallbackLogMail'];
echo "MAIL FILES:\n";
foreach ($mails as $m) {
    $exists = file_exists($base.'/app/Mail/'.$m.'.php');
    echo ($exists?'OK':'MISSING').": $m\n";
}

// 3. PDF templates
echo "\nPDF TEMPLATES:\n";
$pdfs=['certificates/certificate','certificates/demo_certificate',
       'emails/master-sheet-pdf','emails/finance-vault-pdf'];
foreach ($pdfs as $p) {
    $f=$base.'/resources/views/'.str_replace('.',  '/',$p).'.blade.php';
    echo (file_exists($f)?'OK':'MISSING').": $p\n";
}

// 4. Auth views
echo "\nAUTH VIEWS:\n";
$av=['auth/index','auth/login-content','auth/forgot-password',
     'auth/otp-form','auth/reset-password','admin/auth/login'];
foreach ($av as $v) {
    echo (file_exists($base.'/resources/views/'.$v.'.blade.php')?'OK':'MISSING').": $v\n";
}

// 5. Admin views
echo "\nADMIN VIEWS:\n";
$adv=['admin/dashboard','admin/users','admin/edit-user','admin/announcements/index',
      'admin/announcements/create','admin/announcements/edit','admin/courses/index',
      'admin/courses/create','admin/courses/edit','admin/tasks/index','admin/tasks/create',
      'admin/tasks/edit','admin/tasks/submissions','admin/ads/index','admin/ads/create',
      'admin/ads/edit','admin/analytics','admin/certificates','admin/enrollments',
      'admin/activity-logs','admin/settings','admin/mail-logs','admin/mail-compose',
      'admin/inbox/index','admin/inbox/show','admin/chat/index','admin/chat/show',
      'admin/support/index','admin/support/show','admin/notifications/index',
      'admin/attendance/index','admin/staff/index','admin/staff/create',
      'admin/staff/edit','admin/staff/show','admin/panel-select','admin/layout',
      'admin/campus/index','admin/campus/students','admin/campus/student-detail',
      'admin/campus/domains','admin/campus/analytics',
      'admin/colleges/index','admin/colleges/create','admin/colleges/edit'];
foreach ($adv as $v) {
    echo (file_exists($base.'/resources/views/'.$v.'.blade.php')?'OK':'MISSING').": $v\n";
}

// 6. Student views
echo "\nSTUDENT VIEWS:\n";
$sv=['dashboard','progress/index','certificates/mine','certificates/demo_index',
     'courses/show','courses/mine','courses/public','help/index','help/ticket','profile',
     'tasks/index','tasks/show','home','developers'];
foreach ($sv as $v) {
    echo (file_exists($base.'/resources/views/'.$v.'.blade.php')?'OK':'MISSING').": $v\n";
}

// 7. Staff/Finance views
echo "\nSTAFF/FINANCE VIEWS:\n";
$sf=['staff/dashboard','staff/history','staff/tickets/index','staff/tickets/show',
     'finance/dashboard','finance/history','finance/staff-detail','finance/report','finance/budgets'];
foreach ($sf as $v) {
    echo (file_exists($base.'/resources/views/'.$v.'.blade.php')?'OK':'MISSING').": $v\n";
}

// 8. Campus/College views
echo "\nCAMPUS/COLLEGE VIEWS:\n";
$cc=['campus/auth/index','campus/auth/verify-email','campus/layout','campus/dashboard',
     'campus/courses','campus/course-detail','campus/progress','campus/leaderboard',
     'campus/profile','college/auth/login','college/auth/register','college/layout',
     'college/dashboard','college/students','college/student-edit','college/student-courses',
     'college/profile'];
foreach ($cc as $v) {
    echo (file_exists($base.'/resources/views/'.$v.'.blade.php')?'OK':'MISSING').": $v\n";
}

echo "\n=== DONE ===\n";
