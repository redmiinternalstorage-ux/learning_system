<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserNotification extends Model
{
    protected $table = 'user_notifications';

    protected $fillable = [
        'user_id', 'type', 'title', 'message',
        'icon', 'color', 'link', 'is_read', 'read_at', 'sent_by',
    ];

    protected $casts = [
        'is_read'  => 'boolean',
        'read_at'  => 'datetime',
    ];

    public function user()   { return $this->belongsTo(User::class); }
    public function sender() { return $this->belongsTo(User::class, 'sent_by'); }

    /** Type config — icon, color, label */
    public static array $types = [
        'info'    => ['icon' => 'fa-circle-info',    'color' => 'blue',    'label' => 'Info'],
        'success' => ['icon' => 'fa-circle-check',   'color' => 'emerald', 'label' => 'Success'],
        'warning' => ['icon' => 'fa-triangle-exclamation', 'color' => 'amber', 'label' => 'Warning'],
        'alert'   => ['icon' => 'fa-circle-exclamation', 'color' => 'rose', 'label' => 'Alert'],
        'update'  => ['icon' => 'fa-rotate',         'color' => 'teal',    'label' => 'Update'],
        'promo'   => ['icon' => 'fa-tag',             'color' => 'purple',  'label' => 'Promo'],
    ];

    /** Quick send to one user */
    public static function send(int $userId, string $title, string $message, string $type = 'info', ?string $link = null, ?int $sentBy = null): self
    {
        $cfg = static::$types[$type] ?? static::$types['info'];
        return static::create([
            'user_id' => $userId,
            'type'    => $type,
            'title'   => $title,
            'message' => $message,
            'icon'    => $cfg['icon'],
            'color'   => $cfg['color'],
            'link'    => $link,
            'sent_by' => $sentBy,
        ]);
    }

    /** Broadcast to all users (or by role) */
    public static function broadcast(string $title, string $message, string $type = 'info', ?string $link = null, ?int $sentBy = null, ?string $role = null): int
    {
        $query = User::query();
        if ($role) $query->where('role', $role);
        $users = $query->pluck('id');

        $cfg = static::$types[$type] ?? static::$types['info'];
        $rows = $users->map(fn($uid) => [
            'user_id'    => $uid,
            'type'       => $type,
            'title'      => $title,
            'message'    => $message,
            'icon'       => $cfg['icon'],
            'color'      => $cfg['color'],
            'link'       => $link,
            'sent_by'    => $sentBy,
            'is_read'    => false,
            'read_at'    => null,
            'created_at' => now(),
            'updated_at' => now(),
        ])->toArray();

        static::insert($rows);
        return count($rows);
    }
}
