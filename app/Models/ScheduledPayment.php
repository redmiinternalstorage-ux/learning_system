<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class ScheduledPayment extends Model
{
    protected $fillable = [
        'name',
        'amount',
        'day_of_month',
        'payment_time',
        'recipient',
        'description',
        'category',
        'recurring',
        'is_active',
        'next_run_date',
        'last_run_at',
        'created_by',
    ];

    protected $casts = [
        'amount'       => 'decimal:2',
        'recurring'    => 'boolean',
        'is_active'    => 'boolean',
        'next_run_date'=> 'date',
        'last_run_at'  => 'datetime',
    ];

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /** Categories for the scheduling form */
    public static array $categories = [
        'general'       => 'General',
        'operations'    => 'Operations',
        'infrastructure'=> 'Infrastructure',
        'marketing'     => 'Marketing',
        'hr'            => 'HR & Admin',
        'it'            => 'IT & Tech',
        'utilities'     => 'Utilities & Rent',
        'salary'        => 'Salary',
    ];

    /** Human label: "5th of every month at 09:30 IST" / one-time */
    public function scheduleLabel(): string
    {
        $day = $this->day_of_month . ($this->day_of_month % 10 === 1 && $this->day_of_month !== 11 ? 'st' : ($this->day_of_month % 10 === 2 && $this->day_of_month !== 12 ? 'nd' : ($this->day_of_month % 10 === 3 && $this->day_of_month !== 13 ? 'rd' : 'th')));
        return ($this->recurring ? 'Every ' : '') . $day . ' of the month at ' . $this->payment_time . ' IST';
    }

    /** Next run as IST Carbon */
    public function nextRunIst(): ?Carbon
    {
        if (!$this->is_active) {
            return null;
        }
        $ist = Carbon::now('Asia/Kolkata');
        $day = min($this->day_of_month, $ist->daysInMonth);
        $next = $ist->copy()->setDay($day)->setTimeFromTimeString($this->payment_time);
        if (!$next->isFuture()) {
            $next = $next->copy()->addMonthNoOverflow()->setDay(min($this->day_of_month, $next->daysInMonth));
        }
        return $next;
    }

    /** Human "next run" relative label */
    public function nextRunLabel(): string
    {
        $next = $this->nextRunIst();
        return $next ? $next->format('d M Y, h:i A') . ' IST' : 'Inactive';
    }
}
