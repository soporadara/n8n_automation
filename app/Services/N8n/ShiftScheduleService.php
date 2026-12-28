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
     *   - Day Shift:   07:30 -> 19:30 (ACTIVE — continuous builds until break)
     *   - 2-Hr Break:  19:30 -> 21:30 (PAUSED — freezes unfinished work & auto-resumes at 21:30)
     *   - Night Shift: 21:30 -> 06:00 (ACTIVE — continuous builds until morning rest)
     *   - Rest Window: 06:00 -> 07:30 (PAUSED — freezes unfinished work & auto-resumes at 07:30)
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
        $minsRemaining = max(0, $mDayStart - $mins);

        if ($mins >= $mDayStart && $mins < $mDayEnd) {
            $active = true;
            $phase = 'day_shift';
            $label = "Day Shift ACTIVE ({$dayStart}–{$dayEnd} ICT)";
            $nextChange = $dayEnd . ' (2-Hour Break)';
            $minsRemaining = $mDayEnd - $mins;
        } elseif ($mins >= $mDayEnd && $mins < $mNightStart) {
            $active = false;
            $phase = 'break_2h';
            $label = "2-Hour Rest Break ({$dayEnd}–{$nightStart} ICT)";
            $nextChange = $nightStart . ' (Night Shift Resumes)';
            $minsRemaining = $mNightStart - $mins;
        } elseif ($mins >= $mNightStart || $mins < $mNightEnd) {
            $active = true;
            $phase = 'night_shift';
            $label = "Night Shift ACTIVE ({$nightStart}–{$nightEnd} ICT)";
            $nextChange = $nightEnd . ' (Morning Cooldown)';
            $minsRemaining = $mins >= $mNightStart
                ? (1440 - $mins) + $mNightEnd
                : ($mNightEnd - $mins);
        }

        $aiLimitPaused = AiSetting::getValue('ai_limit_paused', 'false') === 'true';
        $aiLimitReason = (string) (AiSetting::getValue('ai_limit_reason') ?? '');
        $aiLimitAt = (string) (AiSetting::getValue('ai_limit_detected_at') ?? '');
        $manualPaused = AiSetting::getValue('autonomous_manual_paused', 'false') === 'true';
        $pausedJob = $this->getPausedJob();
        $activeJob = $this->getActiveJob();

        return [
            'active'             => $active && ! $aiLimitPaused && ! $manualPaused,
            'window_active'      => $active,
            'phase'              => $aiLimitPaused ? 'ai_limit_stopped' : ($manualPaused ? 'manual_paused' : $phase),
            'label'              => $aiLimitPaused
                ? 'STOPPED — AI Quota Limit Reached'
                : ($manualPaused ? 'PAUSED by User' : $label),
            'timezone'           => $tz,
            'now_ict'            => $now->format('Y-m-d H:i:s'),
            'now_hm'             => $now->format('H:i'),
            'next_change'        => $nextChange,
            'minutes_remaining'  => $minsRemaining,
            'continuous_mode'    => true,
            'ai_limit_paused'    => $aiLimitPaused,
            'ai_limit_reason'    => $aiLimitReason,
            'ai_limit_detected_at' => $aiLimitAt,
            'manual_paused'      => $manualPaused,
            'paused_job'         => $pausedJob,
            'active_job'         => $activeJob,
            'schedule'           => [
                'day_shift'    => "{$dayStart}–{$dayEnd}",
                'break_2h'     => "{$dayEnd}–{$nightStart}",
                'night_shift'  => "{$nightStart}–{$nightEnd}",
                'morning_rest' => "{$nightEnd}–{$dayStart}",
            ],
        ];
    }

    public function isWithinWorkingShift(?Carbon $at = null): bool
    {
        return (bool) ($this->status($at)['window_active'] ?? false);
    }

    public function saveActiveJob(array $job): void
    {
        AiSetting::setValue('autonomous_active_job', json_encode($job, JSON_UNESCAPED_SLASHES), 'n8n-autonomous');
    }

    public function getActiveJob(): ?array
    {
        $raw = AiSetting::getValue('autonomous_active_job');
        if (! $raw) {
            return null;
        }
        $decoded = json_decode((string) $raw, true);
        return is_array($decoded) && ! empty($decoded['task']) ? $decoded : null;
    }

    public function clearActiveJob(): void
    {
        AiSetting::setValue('autonomous_active_job', '', 'n8n-autonomous');
    }

    public function savePausedJob(array $job): void
    {
        AiSetting::setValue('autonomous_paused_job', json_encode($job, JSON_UNESCAPED_SLASHES), 'n8n-autonomous');
    }

    public function getPausedJob(): ?array
    {
        $raw = AiSetting::getValue('autonomous_paused_job');
        if (! $raw) {
            return null;
        }
        $decoded = json_decode((string) $raw, true);
        return is_array($decoded) && ! empty($decoded['task']) ? $decoded : null;
    }

    public function clearPausedJob(): void
    {
        AiSetting::setValue('autonomous_paused_job', '', 'n8n-autonomous');
    }

    private function toMinutes(string $hm): int
    {
        $parts = explode(':', trim($hm));
        return ((int) ($parts[0] ?? 0)) * 60 + ((int) ($parts[1] ?? 0));
    }
}
