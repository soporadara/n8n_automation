<?php

namespace App\Services\N8n;

use App\Models\Ai\AiSetting;
use Carbon\Carbon;

class ShiftScheduleService
{
    public const TIMEZONE = 'Asia/Phnom_Penh';
    public const DEFAULT_DAY_START   = '07:30';
    public const DEFAULT_DAY_END     = '19:30';
    public const DEFAULT_NIGHT_START = '21:30';
    public const DEFAULT_NIGHT_END   = '06:00';

    /**
     * Evaluate whether the autonomous AI/Antigravity shift is currently ACTIVE
     * under Cambodia Time (Asia/Phnom_Penh, UTC+7):
     *   - Day Shift:   07:30 -> 19:30 (ACTIVE)
     *   - 2-Hr Break:  19:30 -> 21:30 (PAUSED / COOLDOWN)
     *   - Night Shift: 21:30 -> 06:00 (ACTIVE)
     *   - Rest Window: 06:00 -> 07:30 (PAUSED / MAINTENANCE)
     */
    public function status(?Carbon $at = null): array
    {
        $tz = (string) (AiSetting::getValue('shift_timezone') ?: self::TIMEZONE);
        $now = ($at ? $at->copy() : now())->setTimezone($tz);

        $dayStart   = (string) (AiSetting::getValue('shift_day_start') ?: self::DEFAULT_DAY_START);
        $dayEnd     = (string) (AiSetting::getValue('shift_day_end') ?: self::DEFAULT_DAY_END);
        $nightStart = (string) (AiSetting::getValue('shift_night_start') ?: self::DEFAULT_NIGHT_START);
        $nightEnd   = (string) (AiSetting::getValue('shift_night_end') ?: self::DEFAULT_NIGHT_END);

        $mins = ((int) $now->format('H')) * 60 + (int) $now->format('i');
        $mDayStart   = $this->toMinutes($dayStart);     // 450  (07:30)
        $mDayEnd     = $this->toMinutes($dayEnd);       // 1170 (19:30)
        $mNightStart = $this->toMinutes($nightStart);   // 1290 (21:30)
        $mNightEnd   = $this->toMinutes($nightEnd);     // 360  (06:00)

        $active = false;
        $phase = 'morning_rest';
        $label = "Morning Cooldown ({$nightEnd}–{$dayStart} ICT)";
        $nextChange = $dayStart;

        if ($mins >= $mDayStart && $mins < $mDayEnd) {
            $active = true;
            $phase = 'day_shift';
            $label = "Day Shift ACTIVE ({$dayStart}–{$dayEnd} ICT)";
            $nextChange = $dayEnd . ' (2-Hour Break)';
        } elseif ($mins >= $mDayEnd && $mins < $mNightStart) {
            $active = false;
            $phase = 'break_2h';
            $label = "2-Hour Rest Break ({$dayEnd}–{$nightStart} ICT)";
            $nextChange = $nightStart . ' (Night Shift Resumes)';
        } elseif ($mins >= $mNightStart || $mins < $mNightEnd) {
            $active = true;
            $phase = 'night_shift';
            $label = "Night Shift ACTIVE ({$nightStart}–{$nightEnd} ICT)";
            $nextChange = $nightEnd . ' (Morning Cooldown)';
        }

        return [
            'active'       => $active,
            'phase'        => $phase,
            'label'        => $label,
            'timezone'     => $tz,
            'now_ict'      => $now->format('Y-m-d H:i:s'),
            'now_hm'       => $now->format('H:i'),
            'next_change'  => $nextChange,
            'schedule'     => [
                'day_shift'    => "{$dayStart}–{$dayEnd}",
                'break_2h'     => "{$dayEnd}–{$nightStart}",
                'night_shift'  => "{$nightStart}–{$nightEnd}",
                'morning_rest' => "{$nightEnd}–{$dayStart}",
            ],
        ];
    }

    public function isWithinWorkingShift(?Carbon $at = null): bool
    {
        return (bool) ($this->status($at)['active'] ?? false);
    }

    private function toMinutes(string $hm): int
    {
        $parts = explode(':', trim($hm));
        return ((int) ($parts[0] ?? 0)) * 60 + ((int) ($parts[1] ?? 0));
    }
}
