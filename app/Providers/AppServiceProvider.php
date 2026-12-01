<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // HTTPS email API transport (works on Render free plan, which blocks SMTP ports)
        \Illuminate\Support\Facades\Mail::extend('brevo', fn (array $config) =>
            new \App\Mail\Transport\BrevoTransport((string) ($config['key'] ?? config('services.brevo.key', '')))
        );

        // ── Auto-ensure college_admin_id column exists (safe runtime fix) ──
        try {
            if (\Illuminate\Support\Facades\Schema::hasTable('campus_students')
                && !\Illuminate\Support\Facades\Schema::hasColumn('campus_students', 'college_admin_id')) {
                \Illuminate\Support\Facades\Schema::table('campus_students', function ($table) {
                    $table->unsignedBigInteger('college_admin_id')->nullable();
                });
            }
        } catch (\Throwable $e) {
            // ignore — will be handled per-request
        }

        // Cache invalidation hooks on CUD events
        \App\Models\User::saved(fn() => \Illuminate\Support\Facades\Cache::forget('admin_dashboard_stats'));
        \App\Models\User::deleted(fn() => \Illuminate\Support\Facades\Cache::forget('admin_dashboard_stats'));
        
        \App\Models\Course::saved(function() {
            \Illuminate\Support\Facades\Cache::forget('admin_dashboard_stats');
            \Illuminate\Support\Facades\Cache::forget('home_featured_courses');
            \Illuminate\Support\Facades\Cache::forget('home_total_courses_count');
            \Illuminate\Support\Facades\Cache::forget('published_categories');
        });
        \App\Models\Course::deleted(function() {
            \Illuminate\Support\Facades\Cache::forget('admin_dashboard_stats');
            \Illuminate\Support\Facades\Cache::forget('home_featured_courses');
            \Illuminate\Support\Facades\Cache::forget('home_total_courses_count');
            \Illuminate\Support\Facades\Cache::forget('published_categories');
        });

        \App\Models\Announcement::saved(fn() => \Illuminate\Support\Facades\Cache::forget('active_announcements_top5'));
        \App\Models\Announcement::deleted(fn() => \Illuminate\Support\Facades\Cache::forget('active_announcements_top5'));

        \App\Models\SupportTicket::saved(fn() => \Illuminate\Support\Facades\Cache::forget('sidebar_unread_tickets'));
        \App\Models\SupportTicket::deleted(fn() => \Illuminate\Support\Facades\Cache::forget('sidebar_unread_tickets'));
        \App\Models\ChatMessage::saved(fn() => \Illuminate\Support\Facades\Cache::forget('sidebar_waiting_chats'));
        \App\Models\ChatMessage::deleted(fn() => \Illuminate\Support\Facades\Cache::forget('sidebar_waiting_chats'));
        \App\Models\User::saved(function() {
            \Illuminate\Support\Facades\Cache::forget('sidebar_user_count');
            \Illuminate\Support\Facades\Cache::forget('sidebar_staff_count');
        });
        \App\Models\User::deleted(function() {
            \Illuminate\Support\Facades\Cache::forget('sidebar_user_count');
            \Illuminate\Support\Facades\Cache::forget('sidebar_staff_count');
        });
        \App\Models\Course::saved(fn() => \Illuminate\Support\Facades\Cache::forget('sidebar_course_count'));
        \App\Models\Course::deleted(fn() => \Illuminate\Support\Facades\Cache::forget('sidebar_course_count'));
        \App\Models\TaskSubmission::saved(fn() => \Illuminate\Support\Facades\Cache::forget('sidebar_pending_count'));
        \App\Models\TaskSubmission::deleted(fn() => \Illuminate\Support\Facades\Cache::forget('sidebar_pending_count'));

        \App\Models\Ad::saved(fn() => \Illuminate\Support\Facades\Cache::forget('active_ad_overlay'));
        \App\Models\Ad::deleted(fn() => \Illuminate\Support\Facades\Cache::forget('active_ad_overlay'));

        // Invalidate maintenance mode cache when settings change
        \App\Models\SiteSetting::saved(fn() => \Illuminate\Support\Facades\Cache::forget('setting_maintenance_mode'));
        \App\Models\SiteSetting::deleted(fn() => \Illuminate\Support\Facades\Cache::forget('setting_maintenance_mode'));

        // Invalidate admin recent data caches
        \App\Models\User::saved(function() {
            \Illuminate\Support\Facades\Cache::forget('admin_recent_users');
        });
        \App\Models\TaskSubmission::saved(fn() => \Illuminate\Support\Facades\Cache::forget('admin_recent_submissions'));
        \App\Models\ActivityLog::saved(fn() => \Illuminate\Support\Facades\Cache::forget('admin_recent_activity'));
    }
}
