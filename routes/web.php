<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\AdminTaskController;
use App\Http\Controllers\StudentTaskController;
use App\Http\Controllers\AdminAdController;

// Home: marketing landing page for everyone. Logged-in users also see it (with Dashboard button in nav).
Route::get('/', [CourseController::class, 'home'])->name('home');
Route::get('/login-page', [AuthController::class, 'landing'])->name('login.page'); // optional direct login
Route::get('/explore', [CourseController::class, 'home'])->name('explore');
Route::get('/courses', [CourseController::class, 'publicCourses'])->name('courses.public');
Route::get('/courses/{course}', [CourseController::class, 'show'])->name('courses.show');
Route::get('/developers', [CourseController::class, 'developers'])->name('developers');

// ── System Status / Debug (shows DB tables, config, last error) ───────────────
Route::get('/sys-status', function () {
    $db     = \Illuminate\Support\Facades\DB::connection();
    $driver = $db->getDriverName();
    $tables = [];
    try {
        if ($driver === 'pgsql') {
            $rows = $db->select("SELECT tablename FROM pg_tables WHERE schemaname='public' ORDER BY tablename");
            $tables = array_column($rows, 'tablename');
        } else {
            $rows = $db->select("SHOW TABLES");
            $tables = array_map('current', array_map('get_object_vars', $rows));
        }
    } catch (\Throwable $e) { $tables = ['DB query failed: ' . $e->getMessage()]; }

    $checks = [
        'campus_students'       => in_array('campus_students', $tables),
        'campus_students.college_admin_id' => in_array('campus_students', $tables) &&
            \Illuminate\Support\Facades\Schema::hasColumn('campus_students', 'college_admin_id'),
        'college_admins'        => in_array('college_admins', $tables),
        'college_admins.logo'   => in_array('college_admins', $tables) &&
            \Illuminate\Support\Facades\Schema::hasColumn('college_admins', 'logo'),
        'campus_enrollments'    => in_array('campus_enrollments', $tables),
        'campus_domains'        => in_array('campus_domains', $tables),
        'sessions'              => in_array('sessions', $tables),
        'courses'               => in_array('courses', $tables),
        'user_notifications'    => in_array('user_notifications', $tables),
        'college_exams'         => in_array('college_exams', $tables),
        'college_exam_questions' => in_array('college_exam_questions', $tables),
        'college_exam_attempts' => in_array('college_exam_attempts', $tables),
        'college_exam_answers'  => in_array('college_exam_answers', $tables),
    ];

    // Which migrations have run
    $ranMigrations = [];
    try {
        $rows = $db->select("SELECT migration FROM migrations ORDER BY id DESC LIMIT 30");
        $ranMigrations = array_column($rows, 'migration');
    } catch (\Throwable $e) { $ranMigrations = ['migrations table error: ' . $e->getMessage()]; }

    $latestLog = '';
    try {
        $logFile = storage_path('logs/laravel.log');
        if (file_exists($logFile)) {
            $lines = file($logFile);
            $last = array_slice($lines, -80);
            $latestLog = implode('', $last);
        }
    } catch (\Throwable $e) { $latestLog = 'Log unreadable: ' . $e->getMessage(); }

    $cfg = [
        'APP_ENV'        => config('app.env'),
        'APP_DEBUG'      => config('app.debug') ? 'true' : 'false',
        'DB_CONNECTION'  => config('database.default'),
        'SESSION_DRIVER' => config('session.driver'),
        'QUEUE_CONNECTION' => config('queue.default'),
    ];

    $html = '<html><head><meta charset=UTF-8><style>body{font-family:monospace;background:#0f172a;color:#e2e8f0;padding:24px;}
    h2{color:#34d399;} table{border-collapse:collapse;width:100%;}
    td,th{border:1px solid #334155;padding:6px 12px;text-align:left;}
    .ok{color:#34d399;font-weight:bold;} .fail{color:#f87171;font-weight:bold;}
    pre{background:#1e293b;padding:16px;border-radius:8px;overflow-x:auto;font-size:11px;max-height:500px;overflow-y:auto;}
    .btn{display:inline-block;padding:10px 20px;background:#059669;color:#fff;border-radius:8px;text-decoration:none;font-weight:bold;margin:4px;}
    </style></head><body>';
    $html .= '<h2>System Status — Learning Curve</h2>';
    $html .= '<p>Generated: ' . now()->toDateTimeString() . ' | DB Driver: <b>' . $driver . '</b></p>';

    // Action buttons
    $html .= '<p><a class="btn" href="/run-campus-setup">&#x26A1; RUN CAMPUS TABLE SETUP NOW</a> <a class="btn" href="/run-exam-setup" style="background:#7c3aed;">&#x1F4DD; RUN EXAM SYSTEM SETUP</a></p>';

    $html .= '<h2>Config</h2><table><tr><th>Key</th><th>Value</th></tr>';
    foreach ($cfg as $k => $v) $html .= "<tr><td>$k</td><td>$v</td></tr>";
    $html .= '</table>';
    $html .= '<h2>Critical Table Checks</h2><table><tr><th>Check</th><th>Status</th></tr>';
    foreach ($checks as $k => $v) $html .= "<tr><td>$k</td><td class='" . ($v ? 'ok' : 'fail') . "'>" . ($v ? '&#x2705; OK' : '&#x274C; MISSING') . "</td></tr>";
    $html .= '</table>';
    $html .= '<h2>Recent Migrations Run (' . count($ranMigrations) . ')</h2><pre>' . htmlspecialchars(implode("\n", $ranMigrations)) . '</pre>';
    $html .= '<h2>All Tables (' . count($tables) . ')</h2><p>' . implode(', ', $tables) . '</p>';
    $html .= '<h2>Last 80 Log Lines</h2><pre>' . htmlspecialchars($latestLog ?: 'No log file found (logs go to stderr on Render — check Render dashboard logs)') . '</pre>';
    $html .= '</body></html>';

    return response($html, 200)->header('Content-Type', 'text/html');
})->name('sys.status');

// ── One-time campus table setup (bypasses artisan migrate) ───────────────────
Route::get('/run-campus-setup', function () {
    $log = [];
    $db  = \Illuminate\Support\Facades\DB::connection();

    $run = function(string $label, callable $fn) use (&$log) {
        try {
            $fn();
            $log[] = "✅ $label";
        } catch (\Throwable $e) {
            $log[] = "❌ $label — " . $e->getMessage();
        }
    };

    // 1. campus_domains
    $run('campus_domains table', function() use ($db) {
        $db->statement('CREATE TABLE IF NOT EXISTS campus_domains (
            id BIGSERIAL PRIMARY KEY,
            domain VARCHAR(255) NOT NULL UNIQUE,
            college_name VARCHAR(255) NOT NULL,
            is_active BOOLEAN NOT NULL DEFAULT true,
            created_at TIMESTAMP,
            updated_at TIMESTAMP
        )');
    });

    // 2. college_admins
    $run('college_admins table', function() use ($db) {
        $db->statement('CREATE TABLE IF NOT EXISTS college_admins (
            id BIGSERIAL PRIMARY KEY,
            college_name VARCHAR(255) NOT NULL,
            email VARCHAR(255) NOT NULL UNIQUE,
            password VARCHAR(255) NOT NULL,
            phone VARCHAR(255),
            address VARCHAR(500),
            website VARCHAR(255),
            logo VARCHAR(255),
            contact_person VARCHAR(255),
            domain VARCHAR(255),
            status VARCHAR(50) NOT NULL DEFAULT \'pending\',
            notes TEXT,
            remember_token VARCHAR(100),
            created_at TIMESTAMP,
            updated_at TIMESTAMP
        )');
    });

    // 3. campus_students
    $run('campus_students table', function() use ($db) {
        $db->statement('CREATE TABLE IF NOT EXISTS campus_students (
            id BIGSERIAL PRIMARY KEY,
            name VARCHAR(255) NOT NULL,
            college_email VARCHAR(255) NOT NULL UNIQUE,
            password VARCHAR(255) NOT NULL,
            college_name VARCHAR(255),
            student_id VARCHAR(50),
            department VARCHAR(100),
            semester VARCHAR(20),
            phone VARCHAR(20),
            status VARCHAR(20) NOT NULL DEFAULT \'pending\',
            rejection_reason TEXT,
            approved_at TIMESTAMP,
            approved_by BIGINT,
            otp VARCHAR(10),
            otp_expires_at TIMESTAMP,
            email_verified BOOLEAN NOT NULL DEFAULT false,
            college_admin_id BIGINT,
            remember_token VARCHAR(100),
            created_at TIMESTAMP,
            updated_at TIMESTAMP
        )');
    });

    // 3a. Add college_admin_id if campus_students already existed without it
    $run('campus_students.college_admin_id column', function() use ($db) {
        $exists = $db->selectOne("SELECT 1 FROM information_schema.columns WHERE table_name='campus_students' AND column_name='college_admin_id'");
        if (!$exists) {
            $db->statement('ALTER TABLE campus_students ADD COLUMN IF NOT EXISTS college_admin_id BIGINT');
        }
    });

    // 4. campus_enrollments
    $run('campus_enrollments table', function() use ($db) {
        $db->statement('CREATE TABLE IF NOT EXISTS campus_enrollments (
            id BIGSERIAL PRIMARY KEY,
            campus_student_id BIGINT NOT NULL,
            course_id BIGINT NOT NULL,
            progress INTEGER NOT NULL DEFAULT 0,
            completed_at TIMESTAMP,
            created_at TIMESTAMP,
            updated_at TIMESTAMP,
            UNIQUE(campus_student_id, course_id)
        )');
    });

    // 5. user_notifications
    $run('user_notifications table', function() use ($db) {
        $db->statement('CREATE TABLE IF NOT EXISTS user_notifications (
            id BIGSERIAL PRIMARY KEY,
            user_id BIGINT NOT NULL,
            type VARCHAR(50) NOT NULL DEFAULT \'info\',
            title VARCHAR(255) NOT NULL,
            message TEXT NOT NULL,
            icon VARCHAR(100) NOT NULL DEFAULT \'fa-bell\',
            color VARCHAR(50) NOT NULL DEFAULT \'emerald\',
            link VARCHAR(255),
            is_read BOOLEAN NOT NULL DEFAULT false,
            read_at TIMESTAMP,
            sent_by BIGINT,
            created_at TIMESTAMP,
            updated_at TIMESTAMP
        )');
        $db->statement('CREATE INDEX IF NOT EXISTS idx_user_notifications_user_read ON user_notifications (user_id, is_read)');
    });

    // 5a. technical_reports (Technical Support Team Panel)
    $run('technical_reports table', function() use ($db) {
        $db->statement('CREATE TABLE IF NOT EXISTS technical_reports (
            id BIGSERIAL PRIMARY KEY,
            user_id BIGINT NOT NULL REFERENCES users(id) ON DELETE CASCADE,
            title VARCHAR(200) NOT NULL,
            description TEXT NOT NULL,
            screenshot_path VARCHAR(255),
            page_url VARCHAR(500),
            browser VARCHAR(100),
            device_type VARCHAR(20),
            status VARCHAR(30) NOT NULL DEFAULT \'pending\',
            priority VARCHAR(20) NOT NULL DEFAULT \'medium\',
            admin_notes TEXT,
            assigned_to BIGINT REFERENCES users(id) ON DELETE SET NULL,
            started_at TIMESTAMP,
            solved_at TIMESTAMP,
            created_at TIMESTAMP,
            updated_at TIMESTAMP
        )');
        $db->statement('CREATE INDEX IF NOT EXISTS idx_tech_reports_status ON technical_reports (status)');
        $db->statement('CREATE INDEX IF NOT EXISTS idx_tech_reports_user ON technical_reports (user_id)');
    });

    // 5b. technical_report_updates (history log)
    $run('technical_report_updates table', function() use ($db) {
        $db->statement('CREATE TABLE IF NOT EXISTS technical_report_updates (
            id BIGSERIAL PRIMARY KEY,
            report_id BIGINT NOT NULL REFERENCES technical_reports(id) ON DELETE CASCADE,
            old_status VARCHAR(30),
            new_status VARCHAR(30) NOT NULL,
            note TEXT,
            changed_by BIGINT REFERENCES users(id) ON DELETE SET NULL,
            created_at TIMESTAMP,
            updated_at TIMESTAMP
        )');
        $db->statement('CREATE INDEX IF NOT EXISTS idx_tech_report_updates_report ON technical_report_updates (report_id)');
    });

    // College Exam System tables
    $run('college_exams table', function() use ($db) {
        $db->statement("CREATE TABLE IF NOT EXISTS college_exams (
            id BIGSERIAL PRIMARY KEY,
            college_admin_id BIGINT NOT NULL REFERENCES college_admins(id) ON DELETE CASCADE,
            title VARCHAR(200) NOT NULL,
            subject VARCHAR(100),
            description TEXT,
            exam_date DATE NOT NULL,
            start_time TIME NOT NULL,
            duration_minutes SMALLINT NOT NULL DEFAULT 60,
            total_marks INTEGER NOT NULL DEFAULT 100,
            status VARCHAR(30) NOT NULL DEFAULT 'scheduled',
            faculty_name VARCHAR(255),
            principal_name VARCHAR(255),
            live_at TIMESTAMP,
            closed_at TIMESTAMP,
            results_published_at TIMESTAMP,
            created_at TIMESTAMP,
            updated_at TIMESTAMP
        )");
        $db->statement('CREATE INDEX IF NOT EXISTS idx_college_exams_college_status ON college_exams (college_admin_id, status)');
    });

    $run('college_exam_questions table', function() use ($db) {
        $db->statement("CREATE TABLE IF NOT EXISTS college_exam_questions (
            id BIGSERIAL PRIMARY KEY,
            exam_id BIGINT NOT NULL REFERENCES college_exams(id) ON DELETE CASCADE,
            type VARCHAR(20) NOT NULL,
            question TEXT NOT NULL,
            option_a VARCHAR(500),
            option_b VARCHAR(500),
            option_c VARCHAR(500),
            option_d VARCHAR(500),
            correct_answer TEXT,
            marks INTEGER NOT NULL DEFAULT 1,
            \"order\" INTEGER NOT NULL DEFAULT 0,
            created_at TIMESTAMP,
            updated_at TIMESTAMP
        )");
    });

    $run('college_exam_attempts table', function() use ($db) {
        $db->statement("CREATE TABLE IF NOT EXISTS college_exam_attempts (
            id BIGSERIAL PRIMARY KEY,
            exam_id BIGINT NOT NULL REFERENCES college_exams(id) ON DELETE CASCADE,
            campus_student_id BIGINT NOT NULL REFERENCES campus_students(id) ON DELETE CASCADE,
            started_at TIMESTAMP,
            submitted_at TIMESTAMP,
            auto_submitted BOOLEAN NOT NULL DEFAULT false,
            total_score INTEGER NOT NULL DEFAULT 0,
            status VARCHAR(20) NOT NULL DEFAULT 'in_progress',
            created_at TIMESTAMP,
            updated_at TIMESTAMP,
            UNIQUE(exam_id, campus_student_id)
        )");
        $db->statement('CREATE INDEX IF NOT EXISTS idx_exam_attempts_exam ON college_exam_attempts (exam_id)');
    });

    $run('college_exam_answers table', function() use ($db) {
        $db->statement("CREATE TABLE IF NOT EXISTS college_exam_answers (
            id BIGSERIAL PRIMARY KEY,
            attempt_id BIGINT NOT NULL REFERENCES college_exam_attempts(id) ON DELETE CASCADE,
            question_id BIGINT NOT NULL REFERENCES college_exam_questions(id) ON DELETE CASCADE,
            answer_text TEXT,
            selected_option VARCHAR(2),
            is_correct BOOLEAN NOT NULL DEFAULT false,
            marks_awarded INTEGER NOT NULL DEFAULT 0,
            created_at TIMESTAMP,
            updated_at TIMESTAMP,
            UNIQUE(attempt_id, question_id)
        )");
    });

    // 5c. scheduled_payments (auto payments)
    $run('scheduled_payments table', function() use ($db) {
        $db->statement('CREATE TABLE IF NOT EXISTS scheduled_payments (
            id BIGSERIAL PRIMARY KEY,
            name VARCHAR(200) NOT NULL,
            amount DECIMAL(12,2) NOT NULL DEFAULT 0,
            day_of_month SMALLINT NOT NULL DEFAULT 1,
            payment_time TIME,
            recipient VARCHAR(255),
            description TEXT,
            recurring BOOLEAN NOT NULL DEFAULT true,
            category VARCHAR(60) DEFAULT \'other\',
            is_active BOOLEAN NOT NULL DEFAULT true,
            last_run_at TIMESTAMP,
            next_run_at TIMESTAMP,
            created_by BIGINT,
            created_at TIMESTAMP,
            updated_at TIMESTAMP
        )');
    });

    // 6. Mark all campus migrations as done in migrations table so artisan doesn't retry
    $migrations = [
        '2026_10_25_000001_add_indexes_to_content_tables',
        '2026_11_25_000001_create_campus_tables',
        '2026_11_26_000001_create_college_admins_table',
        '2026_11_27_000001_create_notifications_table',
        '2026_11_30_000001_ensure_college_admin_id_on_campus_students',
        '2026_11_30_100001_update_finance_balance_to_200000',
        '2026_11_30_200001_add_auto_payment_fields',
        '2026_12_02_000001_create_all_campus_tables_safe',
        '2026_12_15_000001_create_scheduled_payments_table',
        '2026_12_20_000001_create_technical_reports_table',
        '2026_12_22_000001_create_college_exams_system',
    ];
    $maxBatch = $db->selectOne('SELECT COALESCE(MAX(batch), 0) + 1 AS b FROM migrations')->b;
    foreach ($migrations as $m) {
        $run("Mark migration $m", function() use ($db, $m, $maxBatch) {
            $exists = $db->selectOne("SELECT 1 FROM migrations WHERE migration = ?", [$m]);
            if (!$exists) {
                $db->table('migrations')->insert(['migration' => $m, 'batch' => $maxBatch]);
            }
        });
    }

    // 7. Run finance_transactions columns (2026_11_30_200001)
    $run('finance_transactions extra columns', function() use ($db) {
        $cols = ['category' => "ALTER TABLE finance_transactions ADD COLUMN IF NOT EXISTS category VARCHAR(60)",
                 'is_scheduled' => "ALTER TABLE finance_transactions ADD COLUMN IF NOT EXISTS is_scheduled BOOLEAN NOT NULL DEFAULT false",
                 'scheduled_at' => "ALTER TABLE finance_transactions ADD COLUMN IF NOT EXISTS scheduled_at TIMESTAMP",
                 'schedule_type' => "ALTER TABLE finance_transactions ADD COLUMN IF NOT EXISTS schedule_type VARCHAR(20)",
                 'receipt_number' => "ALTER TABLE finance_transactions ADD COLUMN IF NOT EXISTS receipt_number VARCHAR(50)"];
        foreach ($cols as $col => $sql) {
            try { $db->statement($sql); } catch (\Throwable $e) { /* already exists */ }
        }
    });

    $html = '<html><head><meta charset=UTF-8><style>body{font-family:monospace;background:#0f172a;color:#e2e8f0;padding:24px;line-height:1.8;}
    h2{color:#34d399;} .ok{color:#34d399;} .fail{color:#f87171;}
    .btn{display:inline-block;padding:10px 20px;background:#059669;color:#fff;border-radius:8px;text-decoration:none;font-weight:bold;margin:8px 4px;}
    </style></head><body>';
    $html .= '<h2>&#x26A1; Campus Setup Complete</h2>';
    foreach ($log as $line) {
        $cls = str_starts_with($line, '✅') ? 'ok' : 'fail';
        $html .= "<p class='$cls'>" . htmlspecialchars($line) . "</p>";
    }
    $html .= '<p><a class="btn" href="/sys-status">&#x1F504; Refresh Status</a><a class="btn" href="/admin/campus" style="background:#7c3aed;">&#x1F3EB; Admin Campus</a><a class="btn" href="/college/login" style="background:#1d4ed8;">&#x1F3DB; College Login</a></p>';
    $html .= '</body></html>';

    return response($html)->header('Content-Type', 'text/html');
})->name('campus.setup');

// ── College Exam System Setup (creates tables if not exist) ──────────────────
Route::get('/run-exam-setup', function () {
    $log = [];
    $db  = \Illuminate\Support\Facades\DB::connection();
    $driver = $db->getDriverName();

    $run = function(string $label, callable $fn) use (&$log) {
        try { $fn(); $log[] = "✅ $label"; }
        catch (\Throwable $e) { $log[] = "❌ $label — " . $e->getMessage(); }
    };

    // 1. college_exams
    $run('college_exams table', function() use ($db, $driver) {
        if ($driver === 'pgsql') {
            $db->statement("CREATE TABLE IF NOT EXISTS college_exams (
                id BIGSERIAL PRIMARY KEY,
                college_admin_id BIGINT NOT NULL,
                title VARCHAR(200) NOT NULL,
                subject VARCHAR(100),
                description TEXT,
                exam_date DATE NOT NULL,
                start_time TIME NOT NULL,
                duration_minutes SMALLINT NOT NULL DEFAULT 60,
                total_marks INTEGER NOT NULL DEFAULT 100,
                status VARCHAR(30) NOT NULL DEFAULT 'scheduled',
                faculty_name VARCHAR(255),
                principal_name VARCHAR(255),
                live_at TIMESTAMP,
                closed_at TIMESTAMP,
                results_published_at TIMESTAMP,
                created_at TIMESTAMP,
                updated_at TIMESTAMP
            )");
            $db->statement("CREATE INDEX IF NOT EXISTS idx_college_exams_caid ON college_exams (college_admin_id, status)");
        } else {
            $db->statement("CREATE TABLE IF NOT EXISTS college_exams (
                id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
                college_admin_id BIGINT UNSIGNED NOT NULL,
                title VARCHAR(200) NOT NULL,
                subject VARCHAR(100) NULL,
                description TEXT NULL,
                exam_date DATE NOT NULL,
                start_time TIME NOT NULL,
                duration_minutes SMALLINT UNSIGNED NOT NULL DEFAULT 60,
                total_marks INT UNSIGNED NOT NULL DEFAULT 100,
                status VARCHAR(30) NOT NULL DEFAULT 'scheduled',
                faculty_name VARCHAR(255) NULL,
                principal_name VARCHAR(255) NULL,
                live_at TIMESTAMP NULL,
                closed_at TIMESTAMP NULL,
                results_published_at TIMESTAMP NULL,
                created_at TIMESTAMP NULL,
                updated_at TIMESTAMP NULL,
                INDEX (college_admin_id, status)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
        }
    });

    // 2. college_exam_questions
    $run('college_exam_questions table', function() use ($db, $driver) {
        if ($driver === 'pgsql') {
            $db->statement("CREATE TABLE IF NOT EXISTS college_exam_questions (
                id BIGSERIAL PRIMARY KEY,
                exam_id BIGINT NOT NULL,
                type VARCHAR(20) NOT NULL,
                question TEXT NOT NULL,
                option_a VARCHAR(500),
                option_b VARCHAR(500),
                option_c VARCHAR(500),
                option_d VARCHAR(500),
                correct_answer TEXT,
                marks INTEGER NOT NULL DEFAULT 1,
                \"order\" INTEGER NOT NULL DEFAULT 0,
                created_at TIMESTAMP,
                updated_at TIMESTAMP
            )");
        } else {
            $db->statement("CREATE TABLE IF NOT EXISTS college_exam_questions (
                id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
                exam_id BIGINT UNSIGNED NOT NULL,
                type VARCHAR(20) NOT NULL,
                question TEXT NOT NULL,
                option_a VARCHAR(500) NULL,
                option_b VARCHAR(500) NULL,
                option_c VARCHAR(500) NULL,
                option_d VARCHAR(500) NULL,
                correct_answer TEXT NULL,
                marks INT UNSIGNED NOT NULL DEFAULT 1,
                `order` INT UNSIGNED NOT NULL DEFAULT 0,
                created_at TIMESTAMP NULL,
                updated_at TIMESTAMP NULL
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
        }
    });

    // 3. college_exam_attempts
    $run('college_exam_attempts table', function() use ($db, $driver) {
        if ($driver === 'pgsql') {
            $db->statement("CREATE TABLE IF NOT EXISTS college_exam_attempts (
                id BIGSERIAL PRIMARY KEY,
                exam_id BIGINT NOT NULL,
                campus_student_id BIGINT NOT NULL,
                started_at TIMESTAMP,
                submitted_at TIMESTAMP,
                auto_submitted BOOLEAN NOT NULL DEFAULT false,
                total_score INTEGER NOT NULL DEFAULT 0,
                status VARCHAR(20) NOT NULL DEFAULT 'in_progress',
                created_at TIMESTAMP,
                updated_at TIMESTAMP,
                UNIQUE(exam_id, campus_student_id)
            )");
        } else {
            $db->statement("CREATE TABLE IF NOT EXISTS college_exam_attempts (
                id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
                exam_id BIGINT UNSIGNED NOT NULL,
                campus_student_id BIGINT UNSIGNED NOT NULL,
                started_at TIMESTAMP NULL,
                submitted_at TIMESTAMP NULL,
                auto_submitted TINYINT(1) NOT NULL DEFAULT 0,
                total_score INT UNSIGNED NOT NULL DEFAULT 0,
                status VARCHAR(20) NOT NULL DEFAULT 'in_progress',
                created_at TIMESTAMP NULL,
                updated_at TIMESTAMP NULL,
                UNIQUE KEY (exam_id, campus_student_id)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
        }
    });

    // 4. college_exam_answers
    $run('college_exam_answers table', function() use ($db, $driver) {
        if ($driver === 'pgsql') {
            $db->statement("CREATE TABLE IF NOT EXISTS college_exam_answers (
                id BIGSERIAL PRIMARY KEY,
                attempt_id BIGINT NOT NULL,
                question_id BIGINT NOT NULL,
                answer_text TEXT,
                selected_option VARCHAR(2),
                is_correct BOOLEAN NOT NULL DEFAULT false,
                marks_awarded INTEGER NOT NULL DEFAULT 0,
                created_at TIMESTAMP,
                updated_at TIMESTAMP,
                UNIQUE(attempt_id, question_id)
            )");
        } else {
            $db->statement("CREATE TABLE IF NOT EXISTS college_exam_answers (
                id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
                attempt_id BIGINT UNSIGNED NOT NULL,
                question_id BIGINT UNSIGNED NOT NULL,
                answer_text TEXT NULL,
                selected_option VARCHAR(2) NULL,
                is_correct TINYINT(1) NOT NULL DEFAULT 0,
                marks_awarded INT UNSIGNED NOT NULL DEFAULT 0,
                created_at TIMESTAMP NULL,
                updated_at TIMESTAMP NULL,
                UNIQUE KEY (attempt_id, question_id)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
        }
    });

    // 5. Add logo column to college_admins
    $run('college_admins.logo column', function() use ($db, $driver) {
        if ($driver === 'pgsql') {
            $e = $db->selectOne("SELECT 1 FROM information_schema.columns WHERE table_name='college_admins' AND column_name='logo'");
            if (!$e) $db->statement("ALTER TABLE college_admins ADD COLUMN logo VARCHAR(255)");
        } else {
            try { $db->statement("ALTER TABLE college_admins ADD COLUMN logo VARCHAR(255) NULL AFTER password"); }
            catch (\Throwable $e) { /* already exists */ }
        }
    });

    // 6. Mark migration
    $run('Mark 2026_12_22_000001_create_college_exams_system', function() use ($db) {
        $m = '2026_12_22_000001_create_college_exams_system';
        $b = $db->selectOne('SELECT COALESCE(MAX(batch),0)+1 AS b FROM migrations')->b;
        if (!$db->selectOne("SELECT 1 FROM migrations WHERE migration=?", [$m])) {
            $db->table('migrations')->insert(['migration' => $m, 'batch' => $b]);
        }
    });

    $html = '<html><head><meta charset=UTF-8><style>body{font-family:monospace;background:#0f172a;color:#e2e8f0;padding:24px;line-height:1.8;}h2{color:#a78bfa;}.ok{color:#34d399;}.fail{color:#f87171;}.btn{display:inline-block;padding:10px 20px;background:#7c3aed;color:#fff;border-radius:8px;text-decoration:none;font-weight:bold;margin:8px 4px;}</style></head><body>';
    $html .= '<h2>📝 College Exam System Setup</h2>';
    foreach ($log as $line) {
        $cls = str_starts_with($line, '✅') ? 'ok' : 'fail';
        $html .= "<p class='$cls'>" . htmlspecialchars($line) . "</p>";
    }
    $html .= '<p><a class="btn" href="/sys-status">🔄 System Status</a><a class="btn" href="/college/login" style="background:#4f46e5;">🏛️ College Login</a><a class="btn" href="/campus/login" style="background:#059669;">🎓 Campus Login</a></p>';
    $html .= '</body></html>';
    return response($html)->header('Content-Type', 'text/html');
})->name('exam.setup');

// ── Course Feedback Table Setup ──────────────────────────────────────────────
Route::get('/run-feedback-setup', function () {
    $db = \Illuminate\Support\Facades\DB::connection();
    $driver = $db->getDriverName();
    $log = [];
    $run = function(string $label, callable $fn) use (&$log) {
        try { $fn(); $log[] = "✅ $label"; } catch (\Throwable $e) { $log[] = "❌ $label — " . $e->getMessage(); }
    };

    $run('course_feedbacks table', function() use ($db, $driver) {
        if ($driver === 'pgsql') {
            $db->statement("CREATE TABLE IF NOT EXISTS course_feedbacks (
                id BIGSERIAL PRIMARY KEY,
                user_id BIGINT NOT NULL REFERENCES users(id) ON DELETE CASCADE,
                course_id BIGINT NOT NULL REFERENCES courses(id) ON DELETE CASCADE,
                emoji_rating SMALLINT NOT NULL,
                comment TEXT,
                created_at TIMESTAMP,
                updated_at TIMESTAMP,
                UNIQUE(user_id, course_id)
            )");
        } else {
            $db->statement("CREATE TABLE IF NOT EXISTS course_feedbacks (
                id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
                user_id BIGINT UNSIGNED NOT NULL,
                course_id BIGINT UNSIGNED NOT NULL,
                emoji_rating TINYINT UNSIGNED NOT NULL,
                comment TEXT NULL,
                created_at TIMESTAMP NULL,
                updated_at TIMESTAMP NULL,
                UNIQUE KEY unique_user_course (user_id, course_id)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
        }
    });

    $run('Mark feedback migration', function() use ($db) {
        $m = '2024_01_14_create_course_feedbacks_table';
        $b = $db->selectOne('SELECT COALESCE(MAX(batch),0)+1 AS b FROM migrations')->b;
        if (!$db->selectOne("SELECT 1 FROM migrations WHERE migration=?", [$m])) {
            $db->table('migrations')->insert(['migration' => $m, 'batch' => $b]);
        }
    });

    $html = '<html><head><meta charset=UTF-8><style>body{font-family:monospace;background:#0f172a;color:#e2e8f0;padding:24px;line-height:1.8;}h2{color:#34d399;}.ok{color:#34d399;}.fail{color:#f87171;}.btn{display:inline-block;padding:10px 20px;background:#059669;color:#fff;border-radius:8px;text-decoration:none;font-weight:bold;margin:4px;}</style></head><body>';
    $html .= '<h2>💬 Feedback System Setup</h2>';
    foreach ($log as $line) { $cls = str_starts_with($line,'✅') ? 'ok' : 'fail'; $html .= "<p class='$cls'>".htmlspecialchars($line)."</p>"; }
    $html .= '<p><a class="btn" href="/sys-status">🔄 System Status</a><a class="btn" href="/admin/feedbacks" style="background:#7c3aed;">📊 View Feedbacks</a></p>';
    $html .= '</body></html>';
    return response($html)->header('Content-Type', 'text/html');
})->name('feedback.setup');

// ── Admin Authentication (separate from student login) ────────────────────────
Route::get('/admin/login',  [\App\Http\Controllers\AdminAuthController::class, 'showLogin'])->name('admin.login');
Route::post('/admin/login', [\App\Http\Controllers\AdminAuthController::class, 'login'])->name('admin.login.post');
Route::post('/admin/logout', [\App\Http\Controllers\AdminAuthController::class, 'logout'])
    ->middleware('auth')
    ->name('admin.logout');

// ── Staff Dedicated Login ─────────────────────────────────────────────────────
Route::get('/staff/login',  [\App\Http\Controllers\StaffAuthController::class, 'showLogin'])->name('staff.login');
Route::post('/staff/login', [\App\Http\Controllers\StaffAuthController::class, 'login'])->name('staff.login.post');
Route::post('/staff/logout',[\App\Http\Controllers\StaffAuthController::class, 'logout'])->name('staff.logout');

// ── Finance Dedicated Login ───────────────────────────────────────────────────
Route::get('/finance/login',  [\App\Http\Controllers\FinanceAuthController::class, 'showLogin'])->name('finance.login');
Route::post('/finance/login', [\App\Http\Controllers\FinanceAuthController::class, 'login'])->name('finance.login.post');
Route::post('/finance/logout',[\App\Http\Controllers\FinanceAuthController::class, 'logout'])->name('finance.logout');

// Guest only
Route::middleware('guest')->group(function () {
    Route::get('/login',     [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login',    [AuthController::class, 'login']);
    Route::get('/register',  [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);

    // Forgot Password / OTP
    Route::get('/forgot-password',       [App\Http\Controllers\ForgotPasswordController::class, 'showEmailForm'])->name('password.forgot');
    Route::post('/forgot-password',      [App\Http\Controllers\ForgotPasswordController::class, 'sendOtp'])->name('password.send-otp');
    Route::get('/verify-otp',            [App\Http\Controllers\ForgotPasswordController::class, 'showOtpForm'])->name('password.otp.form');
    Route::post('/verify-otp',           [App\Http\Controllers\ForgotPasswordController::class, 'verifyOtp'])->name('password.otp.verify');
    Route::post('/resend-otp',           [App\Http\Controllers\ForgotPasswordController::class, 'resendOtp'])->name('password.otp.resend');
    Route::get('/reset-password',        [App\Http\Controllers\ForgotPasswordController::class, 'showResetForm'])->name('password.reset.form');
    Route::post('/reset-password',       [App\Http\Controllers\ForgotPasswordController::class, 'resetPassword'])->name('password.reset');
});

// Authenticated
Route::middleware('auth')->group(function () {
    Route::get('/dashboard',                          [AuthController::class, 'dashboard'])->name('dashboard');
    Route::post('/logout',                            [AuthController::class, 'logout'])->name('logout');
    Route::post('/courses/{course}/enroll',           [CourseController::class, 'enroll'])->name('courses.enroll');
    Route::post('/courses/{course}/unenroll',         [CourseController::class, 'unenroll'])->name('courses.unenroll');
    Route::get('/my-courses',                         [CourseController::class, 'myCourses'])->name('courses.mine');
    Route::get('/tasks',                              [StudentTaskController::class, 'index'])->name('tasks.index');
    Route::get('/tasks/{task}',                       [StudentTaskController::class, 'show'])->name('tasks.show');
    Route::post('/tasks/{task}/submit',               [StudentTaskController::class, 'submit'])->name('tasks.submit');
    Route::get('/profile',                            [App\Http\Controllers\ProfileController::class, 'show'])->name('profile');
    Route::get('/settings',                           [App\Http\Controllers\ProfileController::class, 'show'])->name('settings');
    Route::post('/profile',                           [App\Http\Controllers\ProfileController::class, 'update'])->name('profile.update');
    Route::post('/profile/date-password',             [App\Http\Controllers\ProfileController::class, 'addDatePassword'])->name('profile.date-password.add');
    Route::post('/profile/date-password/{datePassword}/toggle', [App\Http\Controllers\ProfileController::class, 'toggleDatePassword'])->name('profile.date-password.toggle');
    Route::delete('/profile/date-password/{datePassword}',      [App\Http\Controllers\ProfileController::class, 'deleteDatePassword'])->name('profile.date-password.delete');

    // User Data Report & Email Export (legacy direct routes kept for compatibility)
    Route::get('/profile/download-data', [\App\Http\Controllers\UserDataExportController::class, 'downloadData'])->name('profile.data.download');
    Route::post('/profile/email-data',   [\App\Http\Controllers\UserDataExportController::class, 'emailData'])->name('profile.data.email');

    // Background Export Tracker (user + admin both use this)
    Route::post('/data-export/start',            [\App\Http\Controllers\DataExportTrackerController::class, 'startExport'])->name('data.export.start');
    Route::get('/data-export/history',           [\App\Http\Controllers\DataExportTrackerController::class, 'history'])->name('data.export.history');
    Route::get('/data-export/{dataExport}/file', [\App\Http\Controllers\DataExportTrackerController::class, 'downloadFile'])->name('data.export.file.download');

    // Help Center (student)
    Route::get('/help',                     [\App\Http\Controllers\HelpCenterController::class, 'index'])->name('help.index');
    Route::post('/help/tickets',            [\App\Http\Controllers\HelpCenterController::class, 'store'])->name('help.store');
    Route::get('/help/tickets/{ticket}',    [\App\Http\Controllers\HelpCenterController::class, 'show'])->name('help.ticket');
    Route::post('/help/tickets/{ticket}/reply', [\App\Http\Controllers\HelpCenterController::class, 'reply'])->name('help.reply');

    // Progress Tracker
    Route::get('/progress', [\App\Http\Controllers\ProgressController::class, 'index'])->name('progress.index');

    // Certificates & Demo Certificates
    Route::get('/my-certificates',                         [\App\Http\Controllers\CertificateController::class, 'myCertificates'])->name('certificates.mine');
    Route::post('/courses/{course}/complete-video',        [\App\Http\Controllers\CertificateController::class, 'completeVideo'])->name('courses.complete-video');
    Route::get('/certificates/{course}/view',     [\App\Http\Controllers\CertificateController::class, 'view'])->name('certificates.view');
    Route::get('/certificates/{course}/download', [\App\Http\Controllers\CertificateController::class, 'download'])->name('certificates.download');
    Route::get('/demo-certificates',              [\App\Http\Controllers\CertificateController::class, 'demoIndex'])->name('certificates.demo');
    Route::get('/demo-certificates/{type}/view',     [\App\Http\Controllers\CertificateController::class, 'demoView'])->name('certificates.demo.view');
    Route::get('/demo-certificates/{type}/download', [\App\Http\Controllers\CertificateController::class, 'demoDownload'])->name('certificates.demo.download');

    // AI Chatbot
    Route::post('/ai-chat', [\App\Http\Controllers\AiChatController::class, 'ask'])->name('ai.chat');

    // Technical Issue Reports (user side)
    Route::get('/tech-reports',                       [\App\Http\Controllers\TechnicalReportController::class, 'index'])->name('tech-reports.index');
    Route::post('/tech-reports',                      [\App\Http\Controllers\TechnicalReportController::class, 'store'])->name('tech-reports.store');
    Route::get('/tech-reports/{report}',              [\App\Http\Controllers\TechnicalReportController::class, 'show'])->name('tech-reports.show');
    Route::post('/tech-reports/{report}/note',        [\App\Http\Controllers\TechnicalReportController::class, 'addNote'])->name('tech-reports.note');

    // Notifications (user side)
    Route::get('/notifications/count',    [\App\Http\Controllers\NotificationController::class, 'count'])->name('notifications.count');
    Route::get('/notifications/fetch',    [\App\Http\Controllers\NotificationController::class, 'fetch'])->name('notifications.fetch');
    Route::post('/notifications/read',    [\App\Http\Controllers\NotificationController::class, 'markRead'])->name('notifications.read');
    Route::post('/notifications/read-all',[\App\Http\Controllers\NotificationController::class, 'markAllRead'])->name('notifications.read-all');

    // Course Feedback (student side)
    Route::post('/courses/{course}/feedback', [\App\Http\Controllers\FeedbackController::class, 'store'])->name('courses.feedback');

    // Team Internal WhatsApp Chat (Staff & Admin)
    Route::get('/team-chat',              [\App\Http\Controllers\StaffChatController::class, 'index'])->name('team-chat.index');
    Route::post('/team-chat/{user}/send', [\App\Http\Controllers\StaffChatController::class, 'send'])->name('team-chat.send');
    Route::get('/team-chat/{user}/poll',  [\App\Http\Controllers\StaffChatController::class, 'poll'])->name('team-chat.poll');

    // Live Chat (student)
    Route::get('/chat',                     [\App\Http\Controllers\ChatController::class, 'student'])->name('chat.student');
    Route::post('/chat/send',               [\App\Http\Controllers\ChatController::class, 'studentSend'])->name('chat.student.send');
    Route::get('/chat/poll',                [\App\Http\Controllers\ChatController::class, 'studentPoll'])->name('chat.student.poll');
    Route::post('/chat/close',              [\App\Http\Controllers\ChatController::class, 'studentClose'])->name('chat.student.close');
});

// ── Admin Panel Selection & Department Auth Gate ────────────────────────────
Route::middleware('auth')->prefix('admin')->group(function () {
    Route::get('/select-panel',     [\App\Http\Controllers\StaffController::class, 'panelSelect'])->name('admin.panel-select');
    Route::post('/verify-department', [\App\Http\Controllers\AdminAuthController::class, 'verifyDepartment'])->name('admin.verify-department');
    Route::get('/switch-department', [\App\Http\Controllers\AdminAuthController::class, 'switchDepartment'])->name('admin.switch-department');

    // Stop Impersonation — accessible while logged in as student
    Route::get('/impersonate/stop',  [\App\Http\Controllers\AdminImpersonateController::class, 'stopImpersonation'])->name('admin.impersonate.stop');
});

// Admin Department (requires active 'admin' department session)
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/',                                              [AdminController::class, 'dashboard'])->name('dashboard');
    Route::post('/change-password',                              [AdminController::class, 'changePassword'])->name('change-password');
    Route::get('/users',                                         [AdminController::class, 'users'])->name('users');
    Route::post('/users/bulk',                                   [AdminController::class, 'bulkUsers'])->name('users.bulk');
    Route::post('/users/sync-sheet',                             [AdminController::class, 'syncAllToSheet'])->name('users.sync-sheet');
    Route::get('/users/sheet-link',                              [AdminController::class, 'sheetLink'])->name('users.sheet-link');
    Route::get('/users/{user}/detail',                           [AdminController::class, 'getUserDetail'])->name('users.detail');
    Route::get('/users/{user}/edit',                             [AdminController::class, 'editUser'])->name('users.edit');
    Route::put('/users/{user}',                                  [AdminController::class, 'updateUser'])->name('users.update');
    Route::delete('/users/{user}',                               [AdminController::class, 'deleteUser'])->name('users.delete');
    Route::post('/users/{user}/toggle-block',                    [AdminController::class, 'toggleBlock'])->name('users.toggle-block');
    Route::get('/courses',                                       [AdminController::class, 'courses'])->name('courses');
    Route::post('/courses/bulk',                                 [AdminController::class, 'bulkCourses'])->name('courses.bulk');
    Route::get('/courses/create',                                [AdminController::class, 'createCourse'])->name('courses.create');
    Route::post('/courses',                                      [AdminController::class, 'storeCourse'])->name('courses.store');
    Route::get('/courses/{course}/edit',                         [AdminController::class, 'editCourse'])->name('courses.edit');
    Route::put('/courses/{course}',                              [AdminController::class, 'updateCourse'])->name('courses.update');
    Route::delete('/courses/{course}',                           [AdminController::class, 'deleteCourse'])->name('courses.delete');
    Route::post('/courses/{course}/toggle-publish',              [AdminController::class, 'togglePublish'])->name('courses.toggle');
    Route::get('/courses/{course}/tasks',                        [AdminTaskController::class, 'index'])->name('courses.tasks.index');
    Route::get('/courses/{course}/tasks/create',                 [AdminTaskController::class, 'create'])->name('courses.tasks.create');
    Route::post('/courses/{course}/tasks',                       [AdminTaskController::class, 'store'])->name('courses.tasks.store');
    Route::get('/tasks/{task}/edit',                             [AdminTaskController::class, 'edit'])->name('tasks.edit');
    Route::put('/tasks/{task}',                                  [AdminTaskController::class, 'update'])->name('tasks.update');
    Route::delete('/tasks/{task}',                               [AdminTaskController::class, 'destroy'])->name('tasks.delete');
    Route::get('/tasks/{task}/submissions',                      [AdminTaskController::class, 'submissions'])->name('tasks.submissions');
    Route::post('/submissions/{submission}/grade',               [AdminTaskController::class, 'grade'])->name('submissions.grade');
    // Announcements
    Route::get('/announcements',                                 [App\Http\Controllers\AnnouncementController::class, 'index'])->name('announcements');
    Route::get('/announcements/create',                          [App\Http\Controllers\AnnouncementController::class, 'create'])->name('announcements.create');
    Route::post('/announcements',                                [App\Http\Controllers\AnnouncementController::class, 'store'])->name('announcements.store');
    Route::get('/announcements/{a}/edit',                        [App\Http\Controllers\AnnouncementController::class, 'edit'])->name('announcements.edit');
    Route::put('/announcements/{a}',                             [App\Http\Controllers\AnnouncementController::class, 'update'])->name('announcements.update');
    Route::delete('/announcements/{a}',                          [App\Http\Controllers\AnnouncementController::class, 'destroy'])->name('announcements.destroy');
    Route::post('/announcements/{a}/toggle',                     [App\Http\Controllers\AnnouncementController::class, 'toggle'])->name('announcements.toggle');

    // Ads Management
    Route::resource('ads', AdminAdController::class);
    Route::post('/ads/{ad}/toggle',                              [AdminAdController::class, 'toggle'])->name('ads.toggle');

    // Mail Logs & Direct Mail
    Route::get('/mail-logs',     [\App\Http\Controllers\AdminMailController::class, 'index'])->name('mail-logs');
    Route::get('/mail-compose',  [\App\Http\Controllers\AdminMailController::class, 'compose'])->name('mail-compose');
    Route::post('/mail-compose', [\App\Http\Controllers\AdminMailController::class, 'send'])->name('mail-send');

    // Mail Inbox (Received mails from Gmail)
    Route::get('/inbox',                                   [\App\Http\Controllers\AdminInboxController::class, 'index'])->name('inbox');
    Route::get('/inbox/{threadId}',                        [\App\Http\Controllers\AdminInboxController::class, 'show'])->name('inbox.show');
    Route::post('/inbox/{threadId}/reply',                 [\App\Http\Controllers\AdminInboxController::class, 'reply'])->name('inbox.reply');
    Route::post('/inbox/mark-read',                        [\App\Http\Controllers\AdminInboxController::class, 'markRead'])->name('inbox.mark-read');

    // Enrollments
    Route::get('/enrollments',               [\App\Http\Controllers\AdminEnrollmentController::class, 'index'])->name('enrollments');
    Route::post('/enrollments',              [\App\Http\Controllers\AdminEnrollmentController::class, 'enroll'])->name('enrollments.store');
    Route::delete('/enrollments/unenroll',   [\App\Http\Controllers\AdminEnrollmentController::class, 'unenroll'])->name('enrollments.unenroll');

    // Certificates Management (Admin)
    Route::get('/certificates',                                      [\App\Http\Controllers\AdminCertificateController::class, 'index'])->name('certificates');
    Route::get('/certificates/{user}/{course}/view',                 [\App\Http\Controllers\AdminCertificateController::class, 'view'])->name('certificates.view');
    Route::get('/certificates/{user}/{course}/download',             [\App\Http\Controllers\AdminCertificateController::class, 'download'])->name('certificates.download');
    Route::post('/certificates/{user}/{course}/resend-email',        [\App\Http\Controllers\AdminCertificateController::class, 'resendEmail'])->name('certificates.resend-email');

    // Analytics
    Route::get('/analytics', [\App\Http\Controllers\AdminAnalyticsController::class, 'index'])->name('analytics');

    // Course Feedbacks (admin view)
    Route::get('/feedbacks', [\App\Http\Controllers\FeedbackController::class, 'adminIndex'])->name('feedbacks');

    // Activity Log
    Route::get('/activity-logs',   [\App\Http\Controllers\AdminActivityController::class, 'index'])->name('activity-logs');
    Route::delete('/activity-logs/clear', [\App\Http\Controllers\AdminActivityController::class, 'clear'])->name('activity-logs.clear');

    // Site Settings
    Route::get('/settings',  [\App\Http\Controllers\AdminSettingsController::class, 'index'])->name('settings');
    Route::post('/settings', [\App\Http\Controllers\AdminSettingsController::class, 'update'])->name('settings.update');
    Route::post('/settings/toggle-maintenance', [\App\Http\Controllers\AdminSettingsController::class, 'toggleMaintenance'])->name('settings.toggle-maintenance');

    // Master System & Finance Sheet Export (Send to akpatel2029@gmail.com & Direct Download)
    Route::get('/export-master',  [\App\Http\Controllers\AdminMasterExportController::class, 'downloadMasterData'])->name('export.master.download');
    Route::post('/email-master',   [\App\Http\Controllers\AdminMasterExportController::class, 'emailMasterData'])->name('export.master.email');

    // Support Tickets (admin)
    Route::get('/support',                                  [\App\Http\Controllers\AdminSupportController::class, 'index'])->name('support.index');
    Route::get('/support/{ticket}',                         [\App\Http\Controllers\AdminSupportController::class, 'show'])->name('support.show');
    Route::post('/support/{ticket}/reply',                  [\App\Http\Controllers\AdminSupportController::class, 'reply'])->name('support.reply');
    Route::post('/support/{ticket}/status',                 [\App\Http\Controllers\AdminSupportController::class, 'updateStatus'])->name('support.status');
    Route::post('/support/{ticket}/transfer',               [\App\Http\Controllers\StaffTicketController::class, 'transfer'])->name('support.transfer');
    Route::delete('/support/{ticket}',                      [\App\Http\Controllers\AdminSupportController::class, 'destroy'])->name('support.destroy');

    // Live Chat (admin)
    Route::get('/chat',                                     [\App\Http\Controllers\ChatController::class, 'adminIndex'])->name('chat.index');
    Route::get('/chat/{sessionId}',                         [\App\Http\Controllers\ChatController::class, 'adminShow'])->name('chat.show');
    Route::post('/chat/{sessionId}/send',                   [\App\Http\Controllers\ChatController::class, 'adminSend'])->name('chat.send');
    Route::post('/chat/{sessionId}/transfer',               [\App\Http\Controllers\ChatController::class, 'transferChat'])->name('chat.transfer');
    Route::get('/chat/{sessionId}/poll',                    [\App\Http\Controllers\ChatController::class, 'adminPoll'])->name('chat.poll');
    Route::post('/chat/{sessionId}/close',                  [\App\Http\Controllers\ChatController::class, 'adminClose'])->name('chat.close');

    // Attendance Sheet (admin)
    Route::get('/attendance',        [\App\Http\Controllers\StaffWorkLogController::class, 'adminAttendance'])->name('attendance.index');
    Route::post('/attendance/toggle', [\App\Http\Controllers\StaffWorkLogController::class, 'toggleAttendance'])->name('attendance.toggle');

    // Staff Management (Main Admin only)
    Route::middleware('main_admin')->group(function () {
        Route::get('/staff',                       [\App\Http\Controllers\StaffController::class, 'index'])->name('staff.index');
        Route::get('/staff/create',                [\App\Http\Controllers\StaffController::class, 'create'])->name('staff.create');
        Route::post('/staff',                      [\App\Http\Controllers\StaffController::class, 'store'])->name('staff.store');
        Route::get('/staff/{staff}',               [\App\Http\Controllers\StaffController::class, 'show'])->name('staff.show');
        Route::get('/staff/{staff}/edit',          [\App\Http\Controllers\StaffController::class, 'edit'])->name('staff.edit');
        Route::put('/staff/{staff}',               [\App\Http\Controllers\StaffController::class, 'update'])->name('staff.update');
        Route::post('/staff/{staff}/toggle-block', [\App\Http\Controllers\StaffController::class, 'toggleBlock'])->name('staff.toggle-block');
        Route::delete('/staff/{staff}',            [\App\Http\Controllers\StaffController::class, 'destroy'])->name('staff.destroy');
    });

    // Impersonation — Start (admin only, requires admin department session)
    Route::post('/users/{user}/impersonate', [\App\Http\Controllers\AdminImpersonateController::class, 'impersonate'])->name('impersonate.start');

    // Push Notifications
    Route::get('/notifications',         [\App\Http\Controllers\AdminNotificationController::class, 'index'])->name('notifications');
    Route::post('/notifications/auto-send', [\App\Http\Controllers\AdminNotificationController::class, 'autoSend'])->name('notifications.auto-send');
    Route::delete('/notifications/clear',   [\App\Http\Controllers\AdminNotificationController::class, 'clear'])->name('notifications.clear');

    // ── Technical Support Team Panel (Main Admin + Staff-with-dept only) ──
    Route::get('/tech-reports',                          [\App\Http\Controllers\AdminTechnicalController::class, 'index'])->name('tech.index');
    Route::get('/tech-reports/{report}',                 [\App\Http\Controllers\AdminTechnicalController::class, 'show'])->name('tech.show');
    Route::post('/tech-reports/{report}/status',         [\App\Http\Controllers\AdminTechnicalController::class, 'updateStatus'])->name('tech.status');
    Route::post('/tech-reports/{report}/assign',         [\App\Http\Controllers\AdminTechnicalController::class, 'assign'])->name('tech.assign');
    Route::post('/tech-reports/{report}/note',           [\App\Http\Controllers\AdminTechnicalController::class, 'note'])->name('tech.note');
});

// ── Staff Portal (staff role only) ───────────────────────────────────────────
Route::middleware(['auth','staff'])->prefix('staff-portal')->name('staff.')->group(function () {
    Route::get('/',                     [\App\Http\Controllers\StaffWorkLogController::class, 'dashboard'])->name('dashboard');
    Route::post('/attendance/mark-present', [\App\Http\Controllers\StaffWorkLogController::class, 'markPresent'])->name('attendance.mark-present');
    Route::post('/clock-in',            [\App\Http\Controllers\StaffWorkLogController::class, 'clockIn'])->name('clock-in');
    Route::post('/clock-out',           [\App\Http\Controllers\StaffWorkLogController::class, 'clockOut'])->name('clock-out');
    Route::get('/status',               [\App\Http\Controllers\StaffWorkLogController::class, 'status'])->name('status');
    Route::get('/history',              [\App\Http\Controllers\StaffWorkLogController::class, 'history'])->name('history');
    Route::post('/bank-details',        [\App\Http\Controllers\StaffWorkLogController::class, 'updateBankDetails'])->name('bank-details.update');

    // Staff Live Chat
    Route::get('/chat',                [\App\Http\Controllers\ChatController::class, 'adminIndex'])->name('chat.index');
    Route::get('/chat/{sessionId}',    [\App\Http\Controllers\ChatController::class, 'adminShow'])->name('chat.show');
    Route::post('/chat/{sessionId}/send',     [\App\Http\Controllers\ChatController::class, 'adminSend'])->name('chat.send');
    Route::post('/chat/{sessionId}/transfer', [\App\Http\Controllers\ChatController::class, 'transferChat'])->name('chat.transfer');
    Route::get('/chat/{sessionId}/poll',      [\App\Http\Controllers\ChatController::class, 'adminPoll'])->name('chat.poll');
    Route::post('/chat/{sessionId}/close',     [\App\Http\Controllers\ChatController::class, 'adminClose'])->name('chat.close');

    // Staff Tickets
    Route::get('/tickets',                 [\App\Http\Controllers\StaffTicketController::class, 'index'])->name('tickets.index');
    Route::get('/tickets/{ticket}',        [\App\Http\Controllers\StaffTicketController::class, 'show'])->name('tickets.show');
    Route::post('/tickets/{ticket}/reply',    [\App\Http\Controllers\StaffTicketController::class, 'reply'])->name('tickets.reply');
    Route::post('/tickets/{ticket}/status',   [\App\Http\Controllers\StaffTicketController::class, 'updateStatus'])->name('tickets.status');
    Route::post('/tickets/{ticket}/transfer', [\App\Http\Controllers\StaffTicketController::class, 'transfer'])->name('tickets.transfer');

    // Staff Game Zone
    Route::get('/gamezone',                        [\App\Http\Controllers\StaffGameController::class, 'lobby'])->name('gamezone.lobby');
    Route::post('/gamezone/invite',                [\App\Http\Controllers\StaffGameController::class, 'invite'])->name('gamezone.invite');
    Route::post('/gamezone/accept/{gameId}',       [\App\Http\Controllers\StaffGameController::class, 'accept'])->name('gamezone.accept');
    Route::post('/gamezone/decline/{gameId}',      [\App\Http\Controllers\StaffGameController::class, 'decline'])->name('gamezone.decline');
    Route::get('/gamezone/play/{gameId}',          [\App\Http\Controllers\StaffGameController::class, 'play'])->name('gamezone.play');
    Route::post('/gamezone/move/{gameId}',         [\App\Http\Controllers\StaffGameController::class, 'move'])->name('gamezone.move');
    Route::get('/gamezone/poll/{gameId}',          [\App\Http\Controllers\StaffGameController::class, 'poll'])->name('gamezone.poll');
    Route::get('/gamezone/poll-invites',           [\App\Http\Controllers\StaffGameController::class, 'pollInvites'])->name('gamezone.poll-invites');
    Route::post('/gamezone/resign/{gameId}',       [\App\Http\Controllers\StaffGameController::class, 'resign'])->name('gamezone.resign');
    Route::get('/gamezone/leaderboard',            [\App\Http\Controllers\StaffGameController::class, 'leaderboard'])->name('gamezone.leaderboard');

    // Staff Calendar
    Route::get('/calendar', [\App\Http\Controllers\StaffHolidayController::class, 'calendar'])->name('calendar');

    // Technical Support Team Panel (staff access)
    Route::get('/tech-reports',           [\App\Http\Controllers\AdminTechnicalController::class, 'index'])->name('tech.index');
    Route::get('/tech-reports/{report}',  [\App\Http\Controllers\AdminTechnicalController::class, 'show'])->name('tech.show');
    Route::post('/tech-reports/{report}/status', [\App\Http\Controllers\AdminTechnicalController::class, 'updateStatus'])->name('tech.status');
    Route::post('/tech-reports/{report}/assign', [\App\Http\Controllers\AdminTechnicalController::class, 'assign'])->name('tech.assign');
    Route::post('/tech-reports/{report}/note',   [\App\Http\Controllers\AdminTechnicalController::class, 'note'])->name('tech.note');
});

// ── Finance Department ────────────────────────────────────────────────────────
Route::middleware(['auth', 'finance'])->prefix('finance')->name('finance.')->group(function () {
    Route::get('/',                                     [\App\Http\Controllers\FinanceController::class, 'dashboard'])->name('dashboard');
    Route::get('/staff/{staff}',                        [\App\Http\Controllers\FinanceController::class, 'staffDetail'])->name('staff');
    Route::post('/staff/{staff}/pay',                   [\App\Http\Controllers\FinanceController::class, 'pay'])->name('pay');
    Route::post('/payments/{payment}/mark-paid',        [\App\Http\Controllers\FinanceController::class, 'markPaid'])->name('payments.mark-paid');
    Route::post('/transfer',                            [\App\Http\Controllers\FinanceController::class, 'transfer'])->name('transfer');
    Route::post('/client-payment',                      [\App\Http\Controllers\FinanceController::class, 'clientPayment'])->name('client-payment');
    Route::post('/transactions/{transaction}/status',   [\App\Http\Controllers\FinanceController::class, 'updateStatus'])->name('transactions.status');
    Route::post('/transactions/{transaction}/mark',     [\App\Http\Controllers\FinanceController::class, 'markTransaction'])->name('transactions.mark');
    Route::post('/auto-approve-all',                    [\App\Http\Controllers\FinanceController::class, 'autoApproveAll'])->name('auto-approve-all');
    Route::post('/verify-pin',                          [\App\Http\Controllers\FinanceController::class, 'verifyPin'])->name('verify-pin');
    Route::post('/verify-action-pin',                   [\App\Http\Controllers\FinanceController::class, 'verifyActionPin'])->name('verify-action-pin');
    Route::get('/history',                              [\App\Http\Controllers\FinanceController::class, 'history'])->name('history');
    Route::post('/export-sheet',                        [\App\Http\Controllers\FinanceController::class, 'exportSheet'])->name('export-sheet');
    // New routes
    Route::post('/expense',                             [\App\Http\Controllers\FinanceController::class, 'recordExpense'])->name('expense');
    Route::post('/schedule-payment',                    [\App\Http\Controllers\FinanceController::class, 'schedulePayment'])->name('schedule-payment');
    Route::post('/scheduled-payments/run',               [\App\Http\Controllers\FinanceController::class, 'runScheduledPayments'])->name('scheduled-payments.run');
    Route::post('/scheduled-payments/{payment}/toggle',  [\App\Http\Controllers\FinanceController::class, 'toggleScheduledPayment'])->name('scheduled-payments.toggle');
    Route::delete('/scheduled-payments/{payment}',        [\App\Http\Controllers\FinanceController::class, 'deleteScheduledPayment'])->name('scheduled-payments.delete');
    Route::post('/transactions/{transaction}/email-receipt', [\App\Http\Controllers\FinanceController::class, 'emailReceipt'])->name('transactions.email-receipt');
    Route::get('/report',                               [\App\Http\Controllers\FinanceController::class, 'report'])->name('report');
    Route::get('/budgets',                              [\App\Http\Controllers\FinanceController::class, 'budgets'])->name('budgets');
});

// ══════════════════════════════════════════════════════════════
//  CAMPUS LEARNING PROGRAM
// ══════════════════════════════════════════════════════════════

// Campus Guest routes
Route::prefix('campus')->name('campus.')->group(function () {
    Route::get('/',          [\App\Http\Controllers\CampusController::class, 'landing'])->name('home');
    Route::get('/login',     [\App\Http\Controllers\CampusController::class, 'showLogin'])->name('login');
    Route::post('/login',    [\App\Http\Controllers\CampusController::class, 'login'])->name('login.post');
    Route::get('/register',  [\App\Http\Controllers\CampusController::class, 'showRegister'])->name('register');
    Route::post('/register', [\App\Http\Controllers\CampusController::class, 'register'])->name('register.post');
    Route::get('/verify-email',  [\App\Http\Controllers\CampusController::class, 'showVerifyEmail'])->name('verify-email');
    Route::post('/verify-email', [\App\Http\Controllers\CampusController::class, 'verifyEmail'])->name('verify-email.post');
    Route::post('/resend-otp',   [\App\Http\Controllers\CampusController::class, 'resendOtp'])->name('resend-otp');
    Route::post('/logout',       [\App\Http\Controllers\CampusController::class, 'logout'])->name('logout');
});

// Campus Authenticated routes
Route::prefix('campus')->name('campus.')->middleware('campus')->group(function () {
    Route::get('/dashboard',                        [\App\Http\Controllers\CampusController::class, 'dashboard'])->name('dashboard');
    Route::get('/courses',                          [\App\Http\Controllers\CampusController::class, 'courses'])->name('courses');
    Route::post('/courses/{course}/enroll',         [\App\Http\Controllers\CampusController::class, 'enroll'])->name('enroll');
    Route::get('/courses/{course}',                 [\App\Http\Controllers\CampusController::class, 'courseDetail'])->name('course-detail');
    Route::post('/courses/{course}/progress',       [\App\Http\Controllers\CampusController::class, 'updateProgress'])->name('update-progress');
    Route::get('/courses/{course}/certificate',     [\App\Http\Controllers\CampusController::class, 'certificate'])->name('certificate');
    Route::get('/courses/{course}/certificate/download', [\App\Http\Controllers\CampusController::class, 'downloadCertificate'])->name('certificate.download');
    Route::get('/progress',                         [\App\Http\Controllers\CampusController::class, 'progress'])->name('progress');
    Route::get('/leaderboard',                      [\App\Http\Controllers\CampusController::class, 'leaderboard'])->name('leaderboard');
    Route::get('/profile',                          [\App\Http\Controllers\CampusController::class, 'profile'])->name('profile');
    Route::post('/profile',                         [\App\Http\Controllers\CampusController::class, 'updateProfile'])->name('profile.update');

    // Campus Exam (student side)
    Route::get('/exams',                                        [\App\Http\Controllers\CampusExamController::class, 'index'])->name('exams');
    Route::get('/exams/{exam}/take',                            [\App\Http\Controllers\CampusExamController::class, 'take'])->name('exams.take');
    Route::post('/exams/{exam}/answer',                         [\App\Http\Controllers\CampusExamController::class, 'saveAnswer'])->name('exams.answer');
    Route::post('/exams/{exam}/submit',                         [\App\Http\Controllers\CampusExamController::class, 'submit'])->name('exams.submit');
    Route::get('/exams/{exam}/result',                          [\App\Http\Controllers\CampusExamController::class, 'result'])->name('exams.result');
});

// Admin Campus Management
Route::middleware(['auth', 'admin'])->prefix('admin/campus')->name('admin.campus.')->group(function () {
    Route::get('/',                                     [\App\Http\Controllers\AdminCampusController::class, 'index'])->name('index');
    Route::get('/students',                             [\App\Http\Controllers\AdminCampusController::class, 'students'])->name('students');
    Route::get('/students/{student}',                   [\App\Http\Controllers\AdminCampusController::class, 'showStudent'])->name('students.show');
    Route::post('/students/{student}/approve',          [\App\Http\Controllers\AdminCampusController::class, 'approve'])->name('students.approve');
    Route::post('/students/{student}/reject',           [\App\Http\Controllers\AdminCampusController::class, 'reject'])->name('students.reject');
    Route::delete('/students/{student}',                [\App\Http\Controllers\AdminCampusController::class, 'deleteStudent'])->name('students.delete');
    Route::get('/domains',                              [\App\Http\Controllers\AdminCampusController::class, 'domains'])->name('domains');
    Route::post('/domains',                             [\App\Http\Controllers\AdminCampusController::class, 'storeDomain'])->name('domains.store');
    Route::post('/domains/{domain}/toggle',             [\App\Http\Controllers\AdminCampusController::class, 'toggleDomain'])->name('domains.toggle');
    Route::delete('/domains/{domain}',                  [\App\Http\Controllers\AdminCampusController::class, 'deleteDomain'])->name('domains.delete');
    Route::get('/analytics',                            [\App\Http\Controllers\AdminCampusController::class, 'analytics'])->name('analytics');
});

// ══════════════════════════════════════════════════════════════
//  COLLEGE ADMIN PORTAL
// ══════════════════════════════════════════════════════════════

// College Auth (guest)
Route::prefix('college')->name('college.')->group(function () {
    Route::get('/login',     [\App\Http\Controllers\CollegeAdminController::class, 'showLogin'])->name('login');
    Route::post('/login',    [\App\Http\Controllers\CollegeAdminController::class, 'login'])->name('login.post');
    Route::get('/register',  [\App\Http\Controllers\CollegeAdminController::class, 'showRegister'])->name('register');
    Route::post('/register', [\App\Http\Controllers\CollegeAdminController::class, 'register'])->name('register.post');
    Route::post('/logout',   [\App\Http\Controllers\CollegeAdminController::class, 'logout'])->name('logout');
});

// College Authenticated (requires college guard + active status)
Route::prefix('college')->name('college.')->middleware('college')->group(function () {
    Route::get('/dashboard',                                    [\App\Http\Controllers\CollegeAdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/students',                                     [\App\Http\Controllers\CollegeAdminController::class, 'students'])->name('students');
    Route::post('/students',                                    [\App\Http\Controllers\CollegeAdminController::class, 'addStudent'])->name('students.add');
    Route::post('/students/import',                             [\App\Http\Controllers\CollegeAdminController::class, 'importStudents'])->name('students.import');
    Route::get('/students/{student}/edit',                      [\App\Http\Controllers\CollegeAdminController::class, 'editStudent'])->name('students.edit');
    Route::put('/students/{student}',                           [\App\Http\Controllers\CollegeAdminController::class, 'updateStudent'])->name('students.update');
    Route::delete('/students/{student}',                        [\App\Http\Controllers\CollegeAdminController::class, 'deleteStudent'])->name('students.delete');
    Route::post('/students/{student}/status',                   [\App\Http\Controllers\CollegeAdminController::class, 'toggleStudentStatus'])->name('students.status');
    Route::get('/students/{student}/courses',                   [\App\Http\Controllers\CollegeAdminController::class, 'studentCourses'])->name('students.courses');
    Route::post('/students/{student}/courses/enroll',           [\App\Http\Controllers\CollegeAdminController::class, 'enrollStudentCourse'])->name('students.courses.enroll');
    Route::post('/students/{student}/courses/unenroll',         [\App\Http\Controllers\CollegeAdminController::class, 'unenrollStudentCourse'])->name('students.courses.unenroll');
    Route::get('/profile',                                      [\App\Http\Controllers\CollegeAdminController::class, 'profile'])->name('profile');
    Route::post('/profile',                                     [\App\Http\Controllers\CollegeAdminController::class, 'updateProfile'])->name('profile.update');

    // College Exam Management
    Route::get('/exams',                                        [\App\Http\Controllers\CollegeExamController::class, 'index'])->name('exams');
    Route::get('/exams/create',                                 [\App\Http\Controllers\CollegeExamController::class, 'create'])->name('exams.create');
    Route::post('/exams',                                       [\App\Http\Controllers\CollegeExamController::class, 'store'])->name('exams.store');
    Route::get('/exams/{exam}',                                 [\App\Http\Controllers\CollegeExamController::class, 'show'])->name('exams.show');
    Route::post('/exams/{exam}/publish-results',                [\App\Http\Controllers\CollegeExamController::class, 'publishResults'])->name('exams.publish');
    Route::delete('/exams/{exam}',                              [\App\Http\Controllers\CollegeExamController::class, 'destroy'])->name('exams.delete');
});

    // Admin manages college accounts
    Route::middleware(['auth', 'admin'])->prefix('admin/colleges')->name('admin.colleges.')->group(function () {
    Route::get('/',                         [\App\Http\Controllers\AdminCollegeController::class, 'index'])->name('index');
    Route::get('/create',                   [\App\Http\Controllers\AdminCollegeController::class, 'create'])->name('create');
    Route::post('/',                        [\App\Http\Controllers\AdminCollegeController::class, 'store'])->name('store');
    Route::get('/{college}/edit',           [\App\Http\Controllers\AdminCollegeController::class, 'edit'])->name('edit');
    Route::put('/{college}',                [\App\Http\Controllers\AdminCollegeController::class, 'update'])->name('update');
    Route::delete('/{college}',             [\App\Http\Controllers\AdminCollegeController::class, 'destroy'])->name('destroy');
    Route::post('/{college}/toggle-status', [\App\Http\Controllers\AdminCollegeController::class, 'toggleStatus'])->name('toggle');
});

// ── Staff Holidays (Admin control) ───────────────────────────────────────────
Route::middleware(['auth', 'admin'])->prefix('admin/staff-holidays')->name('admin.staff.holidays.')->group(function () {
    Route::get('/',          [\App\Http\Controllers\StaffHolidayController::class, 'adminIndex'])->name('index');
    Route::post('/',         [\App\Http\Controllers\StaffHolidayController::class, 'store'])->name('store');
    Route::delete('/{id}',   [\App\Http\Controllers\StaffHolidayController::class, 'destroy'])->name('destroy');
});
