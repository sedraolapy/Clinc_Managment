<?php

namespace App\Enums;

enum AppointmentStatusEnum : String
{
    case PENDING = 'pending';
    case CONFIRMED = 'confirmed';
    case CANCELLED = 'cancelled';
    case COMPLETED = 'completed';
}
