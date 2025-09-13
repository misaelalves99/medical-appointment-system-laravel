<?php
// app/Helpers/EnumHelpers.php

namespace App\Helpers;

class AppointmentStatus
{
    const Scheduled = 'Scheduled';
    const Confirmed = 'Confirmed';
    const Cancelled = 'Cancelled';
    const Completed = 'Completed';
}

class EnumHelpers
{
    public static function getAppointmentStatusLabel(string $status): string
    {
        return match ($status) {
            AppointmentStatus::Scheduled => 'Agendada',
            AppointmentStatus::Confirmed => 'Confirmada',
            AppointmentStatus::Cancelled => 'Cancelada',
            AppointmentStatus::Completed => 'Concluída',
            default => $status,
        };
    }
}
