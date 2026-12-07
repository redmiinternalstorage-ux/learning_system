<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class StaffHolidayController extends Controller
{
    // ── Staff-facing calendar (read-only) ──────────────────────
    public function calendar(Request $request)
    {
        $user  = \Illuminate\Support\Facades\Auth::user();
        $month = (int) $request->get('month', now()->month);
        $year  = (int) $request->get('year', now()->year);

        $monthDate  = Carbon::create($year, $month, 1);
        $daysInMonth = $monthDate->daysInMonth;

        // Get holidays for this month
        try {
            $holidays = DB::table('staff_holidays')
                ->whereYear('holiday_date', $year)
                ->whereMonth('holiday_date', $month)
                ->get()
                ->keyBy(fn($h) => Carbon::parse($h->holiday_date)->day);
        } catch (\Throwable $e) {
            $holidays = collect();
        }

        // Build calendar data
        $calendarDays = [];
        $workingDays  = 0;
        $offDays      = 0;

        for ($day = 1; $day <= $daysInMonth; $day++) {
            $date     = Carbon::create($year, $month, $day);
            $isWeekend = in_array($date->dayOfWeek, [Carbon::SATURDAY, Carbon::SUNDAY]);
            $holiday   = $holidays->get($day);
            $isOff     = $isWeekend || $holiday !== null;

            if (!$isOff) $workingDays++;
            else $offDays++;

            $calendarDays[$day] = [
                'day'         => $day,
                'date'        => $date,
                'dayName'     => $date->format('D'),
                'isWeekend'   => $isWeekend,
                'isHoliday'   => $holiday !== null,
                'holidayName' => $holiday?->name ?? null,
                'holidayColor'=> $holiday?->color ?? null,
                'isOff'       => $isOff,
                'isToday'     => $date->isToday(),
                'isPast'      => $date->isPast() && !$date->isToday(),
            ];
        }

        $prevMonth = $monthDate->copy()->subMonth();
        $nextMonth = $monthDate->copy()->addMonth();

        return view('staff.calendar', compact(
            'user', 'calendarDays', 'month', 'year', 'monthDate',
            'workingDays', 'offDays', 'daysInMonth',
            'prevMonth', 'nextMonth', 'holidays'
        ));
    }

    // ── Admin: list all holidays ───────────────────────────────
    public function adminIndex(Request $request)
    {
        $year = (int) $request->get('year', now()->year);

        try {
            $holidays = DB::table('staff_holidays')
                ->whereYear('holiday_date', $year)
                ->orderBy('holiday_date')
                ->get();
        } catch (\Throwable $e) {
            $holidays = collect();
        }

        // Build 12-month view for the year
        $monthsData = [];
        for ($m = 1; $m <= 12; $m++) {
            $monthDate = Carbon::create($year, $m, 1);
            $monthHolidays = $holidays->filter(fn($h) => Carbon::parse($h->holiday_date)->month === $m);
            $daysInMonth   = $monthDate->daysInMonth;

            // Count weekends
            $weekendDays = 0;
            for ($d = 1; $d <= $daysInMonth; $d++) {
                $dt = Carbon::create($year, $m, $d);
                if (in_array($dt->dayOfWeek, [Carbon::SATURDAY, Carbon::SUNDAY])) $weekendDays++;
            }

            $monthsData[$m] = [
                'name'      => $monthDate->format('F'),
                'holidays'  => $monthHolidays,
                'weekends'  => $weekendDays,
                'workDays'  => $daysInMonth - $weekendDays - $monthHolidays->count(),
            ];
        }

        return view('admin.staff-holidays', compact('holidays', 'year', 'monthsData'));
    }

    // ── Admin: add holiday ─────────────────────────────────────
    public function store(Request $request)
    {
        $request->validate([
            'holiday_date' => 'required|date',
            'name'         => 'required|string|max:150',
            'type'         => 'required|in:national,company,optional',
            'color'        => 'nullable|string|max:20',
        ]);

        try {
            DB::table('staff_holidays')->updateOrInsert(
                ['holiday_date' => $request->holiday_date],
                [
                    'name'         => $request->name,
                    'type'         => $request->type,
                    'color'        => $request->color ?? 'rose',
                    'created_at'   => now(),
                    'updated_at'   => now(),
                ]
            );
        } catch (\Throwable $e) {
            return back()->with('error', 'Could not save holiday: ' . $e->getMessage());
        }

        return back()->with('success', 'Holiday saved: ' . $request->name . ' on ' . \Carbon\Carbon::parse($request->holiday_date)->format('d M Y'));
    }

    // ── Admin: delete holiday ──────────────────────────────────
    public function destroy(int $id)
    {
        try {
            DB::table('staff_holidays')->where('id', $id)->delete();
        } catch (\Throwable $e) {
            return back()->with('error', 'Delete failed.');
        }
        return back()->with('success', 'Holiday removed.');
    }

    // ── API: get month data for calendar widget ────────────────
    public function monthData(int $year, int $month)
    {
        try {
            $holidays = DB::table('staff_holidays')
                ->whereYear('holiday_date', $year)
                ->whereMonth('holiday_date', $month)
                ->get(['holiday_date', 'name', 'type', 'color']);
        } catch (\Throwable $e) {
            $holidays = collect();
        }
        return response()->json($holidays);
    }
}
